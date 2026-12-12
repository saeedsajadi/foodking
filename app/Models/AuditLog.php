<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id', 'event', 'auditable_type', 'auditable_id', 'description',
        'old_values', 'new_values', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        string $event,
        ?Model $model = null,
        ?string $description = null,
        ?array $old = null,
        ?array $new = null
    ): void {
        if (! auth()->check() && ! app()->runningUnitTests() && $event !== 'login_failed') {
            return;
        }

        $hidden = ['password', 'remember_token', 'app_authentication_secret'];

        self::query()->create([
            'user_id' => auth()->id(),
            'event' => $event,
            'auditable_type' => $model ? $model::class : null,
            'auditable_id' => $model?->getKey(),
            'description' => $description ? Str::limit($description, 255) : null,
            'old_values' => $old ? Arr::except($old, $hidden) : null,
            'new_values' => $new ? Arr::except($new, $hidden) : null,
            'ip_address' => request()?->ip(),
            'user_agent' => Str::limit((string) request()?->userAgent(), 500),
        ]);
    }
}
