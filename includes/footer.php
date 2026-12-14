<?php
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit('Forbidden');
}
?>
  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-col">
        <div class="footer-brand">
          <strong>JEWJ TECHNICAL CONSULTANTS LIMITED</strong>
          <p class="tagline">"Aspiring for Excellency"</p>
        </div>
        <p class="footer-about">
          Founded in 2009 by former Tanzania Dairies Limited (TDL) professionals. We specialize in dairy &amp; food processing plant design, equipment installation, commissioning, maintenance, and hands-on technical training across East Africa.
        </p>
        <p class="footer-reg">
          Reg No: 147784023 &nbsp;|&nbsp; TIN: 147-784-023 &nbsp;|&nbsp; VRN: 40041640O
        </p>
      </div>

      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">Company Profile &amp; Team</a></li>
          <li><a href="schedule.php">Recruiter &amp; Training Schedule</a></li>
          <li><a href="events.php">Event Management</a></li>
          <li><a href="updates.php">Updates &amp; Photo Gallery</a></li>
          <li><a href="admin/login.php">Admin Portal</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Dar es Salaam Office</h4>
        <ul class="footer-contact">
          <li>Mwalimu House, Fifth Floor – Wing B<br>Uhuru Road, P.O. Box 79244, Dar es Salaam</li>
          <li><strong>Tel:</strong> +255 678 211 344 / +255 742 211 344</li>
          <li><strong>Mobile:</strong> +255 784 800 425</li>
          <li><strong>Email:</strong> info@jewjconsultants.com<br>jewj2009@gmail.com</li>
          <li><strong>Training:</strong> Training@jewjtechconsult.co.org</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container footer-bottom-inner">
        <span>&copy; <?= date('Y') ?> JEWJ Technical Consultants Limited. All rights reserved.</span>
        <span>Dairy &amp; Food Processing Engineering • East Africa</span>
      </div>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
</body>
</html>
