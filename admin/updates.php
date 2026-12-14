<?php
require_once __DIR__ . '/auth.php';
requireAdminLogin();
$adminTitle = 'Manage Updates — JEWJ Admin';
$adminHeading = 'Company Updates & News';

$flash = '';
$flashType = 'success';
$baseDir = dirname(__DIR__);
$allowedCategories = ['News', 'Project Update', 'Training', 'Announcement'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf()) {
        $flash = 'Security token mismatch. Please try again.';
        $flashType = 'error';
    } else {
        $act = $_POST['act'] ?? '';

        if ($act === 'create') {
            $title   = trim($_POST['title'] ?? '');
            $cat     = trim($_POST['category'] ?? 'News');
            $summary = trim($_POST['summary'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $pub     = isset($_POST['is_published']) ? 1 : 0;

            if (!in_array($cat, $allowedCategories, true)) {
                $cat = 'News';
            }

            if ($title === '' || $summary === '' || $content === '') {
                $flash = 'Title, summary, and full content are required.';
                $flashType = 'error';
            } else {
                $upload = handleImageUpload($_FILES['image'] ?? [], 'updates', $baseDir);
                if (!$upload['ok']) {
                    $flash = $upload['error'];
                    $flashType = 'error';
                } else {
                    $stmt = $pdo->prepare(
                        "INSERT INTO updates (title, category, summary, content, image_path, is_published)
                         VALUES (?, ?, ?, ?, ?, ?)"
                    );
                    $stmt->execute([$title, $cat, $summary, $content, $upload['path'], $pub]);
                    $flash = 'Update published successfully.';
                }
            }
        } elseif ($act === 'toggle') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $pdo->prepare("UPDATE updates SET is_published = 1 - is_published WHERE id = ?")->execute([$id]);
                $flash = 'Update visibility toggled.';
            }
        } elseif ($act === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $row = $pdo->prepare("SELECT image_path FROM updates WHERE id = ?");
                $row->execute([$id]);
                $img = $row->fetchColumn();
                deleteUploadedFile($img ?: null, $baseDir);
                $pdo->prepare("DELETE FROM updates WHERE id = ?")->execute([$id]);
                $flash = 'Update deleted.';
            }
        }
    }
}

$updates = $pdo ? $pdo->query("SELECT * FROM updates ORDER BY created_at DESC")->fetchAll() : [];
require_once __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>
  <div class="alert alert-<?= $flashType === 'error' ? 'error' : 'success' ?>"><?= e($flash) ?></div>
<?php endif; ?>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3>Post New Update</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="act" value="create">

      <div class="form-group">
        <label for="uTitle">Update Title *</label>
        <input type="text" id="uTitle" name="title" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="uCat">Category</label>
        <select id="uCat" name="category" class="form-control">
          <option value="News">News</option>
          <option value="Project Update">Project Update</option>
          <option value="Training">Training</option>
          <option value="Announcement">Announcement</option>
        </select>
      </div>
      <div class="form-group">
        <label for="uSummary">Short Summary *</label>
        <input type="text" id="uSummary" name="summary" maxlength="380" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="uContent">Full Details *</label>
        <textarea id="uContent" name="content" rows="4" class="form-control" required></textarea>
      </div>
      <div class="form-group">
        <label for="uImage">Attach Photo (optional, max 5MB)</label>
        <input type="file" id="uImage" name="image" accept="image/*" class="form-control">
      </div>
      <div class="form-group">
        <label style="display:flex; align-items:center; gap:0.5rem; font-weight:600;">
          <input type="checkbox" name="is_published" checked> Publish immediately on public website
        </label>
      </div>
      <button type="submit" class="btn btn-primary">Save &amp; Post Update</button>
    </form>
  </div>

  <div class="card">
    <h3>Existing Updates (<?= count($updates) ?>)</h3>
    <?php if (!empty($updates)): ?>
      <div class="table-wrap" style="margin-top:0.75rem;">
        <table>
          <thead>
            <tr>
              <th>Photo</th>
              <th>Update</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($updates as $u): ?>
              <tr>
                <td>
                  <?php if (!empty($u['image_path'])): ?>
                    <img src="../<?= e($u['image_path']) ?>" alt="" class="thumb-preview">
                  <?php else: ?>
                    <small style="color:var(--text-muted);">None</small>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge"><?= e($u['category']) ?></span><br>
                  <strong><?= e($u['title']) ?></strong><br>
                  <small style="color:var(--text-muted);"><?= e(formatDate($u['created_at'])) ?></small>
                </td>
                <td>
                  <span class="badge <?= $u['is_published'] ? 'badge-green' : 'badge-gray' ?>">
                    <?= $u['is_published'] ? 'Published' : 'Draft' ?>
                  </span>
                </td>
                <td>
                  <form method="POST" style="display:inline;">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="act" value="toggle">
                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                    <button type="submit" class="btn btn-outline-dark btn-sm">Toggle</button>
                  </form>
                  <form method="POST" style="display:inline;" data-confirm="Delete this update?">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="act" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                    <button type="submit" class="btn btn-sm" style="background:#fee2e2; color:#991b1b;">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p style="color:var(--text-muted);">No updates posted yet.</p>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
