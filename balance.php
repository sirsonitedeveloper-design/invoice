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
            <h2 class="custdash-heading">Balance Sheet</h2>
            <p class="custdash-subtext">Financial position statement</p>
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

        <!-- BALANCE GRID -->
        <div class="balance-grid">

          <!-- ASSETS -->
          <div class="custdash-table-card balance-card">
            <h3 class="balance-title">Assets</h3>

            <div class="balance-row">
              <span>Cash in Hand</span>
              <span>₹2,45,000</span>
            </div>

            <div class="balance-row">
              <span>Bank Balance</span>
              <span>₹8,50,000</span>
            </div>

            <div class="balance-row">
              <span>Inventory</span>
              <span>₹12,45,000</span>
            </div>

            <div class="balance-row">
              <span>Accounts Receivable</span>
              <span>₹4,50,000</span>
            </div>

            <div class="balance-row">
              <span>Fixed Assets</span>
              <span>₹15,00,000</span>
            </div>

            <div class="balance-row total">
              <span>Total Assets</span>
              <span>₹42,90,000</span>
            </div>
          </div>

          <!-- LIABILITIES -->
          <div class="custdash-table-card balance-card">
            <h3 class="balance-title">Liabilities & Equity</h3>

            <div class="balance-row">
              <span>Accounts Payable</span>
              <span>₹3,15,000</span>
            </div>

            <div class="balance-row">
              <span>Short-term Loans</span>
              <span>₹5,00,000</span>
            </div>

            <div class="balance-row">
              <span>Long-term Loans</span>
              <span>₹10,00,000</span>
            </div>

            <div class="balance-row">
              <span>Owner's Equity</span>
              <span>₹24,75,000</span>
            </div>

            <div class="balance-row total">
              <span>Total Liabilities & Equity</span>
              <span>₹42,90,000</span>
            </div>
          </div>

        </div>

      </div>

    </section>
  </main>

</div>

<?php include 'includes/footer.php'; ?>