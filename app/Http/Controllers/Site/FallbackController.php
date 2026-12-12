<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Redirect;
use App\Services\QrAddress;
use Illuminate\Http\Request;

class FallbackController extends Controller
{
    public function __invoke(Request $request, QrAddress $qr)
    {
        $path = $qr->normalizeRequestPath($request->path());

        $redirect = Redirect::query()->where('from_path', $path)->first();
        if ($redirect) {
            return redirect()->to($redirect->to_path, $redirect->status_code);
        }

        $product = Product::query()
            ->published()
            ->where('qr_path', $path)
            ->first();

        if ($product) {
            return redirect()->to($product->url(), 301);
        }

        return response()->view('errors.404', [
            'headerStartsScrolled' => true,
            'seo' => [
                'title' => 'Page not found — Food King',
                'description' => 'The page you are looking for could not be found.',
                'canonical' => null,
                'noindex' => true,
            ],
        ], 404);
    }
}
