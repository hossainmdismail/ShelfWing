<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ClientStory;
use App\Models\Faq;
use App\Models\GlobalSetting;
use App\Models\JournalPost;
use App\Models\PartnerLogo;
use App\Support\FrontendSeo;

abstract class SiteController extends Controller
{
    protected function shared(string $key, ?JournalPost $post = null): array
    {
        $settings = GlobalSetting::current();
        $site = $settings->general + GlobalSetting::HOME_DEFAULTS;
        $phone = preg_replace('/[^0-9+]/', '', $site['phone'] ?? '');
        if ($phone === '4155550148') {
            $phone = '+1'.$phone;
        }
        $socials = array_filter(array_intersect_key($site, array_flip(['facebook', 'linkedin', 'instagram', 'youtube', 'twitter'])));
        $seo = FrontendSeo::resolve($settings, $key, $socials, $post);

        return compact('phone', 'site', 'settings', 'socials', 'seo');
    }

    protected function amazonSeoPage(string $key): array
    {
        $logos = PartnerLogo::published()->get();
        $faqs = Faq::published()->get();
        $data = $this->shared($key);
        if ($faqs->isNotEmpty()) {
            $data['seo']['schema']['@graph'][] = [
                '@type' => 'FAQPage',
                'mainEntity' => $faqs->map(fn (Faq $faq) => [
                    '@type' => 'Question', 'name' => $faq->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
                ])->all(),
            ];
        }

        return [
            ...$data,
            'servicesIntro' => config('amazon.services_intro'),
            'services' => config('amazon.services'),
            'processIntro' => config('amazon.process_intro'),
            'process' => config('amazon.process'),
            'audit' => config('amazon.audit'),
            'symbols' => array_diff($logos->pluck('style')->all(), ['upload', 'caps', 'ring', 'dot']),
            'partners' => $logos->whereIn('placement', ['partners', 'both']),
            'strip' => $logos->whereIn('placement', ['stories', 'both']),
            'stories' => ClientStory::published()->get(),
            'posts' => JournalPost::orderByDesc('featured')->published()->limit(2)->get(),
            'faqs' => $faqs,
        ];
    }
}
