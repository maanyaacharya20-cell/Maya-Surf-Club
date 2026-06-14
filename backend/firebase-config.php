<?php
/**
 * Firebase web config (public keys — safe to expose in browser).
 * Used if FIREBASE.js loads config from the server; also fixes 404 for that fetch.
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

echo json_encode([
    'apiKey' => 'AIzaSyBKHjw2SwfYQWFuuj1-FCVsC7MU3fKcf5Q',
    'authDomain' => 'wbproj-b8c1b.firebaseapp.com',
    'projectId' => 'wbproj-b8c1b',
    'storageBucket' => 'wbproj-b8c1b.firebasestorage.app',
    'messagingSenderId' => '811851125142',
    'appId' => '1:811851125142:web:8112215714bd2013a90db7',
], JSON_UNESCAPED_SLASHES);
