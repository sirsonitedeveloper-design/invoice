<?php include 'includes/header.php'; ?>


<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>

    <!-- CUSTOMER FORM STYLE USED -->
    <section class="customerform-page-section">
      <div class="customerform-page-wrap">

        <div class="customerform-page-card">

          <!-- HEADER -->
          <div class="customerform-page-head">
            <div class="customerform-page-head-left">
              <div class="customerform-page-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5.0013 2.5H15.0013L18.3346 7.5L10.0013 18.3333L1.66797 7.5L5.0013 2.5Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M9.16797 2.5L6.66797 7.5L10.0013 18.3333L13.3346 7.5L10.8346 2.5" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M1.66797 7.5H18.3346" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

              </div>
              <h2 class="customerform-page-title">Add New Stone</h2>
            </div>
          </div>

          <!-- FORM -->
          <form class="customerform-main-form">

            <!-- BASIC INFO -->
            <div class="customerform-form-block">
              <h3 class="customerform-block-title">BASIC INFORMATION</h3>

              <div class="customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">Stone Name <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="Diamond, Ruby">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">Stone Type <span>*</span></label>
                  <input type="text" class="customerform-input">
                </div>
              </div>

              <div class="customerform-field-row customerform-field-row-single">
                <div class="customerform-field-col">
                  <label class="customerform-label">Description <span>*</span></label>
                  <textarea class="newproduct-textarea" placeholder="Natural stone"></textarea>
                </div>
              </div>

              <div class="customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">Origin <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="South Africa">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">Common Uses <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="Jewelry">
                </div>
              </div>
            </div>

            <!-- PHYSICAL -->
            <div class="customerform-form-block">
              <h3 class="customerform-block-title">PHYSICAL PROPERTIES</h3>

              <div class="customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">Hardness <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="10">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">Specific Gravity <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="3.52">
                </div>
              </div>

              <div class="customerform-field-row customerform-field-row-single">
                <div class="customerform-field-col">
                  <label class="customerform-label">Refractive Index <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="2.42">
                </div>
              </div>
            </div>

            <!-- COMMERCIAL -->
            <div class="customerform-form-block">
              <h3 class="customerform-block-title">COMMERCIAL INFORMATION</h3>

              <div class="customerform-field-row customerform-field-row-single">
                <div class="customerform-field-col">
                  <label class="customerform-label">Price Per Carat <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="₹3,00,000">
                </div>
              </div>

              <div class="customerform-field-row customerform-field-row-single">
                <div class="customerform-field-col">
                  <label class="customerform-label">Additional Notes</label>
                  <textarea class="customerform-input"></textarea>
                </div>
              </div>
            </div>

            <!-- FOOTER -->
            <div class="customerform-form-footer">
              <button type="button" 
                class="customerform-btn customerform-btn-light"
                onclick="window.location.href='stone.php'">
                Cancel
              </button>

              <button type="submit" class="customerform-btn customerform-btn-dark">
                Add Stone
              </button>
            </div>

          </form>

        </div>

      </div>
    </section>

  </main>

</div>

<?php include 'includes/footer.php'; ?>