<?php
require __DIR__ . '/../app/lib.php';
need('admin');
top('All server data');

function show($title, $rows) {
    echo "<h2>$title (" . count($rows) . ")</h2>";
    if (!$rows) return;
    echo "<div class='scroll'><table><tr>";
    foreach (array_keys($rows[0]) as $h) echo "<th>" . e($h) . "</th>";
    echo "</tr>";
    foreach ($rows as $r) {
        echo "<tr>";
        foreach ($r as $v) echo "<td>" . e($v) . "</td>";
        echo "</tr>";
    }
    echo "</table></div>";
}

show('Students', q("SELECT * FROM details ORDER BY rollno")->fetchAll());
show('Login accounts', q("SELECT username, role, rollno FROM users ORDER BY role")->fetchAll());
show('Server', [[
    'PHP version' => PHP_VERSION,
    'Database file' => getenv('DB_PATH') ?: realpath(__DIR__ . '/../portal.sqlite'),
]]);