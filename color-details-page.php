<?php include 'includes/header.php'; ?>
<!-------------color-details-page.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>
  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>


    <section class="details-page-wrap">
      <div class="details-page-card">

        <div class="details-page-topbar">
          <div class="details-page-topbar-left">
            <span class="details-page-topbar-iconwrap">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 21C8.134 21 5 17.866 5 14C5 10.134 8.134 7 12 7C15.866 7 19 10.134 19 14C19 17.866 15.866 21 12 21Z" stroke="white" stroke-width="1.7" />
                <path d="M12 7V4" stroke="white" stroke-width="1.7" stroke-linecap="round" />
                <path d="M8.5 5.5L10 7" stroke="white" stroke-width="1.7" stroke-linecap="round" />
                <path d="M15.5 5.5L14 7" stroke="white" stroke-width="1.7" stroke-linecap="round" />
              </svg>
            </span>

            <div class="details-page-topbar-text">
              <h2 class="details-page-topbar-title">Color Details</h2>
              <p class="details-page-topbar-subtitle">D (Colorless)</p>
            </div>
          </div>

          <a href="color-list.php" class="details-page-closebtn" aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              <path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </a>
        </div>

        <div class="details-page-body">

          <div class="details-page-info-card">
            <div class="details-page-info-grid">
              <div class="details-page-info-item">
                <span class="details-page-label">Color Name</span>
                <div class="details-page-value">D (Colorless)</div>
              </div>

              <div class="details-page-info-item">
                <span class="details-page-label">Color Code</span>
                <div class="details-page-value">D</div>
              </div>

              <div class="details-page-info-item">
                <span class="details-page-label">Type</span>
                <div class="details-page-value details-color-value-blue">Diamond</div>
              </div>

              <div class="details-page-info-item">
                <span class="details-page-label">Grade</span>
                <div class="details-page-value">Colorless</div>
              </div>

              <div class="details-page-info-item">
                <span class="details-page-label">Sort Order</span>
                <div class="details-page-value">#1</div>
              </div>

              <div class="details-page-info-item">
                <span class="details-page-label">Status</span>
                <div class="details-page-value details-color-value-green">Active</div>
              </div>
            </div>
          </div>

          <div class="details-page-section">
            <h3 class="details-page-section-title">Description</h3>
            <div class="details-page-descbox">
              Absolutely colorless, highest grade
            </div>
          </div>

          <div class="details-page-section">
            <h3 class="details-page-section-title">Hex Color Value</h3>
            <div class="details-color-preview-box">
              <span class="details-color-preview-swatch"></span>
              <span class="details-color-preview-code">#FFFFFF</span>
            </div>
          </div>

          <div class="details-page-date-grid">
            <div class="details-page-date-card">
              <span class="details-page-label">Created Date</span>
              <div class="details-page-value">2026-01-10</div>
            </div>

            <div class="details-page-date-card">
              <span class="details-page-label">Last Updated</span>
              <div class="details-page-value">2026-03-01</div>
            </div>
          </div>

          <div class="details-page-section">
            <h3 class="details-page-section-title">Usage Statistics</h3>

            <div class="details-page-stat-grid">
              <div class="details-page-stat-card details-color-stat-green">
                <span class="details-page-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 4L13.6 8.4L18 10L13.6 11.6L12 16L10.4 11.6L6 10L10.4 8.4L12 4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  </svg>
                </span>
                <div class="details-page-stat-number">145</div>
                <div class="details-page-stat-text">Products Using</div>
              </div>

              <div class="details-page-stat-card details-color-stat-blue">
                <span class="details-page-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 3L19 8L12 21L5 8L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                    <path d="M5 8H19" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  </svg>
                </span>
                <div class="details-page-stat-number">Diamond</div>
                <div class="details-page-stat-text">Material Type</div>
              </div>

              <div class="details-page-stat-card details-color-stat-purple">
                <span class="details-page-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 19C15.866 19 19 15.866 19 12C19 8.13401 15.866 5 12 5C8.13401 5 5 8.13401 5 12C5 15.866 8.13401 19 12 19Z" stroke="currentColor" stroke-width="1.8" />
                    <path d="M12 12L15 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  </svg>
                </span>
                <div class="details-page-stat-number">Colorless</div>
                <div class="details-page-stat-text">Color Grade</div>
              </div>
            </div>
          </div>

        </div>

        <div class="details-page-footer">
          <a href="color-list.php" class="details-page-btn details-page-btn-close">
            Close
          </a>

          <a href="edit-color.php" class="details-page-btn details-page-btn-edit">
            <span class="details-page-btn-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 20H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                <path d="M16.5 3.5C17.3284 2.67157 18.6716 2.67157 19.5 3.5C20.3284 4.32843 20.3284 5.67157 19.5 6.5L8 18L3 19L4 14L16.5 3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
              </svg>
            </span>
            Edit Color
          </a>
        </div>

      </div>
    </section>

  </main>
</div>
<?php include 'includes/footer.php'; ?>