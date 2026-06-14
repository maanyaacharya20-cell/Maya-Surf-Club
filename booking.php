<?php
include "backend/csrf_helper.php";
$csrfToken = getCsrfToken();
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reserve Table — Maya Surf Club Café</title>
  <link rel="stylesheet" href="maya-theme.css" />
  <style>
    .reservation-form {
      max-width: 520px;
      background: #fff;
      border: 1px solid var(--sand3);
      border-radius: 16px;
      padding: 2rem;
      margin: 2rem auto;
      box-shadow: 0 8px 32px rgba(31, 63, 76, .06);
    }

    .msc-field {
      margin-bottom: 1.5rem;
    }

    .msc-field label {
      display: block;
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: var(--bark);
    }

    .msc-field input,
    .msc-field textarea,
    .msc-field select {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid var(--sand3);
      border-radius: 8px;
      font-family: 'Outfit', sans-serif;
      font-size: 0.95rem;
      transition: border-color 0.2s;
    }

    .msc-field input:focus,
    .msc-field textarea:focus,
    .msc-field select:focus {
      outline: none;
      border-color: var(--ocean);
      box-shadow: 0 0 0 2px rgba(31, 63, 76, 0.1);
    }

    .msc-field textarea {
      resize: vertical;
      min-height: 100px;
    }

    .msc-btn {
      width: 100%;
      padding: 0.85rem;
      background: linear-gradient(135deg, var(--ocean), var(--ocean2));
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      margin-top: 0.5rem;
    }

    .msc-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(31, 63, 76, 0.2);
    }

    .msc-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .success-msg {
      background: #e8f5e9;
      border: 1px solid #4caf50;
      color: #2e7d32;
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1.5rem;
      display: none;
    }

    .error-msg {
      background: #ffebee;
      border: 1px solid #f44336;
      color: #c62828;
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1.5rem;
      display: none;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }

    @media (max-width: 640px) {
      .form-row {
        grid-template-columns: 1fr;
      }
      .reservation-form {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <header class="msc-header">
    <nav class="msc-nav" id="mscNav">
      <a href="hopa.html" class="msc-logo">Maya <em>Surf</em> Club</a>
      <button type="button" class="msc-nav-toggle" onclick="document.getElementById('mscNav').classList.toggle('open')" aria-label="Menu">☰</button>
      <ul class="msc-nav-links">
        <li><a href="hopa.html">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="booking.html">Book</a></li>
        <li><a href="activities.html">Activities</a></li>
        <li><a href="cafe.html">Café</a></li>
        <li><a href="blog.php">Blog</a></li>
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

  <section class="msc-page-hero">
    <div class="msc-page-hero-inner">
      <p class="msc-eyebrow">Reserve Your Spot</p>
      <h1 class="msc-page-title">Café <em>Reservation</em></h1>
      <p class="msc-page-lead">Book a table at Maya Beach Café and enjoy coastal flavours with your feet in the sand.</p>
    </div>
  </section>

  <div class="msc-wave">
    <svg viewBox="0 0 1440 48" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path d="M0 24 Q360 0 720 24 Q1080 48 1440 24 L1440 48 L0 48Z" fill="var(--foam)" />
    </svg>
  </div>

  <main class="msc-wrap">
    <form class="reservation-form" id="cafeForm">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="activity" value="Cafe Reservation">
      <input type="hidden" name="course_type" value="dine-in">
      
      <div class="success-msg" id="successMsg">
        <strong>Reservation Received!</strong> We'll confirm your table via email shortly.
      </div>

      <div class="error-msg" id="errorMsg"></div>

      <div class="msc-field">
        <label>Your Name *</label>
        <input type="text" name="name" placeholder="Full name" required />
      </div>

      <div class="msc-field">
        <label>Email *</label>
        <input type="email" name="email" placeholder="your@email.com" required />
      </div>

      <div class="msc-field">
        <label>Phone *</label>
        <input type="tel" name="phone" placeholder="+91 XXXXX XXXXX" maxlength="10" required />
      </div>

      <div class="form-row">
        <div class="msc-field">
          <label>Date *</label>
          <input type="date" name="date" required />
        </div>
        <div class="msc-field">
          <label>Time *</label>
          <input type="time" name="time" required />
        </div>
      </div>

      <div class="form-row">
        <div class="msc-field">
          <label>Number of Guests *</label>
          <input type="number" name="participants" min="1" max="20" placeholder="1" value="1" required />
        </div>
        <div class="msc-field">
          <label>Occasion</label>
          <select name="occasion">
            <option value="">Select (optional)</option>
            <option value="casual">Casual Meal</option>
            <option value="celebration">Celebration</option>
            <option value="group">Group Meal</option>
            <option value="other">Other</option>
          </select>
        </div>
      </div>

      <div class="msc-field">
        <label>Special Requests</label>
        <textarea name="message" placeholder="Dietary restrictions, preferences, or special occasions..."></textarea>
      </div>

      <button type="submit" class="msc-btn">Reserve Table</button>
    </form>
  </main>
  <footer class="msc-footer">
    <div class="msc-footer-inner">
      <div><a class="msc-footer-brand" href="hopa.html">Maya <em>Surf</em> Club</a></div>
      <div><div class="msc-foot-heading">Explore</div><a href="contact.html">Contact</a><a href="booking.html">Book Activities</a></div>
      <div><div class="msc-foot-heading">Visit</div><a href="cafe.html">Café Menu</a></div>
    </div>
    <div class="msc-footer-deco" aria-hidden="true"><span class="msc-deco-pill msc-deco-pill--cyan"></span><span class="msc-deco-pill msc-deco-pill--cyan2"></span><span class="msc-deco-pill msc-deco-pill--coral"></span></div>
    <div class="msc-footer-copy">© 2026 Maya Surf Club</div>
  </footer>

  <script>
    document.getElementById('cafeForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const form = e.target;
      const btn = form.querySelector('button[type="submit"]');
      const errorMsg = document.getElementById('errorMsg');
      const successMsg = document.getElementById('successMsg');
      
      errorMsg.style.display = 'none';
      successMsg.style.display = 'none';
      
      const formData = new FormData(form);
      
      try {
        btn.disabled = true;
        btn.textContent = 'Reserving...';
        
        const response = await fetch('backend/booking.php', {
          method: 'POST',
          body: formData
        });
        
        const text = await response.text();
        
        if (response.ok) {
          successMsg.style.display = 'block';
          form.reset();
          setTimeout(() => {
            successMsg.style.display = 'none';
          }, 5000);
        } else {
          errorMsg.textContent = text || 'Reservation failed. Please try again.';
          errorMsg.style.display = 'block';
        }
      } catch (err) {
        errorMsg.textContent = 'Network error. Please check your connection.';
        errorMsg.style.display = 'block';
        console.error('Form submission error:', err);
      } finally {
        btn.disabled = false;
        btn.textContent = 'Reserve Table';
      }
    });

    // Set minimum date to today
    const dateInput = document.querySelector('input[name="date"]');
    if (dateInput) {
      const today = new Date().toISOString().split('T')[0];
      dateInput.min = today;
    }
  </script>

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
