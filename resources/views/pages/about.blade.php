@extends('layouts.app')
@section('wf_page', '6af2854734e29c9d0ca1339e')

@section('page_header')
        <header class="page-header">
          <div class="container">
            <div class="ph-stack">
              <div class="breadcrumb">
                <div class="tag-dot tag-dot-lime"></div>
                <a href="{{ route('home') }}" class="breadcrumb-link">Home</a>
                <div>/</div>
                <div class="breadcrumb-current">About us</div>
              </div>
              <div class="ph-row">
                <h1 class="ph-title">About<br/>{{ $site['site_name'] }}</h1>
                <p class="ph-desc">{{ $servicesIntro }}</p>
              </div>
            </div>
          </div>
        </header>
@endsection

@section('content')
      <!-- Story -->
      <section id="story" class="section">
        <div class="container">
          <div class="section-stack">
            <div class="story-media">
              <img src="{{ asset('assets/images/about-office.webp') }}" alt="Team members meeting around an office table" width="1083" height="1300" sizes="100vw" srcset="{{ asset('assets/images/about-office-p-500.webp') }} 500w, {{ asset('assets/images/about-office-p-800.webp') }} 800w, {{ asset('assets/images/about-office-p-1080.webp') }} 1080w, {{ asset('assets/images/about-office.webp') }} 1083w" class="media-cover"/>
              <div class="story-chip">{{ $site['tagline'] ?? 'Amazon SEO & Listing Optimization' }}</div>
            </div>
            <div class="story-row">
              <div class="section-head">
                <div class="tag-light">
                  <div class="tag-dot tag-dot-lime"></div>
                  <div>Our focus</div>
                </div>
                <h2 class="heading-h2">What Shoppers <span class="text-accent is-block">Look For</span></h2>
              </div>
              <div class="story-text">
                <p class="story-p">In our sample audit, “{{ $audit['original'] }}” becomes “@include('partials.audit-title')”. The new title tells shoppers what the bottle is made of and how they can carry it.</p>
                <p class="story-p">At {{ $site['site_name'] }}, we look at search terms, competing listings and customer reviews to learn what shoppers want to know. Then we help you decide what belongs in the title, what needs a bullet point and what shoppers can learn from a photo.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      @include('partials.partners')

      @include('partials.seo-stats')

      <section id="principles" class="section section-forest">
        <div class="container">
          <div class="services-row">
            <div class="principles-intro">
              <div class="tag-light is-dark">
                <div class="tag-dot tag-dot-lime"></div>
                <div>Core services</div>
              </div>
              <h2 class="heading-h2 is-inverse">Amazon SEO for <span class="text-lime is-block">Every Stage of Growth.</span></h2>
              <p class="intro-text-inverse">We help sellers understand why shoppers miss a listing, what makes them click and what helps them decide to buy.</p>
              <div class="mega-block">
                <div class="mega-stat">{{ sprintf('%02d', count($services)) }}</div>
                <a class="mega-caption" href="{{ route('home') }}#services">Explore all services →</a>
              </div>
            </div>
            <div class="principles-grid">
              @foreach ($services as $service)
                <div class="principle{{ $loop->first ? '' : ' is-'.$loop->iteration }}">
                  <div class="principle-num">0{{ $loop->iteration }}</div>
                  <h3 class="heading-h3 is-inverse">{{ $service['title'] }}</h3>
                  <p class="principle-text">{{ $service['description'] }}</p>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </section>

      <!-- Our SEO Process -->
      <section id="milestones" class="section">
        <div class="container">
          <div class="section-stack">
            <div class="head-row">
              <div class="section-head">
                <div class="tag-light">
                  <div class="tag-dot tag-dot-lime"></div>
                  <div>Our SEO Process</div>
                </div>
                <h2 class="heading-h2">How We Improve Your <span class="text-accent is-block">Amazon Visibility.</span></h2>
              </div>
              <p class="head-text">{{ $processIntro }}</p>
            </div>
            <div class="timeline seo-timeline">
              @foreach ($process as $step)
                <div @class(['milestone', 'is-current' => $loop->last])>
                  <div class="milestone-year"><span @class(['text-accent' => $loop->last])>0{{ $loop->iteration }}</span></div>
                  <div class="milestone-title">{{ $step['title'] }}</div>
                  <p class="milestone-text">{{ $step['description'] }}</p>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </section>

      <!-- Team -->
      <section id="advisors" class="section section-paper">
        <div class="container">
          <div class="section-stack">
            <div class="head-row">
              <div class="section-head">
                <div class="tag-light">
                  <div class="tag-dot tag-dot-lime"></div>
                  <div>Our people</div>
                </div>
                <h2 class="heading-h2 h2-m">The People Behind <span class="text-accent">Every Listing</span> We Build</h2>
              </div>
              <div class="head-right">
                <p class="text-body">Researchers, writers and analysts work together on each product, from the first search term to the monthly report.</p>
                <div class="hero-ctas">
                  <a data-wf--button--variant="primary" href="{{ route('home') }}#services" class="button-primary">
                    <div class="button-text-wrap">
                      <div class="button-text">Explore services</div>
                      <div aria-hidden="true" class="button-text">Explore services</div>
                    </div>
                  </a>
                  <a data-wf--button--variant="outline" href="{{ route('home') }}#listing-audit" class="button-primary w-variant-8ef8b62d-1085-5fe7-ed93-88e75887a4af">
                    <div class="button-text-wrap">
                      <div class="button-text">See a sample audit</div>
                      <div aria-hidden="true" class="button-text">See a sample audit</div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
            <div class="grid-4">
              <div class="team-member">
                <div class="team-card">
                  <img src="{{ asset('assets/images/team-amelia.avif') }}" loading="lazy" width="600" height="800" alt="" srcset="{{ asset('assets/images/team-amelia-p-500.avif') }} 500w, {{ asset('assets/images/team-amelia.avif') }} 600w" sizes="100vw" class="media-cover"/>
                  <div class="team-info">
                    <div class="stat-item">
                      <div class="team-name">Research</div>
                      <div class="text-small">Keyword strategy</div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="team-member is-offset">
                <div class="team-card">
                  <img src="{{ asset('assets/images/team-daniel.webp') }}" loading="lazy" width="600" height="800" alt="" srcset="{{ asset('assets/images/team-daniel-p-500.webp') }} 500w, {{ asset('assets/images/team-daniel.webp') }} 600w" sizes="100vw" class="media-cover"/>
                  <div class="team-info is-lime">
                    <div class="stat-item">
                      <div class="team-name">Copywriting</div>
                      <div class="text-small is-dark">Titles and bullets</div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="team-member">
                <div class="team-card">
                  <img src="{{ asset('assets/images/team-sophie.avif') }}" loading="lazy" width="640" height="800" alt="" srcset="{{ asset('assets/images/team-sophie-p-500.avif') }} 500w, {{ asset('assets/images/team-sophie.avif') }} 640w" sizes="100vw" class="media-cover"/>
                  <div class="team-info">
                    <div class="stat-item">
                      <div class="team-name">Analytics</div>
                      <div class="text-small">Rank tracking</div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="team-member is-offset">
                <div class="team-card">
                  <img src="{{ asset('assets/images/team-marco.webp') }}" loading="lazy" width="600" height="800" alt="" srcset="{{ asset('assets/images/team-marco-p-500.webp') }} 500w, {{ asset('assets/images/team-marco.webp') }} 600w" sizes="100vw" class="media-cover"/>
                  <div class="team-info">
                    <div class="stat-item">
                      <div class="team-name">Strategy</div>
                      <div class="text-small">Account planning</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      @include('partials.stories')

      @include('partials.insights')

      @include('partials.faqs')

@endsection
