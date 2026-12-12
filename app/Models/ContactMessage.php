<?php

namespace App\Models;

use App\Enums\ContactStatus;
use App\Models\Concerns\Auditable;
use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ContactMessage extends Model
{
    use Auditable;
    use ClearsSiteCache;

    protected $fillable = [
        'reference', 'full_name', 'company', 'email', 'destination_country',
        'category_id', 'product_id', 'product_interest', 'product_name',
        'estimated_volume', 'message', 'status', 'assigned_to', 'source',
        'ip_address', 'user_agent', 'spam_reason', 'read_at', 'last_contacted_at',
    ];

    protected $casts = [
        'status' => ContactStatus::class,
        'read_at' => 'datetime',
        'last_contacted_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(InquiryNote::class)->latest();
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    public static function nextReference(): string
    {
        do {
            $reference = 'FK-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (static::query()->where('reference', $reference)->exists());

        return $reference;
    }

    protected static function booted(): void
    {
        static::creating(function (ContactMessage $message) {
            $message->reference ??= static::nextReference();
        });
    }
}
