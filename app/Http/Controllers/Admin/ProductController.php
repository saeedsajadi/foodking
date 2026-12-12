<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Services\ImageService;
use App\Services\QrAddress;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with(['category', 'media']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($category = $request->input('category')) {
            $query->where('category_id', $category);
        }
        if ($request->filled('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }
        if ($request->input('qr') === 'missing') {
            $query->whereNull('qr_path');
        }
        if ($search = trim((string) $request->input('q'))) {
            $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('qr_path', 'like', "%{$search}%"));
        }

        $products = $query->orderBy('sort_order')->orderBy('name')->paginate(25)->withQueryString();

        return view('admin.catalog.products.index', [
            'products' => $products,
            'categories' => Category::query()->orderBy('name')->get(),
            'statuses' => ProductStatus::cases(),
        ]);
    }

    public function bulk(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:products,id'],
            'action' => ['required', 'in:publish,archive,draft,feature,unfeature'],
        ]);

        $products = Product::query()->whereKey($data['ids']);
        $count = $products->count();

        match ($data['action']) {
            'publish' => $products->update(['status' => ProductStatus::Published->value]),
            'archive' => $products->update(['status' => ProductStatus::Archived->value]),
            'draft' => $products->update(['status' => ProductStatus::Draft->value]),
            'feature' => $products->update(['is_featured' => true]),
            'unfeature' => $products->update(['is_featured' => false]),
        };

        Product::clearSiteCache();
        AuditLog::record('updated', null, 'Bulk product action: '.$data['action'].' ('.$count.' products)');

        return back()->with('status', 'Bulk action applied to '.$count.' product(s).');
    }

    public function create()
    {
        return view('admin.catalog.products.form', [
            'product' => new Product(['status' => ProductStatus::Draft, 'is_featured' => false]),
            'categories' => Category::query()->orderBy('name')->get(),
            'statuses' => ProductStatus::cases(),
        ]);
    }

    public function store(Request $request, ImageService $images, QrAddress $qr)
    {
        $this->authorize('manage-content');
        $data = $this->validated($request);
        $data['qr_path'] = $this->qrPath($request, $qr);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? (Product::query()->max('sort_order') + 1));

        $product = Product::query()->create($data);

        $product->media()->save($images->storeUpload($request->file('image'), 'image', $product->image_alt));
        if ($request->hasFile('hover_image')) {
            $product->media()->save($images->storeUpload($request->file('hover_image'), 'hover_image', $product->hover_image_alt ?: $product->name));
        }
        $this->storeGallery($request, $product, $images);

        AuditLog::record('created', $product, 'Created product');

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product created.');
    }

    public function edit(Product $product)
    {
        return view('admin.catalog.products.form', [
            'product' => $product->load(['category', 'media']),
            'categories' => Category::query()->orderBy('name')->get(),
            'statuses' => ProductStatus::cases(),
        ]);
    }

    public function update(Request $request, Product $product, ImageService $images, QrAddress $qr)
    {
        $this->authorize('manage-content');
        $data = $this->validated($request, $product);
        $data['qr_path'] = $this->qrPath($request, $qr, $product);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? $product->sort_order);
        $product->update($data);

        if ($request->hasFile('image')) {
            foreach ($product->mediaFor('image') as $media) {
                $images->delete($media);
            }
            $product->media()->save($images->storeUpload($request->file('image'), 'image', $product->image_alt));
        }
        if ($request->hasFile('hover_image')) {
            foreach ($product->mediaFor('hover_image') as $media) {
                $images->delete($media);
            }
            $product->media()->save($images->storeUpload($request->file('hover_image'), 'hover_image', $product->hover_image_alt ?: $product->name));
        }

        $deleteIds = collect($request->input('delete_media', []))->map(fn ($id) => (int) $id);
        foreach ($product->mediaFor('gallery') as $media) {
            if ($deleteIds->contains($media->id)) {
                $images->delete($media);

                continue;
            }
            $alt = $request->input('gallery_alt_existing.'.$media->id);
            if ($alt !== null) {
                $media->forceFill(['alt' => $alt])->save();
            }
        }
        $this->storeGallery($request, $product, $images);

        AuditLog::record('updated', $product, 'Updated product');

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product saved.');
    }

    public function destroy(Product $product, ImageService $images)
    {
        $this->authorize('manage-content');
        foreach ($product->media as $media) {
            $images->delete($media);
        }
        $product->delete();
        AuditLog::record('deleted', $product, 'Deleted product');

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    protected function validated(Request $request, ?Product $product = null): array
    {
        $statuses = array_map(fn (ProductStatus $status) => $status->value, ProductStatus::cases());

        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/', Rule::unique('products', 'slug')->ignore($product)],
            'description' => ['required', 'string', 'max:4000'],
            'long_description' => ['nullable', 'string', 'max:12000'],
            'origin' => ['nullable', 'string', 'max:80'],
            'packaging' => ['nullable', 'string', 'max:80'],
            'moq' => ['nullable', 'string', 'max:80'],
            'info' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in($statuses)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'image_alt' => ['required', 'string', 'max:160'],
            'hover_image_alt' => ['nullable', 'string', 'max:160'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'qr_path' => ['nullable', 'string', 'max:2048'],
            'image' => [$product ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'hover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'gallery.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'gallery_alt.*' => ['nullable', 'string', 'max:160'],
        ]);
    }

    protected function qrPath(Request $request, QrAddress $qr, ?Product $product = null): ?string
    {
        $value = trim((string) $request->input('qr_path'));

        if ($value === '') {
            return null;
        }

        try {
            return $qr->normalize($value, $product?->id);
        } catch (ValidationException $exception) {
            throw $exception;
        }
    }

    protected function storeGallery(Request $request, Product $product, ImageService $images): void
    {
        if (! $request->hasFile('gallery')) {
            return;
        }

        $start = (int) $product->mediaFor('gallery')->max('sort_order');
        $prefix = trim((string) $request->input('gallery_alt')) ?: $product->name;
        foreach ($request->file('gallery') as $index => $file) {
            $alt = $prefix.' image '.($index + 1);
            $product->media()->save($images->storeUpload($file, 'gallery', $alt, ++$start));
        }
    }
}
