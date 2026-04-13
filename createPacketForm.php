<?php include 'includes/header.php'; ?>

<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>
  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>


    <section class="customerform-page-section">
      <div class="customerform-page-wrap">

        <div class="customerform-page-card">
          <div class="customerform-page-head">
            <div class="customerform-page-head-left">
              <div class="customerform-page-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M5.0013 2.5H15.0013L18.3346 7.5L10.0013 18.3333L1.66797 7.5L5.0013 2.5Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M9.16797 2.5L6.66797 7.5L10.0013 18.3333L13.3346 7.5L10.8346 2.5" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M1.66797 7.5H18.3346" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

              </div>
              <h2 class="customerform-page-title">Create New Packet</h2>


            </div>
            <p>Fill in the details to create a new packet</p>
          </div>
          <!-- FORM -->
          <form class="customerform-main-form">

            <!-- BASIC -->
            <div class="customerform-form-block">
              <p class="section-title customerform-block-title">Basic Information</p>

              <div class="grid-2 customerform-field-row">
                <div class="field customerform-field-col">
                  <label class="customerform-label">Packet ID <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="e.g., PKT-001">
                </div>

                <div class="field customerform-field-col">
                  <label class="customerform-label">Category <span>*</span></label>
                  <input type="text" class="customerform-input">
                </div>
              </div>

              <div class="field customerform-field-col">

                <label class="customerform-label">Description <span>*</span></label>
                <textarea class="customerform-input" placeholder="Enter packet description"></textarea>
              </div>

              <div class="grid-2 customerform-field-row">
                <div class="field customerform-field-col">
                  <label class="customerform-label">Items Count <span>*</span></label>
                  <input type="number" class="customerform-input" placeholder="0">
                </div>

                <div class="field customerform-field-col">
                  <label class="customerform-label">Status <span>*</span></label>
                  <input type="text" class="customerform-input">
                </div>
              </div>

              <!-- METAL -->
              <p class="section-title customerform-block-title">Metal & Weight Details</p>

              <div class="grid-2 customerform-field-row">
                <div class="field customerform-field-col">
                  <label class="customerform-label">Metal Type <span>*</span></label>
                  <input type="text" class="customerform-input">
                </div>

                <div class="field customerform-field-col">
                  <label class="customerform-label">Purity <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="22K, 18K, 925">
                </div>
              </div>

              <div class="grid-2 customerform-field-row">
                <div class="field customerform-field-col">
                  <label class="customerform-label">Total Weight <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="125.4g">
                </div>

                <div class="field customerform-field-col">
                  <label class="customerform-label">Estimated Value <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="₹8,45,000">
                </div>
              </div>

              <!-- LOCATION -->
              <p class="section-title customerform-block-title">Location & Notes</p>

              <div class="field customerform-field-col">

                <label class="customerform-label">Storage Location <span>*</span></label>
                <input type="text" class="customerform-input" placeholder="Warehouse A - Shelf 12">
              </div>

              <div class="field customerform-field-col">
                <label class="customerform-label">Additional Notes</label>
                <textarea class="customerform-input" placeholder="Enter notes"></textarea>
              </div>

              <!-- FOOTER -->
              <div class="form-footer customerform-form-footer">
                <button type="button" class="btn cancel customerform-btn customerform-btn-light" onclick="goBack()">
                  Cancel
                </button>

                <button type="submit" class="btn primary customerform-btn customerform-btn-dark">
                  Create Packet
                </button>
              </div>

          </form>
        </div>