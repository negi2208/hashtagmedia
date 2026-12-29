<?php
require __DIR__ . '/_init.php';
require_admin();
admin_post_guard();
$statuses = ['new' => 'New', 'shortlisted' => 'Shortlisted', 'hired' => 'Hired', 'rejected' => 'Rejected'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $act = $_POST['act'] ?? '';
    if ($act === 'status' && isset($statuses[$_POST['status'] ?? ''])) db_run('UPDATE applications SET status = ? WHERE id = ?', [$_POST['status'], $id]);
    if ($act === 'delete') {
        $r = db_one('SELECT resume FROM applications WHERE id = ?', [$id]);
        if ($r && $r['resume'] && preg_match('/^[\w.\-]+$/', $r['resume'])) @unlink(APP_ROOT . '/storage/uploads/resumes/' . $r['resume']);
        db_run('DELETE FROM applications WHERE id = ?', [$id]);
        flash('admin_msg', 'Application deleted.');
    }
    redirect(url('admin/applications.php') . (isset($_GET['s']) ? '?s=' . urlencode((string) $_GET['s']) : ''));
}

$filter = (string) ($_GET['s'] ?? '');
$rows = isset($statuses[$filter])
    ? db_all('SELECT * FROM applications WHERE status = ? ORDER BY id DESC LIMIT 500', [$filter])
    : db_all('SELECT * FROM applications ORDER BY id DESC LIMIT 500');
admin_head('Job applications', 'applications');
?>
<h1>Job applications</h1>
<div class="filters">
  <a class="tab <?= $filter === '' ? 'is-active' : '' ?>" href="applications.php">All</a>
  <?php foreach ($statuses as $k => $l): ?><a class="tab <?= $filter === $k ? 'is-active' : '' ?>" href="?s=<?= e($k) ?>"><?= e($l) ?> (<?= admin_count("SELECT COUNT(*) FROM applications WHERE status = '" . $k . "'") ?>)</a><?php endforeach; ?>
</div>
<div class="tbl-wrap">
<?php if ($rows): ?>
<table class="tbl"><thead><tr><th>Date</th><th>Candidate</th><th>Role</th><th>Details</th><th>CV</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
  <td style="white-space:nowrap"><?= fmt_date($r['created_at']) ?></td>
  <td><strong><?= e($r['name']) ?></strong><br><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a><br><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a></td>
  <td><?= e($r['job_title']) ?></td>
  <td class="msg"><?= e(trim(($r['city'] ? $r['city'] . ' · ' : '') . $r['experience'])) ?>
    <?php if ($r['portfolio']): ?><br><a href="<?= e($r['portfolio']) ?>" target="_blank" rel="noopener nofollow">Portfolio ↗</a><?php endif; ?>
    <?php if ($r['note']): ?><br><?= e($r['note']) ?><?php endif; ?></td>
  <td><?php if ($r['resume']): ?><a class="ibtn" href="download.php?id=<?= (int) $r['id'] ?>"><?= icon('download', 'ic') ?> CV</a><?php else: ?>—<?php endif; ?></td>
  <td>
    <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="act" value="status">
      <select name="status" onchange="this.form.submit()" class="ibtn" style="padding:7px 8px">
        <?php foreach ($statuses as $k => $l): ?><option value="<?= e($k) ?>" <?= $r['status'] === $k ? 'selected' : '' ?> style="background:#14113a"><?= e($l) ?></option><?php endforeach; ?>
      </select>
    </form>
  </td>
  <td><form method="post" class="inline" onsubmit="return confirm('Delete this application and its CV?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="act" value="delete"><button class="ibtn danger"><?= icon('trash', 'ic') ?></button></form></td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php else: ?><div class="empty">No applications<?= $filter ? ' with this status' : ' yet' ?>.</div><?php endif; ?>
</div>
<?php admin_foot();
