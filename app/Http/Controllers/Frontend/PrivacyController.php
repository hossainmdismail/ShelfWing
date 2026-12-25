<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Contracts\View\View;

class PrivacyController extends SiteController
{
    public function __invoke(): View
    {
        $community = request()->routeIs('community.privacy');
        $policy = trans($community ? 'privacy.community' : 'privacy.privacy');

        return view('pages.privacy', $this->shared($community ? 'community.privacy' : 'privacy') + [
            'policy' => $policy,
            'sections' => $policy['sections'] + trans('privacy.common'),
            'community' => $community,
        ]);
    }
}
