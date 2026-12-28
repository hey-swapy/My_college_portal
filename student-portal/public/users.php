<?php
require __DIR__ . '/../app/lib.php';
$me = need('admin');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf($_POST['csrf'] ?? '');
    if (isset($_POST['remove'])) {
        if ($_POST['remove'] !== $me['username']) { q("DELETE FROM users WHERE username = ?", [$_POST['remove']]); $msg = 'Account removed.'; }
    } else {
        $name = trim($_POST['username'] ?? ''); $pass = $_POST['password'] ?? ''; $role = $_POST['role'] ?? '';
        $roll = $role === 'student' ? trim($_POST['rollno'] ?? '') : null;
        if ($name === '' || strlen($pass) < 8 || !in_array($role, ['admin','staff','student'])) $msg = 'Enter a username and a password of 8+ characters.';
        elseif ($role === 'student' && !q("SELECT 1 FROM details WHERE rollno = ?", [$roll])->fetch()) $msg = 'Add the student record first, then use its roll no.';
        else try { q("INSERT INTO users VALUES (?,?,?,?)", [$name, password_hash($pass, PASSWORD_DEFAULT), $role, $roll]); $msg = 'Account created.'; }
        catch (PDOException $x) { $msg = 'That username is taken.'; }
    }
}
top('Accounts');
if ($msg) echo "<p class='msg'>$msg</p>";
?>
<form method="post" class="grid"><?= csrf_field() ?>
  <label>Username <input name="username" required></label>
  <label>Password <input name="password" type="password" minlength="8" autocomplete="new-password" required></label>
  <label>Role <select name="role"><option value="student">Student</option><option value="staff">Staff</option><option value="admin">Admin</option></select></label>
  <label>Roll no (students) <input name="rollno"></label><button>Create account</button>
</form>
<form method="post"><?= csrf_field() ?><table><tr><th>Username</th><th>Role</th><th>Roll no</th><th></th></tr>
<?php foreach (q("SELECT * FROM users ORDER BY role, username") as $r) {
  echo "<tr><td>" . e($r['username']) . "</td><td>{$r['role']}</td><td>" . e($r['rollno']) . "</td><td>";
  if ($r['username'] !== $me['username']) echo "<button class='danger' name='remove' value='" . e($r['username']) . "'>Remove</button>";
  echo "</td></tr>";
} ?></table></form>
