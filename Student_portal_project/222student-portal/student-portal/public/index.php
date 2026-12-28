<?php
require __DIR__ . '/../app/lib.php';
$u = need('admin','staff','student');
if ($u['role'] === 'student') {
    top('My details');
    $s = q("SELECT * FROM details WHERE rollno = ?", [$u['rollno']])->fetch();
    if (!$s) exit('<p>No record is linked to your account yet. Ask your admin.</p>');
    echo "<dl class='idcard'>";
    foreach (['name'=>'Name','rollno'=>'Roll no','course'=>'Course','year'=>'Year','age'=>'Age','email'=>'Email','phone'=>'Phone'] as $k=>$label)
        echo "<div><dt>$label</dt><dd>" . e($s[$k] ?: 'Not added') . "</dd></div>";
    echo "</dl>"; exit;
}
top('Overview');
echo "<p class='total'><b>" . q("SELECT COUNT(*) c FROM details")->fetch()['c'] . "</b> students enrolled</p><table><tr><th>Course</th><th>Students</th></tr>";
foreach (q("SELECT COALESCE(NULLIF(course,''),'Not set') course, COUNT(*) c FROM details GROUP BY 1") as $r)
    echo "<tr><td>" . e($r['course']) . "</td><td>{$r['c']}</td></tr>";
echo "</table>";
