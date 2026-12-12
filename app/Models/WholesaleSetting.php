<?php

namespace App\Models;

use App\Models\Concerns\ClearsSiteCache;
use Illuminate\Database\Eloquent\Model;

class WholesaleSetting extends Model
{
    use ClearsSiteCache;

    protected $fillable = [
        'eyebrow', 'heading', 'heading_accent', 'body', 'submit_label', 'success_title',
        'success_body', 'reset_label', 'mixed_option_label', 'form_copy',
    ];

    protected $casts = ['form_copy' => 'array'];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'submit_label' => 'Request a Quotation',
            'success_title' => 'Thank you',
            'reset_label' => 'Send another enquiry',
            'mixed_option_label' => 'Mixed / Not sure yet',
            'form_copy' => self::defaultFormCopy(),
        ]);
    }

    public static function defaultFormCopy(): array
    {
        return [
            'labels' => [
                'full_name' => 'Full name',
                'company' => 'Company',
                'email' => 'Email',
                'destination_country' => 'Destination country (optional)',
                'product_interest' => 'Product of interest',
                'estimated_volume' => 'Estimated volume',
                'message' => 'Message',
            ],
            'placeholders' => [
                'full_name' => 'Your name',
                'company' => 'Company name',
                'email' => 'you@company.com',
                'destination_country' => 'e.g. Germany',
                'product_interest' => 'Select a category',
                'estimated_volume' => 'e.g. 20 MT / month',
                'message' => 'Tell us about your market and requirements',
            ],
        ];
    }

    public function label(string $key): string
    {
        return $this->form_copy['labels'][$key] ?? self::defaultFormCopy()['labels'][$key] ?? $key;
    }

    public function placeholder(string $key): string
    {
        return $this->form_copy['placeholders'][$key] ?? self::defaultFormCopy()['placeholders'][$key] ?? '';
    }
}
