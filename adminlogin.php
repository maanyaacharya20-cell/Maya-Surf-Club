<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Load environment from .env if available
function loadDotEnv(): void {
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;

    $path = __DIR__ . DIRECTORY_SEPARATOR . '.env';
    if (!is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (strpos($line, '=') === false) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, " \t\"'");
        if ($key === '') {
            continue;
        }
        if (getenv($key) === false || getenv($key) === '') {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}
loadDotEnv();

function getAdminNextPage(): string {
    $allowed = ['admin.php', 'admin_career.php'];
    $next = isset($_GET['next']) ? trim((string)$_GET['next']) : 'admin.php';
    return in_array($next, $allowed, true) ? $next : 'admin.php';
}

function isAdminSessionValid(): bool {
    return !empty($_SESSION['admin_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

$nextPage = getAdminNextPage();

// If already logged in with a valid admin session, redirect to the target admin page
if (isAdminSessionValid()) {
    header('Location: ' . $nextPage);
    exit;
}

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security token mismatch. Please try again.';
    } else {
        $email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
        $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

        if ($email === '' || $password === '') {
            $error = 'Email and password are required.';
        } else {
            // Admin credentials (from env or hardcoded)
            $admin_email = getenv('ADMIN_EMAIL') ?: 'admin@mayasurfclub.com';
            $admin_password = getenv('ADMIN_PASSWORD') ?: 'password123';

            if ($email === $admin_email && $password === $admin_password) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = 1;
                $_SESSION['admin_email'] = $email;
                $_SESSION['is_admin'] = true;
                $_SESSION['login_time'] = time();
                error_log('Admin login: ' . $email);
                header('Location: ' . $nextPage);
                exit;
            } else {
                $error = 'Invalid email or password.';
                error_log('Failed admin login attempt: ' . $email);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Maya Surf Club</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; background: linear-gradient(135deg, #0b4f6c 0%, #1a7a92 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .login-container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 12px 32px rgba(0,0,0,0.18); width: 100%; max-width: 420px; }
        .login-container h1 { text-align: center; color: #0b4f6c; margin-bottom: 12px; font-size: 30px; }
        .login-container p { text-align: center; color: #5a6370; margin-bottom: 24px; line-height: 1.5; }
        .error { background-color: #fff1f0; color: #b61912; border: 1px solid #f5c6cb; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #25303f; }
        .form-group input { width: 100%; padding: 14px 16px; border: 1px solid #d5dce3; border-radius: 10px; font-size: 1rem; transition: border-color 0.2s ease; }
        .form-group input:focus { outline: none; border-color: #0b4f6c; box-shadow: 0 0 0 4px rgba(11,79,108,0.12); }
        .login-btn { width: 100%; padding: 14px 16px; border: none; background: #0b4f6c; color: white; border-radius: 10px; font-size: 1.05rem; font-weight: 700; cursor: pointer; transition: transform 0.2s ease, background 0.2s ease; }
        .login-btn:hover { background: #094563; }
        .login-btn:active { transform: scale(0.99); }
        .security-notice { margin-top: 18px; padding: 14px 16px; border-radius: 10px; background: #fff8cd; color: #6a5500; border: 1px solid #f0e2a8; font-size: 0.95rem; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Admin Login</h1>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required autocomplete="email" placeholder="Enter admin email">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
            </div>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <button type="submit" class="login-btn">Login to Admin Dashboard</button>
        </form>
    </div>
</body>
</html>
