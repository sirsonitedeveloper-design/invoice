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
            <h2 class="custdash-heading">Available Stock</h2>
            <p class="custdash-subtext">View all available inventory</p>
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
            <input type="text" class="custdash-search-input" id="custdashSearchInput" placeholder="Search customers...">
          </div>

        </div>


        <!-- TABLE -->
        <div class="custdash-table-card">
          <div class="custdash-table-scroll">

            <table class="custdash-table" id="customerTable">

              <thead>
                <tr>
                  <th>PRODUCT NAME</th>
                  <th>CATEGORY</th>
                  <th>WEIGHT</th>
                  <th>STOCK QUANTITY</th>
                  <th>LOCATION</th>
                  <th>STATUS</th>
                </tr>
              </thead>

              <tbody>
                <tr>
                  <td>Diamond Ring</td>
                  <td>Rings</td>
                  <td>5.2g</td>
                  <td>12 units</td>
                  <td>Main Vault</td>
                  <td><span class="status3 available">Available</span></td>
                </tr>

                <tr>
                  <td>Gold Necklace</td>
                  <td>Necklaces</td>
                  <td>28.5g</td>
                  <td>8 units</td>
                  <td>Main Vault</td>
                  <td><span class="status3 available">Available</span></td>
                </tr>

                <tr>
                  <td>Diamond Earrings</td>
                  <td>Earrings</td>
                  <td>4.8g</td>
                  <td>15 units</td>
                  <td>Display Counter</td>
                  <td><span class="status3 available">Available</span></td>
                </tr>
                <tr>
                  <td>Gold Bracelet</td>
                  <td>Bracelets</td>
                  <td>12.3g</td>
                  <td>10 units</td>
                  <td>Main Vault</td>
                  <td><span class="status3 available">Available</span></td>
                </tr>

                <tr>
                  <td>Silver Chain</td>
                  <td>Chains</td>
                  <td>15.2g</td>
                  <td>25 units</td>
                  <td>Display Counter</td>
                  <td><span class="status3 available">Available</span></td>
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