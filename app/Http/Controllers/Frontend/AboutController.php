<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\View\View;

class AboutController extends SiteController
{
    public function __invoke(): View
    {
        return view('pages.about', $this->amazonSeoPage('about'));
    }
}
