<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(page_url('careers'));
$back = safe_return(page_url('careers')) . '#apply-form';
$clip = fn($k, $n) => mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $n);

// Upload larger than post_max_size empties $_POST entirely
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    flash('apply_err', 'Your file is too large. Please upload a CV under 5 MB.');
    redirect($back);
}

$in = [
    'job_id' => (string) (int) ($_POST['job_id'] ?? 0), 'name' => $clip('name', 120), 'email' => $clip('email', 150),
    'phone' => $clip('phone', 20), 'city' => $clip('city', 100), 'experience' => $clip('experience', 40),
    'portfolio' => $clip('portfolio', 250), 'note' => $clip('note', 2000),
];
if (!empty($_POST['website'])) { flash('apply_ok', 'Thank you! Your application has been received.'); redirect($back); }

$errors = [];
if (!csrf_check()) $errors[] = 'Your session expired — please submit the form again.';
if ($in['name'] === '') $errors[] = 'Please enter your name.';
if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $in['phone'])) $errors[] = 'Please enter a valid phone number.';
if ($in['portfolio'] !== '' && !preg_match('#^https?://#i', $in['portfolio'])) $in['portfolio'] = 'https://' . $in['portfolio'];
if ($in['portfolio'] !== '' && !filter_var($in['portfolio'], FILTER_VALIDATE_URL)) $errors[] = 'Please enter a valid portfolio link.';

$job = null;
if ((int) $in['job_id'] > 0) {
    $job = db_one('SELECT id, title FROM jobs WHERE id = ? AND is_active = 1', [(int) $in['job_id']]);
    if (!$job) $in['job_id'] = '0';
}

// Resume
$f = $_FILES['resume'] ?? null;
$allowed = ['pdf' => ['application/pdf'], 'doc' => ['application/msword', 'application/octet-stream', 'application/x-ole-storage', 'application/CDFV2'], 'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream']];
$ext = '';
if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    $errors[] = 'Please attach your CV.';
} elseif ($f['error'] !== UPLOAD_ERR_OK) {
    $errors[] = in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) ? 'Your CV is too large (max 5 MB).' : 'The CV upload failed. Please try again.';
} else {
    $ext = strtolower(pathinfo((string) $f['name'], PATHINFO_EXTENSION));
    if (!isset($allowed[$ext])) $errors[] = 'CV must be a PDF, DOC or DOCX file.';
    elseif ($f['size'] > 5 * 1024 * 1024) $errors[] = 'Your CV is too large (max 5 MB).';
    elseif (function_exists('finfo_open')) {
        $mime = (string) finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f['tmp_name']);
        if (!in_array($mime, $allowed[$ext], true)) $errors[] = 'That file does not look like a valid ' . strtoupper($ext) . ' document.';
    }
}

$_SESSION['app_times'] = array_values(array_filter($_SESSION['app_times'] ?? [], fn($t) => $t > time() - 900));
if (count($_SESSION['app_times']) >= 4) $errors[] = 'Too many submissions. Please try again later.';

if ($errors) {
    $_SESSION['old'] = $in;
    flash('apply_err', implode(' ', $errors));
    redirect($back);
}

try {
    $dir = APP_ROOT . '/storage/uploads/resumes';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $stored = date('Ymd-His') . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $stored)) throw new RuntimeException('move_uploaded_file failed');
    $origName = mb_substr(preg_replace('/[^\w.\- ]+/u', '_', basename((string) $f['name'])), 0, 200);
    $title = $job['title'] ?? 'General application';

    db_run('INSERT INTO applications (job_id, job_title, name, email, phone, city, experience, portfolio, note, resume, resume_name, status, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
        [(int) $in['job_id'] ?: null, $title, $in['name'], $in['email'], $in['phone'], $in['city'], $in['experience'], $in['portfolio'], $in['note'], $stored, $origName, 'new', now()]);
    $_SESSION['app_times'][] = time();
    notify('New job application: ' . $title . ' — ' . $in['name'],
        "Role: {$title}\nName: {$in['name']}\nEmail: {$in['email']}\nPhone: {$in['phone']}\nCity: {$in['city']}\nExperience: {$in['experience']}\nPortfolio: {$in['portfolio']}\n\n{$in['note']}\n\n(CV is in the admin panel)");
    flash('apply_ok', 'Thank you, ' . $in['name'] . '! Your application for “' . $title . '” has been received. We’ll be in touch if your profile is shortlisted.');
} catch (Throwable $e) {
    error_log('Application save failed: ' . $e->getMessage());
    $_SESSION['old'] = $in;
    flash('apply_err', 'Sorry, something went wrong while submitting. Please try again.');
}
redirect($back);
