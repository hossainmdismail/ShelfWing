@extends('layouts.app')
@section('wf_page', '6af2f8c23c354b00845263e0')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/privacy.css') }}">
@endpush

@section('page_header')
<header class="page-header">
    <div class="container">
        <div class="ph-stack">
            <div class="breadcrumb">
                <div class="tag-dot tag-dot-lime"></div>
                <a href="{{ route('home') }}" class="breadcrumb-link">Home</a>
                <div>/</div>
                <div class="breadcrumb-current">{{ $policy['title'] }}</div>
            </div>
            <div class="ph-row">
                <h1 class="ph-title">{{ $policy['title'] }}</h1>
                <p class="ph-desc">{{ $policy['description'] }}</p>
            </div>
        </div>
    </div>
</header>
@endsection

@section('content')
<section class="section is-compact privacy" id="policy">
    <div class="container">
        <div class="privacy-links">
            <span>Effective <time datetime="2026-12-25">December 25, 2026</time></span>
            <a href="#requests-and-appeals">Make a privacy request ↓</a>
            <a href="{{ route($community ? 'privacy' : 'community.privacy') }}">{{ $community ? 'Website Privacy Policy' : 'Community Privacy Policy' }} ↗</a>
        </div>
        <details>
            <summary>On this page</summary>
            <nav aria-label="Policy sections">
                @foreach($sections as $heading => $paragraphs)
                    <a href="#{{ Str::slug($heading) }}">{{ $heading }}</a>
                @endforeach
                <a href="#privacy-contact">Contact us</a>
            </nav>
        </details>
        @foreach($sections as $heading => $paragraphs)
            <article class="version-row" id="{{ Str::slug($heading) }}">
                <div class="version-meta"><span class="version-tag">{{ sprintf('%02d', $loop->iteration) }}</span></div>
                <div class="version-notes">
                    <h2 class="text-h4">{{ $heading }}</h2>
                    @foreach($paragraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                    @if($heading === 'Requests and appeals')
                        <a href="#privacy-contact">Contact ShelfWing ↓</a>
                    @endif
                </div>
            </article>
        @endforeach
        <div class="version-row" id="privacy-contact">
            <div class="version-meta"><a href="#policy">Back to top ↑</a></div>
            <div class="version-notes">
                <h2 class="text-h4">Contact {{ $site['site_name'] }}</h2>
                <p>For privacy questions, requests or appeals, email <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a> or use our <a href="{{ route('contact') }}">contact form</a>.</p>
            </div>
        </div>
    </div>
</section>
@endsection
