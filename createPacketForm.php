<?php include 'includes/slider.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="page-container">
    <?php include 'includes/navbar.php'; ?>

  <!-- HEADER -->
  <div class="page-header">
    <div class="header-left">
      <div class="icon-box">📦</div>
      <div>
        <h2>Create New Packet</h2>
        <p>Fill in the details to create a new packet</p>
      </div>
    </div>

    <!-- <div class="close-btn" onclick="goBack()">✖</div> -->
  </div>

  <!-- FORM -->
  <form class="form">

    <!-- BASIC -->
    <p class="section-title">Basic Information</p>

    <div class="grid-2">
      <div class="field">
        <label>Packet ID <span>*</span></label>
        <input type="text" placeholder="e.g., PKT-001">
      </div>

      <div class="field">
        <label>Category <span>*</span></label>
        <input type="text">
      </div>
    </div>

    <div class="field">
      <label>Description <span>*</span></label>
      <textarea placeholder="Enter packet description"></textarea>
    </div>

    <div class="grid-2">
      <div class="field">
        <label>Items Count <span>*</span></label>
        <input type="number" placeholder="0">
      </div>

      <div class="field">
        <label>Status <span>*</span></label>
        <input type="text">
      </div>
    </div>

    <!-- METAL -->
    <p class="section-title">Metal & Weight Details</p>

    <div class="grid-2">
      <div class="field">
        <label>Metal Type <span>*</span></label>
        <input type="text">
      </div>

      <div class="field">
        <label>Purity <span>*</span></label>
        <input type="text" placeholder="22K, 18K, 925">
      </div>
    </div>

    <div class="grid-2">
      <div class="field">
        <label>Total Weight <span>*</span></label>
        <input type="text" placeholder="125.4g">
      </div>

      <div class="field">
        <label>Estimated Value <span>*</span></label>
        <input type="text" placeholder="₹8,45,000">
      </div>
    </div>

    <!-- LOCATION -->
    <p class="section-title">Location & Notes</p>

    <div class="field">
      <label>Storage Location <span>*</span></label>
      <input type="text" placeholder="Warehouse A - Shelf 12">
    </div>

    <div class="field">
      <label>Additional Notes</label>
      <textarea placeholder="Enter notes"></textarea>
    </div>

    <!-- FOOTER -->
    <div class="form-footer">
      <button type="button" class="btn cancel" onclick="goBack()">Cancel</button>
      <button type="submit" class="btn primary">Create Packet</button>
    </div>

  </form>
</div>

<script src="assets/js/script.js">

</script>