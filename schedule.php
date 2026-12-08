<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Recruiter & Training Program Schedule — JEWJ Technical Consultants';
$schedules = [];

if ($pdo) {
    try {
        $schedules = $pdo->query(
            "SELECT ps.*,
                    (SELECT COUNT(*) FROM program_applications pa WHERE pa.schedule_id = ps.id) AS applicant_count
             FROM program_schedules ps
             ORDER BY FIELD(ps.status, 'open', 'closed', 'completed'), ps.start_date ASC"
        )->fetchAll();
    } catch (PDOException $e) {
        error_log($e->getMessage());
    }
}

$sevenDayTimetable = [
    'Day 1' => [
        'title' => 'Day 1: Introduction, Milking, and Milk Handling',
        'sessions' => [
            ['8:30 – 10:30 AM', 'Orientation & Icebreaker', 'Goals, introductions, daily expectations'],
            ['11:00 – 1:00 PM', 'Anatomy & Physiology (Lactogenesis)', 'How milk is formed, udder hygiene'],
            ['2:00 – 4:30 PM', 'Milking Techniques & Milk Filtration', 'Clean milking, filtration, handling & storage (GHP)'],
        ],
    ],
    'Day 2' => [
        'title' => 'Day 2: Milk Quality Testing & Hygiene',
        'sessions' => [
            ['8:30 – 10:30 AM', 'Milk Quality & Primary Testing', 'Alcohol test, lactometer, taste/smell checks'],
            ['11:00 – 1:00 PM', 'Dairy Microbiology Basics', 'Spoilage microbes, hygiene importance'],
            ['2:00 – 4:30 PM', 'Practical: Handling Milk at Cooling Center', 'Transport, record-keeping, storage temperature'],
        ],
    ],
    'Day 3' => [
        'title' => 'Day 3: Yogurt & Mtindi (Sour Milk) Production',
        'sessions' => [
            ['8:30 – 10:30 AM', 'Introduction to Fermented Products', 'Differences between yogurt & mtindi'],
            ['11:00 – 1:00 PM', 'Practical: Yogurt Production', 'Boiling, cooling, inoculation, incubation'],
            ['2:00 – 4:30 PM', 'Practical: Mtindi Production', 'Natural souring, traditional techniques, safety tips'],
        ],
    ],
    'Day 4' => [
        'title' => 'Day 4: Cheese Making Day',
        'sessions' => [
            ['8:30 – 10:30 AM', 'Cheese Theory', 'Types of cheese, principles, starter cultures'],
            ['11:00 – 1:00 PM', 'Practical: Cheese Production (Soft)', 'Curdling, whey removal, molding, salting'],
            ['2:00 – 4:30 PM', 'Practical: Cheese Pressing/Draining', 'Finishing soft cheese, hygiene, storage'],
        ],
    ],
    'Day 5' => [
        'title' => 'Day 5: Sanitation, Records & Stock Control',
        'sessions' => [
            ['8:30 – 10:30 AM', 'Plant Sanitation (CIP/COP)', 'Cleaning milk cans, rooms, tanks'],
            ['11:00 – 1:00 PM', 'Record-Keeping (Simple DIMS Tools)', 'Milk intake, production logs, sales records'],
            ['2:00 – 4:30 PM', 'Inventory & Stock Rotation', 'Opening stock, usage, wastage prevention'],
        ],
    ],
    'Day 6' => [
        'title' => 'Day 6: Packaging, Marketing & Business',
        'sessions' => [
            ['8:30 – 10:30 AM', 'Packaging & Labelling Basics', 'Hygiene, shelf life, branding labels'],
            ['11:00 – 1:00 PM', 'Sales & Marketing (Local Markets)', 'Setting price, identifying customers, storytelling'],
            ['2:00 – 4:30 PM', 'Practical: B2C & B2B Role Play', 'Selling to hotels, shops, families – simulations'],
        ],
    ],
    'Day 7' => [
        'title' => 'Day 7: Equipment, Maintenance & Graduation',
        'sessions' => [
            ['8:30 – 10:30 AM', 'Equipment Installation & Maintenance', 'Pasteurizers, fermentation tanks, thermometers'],
            ['11:00 – 1:00 PM', 'Evaluation & Participant Reflection', 'Group sharing, Q&A'],
            ['2:00 – 4:30 PM', 'Certification & Product Showcase', 'Participant cheese/yogurt tasting, closing remarks'],
        ],
    ],
];

