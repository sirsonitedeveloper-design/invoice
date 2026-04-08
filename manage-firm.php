<?php include 'includes/header.php'; ?>
<!-------------manage-firm.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
     <div class="managefirm-content">
      <div class="managefirm-head">
        <div>
          <h1 class="managefirm-title">Manage Firms</h1>
          <p class="managefirm-subtitle">Manage your firm locations and branches</p>
        </div>

        <!-- fkt URL -->
        <a href="edit-firm.php" class="managefirm-create-btn">
          <svg viewBox="0 0 24 24">
            <path d="M12 5v14"></path>
            <path d="M5 12h14"></path>
          </svg>
          Create New Firm
        </a>
      </div>

      <div class="managefirm-grid" id="managefirmGrid"></div>
    </div>
  </main>
</div>
<!---------------------manage-firm.php---------------------->
<?php include 'includes/footer.php'; ?>