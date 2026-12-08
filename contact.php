<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Contact Us — JEWJ Technical Consultants Limited';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <h1>Contact JEWJ Technical Consultants</h1>
    <p>Reach out for factory commissioning, equipment supply, machinery maintenance, or training &amp; recruiter program inquiries.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div class="card">
      <span class="badge">Head Office</span>
      <h2 style="margin-top:0.75rem;">Dar es Salaam, Tanzania</h2>
      <p>
        <strong>JEWJ Technical Consultants Limited</strong><br>
        Mwalimu House, Fifth Floor – Wing B, Uhuru Road<br>
        P.O. Box 79244, Dar es Salaam, Tanzania
      </p>
      <p>
        <strong>Telephone:</strong> +255 678 211 344 / +255 742 211 344<br>
        <strong>Mobile:</strong> +255 784 800 425<br>
        <strong>Email:</strong> info@jewjconsultants.com | jewj2009@gmail.com<br>
        <strong>Training Registration:</strong> Training@jewjtechconsult.co.org<br>
        <strong>Website:</strong> www.jewjconsultants.com
      </p>
      <hr style="border:none; border-top:1px solid var(--border); margin:1.2rem 0;">
      <p style="font-size:0.88rem; color:var(--text-muted); margin-bottom:0;">
        <strong>Company Registration:</strong> 147784023<br>
        <strong>TIN:</strong> 147-784-023 &nbsp;|&nbsp; <strong>VRN:</strong> 40041640O
      </p>
    </div>

    <div class="card">
      <span class="badge badge-orange">Send a Message</span>
      <h2 style="margin-top:0.75rem;">Consultancy &amp; Training Inquiry</h2>
      <form action="api/submit.php" method="POST" data-ajax-form>
        <input type="hidden" name="action" value="contact_inquiry">
        <div class="form-msg"></div>

        <div class="form-group">
          <label for="cName">Full Name *</label>
          <input type="text" id="cName" name="full_name" class="form-control" required>
        </div>
        <div class="grid-2" style="gap:1rem;">
          <div class="form-group">
            <label for="cEmail">Email Address *</label>
            <input type="email" id="cEmail" name="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label for="cPhone">Phone Number</label>
            <input type="text" id="cPhone" name="phone" class="form-control" placeholder="+255 ...">
          </div>
        </div>
        <div class="form-group">
          <label for="cSubject">Subject *</label>
          <input type="text" id="cSubject" name="subject" class="form-control" placeholder="e.g., Dairy Plant Installation / Training Inquiry" required>
        </div>
        <div class="form-group">
          <label for="cMessage">Message *</label>
          <textarea id="cMessage" name="message" rows="4" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Inquiry</button>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
