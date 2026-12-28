<?php
require __DIR__ . '/app/lib.php';

$students = [
    ['101', 'Amit', 19, 'amit@example.com', 'B.Tech IT', 2],
    ['102', 'Priya', 20, 'priya@example.com', 'B.Tech CS', 2],
    ['103', 'Rahul', 21, 'rahul@example.com', 'B.Tech IT', 3],
];

foreach ($students as $s) {
    q("INSERT OR REPLACE INTO details (rollno,name,age,email,course,year,phone)
       VALUES (?,?,?,?,?,?,'')", $s);
}
echo "Done\n";