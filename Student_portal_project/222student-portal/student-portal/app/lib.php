<?php
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax',
    'secure'=>($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https']);
session_start();
if (time() - ($_SESSION['seen'] ?? time()) > 1800) $_SESSION = [];   // 30 min timeout
$_SESSION['seen'] = time();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

$db = new PDO('sqlite:' . (getenv('DB_PATH') ?: __DIR__ . '/../portal.sqlite'));
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec("CREATE TABLE IF NOT EXISTS details (rollno TEXT PRIMARY KEY, name TEXT NOT NULL,
  age INTEGER NOT NULL, email TEXT NOT NULL UNIQUE, course TEXT, year INTEGER, phone TEXT)");
$db->exec("CREATE TABLE IF NOT EXISTS users (username TEXT PRIMARY KEY, password TEXT NOT NULL,
  role TEXT NOT NULL CHECK (role IN ('admin','staff','student')), rollno TEXT)");
if (!q("SELECT COUNT(*) c FROM users")->fetch()['c'] && strlen((string)getenv('ADMIN_PASSWORD')) >= 8) {
    q("INSERT OR IGNORE INTO users VALUES ('admin', ?, 'admin', NULL)",
      [password_hash(getenv('ADMIN_PASSWORD'), PASSWORD_DEFAULT)]);
}

function q($sql, $args = []) { global $db; $s = $db->prepare($sql); $s->execute($args); return $s; }
function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES); }

// Current user is re-read each request, so removed accounts lose access at once
function user() {
    return q("SELECT username, role, rollno FROM users WHERE username = ?", [$_SESSION['user'] ?? ''])->fetch() ?: null;
}
function need(...$roles) {
    $u = user();
    if (!$u) { header('Location: login.php'); exit; }
    if (!in_array($u['role'], $roles)) { http_response_code(403); top('No access'); echo '<p>Your account cannot open this page.</p>'; exit; }
    return $u;
}
function csrf_field() { return "<input type='hidden' name='csrf' value='{$_SESSION['csrf']}'>"; }
function check_csrf($t) { if (!hash_equals($_SESSION['csrf'], (string)$t)) { http_response_code(419); exit('Session expired. Reload the page.'); } }

// Returns the cleaned student record, or null if something is invalid
function clean($d) {
    $s = [];
    foreach (['name','age','email','course','year','phone'] as $k) $s[$k] = is_scalar($d[$k] ?? '') ? trim((string)($d[$k] ?? '')) : '';
    $ok = $s['name'] !== ''
      && filter_var($s['age'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>120]]) !== false
      && filter_var($s['email'], FILTER_VALIDATE_EMAIL)
      && ($s['year'] === '' || in_array($s['year'], ['1','2','3','4']))
      && ($s['phone'] === '' || preg_match('/^\+?[0-9 ]{10,15}$/', $s['phone']));
    return $ok ? $s : null;
}

function top($title) {
    $u = user();
    echo "<!DOCTYPE html><html lang='en'><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>" . e($title) . "</title><link rel='preconnect' href='https://fonts.gstatic.com'>
    <link rel='stylesheet' href='https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;800&display=swap'>
    <link rel='stylesheet' href='style.css'>";
    if ($u) {
        echo "<nav><b>Student Portal</b><a href='index.php'>Home</a>";
            echo "<header class='site'><a class='crest' href='home.html'>ID</a>IIT Dholakpur</header>";
        if ($u['role'] !== 'student') echo "<a href='students.php'>Students</a><a href='entry.php'>Add student</a><a href='manage.php'>Manage</a>";
        if ($u['role'] === 'admin') echo "<a href='users.php'>Accounts</a>";
        echo "<form method='post' action='logout.php'>" . csrf_field() . "<button>Log out " . e($u['username']) . "</button></form></nav>";
    }
    echo "<main><h1>" . e($title) . "</h1>";
}
