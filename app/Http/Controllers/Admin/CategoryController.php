<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::query()->withCount('products')->orderBy('sort_order')->orderBy('name')->paginate(25);

        return view('admin.catalog.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.catalog.categories.form', ['category' => new Category]);
    }

    public function store(Request $request)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9-]+$/', Rule::unique('categories', 'slug')],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);

        $category = Category::query()->create([
            'name' => $data['name'],
            'slug' => $data['slug'] ?: null,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($data['sort_order'] ?? (Category::query()->max('sort_order') + 1)),
        ]);
        AuditLog::record('created', $category, 'Created category');

        return redirect()->route('admin.categories.index')->with('status', 'Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.catalog.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorize('manage-content');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9-]+$/', Rule::unique('categories', 'slug')->ignore($category)],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);

        $category->update([
            'name' => $data['name'],
            'slug' => $data['slug'] ?: $category->slug,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($data['sort_order'] ?? $category->sort_order),
        ]);
        AuditLog::record('updated', $category, 'Updated category');

        return redirect()->route('admin.categories.index')->with('status', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $this->authorize('manage-content');

        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'Reassign or delete this category’s products first.']);
        }

        $category->delete();
        AuditLog::record('deleted', $category, 'Deleted category');

        return redirect()->route('admin.categories.index')->with('status', 'Category deleted.');
    }
}
