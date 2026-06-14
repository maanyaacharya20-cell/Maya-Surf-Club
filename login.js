import { _auth, getNextRedirect } from './FIREBASE.js';
import { signInWithEmailAndPassword, signOut } from 'https://www.gstatic.com/firebasejs/12.6.0/firebase-auth.js';

function friendlyAuthError(err) {
  const code = err && err.code ? err.code : '';
  if (code === 'auth/invalid-credential' || code === 'auth/wrong-password' || code === 'auth/user-not-found') {
    return 'Incorrect email or password.';
  }
  if (code === 'auth/invalid-email') return 'Please enter a valid email address.';
  if (code === 'auth/too-many-requests') return 'Too many attempts. Wait a few minutes and try again.';
  if (code === 'auth/operation-not-allowed') {
    return 'Email login is disabled. In Firebase Console enable Authentication → Email/Password.';
  }
  return err && err.message ? err.message : 'Login failed. Please try again.';
}

function showMessage(el, html, type) {
  if (!el) return;
  el.hidden = false;
  el.className = 'auth-message auth-message--' + (type || 'info');
  el.innerHTML = html;
}

function getNextPage(params) {
  var next = params.get('next') || 'booking.html';
  if (!/^[a-zA-Z0-9._-]+\.(html|php)$/.test(next)) {
    next = 'booking.html';
  }
  return next;
}

document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('signin');
  var params = new URLSearchParams(window.location.search);
  var msg = document.getElementById('login-message');
  var errBox = document.getElementById('login-error');
  var next = getNextPage(params);

  if (params.get('verified') === '1') {
    showMessage(
      msg,
      '<strong>Email verified!</strong> Log in below to continue to <strong>' + next + '</strong>.',
      'success'
    );
  } else {
    showMessage(
      msg,
      'You must <strong>verify your email</strong> first (link sent when you registered). ' +
        'After you click that link, you will land on this page — then log in.',
      'warn'
    );
  }

  var registerLink = document.querySelector('.auth-foot a[href="register.html"]');
  if (registerLink) {
    registerLink.href = './register.html?next=' + encodeURIComponent(next);
  }

  if (!form) return;

  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    if (errBox) errBox.hidden = true;

    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value;
    var btn = form.querySelector('button[type="submit"]');
    var oldLabel = btn ? btn.textContent : '';

    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Signing in…';
    }

    try {
      await _auth.authStateReady();
      var cred = await signInWithEmailAndPassword(_auth, email, password);
      await cred.user.reload();
      var user = _auth.currentUser;

      if (!user || !user.emailVerified) {
        await signOut(_auth);
        showMessage(
          errBox,
          '<strong>Please verify your email before logging in.</strong> Check your inbox for the verification link from Firebase, click it, then try again. ' +
            '<a href="./register.html?next=' +
            encodeURIComponent(next) +
            '">Register again</a>',
          'error'
        );
        return;
      }

      window.location.href = './' + getNextRedirect(next);
    } catch (err) {
      showMessage(errBox, friendlyAuthError(err), 'error');
      console.error(err);
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.textContent = oldLabel || 'Log in';
      }
    }
  });
});
