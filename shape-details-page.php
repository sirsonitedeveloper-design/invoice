<?php include 'includes/header.php'; ?>
<!-------------subcategories.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>

    <section class="shape-details-page">
      <div class="shape-details-card">

        <div class="shape-details-topbar">
          <div class="shape-details-topbar-left">
            <span class="shape-details-topbar-iconwrap">
              <svg viewBox="0 0 24 24" fill="none">
                <ellipse cx="12" cy="12" rx="6.5" ry="4.5" stroke="white" stroke-width="1.8" />
              </svg>
            </span>

            <div class="shape-details-topbar-text">
              <h2 class="shape-details-topbar-title">Shape Details</h2>
              <p class="shape-details-topbar-subtitle">Oval</p>
            </div>
          </div>

          <a href="shape-list.php" class="shape-details-closebtn" aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              <path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </a>
        </div>

        <div class="shape-details-body">

          <div class="shape-details-info-card">
            <div class="shape-details-info-grid">
              <div class="shape-details-info-item">
                <span class="shape-details-label">Shape Name</span>
                <div class="shape-details-value">Oval</div>
              </div>

              <div class="shape-details-info-item">
                <span class="shape-details-label">Shape Code</span>
                <div class="shape-details-value">OVL</div>
              </div>

              <div class="shape-details-info-item">
                <span class="shape-details-label">Type</span>
                <div class="shape-details-value shape-details-value-blue">Standard</div>
              </div>

              <div class="shape-details-info-item">
                <span class="shape-details-label">Category</span>
                <div class="shape-details-value shape-details-value-pink">Classic</div>
              </div>

              <div class="shape-details-info-item">
                <span class="shape-details-label">Popularity</span>
                <div class="shape-details-value shape-details-value-green">High</div>
              </div>

              <div class="shape-details-info-item">
                <span class="shape-details-label">Dimensions</span>
                <div class="shape-details-value">Length greater than width</div>
              </div>

              <div class="shape-details-info-item">
                <span class="shape-details-label">Sort Order</span>
                <div class="shape-details-value">#3</div>
              </div>

              <div class="shape-details-info-item">
                <span class="shape-details-label">Status</span>
                <div class="shape-details-value shape-details-value-green">Active</div>
              </div>
            </div>
          </div>

          <div class="shape-details-section">
            <h3 class="shape-details-section-title">Description</h3>
            <div class="shape-details-descbox">
              Elongated circular shape with rounded edges
            </div>
          </div>

          <div class="shape-details-dual-grid">
            <div class="shape-details-section">
              <h3 class="shape-details-section-title">Characteristics</h3>
              <div class="shape-details-soft-box shape-details-soft-purple">
                <div class="shape-details-soft-text">
                  Elegant, elongates fingers, classic appeal
                </div>
              </div>
            </div>

            <div class="shape-details-section">
              <h3 class="shape-details-section-title">Ideal For</h3>
              <div class="shape-details-soft-box shape-details-soft-green">
                <div class="shape-details-soft-text">
                  Rings, pendants, earrings
                </div>
              </div>
            </div>
          </div>

          <div class="shape-details-date-grid">
            <div class="shape-details-date-card">
              <span class="shape-details-label">Created Date</span>
              <div class="shape-details-value">2026-01-03</div>
            </div>

            <div class="shape-details-date-card">
              <span class="shape-details-label">Last Updated</span>
              <div class="shape-details-value">2026-03-05</div>
            </div>
          </div>

          <div class="shape-details-section">
            <h3 class="shape-details-section-title">Shape Statistics</h3>

            <div class="shape-details-stat-grid">
              <div class="shape-details-stat-card shape-details-stat-green">
                <span class="shape-details-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 4L13.6 8.4L18 10L13.6 11.6L12 16L10.4 11.6L6 10L10.4 8.4L12 4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  </svg>
                </span>
                <div class="shape-details-stat-number">334</div>
                <div class="shape-details-stat-text">Products Using</div>
              </div>

              <div class="shape-details-stat-card shape-details-stat-blue">
                <span class="shape-details-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 4L19 10L12 20L5 10L12 4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                    <path d="M5 10H19" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  </svg>
                </span>
                <div class="shape-details-stat-number shape-details-stat-number-small">Classic</div>
                <div class="shape-details-stat-text">Design Category</div>
              </div>

              <div class="shape-details-stat-card shape-details-stat-purple">
                <span class="shape-details-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M7 15L11 11L14 14L18 10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M14 10H18V14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                </span>
                <div class="shape-details-stat-number shape-details-stat-number-small">High</div>
                <div class="shape-details-stat-text">Market Demand</div>
              </div>
            </div>
          </div>

        </div>

        <div class="shape-details-footer">
          <a href="shape-list.php" class="shape-details-btn shape-details-btn-close">
            Close
          </a>

          <a href="edit-shape.php" class="shape-details-btn shape-details-btn-edit">
            <span class="shape-details-btn-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 20H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                <path d="M16.5 3.5C17.3284 2.67157 18.6716 2.67157 19.5 3.5C20.3284 4.32843 20.3284 5.67157 19.5 6.5L8 18L3 19L4 14L16.5 3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
              </svg>
            </span>
            Edit Shape
          </a>
        </div>

      </div>
    </section>
  </main>
</div>
<!----------------subcategories.php end---------------------->
<?php include 'includes/footer.php'; ?>