<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Updates & Photo Gallery — JEWJ Technical Consultants Limited';
$updates = [];
$photos = [];

if ($pdo) {
    try {
        $updates = $pdo->query(
            "SELECT * FROM updates WHERE is_published = 1 ORDER BY created_at DESC"
        )->fetchAll();

        $photos = $pdo->query(
            "SELECT * FROM photos ORDER BY uploaded_at DESC"
        )->fetchAll();
    } catch (PDOException $e) {
        error_log($e->getMessage());
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1>Company Updates &amp; Field Photo Gallery</h1>
    <p>Project installations, dairy training clinics, equipment commissioning, and announcements posted via the JEWJ Admin Portal.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">News &amp; Dispatches</span>
        <h2>Latest Updates</h2>
      </div>
    </div>

    <div class="filter-bar" data-filter-group=".update-card">
      <button class="filter-btn active" data-filter="all">All Updates</button>
      <button class="filter-btn" data-filter="Project Update">Project Updates</button>
      <button class="filter-btn" data-filter="Training">Training</button>
      <button class="filter-btn" data-filter="News">News</button>
      <button class="filter-btn" data-filter="Announcement">Announcements</button>
    </div>

    <?php if (!empty($updates)): ?>
      <div class="grid-3">
        <?php foreach ($updates as $upd): ?>
          <article class="card update-card" data-category="<?= e($upd['category']) ?>">
            <?php if (!empty($upd['image_path'])): ?>
              <div class="card-media"><img src="<?= e($upd['image_path']) ?>" alt="<?= e($upd['title']) ?>"></div>
            <?php endif; ?>
            <span class="badge badge-green"><?= e($upd['category']) ?></span>
            <h3 style="margin-top:0.75rem;"><?= e($upd['title']) ?></h3>
            <p style="font-weight:500; color:var(--jewj-navy);"><?= e($upd['summary']) ?></p>
            <p style="font-size:0.9rem; color:var(--text-muted);"><?= nl2br(e($upd['content'])) ?></p>
            <small style="color:var(--text-muted);">Posted <?= e(formatDate($upd['created_at'])) ?></small>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="card">
        <p style="margin:0;">No published updates yet. Administrators can publish updates from the <a href="admin/login.php" style="color:var(--jewj-blue); font-weight:600;">Admin Portal</a>.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Field &amp; Plant Visuals</span>
        <h2>Photo Gallery</h2>
        <p class="section-sub">Click any photo to view full size. Admins can upload new installation and training photos anytime.</p>
      </div>
    </div>

    <div class="filter-bar" data-filter-group=".gallery-item">
      <button class="filter-btn active" data-filter="all">All Photos</button>
      <button class="filter-btn" data-filter="Milk Collection Centres">Milk Collection Centres</button>
      <button class="filter-btn" data-filter="Small & Medium Plants">Small &amp; Medium Plants</button>
      <button class="filter-btn" data-filter="Large-Scale Plants">Large-Scale Plants</button>
      <button class="filter-btn" data-filter="Training Clinics">Training Clinics</button>
      <button class="filter-btn" data-filter="Equipment">Equipment</button>
    </div>

    <?php if (!empty($photos)): ?>
      <div class="gallery-grid">
        <?php foreach ($photos as $photo): ?>
          <div class="gallery-item"
               data-category="<?= e($photo['category']) ?>"
               data-lightbox-src="<?= e($photo['image_path']) ?>"
               data-lightbox-title="<?= e($photo['title']) ?>"
               data-lightbox-caption="<?= e($photo['caption'] ?? '') ?>">
            <img src="<?= e($photo['image_path']) ?>" alt="<?= e($photo['title']) ?>">
            <div class="gallery-caption">
              <span class="badge"><?= e($photo['category']) ?></span>
              <h4><?= e($photo['title']) ?></h4>
              <?php if (!empty($photo['caption'])): ?>
                <p><?= e($photo['caption']) ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="card">
        <p style="margin:0;">No photos uploaded yet.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Lightbox Modal -->
<div class="modal" id="lightboxModal" role="dialog" aria-modal="true" aria-labelledby="lightboxTitle">
  <div class="modal-box" style="width:min(780px, 100%);">
    <button class="modal-close" data-close-modal aria-label="Close">&times;</button>
    <img id="lightboxImg" src="" alt="" style="width:100%; max-height:65vh; object-fit:contain; border-radius:10px; background:#0b2545;">
    <h3 id="lightboxTitle" style="margin:1rem 0 0.35rem;"></h3>
    <p id="lightboxCaption" style="margin:0; color:var(--text-muted);"></p>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
