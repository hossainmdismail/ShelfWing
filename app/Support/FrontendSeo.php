<?php

namespace App\Support;

use App\Models\GlobalSetting;
use App\Models\JournalPost;

class FrontendSeo
{
    public static function resolve(GlobalSetting $settings, string $key, array $socials, ?JournalPost $post = null): array
    {
        $site = $settings->general;
        $seo = array_filter($settings->seo, filled(...));
        $name = $site['site_name'];
        $title = $seo[$key.'_title'] ?? $seo['title'] ?? implode(' | ', array_filter([$name, $site['tagline'] ?? null]));
        $description = $seo[$key.'_description'] ?? $seo['description'] ?? $site['tagline'] ?? $name;
        $base = rtrim($seo['canonical_base'] ?? config('app.url'), '/').'/';
        $canonical = $base.ltrim(route($key, $post ? [$post->slug] : [], absolute: false), '/');
        if (in_array($key, ['privacy', 'community.privacy'], true)) {
            $policy = trans($key === 'privacy' ? 'privacy.privacy' : 'privacy.community');
            $title = $policy['title'].' | '.$name;
            $description = $policy['description'];
        }
        if ($key === 'community') {
            $title = $name.' Community | Try new products';
            $description = 'Explore the '.$name.' buyer community. Find out how product matching works, compare membership tiers and apply to join for free.';
        }
        if ($key === 'about') {
            $title = $seo['about_title'] ?? 'About '.$name.' | Amazon SEO';
            $description = $seo['about_description'] ?? 'Learn how '.$name.' helps Amazon sellers research keywords, write clearer product listings and track organic search performance.';
        }
        if ($key === 'contact') {
            $title = $seo['contact_title'] ?? 'Contact '.$name.' | Amazon SEO';
            $description = $seo['contact_description'] ?? 'Contact '.$name.' to request a free Amazon listing audit, book a call or ask about Amazon SEO services.';
        }
        if ($key === 'journal.index') {
            $title = 'Journal | '.$name;
            $description = 'Read the latest articles and guides from '.$name.'.';
            if (request()->integer('page') > 1) {
                $canonical .= '?page='.request()->integer('page');
            }
        }
        if ($post) {
            $title = $post->meta_title ?: $post->title.' | '.$name;
            $description = $post->meta_description ?: $post->summary();
        }
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                array_filter([
                    '@type' => 'Organization', '@id' => $base.'#organization', 'name' => $name,
                    'url' => $base, 'logo' => $settings->logo(), 'sameAs' => array_values($socials),
                    'email' => $site['email'] ?? null, 'telephone' => $site['phone'] ?? null,
                ]),
                ['@type' => 'WebSite', 'name' => $name, 'url' => $base, 'publisher' => ['@id' => $base.'#organization']],
                ['@type' => match ($key) {
                    'about' => 'AboutPage', 'contact' => 'ContactPage', default => 'WebPage'
                }, 'name' => $title, 'description' => $description, 'url' => $canonical],
            ],
        ];

        if ($post) {
            $schema['@graph'][] = [
                '@type' => 'BlogPosting', 'headline' => $post->title, 'url' => $canonical,
                'datePublished' => $post->published_at->toAtomString(),
                'author' => ['@type' => 'Person', 'name' => $post->author],
                'image' => $post->mediaUrl('cover'),
            ];
        }

        return [
            'type' => $post ? 'article' : 'website',
            'title' => $title, 'description' => $description, 'canonical' => $canonical,
            'robots' => $seo[$key.'_robots'] ?? $seo['robots'] ?? 'index,follow',
            'social_title' => $key !== 'home' ? $title : $seo[$key.'_title'] ?? $seo['social_title'] ?? $title,
            'social_description' => $key !== 'home' ? $description : $seo[$key.'_description'] ?? $seo['social_description'] ?? $description,
            'image' => $post ? $post->mediaUrl($post->social_image ? 'social_image' : 'cover') : $settings->media($seo[$key.'_image'] ?? $seo['social_image'] ?? null, 'shelfwing-share.png'),
            'verification' => $seo['google_verification'] ?? null,
            'schema' => $schema,
        ];
    }
}
