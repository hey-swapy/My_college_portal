<?php
require __DIR__ . '/../app/lib.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { check_csrf($_POST['csrf'] ?? ''); session_destroy(); }
header('Location: login.php');
