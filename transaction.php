
<?php include 'includes/header.php'; ?>
<!-------------purity.php---------------------->
<div class="managefirm-page">
    <?php include 'includes/sidebar.php'; ?>

    <main class="managefirm-main">
        <?php include 'includes/main.php'; ?>

        <div class="purity-page">
<div class="custtrx-page">
  <div class="custtrx-headbar">
    <h2 class="custtrx-page-title">Customer Transactions</h2>

    <div class="custtrx-head-actions">
      <button type="button" class="custtrx-icon-btn" id="custdashFilterBtn" title="Filter">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          <path d="M7 12H17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          <path d="M10 17H14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <span>Filter</span>
      </button>

      <button type="button" class="custtrx-icon-only" id="custtrxDownloadBtn" title="Download">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 4V14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          <path d="M8.5 10.5L12 14L15.5 10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M5 18H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
      </button>

      <button type="button" class="custtrx-icon-only" id="custtrxPrintBtn" title="Print">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M7 8V4H17V8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M7 16H6C4.89543 16 4 15.1046 4 14V11C4 9.89543 4.89543 9 6 9H18C19.1046 9 20 9.89543 20 11V14C20 15.1046 19.1046 16 18 16H17" stroke="currentColor" stroke-width="1.8"/>
          <path d="M7 13H17V20H7V13Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
        </svg>
      </button>
    </div>
  </div>

  <div class="custtrx-card">
    <div class="custtrx-card-top">
      <h3 class="custtrx-card-title">Transaction List</h3>

      <a href="transactionform.php" class="custtrx-add-btn" id="custtrxAddBtn">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle cx="12" cy="12" r="9" fill="rgba(255,255,255,.18)"></circle>
          <path d="M12 8V16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          <path d="M8 12H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <span>Add Transaction</span>
      </a>
    </div>

    <div class="custtrx-table-wrap" customerTable >
      <table class="custtrx-table">
        <thead>
          <tr>
            <th>
              <div class="custtrx-th-sort">
                <span>Date</span>
                <span class="custtrx-sort-icon">↕</span>
              </div>
            </th>
            <th>
              <div class="custtrx-th-sort">
                <span>Customer</span>
                <span class="custtrx-sort-icon">↕</span>
              </div>
            </th>
            <th>
              <div class="custtrx-th-sort">
                <span>Type</span>
                <span class="custtrx-sort-icon">↕</span>
              </div>
            </th>
            <th>
              <div class="custtrx-th-sort">
                <span>Method</span>
                <span class="custtrx-sort-icon">↕</span>
              </div>
            </th>
            <th>
              <div class="custtrx-th-sort">
                <span>Amount</span>
                <span class="custtrx-sort-icon">↕</span>
              </div>
            </th>
            <th>
              <div class="custtrx-th-sort">
                <span>Ref No</span>
                <span class="custtrx-sort-icon">↕</span>
              </div>
            </th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody id="custtrxTbody">
          <tr>
            <td>06-04-2026</td>
            <td><a href="#" class="custtrx-customer-link">rita</a></td>
            <td><span class="custtrx-badge custtrx-badge-refund">Advance Refund</span></td>
            <td>Cash</td>
            <td>₹12,000.00</td>
            <td>-</td>
            <td>
              <div class="custtrx-actions">
                <button type="button" class="custtrx-btn custtrx-btn-delete custtrx-delete-btn">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M9 4H15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M5 7H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M8 7V18C8 19.1046 8.89543 20 10 20H14C15.1046 20 16 19.1046 16 18V7" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M10 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M14 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                  </svg>
                  <span>Delete</span>
                </button>
              </div>
            </td>
          </tr>

          <tr>
            <td>06-04-2026</td>
            <td><a href="#" class="custtrx-customer-link">rita</a></td>
            <td><span class="custtrx-badge custtrx-badge-receipt">Advance Receipt</span></td>
            <td>Bank</td>
            <td>₹12,000.00</td>
            <td>jkl</td>
            <td>
              <div class="custtrx-actions">
                <a href="edit-transaction.php?id=2" class="custtrx-btn custtrx-btn-edit">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 20H8L18 10C18.5523 9.44772 18.5523 8.55228 18 8L16 6C15.4477 5.44772 14.5523 5.44772 14 6L4 16V20Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M13 7L17 11" stroke="currentColor" stroke-width="1.8"/>
                  </svg>
                  <span>Edit</span>
                </a>

                <button type="button" class="custtrx-btn custtrx-btn-delete custtrx-delete-btn">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M9 4H15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M5 7H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M8 7V18C8 19.1046 8.89543 20 10 20H14C15.1046 20 16 19.1046 16 18V7" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M10 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M14 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                  </svg>
                  <span>Delete</span>
                </button>
              </div>
            </td>
          </tr>

          <tr>
            <td>07-04-2026</td>
            <td><a href="#" class="custtrx-customer-link">rita</a></td>
            <td><span class="custtrx-badge custtrx-badge-receipt">Advance Receipt</span></td>
            <td>Cash</td>
            <td>₹5,000.00</td>
            <td>-</td>
            <td>
              <div class="custtrx-actions">
                <button type="button" class="custtrx-btn custtrx-btn-refund custtrx-refund-btn">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M9 8L5 12L9 16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6 12H14C16.7614 12 19 14.2386 19 17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                  </svg>
                  <span>Refund</span>
                </button>

                <a href="edit-transaction.php?id=3" class="custtrx-btn custtrx-btn-edit">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 20H8L18 10C18.5523 9.44772 18.5523 8.55228 18 8L16 6C15.4477 5.44772 14.5523 5.44772 14 6L4 16V20Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M13 7L17 11" stroke="currentColor" stroke-width="1.8"/>
                  </svg>
                  <span>Edit</span>
                </a>

                <button type="button" class="custtrx-btn custtrx-btn-delete custtrx-delete-btn">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M9 4H15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M5 7H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M8 7V18C8 19.1046 8.89543 20 10 20H14C15.1046 20 16 19.1046 16 18V7" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M10 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M14 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                  </svg>
                  <span>Delete</span>
                </button>
              </div>
            </td>
          </tr>

          <tr>
            <td>07-04-2026</td>
            <td><a href="#" class="custtrx-customer-link">rita</a></td>
            <td><span class="custtrx-badge custtrx-badge-refund">Advance Refund</span></td>
            <td>Cash</td>
            <td>₹14,000.00</td>
            <td>-</td>
            <td>
              <div class="custtrx-actions">
                <button type="button" class="custtrx-btn custtrx-btn-delete custtrx-delete-btn">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M9 4H15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M5 7H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M8 7V18C8 19.1046 8.89543 20 10 20H14C15.1046 20 16 19.1046 16 18V7" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M10 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M14 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                  </svg>
                  <span>Delete</span>
                </button>
              </div>
            </td>
          </tr>

          <tr>
            <td>07-04-2026</td>
            <td><a href="#" class="custtrx-customer-link">rita</a></td>
            <td><span class="custtrx-badge custtrx-badge-refund">Advance Refund</span></td>
            <td>Cash</td>
            <td>₹5,000.00</td>
            <td>-</td>
            <td>
              <div class="custtrx-actions">
                <button type="button" class="custtrx-btn custtrx-btn-delete custtrx-delete-btn">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M9 4H15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M5 7H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M8 7V18C8 19.1046 8.89543 20 10 20H14C15.1046 20 16 19.1046 16 18V7" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M10 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M14 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                  </svg>
                  <span>Delete</span>
                </button>
              </div>
            </td>
          </tr>

          <tr>
            <td>07-04-2026</td>
            <td><a href="#" class="custtrx-customer-link">rita</a></td>
            <td><span class="custtrx-badge custtrx-badge-receipt">Advance Receipt</span></td>
            <td>Cash</td>
            <td>₹5,000.00</td>
            <td>-</td>
            <td>
              <div class="custtrx-actions">
                <a href="edit-transaction.php?id=6" class="custtrx-btn custtrx-btn-edit">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4 20H8L18 10C18.5523 9.44772 18.5523 8.55228 18 8L16 6C15.4477 5.44772 14.5523 5.44772 14 6L4 16V20Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    <path d="M13 7L17 11" stroke="currentColor" stroke-width="1.8"/>
                  </svg>
                  <span>Edit</span>
                </a>

                <button type="button" class="custtrx-btn custtrx-btn-delete custtrx-delete-btn">
                  <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M9 4H15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M5 7H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M8 7V18C8 19.1046 8.89543 20 10 20H14C15.1046 20 16 19.1046 16 18V7" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M10 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M14 11V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                  </svg>
                  <span>Delete</span>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>