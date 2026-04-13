<?php include 'includes/header.php'; ?>
<!-------------switch-firm.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
    <section class="swfirmx-section">

      <div class="swfirmx-head">
        <h2 class="swfirmx-title">Switch Firm</h2>
        <p class="swfirmx-subtitle">Select a firm to switch to</p>
      </div>

      <div class="swfirmx-grid">

        <div class="swfirmx-card swfirmx-card-active">
          <span class="swfirmx-check">✓</span>
          <div class="swfirmx-logo">💎</div>
          <h3 class="swfirmx-name">Shree Jewellers</h3>
          <p class="swfirmx-branch">Main Branch</p>
        </div>

        <div class="swfirmx-card">
          <span class="swfirmx-check">✓</span>
          <div class="swfirmx-logo">💎</div>
          <h3 class="swfirmx-name">Shree Jewellers</h3>
          <p class="swfirmx-branch">Connaught Place</p>
        </div>

        <div class="swfirmx-card">
          <span class="swfirmx-check">✓</span>
          <div class="swfirmx-logo">💎</div>
          <h3 class="swfirmx-name">Shree Jewellers</h3>
          <p class="swfirmx-branch">South Extension</p>
        </div>

        <div class="swfirmx-card">
          <span class="swfirmx-check">✓</span>
          <div class="swfirmx-logo">💎</div>
          <h3 class="swfirmx-name">Shree Jewellers</h3>
          <p class="swfirmx-branch">Karol Bagh</p>
        </div>

      </div>

    </section>
  </main>
</div>
<!---------------------switch-firm.php end---------------------->
<?php include 'includes/footer.php'; ?>
<script>
  loadCards();
</script>