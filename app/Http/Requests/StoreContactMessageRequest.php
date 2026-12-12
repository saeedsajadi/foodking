<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categories = Category::query()->where('is_active', true)->pluck('slug')->all();

        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'company' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'destination_country' => ['nullable', 'string', 'max:80'],
            'product_interest' => ['required', 'string', Rule::in(array_merge($categories, ['mixed']))],
            'product_slug' => ['nullable', 'string', 'max:120'],
            'estimated_volume' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:5000'],
            'website' => ['nullable', 'string', 'max:0'],
            'form_started_at' => ['required', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => trim((string) $this->input('full_name')),
            'company' => trim((string) $this->input('company')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'destination_country' => trim((string) $this->input('destination_country')) ?: null,
            'estimated_volume' => trim((string) $this->input('estimated_volume')) ?: null,
            'message' => trim((string) $this->input('message')) ?: null,
        ]);
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if (filled($this->input('website'))) {
                    $validator->errors()->add('website', 'This submission could not be accepted.');
                }

                try {
                    $started = (int) Crypt::decryptString((string) $this->input('form_started_at'));
                } catch (\Throwable) {
                    $validator->errors()->add('form_started_at', 'This form has expired. Please try again.');

                    return;
                }

                $elapsed = now()->timestamp - $started;
                if ($elapsed < 3 || $elapsed > 86400) {
                    $validator->errors()->add('form_started_at', 'This form has expired. Please try again.');
                }

                if ($this->filled('product_slug')) {
                    $exists = Product::query()
                        ->published()
                        ->where('slug', $this->input('product_slug'))
                        ->exists();
                    if (! $exists) {
                        $validator->errors()->add('product_slug', 'The selected product is no longer available.');
                    }
                }
            },
        ];
    }

    protected function redirectTo(): string
    {
        return route('home').'#wholesale';
    }
}
