<?php
require_once __DIR__ . '/auth.php';
requireAdminLogin();
$adminTitle = 'Event Management — JEWJ Admin';
$adminHeading = 'Event Management & RSVPs';

$flash = '';
$flashType = 'success';
$baseDir = dirname(__DIR__);
$allowedTypes = ['Training Clinic', 'Factory Commissioning', 'B2B Showcase', 'Field Visit', 'Graduation'];
$allowedStatuses = ['upcoming', 'ongoing', 'completed', 'cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf()) {
        $flash = 'Security token mismatch.';
        $flashType = 'error';
    } else {
        $act = $_POST['act'] ?? '';

        if ($act === 'create') {
            $title    = trim($_POST['title'] ?? '');
            $type     = trim($_POST['event_type'] ?? 'Training Clinic');
            $date     = trim($_POST['event_date'] ?? '');
            $endDate  = trim($_POST['end_date'] ?? '') ?: $date;
            $time     = trim($_POST['event_time'] ?? '08:30 AM - 04:30 PM');
            $location = trim($_POST['location'] ?? '');
            $desc     = trim($_POST['description'] ?? '');
            $capacity = max(1, (int) ($_POST['capacity'] ?? 50));
            $status   = trim($_POST['status'] ?? 'upcoming');

            if (!in_array($type, $allowedTypes, true)) {
                $type = 'Training Clinic';
            }
            if (!in_array($status, $allowedStatuses, true)) {
                $status = 'upcoming';
            }

            if ($title === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) || $location === '' || $desc === '') {
                $flash = 'Valid title, dates, location, and description are required.';
                $flashType = 'error';
            } else {
                $upload = handleImageUpload($_FILES['image'] ?? [], 'events', $baseDir);
                if (!$upload['ok']) {
                    $flash = $upload['error'];
                    $flashType = 'error';
                } else {
                    $stmt = $pdo->prepare(
                        "INSERT INTO events (title, event_type, event_date, end_date, event_time, location, description, image_path, capacity, status)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    );
                    $stmt->execute([$title, $type, $date, $endDate, $time, $location, $desc, $upload['path'], $capacity, $status]);
                    $flash = 'Event created successfully.';
                }
            }
        } elseif ($act === 'status') {
            $id     = (int) ($_POST['id'] ?? 0);
            $status = trim($_POST['status'] ?? 'upcoming');
            if ($id > 0 && in_array($status, $allowedStatuses, true)) {
                $pdo->prepare("UPDATE events SET status = ? WHERE id = ?")->execute([$status, $id]);
                $flash = 'Event status updated.';
            }
        } elseif ($act === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $row = $pdo->prepare("SELECT image_path FROM events WHERE id = ?");
                $row->execute([$id]);
                $img = $row->fetchColumn();
                deleteUploadedFile($img ?: null, $baseDir);
                $pdo->prepare("DELETE FROM events WHERE id = ?")->execute([$id]);
                $flash = 'Event deleted.';
            }
        }
    }
}

$events = $pdo ? $pdo->query(
    "SELECT e.*, (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) AS rsvp_count
     FROM events e ORDER BY e.event_date DESC"
)->fetchAll() : [];

$rsvps = $pdo ? $pdo->query(
    "SELECT er.*, e.title AS event_title
     FROM event_registrations er
     JOIN events e ON e.id = er.event_id
     ORDER BY er.created_at DESC LIMIT 30"
)->fetchAll() : [];

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>
  <div class="alert alert-<?= $flashType === 'error' ? 'error' : 'success' ?>"><?= e($flash) ?></div>
<?php endif; ?>

