<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Redirect;
use App\Services\QrAddress;

class QrRedirectController extends Controller
{
    public function show(string $code, QrAddress $qr)
    {
        $path = $qr->qrPathForCode($code);

        $redirect = Redirect::query()->where('from_path', $path)->first();
        if ($redirect) {
            return redirect()->to($redirect->to_path, $redirect->status_code);
        }

        $product = Product::query()
            ->published()
            ->where('qr_path', $path)
            ->firstOrFail();

        return redirect()->to($product->url(), 301);
    }
}
