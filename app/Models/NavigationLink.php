<?php

namespace App\Models;

use App\Enums\NavigationLocation;
use App\Models\Concerns\Auditable;
use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class NavigationLink extends Model
{
    use Auditable;
    use ClearsSiteCache;

    protected $fillable = ['location', 'label', 'href', 'sort_order', 'is_active', 'open_in_new_tab'];

    protected $casts = [
        'location' => NavigationLocation::class,
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'open_in_new_tab' => 'boolean',
    ];
}
