<?php include 'includes/header.php'; ?>
<!-------------customer-form.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
    <section class="customerform-page-section" id="customerform-page">
      <div class="customerform-page-wrap">

        <div class="customerform-page-card">
          <div class="customerform-page-head">
            <div class="customerform-page-head-left">
              <div class="customerform-page-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                  <path d="M20 21C20 17.6863 16.866 15 13 15H11C7.13401 15 4 17.6863 4 21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.8" />
                </svg>
              </div>
              <h2 class="customerform-page-title">Add New Customer</h2>
            </div>
          </div>

          <form class="customerform-main-form">
            <div class="customerform-form-block">
              <h3 class="customerform-block-title">PERSONAL INFORMATION</h3>

              <div class="customerform-field-row customerform-field-row-single">
                <div class="customerform-field-col">
                  <label class="customerform-label">Full Name <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="Enter customer name">
                </div>
              </div>

              <div class="customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">Phone Number <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="+91 98765 43210">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">Email Address <span>*</span></label>
                  <input type="email" class="customerform-input" placeholder="customer@example.com">
                </div>
              </div>
            </div>

            <div class="customerform-form-block">
              <h3 class="customerform-block-title">ADDRESS INFORMATION</h3>

              <div class="customerform-field-row customerform-field-row-single">
                <div class="customerform-field-col">
                  <label class="customerform-label">Street Address <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="Enter complete address">
                </div>
              </div>

              <div class="customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">City <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="City name">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">State <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="State name">
                </div>
              </div>

              <div class="customerform-field-row customerform-field-row-single">
                <div class="customerform-field-col">
                  <label class="customerform-label">Pincode <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="6-digit pincode">
                </div>
              </div>
            </div>

            <div class="customerform-form-block">
              <h3 class="customerform-block-title">BUSINESS INFORMATION (OPTIONAL)</h3>

              <div class="customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">PAN Number</label>
                  <input type="text" class="customerform-input" placeholder="ABCDE1234F">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">GSTIN</label>
                  <input type="text" class="customerform-input" placeholder="22AAAAA0000A1Z5">
                </div>
              </div>
            </div>

            <div class="customerform-form-footer">
              <button type="button" id="customerCancelBtn" class="customerform-btn customerform-btn-light">Cancel</button>
              <button type="submit" class="customerform-btn customerform-btn-dark">Add Customer</button>
            </div>
          </form>
        </div>

      </div>
    </section>
  </main>
</div>

<?php include 'includes/footer.php'; ?>