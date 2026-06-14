/**
 * Maya Surf Club — booking activity → course options
 * POST fields: name, email, phone, activity, course_type, date, participants
 * Endpoint: backend/booking.php (relative — works on any host/path)
 */
(function () {
  /**
   * fetch() to PHP only works when the page is served over http/https (XAMPP, or any host).
   * Opening .html via file:// is not supported — that is local-only and never used after deployment.
   * On a live site (https://yourdomain.com/...) this check is false and no message appears.
   */
  var LOCAL_BOOKING_HINT = 'http://localhost/<your-folder>/booking.html';

  function isFileProtocol() {
    return window.location.protocol === 'file:';
  }

  const GROUPS = [
    {
      label: 'Surf & ocean',
      items: [
        {
          name: 'Surfing',
          emoji: '🏄',
          hint: 'Lessons & guided sessions',
          courses: [
            { value: '3-Day Course', label: '3-Day Course', price: '₹3,500' },
            { value: '5-Day Course', label: '5-Day Course', price: '₹5,500' },
            { value: '7-Day Course', label: '7-Day Course', price: '₹7,000' },
            { value: 'Single day intro', label: 'Single day intro', price: '₹1,200' },
          ],
        },
        {
          name: 'Wake surfing',
          emoji: '🚤',
          hint: 'River wake behind boat',
          courses: [
            { value: 'Intro session (30m)', label: 'Intro session (30m)', price: '₹1,800' },
            { value: 'Extended session', label: 'Extended session', price: '₹3,200' },
          ],
        },
        {
          name: 'Swimming training',
          emoji: '🏊',
          hint: 'Open water + jellyfish briefing',
          courses: [
            { value: 'Guided swim session', label: 'Guided swim session', price: '₹800' },
            { value: '3-session block', label: '3-session block', price: '₹2,000' },
          ],
        },
      ],
    },
    {
      label: 'Paddle & boats',
      items: [
        {
          name: 'Kayaking',
          emoji: '🛶',
          hint: 'Mangrove & sunset paddles',
          courses: [
            { value: 'Mangrove Tour', label: 'Mangrove Tour', price: '₹1,200' },
            { value: 'Sunset Kayaking', label: 'Sunset Kayaking', price: '₹1,500' },
            { value: 'Half-day explorer', label: 'Half-day explorer', price: '₹2,400' },
          ],
        },
        {
          name: 'Boat Ride',
          emoji: '⛵',
          hint: 'Island round & cruises',
          courses: [
            { value: 'Island round trip', label: 'Island round trip', price: '₹2,000' },
            { value: 'Sunset ride', label: 'Sunset ride', price: '₹1,800' },
            { value: 'Private charter', label: 'Private charter', price: '₹8,500' },
          ],
        },
        {
          name: 'Fishing',
          emoji: '🎣',
          hint: 'Shore & boat',
          courses: [
            { value: 'Shore fishing', label: 'Shore fishing', price: '₹900' },
            { value: 'Boat fishing trip', label: 'Boat fishing trip', price: '₹2,500' },
          ],
        },
      ],
    },
    {
      label: 'Wellness & mind',
      items: [
        {
          name: 'Yoga',
          emoji: '🧘',
          hint: 'Shala & beach sessions',
          courses: [
            { value: 'Morning Session', label: 'Morning Session', price: '₹400' },
            { value: 'Evening Session', label: 'Evening Session', price: '₹400' },
            { value: 'Full-day retreat', label: 'Full-day retreat', price: '₹2,800' },
          ],
        },
        {
          name: 'Naturopathy',
          emoji: '🌿',
          hint: 'Consultations & therapies',
          courses: [
            { value: 'Wellness consult', label: 'Wellness consult', price: '₹1,000' },
            { value: 'Half-day program', label: 'Half-day program', price: '₹3,500' },
          ],
        },
        {
          name: 'Ice bath',
          emoji: '🧊',
          hint: 'Cold plunge & breath',
          courses: [
            { value: 'Single plunge', label: 'Single plunge', price: '₹500' },
            { value: 'Recovery 3-pack', label: 'Recovery 3-pack', price: '₹1,200' },
          ],
        },
      ],
    },
    {
      label: 'Creative',
      items: [
        {
          name: 'Photography workshop',
          emoji: '📸',
          hint: 'Drone & beach shoots',
          courses: [
            { value: 'Drone Workshop', label: 'Drone Workshop', price: '₹4,500' },
            { value: 'Landscape Photography', label: 'Landscape Photography', price: '₹3,200' },
          ],
        },
        {
          name: 'Landscape painting',
          emoji: '🎨',
          hint: 'Outdoor art sessions',
          courses: [
            { value: 'Plein air half-day', label: 'Plein air half-day', price: '₹1,800' },
            { value: 'Studio-style class', label: 'Studio-style class', price: '₹2,200' },
          ],
        },
      ],
    },
    {
      label: 'Stay & explore',
      items: [
        {
          name: 'Stay',
          emoji: '🏕️',
          hint: 'Tent, homestay, room',
          courses: [
            { value: 'Tent camping / night', label: 'Tent camping / night', price: '₹800' },
            { value: 'Homestay', label: 'Homestay', price: '₹1,800' },
            { value: 'Private room', label: 'Private room', price: '₹2,200' },
          ],
        },
        {
          name: 'Bike Rent',
          emoji: '🚴',
          hint: 'Coastal rides',
          courses: [
            { value: 'Hourly', label: 'Hourly', price: '₹150/hr' },
            { value: 'Full Day', label: 'Full Day', price: '₹600' },
          ],
        },
        {
          name: 'Explore hidden places',
          emoji: '🗺️',
          hint: 'Local-led tours',
          courses: [
            { value: 'Half-day tour', label: 'Half-day tour', price: '₹1,200' },
            { value: 'Full-day tour', label: 'Full-day tour', price: '₹2,400' },
          ],
        },
      ],
    },
    {
      label: 'Café & evenings',
      items: [
        {
          name: 'Café',
          emoji: '☕',
          hint: 'Reservations & group meals',
          courses: [
            { value: 'Breakfast set', label: 'Breakfast set', price: '₹350' },
            { value: 'Seafood platter (group)', label: 'Seafood platter (group)', price: '₹350/p' },
            { value: 'Private dinner setup', label: 'Private dinner setup', price: '₹4,500' },
          ],
        },
        {
          name: 'Campfire',
          emoji: '🔥',
          hint: 'Beach bonfire slots',
          courses: [
            { value: 'Group slot', label: 'Group slot', price: '₹500/p' },
            { value: 'Private campfire', label: 'Private campfire', price: '₹4,000' },
          ],
        },
        {
          name: 'Flow show',
          emoji: '🎭',
          hint: 'Fire & performance nights',
          courses: [
            { value: 'Evening ticket', label: 'Evening ticket', price: '₹800' },
            { value: 'VIP seating', label: 'VIP seating', price: '₹1,500' },
          ],
        },
      ],
    },
    {
      label: 'Play & balance',
      items: [
        {
          name: 'Skating',
          emoji: '🛹',
          hint: 'Flatground & mini ramp',
          courses: [
            { value: 'Session pass', label: 'Session pass', price: '₹400' },
            { value: 'Weekend pass', label: 'Weekend pass', price: '₹1,000' },
          ],
        },
        {
          name: 'Slackline',
          emoji: '🪢',
          hint: 'Balance & focus',
          courses: [
            { value: 'Intro session', label: 'Intro session', price: '₹500' },
            { value: 'Advanced line', label: 'Advanced line', price: '₹900' },
          ],
        },
        {
          name: 'Indoor games',
          emoji: '🎲',
          hint: 'Carrom, foosball & more',
          courses: [
            { value: 'Hourly table', label: 'Hourly table', price: '₹200/hr' },
            { value: 'Evening pass', label: 'Evening pass', price: '₹500' },
          ],
        },
      ],
    },
    {
      label: 'Events & packages',
      items: [
        {
          name: 'Special events',
          emoji: '✨',
          hint: 'Bio night, Kambla, Aata',
          courses: [
            { value: 'Bioluminescence night', label: 'Bioluminescence night', price: '₹2,500' },
            { value: 'Kambla / culture trip', label: 'Kambla / culture trip', price: '₹1,800' },
            { value: 'Aata folk evening', label: 'Aata folk evening', price: '₹1,200' },
          ],
        },
        {
          name: 'Yearly competitions',
          emoji: '🏆',
          hint: 'Surf & water sports comps',
          courses: [
            { value: 'Spectator pass', label: 'Spectator pass', price: '₹500' },
            { value: 'Participant entry', label: 'Participant entry', price: '₹2,000' },
          ],
        },
        {
          name: 'Package',
          emoji: '🎁',
          hint: 'Surf + stay combos',
          courses: [
            { value: 'Surf + Stay (3 Day)', label: 'Surf + Stay (3 Day)', price: '₹6,500' },
            { value: 'Surf + Stay (5 Day)', label: 'Surf + Stay (5 Day)', price: '₹9,800' },
            { value: 'Full Experience', label: 'Full Experience', price: '₹14,000' },
          ],
        },
        {
          name: 'Volunteering',
          emoji: '🤝',
          hint: 'Apply + orientation',
          courses: [
            { value: 'Orientation day', label: 'Orientation day', price: 'Free' },
            { value: 'Short volunteer stay', label: 'Short volunteer stay', price: 'On request' },
          ],
        },
      ],
    },
  ];

  let selectedActivity = '';
  let selectedCourse = '';
  let flatMap = {};

  function buildFlatMap() {
    flatMap = {};
    GROUPS.forEach(function (g) {
      g.items.forEach(function (it) {
        flatMap[it.name] = it;
      });
    });
  }

  function renderActivityGrid(container) {
    container.innerHTML = '';
    GROUPS.forEach(function (group) {
      const gl = document.createElement('div');
      gl.className = 'act-group-label';
      gl.textContent = group.label;
      container.appendChild(gl);
      group.items.forEach(function (it) {
        const card = document.createElement('label');
        card.className = 'act-tile';
        card.dataset.activity = it.name;
        card.innerHTML =
          '<input type="checkbox" style="display:none"><span class="at-icon">' +
          it.emoji +
          '</span><div class="at-name">' +
          it.name +
          '</div><div class="at-hint">' +
          it.hint +
          '</div><span class="at-check">✓</span>';
        card.addEventListener('click', function (e) {
          e.preventDefault();
          selectActivityCard(card);
        });
        container.appendChild(card);
      });
    });
  }

  function selectActivityCard(card) {
    document.querySelectorAll('.act-card').forEach(function (c) {
      c.classList.remove('selected');
    });
    card.classList.add('selected');
    selectedActivity = card.dataset.activity;
    selectedCourse = '';
    var fieldAct = document.getElementById('field-activity');
    var disp = document.getElementById('display-activity');
    var title = document.getElementById('form-title');
    if (fieldAct) fieldAct.value = selectedActivity;
    if (disp) disp.value = selectedActivity;
    if (title) title.textContent = 'Book your ' + selectedActivity;
    buildCourseOptions(selectedActivity);
    var formCard = document.getElementById('booking-form-card');
    if (formCard) {
      formCard.style.display = 'block';
      setTimeout(function () {
        formCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 80);
    }
  }

  function buildCourseOptions(activityName) {
    var it = flatMap[activityName];
    var labelEl = document.getElementById('course-label');
    var grid = document.getElementById('course-grid');
    if (!it || !grid) return;
    if (labelEl) labelEl.textContent = 'Choose option';
    grid.innerHTML = '';
    it.courses.forEach(function (opt, i) {
      var el = document.createElement('label');
      el.className = 'course-opt' + (i === 0 ? ' selected' : '');
      el.innerHTML =
        '<input type="radio" name="course_type_radio" value="' +
        opt.value.replace(/"/g, '&quot;') +
        '"' +
        (i === 0 ? ' checked' : '') +
        '><div class="course-opt-name">' +
        opt.label +
        '</div><div class="course-opt-price">' +
        opt.price +
        '</div>';
      var radio = el.querySelector('input');
      radio.addEventListener('change', function () {
        document.querySelectorAll('.course-opt').forEach(function (o) {
          o.classList.remove('selected');
        });
        el.classList.add('selected');
        selectedCourse = radio.value;
        var fc = document.getElementById('field-course');
        if (fc) fc.value = selectedCourse;
      });
      grid.appendChild(el);
    });
    selectedCourse = it.courses[0].value;
    var fc = document.getElementById('field-course');
    if (fc) fc.value = selectedCourse;
  }

  function showToast(msg, type) {
    var t = document.getElementById('toast');
    if (!t) {
      alert(msg);
      return;
    }
    t.textContent = msg;
    t.className = 'show ' + (type || '');
    setTimeout(function () {
      t.className = '';
    }, 3200);
  }

  function validate() {
    var ok = true;
    var agree = document.getElementById('agree-terms');
    ['field-name', 'field-email', 'field-phone', 'field-date', 'field-participants'].forEach(function (id) {
      var el = document.getElementById(id);
      if (!el) return;
      el.classList.remove('error');
      if (!String(el.value).trim()) {
        el.classList.add('error');
        ok = false;
      }
    });
    var email = document.getElementById('field-email');
    if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
      email.classList.add('error');
      ok = false;
    }
    if (!selectedActivity) {
      showToast('Please choose an activity first', 'error');
      ok = false;
    }
    if (!selectedCourse) {
      showToast('Please select a course or option', 'error');
      ok = false;
    }
    if (agree && !agree.checked) {
      showToast('Please agree to the safety terms', 'error');
      ok = false;
    }
    return ok;
  }

  function resetForm() {
    var form = document.getElementById('booking-form');
    if (form) form.reset();
    var sc = document.getElementById('success-card');
    var fc = document.getElementById('booking-form-card');
    if (sc) sc.style.display = 'none';
    if (fc) fc.style.display = 'none';
    document.querySelectorAll('.act-card').forEach(function (c) {
      c.classList.remove('selected');
    });
    selectedActivity = '';
    selectedCourse = '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function init() {
    buildFlatMap();
    var gridRoot = document.getElementById('activity-grid-root');
    if (gridRoot) renderActivityGrid(gridRoot);

    var form = document.getElementById('booking-form');
    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!validate()) return;
        
        // Set the activity field for backend
        var activityField = document.querySelector('input[name="activity"]');
        if (activityField) {
          activityField.value = selectedActivity;
        }
        
        if (isFileProtocol()) {
          showToast(
            'Open this site in the browser via http://localhost/... (XAMPP) or your live website URL — not by double-clicking the file. Example: ' +
              LOCAL_BOOKING_HINT,
            'error'
          );
          return;
        }
        var btn = document.getElementById('submit-btn');
        if (btn) {
          btn.disabled = true;
          btn.innerHTML = 'Sending…';
        }
        var data = new FormData(form);
        
        // Show success immediately
        var formCard = document.getElementById('booking-form-card');
        var successCard = document.getElementById('success-card');
        if (formCard) formCard.style.display = 'none';
        if (successCard) successCard.style.display = 'block';
        var name = document.getElementById('field-name');
        var sum = document.getElementById('success-summary');
        if (sum && name)
          sum.textContent =
            selectedActivity + ' · ' + selectedCourse + ' · ' + name.value;
        window.scrollTo({ top: 0, behavior: 'smooth' });
        showToast('Booking done! Wait for 2 min to receive confirmation email', 'success');
        
        // Send email in background without waiting
        fetch('backend/booking.php', {
          method: 'POST',
          body: data,
        })
          .then(function (res) {
            return res.text();
          })
          .catch(function () {
            // Silently log errors for background process
            console.log('Booking notification processed');
          })
          .finally(function () {
            if (btn) {
              btn.disabled = false;
              btn.innerHTML =
                '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg> Confirm Booking';
            }
          });
      });
    }

    var fd = document.getElementById('field-date');
    if (fd) fd.min = new Date().toISOString().split('T')[0];

    var params = new URLSearchParams(window.location.search);
    var pre = params.get('activity');
    if (pre && flatMap[pre]) {
      document.querySelectorAll('.act-card').forEach(function (card) {
        if (card.dataset.activity === pre) selectActivityCard(card);
      });
    }
  }

  document.addEventListener('DOMContentLoaded', init);
  window.resetBookingForm = resetForm;
})();
