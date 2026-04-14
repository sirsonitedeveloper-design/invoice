<?php include 'includes/header.php'; ?>
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
    <section class="category-details-page">
      <div class="category-details-modal" id="categoryDetailsModal">
        <div class="category-details-topbar">
          <div class="category-details-topbar-left">
            <span class="category-details-topbar-iconwrap">
              <span class="category-details-topbar-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M12 3C8.686 3 6 5.686 6 9C6 13.5 12 21 12 21C12 21 18 13.5 18 9C18 5.686 15.314 3 12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M12 7V12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M12 15H12.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
              </span>
            </span>

            <div class="category-details-topbar-text">
              <h2 class="category-details-topbar-title">Category Details</h2>
              <p class="category-details-topbar-subtitle">Earrings</p>
            </div>
          </div>

          <!-- <button
            type="button"
            class="category-details-closeicon"
            id="categoryDetailsCloseIcon"
            aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              <path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </button> -->
        </div>

        <div class="category-details-body">
          <div class="category-details-info-card">
            <div class="category-details-info-grid">
              <div class="category-details-info-item">
                <span class="category-details-label">Category Name</span>
                <div class="category-details-value">Earrings</div>
              </div>

              <div class="category-details-info-item">
                <span class="category-details-label">Total Products</span>
                <div class="category-details-value">58 Items</div>
              </div>

              <div class="category-details-info-item">
                <span class="category-details-label">Slug</span>
                <div class="category-details-value category-details-value-small">earrings</div>
              </div>

              <div class="category-details-info-item">
                <span class="category-details-label">Status</span>
                <div class="category-details-status">Active</div>
              </div>
            </div>
          </div>

          <div class="category-details-section">
            <h3 class="category-details-section-title">Description</h3>
            <div class="category-details-descbox">
              Stud earrings, drop earrings, hoop earrings
            </div>
          </div>

          <div class="category-details-section">
            <div class="category-details-date-grid">
              <div class="category-details-date-card">
                <span class="category-details-label">Created Date</span>
                <div class="category-details-date-value">2026-01-15</div>
              </div>

              <div class="category-details-date-card">
                <span class="category-details-label">Last Updated</span>
                <div class="category-details-date-value">2026-03-05</div>
              </div>
            </div>
          </div>

          <div class="category-details-section">
            <h3 class="category-details-section-title">Category Statistics</h3>

            <div class="category-details-stats-grid">
              <div class="category-details-stat-card category-details-stat-card-green">
                <span class="category-details-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 3L19 7V17L12 21L5 17V7L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                    <path d="M5 7L12 11L19 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                    <path d="M12 11V21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  </svg>
                </span>
                <div class="category-details-stat-number">58</div>
                <div class="category-details-stat-text">Total Products</div>
              </div>

              <div class="category-details-stat-card category-details-stat-card-blue">
                <span class="category-details-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M7 7H13L19 13L13 19L7 13V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                    <path d="M10 10H10.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  </svg>
                </span>
                <div class="category-details-stat-number">8</div>
                <div class="category-details-stat-text">Subcategories</div>
              </div>

              <div class="category-details-stat-card category-details-stat-card-purple">
                <span class="category-details-stat-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M2 12C4.5 7.5 8 5 12 5C16 5 19.5 7.5 22 12C19.5 16.5 16 19 12 19C8 19 4.5 16.5 2 12Z" stroke="currentColor" stroke-width="1.8"></path>
                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"></circle>
                  </svg>
                </span>
                <div class="category-details-stat-number">1.2K</div>
                <div class="category-details-stat-text">Total Views</div>
              </div>
            </div>
          </div>
        </div>

        <div class="category-details-footer">
          <button
            type="button"
            class="category-details-btn category-details-btn-close"
            id="categoryDetailsBottomClose">
            Close
          </button>

          <a
            href="edit-category.php"
            class="category-details-btn category-details-btn-edit">
            <span class="category-details-btn-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 20H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                <path d="M16.5 3.5C17.3284 2.67157 18.6716 2.67157 19.5 3.5C20.3284 4.32843 20.3284 5.67157 19.5 6.5L8 18L3 19L4 14L16.5 3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
              </svg>
            </span>
            Edit Category
          </a>
        </div>
      </div>
    </section>
  </main>
</div>
<?php include 'includes/footer.php'; ?>