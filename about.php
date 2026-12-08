<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'About & Projects — JEWJ Technical Consultants Limited';
require_once __DIR__ . '/includes/header.php';

$projects = [
    ['1', 'Shambani Milk Limited – Morogoro', 'Tanzania', '1. Supervised installation of an in-house 1,000 L/hr milk-processing plant. 2. Trained employees on equipment operation. 3. Production management consultancy.'],
    ['2', 'Profate Investment Limited', 'Tanzania', '1. Installed an in-house 1,000 L/hr milk-processing plant. 2. Trained employees. 3. Supervised acquisition of a 3,000-litre milk transportation tanker.'],
    ['3', 'Kingorwila Milk Products Industry', 'Tanzania', '1. Supervised construction to meet industry standards. 2. Imported & installed a 1,500 L/day milk-processing plant. 3. Trained staff & commissioned the plant.'],
    ['4', 'Heifer Project International (TMPP & TI3P)', 'Tanzania', '1. Tanzania Milk Processing Project (TMPP) baseline studies & advice in Tanga, Kilimanjaro, Rungwe, Arusha, Morogoro, Kondiki & Shambani. 2. Installed cooling tank at Mzenga, Kisarawe. 3. TI3P consultancy.'],
    ['5', 'Alpha Dairy – Musanze', 'Rwanda', 'Installed a 1,000 litres/hour dairy processing plant in collaboration with ANTE Tanzania.'],
    ['6', 'Masaka Creameries – Kigali', 'Rwanda', 'Installed a 1,000 litres/hour dairy processing plant in collaboration with ANTE Tanzania.'],
    ['7', 'Kiryama Dairy Project', 'Burundi', '1. Installation of cheese vat. 2. Installation of a cold-room condensing unit for milk storage.'],
    ['8', 'Dodoma Halisi', 'Tanzania', '1. Installed a 150 litres/hour processing plant. 2. Trained employees in milk processing and equipment operation.'],
    ['9', 'Ministry of Livestock & Fisheries – Kitulo', 'Tanzania', 'Supplied and installed a 3,000-litre milk-cooling and preservation tank at Kitulo Livestock Multiplication Unit.'],
    ['10', 'Balaki Sisters – Mara (Mipango College Mwanza)', 'Tanzania', '1. Supplied and installed a 300-litre milk-pasteurisation tank. 2. Trained employees to operate the tank.'],
    ['11', 'Chuo cha Maendeleo ya Wananchi Tango – Manyara', 'Tanzania', 'Supplied and installed a yoghurt-production line: 100L milk pasteurization tank, yoghurt bottle filling machine, and pouch sealing machine.'],
    ['12', 'Mapambano Cooperative – Mlandizi, Pwani', 'Tanzania', 'Supplied and installed a 1,000-litre milk-cooling tank.'],
    ['13', 'CHAWAKIM Cooperative Dairy – Kiluvya, Kisarawe', 'Tanzania', 'Factory expansion: 1,000 L/hr homogeniser, 5,000L cooling & storage tank, 1,000 L/hr plate pasteuriser, 1,000L semi-auto CIP unit, automatic cup filler (1,200 cups/hr), and air compressor with refrigerated drier (300 L/min).'],
    ['14', 'Manow Company (Faraja Drinking Water) – Visiga Madafu', 'Tanzania', '1. Supervised factory building construction. 2. Assisted installation of a 4,000 L/hr drinking-water bottling plant. 3. Trained operators.'],
];

$team = [
    ['Mr. Joash Kiyoya', 'Director, Technical & Dairy Plant Supervisor', '30+ years in dairy technology, plant supervision, and equipment commissioning.'],
    ['Mr. William', 'IT & Marketing Specialist', 'Expert in Dairy Information Management Systems (DIMS) and dairy go-to-market strategies.'],
    ['Mr. Bula', 'Training & Quality Specialist', 'HACCP & GMP compliance trainer with extensive hands-on dairy industry experience.'],
    ['Mr. Ladislaus', 'Processor & Trainer', 'Skilled in dairy processing, product development (yogurt, mtindi, cheese), and factory operations.'],
    ['Mr. Abrahman', 'Value Chain Analyst & Quality Auditor', 'Certified in value chain analysis and quality assurance audits (Netherlands-trained).'],
];
?>

