<?php
require dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(page_url('contact'));

$form = preg_replace('/[^a-z0-9-]/i', '', (string) ($_POST['_form'] ?? 'proposal')) ?: 'proposal';
$back = safe_return(page_url('contact')) . '#' . $form;
$clip = fn($k, $n) => mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $n);

$in = [
    'name' => $clip('name', 120), 'phone' => $clip('phone', 20), 'email' => $clip('email', 150),
    'company' => $clip('company', 150), 'service' => $clip('service', 150), 'message' => $clip('message', 3000),
    'page' => $clip('page', 200),
];

// Spam honeypot — silently "succeed"
if (!empty($_POST['website'])) { flash('enquiry_ok_' . $form, 'Thank you! We will get back to you shortly.'); redirect($back); }

$errors = [];
if (!csrf_check()) $errors[] = 'Your session expired — please submit the form again.';
if ($in['name'] === '') $errors[] = 'Please enter your name.';
if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $in['phone'])) $errors[] = 'Please enter a valid phone number.';
if ($in['email'] !== '' && !filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';

// Basic rate limit: 5 enquiries per 10 minutes per session
$_SESSION['enq_times'] = array_values(array_filter($_SESSION['enq_times'] ?? [], fn($t) => $t > time() - 600));
if (count($_SESSION['enq_times']) >= 5) $errors[] = 'Too many submissions. Please try again in a few minutes.';

if ($errors) {
    $_SESSION['old'] = $in;
    flash('enquiry_err_' . $form, implode(' ', $errors));
    redirect($back);
}

try {
    db_run('INSERT INTO enquiries (name, phone, email, company, service, message, page, is_read, created_at) VALUES (?,?,?,?,?,?,?,0,?)',
        [$in['name'], $in['phone'], $in['email'], $in['company'], $in['service'], $in['message'], $in['page'], now()]);
    $_SESSION['enq_times'][] = time();
    notify('New enquiry: ' . $in['name'] . ($in['service'] ? ' — ' . $in['service'] : ''),
        "Name: {$in['name']}\nPhone: {$in['phone']}\nEmail: {$in['email']}\nBusiness: {$in['company']}\nService: {$in['service']}\nPage: {$in['page']}\n\n{$in['message']}");
    flash('enquiry_ok_' . $form, 'Thank you, ' . $in['name'] . '! Your request has been received — our team will contact you shortly.');
} catch (Throwable $e) {
    error_log('Enquiry save failed: ' . $e->getMessage());
    $_SESSION['old'] = $in;
    flash('enquiry_err_' . $form, 'Sorry, something went wrong while sending. Please try again or contact us directly.');
}
redirect($back);
