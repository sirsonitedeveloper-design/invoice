

<?php include 'includes/header.php'; ?>
<!-------------purity.php---------------------->
<div class="managefirm-page">
    <?php include 'includes/sidebar.php'; ?>

    <main class="managefirm-main">
        <?php include 'includes/main.php'; ?>
<div class="trialbalx-page">
  <div class="trialbalx-topbar">
    <h2 class="trialbalx-title">Trial Balance</h2>

    <div class="trialbalx-filters">
      <div class="trialbalx-filter-field">
        <label for="trialbalxFromDate">From Date</label>
        <div class="trialbalx-datewrap">
          <input type="date" id="trialbalxFromDate" class="trialbalx-date-input">
        </div>
      </div>

      <div class="trialbalx-filter-field">
        <label for="trialbalxToDate">To Date</label>
        <div class="trialbalx-datewrap">
          <input type="date" id="trialbalxToDate" class="trialbalx-date-input">
        </div>
      </div>

      <button type="button" class="trialbalx-btn trialbalx-btn-filter" id="trialbalxFilterBtn">Filter</button>
      <button type="button" class="trialbalx-btn trialbalx-btn-reset" id="trialbalxResetBtn">Reset</button>
    </div>
  </div>

  <div class="trialbalx-card">
    <div class="trialbalx-tablewrap">
      <table class="trialbalx-table">
        <thead>
          <tr>
            <th>Account Name</th>
            <th>Group</th>
            <th>Debit</th>
            <th>Credit</th>
          </tr>
        </thead>

        <tbody id="trialbalxTbody">
          <tr data-name="Stock" data-group="Assets" data-date="2026-04-01">
            <td><a href="#" class="trialbalx-link">Stock</a></td>
            <td>Assets</td>
            <td class="trialbalx-debit">766,208.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Cash in Hand" data-group="Assets" data-date="2026-04-02">
            <td><a href="#" class="trialbalx-link">Cash in Hand</a></td>
            <td>Assets</td>
            <td class="trialbalx-debit">131,018.63</td>
            <td class="trialbalx-credit">46,000.00</td>
          </tr>

          <tr data-name="Bank" data-group="Assets" data-date="2026-04-03">
            <td><a href="#" class="trialbalx-link">Bank</a></td>
            <td>Assets</td>
            <td class="trialbalx-debit">259,629.48</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="UPI Clearing" data-group="Assets" data-date="2026-04-04">
            <td><a href="#" class="trialbalx-link">UPI Clearing</a></td>
            <td>Assets</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">7,000.00</td>
          </tr>

          <tr data-name="Card Receivable" data-group="Assets" data-date="2026-04-05">
            <td><a href="#" class="trialbalx-link">Card Receivable</a></td>
            <td>Assets</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Sundry Debtors" data-group="Assets" data-date="2026-04-06">
            <td><a href="#" class="trialbalx-link">Sundry Debtors</a></td>
            <td>Assets</td>
            <td class="trialbalx-debit">15,000.00</td>
            <td class="trialbalx-credit">15,000.00</td>
          </tr>

          <tr data-name="Old Metal Received" data-group="Assets" data-date="2026-04-07">
            <td><a href="#" class="trialbalx-link">Old Metal Received</a></td>
            <td>Assets</td>
            <td class="trialbalx-debit">36,000.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Capital" data-group="Liabilities" data-date="2026-04-08">
            <td><a href="#" class="trialbalx-link">Capital</a></td>
            <td>Liabilities</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">766,208.00</td>
          </tr>

          <tr data-name="GST Output CGST" data-group="Liabilities" data-date="2026-04-09">
            <td><a href="#" class="trialbalx-link">GST Output CGST</a></td>
            <td>Liabilities</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">3,183.56</td>
          </tr>

          <tr data-name="GST Output SGST" data-group="Liabilities" data-date="2026-04-10">
            <td><a href="#" class="trialbalx-link">GST Output SGST</a></td>
            <td>Liabilities</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">3,183.56</td>
          </tr>

          <tr data-name="GST Output IGST" data-group="Liabilities" data-date="2026-04-11">
            <td><a href="#" class="trialbalx-link">GST Output IGST</a></td>
            <td>Liabilities</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Jewellery Sales" data-group="Income" data-date="2026-04-12">
            <td><a href="#" class="trialbalx-link">Jewellery Sales</a></td>
            <td>Income</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Gold Sales" data-group="Income" data-date="2026-04-13">
            <td><a href="#" class="trialbalx-link">Gold Sales</a></td>
            <td>Income</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">342,340.00</td>
          </tr>

          <tr data-name="Silver Sales" data-group="Income" data-date="2026-04-14" class="trialbalx-active-row">
            <td><a href="#" class="trialbalx-link">Silver Sales</a></td>
            <td>Income</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Diamond Sales" data-group="Income" data-date="2026-04-15">
            <td><a href="#" class="trialbalx-link">Diamond Sales</a></td>
            <td>Income</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Stone Sales" data-group="Income" data-date="2026-04-16">
            <td><a href="#" class="trialbalx-link">Stone Sales</a></td>
            <td>Income</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Packet Sales" data-group="Income" data-date="2026-04-17">
            <td><a href="#" class="trialbalx-link">Packet Sales</a></td>
            <td>Income</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">10,800.00</td>
          </tr>

          <tr data-name="Office Rent" data-group="Expenses" data-date="2026-04-18">
            <td><a href="#" class="trialbalx-link">Office Rent</a></td>
            <td>Expenses</td>
            <td class="trialbalx-debit">7,000.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Electricity Bill" data-group="Expenses" data-date="2026-04-19">
            <td><a href="#" class="trialbalx-link">Electricity Bill</a></td>
            <td>Expenses</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Salary" data-group="Expenses" data-date="2026-04-20">
            <td><a href="#" class="trialbalx-link">Salary</a></td>
            <td>Expenses</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Miscellaneous" data-group="Expenses" data-date="2026-04-21">
            <td><a href="#" class="trialbalx-link">Miscellaneous</a></td>
            <td>Expenses</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Bank / Card Charges" data-group="Expenses" data-date="2026-04-22">
            <td><a href="#" class="trialbalx-link">Bank / Card Charges</a></td>
            <td>Expenses</td>
            <td class="trialbalx-debit">0.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Discount Allowed" data-group="Expenses" data-date="2026-04-23">
            <td><a href="#" class="trialbalx-link">Discount Allowed</a></td>
            <td>Expenses</td>
            <td class="trialbalx-debit">3,689.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Dia/St/Pkt Discount Allowed" data-group="Expenses" data-date="2026-04-24">
            <td><a href="#" class="trialbalx-link">Dia/St/Pkt Discount Allowed</a></td>
            <td>Expenses</td>
            <td class="trialbalx-debit">120.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Making Discount Allowed" data-group="Expenses" data-date="2026-04-25">
            <td><a href="#" class="trialbalx-link">Making Discount Allowed</a></td>
            <td>Expenses</td>
            <td class="trialbalx-debit">50.00</td>
            <td class="trialbalx-credit">0.00</td>
          </tr>

          <tr data-name="Customer Advance" data-group="Liabilities" data-date="2026-04-26">
            <td><a href="#" class="trialbalx-link">Customer Advance</a></td>
            <td>Liabilities</td>
            <td class="trialbalx-debit">31,000.00</td>
            <td class="trialbalx-credit">56,000.00</td>
          </tr>

          <tr class="trialbalx-total-row" id="trialbalxTotalRow">
            <td></td>
            <td class="trialbalx-total-label">Total</td>
            <td class="trialbalx-total-debit" id="trialbalxTotalDebit">1,249,715.11</td>
            <td class="trialbalx-total-credit" id="trialbalxTotalCredit">1,249,715.12</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

