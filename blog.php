<?php
require_once 'backend/csrf_helper.php';
$csrfToken = getCsrfToken();
?><!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Blog — Maya Surf Club</title>
  <link rel="stylesheet" href="maya-theme.css" />
  <style>
    /* ── page background ── */
    body.blog-page { background: var(--foam); }

    /* ============================================================
       HERO
    ============================================================ */
    .msc-page-hero.blog-hero {
      position: relative;
      min-height: clamp(300px, 40vh, 480px);
      padding: 5rem 1.5rem 2.25rem;
      display: grid;
      align-items: center;
      overflow: hidden;
    }

    .msc-page-hero.blog-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background:
        linear-gradient(160deg, rgba(7,35,60,.78), rgba(18,58,86,.26)),
        url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      z-index: -2;
    }

    .msc-page-hero.blog-hero::after {
      content: '';
      position: absolute;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.78' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.08'/%3E%3C/svg%3E");
      z-index: -1;
      pointer-events: none;
    }

    .msc-page-hero.blog-hero .msc-page-hero-inner {
      position: relative;
      z-index: 1;
      max-width: 720px;
      margin: 0;
      text-align: left;
    }

    .msc-page-hero.blog-hero .msc-eyebrow {
      color: rgba(255,255,255,.95);
      letter-spacing: .18em;
      margin-bottom: 1rem;
    }

    .msc-page-hero.blog-hero .msc-page-title {
      font-size: clamp(3rem, 5vw, 4.4rem);
      line-height: 1.02;
      color: #fff;
      margin-bottom: 1rem;
    }

    .msc-page-hero.blog-hero .msc-page-title em { color: var(--coral2); }

    .msc-page-hero.blog-hero .msc-page-lead {
      max-width: 620px;
      color: rgba(255,255,255,.85);
      font-size: 1.05rem;
      font-weight: 300;
      line-height: 1.8;
    }

    /* ============================================================
       WAVE FOOTER
    ============================================================ */
    .msc-hero-waves { position: relative; margin-top: -1px; line-height: 0; }
    .msc-hero-waves svg { display: block; width: 100%; }
    .w-cream { fill: var(--foam, #fdf6ee); }
    .w-gold  { fill: #f0c060; opacity: .6; }
    .w-turq  { fill: rgba(28,169,201,.5); }
    .w-deep  { fill: rgba(7,35,60,.85); }

    /* ============================================================
       WRAP & CONTENT
    ============================================================ */
    .msc-wrap { max-width: 1200px; margin: 0 auto; padding: 0 2rem; }
    .msc-wrap--wide { max-width: 1300px; }

    .blog-layout {
      display: grid;
      gap: 1.5rem;
      margin-top: 2rem;
    }

    .post {
      background: #fff;
      border: 1px solid var(--sand3);
      border-radius: 16px;
      overflow: hidden;
      display: grid;
      grid-template-columns: 160px 1fr;
    }

    @media (max-width: 640px) {
      .post {
        grid-template-columns: 1fr;
      }
    }

    .post-visual {
      min-height: 140px;
      background-size: cover;
      background-position: center;
    }

    .v1 {
      background-image: linear-gradient(135deg, #1f3f4c, #1ca9c9);
    }

    .v2 {
      background-image: linear-gradient(135deg, #557087, #84a0bd);
    }

    .v3 {
      background-image: linear-gradient(135deg, #e6804e, #fbd437);
    }

    .post-body {
      padding: 1.25rem 1.5rem;
    }

    .post-meta {
      font-size: 11px;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--coral);
      margin-bottom: .35rem;
    }

    .post-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.35rem;
      color: var(--bark);
      margin-bottom: .5rem;
    }

    .post-excerpt {
      font-size: .9rem;
      color: rgba(31, 41, 55, 0.62);
      font-weight: 300;
      line-height: 1.65;
    }

    .guest-form {
      background: #fff;
      border: 1px solid var(--sand3);
      border-radius: 16px;
      padding: 1.75rem;
      box-shadow: 0 8px 32px rgba(31, 63, 76, .06);
    }

    .guest-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    @media (max-width: 640px) {
      .guest-grid {
        grid-template-columns: 1fr;
      }
    }

    .u-post {
      background: #fff;
      border: 1px solid var(--sand3);
      border-radius: 16px;
      padding: 1.25rem 1.5rem;
    }

    .u-post-meta {
      font-size: 11px;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: var(--coral);
      margin-bottom: .35rem;
    }

    .u-post-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.35rem;
      color: var(--bark);
      margin-bottom: .35rem;
    }

    .u-post-by {
      color: rgba(31, 41, 55, 0.62);
      font-size: .9rem;
      margin-bottom: .75rem;
    }

    .u-post-content {
      font-size: .95rem;
      color: rgba(31, 41, 55, 0.68);
      font-weight: 300;
      line-height: 1.75;
    }

    #blogToast {
      position: fixed;
      left: 50%;
      bottom: 26px;
      transform: translateX(-50%) translateY(18px);
      border: 1px solid rgba(0, 0, 0, 0.12);
      color: #fff;
      padding: 12px 18px;
      border-radius: 999px;
      opacity: 0;
      transition: opacity .25s, transform .25s;
      z-index: 9999;
      font-size: 13px;
      max-width: 92vw;
      text-align: center;
      pointer-events: none;
    }

    /* ============================================================
       COASTAL SCENE (page-end illustration)
    ============================================================ */
    .msc-page-end {
      position: relative;
      height: 180px;
      overflow: hidden;
      margin-top: .5rem;
      isolation: isolate;
    }

    .coastal-waves-svg {
      position: absolute;
      bottom: 0; left: 0; right: 0;
      width: 100%; height: 100%;
      display: block;
    }

    .coastal-illus {
      position: absolute;
      bottom: 28px;
      right: 9%;
      display: flex;
      align-items: flex-end;
      gap: .2rem;
      pointer-events: none;
      z-index: 5;
    }
    .ci-palm     { font-size: 2.8rem; line-height: 1; filter: drop-shadow(0 3px 6px rgba(0,0,0,.18)); }
    .ci-palm--sm { font-size: 2rem; }
    .ci-hut      { font-size: 2.4rem; line-height: 1; filter: drop-shadow(0 3px 6px rgba(0,0,0,.15)); }

    .coastal-birds {
      position: absolute;
      top: 18px; right: 22%;
      color: rgba(7,35,60,.38);
      font-size: .95rem;
      letter-spacing: .5rem;
      pointer-events: none;
      z-index: 5;
    }
  </style>
</head>

<body class="blog-page">
  <header class="msc-header">
    <nav class="msc-nav" id="mscNav">
      <a href="hopa.html" class="msc-logo">Maya <em>Surf</em> Club</a>
      <button type="button" class="msc-nav-toggle" onclick="document.getElementById('mscNav').classList.toggle('open')"
        aria-label="Menu">☰</button>
      <ul class="msc-nav-links">
        <li><a href="hopa.html">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="booking.html">Book</a></li>
        <li><a href="activities.html">Activities</a></li>
        <li><a href="cafe.html">Café</a></li>
        <li><a href="blog.php" aria-current="page">Blog</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="career.php">Careers</a></li>
        <li><a href="certificate.html">Certificate</a></li>
        <li><a href="check_status.html">Status</a></li>
        <li><a href="login.html" id="authLink">Login</a></li>
        <li id="joinLi"><a href="register.html">Join</a></li>
      </ul>
      <a href="booking.html" class="msc-nav-cta">Book now</a>
    </nav>
  </header>

  <section class="msc-page-hero blog-hero msc-page-hero--tall">
    <div class="msc-page-hero-inner">
      <p class="msc-eyebrow">Stories from the coast</p>
      <h1 class="msc-page-title">Notes from <em>Mulki</em></h1>
      <p class="msc-page-lead">Guides, guest diaries, and behind-the-scenes from our surf family — new posts land here
        first.</p>
    </div>
  </section>
  <div class="msc-hero-waves"><svg viewBox="0 0 1440 118" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path class="w-cream" d="M0,100 L1440,100 L1440,118 L0,118Z"/><path class="w-gold" d="M0,84 C480,96 920,68 1440,80 L1440,118 L0,118Z"/><path class="w-turq" d="M0,72 C320,50 680,86 1040,64 C1280,50 1440,60 L1440,118 L0,118Z"/><path class="w-deep" d="M0,44 C280,18 560,62 820,40 C1080,16 1320,34 1440,30 L1440,118 L0,118Z"/></svg></div>

  <main class="msc-wrap">
    <h2 class="msc-section-title">Share your <em>experience</em></h2>
    <p class="msc-lead">Write a quick guest post — it will appear below instantly (saved in our MySQL database).</p>

    <form class="guest-form" id="blogPostForm">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
      <div class="guest-grid">
        <div class="msc-field">
          <label>Your name</label>
          <input class="msc-input" name="name" required placeholder="Your name" />
        </div>
        <div class="msc-field">
          <label>Email (optional)</label>
          <input class="msc-input" type="email" name="email" placeholder="you@example.com" />
        </div>
      </div>
      <div class="msc-field">
        <label>Title</label>
        <input class="msc-input" name="title" required placeholder="Eg: My first surf lesson at Maya" />
      </div>
      <div class="msc-field">
        <label>Your experience</label>
        <textarea class="msc-textarea" name="content" required
          placeholder="Tell your story… (what you did, how it felt, tips for others)"></textarea>
      </div>
      <button type="submit" class="msc-btn msc-btn-ocean" style="width:100%">Post my experience</button>
    </form>

    <div class="blog-layout">
      <article class="post">
        <div class="post-visual v1"></div>
        <div class="post-body">
          <div class="post-meta">Surf · Apr 2026</div>
          <h2 class="post-title">Best months to surf Mulki</h2>
          <p class="post-excerpt">From monsoon closures to winter swells — a practical month-by-month look at tide
            windows, crowd levels, and what to pack.</p>
        </div>
      </article>
      <article class="post">
        <div class="post-visual v2"></div>
        <div class="post-body">
          <div class="post-meta">Wellness · Mar 2026</div>
          <h2 class="post-title">Ice bath mornings: a guest diary</h2>
          <p class="post-excerpt">Seven sunrises, seven plunges — how cold water and yoga on the sand rewired one
            traveller's nervous system.</p>
        </div>
      </article>
      <article class="post">
        <div class="post-visual v3"></div>
        <div class="post-body">
          <div class="post-meta">Nature · Feb 2026</div>
          <h2 class="post-title">Kayaking the mangroves at dawn</h2>
          <p class="post-excerpt">Kingfishers, herons, and glass-still water before the coast wakes up — route notes
            from our guides.</p>
        </div>
      </article>
    </div>
    <p style="margin-top:2rem; text-align:center; color:var(--tide); font-size:.9rem">More stories coming soon. <a
        href="booking.php" style="color:var(--ocean2)">Book a trip</a> and you might be in the next feature.</p>

    <h2 class="msc-section-title" style="margin-top:3rem">Guest posts <em>live</em></h2>
    <div class="blog-layout" id="blogFeed"></div>
  </main>

  <!-- ============================================================
       COASTAL SCENE (page-end illustration)
  ============================================================ -->
  <div class="msc-page-end" aria-hidden="true">
    <svg class="coastal-waves-svg" viewBox="0 0 1440 180" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path d="M0,80 C360,40 720,120 1080,70 C1260,48 1380,60 1440,55 L1440,180 L0,180Z" fill="rgba(28,169,201,.32)"/>
      <path d="M0,100 C300,58 620,130 920,88 C1100,62 1300,78 1440,73 L1440,180 L0,180Z" fill="rgba(28,169,201,.52)"/>
      <path d="M0,122 C240,92 480,142 720,118 C960,92 1200,122 1440,108 L1440,180 L0,180Z" fill="#1a4a60"/>
    </svg>
    <div class="coastal-birds">^ ^ ^</div>
    <div class="coastal-illus">
      <span class="ci-palm ci-palm--sm">🌴</span>
      <span class="ci-palm">🌴</span>
      <span class="ci-hut">🏠</span>
      <span class="ci-palm">🌴</span>
      <span class="ci-palm ci-palm--sm">🌴</span>
    </div>
  </div>

  <footer class="msc-footer">
    <div class="msc-footer-inner">
      <div><a class="msc-footer-brand" href="hopa.html">Maya <em>Surf</em> Club</a></div>
      <div><div class="msc-foot-heading">Links</div><a href="hopa.html">Home</a><a href="contact.html">Contact</a></div>
      <div><div class="msc-foot-heading">Book</div><a href="booking.php">Booking</a><a href="check_status.html">Status</a></div>
    </div>
    <div class="msc-footer-deco" aria-hidden="true"><span class="msc-deco-pill msc-deco-pill--cyan"></span><span class="msc-deco-pill msc-deco-pill--cyan2"></span><span class="msc-deco-pill msc-deco-pill--coral"></span></div>
    <div class="msc-footer-copy">© 2026 Maya Surf Club</div>
  </footer>
  <div id="blogToast"></div>
  <script src="blog.js?v=1"></script>
  <script>
    (function() {
      try {
        import('./FIREBASE.js').then(({ _auth }) => {
          import('https://www.gstatic.com/firebasejs/12.6.0/firebase-auth.js').then(({ signOut }) => {
            setTimeout(() => {
              _auth.onAuthStateChanged((user) => {
                const authLink = document.getElementById('authLink');
                const joinLi = document.getElementById('joinLi');
                if (user) {
                  if (authLink) { authLink.textContent = 'Logout'; authLink.href = '#'; authLink.onclick = (e) => { e.preventDefault(); signOut(_auth).then(() => { window.location.href = 'hopa.html'; }).catch(err => console.error('Logout error:', err)); }; }
                  if (joinLi) joinLi.style.display = 'none';
                } else {
                  if (authLink) { authLink.textContent = 'Login'; authLink.href = 'login.html'; authLink.onclick = null; }
                  if (joinLi) joinLi.style.display = 'list-item';
                }
              });
            }, 100);
          });
        });
      } catch (err) { console.error('Auth setup error:', err); }
    })();
  </script>
</body>

</html>