<div class="grid-2" style="align-items:start; margin-bottom:2rem;">
  <div class="card">
    <h3>Create New Event</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="act" value="create">

      <div class="form-group">
        <label for="eTitle">Event Title *</label>
        <input type="text" id="eTitle" name="title" class="form-control" required>
      </div>
      <div class="grid-2" style="gap:0.9rem;">
        <div class="form-group">
          <label for="eType">Event Type</label>
          <select id="eType" name="event_type" class="form-control">
            <option value="Training Clinic">Training Clinic</option>
            <option value="Factory Commissioning">Factory Commissioning</option>
            <option value="B2B Showcase">B2B Showcase</option>
            <option value="Field Visit">Field Visit</option>
            <option value="Graduation">Graduation</option>
          </select>
        </div>
        <div class="form-group">
          <label for="eStatus">Status</label>
          <select id="eStatus" name="status" class="form-control">
            <option value="upcoming">Upcoming</option>
            <option value="ongoing">Ongoing</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
      </div>
      <div class="grid-2" style="gap:0.9rem;">
        <div class="form-group">
          <label for="eDate">Start Date *</label>
          <input type="date" id="eDate" name="event_date" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="eEnd">End Date (optional)</label>
          <input type="date" id="eEnd" name="end_date" class="form-control">
        </div>
      </div>
      <div class="grid-2" style="gap:0.9rem;">
        <div class="form-group">
          <label for="eTime">Time</label>
          <input type="text" id="eTime" name="event_time" class="form-control" value="08:30 AM - 04:30 PM">
        </div>
        <div class="form-group">
          <label for="eCap">Capacity</label>
          <input type="number" id="eCap" name="capacity" class="form-control" value="50" min="1">
        </div>
      </div>
      <div class="form-group">
        <label for="eLoc">Location / Venue *</label>
        <input type="text" id="eLoc" name="location" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="eDesc">Description *</label>
        <textarea id="eDesc" name="description" rows="3" class="form-control" required></textarea>
      </div>
      <div class="form-group">
        <label for="eImg">Cover Photo (optional)</label>
        <input type="file" id="eImg" name="image" accept="image/*" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary">Create Event</button>
    </form>
  </div>

  <div class="card">
    <h3>All Events (<?= count($events) ?>)</h3>
    <?php if (!empty($events)): ?>
      <div class="table-wrap" style="margin-top:0.75rem;">
        <table>
          <thead>
            <tr>
              <th>Event</th>
              <th>RSVPs</th>
              <th>Status</th>
              <th>Delete</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($events as $ev): ?>
              <tr>
                <td>
                  <strong><?= e($ev['title']) ?></strong><br>
                  <small style="color:var(--text-muted);"><?= e(formatDateRange($ev['event_date'], $ev['end_date'])) ?> • <?= e($ev['location']) ?></small>
                </td>
                <td><strong><?= (int) $ev['rsvp_count'] ?></strong> / <?= (int) $ev['capacity'] ?></td>
                <td>
                  <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="act" value="status">
                    <input type="hidden" name="id" value="<?= (int) $ev['id'] ?>">
                    <select name="status" class="form-control" style="padding:0.35rem; font-size:0.82rem;" data-auto-submit>
                      <?php foreach (['upcoming', 'ongoing', 'completed', 'cancelled'] as $st): ?>
                        <option value="<?= $st ?>" <?= $ev['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td>
                  <form method="POST" data-confirm="Delete this event and its RSVPs?">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="act" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $ev['id'] ?>">
                    <button type="submit" class="btn btn-sm" style="background:#fee2e2; color:#991b1b;">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p style="color:var(--text-muted);">No events created yet.</p>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <h3>Recent Event Registrations / RSVPs</h3>
  <?php if (!empty($rsvps)): ?>
    <div class="table-wrap" style="margin-top:0.75rem;">
      <table>
        <thead>
          <tr>
            <th>Participant</th>
            <th>Contact</th>
            <th>Organization</th>
            <th>Event</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rsvps as $r): ?>
            <tr>
              <td><strong><?= e($r['full_name']) ?></strong></td>
              <td><?= e($r['email']) ?><br><small><?= e($r['phone']) ?></small></td>
              <td><?= e($r['organization'] ?: '—') ?></td>
              <td><?= e($r['event_title']) ?></td>
              <td><small><?= e(formatDate($r['created_at'])) ?></small></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p style="color:var(--text-muted); margin-bottom:0;">No event RSVPs yet.</p>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