<section class="page-banner">
  <div class="container">
    <h1>Company Profile, Methodology &amp; Track Record</h1>
    <p>Founded in 2009 in Dar es Salaam by former Tanzania Dairies Limited (TDL) professionals — "Aspiring for Excellency".</p>
  </div>
</section>

<section class="section section-alt">
  <div class="container grid-2" style="align-items:start;">
    <div class="card">
      <span class="badge">Who We Are</span>
      <h2 style="margin-top:0.75rem;">JEWJ Technical Consultants Limited</h2>
      <p>
        JEWJ Technical Consultants Limited is registered in Tanzania (Registration No. <strong>147784023</strong>, TIN <strong>147-784-023</strong>, VRN <strong>40041640O</strong>) and headquartered at Mwalimu House, Fifth Floor – Wing B, Uhuru Road, Dar es Salaam.
      </p>
      <p>
        Established in 2009 as a partnership bringing together experienced former employees of Tanzania Dairies Limited (TDL) and food-processing specialists, JEWJ supports factories, cooperatives, and SMEs across Tanzania, Rwanda, and Burundi.
      </p>
    </div>

    <div class="card">
      <span class="badge badge-orange">Approach &amp; Methodology</span>
      <h2 style="margin-top:0.75rem;">7-Activity Integrated Delivery</h2>
      <ul style="padding-left:1.15rem; margin-bottom:0;">
        <li><strong>Activity 1:</strong> Technical Gap Assessment &amp; Market Diagnostics</li>
        <li><strong>Activity 2:</strong> Customized Swahili &amp; English Training Content (GMP/SOPs)</li>
        <li><strong>Activity 3:</strong> Intensive 7-Day Practical Clinic (Theory + Do-and-Learn)</li>
        <li><strong>Activity 4:</strong> Product Diversification &amp; Go-To-Market (GTM) Strategy</li>
        <li><strong>Activity 5:</strong> Operational Efficiency Coaching &amp; Loss Reduction</li>
        <li><strong>Activity 6:</strong> Record-Keeping Using Dairy Information Management Systems (DIMS)</li>
        <li><strong>Activity 7:</strong> Effluent Disposal &amp; Environmental Management</li>
      </ul>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Our Experts</span>
        <h2>Proposed Technical &amp; Training Team</h2>
      </div>
    </div>
    <div class="grid-3">
      <?php foreach ($team as $member): ?>
        <div class="card">
          <span class="badge"><?= e($member[1]) ?></span>
          <h3 style="margin-top:0.75rem;"><?= e($member[0]) ?></h3>
          <p style="margin-bottom:0;"><?= e($member[2]) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <div>
        <span class="eyebrow">Portfolio</span>
        <h2>14 Documented Plants &amp; Consultancy Projects</h2>
        <p class="section-sub">Proven installations across milk collection centres, small/medium plants, and large-scale facilities.</p>
      </div>
    </div>

    <div class="filter-bar" data-filter-group=".project-row">
      <button class="filter-btn active" data-filter="all">All Countries (14)</button>
      <button class="filter-btn" data-filter="Tanzania">Tanzania (11)</button>
      <button class="filter-btn" data-filter="Rwanda">Rwanda (2)</button>
      <button class="filter-btn" data-filter="Burundi">Burundi (1)</button>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th style="width:60px;">S/No</th>
            <th style="width:280px;">Client / Place</th>
            <th style="width:110px;">Country</th>
            <th>Jobs Done &amp; Technical Scope</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($projects as $proj): ?>
            <tr class="project-row" data-category="<?= e($proj[2]) ?>">
              <td><strong><?= e($proj[0]) ?></strong></td>
              <td><strong><?= e($proj[1]) ?></strong></td>
              <td><span class="badge"><?= e($proj[2]) ?></span></td>
              <td><?= e($proj[3]) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
