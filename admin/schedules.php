<?php
require_once __DIR__ . '/auth.php';
requireAdminLogin();
$adminTitle = 'Recruiter Schedules — JEWJ Admin';
$adminHeading = 'Recruiter & Training Program Schedules';

$flash = '';
$flashType = 'success';
$allowedProgramTypes = ['Recruiter Program', '7-Day Dairy Training', 'GMP & HACCP Audit', 'DIMS Workshop'];
$allowedScheduleStatuses = ['open', 'closed', 'completed'];
$allowedAppStatuses = ['pending', 'reviewed', 'accepted', 'declined'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf()) {
        $flash = 'Security token mismatch.';
        $flashType = 'error';
    } else {
        $act = $_POST['act'] ?? '';

        if ($act === 'create') {
            $title    = trim($_POST['cohort_title'] ?? '');
            $type     = trim($_POST['program_type'] ?? 'Recruiter Program');
            $start    = trim($_POST['start_date'] ?? '');
            $end      = trim($_POST['end_date'] ?? '') ?: $start;
            $location = trim($_POST['location'] ?? '');
            $audience = trim($_POST['target_audience'] ?? '');
            $trainer  = trim($_POST['trainer_name'] ?? '');
            $fee      = trim($_POST['fee_tsh'] ?? 'Contact for Quote');
            $slots    = max(1, (int) ($_POST['slots_available'] ?? 30));
            $status   = trim($_POST['status'] ?? 'open');
            $desc     = trim($_POST['description'] ?? '');

            if (!in_array($type, $allowedProgramTypes, true)) {
                $type = 'Recruiter Program';
            }
            if (!in_array($status, $allowedScheduleStatuses, true)) {
                $status = 'open';
            }

            if ($title === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end) || $location === '' || $trainer === '' || $desc === '') {
                $flash = 'Please fill in all required program schedule fields with valid dates.';
                $flashType = 'error';
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO program_schedules
                     (cohort_title, program_type, start_date, end_date, location, target_audience, trainer_name, fee_tsh, slots_available, status, description)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->execute([$title, $type, $start, $end, $location, $audience, $trainer, $fee, $slots, $status, $desc]);
                $flash = 'Program schedule added successfully.';
            }
        } elseif ($act === 'status') {
            $id     = (int) ($_POST['id'] ?? 0);
            $status = trim($_POST['status'] ?? 'open');
            if ($id > 0 && in_array($status, $allowedScheduleStatuses, true)) {
                $pdo->prepare("UPDATE program_schedules SET status = ? WHERE id = ?")->execute([$status, $id]);
                $flash = 'Schedule status updated.';
            }
        } elseif ($act === 'app_status') {
            $id     = (int) ($_POST['id'] ?? 0);
            $status = trim($_POST['status'] ?? 'pending');
            if ($id > 0 && in_array($status, $allowedAppStatuses, true)) {
                $pdo->prepare("UPDATE program_applications SET status = ? WHERE id = ?")->execute([$status, $id]);
                $flash = 'Applicant status updated.';
            }
        } elseif ($act === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $pdo->prepare("DELETE FROM program_schedules WHERE id = ?")->execute([$id]);
                $flash = 'Program schedule deleted.';
            }
        }
    }
}

$schedules = $pdo ? $pdo->query(
    "SELECT ps.*, (SELECT COUNT(*) FROM program_applications pa WHERE pa.schedule_id = ps.id) AS app_count
     FROM program_schedules ps ORDER BY ps.start_date DESC"
)->fetchAll() : [];

$applications = $pdo ? $pdo->query(
    "SELECT pa.*, ps.cohort_title
     FROM program_applications pa
     JOIN program_schedules ps ON ps.id = pa.schedule_id
     ORDER BY pa.created_at DESC LIMIT 40"
)->fetchAll() : [];

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($flash): ?>
  <div class="alert alert-<?= $flashType === 'error' ? 'error' : 'success' ?>"><?= e($flash) ?></div>
<?php endif; ?>

