<?php
require __DIR__ . '/_init.php';
require_admin();
admin_post_guard();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($act === 'save') {
        $name = mb_substr(trim((string) ($_POST['name'] ?? '')), 0, 120);
        $text = mb_substr(trim((string) ($_POST['text'] ?? '')), 0, 1500);
        $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
        $source = mb_substr(trim((string) ($_POST['source'] ?? 'Google review')), 0, 60);
        $active = !empty($_POST['is_active']) ? 1 : 0;
        if ($name === '' || $text === '') { flash('admin_msg', 'Name and review text are required.'); redirect(url('admin/reviews.php?edit=' . $id)); }
        if ($id) db_run('UPDATE reviews SET name=?, rating=?, text=?, source=?, is_active=? WHERE id=?', [$name, $rating, $text, $source, $active, $id]);
        else db_run('INSERT INTO reviews (name, rating, text, source, is_active, created_at) VALUES (?,?,?,?,?,?)', [$name, $rating, $text, $source, $active, now()]);
        flash('admin_msg', 'Review saved.');
    }
    if ($act === 'toggle') db_run('UPDATE reviews SET is_active = 1 - is_active WHERE id = ?', [$id]);
    if ($act === 'delete') { db_run('DELETE FROM reviews WHERE id = ?', [$id]); flash('admin_msg', 'Review deleted.'); }
    redirect(url('admin/reviews.php'));
}

$editing = null;
if (isset($_GET['edit'])) $editing = (int) $_GET['edit'] ? db_one('SELECT * FROM reviews WHERE id = ?', [(int) $_GET['edit']]) : ['id' => 0, 'name' => '', 'rating' => 5, 'text' => '', 'source' => 'Google review', 'is_active' => 1];
$rows = db_all('SELECT * FROM reviews ORDER BY id DESC');
admin_head('Reviews', 'reviews');

if ($editing): ?>
<h1><?= $editing['id'] ? 'Edit review' : 'Add a review' ?> <a class="ibtn" href="reviews.php">← Back</a></h1>
<form class="form card-form adm-form" method="post">
  <?= csrf_field() ?><input type="hidden" name="act" value="save"><input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">
  <p class="muted" style="margin:0">Copy real reviews from your Google Business Profile. They show in the “What Clients Say” section on the homepage.</p>
  <div class="grid-2">
    <label class="field"><span>Reviewer name *</span><input name="name" required value="<?= e($editing['name']) ?>"></label>
    <label class="field"><span>Rating</span><select name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>" <?= (int) $editing['rating'] === $i ? 'selected' : '' ?>><?= $i ?> stars</option><?php endfor; ?></select></label>
  </div>
  <label class="field"><span>Review text *</span><textarea name="text" rows="5" required><?= e($editing['text']) ?></textarea></label>
  <label class="field"><span>Source label</span><input name="source" value="<?= e($editing['source']) ?>"></label>
  <label style="display:flex;gap:10px;align-items:center"><input type="checkbox" name="is_active" value="1" <?= $editing['is_active'] ? 'checked' : '' ?>> Show on website</label>
  <button class="btn btn-primary" type="submit">Save review</button>
</form>
<?php else: ?>
<h1>Reviews <a class="btn btn-primary btn-sm" href="?edit=0"><?= icon('plus', 'ic ic-sm') ?> Add review</a></h1>
<div class="tbl-wrap">
<?php if ($rows): ?>
<table class="tbl"><thead><tr><th>Name</th><th>Rating</th><th>Review</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr>
  <td><strong><?= e($r['name']) ?></strong><br><small class="muted"><?= e($r['source']) ?></small></td>
  <td style="white-space:nowrap;color:var(--yellow)"><?= str_repeat('★', (int) $r['rating']) ?></td>
  <td class="msg"><?= e($r['text']) ?></td>
  <td><span class="status <?= $r['is_active'] ? 'hired' : 'rejected' ?>"><?= $r['is_active'] ? 'Live' : 'Hidden' ?></span></td>
  <td><div class="acts">
    <a class="ibtn" href="?edit=<?= (int) $r['id'] ?>"><?= icon('edit', 'ic') ?> Edit</a>
    <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="act" value="toggle"><button class="ibtn"><?= icon('eye', 'ic') ?><?= $r['is_active'] ? 'Hide' : 'Show' ?></button></form>
    <form method="post" class="inline" onsubmit="return confirm('Delete this review?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="act" value="delete"><button class="ibtn danger"><?= icon('trash', 'ic') ?></button></form>
  </div></td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php else: ?><div class="empty">No reviews added yet. Until you add some, the homepage shows your Google rating with a link to read reviews on Google.</div><?php endif; ?>
</div>
<?php endif;
admin_foot();
