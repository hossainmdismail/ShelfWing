@if ($symbols)

          <svg class="trust-symbols" width="0" height="0" aria-hidden="true">
            <defs>
              @if (in_array('orbit', $symbols, true))
              <symbol id="brand-orbit" viewBox="0 0 160 44">
                <g fill="none" stroke="currentColor" stroke-width="5">
                  <circle cx="23" cy="22" r="13"/>
                  <ellipse cx="23" cy="22" rx="21" ry="7" transform="rotate(-32 23 22)" stroke-width="3"/>
                </g>
                <text x="51" y="32" font-size="30" font-weight="850" letter-spacing="-1.6">Orbital</text>
              </symbol>
              @endif
              @if (in_array('peak', $symbols, true))
              <symbol id="brand-peak" viewBox="0 0 160 44">
                <path d="M11 37 30 5l7 12-12 20zm19 0 13-22 13 22z"/>
                <text x="62" y="21" font-size="17" font-weight="900" letter-spacing="2">NORTH</text>
                <text x="62" y="37" font-size="17" font-weight="700" letter-spacing="4.4">PEAK</text>
              </symbol>
              @endif
              @if (in_array('luma', $symbols, true))
              <symbol id="brand-luma" viewBox="0 0 160 44">
                <circle cx="35" cy="22" r="13" stroke="currentColor" stroke-width="13" stroke-dasharray="2 2.084" fill="none"/>
                <text x="60" y="32" font-size="32" letter-spacing="-1.6" font-weight="600">luma</text>
              </symbol>
              @endif
              @if (in_array('vale', $symbols, true))
              <symbol id="brand-vale" viewBox="0 0 160 44">
                <text x="16" y="31" font-family="Georgia, serif" font-style="italic" font-weight="bold" font-size="29" letter-spacing="-1.4">Vale &amp; Co.</text>
              </symbol>
              @endif
              @if (in_array('fold', $symbols, true))
              <symbol id="brand-fold" viewBox="0 0 160 44">
                <path d="M7 12 24 3l17 9-17 9zm0 10 7-4 10 6 10-6 7 4-17 9zm0 10 7-4 10 6 10-6 7 4-17 9z"/>
                <text x="48" y="31" font-size="27" font-weight="800" letter-spacing="-1.4">Foldway</text>
              </symbol>
              @endif
              @if (in_array('tide', $symbols, true))
              <symbol id="brand-tide" viewBox="0 0 160 44">
                <path d="M12 16q8-9 16 0t16 0M12 24q8-9 16 0t16 0M12 32q8-9 16 0t16 0" stroke="currentColor" stroke-width="5" fill="none"/>
                <text x="51" y="31" font-size="25" font-weight="900" font-style="italic" letter-spacing="-1.1">TIDAL</text>
              </symbol>
              @endif
              @if (in_array('arch', $symbols, true))
              <symbol id="brand-arch" viewBox="0 0 160 44">
                <path d="M15 38V21a16 16 0 0 1 32 0v17h-6V21a10 10 0 0 0-20 0v17zm10 0V21a6 6 0 0 1 12 0v17z"/>
                <text x="54" y="32" font-size="30" font-weight="700" letter-spacing="-1.6">Archo</text>
              </symbol>
              @endif
              @if (in_array('sprig', $symbols, true))
              <symbol id="brand-sprig" viewBox="0 0 160 44">
                <path d="M39 39C19 39 9 29 9 10c20 0 30 10 30 29M38 19C39 9 45 4 56 4c0 11-6 16-16 17z"/>
                <text x="57" y="31" font-size="30" font-weight="750" letter-spacing="-1">sprig</text>
              </symbol>
              @endif
            </defs>
          </svg>
@endif
@if ($partners->isNotEmpty())
      <section class="section trust-section" aria-labelledby="trust-heading">
        <div class="container">
          <h2 id="trust-heading" class="heading-h2 trust-heading">Partnered with <span class="text-accent">{{ $site['partner_count'] ?? '50+' }}</span> leading organizations</h2>
          <div class="logo-item trust-logos">
            @for ($row = 0; $row < 2; $row++)
              <div class="trust-track" @if($row) inert @endif>
                @for ($set = 0; $set < 2; $set++)
                  <div class="trust-set" @if($set) inert @endif>
                    @for ($repeat = 0; $repeat < ceil(8 / $partners->count()); $repeat++)
                      @if ($repeat)
                        <div class="extra-logo" inert>
                      @endif
                      @each('partials.partner', $partners, 'logo')
                      @if ($repeat)
                        </div>
                      @endif
                    @endfor
                  </div>
                @endfor
              </div>
            @endfor
          </div>
        </div>
      </section>
@endif
