<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\ClearsSiteCache;
use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use Auditable;
    use ClearsSiteCache;
    use HasMedia;

    protected $fillable = ['alt', 'sort_order', 'is_active'];

    protected $casts = ['sort_order' => 'integer', 'is_active' => 'boolean'];
}
