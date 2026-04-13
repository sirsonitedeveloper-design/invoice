<?php include 'includes/header.php'; ?>


<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">

    <?php include 'includes/main.php'; ?>

    <!-- USE CUSTOMER CLASSES -->
    <section class="custdash-wrapper">

      <div class="custdash-container-full">

        <!-- TOP BAR -->
        <div class="custdash-topbar">
          <div>
            <h2 class="custdash-heading">Sold Stock</h2>
            <p class="custdash-subtext">View all sold inventory items</p>
          </div>

          <!-- <button class="custdash-add-btn export-btn"> -->
          <button class="custdash-add-btn">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M14 10V12.6667C14 13.0203 13.8595 13.3594 13.6095 13.6095C13.3594 13.8595 13.0203 14 12.6667 14H3.33333C2.97971 14 2.64057 13.8595 2.39052 13.6095C2.14048 13.3594 2 13.0203 2 12.6667V10" stroke="#fff" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M4.66406 6.66699L7.9974 10.0003L11.3307 6.66699" stroke="#fff" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M8 10V2" stroke="#fff" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
            </svg> Export
          </button>
        </div>

        <div class="custdash-toolbar" id="custdashToolbar">
          <div class="custdash-search-wrap">
            <span class="custdash-search-icon">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none">
                <path d="M21 21L16.65 16.65M18 11C18 14.866 14.866 18 11 18C7.13401 18 4 14.866 4 11C4 7.13401 7.13401 4 11 4C14.866 4 18 7.13401 18 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg>
            </span>
            <input type="text" class="custdash-search-input" id="managefirmMainSearch" placeholder="Search customers...">
          </div>

        </div>


        <!-- TABLE -->
        <div class="custdash-table-card">
          <div class="custdash-table-scroll">

            <table class="custdash-table" id="customerTable">
              <thead>
                <tr>
                  <th>PRODUCT</th>
                  <th>INVOICE NUMBER</th>
                  <th>CUSTOMER</th>
                  <th>WEIGHT</th>
                  <th>AMOUNT</th>
                  <th>DATE</th>
                </tr>
              </thead>

              <tbody>
                <tr>
                  <td>Diamond Ring</td>
                  <td>INV-2024-001</td>
                  <td>Rajesh Kumar</td>
                  <td>5.2g</td>
                  <td>₹1,25,000</td>
                  <td>2026-03-11</td>
                </tr>

                <tr>
                  <td>Gold Necklace</td>
                  <td>INV-2024-002</td>
                  <td>Priya Sharma</td>
                  <td>28.5g</td>
                  <td>₹1,45,000</td>
                  <td>2026-03-11</td>
                </tr>

                <tr>
                  <td>Silver Bracelet</td>
                  <td>INV-2024-003</td>
                  <td>Amit Patel</td>
                  <td>12.3g</td>
                  <td>₹8,500</td>
                  <td>2026-03-10</td>
                </tr>

                <tr>
                  <td>Diamond Earrings</td>
                  <td>INV-2024-004</td>
                  <td>Neha Singh</td>
                  <td>4.8g</td>
                  <td>₹85,000</td>
                  <td>2026-03-10</td>
                </tr>
              </tbody>
            </table>

          </div>
        </div>

      </div>
</div>

</main>
</div>
<?php include 'includes/footer.php'; ?>