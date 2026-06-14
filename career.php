<?php
require_once 'backend/csrf_helper.php';
$csrfToken = getCsrfToken();
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Careers &amp; Volunteering — Maya Surf Club</title>
  <link rel="stylesheet" href="maya-theme.css" />
  <style>
    /* ── page background ── */
    body.career-page { background: var(--foam); }

    /* ── hero styles ── */
    .msc-page-hero.about-hero .msc-page-lead {
      max-width: 620px;
      color: rgba(255,255,255,.85);
      font-size: 1.05rem;
      font-weight: 300;
      line-height: 1.8;
    }
/* HERO layout like About page */
.msc-page-hero.about-hero {
  position: relative;
  min-height: clamp(300px, 40vh, 480px);
  padding: 5rem 1.5rem 2.25rem;
  display: grid;
  align-items: center;
  overflow: hidden;
}

.msc-page-hero.about-hero .msc-page-hero-inner {
  position: relative;
  z-index: 1;
  max-width: 720px;
  margin: 0;          /* removes auto centering */
  text-align: left;   /* aligns text left */
}

.msc-page-hero.about-hero .msc-eyebrow,
.msc-page-hero.about-hero .msc-page-title,
.msc-page-hero.about-hero .msc-page-lead {
  text-align: left;
}
    /* ── wave footer ── */
    .msc-hero-waves { position: relative; margin-top: -1px; line-height: 0; }
    .msc-hero-waves svg { display: block; width: 100%; }
    .w-cream { fill: var(--foam, #fdf6ee); }
    .w-gold  { fill: #f0c060; opacity: .6; }
    .w-turq  { fill: rgba(28,169,201,.5); }
    .w-deep  { fill: rgba(7,35,60,.85); }

    .career-form { max-width: 560px; margin-top: 1.5rem; padding: 2.25rem; border-left: 4px solid var(--coral2); }
    .career-layout { display: grid; grid-template-columns: 1fr 0.85fr; gap: 2.5rem; align-items: start; }
    .career-visual { border-radius: var(--card-r); min-height: 420px; background: url('https://images.unsplash.com/photo-1502680390469-be75c86b636f?w=900&q=80') center/cover; box-shadow: 0 24px 56px rgba(10,37,51,0.14); position: relative; overflow: hidden; }
    .career-visual::after { content: ''; position: absolute; inset: 0; background: linear-gradient(160deg, rgba(10,37,51,0.15), rgba(34,178,195,0.12)); }
    @media (max-width: 860px) { .career-layout { grid-template-columns: 1fr; } .career-visual { min-height: 280px; } }

    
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
<body class="career-page about-page msc-body">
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
        <li><a href="blog.php">Blog</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="career.php" aria-current="page">Careers</a></li>
        <li><a href="certificate.html">Certificate</a></li>
        <li><a href="check_status.html">Status</a></li>
        <li><a href="login.html" id="authLink">Login</a></li>
        <li id="joinLi"><a href="register.html">Join</a></li>
      </ul>
      <a href="booking.html" class="msc-nav-cta">Book now</a>
    </nav>
  </header>

  <section class="msc-page-hero about-hero">
    <div class="msc-page-hero-inner">
      <p class="msc-eyebrow">Join the crew</p>
      <h1 class="msc-page-title">Careers &amp; <em>volunteering</em></h1>
      <p class="msc-page-lead">Instructors, photographers, yoga guides, café energy — if the ocean is your office, we would love to hear from you.</p>
    </div>
  </section>
  <div class="msc-hero-waves"><svg viewBox="0 0 1440 118" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path class="w-cream" d="M0,100 L1440,100 L1440,118 L0,118Z"/><path class="w-gold" d="M0,84 C480,96 920,68 1440,80 L1440,118 L0,118Z"/><path class="w-turq" d="M0,72 C320,50 680,86 1040,64 C1280,50 1440,60 L1440,118 L0,118Z"/><path class="w-deep" d="M0,44 C280,18 560,62 820,40 C1080,16 1320,34 1440,30 L1440,118 L0,118Z"/></svg></div>

  <main class="msc-wrap msc-wrap--wide">
    <h2 class="msc-section-title">Apply <em>online</em></h2>
    <p class="msc-lead">Upload a PDF resume. We respond to shortlisted profiles by email — same backend endpoint as before.</p>

    <div class="career-layout">
    <form class="career-form msc-dash-card" id="careerForm" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
      <div class="msc-field">
        <label>Name</label>
        <input class="msc-input" type="text" name="name" placeholder="Your name" required />
      </div>
      <div class="msc-field">
        <label>Email</label>
        <input class="msc-input" type="email" name="email" placeholder="you@example.com" required />
      </div>
      <div class="msc-field">
        <label>Phone</label>
        <input class="msc-input" type="tel" name="phone" placeholder="+91 …" maxlength="10" required />
      </div>
      <div class="msc-field">
        <label>Role</label>
        <select class="msc-select" name="role" required>
          <option value="">Select role</option>
          <option>Surf Instructor</option>
          <option>Volunteer</option>
          <option>Photographer</option>
          <option>Yoga Trainer</option>
        </select>
      </div>
      <div class="msc-field">
        <label>Why Maya?</label>
        <textarea class="msc-textarea" name="message" placeholder="Tell us what you bring and what you want to learn"></textarea>
      </div>
      <div class="msc-field">
        <label>Resume (PDF)</label>
        <input type="file" name="resume" accept=".pdf,application/pdf" required />
      </div>
      <button type="submit" class="msc-btn" style="width:100%; margin-top:.5rem">Apply now</button>
    </form>
    <div class="career-visual" role="img" aria-label="Coastal surf scene"></div>
    </div>
  </main>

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
      <div><div class="msc-foot-heading">Club</div><a href="contact.html">Contact</a></div>
      <div><div class="msc-foot-heading">Explore</div><a href="booking.html">Book</a></div>
    </div>
    <div class="msc-footer-deco" aria-hidden="true"><span class="msc-deco-pill msc-deco-pill--cyan"></span><span class="msc-deco-pill msc-deco-pill--cyan2"></span><span class="msc-deco-pill msc-deco-pill--coral"></span></div>
    <div class="msc-footer-copy">© 2026 Maya Surf Club</div>
  </footer>
  <div id="careerToast" style="position:fixed;left:50%;bottom:26px;transform:translateX(-50%) translateY(18px);border:1px solid rgba(0,0,0,0.12);color:#fff;padding:12px 18px;border-radius:999px;opacity:0;transition:opacity .25s,transform .25s;z-index:9999;font-size:13px;max-width:92vw;text-align:center;pointer-events:none;"></div>
  <script src="career.js"></script>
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
