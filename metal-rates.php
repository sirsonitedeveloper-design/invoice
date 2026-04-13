<?php include 'includes/header.php'; ?>
<!-------------customer-form.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
    

   <div class="subcategories-page">
            <div class="subcategories-head">
                <div class="subcategories-head-left">
                    <h1 class="subcategories-title">Metal Rates</h1>
                    <p class="subcategories-subtitle">Update daily metal rates</p>
                </div>
                
      <button  class="catgrid-add-btn" onclick="openModal()">+ Add Metal Rates</button>
<?php include 'Metal-Rates-modal.php'; ?>
</div>


      <div class="metalrates-grid">

        <!-- GOLD -->
        <div class="metalrates-card">
          <div class="metalrates-head">
            <div class="metalrates-icon gold">G</div>
            <div>
              <div class="metalrates-name">Gold</div>
              <div class="metalrates-unit">per gram</div>
            </div>
          </div>

          <div class="metalrates-label">Current Rate (₹)</div>
          <input type="number" value="6245" class="metalrates-input">

          <div class="metalrates-change">
            <span>24h Change</span>
            <span class="up">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_54_1132)">
                  <path d="M14.6663 4.66699L8.99967 10.3337L5.66634 7.00033L1.33301 11.3337" stroke="#00A63E" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M10.667 4.66699H14.667V8.66699" stroke="#00A63E" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                  <clipPath id="clip0_54_1132">
                    <rect width="16" height="16" fill="white" />
                  </clipPath>
                </defs>
              </svg>
              +2.5%</span>
          </div>

          <button class="metalrates-btn">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7z"></path>
              <path d="M17 3v4H7V3"></path>
              <path d="M7 21v-8h10v8"></path>
            </svg>
            Save Rate
          </button>
        </div>

        <!-- SILVER -->
        <div class="metalrates-card">
          <div class="metalrates-head">
            <div class="metalrates-icon silver">S</div>
            <div>
              <div class="metalrates-name">Silver</div>
              <div class="metalrates-unit">per gram</div>
            </div>
          </div>

          <div class="metalrates-label">Current Rate (₹)</div>
          <input type="number" value="78" class="metalrates-input">

          <div class="metalrates-change">
            <span>24h Change</span>
            <span class="up">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_54_1132)">
                  <path d="M14.6663 4.66699L8.99967 10.3337L5.66634 7.00033L1.33301 11.3337" stroke="#00A63E" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M10.667 4.66699H14.667V8.66699" stroke="#00A63E" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                  <clipPath id="clip0_54_1132">
                    <rect width="16" height="16" fill="white" />
                  </clipPath>
                </defs>
              </svg>
              +1.8%</span>
          </div>

          <button class="metalrates-btn">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7z"></path>
              <path d="M17 3v4H7V3"></path>
              <path d="M7 21v-8h10v8"></path>
            </svg>
            Save Rate
          </button>
        </div>

        <!-- PLATINUM -->
        <div class="metalrates-card">
          <div class="metalrates-head">
            <div class="metalrates-icon platinum">P</div>
            <div>
              <div class="metalrates-name">Platinum</div>
              <div class="metalrates-unit">per gram</div>
            </div>
          </div>

          <div class="metalrates-label">Current Rate (₹)</div>
          <input type="number" value="3420" class="metalrates-input">

          <div class="metalrates-change">
            <span>24h Change</span>
            <span class="down">
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_54_1132)">
                  <path d="M14.6663 4.66699L8.99967 10.3337L5.66634 7.00033L1.33301 11.3337" stroke="red" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M10.667 4.66699H14.667V8.66699" stroke="red" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                  <clipPath id="clip0_54_1132">
                    <rect width="16" height="16" fill="white" />
                  </clipPath>
                </defs>
              </svg>
              -0.5%</span>
          </div>

          <button class="metalrates-btn">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7z"></path>
              <path d="M17 3v4H7V3"></path>
              <path d="M7 21v-8h10v8"></path>
            </svg>
            Save Rate
          </button>
        </div>

      </div>

      <!-- TABLE -->
      <div class="metalrates-table-box">
        <div class="metalrates-table-title">Rate History</div>

        <div class="metalrates-table-wrap">
          <table class="metalrates-table">
            <thead>
              <tr>
                <th>DATE</th>
                <th>GOLD (₹/G)</th>
                <th>SILVER (₹/G)</th>
                <th>PLATINUM (₹/G)</th>
                <th>UPDATED BY</th>
              </tr>
            </thead>

            <tbody>
              <tr>
                <td>2026-03-11</td>
                <td>₹6,245</td>
                <td>₹78</td>
                <td>₹3,420</td>
                <td class="metalrates-user">Admin User</td>
              </tr>

              <tr>
                <td>2026-03-10</td>
                <td>₹6,095</td>
                <td>₹76</td>
                <td>₹3,438</td>
                <td class="metalrates-user">Admin User</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>

  </main>
</div>
<?php include 'includes/footer.php'; ?>