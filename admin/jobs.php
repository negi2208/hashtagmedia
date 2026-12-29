<?php
require __DIR__ . '/_init.php';
require_admin();
admin_post_guard();
$fields = ['title', 'department', 'location', 'job_type', 'work_mode', 'experience', 'summary', 'responsibilities', 'requirements'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($act === 'save') {
        $v = [];
        foreach ($fields as $f) $v[$f] = mb_substr(trim((string) ($_POST[$f] ?? '')), 0, in_array($f, ['summary', 'responsibilities', 'requirements'], true) ? 5000 : 190);
        $v['is_active'] = !empty($_POST['is_active']) ? 1 : 0;
        $v['sort_order'] = (int) ($_POST['sort_order'] ?? 0);
        if ($v['title'] === '') { flash('admin_msg', 'Title is required.'); redirect(url('admin/jobs.php?edit=' . $id)); }
        if ($id) {
            $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($v)));
            db_run("UPDATE jobs SET $set WHERE id = ?", array_merge(array_values($v), [$id]));
            flash('admin_msg', 'Job updated.');
        } else {
            $v['created_at'] = now();
            db_run('INSERT INTO jobs (' . implode(', ', array_keys($v)) . ') VALUES (' . implode(',', array_fill(0, count($v), '?')) . ')', array_values($v));
            flash('admin_msg', 'Job added.');
        }
    }
    if ($act === 'toggle') db_run('UPDATE jobs SET is_active = 1 - is_active WHERE id = ?', [$id]);
    if ($act === 'delete') { db_run('DELETE FROM jobs WHERE id = ?', [$id]); flash('admin_msg', 'Job deleted.'); }
    redirect(url('admin/jobs.php'));
}

$editing = null;
if (isset($_GET['edit'])) $editing = (int) $_GET['edit'] ? db_one('SELECT * FROM jobs WHERE id = ?', [(int) $_GET['edit']]) : array_fill_keys($fields, '') + ['id' => 0, 'is_active' => 1, 'sort_order' => 0];
$rows = db_all('SELECT * FROM jobs ORDER BY sort_order, id');
admin_head('Job openings', 'jobs');

if ($editing): ?>
<h1><?= $editing['id'] ? 'Edit job' : 'Add a job' ?> <a class="ibtn" href="jobs.php">← Back</a></h1>
<form class="form card-form adm-form" method="post">
  <?= csrf_field() ?><input type="hidden" name="act" value="save"><input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">
  <label class="field"><span>Job title *</span><input name="title" required value="<?= e($editing['title']) ?>"></label>
  <div class="grid-2">
    <label class="field"><span>Department</span><input name="department" value="<?= e($editing['department']) ?>" placeholder="Digital Marketing / Creative & Video / Events & Activations"></label>
    <label class="field"><span>Location</span><input name="location" value="<?= e($editing['location']) ?>" placeholder="Sector 16, Panchkula"></label>
    <label class="field"><span>Job type</span><input name="job_type" value="<?= e($editing['job_type']) ?>" placeholder="Full-time / Part-time / Internship"></label>
    <label class="field"><span>Work mode</span><input name="work_mode" value="<?= e($editing['work_mode']) ?>" placeholder="On-site / Hybrid / Remote"></label>
    <label class="field"><span>Experience</span><input name="experience" value="<?= e($editing['experience']) ?>" placeholder="1–3 years"></label>
    <label class="field"><span>Sort order (smaller shows first)</span><input type="number" name="sort_order" value="<?= (int) $editing['sort_order'] ?>"></label>
  </div>
  <label class="field"><span>Short summary</span><textarea name="summary" rows="3"><?= e($editing['summary']) ?></textarea></label>
  <label class="field"><span>Responsibilities — one per line</span><textarea name="responsibilities" rows="6"><?= e($editing['responsibilities']) ?></textarea></label>
  <label class="field"><span>Requirements — one per line</span><textarea name="requirements" rows="6"><?= e($editing['requirements']) ?></textarea></label>
  <label style="display:flex;gap:10px;align-items:center"><input type="checkbox" name="is_active" value="1" <?= $editing['is_active'] ? 'checked' : '' ?>> Show on careers page</label>
  <button class="btn btn-primary" type="submit">Save job</button>
</form>
<?php else: ?>
<h1>Job openings <a class="btn btn-primary btn-sm" href="?edit=0"><?= icon('plus', 'ic ic-sm') ?> Add job</a></h1>
<div class="tbl-wrap">
<?php if ($rows): ?>
<table class="tbl"><thead><tr><th>Title</th><th>Department</th><th>Type</th><th>Experience</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
  <td><strong><?= e($r['title']) ?></strong><br><small class="muted"><?= e($r['location']) ?></small></td>
  <td><?= e($r['department']) ?></td>
  <td><?= e($r['job_type']) ?><br><small class="muted"><?= e($r['work_mode']) ?></small></td>
  <td><?= e($r['experience']) ?></td>
  <td><span class="status <?= $r['is_active'] ? 'hired' : 'rejected' ?>"><?= $r['is_active'] ? 'Live' : 'Hidden' ?></span></td>
  <td><div class="acts">
    <a class="ibtn" href="?edit=<?= (int) $r['id'] ?>"><?= icon('edit', 'ic') ?> Edit</a>
    <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="act" value="toggle"><button class="ibtn"><?= icon('eye', 'ic') ?><?= $r['is_active'] ? 'Hide' : 'Show' ?></button></form>
    <form method="post" class="inline" onsubmit="return confirm('Delete this job?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="act" value="delete"><button class="ibtn danger"><?= icon('trash', 'ic') ?></button></form>
  </div></td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php else: ?><div class="empty">No jobs yet. Add your first opening.</div><?php endif; ?>
</div>
<?php endif;
admin_foot();
