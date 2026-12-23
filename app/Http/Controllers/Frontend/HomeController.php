<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\View\View;

class HomeController extends SiteController
{
    public function __invoke(): View
    {
        return view('pages.home', $this->amazonSeoPage('home'));
    }
}
