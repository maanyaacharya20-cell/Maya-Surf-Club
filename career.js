document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('careerForm');
  if (!form) return;

  var toast = document.getElementById('careerToast');

  function isFileProtocol() {
    return window.location.protocol === 'file:';
  }

  function showToast(msg, ok) {
    if (!toast) {
      alert(msg);
      return;
    }
    toast.textContent = msg;
    toast.style.borderColor = ok ? 'rgba(74,222,128,0.35)' : 'rgba(248,113,113,0.35)';
    toast.style.background = ok ? 'rgba(9,40,28,0.96)' : 'rgba(52,16,16,0.96)';
    toast.style.opacity = '1';
    toast.style.transform = 'translateX(-50%) translateY(0)';
    clearTimeout(window.__careerToastTimer);
    window.__careerToastTimer = setTimeout(function () {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(-50%) translateY(18px)';
    }, 3200);
  }

  // Fetch CSRF token on page load
  function fetchCsrfToken() {
    return fetch('backend/csrf_helper.php?action=get_token', {
      method: 'GET',
      credentials: 'include',
    })
      .then(function (res) {
        return res.json();
      })
      .then(function (data) {
        if (data.token) {
          var tokenInput = document.querySelector('input[name="csrf_token"]');
          if (tokenInput) {
            tokenInput.value = data.token;
          }
        }
      })
      .catch(function (err) {
        console.error('Failed to fetch CSRF token:', err);
      });
  }

  // Fetch token on page load
  fetchCsrfToken();

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (isFileProtocol()) {
      showToast('Open via http://localhost/maya-surf-club-color/career.php (XAMPP), not by double-clicking the file.', false);
      return;
    }

    var btn = form.querySelector('button[type="submit"]');
    var originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Submitting...';

    var formData = new FormData(form);

    fetch('backend/career.php', {
      method: 'POST',
      body: formData,
      credentials: 'include',
    })
      .then(function (res) {
        return res.text().then(function (t) {
          return { ok: res.ok, text: t, status: res.status };
        });
      })
      .then(function (data) {
        if (!data.ok) {
          console.error('Career form error - Status:', data.status, 'Response:', data.text);
          throw new Error(data.text || 'Failed');
        }
        showToast((data.text || 'Application submitted!').trim(), true);
        form.reset();
        // Fetch a new token for the next submission
        fetchCsrfToken();
      })
      .catch(function (err) {
        showToast(err && err.message ? err.message : 'Network error. Please try again.', false);
        console.error('Career form error:', err);
      })
      .finally(function () {
        btn.disabled = false;
        btn.textContent = originalText;
      });
  });
});
