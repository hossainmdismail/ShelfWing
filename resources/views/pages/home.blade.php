@extends('layouts.app')

@section('content')
      <!-- Section Hero -->
      <section class="section-hero">
        <div class="container">
          <div class="hero-grid">
            <div class="hero-content">
              <div class="hero-announcement">
                <div class="tag-lime">
                  <div class="tag-dot"></div>
                  <div>New</div>
                </div>
                <div>2026 Wealth Outlook report is live</div>
              </div>
              <h1 class="heading-display hero-heading">Grow, Protect &amp; Pass On Your Wealth <span class="text-accent">With Clarity</span></h1>
              <p class="hero-text">Independent, fee-only advisors who turn your income, savings and goals into one calm, long-term plan.</p>
              <div class="hero-ctas">
                <a data-wf--button-arrow--variant="primary" href="{{ route('contact', ['interest' => 'call']) }}#contact-form" class="button-group w-inline-block">
                  <div class="button-primary">
                    <div class="button-text-wrap">
                      <div class="button-text">Book a consultation</div>
                      <div aria-hidden="true" class="button-text">Book a consultation</div>
                    </div>
                  </div>
                  <div class="arrow-button">
                    <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="Dark green arrow pointing diagonally upward to the right with rounded ends." class="icon-small"/>
                    <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" loading="lazy" alt="Thick lime green arrow pointing diagonally upward to the right with rounded ends." class="icon-small-light"/>
                  </div>
                </a>
                <a data-wf--button--variant="outline" href="#services" class="button-primary w-variant-8ef8b62d-1085-5fe7-ed93-88e75887a4af">
                  <div class="button-text-wrap">
                    <div class="button-text">How it works</div>
                    <div aria-hidden="true" class="button-text">How it works</div>
                  </div>
                </a>
              </div>
              <div class="hero-trust hero-partners">
                <div class="partner-badge">
                  <span class="partner-logo" aria-hidden="true"><img src="{{ asset('assets/images/seo-amazon.avif') }}" width="168" height="50" alt=""/>spn</span>
                  <span class="partner-label">Official Amazon <br/>SPN Partner</span>
                </div>
                <div class="partner-badge">
                  <span class="partner-logo partner-ads" aria-hidden="true"><img src="{{ asset('assets/images/seo-amazon.avif') }}" width="168" height="50" alt=""/>ads</span>
                  <span class="partner-label">Official Amazon <br/>Ads Partner</span>
                </div>
              </div>
            </div>
            <div class="hero-visual seo-map" role="group" aria-label="Amazon SEO example for a $24.99 insulated water bottle rated 4.6 from 2,184 ratings. Organic rank improves from 18 to 4, ACoS drops from 32% to 18%, and monthly sales grow 68% to $124.5K.">
              <svg width="0" height="0" style="position:absolute" aria-hidden="true">
                <defs>
                  <g id="seo-cart" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 4h3l3 12h11m-13-9h15l-2 6H8"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/>
                  </g>
                  <path id="seo-link" pathLength="1" d="M110 0C110 25 140 15 140 42"/>
                </defs>
              </svg>
              <div class="seo-row">
                <div class="seo-metric" data-metric="keywords">
                  <strong><svg viewBox="0 0 24 24"><use href="#seo-search"/></svg>Find Winning Keywords</strong>
                  <div class="seo-keyword">leakproof bottle 32oz<i></i></div>
                  <div class="seo-keyword">gym water bottle<i></i></div>
                </div>
                <div class="seo-metric" data-metric="acos">
                  <strong><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 10h5l9-5v14l-9-5H2zM7 14l2 7M19 8l3-3m-3 7h4m-4 4 3 3"/></svg>Lower Your ACoS</strong>
                  <div class="seo-change">ACoS <s>32%</s> <span>→</span> <b>18%</b></div>
                </div>
              </div>
              <svg class="seo-connector" viewBox="0 0 560 42">
                  <g class="seo-network">
                    <g data-line="keywords">
                      <use href="#seo-link" class="seo-wire"/>
                      <use href="#seo-link" class="seo-flow"/>
                      <circle cx="140" cy="36" r="5"/>
                    </g>
                    <g data-line="acos" transform="translate(560 0) scale(-1 1)">
                      <use href="#seo-link" class="seo-wire"/>
                      <use href="#seo-link" class="seo-flow"/>
                      <circle cx="140" cy="36" r="5"/>
                    </g>
                  </g>
              </svg>
              <div class="seo-listing">
                <svg class="seo-frame" aria-hidden="true">
                  <rect width="100%" height="100%" rx="6%" pathLength="1"/>
                </svg>
                <div class="seo-tag">Amazon SEO + Growth Engine</div>
                <div class="seo-header">
                  <img src="{{ asset('assets/images/seo-amazon.avif') }}" alt="Amazon" width="96" height="29"/>
                  <div><span>insulated water bottle</span><svg viewBox="0 0 24 24"><use href="#seo-search"/></svg></div>
                  <svg viewBox="0 0 24 24"><use href="#seo-cart"/></svg>
                  <svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </div>
                <div class="seo-product">
                  <div class="seo-thumbs">
                    <img src="{{ asset('assets/images/seo-front.avif') }}" alt=""/>
                    <img src="{{ asset('assets/images/seo-lid.avif') }}" alt=""/>
                    <img src="{{ asset('assets/images/seo-finish.avif') }}" alt=""/>
                    <img src="{{ asset('assets/images/seo-outdoor.avif') }}" alt=""/>
                  </div>
                  <div class="seo-photo">
                    <img src="{{ asset('assets/images/seo-bottle.avif') }}" alt="Blue insulated steel water bottle"/>
                    <strong class="seo-rank">↗ Rank #4</strong>
                    <span>✓ Brand protected</span>
                  </div>
                  <div class="seo-info">
                    <strong>Insulated Steel Water Bottle, 32 oz — Leakproof Lid</strong>
                    <div class="seo-rating"><span>★★★★★</span> 4.6 · 2,184 ratings</div>
                    <b>$24.99</b>
                    <em>✓ prime</em>
                    <small>FREE Returns ⌄</small>
                    <div class="seo-buy"><svg viewBox="0 0 24 24"><use href="#seo-cart"/></svg>Add to Cart</div>
                  </div>
                </div>
              </div>
              <svg class="seo-connector" viewBox="0 0 560 42">
                  <g class="seo-network" transform="translate(0 42) scale(1 -1)">
                    <g data-line="rank">
                      <use href="#seo-link" class="seo-wire"/>
                      <use href="#seo-link" class="seo-flow"/>
                      <circle cx="140" cy="36" r="5"/>
                    </g>
                    <g data-line="sales" transform="translate(560 0) scale(-1 1)">
                      <use href="#seo-link" class="seo-wire"/>
                      <use href="#seo-link" class="seo-flow"/>
                      <circle cx="140" cy="36" r="5"/>
                    </g>
                  </g>
              </svg>
              <div class="seo-row">
                <div class="seo-metric" data-metric="rank">
                  <strong><svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none"><path d="M1 12Q12 -4 23 12Q12 28 1 12Z"/><circle cx="12" cy="12" r="4"/></svg>Rank Higher in Search</strong>
                  <div class="seo-change">Organic rank <s>#18</s> <span>→</span> <b>#4</b></div>
                </div>
                <div class="seo-metric seo-sales" data-metric="sales">
                  <strong><svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="4"><path d="M5 21V10m7 11V3m7 18v-7"/></svg>Grow Monthly Sales</strong>
                  <div class="seo-change"><b>$124.5K</b> <span>↑ 68%</span></div>
                  <svg viewBox="0 0 225 30" fill="none">
                    <defs>
                      <linearGradient id="seo-fill" x2="0" y2="1">
                        <stop stop-color="#1b4a40" stop-opacity=".28"/>
                        <stop offset="1" stop-color="#1b4a40" stop-opacity="0"/>
                      </linearGradient>
                    </defs>
                    <path fill="url(#seo-fill)" d="M2 28C40 26 44 14 80 19S120 16 151 13S198 13 219 4V30H2Z"/>
                    <path class="seo-trend" pathLength="1" d="M2 28C40 26 44 14 80 19S120 16 151 13S198 13 219 4" stroke="currentColor" stroke-width="2.5"/>
                    <circle cx="219" cy="4" r="4" fill="currentColor"/>
                  </svg>
                </div>
              </div>
              <div class="seo-benefits"><span>Higher Rankings</span><span>More Sales</span><span>Better Profits</span></div>
            </div>
          </div>
        </div>
      </section>

      @include('partials.partners')

      <!-- Customer pain points -->
      <section id="visibility" class="section section-paper" aria-labelledby="visibility-heading">
        <div class="container visibility-grid">
          <div class="rank-demo">
            <img class="rank-scene" loading="lazy" width="1196" height="1315" src="{{ asset('assets/images/medicube-scene.webp') }}" alt="Medicube facial cleanser on a stone pedestal"/>
            <svg class="rank-overlay" viewBox="0 0 600 660" aria-hidden="true">
              <defs>
                <clipPath id="result-crop"><rect width="138" height="138" rx="18"/></clipPath>
                <image id="cleanser-range" href="{{ asset('assets/images/cleanser-results.webp') }}" width="414" height="138"/>
              </defs>
              <g class="rank-query">
                <rect x="100" y="43" width="400" height="50" rx="25" fill="white"/>
                <g transform="translate(119 56)"><use href="#seo-search"/></g>
                <text x="164" y="75" font-size="21">medicube facial cleanser</text>
              </g>
              <g transform="translate(77 116)">
                <g class="rank-result">
                  <g clip-path="url(#result-crop)"><use href="#cleanser-range"/></g>
                  <text x="10" y="26">#1</text>
                </g>
              </g>
              <g transform="translate(231 116)">
                <g class="rank-result">
                  <g clip-path="url(#result-crop)"><use href="#cleanser-range" x="-138"/></g>
                  <text x="10" y="26">#2</text>
                </g>
              </g>
              <g transform="translate(385 116)">
                <g class="rank-result">
                  <g clip-path="url(#result-crop)"><use href="#cleanser-range" x="-276"/></g>
                  <text x="10" y="26">#3</text>
                </g>
              </g>
              <path class="rank-path" d="M475 385 Q460 443 370 457" stroke="white" stroke-width="2.5" stroke-dasharray="6 7" stroke-linecap="round" fill="none"/>
              <path class="rank-tip" d="M363 458l12-10 3 15z" fill="white"/>
              <g class="rank-page">
                <rect x="389" y="342" width="188" height="44" rx="18"/>
                <text x="483" y="371" font-size="20" text-anchor="middle">Page number <tspan data-page>1</tspan></text>
              </g>
            </svg>
            <div class="rank-score">
              <span>Organic rank</span>
              <strong aria-hidden="true" data-rank>#45</strong>
              <small>Example listing</small>
              <button type="button" class="rank-replay" aria-label="Replay example: organic rank improves from 200 to 45, page number 10 to 1" hidden>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M4 4v6h6M4 10a8 8 0 1 1 1 7"/>
                </svg>
              </button>
            </div>
            <span class="rank-description">Example ranking for Medicube facial cleanser, from #200 on page 10 to #45 on page 1.</span>
          </div>
          <div class="visibility-copy">
            <div class="tag-light"><span class="tag-dot tag-dot-lime"></span>The visibility gap</div>
            <h2 id="visibility-heading" class="heading-h2">Your Products Deserve <span class="text-accent">More Than Page Two.</span></h2>
            <p class="text-large">Shoppers are searching for products like yours. What’s keeping them from finding you?</p>
            <ul class="visibility-list" role="list">
              <li class="check-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#seo-search"/></svg>
                <div><h3 class="heading-h3">Buried in search</h3>Your listing is hard to find for key searches.</div>
              </li>
              <li class="check-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 9l12 5-5 1-1 6zM17 17l5 5M4 4l2 2M2 10h3M10 2v3M4 16l2-2M16 4l-2 2"/></svg>
                <div><h3 class="heading-h3">Too dependent on ads</h3>Sales slow down when you cut ad spend.</div>
              </li>
              <li class="check-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#seo-cart"/></svg>
                <div><h3 class="heading-h3">Clicks without sales</h3>Shoppers visit your listing but leave without buying.</div>
              </li>
              <li class="check-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 21v-8h6v8zm6 0V10h8v11zm8 0v-6h6v6zM12 1l1.2 2.4 2.7.4-2 1.9.5 2.6L12 7l-2.4 1.3.5-2.6-2-1.9 2.7-.4Z"/></svg>
                <div><h3 class="heading-h3">Competitors rank higher</h3>Similar products keep appearing ahead of yours.</div>
              </li>
            </ul>
            <a data-wf--button-arrow--variant="primary" href="{{ route('contact', ['interest' => 'audit']) }}#contact-form" class="button-group w-inline-block">
              <div class="button-primary">
                <div class="button-text-wrap">
                  <div class="button-text">Get My Free Amazon Audit</div>
                  <div aria-hidden="true" class="button-text">Get My Free Amazon Audit</div>
                </div>
              </div>
              <div class="arrow-button">
                <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="Dark green arrow pointing diagonally upward to the right with rounded ends." class="icon-small"/>
                <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" loading="lazy" alt="Thick lime green arrow pointing diagonally upward to the right with rounded ends." class="icon-small-light"/>
              </div>
            </a>
          </div>
        </div>
      </section>

      <!-- Core services -->
      <section id="services" class="section" aria-labelledby="services-heading">
        <div class="container services-row core-services">
          <div class="services-intro">
            <div class="section-head">
              <div class="tag-light"><span class="tag-dot tag-dot-lime"></span>Core services</div>
              <h2 id="services-heading" class="heading-h2">Amazon SEO <br/>for Every Stage <br/><span class="text-accent">of Growth.</span></h2>
            </div>
            <p class="text-body max-380">{{ $servicesIntro }}</p>
            <a data-wf--button-arrow--variant="primary" href="#services" class="button-group w-inline-block">
              <div class="button-primary">
                <div class="button-text-wrap">
                  <div class="button-text">Explore All Services</div>
                  <div aria-hidden="true" class="button-text">Explore All Services</div>
                </div>
              </div>
              <div class="arrow-button">
                <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="Dark green arrow pointing diagonally upward to the right with rounded ends." class="icon-small"/>
                <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" loading="lazy" alt="Thick lime green arrow pointing diagonally upward to the right with rounded ends." class="icon-small-light"/>
              </div>
            </a>
          </div>
          <div class="service-list-wrap core-accordion">
            <details class="core-service" name="amazon-services" open>
              <summary>
                <span class="core-index" aria-hidden="true">01</span>
                <h3 class="heading-h3">{{ $services['research']['title'] }}</h3>
                <span class="core-toggle" aria-hidden="true"></span>
              </summary>
              <div class="core-detail">
                <p class="text-body is-dark">{{ $services['research']['description'] }}</p>
                <table aria-label="{{ $services['research']['title'] }} example">
                  <thead><tr><th scope="col">Search term</th><th scope="col">Relevance</th></tr></thead>
                  <tbody>
                    <tr><td>insulated water bottle</td><td><span class="core-bar" role="img" aria-label="100% relevance" style="width: 100%"></span></td></tr>
                    <tr><td>travel water bottle</td><td><span class="core-bar" role="img" aria-label="64% relevance" style="width: 64%"></span></td></tr>
                    <tr><td>gym water bottle</td><td><span class="core-bar" role="img" aria-label="41% relevance" style="width: 41%"></span></td></tr>
                  </tbody>
                </table>
              </div>
            </details>
            <details class="core-service" name="amazon-services">
              <summary>
                <span class="core-index" aria-hidden="true">02</span>
                <h3 class="heading-h3">{{ $services['listing']['title'] }}</h3>
                <span class="core-toggle" aria-hidden="true"></span>
              </summary>
              <div class="core-detail">
                <p class="text-body is-dark">{{ $services['listing']['description'] }}</p>
                <table aria-label="{{ $services['listing']['title'] }} example">
                  <thead><tr><th scope="col">Listing element</th><th scope="col">Example copy</th></tr></thead>
                  <tbody>
                    <tr><td>Product title</td><td>32 oz insulated water bottle</td></tr>
                    <tr><td>Key feature</td><td>Leakproof flip lid</td></tr>
                    <tr><td>Use case</td><td>Fits in a gym bag</td></tr>
                  </tbody>
                </table>
              </div>
            </details>
            <details class="core-service" name="amazon-services">
              <summary>
                <span class="core-index" aria-hidden="true">03</span>
                <h3 class="heading-h3">{{ $services['ranking']['title'] }}</h3>
                <span class="core-toggle" aria-hidden="true"></span>
              </summary>
              <div class="core-detail">
                <p class="text-body is-dark">{{ $services['ranking']['description'] }}</p>
                <table aria-label="{{ $services['ranking']['title'] }} example">
                  <thead><tr><th scope="col">Search term</th><th scope="col">Example rank change</th></tr></thead>
                  <tbody>
                    <tr><td>insulated water bottle</td><td>#18 → #4</td></tr>
                    <tr><td>travel water bottle</td><td>#26 → #9</td></tr>
                    <tr><td>gym water bottle</td><td>#32 → #15</td></tr>
                  </tbody>
                </table>
              </div>
            </details>
            <details class="core-service" name="amazon-services">
              <summary>
                <span class="core-index" aria-hidden="true">04</span>
                <h3 class="heading-h3">{{ $services['competitors']['title'] }}</h3>
                <span class="core-toggle" aria-hidden="true"></span>
              </summary>
              <div class="core-detail">
                <p class="text-body is-dark">{{ $services['competitors']['description'] }}</p>
                <table aria-label="{{ $services['competitors']['title'] }} example">
                  <thead><tr><th scope="col">What to compare</th><th scope="col">Example opportunity</th></tr></thead>
                  <tbody>
                    <tr><td>Product titles</td><td>Include bottle capacity</td></tr>
                    <tr><td>Review themes</td><td>Explain how the lid seals</td></tr>
                    <tr><td>Product images</td><td>Show the bottle in use</td></tr>
                  </tbody>
                </table>
              </div>
            </details>
          </div>
        </div>
      </section>

      <!-- Listing audit. Illustrative copy using 32 oz Wide Mouth specifications. -->
      <section id="listing-audit" class="section section-paper" aria-labelledby="audit-heading">
        <div class="container">
          <div class="audit-head">
            <div class="section-head">
              <div class="tag-light"><span class="tag-dot tag-dot-lime"></span>Interactive audit</div>
              <h2 class="heading-h2" id="audit-heading">Inside a <span class="text-accent">Listing Audit.</span></h2>
            </div>
            <div class="audit-tabs" role="tablist" aria-label="Listing sections">
              <button type="button" role="tab" id="tab-title" aria-selected="true" aria-controls="audit-title">Title</button>
              <button type="button" role="tab" id="tab-bullets" aria-selected="false" aria-controls="audit-bullets" tabindex="-1">Bullets</button>
              <button type="button" role="tab" id="tab-keywords" aria-selected="false" aria-controls="audit-keywords" tabindex="-1">Keywords</button>
            </div>
          </div>
          <div class="audit-card">
            <div class="audit-photo">
              <img src="{{ asset('assets/images/audit-bottle.webp') }}" width="1122" height="1402" loading="lazy" alt="Blue insulated water bottle with a carry handle on a stone ledge"/>
            </div>
            <div class="audit-content">
              <div class="audit-panel" id="audit-title" role="tabpanel" aria-labelledby="tab-title" aria-hidden="false" tabindex="0">
                <div class="audit-review">
                  <div class="text-eyebrow">Current title</div>
                  <h3 class="heading-h3">{{ $audit['original'] }}</h3>
                  <div class="text-h4">What’s missing?</div>
                  <dl class="audit-points">
                    <div>
                      <dt class="text-eyebrow">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M2 8l14-7 14 7-14 7zM2 15l14 7 14-7M2 22l14 7 14-7"/></svg>
                        Material
                      </dt>
                      <dd>Stainless steel</dd>
                    </div>
                    <div>
                      <dt class="text-eyebrow">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M12 18V6a4 4 0 0 1 8 0v12a7 7 0 1 1-8 0zM16 12v12m-1 0h2"/></svg>
                        Feature
                      </dt>
                      <dd>Insulated</dd>
                    </div>
                    <div>
                      <dt class="text-eyebrow">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M3 24h26M5 27v-8a11 11 0 0 1 22 0v8"/></svg>
                        Design
                      </dt>
                      <dd>Carry handle</dd>
                    </div>
                  </dl>
                </div>
                <div class="audit-suggestion">
                  <div class="text-eyebrow is-lime">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M7 12l3 3 7-7"/></svg>
                    Suggested title
                  </div>
                  <p class="heading-h3 is-inverse">@include('partials.audit-title')</p>
                </div>
              </div>
              <div class="audit-panel" id="audit-bullets" role="tabpanel" aria-labelledby="tab-bullets" aria-hidden="true" tabindex="-1">
                <div class="audit-review">
                  <div class="text-eyebrow">Current bullet</div>
                  <h3 class="heading-h3">Keeps drinks cold. Easy to clean.</h3>
                  <div class="text-h4">What’s missing?</div>
                  <dl class="audit-points">
                    <div>
                      <dt class="text-eyebrow">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 2v28M4 9l24 14M4 23L28 9M12 5l4 4 4-4M12 27l4-4 4 4M5 14l5-2-1-5M23 25l-1-5 5-2"/></svg>
                        Cold drinks
                      </dt>
                      <dd>Up to 24 hours</dd>
                    </div>
                    <div>
                      <dt class="text-eyebrow">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M4 13h20v8a8 8 0 0 1-8 8h-4a8 8 0 0 1-8-8zM24 15h2a4 4 0 0 1 0 8h-2M10 9c3-3-3-4 0-7M17 9c3-3-3-4 0-7"/></svg>
                        Hot drinks
                      </dt>
                      <dd>Up to 12 hours</dd>
                    </div>
                    <div>
                      <dt class="text-eyebrow">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M4 3h24v26H4zM4 10h24M9 7h1m4 0h1M8 24h16m-13-3-2-6m8 6-2-6m8 6-2-6"/></svg>
                        Care
                      </dt>
                      <dd>Dishwasher safe</dd>
                    </div>
                  </dl>
                </div>
                <div class="audit-suggestion">
                  <div class="text-eyebrow is-lime">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M7 12l3 3 7-7"/></svg>
                    Suggested bullet
                  </div>
                  <p class="heading-h3 is-inverse">Keeps drinks <mark>cold for up to 24 hours</mark> or <mark>hot for up to 12 hours.</mark> Dishwasher safe.</p>
                </div>
              </div>
              <div class="audit-panel" id="audit-keywords" role="tabpanel" aria-labelledby="tab-keywords" aria-hidden="true" tabindex="-1">
                <div class="audit-review">
                  <div class="text-eyebrow">Current keywords</div>
                  <h3 class="heading-h3">blue bottle, water bottle, bottle</h3>
                  <div class="text-h4">What’s missing?</div>
                  <dl class="audit-points">
                    <div>
                      <dt class="text-eyebrow">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M8 3h16v26H8zM8 9h7M8 15h4M8 21h7"/></svg>
                        Capacity
                      </dt>
                      <dd>32 oz / 946 ml</dd>
                    </div>
                    <div>
                      <dt class="text-eyebrow">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M7 3h18v6H7zM9 9v4l-4 4v12h22V17l-4-4V9M6 19h20"/></svg>
                        Opening
                      </dt>
                      <dd>Wide mouth</dd>
                    </div>
                    <div>
                      <dt class="text-eyebrow">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M4 3v19a7 7 0 0 0 7 7h10a7 7 0 0 0 7-7V3M9 3v18a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V3"/></svg>
                        Construction
                      </dt>
                      <dd>Double wall</dd>
                    </div>
                  </dl>
                </div>
                <div class="audit-suggestion">
                  <div class="text-eyebrow is-lime">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M7 12l3 3 7-7"/></svg>
                    Suggested keywords
                  </div>
                  <p class="heading-h3 is-inverse"><mark>32 oz wide mouth</mark> water bottle, <mark>double wall</mark> insulated flask, 946 ml reusable bottle</p>
                </div>
              </div>
              <div class="audit-action">
                <a data-wf--button-arrow--variant="lime" href="{{ route('contact', ['interest' => 'audit']) }}#contact-form" class="button-group w-inline-block">
                  <div class="button-primary w-variant-f13b7a46-c185-f4d1-b562-52624657ebde">
                    <div class="button-text-wrap">
                      <div class="button-text">Get My Free Audit</div>
                      <div aria-hidden="true" class="button-text">Get My Free Audit</div>
                    </div>
                  </div>
                  <div class="arrow-button">
                    <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="Dark green arrow pointing diagonally upward to the right with rounded ends." class="icon-small"/>
                    <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" loading="lazy" alt="Thick lime green arrow pointing diagonally upward to the right with rounded ends." class="icon-small-light"/>
                  </div>
                </a>
              </div>
            </div>
          </div>
          <div class="audit-controls">
            <span>Illustrative example</span>
            <div class="audit-progress" aria-hidden="true"><span></span></div>
            <span class="audit-count" aria-hidden="true">01 / 03</span>
            <button type="button" class="audit-play" aria-label="Pause automatic tabs">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14M16 5v14"/></svg>
            </button>
            <button type="button" class="audit-next" aria-label="Next audit tab">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
            </button>
          </div>
        </div>
      </section>

      <!-- Amazon SEO process -->
      <section id="approach" class="section section-forest seo-process" aria-labelledby="process-heading">
        <div class="container section-stack">
          <div class="head-row">
            <div class="section-head">
              <div class="tag-light is-dark"><span class="tag-dot tag-dot-lime"></span>Our SEO Process</div>
              <h2 id="process-heading" class="heading-h2 is-inverse">How We Improve Your <span class="text-lime is-block">Amazon Visibility.</span></h2>
            </div>
            <p class="text-body is-inverse max-380">{{ $processIntro }}</p>
          </div>
          <div class="grid-4">
            @foreach ($process as $step)
              <article @class(['show-card', 'is-active' => $loop->last])>
                <div class="show-media">
                  <img class="media-cover" src="{{ asset('assets/images/'.$step['image']) }}" loading="lazy" width="624" height="624" alt="{{ $step['alt'] }}"/>
                  <span class="show-num">{{ sprintf('%02d', $loop->iteration) }}</span>
                </div>
                <div class="show-body">
                  <h3 class="show-title">{{ $step['title'] }}</h3>
                  <p class="text-body">{{ $step['description'] }}</p>
                </div>
              </article>
            @endforeach
          </div>
        </div>
      </section>

      <!-- Why {{ $site['site_name'] }} -->
      <section id="pricing" class="section why-shelfwing" aria-labelledby="why-heading">
        <div class="container">
          <div class="split-row">
            <div class="media-frame">
              <img src="{{ asset('assets/images/shelfwing-audit.webp') }}" loading="lazy" width="1161" height="1354" alt="Two people reviewing a water bottle listing on a laptop" class="media-cover"/>
              <div class="why-chip">
                <img src="{{ asset('assets/images/icon-check-medium.svg') }}" loading="lazy" width="16" height="16" alt="" class="icon-small"/>
                Amazon SEO specialists
              </div>
            </div>
            <div class="content-stack">
              <div class="section-head">
                <div class="tag-light"><span class="tag-dot tag-dot-lime"></span>Why {{ $site['site_name'] }}</div>
                <h2 class="heading-h2" id="why-heading">Beyond the Rewrite. <span class="text-accent is-block">Ongoing Amazon SEO.</span></h2>
              </div>
              <div class="compare">
                <table class="seo-comparison" aria-label="{{ $site['site_name'] }} Monthly and Copy Only services">
                  <thead>
                    <tr>
                      <th scope="col">What you get</th>
                      <th scope="col">{{ $site['site_name'] }} Monthly</th>
                      <th scope="col">Copy Only</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <th scope="row">Title &amp; bullet rewrite</th>
                      <td><span class="seo-included">Included</span></td>
                      <td><span class="seo-included">Included</span></td>
                    </tr>
                    <tr>
                      <th scope="row">Keyword research</th>
                      <td><span class="seo-included">Included</span></td>
                      <td><span aria-label="Not included" role="img">—</span></td>
                    </tr>
                    <tr>
                      <th scope="row">Competitor analysis</th>
                      <td><span class="seo-included">Included</span></td>
                      <td><span aria-label="Not included" role="img">—</span></td>
                    </tr>
                    <tr>
                      <th scope="row">Rank tracking</th>
                      <td><span class="seo-included">Ongoing</span></td>
                      <td><span aria-label="Not included" role="img">—</span></td>
                    </tr>
                    <tr>
                      <th scope="row">Performance report</th>
                      <td><span class="seo-included">Monthly</span></td>
                      <td><span aria-label="Not included" role="img">—</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="hero-ctas">
                <a data-wf--button-arrow--variant="primary" href="{{ route('contact', ['interest' => 'audit']) }}#contact-form" class="button-group w-inline-block">
                  <div class="button-primary">
                    <div class="button-text-wrap">
                      <div class="button-text">Get My Free Audit</div>
                      <div aria-hidden="true" class="button-text">Get My Free Audit</div>
                    </div>
                  </div>
                  <div class="arrow-button">
                    <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="Dark green arrow pointing diagonally upward to the right with rounded ends." class="icon-small"/>
                    <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" loading="lazy" alt="" class="icon-small-light"/>
                  </div>
                </a>
                <a data-wf--button--variant="outline" href="#pricing" class="button-primary w-variant-8ef8b62d-1085-5fe7-ed93-88e75887a4af">
                  <div class="button-text-wrap">
                    <div class="button-text">See Pricing</div>
                    <div aria-hidden="true" class="button-text">See Pricing</div>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Before & After Results -->
      <section id="results" class="section section-paper" aria-labelledby="results-heading">
        <div class="container">
          <div class="head-row">
            <div class="section-head">
              <div class="tag-light"><span class="tag-dot tag-dot-lime"></span>Before &amp; After Results</div>
              <h2 class="heading-h2" id="results-heading">What Changed <span class="text-accent">in 30 Days?</span></h2>
            </div>
            <span class="results-note text-small is-dark">Sample data · Illustrative only</span>
          </div>
          <div class="results-card">
            <div class="rank-card">
              <div class="rank-search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#seo-search"/></svg>
                <span>insulated water bottle</span>amazon.com
              </div>
              <div class="rank-body">
                <svg class="rank-ladder" viewBox="0 0 224 318" role="img" aria-label="Illustrative Amazon search position improves from number 47 on page three to number 18 on page one.">
                  <defs>
                    <pattern id="rank-rows" width="224" height="18" patternUnits="userSpaceOnUse" y="26">
                      <rect x="10" width="23" height="11" rx="3" fill="#e4ebe8"/>
                      <rect x="38" width="130" height="11" rx="3" fill="#e9efed"/>
                    </pattern>
                    <linearGradient id="rank-win" x2="0" y2="1">
                      <stop stop-color="#e4f7a2"/><stop offset="1" stop-color="#f3fae6"/>
                    </linearGradient>
                  </defs>
                  <rect width="224" height="318" fill="#f7f9f8"/>
                  <rect class="rank-win" width="224" height="106" fill="url(#rank-win)"/>
                  <path d="M0 106H224M0 212H224" stroke="#c4d2ce" stroke-dasharray="4 3"/>
                  <rect y="25" width="224" height="280" fill="url(#rank-rows)"/>
                  <g fill="#627d74" font-size="11" text-anchor="end" font-weight="600">
                    <text x="215" y="18">PAGE 1</text>
                    <text x="215" y="124">PAGE 2</text>
                    <text x="215" y="230">PAGE 3</text>
                  </g>
                  <g class="rank-position" transform="translate(9 243)">
                    <rect width="206" height="58" rx="11" fill="white" stroke="currentColor" stroke-opacity=".12" stroke-width="9"/>
                    <rect width="206" height="58" rx="11" fill="white" stroke="currentColor" stroke-width="1.8"/>
                    <rect x="9" y="13" width="30" height="32" rx="8" fill="#e9f7ed"/>
                    <path d="M14 24l10-5 10 5v11l-10 5-10-5zM14 24l10 5 10-5M24 29v11M19 21.5l10 5" stroke="currentColor" fill="none" stroke-linejoin="round" stroke-width="1.5"/>
                    <text x="47" y="25" font-size="15" font-weight="650">Your product</text>
                    <text x="47" y="43" font-size="13" fill="#506861" data-result-page>Page 3</text>
                    <text x="196" y="37" font-size="24" font-weight="700" text-anchor="end" fill="currentColor" data-result-rank>#47</text>
                  </g>
                </svg>
                <ol class="rank-steps">
                  <li>
                    <svg viewBox="0 0 24 24"><use href="#seo-search"/></svg>
                    <div><strong>Keywords mapped</strong>Pick relevant search terms.</div>
                  </li>
                  <li>
                    <svg viewBox="0 0 24 24"><path d="M2 19L8 5l6 14M4 14h8m4-3q6-3 6 2v6m0-5q-7-1-7 3t7 0"/></svg>
                    <div><strong>Indexing fixed</strong>Update titles, bullets and search terms.</div>
                  </li>
                  <li>
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M12 1v4m0 14v4M1 12h4m14 0h4"/></svg>
                    <div><strong>Exact-match PPC</strong>Target high-intent searches.</div>
                  </li>
                  <li>
                    <svg viewBox="0 0 24 24"><path d="M3 3v18h18M6 16l5-6 4 4 6-9m-6 0h6v6"/></svg>
                    <div><strong>Organic rank rises</strong>Track gains as ad bids ease.</div>
                  </li>
                </ol>
              </div>
              <ul class="rank-legend" aria-label="Sample keyword rank changes">
                <li>insulated water bottle <b>#18</b> <small>from #47</small></li>
                <li>gym water bottle <b>#15</b> <small>from #32</small></li>
                <li>travel water bottle <b>#9</b> <small>from #26</small></li>
                <li>32 oz bottle <b>#12</b> <small>from #38</small></li>
              </ul>
            </div>
            <div class="results-detail">
              <div class="results-top">
                <div>
                  <h3 class="heading-h3">Amazon US</h3>
                  <p class="text-small">Tracked keyword “insulated water bottle”</p>
                </div>
                <div class="results-switch" role="group" aria-label="Choose a 30-day period">
                  <button type="button" aria-pressed="true">Before<span></span></button>
                  <button type="button" aria-pressed="false">After<span></span></button>
                </div>
              </div>
              <div class="results-metrics">
                <div class="results-label text-small">Metric</div>
                <dl>
                  <div>
                    <dt><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 14h4v7H3zM10 9h4v12h-4zM17 3h4v18h-4z"/></svg>Organic rank</dt>
                    <dd><span>#47</span><strong>#18</strong></dd>
                  </div>
                  <div>
                    <dt><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 9l12 5-5 1-1 6zM17 17l5 5M4 4l2 2M2 10h3M10 2v3M4 16l2-2M16 4l-2 2"/></svg>Search clicks</dt>
                    <dd><span>320</span><strong>510</strong></dd>
                  </div>
                  <div>
                    <dt><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 3h20l-8 10v8l-4-2v-6z"/></svg>Conversion rate</dt>
                    <dd><span>8.2%</span><strong>10.4%</strong></dd>
                  </div>
                </dl>
              </div>
              <div class="results-caption text-small">
                Two consecutive 30-day periods.
                <button type="button" aria-label="Pause automatic comparison" hidden>
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14M16 5v14"/></svg>
                </button>
              </div>
            </div>
          </div>
          <div class="results-footer">
            <p class="text-h4">See where your listing could improve.</p>
            <a data-wf--button-arrow--variant="primary" href="{{ route('contact', ['interest' => 'audit']) }}#contact-form" class="button-group w-inline-block">
              <div class="button-primary">
                <div class="button-text-wrap">
                  <div class="button-text">Get My Free Audit</div>
                  <div aria-hidden="true" class="button-text">Get My Free Audit</div>
                </div>
              </div>
              <div class="arrow-button">
                <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="" class="icon-small"/>
                <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" loading="lazy" alt="" class="icon-small-light"/>
              </div>
            </a>
          </div>
        </div>
      </section>

      <!-- Remove hidden to show Our People again. -->
      <section id="advisors" class="section section-paper" hidden>
        <div class="container">
          <div class="section-stack">
            <div class="head-row">
              <div class="section-head">
                <div class="tag-light">
                  <div class="tag-dot tag-dot-lime"></div>
                  <div>Our people</div>
                </div>
                <h2 class="heading-h2 h2-m">The People Behind <span class="text-accent">Every Plan</span> We Build</h2>
              </div>
              <div class="head-right">
                <p class="text-body">Planners, tax specialists and analysts who sit on one team — so your plan never falls between the cracks.</p>
                <div class="hero-ctas">
                  <a data-wf--button--variant="primary" href="{{ route('about') }}#advisors" class="button-primary">
                    <div class="button-text-wrap">
                      <div class="button-text">Meet the team</div>
                      <div aria-hidden="true" class="button-text">Meet the team</div>
                    </div>
                  </a>
                  <a data-wf--button--variant="outline" href="{{ route('about') }}#advisors" class="button-primary w-variant-8ef8b62d-1085-5fe7-ed93-88e75887a4af">
                    <div class="button-text-wrap">
                      <div class="button-text">Join us</div>
                      <div aria-hidden="true" class="button-text">Join us</div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
            <div class="grid-4">
              <div class="team-member">
                <div class="team-card">
                  <img src="{{ asset('assets/images/team-amelia.avif') }}" loading="lazy" width="600" height="800" alt="Portrait of Amelia Hart, Senior Wealth Advisor" srcset="{{ asset('assets/images/team-amelia-p-500.avif') }} 500w, {{ asset('assets/images/team-amelia.avif') }} 600w" sizes="(max-width: 600px) 100vw, 600px" class="media-cover"/>
                  <div class="team-badge">12 yrs</div>
                  <div class="team-info">
                    <div class="stat-item">
                      <div class="team-name">Amelia Hart</div>
                      <div class="text-small">Senior Wealth Advisor</div>
                    </div>
                    <a href="https://www.linkedin.com/" class="social-badge">in</a>
                  </div>
                </div>
              </div>
              <div class="team-member is-offset">
                <div class="team-card">
                  <img src="{{ asset('assets/images/team-daniel.webp') }}" loading="lazy" width="600" height="800" alt="Portrait of Daniel Osei, Head of Planning" srcset="{{ asset('assets/images/team-daniel-p-500.webp') }} 500w, {{ asset('assets/images/team-daniel.webp') }} 600w" sizes="(max-width: 600px) 100vw, 600px" class="media-cover"/>
                  <div class="team-badge">15 yrs</div>
                  <div class="team-info is-lime">
                    <div class="stat-item">
                      <div class="team-name">Daniel Osei</div>
                      <div class="text-small is-dark">Head of Planning</div>
                    </div>
                    <a href="https://www.linkedin.com/" class="social-badge">in</a>
                  </div>
                </div>
              </div>
              <div class="team-member">
                <div class="team-card">
                  <img src="{{ asset('assets/images/team-sophie.avif') }}" loading="lazy" width="640" height="800" alt="Portrait of Sophie Lindqvist, Tax and Estate Specialist" srcset="{{ asset('assets/images/team-sophie-p-500.avif') }} 500w, {{ asset('assets/images/team-sophie.avif') }} 640w" sizes="(max-width: 640px) 100vw, 640px" class="media-cover"/>
                  <div class="team-badge">9 yrs</div>
                  <div class="team-info">
                    <div class="stat-item">
                      <div class="team-name">Sophie Lindqvist</div>
                      <div class="text-small">Tax &amp; Estate Specialist</div>
                    </div>
                    <a href="https://www.linkedin.com/" class="social-badge">in</a>
                  </div>
                </div>
              </div>
              <div class="team-member is-offset">
                <div class="team-card">
                  <img src="{{ asset('assets/images/team-marco.webp') }}" loading="lazy" width="600" height="800" alt="Portrait of Marco Rinaldi, Managing Partner" srcset="{{ asset('assets/images/team-marco-p-500.webp') }} 500w, {{ asset('assets/images/team-marco.webp') }} 600w" sizes="(max-width: 600px) 100vw, 600px" class="media-cover"/>
                  <div class="team-badge">20 yrs</div>
                  <div class="team-info">
                    <div class="stat-item">
                      <div class="team-name">Marco Rinaldi</div>
                      <div class="text-small">Managing Partner</div>
                    </div>
                    <a href="https://www.linkedin.com/" class="social-badge">in</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      @include('partials.seo-stats')

      @include('partials.stories')

      @include('partials.insights')

      @include('partials.faqs')

@endsection
