<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buyer application | {{ $settings->general['site_name'] }}</title>
    <link rel="icon" href="{{ $settings->favicon() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/webflow.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/buyer-apply.css?v=4') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/community-film.css') }}">
</head>
<body>
<main class="buyer-application">
    <aside>
        <a class="apply-logo" href="{{ route('home') }}"><img src="{{ $settings->logo() }}" width="110" alt="{{ $settings->general['site_name'] }}"></a>
        @include('buyer.film')
        <div>
            <h1>What would you like to try?</h1>
            <p>Tell us where you live and which products interest you. Our team will contact you about your application.</p>
        </div>
        <p class="buyer-policy">Before accepting a product, check the participation terms and whether you can keep it. Share your feedback directly with our team.</p>
    </aside>
    <section>
        @if (session('applied'))
            <h2>Application received</h2>
            <p role="status">Thank you. We’ll use the contact details you provided to follow up.</p>
            <a class="button-primary" href="{{ route('home') }}">Back to website</a>
        @else
            <h2>Buyer application</h2>
            <p>Fields marked * are required.</p>
            <form class="contact-form" method="post" action="{{ route('buyer.apply.store') }}">
                @csrf
                @foreach (['name'=>['Full name','text',150], 'email'=>['Email','email',254], 'phone'=>['Phone','tel',40], 'whatsapp'=>['WhatsApp','tel',40], 'location'=>['City and country','text',255]] as $key=>[$label,$type,$limit])
                    <div class="form-field">
                        <label class="form-label" for="{{ $key }}">{{ $label }}{{ $key==='whatsapp'?' (optional)':' *' }}</label>
                        <input class="form-input w-input" type="{{ $type }}" name="{{ $key }}" id="{{ $key }}" value="{{ is_string(old($key)) ? old($key) : '' }}" maxlength="{{ $limit }}" @required($key!=='whatsapp')>
                        @error($key)<small role="alert">{{ $message }}</small>@enderror
                    </div>
                @endforeach
                <div class="form-field">
                    <label for="application" class="form-label">Product interests (optional)</label>
                    <textarea class="form-input is-textarea w-input" id="application" name="application" maxlength="2000" placeholder="For example, kitchen tools or stationery">{{ is_string(old('application')) ? old('application') : '' }}</textarea>
                    @error('application')<small role="alert">{{ $message }}</small>@enderror
                </div>
                <small>Learn how we handle your application in our <a style="color:inherit;text-decoration:underline" href="{{ route('community.privacy') }}" target="_blank" rel="noopener">Community Privacy Policy</a>.</small>
                <label class="form-consent"><input type="checkbox" name="consent" value="1" required @checked(old('consent')==='1')> I agree to be contacted about my application. *</label>
                @error('consent')<small role="alert">{{ $message }}</small>@enderror
                <button type="submit" class="button-primary">Submit application →</button>
            </form>
        @endif
    </section>
</main>
</body>
</html>
