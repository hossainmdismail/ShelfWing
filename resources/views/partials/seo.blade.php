    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="robots" content="{{ $seo['robots'] }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">
    <link rel="icon" href="{{ $settings->favicon() }}">
    <meta property="og:type" content="{{ $seo['type'] }}">
    <meta property="og:site_name" content="{{ $site['site_name'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    <meta name="twitter:card" content="summary_large_image">
    @foreach (['title' => 'social_title', 'description' => 'social_description', 'image' => 'image'] as $property => $key)
        <meta property="og:{{ $property }}" content="{{ $seo[$key] }}">
        <meta name="twitter:{{ $property }}" content="{{ $seo[$key] }}">
    @endforeach
    @if ($seo['verification'])
        <meta name="google-site-verification" content="{{ $seo['verification'] }}">
    @endif
    <script type="application/ld+json">{!! Illuminate\Support\Js::encode($seo['schema']) !!}</script>
