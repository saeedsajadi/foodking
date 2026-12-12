<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'new_messages' => ContactMessage::query()->where('status', 'new')->count(),
            'unread_messages' => ContactMessage::query()->unread()->count(),
            'published_products' => Product::query()->where('status', ProductStatus::Published)->count(),
            'draft_products' => Product::query()->where('status', ProductStatus::Draft)->count(),
            'categories' => Category::query()->count(),
            'media' => Media::query()->count(),
        ];

        $recentMessages = ContactMessage::query()->latest()->limit(5)->get();
        $recentAudit = AuditLog::query()->with('user')->latest()->limit(8)->get();

        $health = [
            'products_without_long_description' => Product::query()->where('status', ProductStatus::Published)->where(fn ($q) => $q->whereNull('long_description')->orWhere('long_description', ''))->count(),
            'products_without_seo' => Product::query()->where('status', ProductStatus::Published)->where(fn ($q) => $q->whereNull('meta_title')->orWhere('meta_title', ''))->count(),
            'products_without_qr' => Product::query()->where('status', ProductStatus::Published)->whereNull('qr_path')->count(),
            'unread_messages' => $stats['unread_messages'],
        ];

        return view('admin.dashboard', compact('stats', 'recentMessages', 'recentAudit', 'health'));
    }
}
