<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Invoice Dashboard Card</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: #fff;
      font-family: Inter, "Segoe UI", Arial, sans-serif;
      color: #1f2937;
      padding: 18px;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      text-rendering: optimizeLegibility;
    }

    .invdash-wrap {
      width: 100%;
      max-width: 1120px;
      margin: 0 auto;
      background: #f5f7fb;
      border: 1px solid #e4e8f1;
      border-radius: 0;
      padding: 0;
    }

    .invdash-box {
      padding: 18px 18px 12px;
    }

    .invdash-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 16px;
    }

    .invdash-title {
      font-size: 23px;
      line-height: 1.3;
      font-weight: 700;
      color: #1f2937;
      margin-bottom: 3px;
    }

    .invdash-subtitle {
      font-size: 14px;
      line-height: 1.5;
      color: #98a2b3;
      font-weight: 500;
    }

    .invdash-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }

    .invdash-btn {
      height: 38px;
      border-radius: 8px;
      padding: 0 15px;
      border: 1px solid #7c5cff;
      background: #ffffff;
      color: #7c5cff;
      font-size: 13px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      text-decoration: none;
      cursor: pointer;
      transition: 0.2s ease;
      white-space: nowrap;
    }

    .invdash-btn svg {
      width: 14px;
      height: 14px;
      stroke: currentColor;
      flex-shrink: 0;
    }

    .invdash-btn-primary {
      background: linear-gradient(180deg, #7c5cff 0%, #6b4df6 100%);
      color: #ffffff;
      border-color: #7c5cff;
      box-shadow: 0 6px 14px rgba(124, 92, 255, 0.18);
    }

    .invdash-grid-two {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 14px;
    }

    .invdash-card {
      background: #ffffff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
      padding: 16px 16px 14px;
    }

    .invdash-card-head {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 16px;
    }

    .invdash-icon {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      background: #f1ebff;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #8b6cff;
      flex-shrink: 0;
    }

    .invdash-icon svg {
      width: 15px;
      height: 15px;
      stroke: currentColor;
    }

    .invdash-card-title {
      font-size: 14px;
      line-height: 1.4;
      font-weight: 700;
      color: #1f2937;
    }

    .invdash-mini-label {
      font-size: 13px;
      line-height: 1.5;
      color: #98a2b3;
      font-weight: 500;
      margin-bottom: 5px;
    }

    .invdash-mini-value {
      font-size: 14px;
      line-height: 1.5;
      color: #1f2937;
      font-weight: 700;
    }

    .invdash-mini-text {
      font-size: 14px;
      line-height: 1.6;
      color: #4b5563;
      font-weight: 500;
    }

    .invdash-company-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 12px;
    }

    .invdash-company-bottom {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: 4px;
    }

    .invdash-detail-list {
      display: grid;
      gap: 12px;
    }

    .invdash-detail-row {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 12px;
      align-items: center;
      padding-bottom: 8px;
      border-bottom: 1px solid #f0f2f6;
    }

    .invdash-detail-row:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .invdash-detail-key {
      font-size: 13px;
      line-height: 1.5;
      color: #98a2b3;
      font-weight: 500;
    }

    .invdash-detail-val {
      font-size: 14px;
      line-height: 1.45;
      color: #1f2937;
      font-weight: 700;
      text-align: right;
    }

    .invdash-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 50px;
      height: 24px;
      padding: 0 10px;
      border-radius: 999px;
      background: #1fb878;
      color: #ffffff;
      font-size: 13px;
      line-height: 1;
      font-weight: 700;
    }

    .invdash-customer-grid {
      display: grid;
      grid-template-columns: 1.05fr 1.2fr 1fr;
      gap: 16px;
    }

    .invdash-table-card {
      margin-bottom: 14px;
    }

    .invdash-table-wrap {
      width: 100%;
      overflow-x: auto;
    }

    .invdash-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 860px;
      table-layout: fixed;
    }

    .invdash-table thead th {
      font-size: 13px;
      line-height: 1.4;
      color: #7c5cff;
      font-weight: 700;
      text-transform: uppercase;
      padding: 0 10px 14px;
      border-bottom: 1px solid #eceff4;
      letter-spacing: 0.02em;
      vertical-align: middle;
      white-space: nowrap;
    }

    .invdash-table thead th:first-child {
      text-align: left;
    }

    .invdash-table thead th:not(:first-child):not(:nth-last-child(-n+2)) {
      text-align: center;
    }

    .invdash-table thead th:nth-last-child(-n+2) {
      text-align: right;
    }

    .invdash-table td {
      padding: 14px 10px;
      border-bottom: 1px solid #eef1f5;
      vertical-align: top;
      font-size: 14px;
      line-height: 1.5;
      color: #4b5563;
      font-weight: 500;
    }

    .invdash-table tbody tr:last-child td {
      border-bottom: none;
      padding-bottom: 2px;
    }

    .invdash-prod-name {
      font-size: 14px;
      line-height: 1.45;
      font-weight: 700;
      color: #1f2937;
      margin-bottom: 4px;
    }

    .invdash-prod-meta {
      font-size: 13px;
      line-height: 1.5;
      color: #98a2b3;
      font-weight: 500;
    }

    .invdash-center {
      text-align: center;
    }

    .invdash-right {
      text-align: right;
    }

    .invdash-amt {
      font-weight: 700;
      color: #1f2937;
    }

    .invdash-bottom-grid {
      display: grid;
      grid-template-columns: 1.85fr 1fr;
      gap: 14px;
      align-items: stretch;
    }

    .invdash-pay-grid {
      display: grid;
      gap: 14px;
    }

    .invdash-note-block {
      margin-top: 12px;
    }

    .invdash-summary-list {
      display: grid;
      gap: 0;
      margin-top: 4px;
    }

    .invdash-summary-row {
      display: grid;
      grid-template-columns: 1fr auto;
      gap: 10px;
      align-items: center;
      padding: 11px 0;
      border-bottom: 1px solid #f0f2f6;
    }

    .invdash-summary-row:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .invdash-summary-key {
      font-size: 13px;
      line-height: 1.5;
      color: #98a2b3;
      font-weight: 500;
    }

    .invdash-summary-val {
      font-size: 14px;
      line-height: 1.45;
      color: #1f2937;
      font-weight: 700;
      text-align: right;
    }

    .invdash-summary-red {
      color: #ef4444;
    }

    .invdash-total-box {
      margin-top: 12px;
      background: linear-gradient(180deg, #7c5cff 0%, #6b4df6 100%);
      border-radius: 10px;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      color: #ffffff;
      box-shadow: 0 10px 18px rgba(124, 92, 255, 0.18);
    }

    .invdash-total-box span {
      font-size: 13px;
      line-height: 1.4;
      font-weight: 700;
    }

    .invdash-total-box strong {
      font-size: 28px;
      line-height: 1;
      font-weight: 800;
      color: #ffffff;
    }

    .invdash-footer {
      text-align: center;
      padding: 4px 18px 14px;
      font-size: 13px;
      line-height: 1.5;
      color: #929293;
      font-weight: 500;
    }

    @media (max-width: 991px) {
      .invdash-grid-two,
      .invdash-bottom-grid,
      .invdash-customer-grid {
        grid-template-columns: 1fr;
      }

      .invdash-top {
        flex-direction: column;
        align-items: flex-start;
      }

      .invdash-actions {
        width: 100%;
        flex-wrap: wrap;
      }
    }

    @media (max-width: 640px) {
      body {
        padding: 10px;
      }

      .invdash-box {
        padding: 14px 14px 10px;
      }

      .invdash-card {
        padding: 14px;
      }

      .invdash-company-bottom {
        grid-template-columns: 1fr;
      }

      .invdash-btn {
        width: 100%;
      }

      .invdash-actions {
        flex-direction: column;
        align-items: stretch;
      }

      .invdash-title {
        font-size: 16px;
      }

      .invdash-total-box strong {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>
  <div class="invdash-wrap">
    <div class="invdash-box">
      <div class="invdash-top">
        <div>
          <div class="invdash-title">Invoice #INV-2026-0342</div>
          <div class="invdash-subtitle">Created on March 13, 2026</div>
        </div>

        <div class="invdash-actions">
          <a href="#" class="invdash-btn">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M4 20H8L18.5 9.5C19.3284 8.67157 19.3284 7.32843 18.5 6.5C17.6716 5.67157 16.3284 5.67157 15.5 6.5L5 17V20Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M13.5 8.5L16.5 11.5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Edit Invoice
          </a>

          <a href="#" class="invdash-btn invdash-btn-primary">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M12 3V15" stroke-width="1.8" stroke-linecap="round"/>
              <path d="M7 10L12 15L17 10" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M5 19H19" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            Download PDF
          </a>
        </div>
      </div>

      <div class="invdash-grid-two">
        <div class="invdash-card">
          <div class="invdash-card-head">
            <div class="invdash-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <rect x="6" y="3" width="12" height="18" rx="2" stroke-width="1.8"/>
                <path d="M9 7H15" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M9 11H15" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M9 15H13" stroke-width="1.8" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="invdash-card-title">Company Details</div>
          </div>

          <div class="invdash-company-grid">
            <div>
              <div class="invdash-mini-label">Company Name</div>
              <div class="invdash-mini-value">Shree Jewellers Pvt Ltd</div>
            </div>

            <div>
              <div class="invdash-mini-label">Address</div>
              <div class="invdash-mini-text">
                123 MG Road, Commercial Street<br>
                Bangalore, Karnataka 560001
              </div>
            </div>

            <div class="invdash-company-bottom">
              <div>
                <div class="invdash-mini-label">GSTIN</div>
                <div class="invdash-mini-value">29ABCDE1234F1Z5</div>
              </div>

              <div>
                <div class="invdash-mini-label">Phone</div>
                <div class="invdash-mini-value">+91 80 1234 5678</div>
              </div>
            </div>
          </div>
        </div>

        <div class="invdash-card">
          <div class="invdash-card-head">
            <div class="invdash-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <rect x="5" y="4" width="14" height="16" rx="2" stroke-width="1.8"/>
                <path d="M8 8H16" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M8 12H16" stroke-width="1.8" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="invdash-card-title">Invoice Details</div>
          </div>

          <div class="invdash-detail-list">
            <div class="invdash-detail-row">
              <div class="invdash-detail-key">Invoice Number</div>
              <div class="invdash-detail-val">INV-2026-0342</div>
            </div>

            <div class="invdash-detail-row">
              <div class="invdash-detail-key">Invoice Date</div>
              <div class="invdash-detail-val">March 13, 2026</div>
            </div>

            <div class="invdash-detail-row">
              <div class="invdash-detail-key">Due Date</div>
              <div class="invdash-detail-val">March 20, 2026</div>
            </div>

            <div class="invdash-detail-row">
              <div class="invdash-detail-key">Payment Status</div>
              <div class="invdash-detail-val"><span class="invdash-badge">Paid</span></div>
            </div>
          </div>
        </div>
      </div>

      <div class="invdash-card">
        <div class="invdash-card-head">
          <div class="invdash-icon">
            <svg viewBox="0 0 24 24" fill="none">
              <circle cx="12" cy="8" r="3" stroke-width="1.8"/>
              <path d="M6 19C6 15.6863 8.68629 13 12 13C15.3137 13 18 15.6863 18 19" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
          </div>
          <div class="invdash-card-title">Customer Details</div>
        </div>

        <div class="invdash-customer-grid">
          <div>
            <div class="invdash-mini-label">Customer Name</div>
            <div class="invdash-mini-value">Mrs. Priya Sharma</div>
          </div>

          <div>
            <div class="invdash-mini-label">Address</div>
            <div class="invdash-mini-text">
              45 Koramangala Layout<br>
              Bangalore, Karnataka 560034
            </div>
          </div>

          <div>
            <div class="invdash-mini-label">Contact Information</div>
            <div class="invdash-mini-text">
              +91 98765 43210<br>
              priya.sharma@email.com
            </div>
          </div>
        </div>
      </div>

      <div class="invdash-card invdash-table-card">
        <div class="invdash-card-head">
          <div class="invdash-icon">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M4 7H20" stroke-width="1.8" stroke-linecap="round"/>
              <path d="M7 4V20" stroke-width="1.8" stroke-linecap="round"/>
              <path d="M17 4V20" stroke-width="1.8" stroke-linecap="round"/>
              <path d="M4 17H20" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
          </div>
          <div class="invdash-card-title">Products</div>
        </div>

        <div class="invdash-table-wrap">
          <table class="invdash-table">
            <thead>
              <tr>
                <th style="width:28%;">Description</th>
                <th style="width:16%;" class="invdash-center">SKU</th>
                <th style="width:12%;" class="invdash-center">HSN</th>
                <th style="width:8%;" class="invdash-center">Qty</th>
                <th style="width:16%;" class="invdash-right">Rate</th>
                <th style="width:20%;" class="invdash-right">Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <div class="invdash-prod-name">Diamond Ring</div>
                  <div class="invdash-prod-meta">18K Gold, 1ct Diamond</div>
                </td>
                <td class="invdash-prod-meta invdash-center">DR-2026-001</td>
                <td class="invdash-prod-meta invdash-center">71131990</td>
                <td class="invdash-center">1</td>
                <td class="invdash-right">₹1,25,000</td>
                <td class="invdash-right invdash-amt">₹1,25,000</td>
              </tr>

              <tr>
                <td>
                  <div class="invdash-prod-name">Gold Necklace</div>
                  <div class="invdash-prod-meta">22K Gold, 45.8g</div>
                </td>
                <td class="invdash-prod-meta invdash-center">GN-2026-045</td>
                <td class="invdash-prod-meta invdash-center">71131910</td>
                <td class="invdash-center">1</td>
                <td class="invdash-right">₹85,000</td>
                <td class="invdash-right invdash-amt">₹85,000</td>
              </tr>

              <tr>
                <td>
                  <div class="invdash-prod-name">Pearl Earrings</div>
                  <div class="invdash-prod-meta">18K Gold with Pearls</div>
                </td>
                <td class="invdash-prod-meta invdash-center">PE-2026-123</td>
                <td class="invdash-prod-meta invdash-center">71162000</td>
                <td class="invdash-center">1</td>
                <td class="invdash-right">₹35,000</td>
                <td class="invdash-right invdash-amt">₹35,000</td>
              </tr>

              <tr>
                <td>
                  <div class="invdash-prod-name">Gold Bangles (Pair)</div>
                  <div class="invdash-prod-meta">22K Gold, 28.4g</div>
                </td>
                <td class="invdash-prod-meta invdash-center">GB-2026-078</td>
                <td class="invdash-prod-meta invdash-center">71131910</td>
                <td class="invdash-center">2</td>
                <td class="invdash-right">₹40,000</td>
                <td class="invdash-right invdash-amt">₹80,000</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="invdash-bottom-grid">
        <div class="invdash-card">
          <div class="invdash-card-head">
            <div class="invdash-icon">
              <svg viewBox="0 0 24 24" fill="none">
                <rect x="4" y="6" width="16" height="12" rx="2" stroke-width="1.8"/>
                <path d="M4 10H20" stroke-width="1.8" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="invdash-card-title">Payment Information</div>
          </div>

          <div class="invdash-pay-grid">
            <div>
              <div class="invdash-mini-label">Payment Method</div>
              <div class="invdash-mini-value">Bank Transfer - HDFC Bank</div>
              <div class="invdash-mini-text">Account: ****6789</div>
            </div>

            <div>
              <div class="invdash-mini-label">Transaction ID</div>
              <div class="invdash-mini-value">TXN20260313AB456</div>
            </div>

            <div class="invdash-note-block">
              <div class="invdash-mini-label">Notes</div>
              <div class="invdash-mini-text">
                Thank you for your business. All items come with a 1-year warranty and free
                maintenance for the first 6 months.
              </div>
            </div>
          </div>
        </div>

        <div class="invdash-card">
          <div class="invdash-card-title" style="margin-bottom: 12px;">Payment Summary</div>

          <div class="invdash-summary-list">
            <div class="invdash-summary-row">
              <div class="invdash-summary-key">Subtotal</div>
              <div class="invdash-summary-val">₹3,25,000</div>
            </div>

            <div class="invdash-summary-row">
              <div class="invdash-summary-key">CGST (1.5%)</div>
              <div class="invdash-summary-val">₹4,875</div>
            </div>

            <div class="invdash-summary-row">
              <div class="invdash-summary-key">SGST (1.5%)</div>
              <div class="invdash-summary-val">₹4,875</div>
            </div>

            <div class="invdash-summary-row">
              <div class="invdash-summary-key">Discount (5%)</div>
              <div class="invdash-summary-val invdash-summary-red">−₹16,250</div>
            </div>
          </div>

          <div class="invdash-total-box">
            <span>Total Amount</span>
            <strong>₹3,18,500</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="invdash-footer">
      This is a computer-generated invoice. For any queries, contact info@shreejewellers.com
    </div>
  </div>
</body>
</html>