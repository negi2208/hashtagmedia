<?php
require __DIR__ . '/_init.php';

/* ---------- Login ---------- */
if (!is_admin()) {
    $error = '';
    $lockedUntil = $_SESSION['login_lock'] ?? 0;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($lockedUntil > time()) {
            $error = 'Too many attempts. Try again in ' . ceil(($lockedUntil - time()) / 60) . ' minute(s).';
        } elseif (!csrf_check()) {
            $error = 'Session expired, please try again.';
        } else {
            $u = (string) ($_POST['username'] ?? ''); $p = (string) ($_POST['password'] ?? '');
            if (hash_equals((string) config('admin_user'), $u) && hash_equals((string) config('admin_pass'), $p)) {
                session_regenerate_id(true);
                $_SESSION['admin'] = true; $_SESSION['admin_exp'] = time() + 7200; unset($_SESSION['login_fail'], $_SESSION['login_lock']);
                redirect(url('admin/index.php'));
            }
            $_SESSION['login_fail'] = ($_SESSION['login_fail'] ?? 0) + 1;
            if ($_SESSION['login_fail'] >= 5) { $_SESSION['login_lock'] = time() + 600; $_SESSION['login_fail'] = 0; }
            usleep(400000);
            $error = 'Wrong username or password.';
        }
    }
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow">
    <title>Admin login · <?= e(config('site_name')) ?></title>
    <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>"></head>
    <body><div class="bg-grid"></div>
    <div style="min-height:100vh;display:grid;place-items:center;padding:20px">
      <form class="form card-form" method="post" style="width:min(420px,100%)">
        <?= csrf_field() ?>
        <div class="brand" style="margin-bottom:8px"><span class="brand-mark"><?= icon('hash') ?></span><span class="brand-text"><strong>Hashtag</strong> Admin</span></div>
        <p class="muted" style="margin:0">Sign in to manage enquiries, job applications, openings and reviews.</p>
        <?php if ($error): ?><div class="alert err"><?= icon('x-circle', 'ic ic-sm') ?> <?= e($error) ?></div><?php endif; ?>
        <label class="field"><span>Username</span><input name="username" required autocomplete="username"></label>
        <label class="field"><span>Password</span><input type="password" name="password" required autocomplete="current-password"></label>
        <button class="btn btn-primary btn-block" type="submit">Log in <?= icon('arrow-right', 'ic ic-sm') ?></button>
        <a class="form-note" href="<?= e(page_url()) ?>">← Back to website</a>
      </form>
    </div></body></html>
    <?php
    exit;
}

/* ---------- Dashboard ---------- */
require_admin();
$recentEnq = db_all('SELECT * FROM enquiries ORDER BY id DESC LIMIT 5');
$recentApp = db_all('SELECT * FROM applications ORDER BY id DESC LIMIT 5');
admin_head('Dashboard', 'dashboard');
?>
<h1>Dashboard <a class="btn btn-ghost btn-sm" href="<?= e(page_url()) ?>" target="_blank">View website <?= icon('arrow-up-right', 'ic ic-sm') ?></a></h1>
<?php if (config('admin_pass') === 'Hashtag@2026'): ?>
<div class="alert err" style="margin-bottom:18px"><?= icon('x-circle', 'ic ic-sm') ?> You are still using the default admin password. Change <code>admin_pass</code> in <code>config.php</code>.</div>
<?php endif; ?>
<div class="kpis">
  <div class="kpi"><b><?= admin_count('SELECT COUNT(*) FROM enquiries WHERE is_read = 0') ?></b><span>New enquiries</span></div>
  <div class="kpi"><b><?= admin_count('SELECT COUNT(*) FROM enquiries') ?></b><span>Total enquiries</span></div>
  <div class="kpi"><b><?= admin_count("SELECT COUNT(*) FROM applications WHERE status = 'new'") ?></b><span>New applications</span></div>
  <div class="kpi"><b><?= admin_count('SELECT COUNT(*) FROM jobs WHERE is_active = 1') ?></b><span>Live job openings</span></div>
</div>

<h2 style="font-size:1.3rem;display:flex;justify-content:space-between;align-items:center">Latest enquiries <a class="ibtn" href="enquiries.php">View all</a></h2>
<div class="tbl-wrap" style="margin-bottom:30px">
<?php if ($recentEnq): ?>
<table class="tbl"><thead><tr><th>Date</th><th>Name</th><th>Phone</th><th>Service</th></tr></thead><tbody>
<?php foreach ($recentEnq as $r): ?>
<tr class="<?= $r['is_read'] ? '' : 'unread' ?>"><td><?= fmt_date($r['created_at']) ?></td><td><?= e($r['name']) ?></td><td><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a></td><td><?= e($r['service'] ?: '—') ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php else: ?><div class="empty">No enquiries yet.</div><?php endif; ?>
</div>

<h2 style="font-size:1.3rem;display:flex;justify-content:space-between;align-items:center">Latest applications <a class="ibtn" href="applications.php">View all</a></h2>
<div class="tbl-wrap">
<?php if ($recentApp): ?>
<table class="tbl"><thead><tr><th>Date</th><th>Name</th><th>Role</th><th>Status</th></tr></thead><tbody>
<?php foreach ($recentApp as $r): ?>
<tr><td><?= fmt_date($r['created_at']) ?></td><td><?= e($r['name']) ?></td><td><?= e($r['job_title']) ?></td><td><span class="status <?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php else: ?><div class="empty">No applications yet.</div><?php endif; ?>
</div>
<?php admin_foot();
