@if ($stories->isNotEmpty())
      <!-- Stories -->
      <section id="stories" class="section">
        <div class="container">
          <div class="section-stack gap-80">
            <div data-delay="4000" data-animation="slide" @class(['stories-slider','w-slider','is-single'=>$stories->count() === 1]) data-autoplay="false" data-easing="ease" data-hide-arrows="false" data-disable-swipe="false" data-autoplay-limit="0" data-nav-spacing="3" data-duration="500" data-infinite="true">
              <div class="w-slider-mask">
              @foreach ($stories as $story)
                <div class="stories-slide w-slide">
                  <div class="split-row gap-72">
                    <div class="media-frame testi-media">
                      <img src="{{ $story->mediaUrl('portrait') }}" alt="{{ $story->alt ?: $story->name }}" loading="lazy" class="media-cover">
                      <div class="testi-overlay"></div>
                      <div class="testi-top">
                        @if ($story->result)
                          <div class="pill-lime">{{ $story->result }}</div>
                        @endif
                        @if ($video = $story->lightbox())
                        <a href="{{ $story->video_url }}" aria-label="Play {{ $story->name }}’s story" class="play-outer w-inline-block w-lightbox">
                          <div class="play-inner">
                            <img src="{{ asset('assets/images/icon-play.svg') }}" loading="lazy" width="20" height="20" alt="Dark green right-pointing play button icon with rounded corners." class="icon-medium"/>
                          </div>
                          <script type="application/json" class="w-json">{!! Illuminate\Support\Js::encode($video) !!}</script>
                        </a>
                        @endif
                      </div>
                      <div class="testi-bottom">
                        <div class="testi-name">
                          <div class="heading-h3 is-inverse">{{ $story->name }}</div>
                          @if ($story->subtitle)
                            <div class="text-small is-inverse">{{ $story->subtitle }}</div>
                          @endif
                        </div>
                        @if ($video && $story->duration)
                          <div class="duration">{{ $story->duration }}</div>
                        @endif
                      </div>
                    </div>
                    <div class="content-stack gap-40">
                      <div class="section-head">
                        <div class="tag-light">
                          <div class="tag-dot tag-dot-lime"></div>
                          <div>Client stories</div>
                        </div>
                        @php($heading = $loop->first ? 'h2' : 'div')
                        <{{ $heading }} class="heading-h2">{{ $site['stories_heading'] ?? 'Trusted by Families' }} <span class="text-accent is-block"><span class="text-heading-inline">{{ Str::before($site['stories_accent'], ' ') }}</span>@if (str_contains($site['stories_accent'], ' ')) {{ Str::after($site['stories_accent'], ' ') }}@endif</span></{{ $heading }}>
                      </div>
                      @if ($site['rating'] ?? false)
                      <div class="rating-row">
                        <div class="rating-value">{{ $site['rating'] }}</div>
                        <div class="rating-score">
                          <div class="stars">
                            @for ($star = 0; $star < round($site['rating']); $star++)
                            <img src="{{ asset('assets/images/icon-star.svg') }}" loading="lazy" width="18" height="18" alt="Bright green five-pointed star with sharp edges." class="icon-18"/>
                            @endfor
                          </div>
                          <div class="text-small">{{ $site['reviews'] ?? '' }}</div>
                        </div>
                        <div class="avatars">
                          <img src="{{ asset('assets/images/avatar-1.avif') }}" loading="lazy" width="88" height="88" alt="{{ $site['site_name'] }} client portrait" class="avatar"/>
                          <img src="{{ asset('assets/images/avatar-2.avif') }}" loading="lazy" width="88" height="88" alt="{{ $site['site_name'] }} client portrait" class="avatar"/>
                          <img src="{{ asset('assets/images/avatar-3.avif') }}" loading="lazy" width="88" height="88" alt="{{ $site['site_name'] }} client portrait" class="avatar"/>
                          <img src="{{ asset('assets/images/avatar-4.avif') }}" loading="lazy" width="88" height="88" alt="{{ $site['site_name'] }} client portrait" class="avatar"/>
                          @if (!empty($site['client_count']))
                            <div class="avatar-more">{{ $site['client_count'] }}</div>
                          @endif
                        </div>
                      </div>
                      @endif
                      <div class="quote-block">
                        <img src="{{ asset('assets/images/icon-quote.svg') }}" loading="lazy" width="34" height="27" alt="Stylized lime green opening quotation mark symbol with bold black accents." class="quote-icon"/>
                        <p class="quote-text">“{{ $story->quote }}”</p>
                      </div>
                      @if ($loop->count > 1)
                      <div class="testi-controls">
                        <div class="progress">
                          <div>{{ sprintf('%02d',$loop->iteration) }}</div>
                          <div class="bars">
                            @for ($i = 1; $i <= min(7, $loop->count); $i++)
                              <div @class(['bar','is-active'=>$i == (1 + round($loop->index * min(6, $loop->count - 1) / ($loop->count - 1)))])></div>
                            @endfor
                          </div>
                          <div class="text-muted">{{ sprintf('%02d',$loop->count) }}</div>
                        </div>
                      </div>
                      @endif
                    </div>
                  </div>
                </div>
              @endforeach
              </div>
              <div class="stories-arrow is-prev w-slider-arrow-left">
                <div class="arrow-button is-outline">
                  <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" loading="lazy" width="16" height="16" alt="Dark green arrow pointing diagonally upward to the right with rounded ends." class="icon-flip"/>
                </div>
              </div>
              <div class="stories-arrow w-slider-arrow-right">
                <div class="arrow-button is-forest">
                  <img src="{{ asset('assets/images/icon-arrow-lime.svg') }}" loading="lazy" width="16" height="16" alt="Thick lime green arrow pointing diagonally upward to the right with rounded ends." class="icon-small"/>
                </div>
              </div>
              <div class="stories-nav w-slider-nav w-round w-num"></div>
            </div>
            @if ($strip->isNotEmpty())
              <div class="logo-strip">
                @each('partials.partner', $strip, 'logo')
              </div>
            @endif
          </div>
        </div>
      </section>
@endif
