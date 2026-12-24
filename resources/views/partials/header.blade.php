      <!-- Navbar -->
      <div class="navbar">
        <div class="container">
          <nav class="nav-bar">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif @class(['logo w-inline-block','w--current'=>request()->routeIs('home')])>
              <img class="shelfwing-logo" src="{{ $settings->logo() }}" width="720" height="130" alt="{{ $site['site_name'] }}"/>
            </a>
            <div class="nav-menu">
              <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif @class(['nav-link w-inline-block','w--current'=>request()->routeIs('about')])>
                <div>About</div>
                <div class="nav-link-dot"></div>
              </a>
              <a href="{{ route('home') }}#services" class="nav-link w-inline-block">
                <div>Services</div>
                <div class="nav-link-dot"></div>
              </a>
              <a href="{{ route('home') }}#pricing" class="nav-link w-inline-block">
                <div>Pricing</div>
                <div class="nav-link-dot"></div>
              </a>
              <a href="{{ route('about') }}#advisors" class="nav-link w-inline-block">
                <div>Team</div>
                <div class="nav-link-dot"></div>
              </a>
              <a href="{{ route('journal.index') }}" class="nav-link w-inline-block">
                <div>Insights</div>
                <div class="nav-link-dot"></div>
              </a>
            </div>
            <div class="nav-actions">
              @if (!empty($site['phone']))
              <a href="tel:{{ $phone }}" class="nav-phone w-inline-block">
                <img src="{{ asset('assets/images/icon-phone.svg') }}" loading="lazy" width="16" height="16" alt="Dark green telephone handset icon angled diagonally, representing a phone call." class="icon-small"/>
                <div>{{ $site['phone'] }}</div>
              </a>
              @endif
              <a data-wf--button--variant="primary" href="{{ route('contact', ['interest' => 'call']) }}#contact-form" class="button-primary">
                <div class="button-text-wrap">
                  <div class="button-text">Book a call</div>
                  <div aria-hidden="true" class="button-text">Book a call</div>
                </div>
              </a>
              <div role="button" aria-expanded="false" aria-label="Open menu" tabindex="0" class="menu-button">
                <div class="menu-line is-top"></div>
                <div class="menu-line is-bottom"></div>
              </div>
            </div>
          </nav>
        </div>
      </div>

