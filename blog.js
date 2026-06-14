document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('blogPostForm');
  var feed = document.getElementById('blogFeed');
  var toast = document.getElementById('blogToast');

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
    clearTimeout(window.__blogToastTimer);
    window.__blogToastTimer = setTimeout(function () {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(-50%) translateY(18px)';
    }, 3200);
  }

  function esc(s) {
    return String(s || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function renderPost(p) {
    var date = '';
    try {
      date = new Date(p.created_at).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });
    } catch (e) {}
    return (
      '<article class="u-post">' +
      '<div class="u-post-meta">Guest · ' +
      esc(date || 'Just now') +
      '</div>' +
      '<h3 class="u-post-title">' +
      esc(p.title) +
      '</h3>' +
      '<p class="u-post-by">by <b>' +
      esc(p.name) +
      '</b></p>' +
      '<div class="u-post-content">' +
      esc(p.content).replace(/\n/g, '<br>') +
      '</div>' +
      '</article>'
    );
  }

  function loadPosts() {
    if (!feed) return;
    if (isFileProtocol()) {
      feed.innerHTML =
        '<div style="color:rgba(31,41,55,0.62);background:#fff;border:1px solid var(--sand3);padding:14px;border-radius:12px">Open using <b>http://localhost/maya-surf-club-color/blog.php</b> (XAMPP). Blog posts load from PHP backend.</div>';
      return;
    }
    feed.innerHTML = 'Loading posts…';
    fetch('backend/blog_list.php')
      .then(function (r) {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
      })
      .then(function (posts) {
        if (!Array.isArray(posts) || posts.length === 0) {
          feed.innerHTML =
            '<div style="color:rgba(31,41,55,0.62);background:#fff;border:1px solid var(--sand3);padding:14px;border-radius:12px">No guest posts yet. Be the first to share!</div>';
          return;
        }
        feed.innerHTML = posts.map(renderPost).join('');
      })
      .catch(function () {
        feed.innerHTML =
          '<div style="color:#a33;background:#fff;border:1px solid rgba(248,113,113,.25);padding:14px;border-radius:12px">Could not load posts. Make sure Apache + MySQL are running.</div>';
      });
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (isFileProtocol()) {
        showToast('Open via http://localhost/... (XAMPP) to submit posts.', false);
        return;
      }
      var btn = form.querySelector('button[type="submit"]');
      var old = btn ? btn.textContent : '';
      if (btn) {
        btn.disabled = true;
        btn.textContent = 'Posting…';
      }
      fetch('backend/blog_submit.php', { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
        .then(function (r) {
          return r.text().then(function (t) {
            return { ok: r.ok, text: t };
          });
        })
        .then(function (res) {
          if (!res.ok) throw new Error(res.text || 'Failed');
          showToast(res.text || 'Posted!', true);
          form.reset();
          loadPosts();
        })
        .catch(function (err) {
          showToast(err && err.message ? err.message : 'Could not post', false);
        })
        .finally(function () {
          if (btn) {
            btn.disabled = false;
            btn.textContent = old || 'Post my experience';
          }
        });
    });
  }

  loadPosts();
});
