<?php
mysqli_report(MYSQLI_REPORT_OFF);

// default state
$DB_CONNECTED = false;

// Parse .env directly if present, then use those values.
$dotenv = [];
$dotenvPaths = [
    dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env',
    __DIR__ . DIRECTORY_SEPARATOR . '.env',
];
foreach ($dotenvPaths as $path) {
    if (!is_readable($path)) {
        continue;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        continue;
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
        if (!array_key_exists($key, $dotenv)) {
            $dotenv[$key] = $value;
        }
    }
    break;
}

function env_or_dotenv(string $key, string $default = ''): string {
    global $dotenv;
    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return $value;
    }
    return $dotenv[$key] ?? $default;
}

// Database credentials (can be overridden by environment variables or .env)
$DB_HOST = env_or_dotenv('DB_HOST', '127.0.0.1');
$DB_USER = env_or_dotenv('DB_USER', 'root');
$DB_PASS = env_or_dotenv('DB_PASS', '');
$DB_NAME = env_or_dotenv('DB_NAME', 'maya_surf_club');
$explicitPort = env_or_dotenv('DB_PORT', '') !== '';
$DB_PORT = $explicitPort ? (int)env_or_dotenv('DB_PORT', '3306') : 3306; // default MySQL port

$portsToTry = [$DB_PORT];
if ($DB_PORT !== 3306) {
    $portsToTry[] = 3306;
}
if ($DB_PORT !== 3307) {
    $portsToTry[] = 3307;
}

$conn = null;
foreach ($portsToTry as $port) {
    $conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $port);
    if (!$conn->connect_error) {
        $DB_PORT = $port;
        break;
    }
    // try without DB selected in case it needs to be created first
    $conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, '', $port);
    if (!$conn->connect_error) {
        $DB_PORT = $port;
        break;
    }
}

if ($conn->connect_error) {
  // Try connecting without specifying DB (in case it doesn't exist yet)
  $conn = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, '', $DB_PORT);
  if ($conn->connect_error) {
    error_log('Database connection failed: ' . $conn->connect_error);
    // Do not abort the whole site; let calling code handle offline/demo mode
    $DB_CONNECTED = false;
    // keep $conn as mysqli instance (with connect_error) so other scripts can call methods safely
  }
}

if ($conn && empty($conn->connect_error)) {
  // Ensure database exists and select it
  if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    error_log('Failed to ensure database exists: ' . $conn->error);
  }
  if (!$conn->select_db($DB_NAME)) {
    error_log('Database select failed: ' . $conn->error);
    $DB_CONNECTED = false;
  } else {
    $conn->set_charset('utf8mb4');
    $DB_CONNECTED = true;
  }
}

if ($conn && empty($conn->connect_error)) {
    if (!$conn->query("CREATE TABLE IF NOT EXISTS bookings (
      booking_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
      name         VARCHAR(120) NOT NULL,
      email        VARCHAR(190) NOT NULL,
      phone        VARCHAR(40)  NOT NULL,
      activity     VARCHAR(80)  NOT NULL,
      course_type  VARCHAR(160) NULL,
      date         DATE         NOT NULL,
      participants INT          NOT NULL DEFAULT 1,
      status       ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
      created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (booking_id),
      KEY idx_bookings_email (email),
      KEY idx_bookings_date (date),
      KEY idx_bookings_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci")) {
        error_log('Failed to ensure bookings table exists: ' . $conn->error);
    }

    // Add optional `level` column for certificate metadata if older schema lacks it
    $levelColumnResult = $conn->query("SHOW COLUMNS FROM bookings LIKE 'level'");
    if ($levelColumnResult && $levelColumnResult->num_rows === 0) {
        $conn->query("ALTER TABLE bookings ADD COLUMN level VARCHAR(80) NULL AFTER course_type");
    }

    $conn->query("CREATE TABLE IF NOT EXISTS career (
      id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
      name       VARCHAR(120) NOT NULL,
      email      VARCHAR(190) NOT NULL,
      phone      VARCHAR(40)  NOT NULL,
      role       VARCHAR(80)  NOT NULL,
      message    TEXT         NULL,
      resume     VARCHAR(255) NOT NULL,
      status     ENUM('new','reviewed','shortlisted','rejected') NOT NULL DEFAULT 'new',
      created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      KEY idx_career_email (email),
      KEY idx_career_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $conn->query("CREATE TABLE IF NOT EXISTS blog_posts (
      post_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
      name       VARCHAR(120) NOT NULL,
      email      VARCHAR(190) NULL,
      title      VARCHAR(160) NOT NULL,
      content    TEXT         NOT NULL,
      created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
      status     ENUM('published','hidden') NOT NULL DEFAULT 'published',
      PRIMARY KEY (post_id),
      KEY idx_blog_status (status),
      KEY idx_blog_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}
?>