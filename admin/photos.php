<?php
require_once __DIR__ . '/auth.php';
requireAdminLogin();
$adminTitle = 'Photo Gallery — JEWJ Admin';
$adminHeading = 'Upload & Manage Photos';

$flash = '';
$flashType = 'success';
$baseDir = dirname(__DIR__);
$allowedCategories = [
    'Milk Collection Centres',
    'Small & Medium Plants',
    'Large-Scale Plants',
    'Training Clinics',
    'Equipment',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf()) {
        $flash = 'Security token mismatch.';
        $flashType = 'error';
    } else {
        $act = $_POST['act'] ?? '';

        if ($act === 'upload') {
            $title   = trim($_POST['title'] ?? '');
            $cat     = trim($_POST['category'] ?? 'Training Clinics');
            $caption = trim($_POST['caption'] ?? '');

            if (!in_array($cat, $allowedCategories, true)) {
                $cat = 'Training Clinics';
            }

            if ($title === '' || empty($_FILES['photo']['name'])) {
                $flash = 'Photo title and image file are required.';
                $flashType = 'error';
            } else {
                $upload = handleImageUpload($_FILES['photo'], 'photos', $baseDir);
                if (!$upload['ok'] || !$upload['path']) {
                    $flash = $upload['error'] ?? 'Please select a valid image.';
                    $flashType = 'error';
                } else {
                    $stmt = $pdo->prepare(
                        "INSERT INTO photos (title, category, caption, image_path) VALUES (?, ?, ?, ?)"
                    );
                    $stmt->execute([$title, $cat, $caption, $upload['path']]);
                    $flash = 'Photo uploaded to the gallery.';
                }
            }
        } elseif ($act === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $row = $pdo->prepare("SELECT image_path FROM photos WHERE id = ?");
                $row->execute([$id]);
                $img = $row->fetchColumn();
                deleteUploadedFile($img ?: null, $baseDir);
                $pdo->prepare("DELETE FROM photos WHERE id = ?")->execute([$id]);
                $flash = 'Photo removed from gallery.';
            }
        }
    }
}

$photos = $pdo ? $pdo->query("SELECT * FROM photos ORDER BY uploaded_at DESC")->fetchAll() : [];
require_once __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>
  <div class="alert alert-<?= $flashType === 'error' ? 'error' : 'success' ?>"><?= e($flash) ?></div>
<?php endif; ?>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3>Upload Field / Training Photo</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="act" value="upload">

      <div class="form-group">
        <label for="pTitle">Photo Title *</label>
        <input type="text" id="pTitle" name="title" class="form-control" placeholder="e.g., CHAWAKIM Plate Pasteurizer Installation" required>
      </div>
      <div class="form-group">
        <label for="pCat">Category</label>
        <select id="pCat" name="category" class="form-control">
          <option value="Milk Collection Centres">Milk Collection Centres</option>
          <option value="Small & Medium Plants">Small &amp; Medium Plants</option>
          <option value="Large-Scale Plants">Large-Scale Plants</option>
          <option value="Training Clinics">Training Clinics</option>
          <option value="Equipment">Equipment</option>
        </select>
      </div>
      <div class="form-group">
        <label for="pCaption">Caption / Location</label>
        <input type="text" id="pCaption" name="caption" class="form-control" placeholder="e.g., Kiluvya, Kisarawe — 1,000 L/hr unit">
      </div>
      <div class="form-group">
        <label for="pFile">Select Image * (JPG, PNG, WebP, max 5MB)</label>
        <input type="file" id="pFile" name="photo" accept="image/*" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">Upload Photo</button>
    </form>
  </div>

  <div class="card">
    <h3>Gallery Photos (<?= count($photos) ?>)</h3>
    <?php if (!empty($photos)): ?>
      <div class="table-wrap" style="margin-top:0.75rem;">
        <table>
          <thead>
            <tr>
              <th>Preview</th>
              <th>Title &amp; Category</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($photos as $p): ?>
              <tr>
                <td><img src="../<?= e($p['image_path']) ?>" alt="<?= e($p['title']) ?>" class="thumb-preview"></td>
                <td>
                  <span class="badge"><?= e($p['category']) ?></span><br>
                  <strong><?= e($p['title']) ?></strong><br>
                  <small style="color:var(--text-muted);"><?= e($p['caption']) ?></small>
                </td>
                <td>
                  <form method="POST" data-confirm="Delete this photo?">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="act" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <button type="submit" class="btn btn-sm" style="background:#fee2e2; color:#991b1b;">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p style="color:var(--text-muted);">No photos uploaded yet.</p>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
