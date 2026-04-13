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
            <h2 class="custdash-heading">Stock Summary</h2>
            <p class="custdash-subtext">Overview of inventory movement</p>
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

      </div>
      <div class="custdash-stats">

        <!-- CARD 1 -->
        <div class="custdash-stat-card">
          <div class="custdash-stat-content">
            <p class="custdash-stat-title">Total Items</p>
            <h3 class="custdash-stat-value">248</h3>
          </div>
          <div class="custdash-stat-icon blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M11 21.7299C11.304 21.9054 11.6489 21.9979 12 21.9979C12.3511 21.9979 12.696 21.9054 13 21.7299L20 17.7299C20.3037 17.5545 20.556 17.3024 20.7315 16.9987C20.9071 16.6951 20.9996 16.3506 21 15.9999V7.9999C20.9996 7.64918 20.9071 7.30471 20.7315 7.00106C20.556 6.69742 20.3037 6.44526 20 6.2699L13 2.2699C12.696 2.09437 12.3511 2.00195 12 2.00195C11.6489 2.00195 11.304 2.09437 11 2.2699L4 6.2699C3.69626 6.44526 3.44398 6.69742 3.26846 7.00106C3.09294 7.30471 3.00036 7.64918 3 7.9999V15.9999C3.00036 16.3506 3.09294 16.6951 3.26846 16.9987C3.44398 17.3024 3.69626 17.5545 4 17.7299L11 21.7299Z" stroke="#3FA9F5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M12 22V12" stroke="#3FA9F5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M3.28906 7L11.9991 12L20.7091 7" stroke="#3FA9F5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M7.5 4.26953L16.5 9.41953" stroke="#3FA9F5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>

          </div>
        </div>

        <!-- CARD 2 -->
        <div class="custdash-stat-card">
          <div class="custdash-stat-content">
            <p class="custdash-stat-title">Total Weight</p>
            <h3 class="custdash-stat-value">2,458g</h3>
          </div>
          <div class="custdash-stat-icon purple">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M22 7L13.5 15.5L8.5 10.5L2 17" stroke="#9810FA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M16 7H22V13" stroke="#9810FA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>

          </div>
        </div>

        <!-- CARD 3 -->
        <div class="custdash-stat-card">
          <div class="custdash-stat-content">
            <p class="custdash-stat-title">Total Stock Value</p>
            <h3 class="custdash-stat-value">₹12,45,000</h3>
          </div>
          <div class="custdash-stat-icon green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2V22" stroke="#00A63E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M17 5H9.5C8.57174 5 7.6815 5.36875 7.02513 6.02513C6.36875 6.6815 6 7.57174 6 8.5C6 9.42826 6.36875 10.3185 7.02513 10.9749C7.6815 11.6313 8.57174 12 9.5 12H14.5C15.4283 12 16.3185 12.3687 16.9749 13.0251C17.6313 13.6815 18 14.5717 18 15.5C18 16.4283 17.6313 17.3185 16.9749 17.9749C16.3185 18.6313 15.4283 19 14.5 19H6" stroke="#00A63E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>

          </div>
        </div>

      </div>

      <!-- TABLE -->
      <div class="custdash-table-card">
        <div class="custdash-table-scroll">

          <table class="custdash-table" id="customerTable">
            <thead>
              <tr>
                <th>PRODUCT</th>
                <th>OPENING STOCK</th>
                <th>SOLD</th>
                <th>REMAINING</th>
              </tr>
            </thead>

            <tbody>
              <tr>
                <td>Diamond Ring</td>
                <td>20 units</td>
                <td>8 units</td>
                <td>12 units</td>
              </tr>

              <tr>
                <td>Gold Necklace</td>
                <td>15 units</td>
                <td>7 units</td>
                <td>8 units</td>
              </tr>

              <tr>
                <td>Diamond Earrings</td>
                <td>25 units</td>
                <td>10 units</td>
                <td>15 units</td>
              </tr>

              <tr>
                <td>Gold Bracelet</td>
                <td>18 units</td>
                <td>8 units</td>
                <td>10 units</td>
              </tr>

              <tr>
                <td>Silver Chain</td>
                <td>35 units</td>
                <td>10 units</td>
                <td>25 units</td>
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