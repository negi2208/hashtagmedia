<?php
require __DIR__ . '/_init.php';
require_admin();
$r = db_one('SELECT resume, resume_name, name FROM applications WHERE id = ?', [(int) ($_GET['id'] ?? 0)]);
if (!$r || !preg_match('/^[\w.\-]+$/', (string) $r['resume'])) { http_response_code(404); exit('File not found'); }
$path = APP_ROOT . '/storage/uploads/resumes/' . $r['resume'];
if (!is_file($path)) { http_response_code(404); exit('File not found'); }
$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$types = ['pdf' => 'application/pdf', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
$name = preg_replace('/[^\w\-]+/', '-', (string) $r['name']) . '-CV.' . $ext;
header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
header('Content-Disposition: attachment; filename="' . $name . '"');
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');
readfile($path);
