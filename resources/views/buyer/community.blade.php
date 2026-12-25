<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo')
    <link rel="stylesheet" href="{{ asset('assets/css/community.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/community-film.css') }}">
</head>
<body>
<header class="wrap bar">
    <a href="{{ route('home') }}"><img class="brand" src="{{ $settings->logo() }}" alt="{{ $site['site_name'] }}"></a>
    <nav aria-label="Community sections">
        <a href="#how">How it works</a>
        <a href="#tiers">Membership tiers</a>
        <a href="#faq">FAQs</a>
    </nav>
    <div class="actions">
        <a class="lookup" href="{{ route('member.index') }}"><x-heroicon-o-user-circle />Member check</a>
        <a class="button" href="{{ route('buyer.apply') }}">Apply now <x-heroicon-o-arrow-up-right /></a>
    </div>
</header>
<main>
    <section class="hero">
        <div class="wrap split">
            <div>
                <span class="eyebrow">{{ $site['site_name'] }} Community</span>
                <h1>Try new products.<br><em>Tell us what<br>you think.</em></h1>
                <p>From your morning coffee to your evening workout, discover products that fit your routine and share what worked for you.</p>
                <div class="actions">
                    <a class="button lime" href="{{ route('buyer.apply') }}">Apply to join <x-heroicon-o-arrow-up-right /></a>
                    <a class="text-link" href="{{ route('member.index') }}">Already a member?</a>
                </div>
            </div>
            @include('buyer.film')
        </div>
    </section>

    <ul class="wrap benefits" aria-label="Member benefits">
        <li><x-heroicon-o-gift />Free to join</li>
        <li><x-heroicon-o-sparkles />Matches based on interests</li>
        <li><x-heroicon-o-lock-closed />Private product feedback</li>
        <li><x-heroicon-o-identification />Your delivery history</li>
    </ul>

    <section id="how" class="wrap split block">
        <div class="photo">
            <img src="{{ asset('assets/images/community-unboxing.webp') }}" alt="A woman taking headphones out of a delivery box" width="940" height="880" loading="lazy">
            <span><x-heroicon-o-shield-check />Try products at home</span>
        </div>
        <div>
            <span class="eyebrow">How it works</span>
            <h2>From your application<br>to your doorstep.</h2>
            <ol class="steps">
                @foreach ([
                    ['Tell us about yourself', 'Apply with your contact details, location and the kinds of products you’d like to try.'],
                    ['Get your member ID', 'Our team reviews your application. If approved, you’ll get a member ID to check your history.'],
                    ['Find a match', 'When a product fits your interests and location, our team will contact you with the details.'],
                    ['Try it in your routine', 'Follow the product guide and see how it works for you.'],
                    ['Share your experience', 'Tell our team privately what worked, what didn’t and what you’d change.'],
                ] as [$heading, $copy])
                    <li><h3>{{ $heading }}</h3><p>{{ $copy }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="categories">
        <div class="wrap block">
            <div class="row">
                <div><span class="eyebrow">Product interests</span><h2>What would you like to try?</h2></div>
                <div class="arrows" hidden>
                    <button type="button" aria-label="Previous categories" aria-controls="categories"><x-heroicon-o-arrow-left /></button>
                    <button type="button" aria-label="Next categories" aria-controls="categories"><x-heroicon-o-arrow-right /></button>
                </div>
            </div>
            <ul id="categories" tabindex="0" aria-label="Example product categories">
                @foreach ([
                    ['home-modern', 'Home & kitchen', 'Organizers, cookware'],
                    ['musical-note', 'Electronics', 'Headphones, chargers'],
                    ['sparkles', 'Personal care', 'Grooming tools, skincare'],
                    ['sun', 'Active living', 'Water bottles, yoga mats'],
                    ['computer-desktop', 'Desk essentials', 'Laptop stands, desk lamps'],
                    ['heart', 'Pet supplies', 'Toys, travel bowls'],
                ] as [$icon, $category, $examples])
                    <li><x-dynamic-component :component="'heroicon-o-'.$icon" /><h3>{{ $category }}</h3><p>{{ $examples }}</p></li>
                @endforeach
            </ul>
            <p class="note">These are examples. Product availability varies by location and timing.</p>
        </div>
    </section>

    <section id="tiers" class="wrap block">
        <span class="eyebrow">Membership tiers</span>
        <h2>Three tiers of product access.</h2>
        <p class="intro">Your tier helps the team match you with products. You can check your current tier and see any changes in your member history.</p>
        <div class="passes">
            @foreach ([
                ['Starter', 'Everyday products', 'star'],
                ['Advanced', 'Mid-range products', 'bolt'],
                ['Elite', 'Premium products', 'trophy'],
            ] as [$tier, $description, $icon])
                <article>
                    <div class="row"><span>Tier 0{{ $loop->iteration }}</span><x-dynamic-component :component="'heroicon-o-'.$icon" /></div>
                    <h3>{{ $tier }}</h3>
                    <p>{{ $description }}</p>
                </article>
            @endforeach
        </div>
        <a class="text-link" href="{{ route('member.index') }}">Check my membership <x-heroicon-o-arrow-right /></a>
    </section>

    <section class="wrap block questions" id="faq">
        <div><span class="eyebrow">FAQs</span><h2>Before you join</h2><p>Still have a question? <a href="{{ route('contact') }}">Talk to us</a></p></div>
        <div>
            @foreach ([
                'Is there a membership fee?' => 'No. Applying and joining the community are free.',
                'Who can apply?' => 'Anyone interested in trying products can submit an application. We review your location and interests against current opportunities.',
                'How often will I receive products?' => 'There is no fixed schedule. Approval doesn’t guarantee a product. Matches depend on availability, location, interests and membership tier.',
                'Can I keep the products?' => 'Some products are yours to keep. Check the terms for each opportunity before taking part.',
                'How do I move to another tier?' => 'Our team manages tier changes. You can check your tier history with your member ID or contact us if you have questions.',
                'Where can I see my deliveries?' => 'Open Member check and enter your member ID. Add your registered email to see product names and retail values. Keep your ID private.',
            ] as $question => $answer)
                <details name="community-faq"><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
            @endforeach
        </div>
    </section>

    <section class="join wrap">
        <div><span class="eyebrow">Join the community</span><h2>Ready to try something new?</h2></div>
        <a class="button lime" href="{{ route('buyer.apply') }}">Apply for free <x-heroicon-o-arrow-up-right /></a>
    </section>
</main>
<footer class="bar wrap">
    <span>© {{ now()->year }} {{ $site['site_name'] }}</span>
    <a href="{{ route('home') }}">Website</a><a href="{{ route('contact') }}">Contact</a><a href="{{ route('member.index') }}">Member check</a>
    <a href="{{ route('community.privacy') }}">Community Privacy Policy</a>
</footer>
<script>
    const rail = document.getElementById('categories');
    const arrows = document.querySelector('.arrows');
    const [back, next] = arrows.children;
    function updateArrows() {
        arrows.hidden = rail.scrollWidth <= rail.clientWidth;
        back.disabled = rail.scrollLeft <= 1;
        next.disabled = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 1;
    }
    for (const button of arrows.children) {
        button.addEventListener('click', () => {
            const step = rail.children[1].offsetLeft - rail.children[0].offsetLeft;
            rail.scrollBy({left: button === next ? step : -step});
        });
    }
    rail.addEventListener('scroll', updateArrows, {passive:true});
    window.addEventListener('resize', updateArrows);
    updateArrows();
</script>
</body>
</html>