$swahiliSchedule = [
    ['SIKU YA KWANZA', 'MODULI YA KWANZA: NADHARIA YA BIDHAA ZA MAZIWA', 'Wafugaji, Wasimamizi wa mashamba makubwa ya mifugo, Mashirika yasiyo ya kiserikali, Vikundi vya maendeleo, Wajasiriamali, Ushirika, Maafisa biashara & wadau wa maziwa', 'Session 1: Usajili & Utangulizi • Session 2: Nadharia ya bidhaa za maziwa'],
    ['SIKU YA PILI', 'MODULI YA PILI: USINDIKAJI WA YOGURT KWA VITENDO', 'Wadau wa maziwa, vikundi vya vijana, wanawake na wasindikaji wadogo', 'Kusindika yogurt kwa vitendo'],
    ['SIKU YA TATU', 'USINDIKAJI WA MTINDI', 'Wadau wa maziwa, vikundi vya vijana, wanawake na wasindikaji wadogo', 'Kusindika mtindi kwa vitendo'],
    ['SIKU YA NNE', 'USINDIKAJI WA JIBINI', 'Wadau wa maziwa, vikundi vya vijana, wanawake na wasindikaji wadogo', 'Kusindika jibini kwa vitendo'],
    ['SIKU YA TANO', 'UTENGENEZAJI WA ICE CREAM YA MAZIWA', 'Wadau wa maziwa na wajasiriamali wa bidhaa za maziwa', 'Kutengeneza ice cream kwa vitendo'],
    ['SIKU YA SITA', 'KUTEMBELEA VIWANDA VYA KUSINDIKA BIDHAA ZA MAZIWA', 'Washiriki wote wa mafunzo', 'Matembezi viwandani na mafunzo kwa vitendo'],
];

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1>Recruiter &amp; Training Program Schedule</h1>
    <p>Apply for upcoming JEWJ technical recruiter cohorts or explore our 7-Day Dairy Processing Training Timetable (English &amp; Swahili).</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Live Cohorts</span>
        <h2>Upcoming Recruiter &amp; Training Cohorts</h2>
        <p class="section-sub">Filter by program type and submit your application directly online.</p>
      </div>
    </div>

    <div class="filter-bar" data-filter-group=".schedule-card">
      <button class="filter-btn active" data-filter="all">All Programs</button>
      <button class="filter-btn" data-filter="Recruiter Program">Recruiter Program</button>
      <button class="filter-btn" data-filter="7-Day Dairy Training">7-Day Dairy Training</button>
      <button class="filter-btn" data-filter="DIMS Workshop">DIMS Workshop</button>
      <button class="filter-btn" data-filter="GMP & HACCP Audit">GMP &amp; HACCP Audit</button>
    </div>

    <?php if (!empty($schedules)): ?>
      <div class="grid-2">
        <?php foreach ($schedules as $sched): ?>
          <?php
            $statusBadge = $sched['status'] === 'open' ? 'badge-green' : ($sched['status'] === 'closed' ? 'badge-orange' : 'badge-gray');
          ?>
          <div class="card schedule-card" data-category="<?= e($sched['program_type']) ?>">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem; flex-wrap:wrap;">
              <span class="badge"><?= e($sched['program_type']) ?></span>
              <span class="badge <?= $statusBadge ?>"><?= strtoupper(e($sched['status'])) ?></span>
            </div>
            <h3 style="margin-top:0.8rem;"><?= e($sched['cohort_title']) ?></h3>
            <p><?= e($sched['description']) ?></p>

            <div style="font-size:0.89rem; color:var(--text-muted); margin-bottom:1.1rem; line-height:1.7;">
              <strong>Schedule:</strong> <?= e(formatDateRange($sched['start_date'], $sched['end_date'])) ?><br>
              <strong>Location:</strong> <?= e($sched['location']) ?><br>
              <strong>Target Audience:</strong> <?= e($sched['target_audience']) ?><br>
              <strong>Trainer(s):</strong> <?= e($sched['trainer_name']) ?><br>
              <strong>Fee:</strong> <?= e($sched['fee_tsh']) ?> &nbsp;|&nbsp;
              <strong>Slots:</strong> <?= (int) $sched['slots_available'] ?> (<?= (int) $sched['applicant_count'] ?> applied)
            </div>

            <?php if ($sched['status'] === 'open'): ?>
              <button class="btn btn-primary btn-sm"
                      data-apply-schedule="<?= (int) $sched['id'] ?>"
                      data-schedule-title="<?= e($sched['cohort_title']) ?>">
                Apply / Register Now
              </button>
            <?php else: ?>
              <button class="btn btn-outline-dark btn-sm" disabled>Applications <?= e(ucfirst($sched['status'])) ?></button>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="card">
        <p style="margin:0;">No program schedules found in the database yet. Import <code>database/schema.sql</code> or add cohorts from the <a href="admin/login.php" style="color:var(--jewj-blue); font-weight:600;">Admin Portal</a>.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Standard Curriculum</span>
        <h2>Seven-Day Dairy Processing Training Timetable</h2>
        <p class="section-sub">Yogurt, Mtindi (Sour Milk), Soft Cheese, CIP/COP Sanitation, DIMS Record-Keeping &amp; B2B Marketing.</p>
      </div>
    </div>

    <div data-day-tabs>
      <div class="day-tabs">
        <?php $i = 0; foreach ($sevenDayTimetable as $dayKey => $dayInfo): ?>
          <button class="day-tab <?= $i === 0 ? 'active' : '' ?>" data-day="<?= e($dayKey) ?>"><?= e($dayKey) ?></button>
        <?php $i++; endforeach; ?>
      </div>

      <?php $i = 0; foreach ($sevenDayTimetable as $dayKey => $dayInfo): ?>
        <div class="day-panel <?= $i === 0 ? 'active' : '' ?>" data-day="<?= e($dayKey) ?>">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th colspan="3" style="background:var(--jewj-navy); color:#fff;"><?= e($dayInfo['title']) ?></th>
                </tr>
                <tr>
                  <th style="width:180px;">Time</th>
                  <th style="width:280px;">Session</th>
                  <th>Content &amp; Practical Focus</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($dayInfo['sessions'] as $row): ?>
                  <tr>
                    <td><strong><?= e($row[0]) ?></strong></td>
                    <td><strong><?= e($row[1]) ?></strong></td>
                    <td><?= e($row[2]) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Mtaala wa Kiswahili</span>
        <h2>Ratiba ya Mafunzo ya Teknolojia ya Maziwa (JEWJ)</h2>
        <p class="section-sub">Maelekezo ya kujiunga: Jaza fomu au tuma maombi kupitia <strong>Training@jewjtechconsult.co.org</strong>. Malipo yanapokelewa kupitia Benki, M-Pesa, Mixx by Yas, Airtel Money, na HaloPesa.</p>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th style="width:150px;">Siku</th>
            <th style="width:280px;">Jina la Kozi / Moduli</th>
            <th>Walengwa</th>
            <th>Maelezo ya Vitendo</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($swahiliSchedule as $sw): ?>
            <tr>
              <td><strong><?= e($sw[0]) ?></strong></td>
              <td><strong><?= e($sw[1]) ?></strong></td>
              <td><?= e($sw[2]) ?></td>
              <td><?= e($sw[3]) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Program Application Modal -->
