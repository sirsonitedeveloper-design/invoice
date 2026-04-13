<?php include 'includes/header.php'; ?>
<!----------------------edit-firm.php--------------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
    <div class="editfirm-page" id="editFirmModal">
      <div class="editfirm-wrap">
        <div class="editfirm-card">

          <div class="editfirm-head">
            <div class="editfirm-head-left">
              <div class="editfirm-head-icon">
                <img src="assets/img/Icon.png" alt="" />
              </div>
              <h1 class="editfirm-title">Edit Firm</h1>
            </div>

            <button class="editfirm-close" type="button" onclick="window.history.back();">
              <svg viewBox="0 0 24 24">
                <path d="M18 6L6 18"></path>
                <path d="M6 6l12 12"></path>
              </svg>
            </button>
          </div>

          <div class="editfirm-body">
            <div class="editfirm-logo-box">
              <div class="editfirm-logo-circle">💎</div>

              <label class="editfirm-upload-btn">
                <svg viewBox="0 0 24 24">
                  <path d="M12 16V4"></path>
                  <path d="M8 8l4-4 4 4"></path>
                  <path d="M20 16.5v1.5A2 2 0 0 1 18 20H6a2 2 0 0 1-2-2v-1.5"></path>
                </svg>
                Upload Logo
                <input type="file" hidden />
              </label>

              <div class="editfirm-upload-note">
                Recommended: 256×256px, PNG or JPG
              </div>
            </div>

            <div class="editfirm-divider"></div>

            <form class="editfirm-form">
              <div class="editfirm-field">
                <label class="editfirm-label">Firm Name <span>*</span></label>
                <input class="editfirm-input" type="text" value="Shree Jewellers" />
              </div>

              <div class="editfirm-field">
                <label class="editfirm-label">Branch Name <span>*</span></label>
                <input class="editfirm-input" placeholder="Main Branch" value="Main Branch" />
              </div>

              <div class="editfirm-field">
                <label class="editfirm-label">Address <span>*</span></label>
                <textarea class="editfirm-textarea" placeholder="Enter complete address"></textarea>
              </div>

              <div class="editfirm-grid-2">
                <div class="editfirm-field">
                  <label class="editfirm-label">GSTIN <span>*</span></label>
                  <input class="editfirm-input" type="text" value="07AAACH7409R1Z5" />
                </div>

                <div class="editfirm-field">
                  <label class="editfirm-label">Phone Number <span>*</span></label>
                  <input class="editfirm-input" type="text" value="+91 98765 43210" />
                </div>
              </div>

              <div class="editfirm-field">
                <label class="editfirm-label">Email Address <span>*</span></label>
                <input class="editfirm-input" type="email" value="main@shreejewellers.com" />
              </div>
            </form>
          </div>

          <div class="editfirm-foot">
            <button class="editfirm-btn editfirm-btn-cancel" type="button" onclick="window.history.back();">
              Cancel
            </button>
            <button class="editfirm-btn editfirm-btn-save" type="button">
              Update Firm
            </button>
          </div>

        </div>
      </div>
    </div>
  </main>
</div>
<!----------------------edit-firm.php end--------------------------->
<?php include 'includes/footer.php'; ?>