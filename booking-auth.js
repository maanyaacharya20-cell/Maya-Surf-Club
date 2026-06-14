/**
 * Booking page: verified Firebase login required.
 * Unauthenticated → register.html?next=booking.html
 */
import { _auth } from './FIREBASE.js';

const REGISTER_URL = './register.html?next=booking.html';
const LOGIN_URL = './login.html?next=booking.html';
const LOGIN_UNVERIFIED_URL = './login.html?verified=pending&next=booking.html';
const AUTH_TIMEOUT_MS = 5000;

let settled = false;

function settle(run) {
  if (settled) return;
  settled = true;
  run();
}

function prefillBookingForm(user) {
  var emailEl = document.getElementById('field-email');
  if (emailEl && user.email) {
    emailEl.value = user.email;
    emailEl.readOnly = true;
  }
  var banner = document.getElementById('booking-auth-banner');
  if (banner) {
    banner.innerHTML =
      'Signed in as <strong>' +
      user.email +
      '</strong> · <a href="login.html?next=booking.html">Switch account</a>';
    banner.style.display = 'block';
  }
}

function revealBookingPage() {
  var checking = document.getElementById('booking-auth-checking');
  var layout = document.getElementById('booking-layout');
  if (checking) checking.style.display = 'none';
  if (layout) layout.style.display = '';
}

function redirect(url) {
  window.location.replace(url);
}

function handleUser(user) {
  if (!user) {
    redirect(REGISTER_URL);
    return;
  }
  if (!user.emailVerified) {
    redirect(LOGIN_UNVERIFIED_URL);
    return;
  }
  window.__bookingAuthUser = user;
  prefillBookingForm(user);
  revealBookingPage();
  window.dispatchEvent(new CustomEvent('booking-auth-ready', { detail: { user: user } }));
}

function showSlowCheckHelp() {
  if (settled) return;
  var el = document.getElementById('booking-auth-checking');
  if (!el) return;
  el.innerHTML =
    'Still checking your account…<br><br>' +
    '<a href="' +
    REGISTER_URL +
    '" style="color:#0077b6;font-weight:600;">Register to book</a> · ' +
    '<a href="' +
    LOGIN_URL +
    '" style="color:#0077b6;font-weight:600;">Log in</a>';
}

async function initBookingAuth() {
  var slowMsgTimer = setTimeout(showSlowCheckHelp, 2000);
  var hardTimeout = setTimeout(function () {
    settle(function () {
      console.warn('Booking auth: timed out — sending to register.');
      redirect(REGISTER_URL);
    });
  }, AUTH_TIMEOUT_MS);

  try {
    await _auth.authStateReady();
    clearTimeout(slowMsgTimer);
    clearTimeout(hardTimeout);
    settle(function () {
      handleUser(_auth.currentUser);
    });
  } catch (err) {
    clearTimeout(slowMsgTimer);
    clearTimeout(hardTimeout);
    console.error('Booking auth check failed:', err);
    settle(function () {
      redirect(REGISTER_URL);
    });
  }
}

initBookingAuth();

export function requireVerifiedBookingUser() {
  var user = window.__bookingAuthUser || _auth.currentUser;
  return !!(user && user.emailVerified);
}
