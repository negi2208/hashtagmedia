<?php
require __DIR__ . '/_init.php';
require_admin();
admin_post_guard();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $act = $_POST['act'] ?? '';
    if ($act === 'read') db_run('UPDATE enquiries SET is_read = 1 WHERE id = ?', [$id]);
    if ($act === 'unread') db_run('UPDATE enquiries SET is_read = 0 WHERE id = ?', [$id]);
    if ($act === 'delete') { db_run('DELETE FROM enquiries WHERE id = ?', [$id]); flash('admin_msg', 'Enquiry deleted.'); }
    if ($act === 'read_all') { db_run('UPDATE enquiries SET is_read = 1'); flash('admin_msg', 'All enquiries marked as read.'); }
    redirect(url('admin/enquiries.php'));
}

if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Date', 'Name', 'Phone', 'Email', 'Business', 'Service', 'Page', 'Message']);
    foreach (db_all('SELECT * FROM enquiries ORDER BY id DESC') as $r) {
        // prevent spreadsheet formula injection
        $row = array_map(fn($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v, [$r['created_at'], $r['name'], $r['phone'], $r['email'], $r['company'], $r['service'], $r['page'], $r['message']]);
        fputcsv($out, $row);
    }
    exit;
}

$rows = db_all('SELECT * FROM enquiries ORDER BY id DESC LIMIT 500');
admin_head('Enquiries', 'enquiries');
?>
<h1>Enquiries
  <span class="acts" style="display:flex;gap:8px">
    <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="act" value="read_all"><button class="ibtn"><?= icon('check', 'ic') ?> Mark all read</button></form>
    <a class="ibtn" href="?export=csv"><?= icon('download', 'ic') ?> Export CSV</a>
  </span>
</h1>
<div class="tbl-wrap">
<?php if ($rows): ?>
<table class="tbl"><thead><tr><th>Date</th><th>Contact</th><th>Service / Page</th><th>Message</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr class="<?= $r['is_read'] ? '' : 'unread' ?>">
  <td style="white-space:nowrap"><?= fmt_date($r['created_at']) ?><?= $r['is_read'] ? '' : '<br><span class="status new">New</span>' ?></td>
  <td><strong><?= e($r['name']) ?></strong><?= $r['company'] ? '<br><small class="muted">' . e($r['company']) . '</small>' : '' ?><br>
      <a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a>
      <?php if ($wa = preg_replace('/\D+/', '', $r['phone'])): ?> · <a href="https://wa.me/<?= e(strlen($wa) === 10 ? '91' . $wa : $wa) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
      <?php if ($r['email']): ?><br><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a><?php endif; ?></td>
  <td><?= e($r['service'] ?: '—') ?><br><small class="muted"><?= e($r['page']) ?></small></td>
  <td class="msg"><?= e($r['message'] ?: '—') ?></td>
  <td><div class="acts">
    <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="act" value="<?= $r['is_read'] ? 'unread' : 'read' ?>"><button class="ibtn"><?= icon($r['is_read'] ? 'inbox' : 'check', 'ic') ?><?= $r['is_read'] ? 'Unread' : 'Read' ?></button></form>
    <form method="post" class="inline" onsubmit="return confirm('Delete this enquiry?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="act" value="delete"><button class="ibtn danger"><?= icon('trash', 'ic') ?></button></form>
  </div></td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php else: ?><div class="empty">No enquiries yet. They’ll appear here when someone fills a form on the website.</div><?php endif; ?>
</div>
<?php admin_foot();
