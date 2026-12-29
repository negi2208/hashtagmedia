<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

function is_admin(): bool { return !empty($_SESSION['admin']) && ($_SESSION['admin_exp'] ?? 0) > time(); }
function require_admin(): void {
    if (!is_admin()) redirect(url('admin/index.php'));
    $_SESSION['admin_exp'] = time() + 7200; // 2h sliding session
}
function admin_post_guard(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_check()) { http_response_code(400); exit('Session expired. Go back and try again.'); }
}
function admin_count(string $sql): int { try { return (int) db()->query($sql)->fetchColumn(); } catch (Throwable $e) { return 0; } }

function admin_head(string $title, string $active = ''): void {
    $newEnq = admin_count('SELECT COUNT(*) FROM enquiries WHERE is_read = 0');
    $newApp = admin_count("SELECT COUNT(*) FROM applications WHERE status = 'new'");
    $nav = [
        'dashboard' => ['index.php', 'home', 'Dashboard', 0],
        'enquiries' => ['enquiries.php', 'inbox', 'Enquiries', $newEnq],
        'applications' => ['applications.php', 'file', 'Applications', $newApp],
        'jobs' => ['jobs.php', 'briefcase', 'Job openings', 0],
        'reviews' => ['reviews.php', 'star', 'Reviews', 0],
    ];
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title><?= e($title) ?> · Admin · <?= e(config('site_name')) ?></title>
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
<style>
.adm{display:grid;grid-template-columns:250px 1fr;min-height:100vh}
.adm-side{background:#0d0b28;border-right:1px solid var(--line);padding:22px 16px;position:sticky;top:0;height:100vh;display:flex;flex-direction:column;gap:6px}
.adm-side .brand{margin:0 6px 22px}
.adm-side a.nav{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;color:#cfcaf6;font:500 15px/1 var(--head)}
.adm-side a.nav:hover{background:rgba(255,255,255,.05)}
.adm-side a.nav.on{background:var(--grad);color:#fff}
.adm-side .badge{margin-left:auto;background:var(--pink);color:#fff;border-radius:999px;font:700 11px/1 var(--head);padding:4px 7px}
.adm-side .nav.on .badge{background:#fff;color:var(--pink)}
.adm-side .bottom{margin-top:auto;display:grid;gap:6px}
.adm-main{padding:30px 34px 60px;min-width:0}
.adm-main h1{font-size:1.9rem;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:26px}
.kpi{padding:22px;border-radius:18px;background:rgba(255,255,255,.04);border:1px solid var(--line)}
.kpi b{display:block;font:800 2.2rem/1 var(--head);margin-bottom:6px}
.kpi span{color:var(--muted);font-size:14px}
.tbl-wrap{overflow-x:auto;border:1px solid var(--line);border-radius:18px;background:rgba(255,255,255,.02)}
table.tbl{width:100%;border-collapse:collapse;font-size:14.5px}
.tbl th{text-align:left;font:600 12.5px/1 var(--head);letter-spacing:.06em;text-transform:uppercase;color:var(--dim);padding:14px 16px;border-bottom:1px solid var(--line);white-space:nowrap}
.tbl td{padding:14px 16px;border-bottom:1px solid var(--line);vertical-align:top}
.tbl tr:last-child td{border-bottom:0}
.tbl tr.unread td{background:rgba(255,46,147,.05)}
.tbl .msg{max-width:420px;color:var(--muted);white-space:pre-line}
.tbl .acts{display:flex;gap:6px;flex-wrap:wrap}
.ibtn{display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border-radius:10px;border:1px solid var(--line-2);background:rgba(255,255,255,.04);font:600 13px/1 var(--head);cursor:pointer;color:#fff}
.ibtn:hover{background:rgba(255,255,255,.1)}
.ibtn.danger{border-color:rgba(255,46,147,.4);color:#ff8cc4}
.ibtn .ic{width:15px;height:15px}
.status{display:inline-block;padding:5px 10px;border-radius:999px;font:600 12px/1 var(--head);background:rgba(255,255,255,.07)}
.status.new{background:rgba(255,46,147,.15);color:#ff8cc4}.status.shortlisted{background:rgba(34,211,238,.15);color:#7be8f8}
.status.hired{background:rgba(46,229,157,.15);color:#8ff5c8}.status.rejected{background:rgba(255,255,255,.06);color:var(--dim)}
.adm-form{max-width:820px}
.empty{padding:40px;text-align:center;color:var(--muted)}
.inline{display:inline}
.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.adm-top{display:none}
@media(max-width:900px){.adm{grid-template-columns:1fr}.adm-side{position:static;height:auto;flex-direction:row;flex-wrap:wrap;padding:12px}.adm-side .brand{display:none}.adm-side .bottom{margin:0;display:flex}.adm-main{padding:22px 16px}.kpis{grid-template-columns:1fr 1fr}}
</style></head><body>
<div class="adm">
  <aside class="adm-side">
    <a class="brand" href="<?= e(url('admin/index.php')) ?>"><span class="brand-mark"><?= icon('hash') ?></span><span class="brand-text"><strong>Hashtag</strong> Admin</span></a>
    <?php foreach ($nav as $k => [$href, $ic, $label, $badge]): ?>
    <a class="nav <?= $active === $k ? 'on' : '' ?>" href="<?= e(url('admin/' . $href)) ?>"><?= icon($ic, 'ic ic-sm') ?><?= e($label) ?><?php if ($badge): ?><span class="badge"><?= (int) $badge ?></span><?php endif; ?></a>
    <?php endforeach; ?>
    <div class="bottom">
      <a class="nav" href="<?= e(page_url()) ?>" target="_blank"><?= icon('globe', 'ic ic-sm') ?>View website</a>
      <a class="nav" href="<?= e(url('admin/logout.php')) ?>"><?= icon('logout', 'ic ic-sm') ?>Log out</a>
    </div>
  </aside>
  <main class="adm-main">
<?php
    if ($m = flash('admin_msg')) echo '<div class="alert ok" style="margin-bottom:18px">' . icon('check-circle', 'ic ic-sm') . ' ' . e($m) . '</div>';
}

function admin_foot(): void { echo "</main></div></body></html>"; }

function fmt_date(string $d): string { $t = strtotime($d); return $t ? date('d M Y, g:i A', $t) : e($d); }
