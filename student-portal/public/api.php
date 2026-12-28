<?php
require __DIR__ . '/../app/lib.php';
function reply($code, $data) { http_response_code($code); header('Content-Type: application/json'); echo json_encode($data); exit; }
$u = user();
if (!$u) reply(401, ['message'=>'Sign in first']);
if ($u['role'] === 'student') reply(403, ['message'=>'Not allowed']);
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') reply(200, q("SELECT * FROM details ORDER BY rollno")->fetchAll());
if (!in_array($method, ['PUT','PATCH','DELETE'])) reply(405, ['message'=>'Method not allowed']);
check_csrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
$data = json_decode(file_get_contents('php://input'), true); $data = is_array($data) ? $data : [];
$roll = $_GET['rollno'] ?? $data['rollno'] ?? '';
$old = q("SELECT * FROM details WHERE rollno = ?", [$roll])->fetch();
if (!$old) reply(404, ['message'=>'Student not found']);
if ($method === 'DELETE') {
    if ($u['role'] !== 'admin') reply(403, ['message'=>'Only an admin can delete']);
    q("DELETE FROM users WHERE rollno = ?", [$roll]);
    q("DELETE FROM details WHERE rollno = ?", [$roll]);
    reply(200, ['message'=>'Student deleted']);
}
$s = clean($method === 'PATCH' ? array_merge($old, $data) : $data);
if (!$s) reply(400, ['message'=>'Invalid details']);
try { q("UPDATE details SET name=?, age=?, email=?, course=?, year=?, phone=? WHERE rollno=?", [...array_values($s), $roll]); }
catch (PDOException $x) { reply(409, ['message'=>'That email is already used']); }
reply(200, ['message'=>'Student updated']);
