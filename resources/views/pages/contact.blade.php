@extends('layouts.app')
@section('wf_page', '6af2e364744afc51ce0d4ebd')

@section('page_header')
<header class="page-header">
  <div class="container">
    <div class="ph-stack">
      <div class="breadcrumb">
        <div class="tag-dot tag-dot-lime"></div>
        <a href="{{ route('home') }}" class="breadcrumb-link">Home</a>
        <div>/</div>
        <div class="breadcrumb-current">Contact</div>
      </div>
      <div class="ph-row">
        <h1 class="ph-title">Let’s Talk About<br>Your Listing</h1>
        <p class="ph-desc">Request a free Amazon listing audit, arrange a call or ask our SEO team a question. Share your ASIN so we can look at the right product.</p>
      </div>
    </div>
  </div>
</header>
@endsection

@section('content')
<section id="contact-form" class="section">
  <div class="container">
    <div class="contact-row">
      <div class="contact-form-card">
        <h2 class="heading-h3">Send us a message</h2>
        @if (session('contact_sent'))
          <div class="form-success" role="status">Thanks for reaching out. {{ $site['site_name'] }} has received your enquiry.</div>
        @endif
        @if ($errors->any())
          <div class="form-error" role="alert">
            @foreach ($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          </div>
        @endif
        <form action="{{ route('contact.store') }}" id="contact-form-el" method="post" class="contact-form">
          @csrf
          <div class="form-row">
            <div class="form-field">
              <label for="contact-name" class="form-label">Full name *</label>
              <input id="contact-name" class="form-input w-input" name="name" value="{{ old('name') }}" maxlength="150" autocomplete="name" placeholder="Jane Cooper" required>
            </div>
            <div class="form-field">
              <label for="contact-email" class="form-label">Email *</label>
              <input id="contact-email" class="form-input w-input" name="email" type="email" value="{{ old('email') }}" maxlength="254" autocomplete="email" placeholder="jane@example.com" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <label for="contact-phone" class="form-label">Phone</label>
              <input id="contact-phone" class="form-input w-input" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="40" placeholder="Include country code">
            </div>
            <div class="form-field">
              <label for="contact-interest" class="form-label">I’m interested in *</label>
              <select id="contact-interest" name="interest" class="form-input w-select" required>
                @foreach ($interests as $key => $label)
                  <option value="{{ $key }}" @selected(old('interest', request()->query('interest', 'general')) === $key)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-field">
            <label for="contact-listing" class="form-label">Amazon listing URL or ASIN</label>
            <input id="contact-listing" class="form-input w-input" name="listing" value="{{ old('listing') }}" maxlength="2048" placeholder="https://www.amazon.com/dp/…">
          </div>
          <div class="form-field">
            <label for="contact-message" class="form-label">Message</label>
            <textarea id="contact-message" class="form-input is-textarea w-input" name="message" maxlength="5000" placeholder="Which product or keyword would you like help with?">{{ old('message') }}</textarea>
          </div>
          <small>See how we use your enquiry in our <a style="color:inherit;text-decoration:underline" href="{{ route('privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>.</small>
          <label class="form-consent">
            <input type="checkbox" name="consent" value="1" required class="form-checkbox" @checked(old('consent') === '1')>
            <span class="form-consent-text">I agree to be contacted about my enquiry. *</span>
          </label>
          <button type="submit" class="button-group">
            <span class="button-primary">Send message</span>
            <span class="arrow-button">
              <img src="{{ asset('assets/images/icon-arrow-up-right.svg') }}" width="16" height="16" alt="" class="icon-small">
            </span>
          </button>
        </form>
      </div>
      @if ($phone || !empty($site['email']) || !empty($site['address']) || !empty($site['map_url']) || !empty($site['whatsapp']))
        <aside class="contact-side" aria-label="Contact details">
          @if ($phone)
            <a href="tel:{{ $phone }}" class="contact-card w-inline-block">
              <div class="contact-icon"><img src="{{ asset('assets/images/icon-phone.svg') }}" alt="" class="icon-medium"></div>
              <div class="contact-text">
                <div class="text-small">Call us</div>
                <div class="text-h4">{{ $site['phone'] }}</div>
              </div>
            </a>
          @endif
          @if (!empty($site['email']))
            <a href="mailto:{{ $site['email'] }}" class="contact-card w-inline-block">
              <div class="contact-icon"><img src="{{ asset('assets/images/icon-mail.svg') }}" alt="" class="icon-medium"></div>
              <div class="contact-text">
                <div class="text-small">Email us</div>
                <div class="text-h4">{{ $site['email'] }}</div>
              </div>
            </a>
          @endif
          @if (!empty($site['whatsapp']))
            <a href="https://wa.me/{{ ltrim($site['whatsapp'], '+') }}" class="contact-card w-inline-block">
              <div class="contact-icon"><img src="{{ asset('assets/images/icon-phone.svg') }}" alt="" class="icon-medium"></div>
              <div class="contact-text">
                <div class="text-small">WhatsApp</div>
                <div class="text-h4">{{ $site['whatsapp'] }}</div>
              </div>
            </a>
          @endif
          @if (!empty($site['address']))
            <div class="contact-card">
              <div class="contact-icon"><img src="{{ asset('assets/images/icon-location.svg') }}" alt="" class="icon-medium"></div>
              <div class="contact-text">
                <div class="text-small">Visit us</div>
                @foreach (preg_split('/\R/', $site['address'], flags: PREG_SPLIT_NO_EMPTY) as $line)
                  <div class="{{ $loop->first ? 'text-h4' : 'text-small is-body' }}">{{ $line }}</div>
                @endforeach
              </div>
            </div>
          @endif
          @if (!empty($site['map_url']) || !empty($site['address']))
            <div class="map-card">
              <div class="map-road"></div>
              <div class="map-road is-vertical"></div>
              <div class="map-pin"><img src="{{ asset('assets/images/icon-map-pin.svg') }}" width="24" height="24" alt="" class="icon-large"></div>
              <a href="{{ $site['map_url'] ?? 'https://maps.google.com/?q='.rawurlencode($site['address']) }}" class="map-label">{{ $site['site_name'] }} · Open in Maps</a>
            </div>
          @endif
        </aside>
      @endif
    </div>
  </div>
</section>
@endsection
