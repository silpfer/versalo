<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

  <title>Sell in 30 languages by Friday — Versalo</title>
  <meta name="description" content="Translate your Shopify store into 30 languages in one click. Reach new markets without agencies or developers.">
  <link rel="canonical" href="{{ url('/') }}">

  <meta property="og:type" content="website">
  <meta property="og:title" content="Sell in 30 languages by Friday — Versalo">
  <meta property="og:description" content="Translate your Shopify store into 30 languages in one click. Start selling to new markets this week.">
  <meta property="og:image" content="{{ asset('og-image.svg') }}">
  <meta property="og:url" content="{{ url('/') }}">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
  <div class="wrap">
    <header class="top">
      <a class="logo" href="#" aria-label="Versalo home">Versa<b>lo</b></a>
      <a class="nav-link" href="#offer">Start free trial</a>
    </header>
  </div>

  <main>
    <div class="wrap">
      <section class="hero" aria-labelledby="headline">
        <h1 id="headline">Sell in 30 languages by Friday</h1>
        <p class="lead">Versalo translates your Shopify store in one click. No agencies, no developers, no waiting.</p>
        <a class="cta" href="#offer">Translate my store</a>
        <p class="note">14-day free trial. Cancel anytime.</p>
        <div class="langs" id="langs" aria-label="Preview languages"></div>
      </section>

      <section aria-labelledby="benefits-title" style="padding-top: 0">
        <h2 class="section-title" id="benefits-title">Built to grow your store</h2>
        <p class="section-sub">Everything your store needs to sell beyond its home market.</p>
        <div class="benefits">
          <article class="benefit">
            <span class="num">01</span>
            <h3>One click, 30 languages</h3>
            <p>Products, pages and checkout are translated automatically. Launch in days, not months.</p>
          </article>
          <article class="benefit">
            <span class="num">02</span>
            <h3>Reach new markets</h3>
            <p>Meet shoppers in their own language and make it easier for them to choose your store.</p>
          </article>
          <article class="benefit">
            <span class="num">03</span>
            <h3>Your brand, kept intact</h3>
            <p>Keep product names, pricing and brand voice consistent across every language.</p>
          </article>
        </div>
      </section>
    </div>

    <section class="offer" id="offer" aria-labelledby="offer-title">
      <div class="wrap">
        <h2 class="section-title" id="offer-title">Simple, one-plan pricing</h2>
        <p class="section-sub">Everything included. Start your free trial today.</p>

        <div class="offer-grid">
          <article class="card">
            <p class="plan-name">Starter</p>
            <p class="price">$19 <small>/ month</small></p>
            <p class="price-note">Billed monthly after your 14-day trial.</p>
            <ul class="checklist">
              <li>All 30 languages</li>
              <li>Unlimited products and pages</li>
              <li>Automatic translation updates</li>
              <li>Email support</li>
            </ul>
          </article>

          <div class="card">
            <h3>Start your free trial</h3>
            <p class="trial-line">14 days free, then $19/month. No charge today.</p>
            <form id="signup" action="{{ route('signup') }}" method="post" novalidate>
              @csrf
              <div class="field" id="field-name">
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" autocomplete="name" placeholder="Jane Smith" required aria-describedby="name-error" aria-invalid="false">
                <div class="error" id="name-error" role="alert">Please enter your name.</div>
              </div>
              <div class="field" id="field-email">
                <label for="email">Work email</label>
                <input id="email" name="email" type="email" autocomplete="email" placeholder="jane@yourstore.com" required aria-describedby="email-error" aria-invalid="false">
                <div class="error" id="email-error" role="alert">Please enter a valid email address.</div>
              </div>
              <p class="form-error" id="form-error" role="alert" hidden></p>
              <button class="btn" type="submit">Start free trial</button>
            </form>
            <div class="success" id="success" role="status">Thanks! Check your inbox for your setup guide.</div>
            <p class="form-note">We never share your email.</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="wrap">© {{ date('Y') }} Versalo. This website is a demo project created for educational and portfolio purposes only. No actual products or services are offered or sold.</div>
  </footer>

</body>
</html>
