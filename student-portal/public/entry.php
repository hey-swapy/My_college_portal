<?php
require __DIR__ . '/../app/lib.php';
need('admin','staff');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf($_POST['csrf'] ?? '');
    $s = clean($_POST);
    $roll = trim($_POST['rollno'] ?? '');
    if (!$s || $roll === '') $error = 'Check the fields. Name, roll no, age and a valid email are required.';
    else try {
        q("INSERT INTO details (name,age,email,course,year,phone,rollno) VALUES (?,?,?,?,?,?,?)", [...array_values($s), $roll]);
        header('Location: entry.php?added=1'); exit;
    } catch (PDOException $x) { $error = 'That roll no or email already exists.'; }
}
top('Add student');
if (isset($_GET['added'])) echo "<p class='msg'>Student added.</p>";
if ($error) echo "<p class='msg bad'>$error</p>";
?>
<form method="post" class="grid"><?= csrf_field() ?>
  <label>Name <input name="name" required></label><label>Roll no <input name="rollno" required></label>
  <label>Age <input name="age" type="number" min="1" max="120" required></label><label>Email <input name="email" type="email" required></label>
  <label>Course <input name="course" placeholder="B.Tech IT"></label><label>Year <input name="year" type="number" min="1" max="4"></label>
  <label>Phone <input name="phone" type="tel"></label><button>Add student</button>
</form>
