<?php

namespace App\Http\Controllers;

use App\Models\Buyer\Product;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductGuideController extends Controller
{
    public function __invoke(Product $product): BinaryFileResponse
    {
        Gate::authorize('view', $product);
        $disk = Storage::disk('local');
        abort_unless($product->hasPdfGuide() && $disk->exists($product->guide_path)
            && mime_content_type($disk->path($product->guide_path)) === 'application/pdf', 404);

        return response()->file($disk->path($product->guide_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="product-guide-'.$product->id.'.pdf"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ])->setPrivate();
    }
}
