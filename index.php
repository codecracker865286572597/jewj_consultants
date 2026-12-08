<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'JEWJ Technical Consultants Limited — Aspiring for Excellency';
$latestUpdates = [];
$upcomingEvents = [];
$upcomingPrograms = [];

if ($pdo) {
    try {
        $latestUpdates = $pdo->query(
            "SELECT * FROM updates WHERE is_published = 1 ORDER BY created_at DESC LIMIT 3"
        )->fetchAll();

        $upcomingEvents = $pdo->query(
            "SELECT * FROM events WHERE status IN ('upcoming', 'ongoing') ORDER BY event_date ASC LIMIT 3"
        )->fetchAll();

        $upcomingPrograms = $pdo->query(
            "SELECT * FROM program_schedules WHERE status = 'open' ORDER BY start_date ASC LIMIT 2"
        )->fetchAll();
    } catch (PDOException $e) {
        error_log($e->getMessage());
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="hero-badge">Founded 2009 • Former Tanzania Dairies Limited (TDL) Experts</span>
      <h1>Engineering &amp; Technical Excellence for <span>Dairy &amp; Food Processing</span></h1>
      <p>
        JEWJ Technical Consultants Limited is a registered Tanzanian engineering consultancy (Reg. No. 147784023) specializing in factory establishment, equipment installation, machinery maintenance, and hands-on technical &amp; recruiter training across East Africa.
      </p>
      <div class="hero-actions">
        <a href="schedule.php" class="btn btn-primary">View Program Schedule</a>
        <a href="events.php" class="btn btn-outline">Upcoming Events</a>
        <a href="about.php" class="btn btn-outline">Company Profile</a>
      </div>
    </div>

    <div class="hero-card">
      <h3>JEWJ Track Record at a Glance</h3>
      <div class="hero-stats">
        <div class="stat-box">
          <strong>2009</strong>
          <span>Year Established in Dar es Salaam</span>
        </div>
        <div class="stat-box">
          <strong>14+</strong>
          <span>Major Plants &amp; Centres Commissioned</span>
        </div>
        <div class="stat-box">
          <strong>3</strong>
          <span>Countries: Tanzania, Rwanda &amp; Burundi</span>
        </div>
        <div class="stat-box">
          <strong>30+ yrs</strong>
          <span>Senior Dairy Plant Leadership</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Core Mandate</span>
        <h2>Our Four Founding Objectives</h2>
        <p class="section-sub">Delivering end-to-end technical solutions from factory construction to operator certification.</p>
      </div>
      <a href="about.php" class="btn btn-outline-dark">Explore Our 7-Step Methodology</a>
    </div>

    <div class="grid-4">
      <div class="card">
        <div class="obj-num">01</div>
        <h3>Equipment Import &amp; Commissioning</h3>
        <p>Importing, installing, and commissioning dairy and food processing equipment with varying capacities tailored to plant requirements.</p>
      </div>
      <div class="card">
        <div class="obj-num">02</div>
        <h3>Factory Establishment</h3>
        <p>Overseeing complete factory establishment from civil construction and layout design through equipment installation and commissioning.</p>
      </div>
      <div class="card">
        <div class="obj-num">03</div>
        <h3>Workforce &amp; Recruiter Training</h3>
        <p>Training employees across all production roles—from plant management and DIMS record-keeping to hands-on machine operation.</p>
      </div>
      <div class="card">
        <div class="obj-num">04</div>
        <h3>Machinery Repair &amp; Maintenance</h3>
        <p>Repairing faulty machinery and providing preventive &amp; corrective maintenance to keep processing lines operating efficiently.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Recruiter &amp; Training Programs</span>
        <h2>Open Program Schedules</h2>
        <p class="section-sub">Join our upcoming 7-day dairy processing clinics (Yogurt, Mtindi &amp; Cheese) or technical recruiter cohorts.</p>
      </div>
      <a href="schedule.php" class="btn btn-secondary">Full Schedule &amp; 7-Day Timetable</a>
    </div>

    <div class="grid-2">
      <?php if (!empty($upcomingPrograms)): ?>
        <?php foreach ($upcomingPrograms as $prog): ?>
          <div class="card">
            <span class="badge badge-orange"><?= e($prog['program_type']) ?></span>
            <h3 style="margin-top:0.75rem;"><?= e($prog['cohort_title']) ?></h3>
            <p><?= e($prog['description']) ?></p>
            <p style="font-size:0.88rem; color:var(--text-muted); margin-bottom:1rem;">
              <strong>Dates:</strong> <?= e(formatDateRange($prog['start_date'], $prog['end_date'])) ?><br>
              <strong>Location:</strong> <?= e($prog['location']) ?><br>
              <strong>Lead Trainer:</strong> <?= e($prog['trainer_name']) ?>
            </p>
            <a href="schedule.php" class="btn btn-primary btn-sm">Apply / View Details</a>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="card">
          <span class="badge badge-orange">7-Day Dairy Training</span>
          <h3 style="margin-top:0.75rem;">Yogurt, Mtindi &amp; Soft Cheese Practical Clinic</h3>
          <p>Participatory Do-and-Learn training covering milk quality testing, fermentation, soft cheese production, CIP/COP sanitation, DIMS records, and B2B marketing.</p>
          <a href="schedule.php" class="btn btn-primary btn-sm">View Full 7-Day Timetable</a>
        </div>
        <div class="card">
          <span class="badge">Recruiter Program</span>
          <h3 style="margin-top:0.75rem;">Dairy Plant Operators &amp; QA Recruiter Cohort</h3>
          <p>Preparing dairy technicians, cooperative members, and graduates for plant operations, pasteurizer handling, and GMP/HACCP compliance.</p>
          <a href="schedule.php" class="btn btn-secondary btn-sm">Explore Recruiter Schedule</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Events &amp; Clinics</span>
        <h2>Upcoming Events</h2>
      </div>
      <a href="events.php" class="btn btn-outline-dark">All Events &amp; RSVP</a>
    </div>

    <div class="grid-3">
      <?php if (!empty($upcomingEvents)): ?>
        <?php foreach ($upcomingEvents as $ev): ?>
          <div class="card">
            <?php if (!empty($ev['image_path'])): ?>
              <div class="card-media"><img src="<?= e($ev['image_path']) ?>" alt="<?= e($ev['title']) ?>"></div>
            <?php endif; ?>
            <span class="badge"><?= e($ev['event_type']) ?></span>
            <h3 style="margin-top:0.7rem;"><?= e($ev['title']) ?></h3>
            <p style="font-size:0.88rem; color:var(--text-muted);">
              <strong>Date:</strong> <?= e(formatDateRange($ev['event_date'], $ev['end_date'])) ?><br>
              <strong>Time:</strong> <?= e($ev['event_time']) ?><br>
              <strong>Venue:</strong> <?= e($ev['location']) ?>
            </p>
            <p><?= e(mb_strimwidth($ev['description'], 0, 125, '...')) ?></p>
            <a href="events.php" class="btn btn-secondary btn-sm">Register / RSVP</a>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="card">
          <span class="badge">Training Clinic</span>
          <h3 style="margin-top:0.7rem;">Dairy Processing &amp; Value Addition Clinic</h3>
          <p>Hands-on 7-day practical clinic in Dar es Salaam. Visit the Events page to register.</p>
          <a href="events.php" class="btn btn-secondary btn-sm">Go to Events</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Field Dispatches</span>
        <h2>Latest Company Updates</h2>
      </div>
      <a href="updates.php" class="btn btn-outline-dark">Updates &amp; Photo Gallery</a>
    </div>

    <div class="grid-3">
      <?php if (!empty($latestUpdates)): ?>
        <?php foreach ($latestUpdates as $upd): ?>
          <article class="card">
            <?php if (!empty($upd['image_path'])): ?>
              <div class="card-media"><img src="<?= e($upd['image_path']) ?>" alt="<?= e($upd['title']) ?>"></div>
            <?php endif; ?>
            <span class="badge badge-green"><?= e($upd['category']) ?></span>
            <h3 style="margin-top:0.7rem;"><?= e($upd['title']) ?></h3>
            <p><?= e($upd['summary']) ?></p>
            <small style="color:var(--text-muted);">Published <?= e(formatDate($upd['created_at'])) ?></small>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <article class="card">
          <span class="badge badge-green">Project Update</span>
          <h3 style="margin-top:0.7rem;">CHAWAKIM Cooperative Dairy Expansion</h3>
          <p>Completed installation of a 1,000 L/hr homogeniser, 5,000L cooling tank, plate pasteuriser, and automatic cup filler at Kiluvya, Kisarawe.</p>
        </article>
        <article class="card">
          <span class="badge badge-green">News</span>
          <h3 style="margin-top:0.7rem;">East Africa Dairy Installations</h3>
          <p>Commissioned 1,000 L/hr processing plants in Musanze and Kigali (Rwanda) and cold-room cheese units in Kiryama (Burundi).</p>
        </article>
        <article class="card">
          <span class="badge badge-green">Training</span>
          <h3 style="margin-top:0.7rem;">DIMS &amp; HACCP Compliance Rollout</h3>
          <p>Equipping cooperatives with Dairy Information Management Systems (DIMS) for batch traceability and food safety.</p>
        </article>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
