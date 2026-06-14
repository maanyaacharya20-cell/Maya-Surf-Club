import { _auth, getVerifyContinueUrl } from './FIREBASE.js';
import {
  createUserWithEmailAndPassword,
  sendEmailVerification,
  signOut,
} from 'https://www.gstatic.com/firebasejs/12.6.0/firebase-auth.js';

function friendlyAuthError(err) {
  const code = err && err.code ? err.code : '';
  if (code === 'auth/email-already-in-use') {
    return 'This email is already registered. Verify your email or log in after verifying.';
  }
  if (code === 'auth/invalid-email') return 'Please enter a valid email address.';
  if (code === 'auth/weak-password') return 'Password must be at least 6 characters.';
  if (code === 'auth/operation-not-allowed') {
    return 'Email sign-up is disabled. In Firebase Console enable Authentication → Email/Password.';
  }
  return err && err.message ? err.message : 'Registration failed. Please try again.';
}

function getNextPage() {
  var params = new URLSearchParams(window.location.search);
  var next = params.get('next') || 'booking.html';
  if (!/^[a-zA-Z0-9._-]+\.(html|php)$/.test(next)) {
    next = 'booking.html';
  }
  return next;
}

function showMessage(el, text, type) {
  if (!el) return;
  el.hidden = false;
  el.className = 'auth-message auth-message--' + (type || 'info');
  el.textContent = text;
}

function showRegisterDone(email, nextPage) {
  var form = document.getElementById('regform');
  var done = document.getElementById('reg-done');
  var doneText = document.getElementById('reg-done-text');
  var sub = document.getElementById('reg-sub');
  var foot = document.getElementById('reg-foot');

  if (form) form.hidden = true;
  if (foot) foot.hidden = true;
  if (sub) sub.hidden = true;
  if (doneText) {
    doneText.textContent =
      'Verification email sent to ' +
      email +
      '. Open your inbox, tap the link to verify, then tap the button below when you are done.';
  }
  if (done) done.hidden = false;
}

document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('regform');
  var errBox = document.getElementById('reg-error');
  var goLogin = document.getElementById('reg-go-login');
  var next = getNextPage();

  if (goLogin) {
    goLogin.addEventListener('click', function () {
      window.location.href = './login.html?next=' + encodeURIComponent(next);
    });
  }

  if (!form) return;

  form.addEventListener('submit', async function (event) {
    event.preventDefault();

    var email = document.getElementById('useremail').value.trim();
    var password = document.getElementById('password').value;
    var confirm = document.getElementById('cpass').value;
    var btn = form.querySelector('button[type="submit"]');
    var oldLabel = btn ? btn.textContent : '';

    if (errBox) errBox.hidden = true;

    if (password !== confirm) {
      showMessage(errBox, 'Passwords do not match.', 'error');
      return;
    }

    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Sending verification email…';
    }

    try {
      await _auth.authStateReady();
      next = getNextPage();

      var cred = await createUserWithEmailAndPassword(_auth, email, password);
      await sendEmailVerification(cred.user, {
        url: getVerifyContinueUrl(next),
        handleCodeInApp: false,
      });
      await signOut(_auth);

      showRegisterDone(email, next);
    } catch (error) {
      showMessage(errBox, friendlyAuthError(error), 'error');
      console.error('Register error:', error);
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.textContent = oldLabel || 'Register';
      }
    }
  });
});
