<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Models\Concerns\Auditable;
use App\Models\Concerns\ClearsSiteCache;
use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use Auditable;
    use ClearsSiteCache;
    use HasMedia;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'long_description', 'origin',
        'packaging', 'moq', 'info', 'is_featured', 'status', 'sort_order',
        'image_alt', 'hover_image_alt', 'meta_title', 'meta_description', 'qr_path',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'status' => ProductStatus::class,
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function contactMessages(): HasMany
    {
        return $this->hasMany(ContactMessage::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ProductStatus::Published)
            ->whereHas('category', fn (Builder $q) => $q->where('is_active', true));
    }

    public function isPublished(): bool
    {
        return $this->status === ProductStatus::Published && $this->category?->is_active;
    }

    public function imageUrl(?string $conversion = null, ?string $fallback = null): ?string
    {
        return $this->mediaUrl('image', $conversion, $fallback);
    }

    public function hoverImageUrl(?string $conversion = null): ?string
    {
        return $this->mediaUrl('hover_image', $conversion) ?? $this->imageUrl($conversion);
    }

    public function gallery()
    {
        return $this->media->where('collection', 'gallery')->values();
    }

    public function url(): string
    {
        return route('products.show', $this);
    }

    public function ctaUrl(): string
    {
        return route('home', ['product' => $this->slug]).'#wholesale';
    }

    public function qrUrl(): ?string
    {
        return $this->qr_path ? url($this->qr_path) : null;
    }

    public function seoTitle(): string
    {
        return $this->meta_title
            ?: $this->name.' — '.$this->category->name.', '.SiteSetting::current()->site_name;
    }

    public function seoDescription(): string
    {
        return $this->meta_description ?: Str::limit(strip_tags($this->description), 155);
    }

    public function detailRows(): array
    {
        return array_filter([
            'Origin' => $this->origin,
            'Packaging' => $this->packaging,
            'MOQ' => $this->moq,
            'Details' => $this->info,
        ], fn ($value) => filled($value));
    }

    public function relatedProducts(int $limit = 3)
    {
        return static::query()
            ->published()
            ->where('category_id', $this->category_id)
            ->whereKeyNot($this->getKey())
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if (blank($product->slug)) {
                $base = Str::slug($product->name) ?: 'product';
                $slug = $base;
                $i = 2;
                while (static::query()->where('slug', $slug)->when($product->exists, fn ($q) => $q->whereKeyNot($product->getKey()))->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $product->slug = $slug;
            }
        });

        static::updated(function (Product $product) {
            if ($product->wasChanged('slug')) {
                $old = $product->getOriginal('slug');
                if ($old && $old !== $product->slug) {
                    Redirect::query()->updateOrCreate(
                        ['from_path' => '/products/'.$old],
                        ['to_path' => '/products/'.$product->slug, 'status_code' => 301]
                    );
                }
            }

            if ($product->wasChanged('qr_path')) {
                $old = $product->getOriginal('qr_path');
                if ($old) {
                    Redirect::query()->updateOrCreate(
                        ['from_path' => $old],
                        ['to_path' => '/products/'.$product->slug, 'status_code' => 301]
                    );
                }
            }
        });

        static::deleted(function (Product $product) {
            if ($product->qr_path) {
                Redirect::query()->updateOrCreate(
                    ['from_path' => $product->qr_path],
                    ['to_path' => '/#catalog', 'status_code' => 301]
                );
            }
        });
    }
}
