<!-- {{ $site['site_name'] }} sample results -->
<section @class(['section', 'pb-0' => request()->routeIs('home'), 'pt-0' => request()->routeIs('about')]) aria-labelledby="seo-stats-heading">
  <div class="container">
    <div class="stats-band seo-stats">
      <div class="stats-top">
        <h2 class="band-heading" id="seo-stats-heading">{{ $site['site_name'] }} Amazon SEO<br/>Sample results over 90&nbsp;days</h2>
        <div class="cert-row">
          <div class="cert">
            <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#seo-search"/></svg>
            Keyword Research
          </div>
          <div class="cert">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 7l10-5 10 5-10 5zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg>
            Listing SEO
          </div>
          <div class="cert">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21v-8m7 8V8m7 13V3" stroke-width="4" stroke-linecap="butt"/></svg>
            Rank Tracking
          </div>
        </div>
      </div>
      <div class="grid-4 grid-4-flush">
        <div class="stat is-first">
          <div class="stat-value">+42%</div>
          <div class="text-body is-dark">Organic traffic</div>
        </div>
        <div class="stat">
          <div class="stat-value">18</div>
          <div class="text-body is-dark">Keywords in the top&nbsp;10</div>
        </div>
        <div class="stat">
          <div class="stat-value">+3.2 pts</div>
          <div class="text-body is-dark">Conversion rate</div>
        </div>
        <div class="stat">
          <div class="stat-value">+26%</div>
          <div class="text-body is-dark">Organic sales</div>
        </div>
      </div>
    </div>
  </div>
</section>

