<!DOCTYPE html>
<html data-wf-page="@yield('wf_page', '6af21d14c5d36e744d4eaf42')" data-wf-site="6af21d12c5d36e744d4eaf0b" lang="en">
  <head>
    <meta charset="utf-8"/>
    @include('partials.seo')
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <meta content="Webflow" name="generator"/>
    <link href="{{ asset('assets/css/webflow.css') }}" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css?v=shelfwing-2') }}"/>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/shelfwing-touch.png') }}"/>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('styles')
  </head>
  <body>
    @if (request()->routeIs('home', 'about'))
      <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <defs>
          <g id="seo-search" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <circle cx="10" cy="10" r="6.5"/><path d="M15 15l6 6"/>
          </g>
        </defs>
      </svg>
    @endif
    <div class="page-wrapper">

      @hasSection('page_header')
        <div class="page-top">
          @include('partials.header')
          @yield('page_header')
        </div>
      @else
        @include('partials.header')
      @endif
      @yield('content')
      @include('partials.footer')
    </div>
    <script src="{{ asset('assets/js/vendor/jquery.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/js/vendor/webflow.core.js') }}" type="text/javascript"></script>
    <script src="{{ asset(request()->routeIs('home') || (isset($stories) && $stories->isNotEmpty()) ? 'assets/js/vendor/webflow.home.js' : 'assets/js/vendor/webflow.pages.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/js/vendor/gsap.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/js/vendor/SplitText.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/js/vendor/ScrollTrigger.min.js') }}" type="text/javascript"></script>
    @if (request()->routeIs('home'))
    <script src="{{ asset('assets/js/seo-hero.js') }}"></script>
    <script src="{{ asset('assets/js/visibility.js') }}"></script>
    <script src="{{ asset('assets/js/listing-audit.js') }}"></script>
    <script src="{{ asset('assets/js/results.js') }}"></script>
    @endif
  </body>
</html>
