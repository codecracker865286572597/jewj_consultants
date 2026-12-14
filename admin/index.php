<?php
require_once __DIR__ . '/auth.php';
requireAdminLogin();
$adminTitle = 'Admin Dashboard — JEWJ';
$adminHeading = 'Overview Dashboard';
require_once __DIR__ . '/includes/header.php';

$stats = [
    'updates' => 0,
    'photos' => 0,
    'events' => 0,
    'schedules' => 0,
    'rsvps' => 0,
    'applications' => 0,
    'inquiries' => 0,
];
$recentApps = [];
$recentInquiries = [];

if ($pdo) {
    $stats['updates'] = (int) $pdo->query("SELECT COUNT(*) FROM updates")->fetchColumn();
    $stats['photos'] = (int) $pdo->query("SELECT COUNT(*) FROM photos")->fetchColumn();
    $stats['events'] = (int) $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
    $stats['schedules'] = (int) $pdo->query("SELECT COUNT(*) FROM program_schedules")->fetchColumn();
    $stats['rsvps'] = (int) $pdo->query("SELECT COUNT(*) FROM event_registrations")->fetchColumn();
    $stats['applications'] = (int) $pdo->query("SELECT COUNT(*) FROM program_applications")->fetchColumn();
    $stats['inquiries'] = (int) $pdo->query("SELECT COUNT(*) FROM contact_inquiries")->fetchColumn();

    $recentApps = $pdo->query(
        "SELECT pa.*, ps.cohort_title
         FROM program_applications pa
         JOIN program_schedules ps ON ps.id = pa.schedule_id
         ORDER BY pa.created_at DESC LIMIT 5"
    )->fetchAll();

    $recentInquiries = $pdo->query(
        "SELECT * FROM contact_inquiries ORDER BY created_at DESC LIMIT 5"
    )->fetchAll();
}
?>

<div class="grid-4" style="margin-bottom:2rem;">
  <div class="card">
    <span class="badge">Updates</span>
    <h2 style="font-size:2rem; margin:0.6rem 0 0.2rem;"><?= $stats['updates'] ?></h2>
    <a href="updates.php" style="font-size:0.86rem; color:var(--jewj-blue-dark); font-weight:600;">Manage Updates &rarr;</a>
  </div>
  <div class="card">
    <span class="badge badge-green">Photos</span>
    <h2 style="font-size:2rem; margin:0.6rem 0 0.2rem;"><?= $stats['photos'] ?></h2>
    <a href="photos.php" style="font-size:0.86rem; color:var(--jewj-blue-dark); font-weight:600;">Upload Photos &rarr;</a>
  </div>
  <div class="card">
    <span class="badge badge-orange">Events / RSVPs</span>
    <h2 style="font-size:2rem; margin:0.6rem 0 0.2rem;"><?= $stats['events'] ?> <small style="font-size:0.9rem; color:var(--text-muted);">(<?= $stats['rsvps'] ?> RSVPs)</small></h2>
    <a href="events.php" style="font-size:0.86rem; color:var(--jewj-blue-dark); font-weight:600;">Manage Events &rarr;</a>
  </div>
  <div class="card">
    <span class="badge">Program Cohorts</span>
    <h2 style="font-size:2rem; margin:0.6rem 0 0.2rem;"><?= $stats['schedules'] ?> <small style="font-size:0.9rem; color:var(--text-muted);">(<?= $stats['applications'] ?> apps)</small></h2>
    <a href="schedules.php" style="font-size:0.86rem; color:var(--jewj-blue-dark); font-weight:600;">Manage Schedules &rarr;</a>
  </div>
</div>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3>Recent Program / Recruiter Applications</h3>
    <?php if (!empty($recentApps)): ?>
      <div class="table-wrap" style="margin-top:0.8rem;">
        <table>
          <thead>
            <tr>
              <th>Applicant</th>
              <th>Cohort</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentApps as $app): ?>
              <tr>
                <td>
                  <strong><?= e($app['full_name']) ?></strong><br>
                  <small style="color:var(--text-muted);"><?= e($app['phone']) ?></small>
                </td>
                <td><?= e($app['cohort_title']) ?></td>
                <td><span class="badge"><?= e(ucfirst($app['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p style="color:var(--text-muted); margin-bottom:0;">No program applications yet.</p>
    <?php endif; ?>
  </div>

  <div class="card">
    <h3>Recent Contact Inquiries (<?= $stats['inquiries'] ?>)</h3>
    <?php if (!empty($recentInquiries)): ?>
      <div class="table-wrap" style="margin-top:0.8rem;">
        <table>
          <thead>
            <tr>
              <th>From</th>
              <th>Subject</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentInquiries as $inq): ?>
              <tr>
                <td>
                  <strong><?= e($inq['full_name']) ?></strong><br>
                  <small style="color:var(--text-muted);"><?= e($inq['email']) ?></small>
                </td>
                <td><?= e($inq['subject']) ?></td>
                <td><small><?= e(formatDate($inq['created_at'])) ?></small></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p style="color:var(--text-muted); margin-bottom:0;">No contact inquiries yet.</p>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
