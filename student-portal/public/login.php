<?php
require __DIR__ . '/../app/lib.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf($_POST['csrf'] ?? '');
    $u = q("SELECT * FROM users WHERE username = ?", [trim($_POST['username'] ?? '')])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $u['username'];
        header('Location: index.php'); exit;
    }
    sleep(1);
    $error = 'Wrong username or password.';
}
top('Sign in');
if (!q("SELECT COUNT(*) c FROM users")->fetch()['c']) $error = 'Set ADMIN_PASSWORD (8+ characters) on the server, then reload.';
?>
<p class="hint">Students, staff and admins use the same sign-in. Ask your admin if you need an account.</p>
<?php if ($error) echo "<p class='msg bad'>$error</p>"; ?>
<form method="post" class="stack"><?= csrf_field() ?>
  <label>Username <input name="username" autocomplete="username" required autofocus></label>
  <label>Password <input name="password" type="password" autocomplete="current-password" required></label>
  <button>Sign in</button>
</form>
