<?php
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit('Forbidden');
}
?>
    </main>
  </div>
  <script src="../assets/js/main.js"></script>
</body>
</html>
