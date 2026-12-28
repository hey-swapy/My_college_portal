<?php
require __DIR__ . '/../app/lib.php';
need('admin','staff');
top('Students');
$term = trim($_GET['q'] ?? ''); $like = "%$term%";
$rows = q("SELECT * FROM details WHERE name LIKE ? OR rollno LIKE ? OR email LIKE ? OR course LIKE ? ORDER BY rollno", [$like,$like,$like,$like])->fetchAll();
?>
<form><input name="q" value="<?= e($term) ?>" placeholder="Search name, roll no, email or course"> <button>Search</button></form>
<p><?= count($rows) ?> found</p>
<div class="scroll"><table><tr><th>Roll no</th><th>Name</th><th>Course</th><th>Year</th><th>Age</th><th>Email</th><th>Phone</th></tr>
<?php foreach ($rows as $s) { echo '<tr>'; foreach (['rollno','name','course','year','age','email','phone'] as $k) echo '<td>' . e($s[$k]) . '</td>'; echo '</tr>'; } ?>
</table></div>
