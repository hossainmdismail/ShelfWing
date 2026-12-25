      <!-- Contact -->
      <footer id="contact" class="footer">
        <div class="container">
          <div class="footer-stack">
            <div class="footer-cta">
              <h2 class="heading-display is-inverse">Let’s Build a Plan <span class="text-lime is-block">You Can Live With.</span></h2>
              <div class="hero-ctas footer-buttons">
                <a data-wf--button-arrow--variant="lime" href="{{ route('contact', ['interest' => 'call']) }}#contact-form" class="button-group w-inline-block">
                  <div class="button-primary w-variant-f13b7a46-c185-f4d1-b562-52624657ebde">
                    <div class="button-text-wrap">
                      <div class="button-text">Book a free call</div>
                      <div aria-hidden="true" class="button-text">Book a free call</div>
                    </div>
                  </div>
                  <div class="arrow-button">
                    <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="Dark green arrow pointing diagonally upward to the right with rounded ends." class="icon-small"/>
                    <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" loading="lazy" alt="Thick lime green arrow pointing diagonally upward to the right with rounded ends." class="icon-small-light"/>
                  </div>
                </a>
                <a data-wf--button--variant="ghost" href="{{ route('home') }}#pricing" class="button-primary w-variant-c869bcd1-39a2-98fe-3e39-1e737465ac08">
                  <div class="button-text-wrap">
                    <div class="button-text">See pricing</div>
                    <div aria-hidden="true" class="button-text">See pricing</div>
                  </div>
                </a>
              </div>
            </div>
            <div class="footer-cols">
              <div class="footer-brand">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif @class(['logo w-inline-block','w--current'=>request()->routeIs('home')])>
                  <img class="shelfwing-logo" src="{{ $settings->logo() }}" width="720" height="130" alt="{{ $site['site_name'] }}"/>
                </a>
                <p class="text-body is-inverse">{{ $site['footer_text'] ?? '' }}</p>
                <div class="footer-form-block w-form">
                  <form action="#preview" id="wf-form-Newsletter-Form" name="wf-form-Newsletter-Form" data-name="Newsletter Form" method="get" class="footer-form" data-wf-page-id="6af21d14c5d36e744d4eaf42" data-wf-element-id="d8eefbf5-756a-772c-ccc0-c08a482b3e67">
                    <label for="" class="sr-only">Email address</label>
                    <input class="footer-input w-input" maxlength="256" name="email" data-name="email" aria-label="Email address" placeholder="Your email" type="email" id="newsletter-email" required=""/>
                    <input type="submit" data-wait="Please wait..." class="footer-submit w-button" value="Subscribe"/>
                  </form>
                  <div class="form-success w-form-done">
                    <div>You are on the list. Expect one calm money note in your inbox each month.</div>
                  </div>
                  <div class="form-error w-form-fail">
                    <div>That email did not go through. Check the address and try again.</div>
                  </div>
                </div>
              </div>
              <div class="footer-col">
                <div class="text-eyebrow is-lime">Services</div>
                <a href="{{ route('home') }}#services" class="footer-link">Retirement</a>
                <a href="{{ route('home') }}#services" class="footer-link">Wealth</a>
                <a href="{{ route('home') }}#services" class="footer-link">Tax &amp; Estate</a>
                <a href="{{ route('home') }}#services" class="footer-link">Insurance</a>
              </div>
              <div class="footer-col">
                <div class="text-eyebrow is-lime">Company</div>
                <a href="{{ route('about') }}" class="footer-link">About</a>
                <a href="{{ route('about') }}#advisors" class="footer-link">Team</a>
                <a href="{{ route('contact') }}" class="footer-link">Contact us</a>
                <a href="{{ route('journal.index') }}" class="footer-link">Journal</a>
                <a href="{{ route('member.index') }}" class="footer-link">Member history</a>
              </div>
              <div class="footer-col">
                <div class="text-eyebrow is-lime">Contact</div>
                @if (!empty($site['phone']))
                  <a href="tel:{{ $phone }}" class="footer-link">{{ $site['phone'] }}</a>
                @endif
                @if (!empty($site['email']))
                  <a href="mailto:{{ $site['email'] }}" class="footer-link">{{ $site['email'] }}</a>
                @endif
                @if (!empty($site['whatsapp']))
                  <a href="https://wa.me/{{ ltrim($site['whatsapp'], '+') }}" class="footer-link">WhatsApp</a>
                @endif
                @foreach (preg_split('/\R/', $site['address'] ?? '', flags: PREG_SPLIT_NO_EMPTY) as $line)
                  <div class="footer-link">{{ $line }}</div>
                @endforeach
                @if (!empty($site['map_url']))
                  <a href="{{ $site['map_url'] }}" class="footer-link">View map</a>
                @endif
                @foreach ($socials as $network => $url)
                  <a href="{{ $url }}" class="footer-link">{{ ucfirst($network) }}</a>
                @endforeach
              </div>
            </div>
            <div class="footer-bottom">
              <div>{{ $site['copyright'] ?? '© '.date('Y').' '.$site['site_name'].'. All rights reserved.' }}</div>
              <div class="footer-util">
                <a href="style-guide.html" class="footer-link is-small">Style guide</a>
                <a href="licenses.html" class="footer-link is-small">Licenses</a>
                <a href="changelog.html" class="footer-link is-small">Changelog</a>
                <a href="instructions.html" class="footer-link is-small">Instructions</a>
                <a href="404.html" class="footer-link is-small">404</a>
              </div>
            </div>
          </div>
        </div>
      </footer>
