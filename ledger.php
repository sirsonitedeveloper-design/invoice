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
          <div class="custdash-head-left">
            <h2 class="custdash-heading">Ledger</h2>
            <p class="custdash-subtext">View ledger entries</p>
          </div>

          <button class="custdash-add-btn">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M14 10V12.6667C14 13.0203 13.8595 13.3594 13.6095 13.6095C13.3594 13.8595 13.0203 14 12.6667 14H3.33333C2.97971 14 2.64057 13.8595 2.39052 13.6095C2.14048 13.3594 2 13.0203 2 12.6667V10" stroke="#fff" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M4.66406 6.66699L7.9974 10.0003L11.3307 6.66699" stroke="#fff" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M8 10V2" stroke="#fff" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
            </svg> Export
          </button>
        </div>

        <!-- TABLE -->
        <div class="custdash-table-card">
          <div class="custdash-table-scroll">
            <table class="custdash-table ledger-table">

              <thead>
                <tr>
                  <th>DATE</th>
                  <th>DESCRIPTION</th>
                  <th>DEBIT</th>
                  <th>CREDIT</th>
                  <th>BALANCE</th>
                </tr>
              </thead>

              <tbody>

                <tr>
                  <td>2026-03-11</td>
                  <td>Sale - Diamond Ring</td>
                  <td class="text-right">₹1,25,000</td>
                  <td class="text-right">₹0</td>
                  <td class="text-right">₹1,25,000</td>
                </tr>

                <tr>
                  <td>2026-03-11</td>
                  <td>Sale - Gold Necklace</td>
                  <td class="text-right">₹1,45,000</td>
                  <td class="text-right">₹0</td>
                  <td class="text-right">₹2,70,000</td>
                </tr>

                <tr>
                  <td>2026-03-10</td>
                  <td>Purchase - Raw Materials</td>
                  <td class="text-right">₹0</td>
                  <td class="text-right">₹85,000</td>
                  <td class="text-right">₹1,85,000</td>
                </tr>

                <tr>
                  <td>2026-03-10</td>
                  <td>Sale - Silver Bracelet</td>
                  <td class="text-right">₹8,500</td>
                  <td class="text-right">₹0</td>
                  <td class="text-right">₹1,93,500</td>
                </tr>

              </tbody>

            </table>
          </div>
        </div>

      </div>
    </section>
  </main>

</div>

<?php include 'includes/footer.php'; ?>