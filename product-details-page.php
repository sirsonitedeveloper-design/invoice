<?php include 'includes/header.php'; ?>
<!------------------product-details-page--------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
    <section class="productdetails-page">
      <div class="productdetails-modal">
        <div class="productdetails-topbar">
          <div class="productdetails-topbar-left">
            <span class="productdetails-topbar-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 3L19 7V17L12 21L5 17V7L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                <path d="M12 3V21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                <path d="M5 7L12 11L19 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
              </svg>
            </span>

            <div class="productdetails-topbar-text">
              <h2 class="productdetails-topbar-title">Product Details</h2>
              <p class="productdetails-topbar-subtitle">Complete product information</p>
            </div>
          </div>

          <button type="button" class="productdetails-closeicon" aria-label="Close">
            <!-- <svg viewBox="0 0 24 24" fill="none">
          <path d="M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg> -->
          </button>
        </div>

        <div class="productdetails-body">
          <div class="productdetails-main">

            <div class="productdetails-content">
              <h1 class="productdetails-title">Diamond Ring</h1>

              <div class="productdetails-tags">
                <span class="productdetails-tag productdetails-tag-blue">Rings</span>
                <span class="productdetails-tag productdetails-tag-purple">Engagement Rings</span>
                <span class="productdetails-tag productdetails-tag-yellow">SKU: DR-001</span>
              </div>

              <p class="productdetails-desc">Elegant diamond ring with intricate design</p>

              <div class="productdetails-price-stock">
                <div class="productdetails-price-wrap">
                  <span class="productdetails-label">Price</span>
                  <div class="productdetails-price">₹1,25,000</div>
                </div>

                <div class="productdetails-stock-wrap">
                  <span class="productdetails-label">Stock</span>
                  <div class="productdetails-stock">12 units</div>
                </div>
              </div>
            </div>
          </div>

          <div class="productdetails-cards">
            <div class="productdetails-info-card productdetails-card-weight">
              <div class="productdetails-info-head">
                <span class="productdetails-info-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 5L17 10L12 15L7 10L12 5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                    <path d="M4 19H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M8 19L10 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M16 19L14 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  </svg>
                </span>
                <span class="productdetails-info-title">Total Weight</span>
              </div>
              <div class="productdetails-info-value">5.2g</div>
              <div class="productdetails-info-sub">Purity: 22K</div>
            </div>

            <div class="productdetails-info-card productdetails-card-stone">
              <div class="productdetails-info-head">
                <span class="productdetails-info-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 3L14.8 9.2L21 12L14.8 14.8L12 21L9.2 14.8L3 12L9.2 9.2L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  </svg>
                </span>
                <span class="productdetails-info-title">Stone Details</span>
              </div>
              <div class="productdetails-info-value productdetails-info-value-dark">Diamond</div>
              <div class="productdetails-info-sub">0.5 carat</div>
            </div>

            <div class="productdetails-info-card productdetails-card-charges">
              <div class="productdetails-info-head">
                <span class="productdetails-info-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 4V20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M16 7.5C16 6.11929 14.2091 5 12 5C9.79086 5 8 6.11929 8 7.5C8 8.88071 9.79086 10 12 10C14.2091 10 16 11.1193 16 12.5C16 13.8807 14.2091 15 12 15C9.79086 15 8 13.8807 8 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  </svg>
                </span>
                <span class="productdetails-info-title">Making Charges</span>
              </div>
              <div class="productdetails-info-value productdetails-info-value-dark">₹5,000</div>
              <div class="productdetails-info-sub">GST: 3%</div>
            </div>
          </div>

          <div class="productdetails-divider"></div>

          <div class="productdetails-grid">
            <div class="productdetails-column">
              <h3 class="productdetails-section-title">PRODUCT INFORMATION</h3>

              <div class="productdetails-list">
                <div class="productdetails-row">
                  <span class="productdetails-row-label">Metal Type</span>
                  <span class="productdetails-row-value">Gold</span>
                </div>
                <div class="productdetails-row">
                  <span class="productdetails-row-label">Purity</span>
                  <span class="productdetails-row-value">22K</span>
                </div>
                <div class="productdetails-row">
                  <span class="productdetails-row-label">Weight</span>
                  <span class="productdetails-row-value">5.2g</span>
                </div>
                <div class="productdetails-row">
                  <span class="productdetails-row-label">Category</span>
                  <span class="productdetails-row-value">Rings</span>
                </div>
                <div class="productdetails-row">
                  <span class="productdetails-row-label">Subcategory</span>
                  <span class="productdetails-row-value">Engagement Rings</span>
                </div>
              </div>
            </div>

            <div class="productdetails-column">
              <h3 class="productdetails-section-title">PRICING &amp; TAX</h3>

              <div class="productdetails-list">
                <div class="productdetails-row">
                  <span class="productdetails-row-label">SKU Code</span>
                  <span class="productdetails-row-value">DR-001</span>
                </div>
                <div class="productdetails-row">
                  <span class="productdetails-row-label">Base Price</span>
                  <span class="productdetails-row-value">₹1,25,000</span>
                </div>
                <div class="productdetails-row">
                  <span class="productdetails-row-label">Making Charges</span>
                  <span class="productdetails-row-value">₹5,000</span>
                </div>
                <div class="productdetails-row">
                  <span class="productdetails-row-label">GST Rate</span>
                  <span class="productdetails-row-value">3%</span>
                </div>
                <div class="productdetails-row">
                  <span class="productdetails-row-label">HSN Code</span>
                  <span class="productdetails-row-value">7113</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="productdetails-footer">
          <button type="button" class="productdetails-btn productdetails-btn-close">Close</button>

          <a href="edit-product.html" class="productdetails-btn productdetails-btn-edit">
            <span class="productdetails-btn-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 20H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                <path d="M16.5 3.5C17.3284 2.67157 18.6716 2.67157 19.5 3.5C20.3284 4.32843 20.3284 5.67157 19.5 6.5L8 18L3 19L4 14L16.5 3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
              </svg>
            </span>
            Edit Product
          </a>
        </div>
      </div>
    </section>
  </main>
</div>
<!-- End of Product Details Modal -->
<?php include 'includes/footer.php'; ?>