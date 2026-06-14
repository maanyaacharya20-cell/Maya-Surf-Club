/**
 * Firebase Auth — paste your web app config from Firebase Console here.
 * Project settings → Your apps → Web → firebaseConfig { ... }
 */
import { initializeApp } from 'https://www.gstatic.com/firebasejs/12.6.0/firebase-app.js';
import { getAuth } from 'https://www.gstatic.com/firebasejs/12.6.0/firebase-auth.js';

export const firebaseConfig = {
  apiKey: 'AIzaSyBKHjw2SwfYQWFuuj1-FCVsC7MU3fKcf5Q',
  authDomain: 'wbproj-b8c1b.firebaseapp.com',
  projectId: 'wbproj-b8c1b',
  storageBucket: 'wbproj-b8c1b.firebasestorage.app',
  messagingSenderId: '811851125142',
  appId: '1:811851125142:web:8112215714bd2013a90db7',
};

if (!firebaseConfig.apiKey) {
  throw new Error('Firebase apiKey is missing. Paste your config from Firebase Console into FIREBASE.js');
}

const app = initializeApp(firebaseConfig);
export const _auth = getAuth(app);

/** Base URL for this site folder (works on localhost/maya-surf-club-color/) */
export function getAuthActionUrl(page = 'login.html') {
  const folder = window.location.pathname.replace(/[^/]*$/, '');
  return window.location.origin + folder + page;
}

/** After user clicks “verify email” link → open login with verified=1 */
export function getVerifyContinueUrl(nextPage = 'booking.html') {
  const safeNext = /^[a-zA-Z0-9._-]+\.(html|php)$/.test(nextPage) ? nextPage : 'booking.html';
  return getAuthActionUrl('login.html?verified=1&next=' + encodeURIComponent(safeNext));
}

export function getNextRedirect(defaultPage = 'hopa.html') {
  const next = new URLSearchParams(window.location.search).get('next');
  if (!next || !/^[a-zA-Z0-9._-]+\.(html|php)$/.test(next)) {
    return defaultPage;
  }
  return next;
}
