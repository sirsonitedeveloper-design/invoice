<?php include 'includes/slider.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="page-container">
    <?php include 'includes/navbar.php'; ?>

  <!-- HEADER -->
  <div class="page-header">
    <div class="header-left">
      <div class="icon-box"> <img src="assets/images/icons/ston.svg" alt="icon">
  </div>
      <div>
        <h2>Add New Stone</h2>
        <!-- <p>Fill in the details to create a new packet</p> -->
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
        <label>Stone Name  <span>*</span></label>
        <input type="text" placeholder="e.g., Diamond, Ruby, Emerald">
      </div>

      <div class="field">
        <label>Stone Type  <span>*</span></label>
        <input type="text">
      </div>
    </div>

    <div class="field">
      <label>Description <span>*</span></label>
      <textarea placeholder="e.g., Natural diamond stones"></textarea>
    </div>

    <div class="grid-2">
      <div class="field">
        <label>Origin  <span>*</span></label>
        <input type="text" placeholder="e.g., South Africa, Myanmar">
      </div>

      <div class="field">
        <label>Common Uses  <span>*</span></label>
        <input type="text" placeholder="e.g., Rings, pendants, jewelry">
      </div>
    </div>

    <!-- METAL -->
    <p class="section-title">Physical Properties</p>

    <div class="grid-2">
        
      <div class="field"> 
        <label>Hardness (Mohs Scale) <span>*</span></label>
        <input type="text" placeholder="e.g., 10 (Mohs)">
      </div>

      <div class="field">
        <label>Specific Gravity  <span>*</span></label>
        <input type="text" placeholder="e.g., 3.52">
      </div>
    </div>

     <!-- <p class="section-title">Refractive Index </p> -->

    <div class="field">
      <label>Refractive Index <span>*</span></label>
      <input type="text" placeholder="e.g., 2.42 or 1.76-1.77">
    </div>
<!-- 
    <div class="field">
      <label>Additional Notes</label>
      <textarea placeholder="Enter notes"></textarea>
    </div> -->

    <!-- LOCATION -->
    <p class="section-title">Commercial Information</p>

    <div class="field">
      <label>Price Per Carat <span>*</span></label>
      <input type="text" placeholder="e.g., ₹3,00,000 - ₹10,00,000">
    </div>

    <div class="field">
      <label>Additional Notes</label>
      <textarea placeholder="Enter notes"></textarea>
    </div>

    <!-- FOOTER -->
    <div class="form-footer">
      <button type="button" class="btn cancel" onclick="window.location.href='stons.php'">Cancel</button>

        

      <button type="submit" class="btn primary">Add stone</button>
    </div>

  </form>
</div>

<script src="assets/js/script.js"></script>