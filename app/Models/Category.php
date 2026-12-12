<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    use Auditable;
    use ClearsSiteCache;

    protected $fillable = ['name', 'slug', 'sort_order', 'is_active'];

    protected $casts = ['sort_order' => 'integer', 'is_active' => 'boolean'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (blank($category->slug)) {
                $base = Str::slug($category->name) ?: 'category';
                $slug = $base;
                $i = 2;
                while (static::query()->where('slug', $slug)->when($category->exists, fn ($q) => $q->whereKeyNot($category->getKey()))->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $category->slug = $slug;
            }
        });
    }
}
