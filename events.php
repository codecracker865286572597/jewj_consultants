<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Event Management — JEWJ Technical Consultants Limited';
$events = [];

if ($pdo) {
    try {
        $events = $pdo->query(
            "SELECT e.*,
                    (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) AS rsvp_count
             FROM events e
             ORDER BY FIELD(e.status, 'upcoming', 'ongoing', 'completed', 'cancelled'), e.event_date ASC"
        )->fetchAll();
    } catch (PDOException $e) {
        error_log($e->getMessage());
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1>Event Management &amp; Clinics</h1>
    <p>Explore upcoming dairy processing clinics, factory commissioning ceremonies, B2B equipment showcases, and field visits.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">JEWJ Calendar</span>
        <h2>All Scheduled &amp; Past Events</h2>
        <p class="section-sub">Filter events by status or category and reserve your seat online.</p>
      </div>
    </div>

    <div class="filter-bar" data-filter-group=".event-card">
      <button class="filter-btn active" data-filter="all">All Events</button>
      <button class="filter-btn" data-filter="upcoming">Upcoming</button>
      <button class="filter-btn" data-filter="completed">Past / Completed</button>
      <button class="filter-btn" data-filter="Training Clinic">Training Clinics</button>
      <button class="filter-btn" data-filter="Factory Commissioning">Commissioning</button>
      <button class="filter-btn" data-filter="B2B Showcase">B2B Showcases</button>
    </div>

    <?php if (!empty($events)): ?>
      <div class="grid-3">
        <?php foreach ($events as $ev): ?>
          <?php
            $statusClass = $ev['status'] === 'upcoming' ? 'badge-green' : ($ev['status'] === 'ongoing' ? 'badge-orange' : 'badge-gray');
            $cats = $ev['status'] . '|' . $ev['event_type'];
            $spotsLeft = max(0, (int) $ev['capacity'] - (int) $ev['rsvp_count']);
          ?>
          <article class="card event-card" data-category="<?= e($cats) ?>">
            <?php if (!empty($ev['image_path'])): ?>
              <div class="card-media"><img src="<?= e($ev['image_path']) ?>" alt="<?= e($ev['title']) ?>"></div>
            <?php endif; ?>

            <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem; flex-wrap:wrap;">
              <span class="badge"><?= e($ev['event_type']) ?></span>
              <span class="badge <?= $statusClass ?>"><?= strtoupper(e($ev['status'])) ?></span>
            </div>

            <h3 style="margin-top:0.75rem;"><?= e($ev['title']) ?></h3>
            <p style="font-size:0.88rem; color:var(--text-muted); line-height:1.65;">
              <strong>Date:</strong> <?= e(formatDateRange($ev['event_date'], $ev['end_date'])) ?><br>
              <strong>Time:</strong> <?= e($ev['event_time']) ?><br>
              <strong>Location:</strong> <?= e($ev['location']) ?><br>
              <strong>Capacity:</strong> <?= (int) $ev['rsvp_count'] ?> / <?= (int) $ev['capacity'] ?> registered
              <?php if ($ev['status'] === 'upcoming'): ?>
                (<?= $spotsLeft ?> spots left)
              <?php endif; ?>
            </p>
            <p><?= e($ev['description']) ?></p>

            <?php if (in_array($ev['status'], ['upcoming', 'ongoing'], true) && $spotsLeft > 0): ?>
              <button class="btn btn-primary btn-sm"
                      data-rsvp-event="<?= (int) $ev['id'] ?>"
                      data-event-title="<?= e($ev['title']) ?>">
                Register / RSVP
              </button>
            <?php elseif ($ev['status'] === 'completed'): ?>
              <span class="badge badge-gray">Event Completed</span>
            <?php else: ?>
              <span class="badge badge-orange">Registration Closed</span>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="card">
        <p style="margin:0;">No events found. Import <code>database/schema.sql</code> or create events in the <a href="admin/login.php" style="color:var(--jewj-blue); font-weight:600;">Admin Portal</a>.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Event RSVP Modal -->
<div class="modal" id="rsvpModal" role="dialog" aria-modal="true" aria-labelledby="rsvpEventTitle">
  <div class="modal-box">
    <button class="modal-close" data-close-modal aria-label="Close">&times;</button>
    <span class="badge">Event Registration</span>
    <h3 id="rsvpEventTitle" style="margin:0.6rem 0 1rem;">Register for Event</h3>

    <form action="api/submit.php" method="POST" data-ajax-form>
      <input type="hidden" name="action" value="event_rsvp">
      <input type="hidden" name="event_id" id="rsvpEventId" value="">
      <div class="form-msg" id="rsvpFormMsg"></div>

      <div class="form-group">
        <label for="rsvpName">Full Name *</label>
        <input type="text" id="rsvpName" name="full_name" class="form-control" required>
      </div>
      <div class="grid-2" style="gap:0.9rem;">
        <div class="form-group">
          <label for="rsvpEmail">Email *</label>
          <input type="email" id="rsvpEmail" name="email" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="rsvpPhone">Phone Number *</label>
          <input type="text" id="rsvpPhone" name="phone" class="form-control" placeholder="+255 ..." required>
        </div>
      </div>
      <div class="form-group">
        <label for="rsvpOrg">Organization / Cooperative</label>
        <input type="text" id="rsvpOrg" name="organization" class="form-control">
      </div>
      <div class="form-group">
        <label for="rsvpNotes">Notes / Dietary or Technical Questions</label>
        <textarea id="rsvpNotes" name="notes" rows="2" class="form-control"></textarea>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Confirm RSVP</button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
