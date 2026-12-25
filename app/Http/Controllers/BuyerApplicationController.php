<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBuyerApplicationRequest;
use App\Models\Buyer\Lead;
use App\Models\GlobalSetting;
use App\Support\FrontendSeo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BuyerApplicationController extends Controller
{
    public function community(): View
    {
        $settings = GlobalSetting::current();
        $seo = FrontendSeo::resolve($settings, 'community', []);
        $seo['image'] = asset('assets/videos/community-poster.webp');

        return view('buyer.community', [
            'settings' => $settings, 'site' => $settings->general, 'seo' => $seo,
            ...$this->videoSources(),
        ]);
    }

    public function create(): View
    {
        return view('buyer.apply', ['settings' => GlobalSetting::current(), ...$this->videoSources()]);
    }

    private function videoSources(): array
    {
        // PHP's development server ignores Range requests for static files.
        $video = fn (int $height) => PHP_SAPI === 'cli-server'
            ? route('buyer.video', $height)
            : asset("assets/videos/community-{$height}.mp4");

        return ['mobileVideo' => $video(540), 'desktopVideo' => $video(720)];
    }

    public function video(string $height): BinaryFileResponse
    {
        return response()->file(public_path("assets/videos/community-{$height}.mp4"), [
            'Content-Type' => 'video/mp4',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function store(StoreBuyerApplicationRequest $request): RedirectResponse
    {
        DB::transaction(fn () => Lead::create([
            ...$request->safe()->except('consent'),
            'source' => 'Website', 'status' => 'New', 'applied_at' => now(),
        ]));

        return to_route('buyer.apply')->with('applied', true);
    }
}
