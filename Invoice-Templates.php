
<?php include 'includes/header.php'; ?>


<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">

    <?php include 'includes/main.php'; ?>


<section class="custdash-wrapper">

  <div class="custdash-container-full">

    <!-- HEADER -->
    <div class="custdash-topbar">
      <div>
        <h2 class="custdash-heading">Invoice Templates</h2>
        <p class="custdash-subtext">Choose and customize your invoice templates</p>
      </div>
    </div>

    <!-- GRID -->
    <div class="custdash-template-grid">

      <!-- CARD ACTIVE -->
      <div class="custdash-template-card ">

        <div class="custdash-template-preview">
          📄
          <span class="custdash-check">✔</span>
        </div>

        <h4>Classic Template</h4>
        <p>Traditional invoice design</p>

        <div class="custdash-template-actions">
          <button class="btn-primary">Active</button>
          <button class="btn-light">Preview</button>
        </div>

      </div>

      <!-- CARD -->
      <div class="custdash-template-card">


   <div class="custdash-template-preview">
  <iframe src="template1.php"></iframe>
</div>
        <!-- <div class="custdash-template-preview">📄</div> -->
   <span class="custdash-check">✔</span>
        <h4>Modern Template</h4>
        <p>Contemporary invoice layout</p>

        <div class="custdash-template-actions">
          <button class="btn-primary">Use Template</button>
          <button class="btn-light">Preview</button>
        </div>

      </div>

      <!-- CARD -->
      <div class="custdash-template-card">

        <div class="custdash-template-preview">📄</div>
   <span class="custdash-check">✔</span>
        <h4>Minimal Template</h4>
        <p>Clean and simple design</p>

        <div class="custdash-template-actions">
          <button class="btn-primary">Use Template</button>
          <button class="btn-light">Preview</button>
        </div>

      </div>

      <!-- CARD -->
      <div class="custdash-template-card">

        <div class="custdash-template-preview">📄</div>
   <span class="custdash-check">✔</span>
        <h4>Premium Template</h4>
        <p>Luxury invoice design</p>

        <div class="custdash-template-actions">
          <button class="btn-primary">Use Template</button>
          <button class="btn-light">Preview</button>
        </div>

      </div>

    </div>

  </div>
</section>
    </div>
<?php include 'includes/footer.php'; ?>