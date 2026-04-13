<?php include 'includes/header.php'; ?>
<!---------------product-details-form.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
    <section class="newproduct-page">
      <div class="newproduct-wrap">
        <form class="newproduct-form" action="#" method="post" enctype="multipart/form-data">
          <div class="newproduct-card">

            <div class="newproduct-header">
              <div class="newproduct-header-left">
                <span class="newproduct-header-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M9.16667 18.1079C9.42003 18.2542 9.70744 18.3312 10 18.3312C10.2926 18.3312 10.58 18.2542 10.8333 18.1079L16.6667 14.7746C16.9198 14.6285 17.13 14.4183 17.2763 14.1653C17.4225 13.9122 17.4997 13.6252 17.5 13.3329V6.66626C17.4997 6.37399 17.4225 6.08693 17.2763 5.83389C17.13 5.58086 16.9198 5.37073 16.6667 5.22459L10.8333 1.89126C10.58 1.74498 10.2926 1.66797 10 1.66797C9.70744 1.66797 9.42003 1.74498 9.16667 1.89126L3.33333 5.22459C3.08022 5.37073 2.86998 5.58086 2.72372 5.83389C2.57745 6.08693 2.5003 6.37399 2.5 6.66626V13.3329C2.5003 13.6252 2.57745 13.9122 2.72372 14.1653C2.86998 14.4183 3.08022 14.6285 3.33333 14.7746L9.16667 18.1079Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M10 18.3333V10" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M2.74167 5.83301L10 9.99967L17.2583 5.83301" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M6.25 3.55859L13.75 7.85026" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                </span>

                <div class="newproduct-header-text">
                  <h1 class="newproduct-title">Add New Product</h1>
                  <p class="newproduct-subtitle">Add complete jewellery product information</p>
                </div>
              </div>
            </div>

            <div class="newproduct-upload-box">


              <label for="newproductImage" class="newproduct-upload-btn">
                <span class="newproduct-upload-btn-icon">
                  <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 16V8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M9 11L12 8L15 11" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M20 16.5C20 18.433 18.433 20 16.5 20H7.5C5.567 20 4 18.433 4 16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  </svg>
                </span>
                Upload Product Image
              </label>
              <input type="file" id="newproductImage" class="newproduct-file-input" accept=".png,.jpg,.jpeg">

              <p class="newproduct-upload-note">Recommended: 512x512px, PNG or JPG</p>
            </div>

            <div class="newproduct-fields">
              <div class="newproduct-field newproduct-field-full">
                <label class="newproduct-label">Product Name <span>*</span></label>
                <input type="text" class="newproduct-input" placeholder="Enter product name">
              </div>

              <div class="newproduct-grid">
                <div class="newproduct-field">
                  <label class="newproduct-label">SKU Code <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="e.g., DR-001">
                </div>

                <div class="newproduct-field">
                  <label class="newproduct-label">Stock Quantity <span>*</span></label>
                  <input type="number" class="newproduct-input" placeholder="0">
                </div>
              </div>

              <div class="newproduct-grid">
                <div class="newproduct-field">
                  <label class="newproduct-label">Category <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="Enter category">
                </div>

                <div class="newproduct-field">
                  <label class="newproduct-label">Subcategory <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="Enter subcategory">
                </div>
              </div>

              <div class="newproduct-field newproduct-field-full">
                <label class="newproduct-label">Description</label>
                <textarea class="newproduct-textarea" placeholder="Enter product description"></textarea>
              </div>

              <div class="newproduct-section-title">METAL &amp; STONE DETAILS</div>

              <div class="newproduct-grid">
                <div class="newproduct-field">
                  <label class="newproduct-label">Metal Type <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="e.g., Gold">
                </div>

                <div class="newproduct-field">
                  <label class="newproduct-label">Purity <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="e.g., 22K, 18K, 925">
                </div>
              </div>

              <div class="newproduct-grid">
                <div class="newproduct-field">
                  <label class="newproduct-label">Weight <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="e.g., 5.2g">
                </div>

                <div class="newproduct-field">
                  <label class="newproduct-label">Stone Type</label>
                  <input type="text" class="newproduct-input" placeholder="e.g., Diamond, Ruby, None">
                </div>
              </div>

              <div class="newproduct-field newproduct-field-full">
                <label class="newproduct-label">Stone Weight</label>
                <input type="text" class="newproduct-input" placeholder="e.g., 0.5 carat">
              </div>

              <div class="newproduct-section-title">PRICING &amp; TAX</div>

              <div class="newproduct-grid">
                <div class="newproduct-field">
                  <label class="newproduct-label">Price <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="₹1,25,000">
                </div>

                <div class="newproduct-field">
                  <label class="newproduct-label">Making Charges <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="₹5,000">
                </div>
              </div>

              <div class="newproduct-grid">
                <div class="newproduct-field">
                  <label class="newproduct-label">GST Rate <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="e.g., 3%">
                </div>

                <div class="newproduct-field">
                  <label class="newproduct-label">HSN Code <span>*</span></label>
                  <input type="text" class="newproduct-input" placeholder="e.g., 7113">
                </div>
              </div>
            </div>

            <div class="newproduct-footer">
              <button type="reset" class="newproduct-btn newproduct-btn-cancel">Cancel</button>
              <button type="submit" class="newproduct-btn newproduct-btn-submit">Add Product</button>
            </div>

          </div>
        </form>
      </div>
    </section>
  </main>
</div>
<!-- product-details-form.php end -->

<?php include 'includes/footer.php'; ?>