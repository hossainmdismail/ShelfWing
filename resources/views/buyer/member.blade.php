<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Member history | {{ $settings->general['site_name'] }}</title>
    <link rel="icon" href="{{ $settings->favicon() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/member.css') }}">
</head>
<body>
<header class="bar">
    <a href="{{ route('home') }}"><img src="{{ $settings->logo() }}" alt="{{ $settings->general['site_name'] }}" width="172"></a>
    <nav><a href="{{ route('contact') }}">Get help</a>
        @isset($shortId)
            <a class="pill" href="{{ route('member.index') }}">Close profile ↗</a>
        @else
            <a class="pill" href="{{ route('buyer.apply') }}">Apply to join ↗</a>
        @endisset
    </nav>
</header>
<main>
    @isset($shortId)
        <section class="hero summary">
            <div>
                <span class="label">Member overview</span>
                <h1>{{ $tier }} <em>member</em></h1>
                <p class="identity"><b>{{ $status }}</b> {{ $shortId }} <span>Since {{ $joined }}</span></p>
            </div>
            <dl>
                <div><dt>Units pending</dt><dd>{{ number_format($pending) }}</dd></div>
                <div><dt>Units received</dt><dd>{{ number_format($received) }}</dd></div>
                @if ($detailed)
                    <div><dt>Delivered retail value · USD</dt><dd>${{ number_format($retail / 100, 2) }}</dd></div>
                @endif
            </dl>
        </section>
        <section class="history">
            @if ($tierChanges->isNotEmpty())
                <details class="unlock" style="margin-bottom:28px">
                    <summary>Tier history</summary>
                    @foreach ($tierChanges as $change)
                        <p class="row" style="margin-top:12px"><span>{{ $change['from'] }} → {{ $change['to'] }}</span><time>{{ $change['date'] }}</time></p>
                    @endforeach
                </details>
            @endif
            <div class="row"><h2>Delivery history</h2>
                @if ($orders->isNotEmpty())
                    <label class="filter" hidden>Show
                        <select id="status">
                            <option value="all">All deliveries</option>
                            @foreach (['Assigned', 'Shipped', 'Delivered', 'Cancelled'] as $state)
                                <option>{{ $state }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
            </div>
            @unless ($detailed)
                <details class="unlock">
                    <summary>Show product names and retail values</summary>
                    <form method="post" action="{{ route('member.lookup') }}">
                        @csrf
                        <input type="hidden" name="member_id" value="{{ $shortId }}">
                        <label>Registered email<input type="email" name="email" maxlength="254" autocomplete="email" required></label>
                        <button>View details →</button>
                    </form>
                </details>
            @endunless
            @foreach ($orders as $order)
                <article data-status="{{ $order->status }}">
                    <div class="row">
                        <div>
                            <h3>{{ $detailed ? $order->product_name : 'Delivery '.($orders->count() - $loop->index) }}</h3>
                            <p>{{ $order->quantity }} {{ Str::plural('unit', $order->quantity) }} @if ($detailed) · ${{ number_format($order->quantity * $order->retail_cents / 100, 2) }} retail @endif</p>
                        </div>
                        <b class="badge">{{ $order->status }}</b>
                    </div>
                    <ol>
                        @foreach (['Assigned' => $order->created_at, 'Shipped' => $order->shipped_at, 'Delivered' => $order->delivered_at, 'Cancelled' => $order->cancelled_at] as $step => $date)
                            @if ($date)
                                <li>{{ $step }} <time datetime="{{ $date->toDateString() }}">{{ $date->toFormattedDateString() }}</time></li>
                            @endif
                        @endforeach
                    </ol>
                </article>
            @endforeach
            <p id="empty" @if ($orders->isNotEmpty()) hidden @endif>{{ $orders->isEmpty() ? 'No deliveries yet. Your first product will appear here once assigned.' : 'No deliveries match this status.' }}</p>
        </section>
        <script>
            const filter = document.querySelector('#status');
            if (filter) {
                filter.parentElement.hidden = false;
                filter.addEventListener('change', () => {
                    document.querySelectorAll('article[data-status]').forEach(item => {
                        item.hidden = filter.value !== 'all' && item.dataset.status !== filter.value;
                    });
                    document.querySelector('#empty').hidden = !!document.querySelector('article:not([hidden])');
                });
            }
        </script>
    @else
        <section class="hero lookup">
            <div class="intro">
                <span class="label">Member access</span>
                <h1>Your deliveries,<br><em>all in one place.</em></h1>
                <p>Check your membership tier, see what’s on the way and look back at past deliveries.</p>
                <div class="pass" aria-hidden="true">
                    <div class="row"><img src="{{ asset('assets/images/shelfwing-mark.png') }}" alt="" width="42"><strong>MEMBER PASS</strong></div>
                    <div class="barcode"></div>
                    <div class="row"><code>SW-…A1B2C3D4</code><small>SAMPLE</small></div>
                </div>
            </div>
            <section class="panel">
                <h2>Find your membership</h2>
                <p>Keep your ID private. Anyone with its last 8 characters can see a matching membership summary. A matching email also reveals product names and retail values without inbox verification. <a style="color:inherit;text-decoration:underline" href="{{ route('community.privacy') }}">Community Privacy Policy</a></p>
                <form method="post" action="{{ route('member.lookup') }}">
                    @csrf
                    <label for="member_id">Member ID</label>
                    <input id="member_id" name="member_id" maxlength="32" placeholder="SW-…A1B2C3D4" required autocomplete="off" spellcheck="false" autocapitalize="characters" aria-describedby="hint">
                    <small id="hint">Full ID or the last 8 characters</small>
                    <label for="email">Registered email <span>Optional</span></label>
                    <input id="email" name="email" type="email" maxlength="254" autocomplete="email" placeholder="you@example.com" aria-describedby="explain">
                    <small id="explain">Include it to see product names and retail values.</small>
                    @isset($error)<p role="alert">{{ $error }}</p>@endisset
                    <button>View my history <span>→</span></button>
                </form>
                <a href="{{ route('contact') }}">Can’t find your ID?</a>
            </section>
        </section>
        <section class="faq">
            <h2>Good to know</h2>
            <div>
                <details><summary>Where do I find my member ID?</summary><p>Look for the code starting with SW- in your membership confirmation. If you haven’t received it, <a href="{{ route('contact') }}">contact our team</a>.</p></details>
                <details><summary>What can someone see with my ID?</summary><p>Anyone with your ID can see your tier history, membership status, joining month, quantities and delivery dates. Keep your ID private. Contact details, payment references and private notes never appear here.</p></details>
                <details><summary>What counts as pending?</summary><p>Assigned and shipped units are pending until they’re delivered or cancelled. Only delivered units count towards received retail value.</p></details>
            </div>
        </section>
    @endisset
</main>
<footer class="bar"><span>© {{ now()->year }} {{ $settings->general['site_name'] }}</span><a href="{{ route('home') }}">Back to website ↗</a></footer>
</body>
</html>
