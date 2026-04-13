<?php include 'includes/header.php'; ?>
<!-------------transfer-details-page.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>

    <section class="txndet-page">

      <div class="txndet-topbar">
        <div class="txndet-topbar-left">
          <span class="txndet-topbar-iconwrap">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M7 7H17L16 12H8L7 7Z" stroke="white" stroke-width="1.7" stroke-linejoin="round" />
              <path d="M9 12V16H15V12" stroke="white" stroke-width="1.7" stroke-linejoin="round" />
              <circle cx="9" cy="18" r="1.4" fill="white" />
              <circle cx="15" cy="18" r="1.4" fill="white" />
            </svg>
          </span>

          <div class="txndet-topbar-text">
            <h2 class="txndet-topbar-title">Transaction Details</h2>
            <p class="txndet-topbar-subtitle">Complete transaction information</p>
          </div>
        </div>

        <a href="transaction-list.php" class="txndet-close" aria-label="Close">
          <svg viewBox="0 0 24 24" fill="none">
            <path d="M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            <path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg>
        </a>
      </div>

      <div class="txndet-content">
        <div class="txndet-body">

          <div class="txndet-head">
            <div class="txndet-head-left">
              <h1 class="txndet-main-id">TXN-001</h1>
              <p class="txndet-sub-id">Invoice: INV-2026-001</p>

              <div class="txndet-badges">
                <span class="txndet-badge txndet-badge-green">Completed</span>
                <span class="txndet-badge txndet-badge-blue">Card</span>
              </div>
            </div>

            <div class="txndet-head-right">
              <p class="txndet-head-label">Total Amount</p>
              <p class="txndet-head-amount">₹1,23,750</p>
            </div>
          </div>

          <div class="txndet-stat-grid">
            <div class="txndet-stat-card txndet-stat-blue">
              <div class="txndet-stat-top">
                <svg viewBox="0 0 24 24" fill="none">
                  <rect x="5" y="6" width="14" height="13" rx="2" stroke="currentColor" stroke-width="1.8" />
                  <path d="M8 4V8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M16 4V8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M5 10H19" stroke="currentColor" stroke-width="1.8" />
                </svg>
                <span>Date</span>
              </div>
              <div class="txndet-stat-value">2026-03-11</div>
            </div>

            <div class="txndet-stat-card txndet-stat-green">
              <div class="txndet-stat-top">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M12 5V19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M15 8.2C15 7.1 13.7 6.2 12 6.2C10.3 6.2 9 7.1 9 8.2C9 11 15 10 15 12.8C15 13.9 13.7 14.8 12 14.8C10.3 14.8 9 13.9 9 12.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                <span>Subtotal</span>
              </div>
              <div class="txndet-stat-value">₹1,25,000</div>
            </div>

            <div class="txndet-stat-card txndet-stat-purple">
              <div class="txndet-stat-top">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M7 5H17V19H7V5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M9.5 9H14.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M9.5 12H14.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M9.5 15H13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                <span>Tax</span>
              </div>
              <div class="txndet-stat-value">₹3,750</div>
            </div>

            <div class="txndet-stat-card txndet-stat-yellow">
              <div class="txndet-stat-top">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M8 7H14L18 11L14 15H8V7Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <circle cx="10.5" cy="10.5" r="1" fill="currentColor" />
                </svg>
                <span>Discount</span>
              </div>
              <div class="txndet-stat-value">₹5,000</div>
            </div>
          </div>

          <div class="txndet-info-grid">
            <div class="txndet-info-box">
              <h3 class="txndet-section-title">
                <svg viewBox="0 0 24 24" fill="none">
                  <circle cx="12" cy="8" r="3" stroke="currentColor" stroke-width="1.8" />
                  <path d="M6.5 18C7.4 15.9 9.35 14.5 12 14.5C14.65 14.5 16.6 15.9 17.5 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                Customer Information
              </h3>

              <div class="txndet-info-list">
                <div class="txndet-info-row-single">
                  <p class="txndet-info-label">Customer Name</p>
                  <p class="txndet-info-value">Rajesh Kumar</p>
                </div>
                <div class="txndet-info-row-single">
                  <p class="txndet-info-label">Email</p>
                  <p class="txndet-info-value">rajesh.kumar@email.com</p>
                </div>
                <div class="txndet-info-row-single">
                  <p class="txndet-info-label">Phone</p>
                  <p class="txndet-info-value">+91 98765 43210</p>
                </div>
                <div class="txndet-info-row-single">
                  <p class="txndet-info-label">Address</p>
                  <p class="txndet-info-value">123 MG Road, Bangalore, Karnataka 560001</p>
                </div>
              </div>
            </div>

            <div class="txndet-info-box">
              <h3 class="txndet-section-title">
                <svg viewBox="0 0 24 24" fill="none">
                  <rect x="5" y="7" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.8" />
                  <path d="M5 10H19" stroke="currentColor" stroke-width="1.8" />
                </svg>
                Payment Information
              </h3>

              <div class="txndet-info-list">
                <div class="txndet-info-row">
                  <div>
                    <p class="txndet-info-label">Payment Method</p>
                  </div>
                  <div class="txndet-info-right">
                    <p class="txndet-info-value">Credit Card</p>
                  </div>
                </div>

                <div class="txndet-info-row">
                  <div>
                    <p class="txndet-info-label">Card Number</p>
                  </div>
                  <div class="txndet-info-right">
                    <p class="txndet-info-value">**** **** **** 4532</p>
                  </div>
                </div>

                <div class="txndet-info-row">
                  <div>
                    <p class="txndet-info-label">Bank Name</p>
                  </div>
                  <div class="txndet-info-right">
                    <p class="txndet-info-value">HDFC Bank</p>
                  </div>
                </div>

                <div class="txndet-info-row">
                  <div>
                    <p class="txndet-info-label">Transaction ID</p>
                  </div>
                  <div class="txndet-info-right">
                    <p class="txndet-info-value">TXN-CARD-20260311-861</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="txndet-divider"></div>

          <div class="txndet-table-wrap">
            <h3 class="txndet-section-title">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M6 7H18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                <path d="M6 12H18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                <path d="M6 17H18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
              </svg>
              Items Purchased
            </h3>

            <table class="txndet-table">
              <thead>
                <tr>
                  <th style="width: 28%;">Item</th>
                  <th style="width: 25%;">SKU</th>
                  <th style="width: 12%;">Qty</th>
                  <th style="width: 15%;">Weight</th>
                  <th style="width: 20%;">Price</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Diamond Ring</td>
                  <td>DR-2826-001</td>
                  <td>1</td>
                  <td>5.2g</td>
                  <td>₹1,25,000</td>
                </tr>
              </tbody>
            </table>

            <div class="txndet-summary">
              <div class="txndet-summary-row">
                <span>Subtotal</span>
                <strong>₹1,25,000</strong>
              </div>
              <div class="txndet-summary-row">
                <span>Tax (GST)</span>
                <strong>₹3,750</strong>
              </div>
              <div class="txndet-summary-row txndet-summary-discount">
                <span>Discount</span>
                <strong>-₹5,000</strong>
              </div>
            </div>
          </div>

          <div class="txndet-footer">
            <a href="transaction-list.php" class="txndet-btn txndet-btn-close">Close</a>
            <a href="print-transaction.php" class="txndet-btn txndet-btn-print">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M7 8V4H17V8" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                <rect x="6" y="14" width="12" height="6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                <rect x="4" y="8" width="16" height="8" rx="2" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
              </svg>
              Print Invoice
            </a>
          </div>

        </div>
      </div>

    </section>
  </main>
</div>
<!----------------transfer-details-page.php---------------------->
<?php include 'includes/footer.php'; ?>