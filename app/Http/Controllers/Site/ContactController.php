<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\WholesaleSetting;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request)
    {
        $data = $request->validated();

        $product = null;
        if (! empty($data['product_slug'])) {
            $product = Product::query()->published()->where('slug', $data['product_slug'])->first();
        }

        $category = Category::query()->where('slug', $data['product_interest'])->where('is_active', true)->first();

        $message = ContactMessage::query()->create([
            'full_name' => $data['full_name'],
            'company' => $data['company'],
            'email' => $data['email'],
            'destination_country' => $data['destination_country'] ?? null,
            'category_id' => $category?->id,
            'product_id' => $product?->id,
            'product_interest' => $category?->name ?? ($data['product_interest'] === 'mixed' ? WholesaleSetting::current()->mixed_option_label : $data['product_interest']),
            'product_name' => $product?->name,
            'estimated_volume' => $data['estimated_volume'] ?? null,
            'message' => $data['message'] ?? null,
            'status' => 'new',
            'source' => 'web',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        return redirect()
            ->to(route('home').'#wholesale')
            ->with('contact_sent', true)
            ->with('contact_reference', $message->reference);
    }
}
