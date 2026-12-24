@if ($faqs->isNotEmpty())
      <!-- Faq -->
      <section id="faq" class="section">
        <div class="container">
          <div class="section-stack">
            <div class="section-head is-center">
              <div class="tag-light">
                <div class="tag-dot tag-dot-lime"></div>
                <div>FAQ</div>
              </div>
              <h2 class="heading-h2">Amazon SEO <span class="text-accent is-block">Questions Answered</span></h2>
            </div>
            <div class="faq-row">
              <div class="faq-list">
                @foreach ($faqs as $faq)
                <details name="faq" class="faq-entry">
                  <summary class="faq-q">
                    <h3 class="faq-q-text">{{ $faq->question }}</h3>
                    <span class="faq-toggle" aria-hidden="true">
                      <img src="{{ asset('assets/images/icon-plus.svg') }}" loading="lazy" width="14" height="14" alt="Dark green plus sign with rounded ends." class="faq-plus"/>
                      <img src="{{ asset('assets/images/icon-minus.svg') }}" loading="lazy" width="14" height="14" alt="A dark green horizontal minus sign with rounded edges." class="faq-minus"/>
                    </span>
                  </summary>
                  <p class="faq-answer">{{ $faq->answer }}</p>
                </details>
                @endforeach
              </div>
              <div class="support-card faq-contact">
                <div class="support-top">
                  <svg class="faq-search-demo" viewBox="0 0 328 134" aria-hidden="true">
                    <defs>
                      <g id="faq-bottle">
                        <rect x="6" y="0" width="13" height="7" rx="2"/>
                        <path d="M6 9h13v2c0 4 5 4 5 11v20q0 4-4 4H5q-4 0-4-4V22c0-7 5-7 5-11z"/>
                        <path d="M6 22v18" stroke="white" opacity=".3" stroke-width="2" stroke-linecap="round"/>
                      </g>
                      <path id="faq-star" d="M5 0l1.5 3.3 3.5.4-2.6 2.5.7 3.5L5 8 1.9 9.7l.7-3.5L0 3.7l3.5-.4Z"/>
                      <g id="faq-result">
                        <rect width="87" height="61" rx="11" fill="#ffffff24"/>
                        <use href="#faq-bottle" transform="translate(10 11) scale(.83)" fill="#b2c8bd"/>
                        <path d="M40 22h33M40 31h22M40 40h15" stroke="#a1b9ae" stroke-width="4" stroke-linecap="round"/>
                      </g>
                    </defs>
                    <rect width="328" height="134" rx="19" fill="var(--_colors---brand--forest-deep)"/>
                    <rect x="13" y="13" width="302" height="36" rx="18" fill="white"/>
                    <use href="#seo-search" transform="translate(24 22) scale(.75)"/>
                    <text x="51" y="36" font-size="14" font-weight="500">insulated water bottle</text>
                    <rect x="269" y="18" width="40" height="26" rx="13" fill="var(--_colors---brand--lime)"/>
                    <path class="faq-search-arrow" d="M282 31h14m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <use href="#faq-result" x="132" y="60"/>
                    <use href="#faq-result" x="228" y="60"/>
                    <g class="faq-best-result">
                      <rect x="13" y="60" width="110" height="61" rx="11" fill="var(--_colors---brand--lime)"/>
                      <use href="#faq-bottle" x="22" y="68"/>
                      <text x="55" y="84" font-size="18" font-weight="700">#1</text>
                      <path d="M95 82l5-5 4 3 8-9m-7 0h7v7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                      <use href="#faq-star" x="55" y="89"/><use href="#faq-star" x="67" y="89"/>
                      <use href="#faq-star" x="79" y="89"/><use href="#faq-star" x="91" y="89"/>
                      <use href="#faq-star" x="103" y="89"/>
                      <rect x="55" y="105" width="57" height="5" rx="2.5"/>
                    </g>
                  </svg>
                  <h3 class="heading-h3">Still have a question?</h3>
                  <p class="text-body is-dark max-380">Send us your Amazon listing and tell us what you’d like to improve.</p>
                </div>
                <a data-wf--button-arrow--variant="forest-arrow" href="{{ route('contact') }}" class="button-group w-inline-block">
                  <div class="button-primary">
                    <div class="button-text-wrap">
                      <div class="button-text">Ask our SEO team</div>
                      <div aria-hidden="true" class="button-text">Ask our SEO team</div>
                    </div>
                  </div>
                  <div class="arrow-button w-variant-f5efda6b-d1b3-2878-9f82-1f44b592cb71">
                    <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" width="18" height="18" alt=""/>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
@endif
