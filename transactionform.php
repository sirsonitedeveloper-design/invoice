
<?php include 'includes/header.php'; ?>
<!-------------purity.php---------------------->
<div class="managefirm-page">
    <?php include 'includes/sidebar.php'; ?>

    <main class="managefirm-main">
        <?php include 'includes/main.php'; ?>

        <div class="purity-page">
<div class="newcusttrx-page">
  <div class="newcusttrx-topbar">
    <h2 class="newcusttrx-title">New Customer Transaction</h2>

    <div class="newcusttrx-top-actions">
      <button type="button" class="newcusttrx-topbtn newcusttrx-topbtn-filter" id="newcusttrxFilterBtn" title="Filter">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          <path d="M7 12H17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          <path d="M10 17H14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <span>Filter</span>
      </button>

      <button type="button" class="newcusttrx-topicon" id="newcusttrxDownloadBtn" title="Download">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 4V14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          <path d="M8.5 10.5L12 14L15.5 10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M5 18H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
      </button>

      <button type="button" class="newcusttrx-topicon" id="newcusttrxPrintBtn" title="Print">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M7 8V4H17V8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M7 16H6C4.895 16 4 15.105 4 14V11C4 9.895 4.895 9 6 9H18C19.105 9 20 9.895 20 11V14C20 15.105 19.105 16 18 16H17" stroke="currentColor" stroke-width="1.8"/>
          <path d="M7 13H17V20H7V13Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        </svg>
      </button>
    </div>
  </div>

  <div class="newcusttrx-card">
    <form class="newcusttrx-form" id="newcusttrxForm" action="#" method="post">
      <div class="newcusttrx-grid">
        <div class="newcusttrx-field">
          <label class="newcusttrx-label" for="newcusttrxCustomer">Customer <span>*</span></label>
          <select class="newcusttrx-input" id="newcusttrxCustomer" name="customer" required>
            <option value="">-- Choose Customer --</option>
            <option value="rita">rita</option>
            <option value="priya">priya</option>
            <option value="neha">neha</option>
          </select>
        </div>

        <div class="newcusttrx-field">
          <label class="newcusttrx-label" for="newcusttrxDate">Transaction Date <span>*</span></label>
          <div class="newcusttrx-datewrap">
            <input class="newcusttrx-input newcusttrx-dateinput" type="date" id="newcusttrxDate" name="transaction_date" value="2026-04-09" required>
            <span class="newcusttrx-dateicon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none">
                <rect x="4" y="5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.8"/>
                <path d="M8 3V7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M16 3V7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M4 9H20" stroke="currentColor" stroke-width="1.8"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="newcusttrx-field">
          <label class="newcusttrx-label" for="newcusttrxType">Transaction Type <span>*</span></label>
          <select class="newcusttrx-input" id="newcusttrxType" name="transaction_type" required>
            <option selected>Advance Receipt (Money In)</option>
            <option>Advance Refund</option>
          </select>
        </div>

        <div class="newcusttrx-field">
          <label class="newcusttrx-label" for="newcusttrxMethod">Payment Method <span>*</span></label>
          <select class="newcusttrx-input" id="newcusttrxMethod" name="payment_method" required>
            <option selected>Cash</option>
            <option>Bank</option>
            <option>UPI</option>
            <option>Cheque</option>
          </select>
        </div>

        <div class="newcusttrx-field">
          <label class="newcusttrx-label" for="newcusttrxAmount">Amount <span>*</span></label>
          <input class="newcusttrx-input" type="number" step="0.01" min="0" id="newcusttrxAmount" name="amount" value="0.00" required>
        </div>

        <div class="newcusttrx-field">
          <label class="newcusttrx-label" for="newcusttrxRef">Reference No <small>(Cheque / UPID)</small></label>
          <input class="newcusttrx-input" type="text" id="newcusttrxRef" name="reference_no" placeholder="Ref No" value="Ref No">
        </div>
      </div>

      <div class="newcusttrx-field newcusttrx-field-full">
        <label class="newcusttrx-label" for="newcusttrxNarration">Narration</label>
        <textarea class="newcusttrx-textarea" id="newcusttrxNarration" name="narration" placeholder="Description/Notes">Description/Notes</textarea>
      </div>

      <div class="newcusttrx-actions">
        <button type="submit" class="newcusttrx-savebtn">Save Transaction</button>
        <button type="button" class="newcusttrx-cancelbtn" id="newcusttrxCancelBtn">Cancel</button>
      </div>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>