<div class="modal" id="applyModal" role="dialog" aria-modal="true" aria-labelledby="applyScheduleTitle">
  <div class="modal-box">
    <button class="modal-close" data-close-modal aria-label="Close">&times;</button>
    <span class="badge badge-orange">Program Application</span>
    <h3 id="applyScheduleTitle" style="margin:0.6rem 0 1rem;">Apply for Cohort</h3>

    <form action="api/submit.php" method="POST" data-ajax-form>
      <input type="hidden" name="action" value="program_apply">
      <input type="hidden" name="schedule_id" id="applyScheduleId" value="">
      <div class="form-msg" id="applyFormMsg"></div>

      <div class="form-group">
        <label for="appName">Full Name *</label>
        <input type="text" id="appName" name="full_name" class="form-control" required>
      </div>
      <div class="grid-2" style="gap:0.9rem;">
        <div class="form-group">
          <label for="appEmail">Email *</label>
          <input type="email" id="appEmail" name="email" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="appPhone">Phone / WhatsApp *</label>
          <input type="text" id="appPhone" name="phone" class="form-control" placeholder="+255 ..." required>
        </div>
      </div>
      <div class="grid-2" style="gap:0.9rem;">
        <div class="form-group">
          <label for="appOrg">Cooperative / Organization</label>
          <input type="text" id="appOrg" name="organization" class="form-control">
        </div>
        <div class="form-group">
          <label for="appRole">Role / Position Applied</label>
          <input type="text" id="appRole" name="role_applied" class="form-control" placeholder="e.g., Plant Operator / Trainee">
        </div>
      </div>
      <div class="form-group">
        <label for="appExp">Experience Level</label>
        <select id="appExp" name="experience_level" class="form-control">
          <option value="Beginner / Artisan">Beginner / Artisan</option>
          <option value="Intermediate Processor">Intermediate Processor</option>
          <option value="Plant Supervisor / Manager">Plant Supervisor / Manager</option>
          <option value="Graduate / Trainee">Graduate / Trainee</option>
        </select>
      </div>
      <div class="form-group">
        <label for="appNotes">Additional Notes</label>
        <textarea id="appNotes" name="notes" rows="2" class="form-control" placeholder="Preferred language (Swahili/English) or background..."></textarea>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Submit Application</button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
