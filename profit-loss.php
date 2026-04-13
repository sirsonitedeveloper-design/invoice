<?php include 'includes/header.php'; ?>
<!-------------profit-loss.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>
  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
    <section class="plstmt-page">
      <div class="plstmt-wrap">

        <div class="plstmt-head">
          <div class="plstmt-headleft">
            <h1 class="plstmt-title">Profit &amp; Loss</h1>
            <p class="plstmt-subtitle">Financial performance statement</p>
          </div>

          <button type="button" class="plstmt-export">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M12 4V14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
              <path d="M8 10L12 14L16 10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M5 19H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            </svg>
            Export
          </button>
        </div>

        <div class="plstmt-card">
          <h2 class="plstmt-cardtitle">Income Statement</h2>

          <table class="plstmt-table">
            <tbody>
              <tr class="plstmt-mainrow">
                <td>Revenue</td>
                <td></td>
              </tr>
              <tr class="plstmt-subrow">
                <td>Sales Revenue</td>
                <td>₹15,45,000</td>
              </tr>
              <tr class="plstmt-totalrow">
                <td>Total Revenue</td>
                <td>₹15,45,000</td>
              </tr>

              <tr class="plstmt-mainrow">
                <td>Cost of Goods Sold</td>
                <td></td>
              </tr>
              <tr class="plstmt-subrow">
                <td>Raw Materials</td>
                <td>₹6,50,000</td>
              </tr>
              <tr class="plstmt-subrow">
                <td>Labor Cost</td>
                <td>₹1,20,000</td>
              </tr>
              <tr class="plstmt-totalrow">
                <td>Total COGS</td>
                <td>₹7,70,000</td>
              </tr>

              <tr class="plstmt-highlight">
                <td>Gross Profit</td>
                <td>₹7,75,000</td>
              </tr>

              <tr class="plstmt-mainrow">
                <td>Operating Expenses</td>
                <td></td>
              </tr>
              <tr class="plstmt-subrow">
                <td>Rent</td>
                <td>₹25,000</td>
              </tr>
              <tr class="plstmt-subrow">
                <td>Salaries</td>
                <td>₹1,50,000</td>
              </tr>
              <tr class="plstmt-subrow">
                <td>Utilities</td>
                <td>₹3,500</td>
              </tr>
              <tr class="plstmt-totalrow">
                <td>Total Expenses</td>
                <td>₹1,78,500</td>
              </tr>

              <tr class="plstmt-netrow">
                <td>Net Profit</td>
                <td>₹5,96,500</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="plstmt-card">
          <h2 class="plstmt-cardtitle">Monthly Profit Trend</h2>
          <div class="plstmt-chartbox">
            <canvas id="plstmtProfitChart" class="plstmt-chartcanvas"></canvas>
          </div>
        </div>

      </div>
    </section>
  </main>
</div>
<?php include 'includes/footer.php'; ?>