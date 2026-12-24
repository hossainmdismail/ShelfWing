@if ($posts->isNotEmpty())
      <!-- Insights -->
      <section id="insights" class="section section-paper">
        <div class="container">
          <div class="section-stack">
            <div class="head-row">
              <div class="section-head">
                <div class="tag-light">
                  <div class="tag-dot tag-dot-lime"></div>
                  <div>Journal</div>
                </div>
                <h2 class="heading-h2">{{ $site['journal_heading'] ?? 'Money Notes From' }} <span class="text-accent is-block">{{ $site['journal_accent'] ?? 'Our Advisors' }}</span></h2>
              </div>
              <a data-wf--button--variant="outline" href="{{ route('journal.index') }}" class="button-primary w-variant-8ef8b62d-1085-5fe7-ed93-88e75887a4af">
                <div class="button-text-wrap">
                  <div class="button-text">Browse the journal</div>
                  <div aria-hidden="true" class="button-text">Browse the journal</div>
                </div>
              </a>
            </div>
            <div class="insights-grid">
              <div class="guide-card">
                <img src="{{ asset('assets/images/shape-lime-arc.svg') }}" loading="lazy" width="520" height="520" alt="Solid lime circle decoration" class="guide-arc"/>
                <img src="{{ asset('assets/images/shape-ring.svg') }}" loading="lazy" width="260" height="260" alt="Thin lime green circular ring centered on a dark gray square." class="guide-ring"/>
                <div class="guide-top">
                  <div class="pill-dark">
                    <div class="tag-dot tag-dot-lime"></div>
                    <div>Free guide</div>
                  </div>
                  <h3 class="guide-title">{{ $site['guide_title'] ?? 'The 2026 Family Wealth Playbook' }}</h3>
                </div>
                <div class="guide-back"></div>
                <div class="guide-cover">
                  <img src="{{ asset('assets/images/shelfwing-mark.png') }}" loading="lazy" width="20" height="20" alt="" class="icon-medium shelfwing-symbol"/>
                  <div class="guide-cover-title">{{ $site['guide_cover'] ?? 'Family Wealth Playbook' }}</div>
                  <div class="guide-edition">{{ $site['guide_edition'] ?? '2026 edition' }}</div>
                </div>
                <div class="guide-bottom">
                  <div>{{ $site['guide_info'] ?? '42 pages · PDF' }}</div>
                  <a data-wf--button-arrow--variant="forest-arrow" href="{{ $site['guide_url'] ?? route('contact') }}" class="button-group w-inline-block">
                    <div class="button-primary">
                      <div class="button-text-wrap">
                        <div class="button-text">Download</div>
                        <div aria-hidden="true" class="button-text">Download</div>
                      </div>
                    </div>
                    <div class="arrow-button w-variant-f5efda6b-d1b3-2878-9f82-1f44b592cb71">
                      <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="Dark green arrow pointing diagonally upward to the right with rounded ends." class="icon-small w-variant-f5efda6b-d1b3-2878-9f82-1f44b592cb71"/>
                      <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" loading="lazy" alt="Thick lime green arrow pointing diagonally upward to the right with rounded ends." class="icon-small-light w-variant-f5efda6b-d1b3-2878-9f82-1f44b592cb71"/>
                    </div>
                  </a>
                </div>
              </div>
              <div class="display-contents w-dyn-list">
                <div role="list" class="display-contents w-dyn-items">
                  @each('partials.post-card', $posts, 'post')
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
@endif
