<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class TradeTerm extends Model
{
    use Auditable;
    use ClearsSiteCache;

    protected $fillable = ['label', 'value', 'sort_order', 'is_active'];

    protected $casts = ['sort_order' => 'integer', 'is_active' => 'boolean'];
}
