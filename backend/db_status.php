<?php
header('Content-Type: application/json; charset=utf-8');

$env = [];
$envFile = __DIR__ . '/../.env';
if (is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (strpos($line, '=') === false) continue;
        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v, " \t\"'");
        if ($k !== '') $env[$k] = $v;
    }
}

function envval($key, $default = '') {
    global $env;
    $v = getenv($key);
    if ($v !== false && $v !== '') return $v;
    return $env[$key] ?? $default;
}

$host = envval('DB_HOST', '127.0.0.1');
$port = (int)envval('DB_PORT', 3306);
$user = envval('DB_USER', 'root');
$pass = envval('DB_PASS', '');
$db   = envval('DB_NAME', 'maya_surf_club');

$out = [
    'checked_at' => date('c'),
    'db_host' => $host,
    'db_port' => $port,
    'db_user' => $user,
    'db_name' => $db,
];

$mysqli = @new mysqli($host, $user, $pass, '', $port);
if ($mysqli->connect_error) {
    $out['status'] = 'error';
    $out['connect_error'] = $mysqli->connect_error;
    echo json_encode($out, JSON_PRETTY_PRINT);
    exit;
}

$out['mysql_server_info'] = $mysqli->server_info ?? null;

// try to select DB
if (!$mysqli->select_db($db)) {
    $out['status'] = 'partial';
    $out['db_selected'] = false;
    $out['db_error'] = $mysqli->error;
    echo json_encode($out, JSON_PRETTY_PRINT);
    $mysqli->close();
    exit;
}

$out['status'] = 'ok';
$out['db_selected'] = true;

$tables = [];
$res = $mysqli->query("SHOW TABLES");
if ($res) {
    while ($r = $res->fetch_row()) $tables[] = $r[0];
}
$out['tables'] = $tables;

$mysqli->close();

echo json_encode($out, JSON_PRETTY_PRINT);

?>