<div class="grid-2" style="align-items:start; margin-bottom:2rem;">
  <div class="card">
    <h3>Add Recruiter / Training Schedule</h3>
    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="act" value="create">

      <div class="form-group">
        <label for="sTitle">Cohort / Program Title *</label>
        <input type="text" id="sTitle" name="cohort_title" class="form-control" required>
      </div>
      <div class="grid-2" style="gap:0.9rem;">
        <div class="form-group">
          <label for="sType">Program Type</label>
          <select id="sType" name="program_type" class="form-control">
            <option value="Recruiter Program">Recruiter Program</option>
            <option value="7-Day Dairy Training">7-Day Dairy Training</option>
            <option value="GMP & HACCP Audit">GMP &amp; HACCP Audit</option>
            <option value="DIMS Workshop">DIMS Workshop</option>
          </select>
        </div>
        <div class="form-group">
          <label for="sStatus">Status</label>
          <select id="sStatus" name="status" class="form-control">
            <option value="open">Open</option>
            <option value="closed">Closed</option>
            <option value="completed">Completed</option>
          </select>
        </div>
      </div>
      <div class="grid-2" style="gap:0.9rem;">
        <div class="form-group">
          <label for="sStart">Start Date *</label>
          <input type="date" id="sStart" name="start_date" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="sEnd">End Date *</label>
          <input type="date" id="sEnd" name="end_date" class="form-control" required>
        </div>
      </div>
      <div class="form-group">
        <label for="sLoc">Location *</label>
        <input type="text" id="sLoc" name="location" class="form-control" required>
      </div>
      <div class="form-group">
        <label for="sAud">Target Audience</label>
        <input type="text" id="sAud" name="target_audience" class="form-control" placeholder="e.g., Dairy graduates, cooperative operators">
      </div>
      <div class="grid-2" style="gap:0.9rem;">
        <div class="form-group">
          <label for="sTrainer">Lead Trainer(s) *</label>
          <input type="text" id="sTrainer" name="trainer_name" class="form-control" placeholder="e.g., Mr. Joash Kiyoya" required>
        </div>
        <div class="form-group">
          <label for="sSlots">Slots</label>
          <input type="number" id="sSlots" name="slots_available" class="form-control" value="30" min="1">
        </div>
      </div>
      <div class="form-group">
        <label for="sFee">Fee (TZS)</label>
        <input type="text" id="sFee" name="fee_tsh" class="form-control" value="TZS 250,000 per participant">
      </div>
      <div class="form-group">
        <label for="sDesc">Program Description *</label>
        <textarea id="sDesc" name="description" rows="3" class="form-control" required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Publish Schedule</button>
    </form>
  </div>

  <div class="card">
    <h3>Active &amp; Past Cohorts (<?= count($schedules) ?>)</h3>
    <?php if (!empty($schedules)): ?>
      <div class="table-wrap" style="margin-top:0.75rem;">
        <table>
          <thead>
            <tr>
              <th>Cohort</th>
              <th>Applicants</th>
              <th>Status</th>
              <th>Delete</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($schedules as $s): ?>
              <tr>
                <td>
                  <span class="badge"><?= e($s['program_type']) ?></span><br>
                  <strong><?= e($s['cohort_title']) ?></strong><br>
                  <small style="color:var(--text-muted);"><?= e(formatDateRange($s['start_date'], $s['end_date'])) ?></small>
                </td>
                <td><strong><?= (int) $s['app_count'] ?></strong> / <?= (int) $s['slots_available'] ?></td>
                <td>
                  <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="act" value="status">
                    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                    <select name="status" class="form-control" style="padding:0.35rem; font-size:0.82rem;" data-auto-submit>
                      <?php foreach (['open', 'closed', 'completed'] as $st): ?>
                        <option value="<?= $st ?>" <?= $s['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td>
                  <form method="POST" data-confirm="Delete this schedule?">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="act" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                    <button type="submit" class="btn btn-sm" style="background:#fee2e2; color:#991b1b;">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p style="color:var(--text-muted);">No schedules created yet.</p>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <h3>Recruiter &amp; Training Program Applications</h3>
  <?php if (!empty($applications)): ?>
    <div class="table-wrap" style="margin-top:0.75rem;">
      <table>
        <thead>
          <tr>
            <th>Applicant</th>
            <th>Cohort</th>
            <th>Role &amp; Experience</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($applications as $app): ?>
            <tr>
              <td>
                <strong><?= e($app['full_name']) ?></strong><br>
                <small><?= e($app['email']) ?> • <?= e($app['phone']) ?></small>
              </td>
              <td><?= e($app['cohort_title']) ?></td>
              <td>
                <?= e($app['role_applied'] ?: 'General Participant') ?><br>
                <small style="color:var(--text-muted);"><?= e($app['experience_level']) ?></small>
              </td>
              <td>
                <form method="POST">
                  <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                  <input type="hidden" name="act" value="app_status">
                  <input type="hidden" name="id" value="<?= (int) $app['id'] ?>">
                  <select name="status" class="form-control" style="padding:0.35rem; font-size:0.82rem;" data-auto-submit>
                    <?php foreach (['pending', 'reviewed', 'accepted', 'declined'] as $st): ?>
                      <option value="<?= $st ?>" <?= $app['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p style="color:var(--text-muted); margin-bottom:0;">No program applications submitted yet.</p>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
