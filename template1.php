<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Invoice</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: #efefef;
      font-family:Arial, Helvetica, sans-serif;
      color: #1f2937;
      font-size: 14px;
      line-height: 1.5;
    }

    .invx-page {
      width: 100%;
      padding: 16px;
      display: flex;
      justify-content: center;
    }

    .invx-card {
      width: 100%;
      max-width: 820px;
      background: #ffffff;
      border: 1px solid #dadada;
      border-radius: 8px;
      padding: 28px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }

    .invx-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 20px;
      padding-bottom: 24px;
      border-bottom: 1px solid #e9e9e9;
    }

    .invx-brand {
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }

    .invx-logo {
      width: 24px;
      height: 24px;
      min-width: 24px;
      border-radius: 5px;
      background: #e59c11;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 2px;
    }

    .invx-logo svg {
      width: 14px;
      height: 14px;
      fill: #ffffff;
    }

    .invx-brand-name {
      font-size: 16px;
      font-weight: 700;
      color: #1d2430;
      line-height: 1.3;
    }

    .invx-brand-sub {
      font-size: 14px;
      color: #9096a0;
      line-height: 1.3;
    }

    .invx-title {
      font-size: 25px;
      font-weight: 500;
      color: #2f3641;
      letter-spacing: 0.5px;
      line-height: 1.1;
    }

    .invx-main {
      padding-top: 20px;
    }

    .invx-info-grid {
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap: 40px;
      margin-bottom: 20px;
    }

    .invx-label {
      font-size: 14px;
      font-weight: 700;
      color: #232a35;
      text-transform: uppercase;
      margin-bottom: 12px;
    }

    .invx-from-name,
    .invx-bill-name {
      font-size: 15px;
      font-weight: 700;
      color: #1f2630;
      margin-bottom: 6px;
    }

    .invx-text {
      font-size: 14px;
      color: #6b7280;
      line-height: 1.7;
    }

    .invx-contact-list {
      list-style: none;
      margin-top: 10px;
    }

    .invx-contact-list li {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      font-size: 14px;
      color: #6b7280;
      line-height: 1.7;
      margin-bottom: 4px;
    }

    .invx-contact-list svg {
      width: 14px;
      height: 14px;
      stroke: #9aa1aa;
      margin-top: 3px;
      flex-shrink: 0;
    }

    .invx-detail-table {
      width: 100%;
      border-collapse: collapse;
    }

    .invx-detail-table td {
      padding: 6px 0;
      font-size: 14px;
      vertical-align: top;
    }

    .invx-detail-table td:first-child {
      color: #6b7280;
      width: 58%;
    }

    .invx-detail-table td:last-child {
      text-align: right;
      color: #202734;
      font-weight: 600;
    }

    .invx-status {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 4px;
      background: #dff4e8;
      color: #24945f;
      font-size: 14px;
      font-weight: 700;
      line-height: 1.2;
    }

    .invx-bill-box {
      border: 1px solid #ececec;
      border-radius: 8px;
      padding: 18px;
      margin-bottom: 20px;
    }

    .invx-table-wrap {
      width: 100%;
      border: 1px solid #ececec;
      border-radius: 8px;
      overflow: hidden;
      background: #fff;
    }

    .invx-item-table {
      width: 100%;
      border-collapse: collapse;
    }

    .invx-item-table thead th {
      background: #f7f7f7;
      color: #5d6470;
      font-size: 14px;
      font-weight: 700;
      text-align: left;
      padding: 12px 14px;
      border-bottom: 1px solid #ebebeb;
    }

    .invx-item-table tbody td {
      padding: 16px 14px;
      border-bottom: 1px solid #efefef;
      font-size: 14px;
      color: #5e6570;
      vertical-align: top;
    }

    .invx-item-table tbody tr:last-child td {
      border-bottom: none;
    }

    .invx-item-name {
      font-size: 15px;
      font-weight: 700;
      color: #1f2630;
      margin-bottom: 4px;
    }

    .invx-item-sku {
      font-size: 14px;
      color: #8b919c;
    }

    .invx-center {
      text-align: center;
    }

    .invx-right {
      text-align: right;
      color: #202734 !important;
      font-weight: 700;
    }

    .invx-summary {
      display: flex;
      justify-content: flex-end;
      margin-top: 20px;
    }

    .invx-summary-box {
      width: 100%;
      max-width: 320px;
    }

    .invx-summary-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      padding: 10px 0;
      border-bottom: 1px solid #efefef;
      font-size: 14px;
      color: #606774;
    }

    .invx-summary-row strong {
      font-size: 14px;
      color: #1f2630;
      font-weight: 700;
    }

    .invx-discount {
      color: #e65c49 !important;
    }

    .invx-total {
      margin-top: 10px;
      background:linear-gradient(90deg, #FFFBEB 0%, #FEFCE8 100%);
 ;
      border: 1px solid #ead89d;
      border-radius: 6px;
      padding: 12px 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
    }

    .invx-total span {
      font-size: 15px;
      font-weight: 700;
      color: #2d333c;
    }

    .invx-total strong {
      font-size: 23px;
      font-weight: 700;
      color: #1f2630;
      line-height: 1;
    }

    .invx-bottom {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
      margin-top: 24px;
      padding-top: 20px;
      border-top: 1px solid #ececec;
    }

    .invx-note-title {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 14px;
      font-weight: 700;
      color: #2b3139;
      text-transform: uppercase;
      margin-bottom: 8px;
    }

    .invx-note-title svg {
      width: 13px;
      height: 13px;
      stroke: #e59c11;
      flex-shrink: 0;
    }

    .invx-note-text {
      font-size: 14px;
      color: #767d88;
      line-height: 1.7;
    }

    .invx-footer {
      text-align: center;
      font-size: 14px;
      color: #8a9099;
      margin-top: 18px;
      padding-top: 14px;
      border-top: 1px solid #ececec;
    }

    @media (max-width: 767px) {
      .invx-card {
        padding: 18px;
      }

      .invx-top {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
      }

      .invx-title {
        font-size: 24px;
      }

      .invx-info-grid {
        grid-template-columns: 1fr;
        gap: 22px;
      }

      .invx-bottom {
        grid-template-columns: 1fr;
        gap: 18px;
      }

      .invx-table-wrap {
        overflow-x: auto;
      }

      .invx-item-table {
        min-width: 720px;
      }

      .invx-summary-box {
        max-width: 100%;
      }

      .invx-total strong {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>
  <div class="invx-page">
    <div class="invx-card">
      <div class="invx-top">
        <div class="invx-brand">
          <div class="invx-logo">
           
<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.0026 3.5H21.0026L25.6693 10.5L14.0026 25.6667L2.33594 10.5L7.0026 3.5Z" stroke="white" stroke-width="2.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M12.8359 3.5L9.33594 10.5L14.0026 25.6667L18.6693 10.5L15.1693 3.5" stroke="white" stroke-width="2.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M2.33594 10.5H25.6693" stroke="white" stroke-width="2.33333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

          </div>
          <div>
            <div class="invx-brand-name">Shree Jewellers</div>
            <div class="invx-brand-sub">Pvt Ltd</div>
          </div>
        </div>

        <div class="invx-title">INVOICE</div>
      </div>

      <div class="invx-main">
        <div class="invx-info-grid">
          <div>
            <div class="invx-label">From</div>
            <div class="invx-from-name">Shree Jewellers Pvt Ltd</div>
            <div class="invx-text">
              123 MG Road, Commercial Street<br>
              Bangalore, Karnataka 560001
            </div>

            <ul class="invx-contact-list">
              <li>
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 10L12 4L20 10V20H4V10Z" stroke-width="1.7"></path>
                </svg>
                GSTIN: 29ABCDE1234F1Z5
              </li>
              <li>
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M22 16.92V19.92C22 20.47 21.55 20.92 21 20.92C10.51 20.92 2 12.41 2 1.92C2 1.37 2.45.92 3 .92H6C6.55.92 7 1.37 7 1.92C7 4.03 7.36 6.1 8.07 8.03C8.22 8.43 8.12 8.88 7.81 9.19L6.09 10.91C7.33 13.51 9.41 15.59 12.01 16.83L13.73 15.11C14.04 14.8 14.49 14.7 14.89 14.85C16.82 15.56 18.89 15.92 21 15.92C21.55 15.92 22 16.37 22 16.92Z" stroke-width="1.5"></path>
                </svg>
                +91 80 1234 5678
              </li>
              <li>
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 6H20V18H4V6Z" stroke-width="1.7"></path>
                  <path d="M4 8L12 13L20 8" stroke-width="1.7"></path>
                </svg>
                info@shreejewellers.com
              </li>
            </ul>
          </div>

          <div>
            <div class="invx-label">Invoice Details</div>
            <table class="invx-detail-table">
              <tr>
                <td>Invoice Number</td>
                <td>INV-2026-0342</td>
              </tr>
              <tr>
                <td>Invoice Date</td>
                <td>March 13, 2026</td>
              </tr>
              <tr>
                <td>Due Date</td>
                <td>March 20, 2026</td>
              </tr>
              <tr>
                <td>Payment Status</td>
                <td><span class="invx-status">Paid</span></td>
              </tr>
            </table>
          </div>
        </div>

        <div class="invx-bill-box">
          <div class="invx-label">Bill To</div>
          <div class="invx-bill-name">Mrs. Priya Sharma</div>
          <div class="invx-text">
            45 Koramangala Layout<br>
            Bangalore, Karnataka 560034<br>
            Phone: +91 98765 43210<br>
            Email: priya.sharma@email.com
          </div>
        </div>

        <div class="invx-table-wrap">
          <table class="invx-item-table">
            <thead>
              <tr>
                <th>Description</th>
                <th>HSN/SAC</th>
                <th>Quantity</th>
                <th>Rate</th>
                <th class="invx-right">Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <div class="invx-item-name">Diamond Ring</div>
                  <div class="invx-item-sku">SKU: DR-2026-001</div>
                </td>
                <td>71131900</td>
                <td class="invx-center">1</td>
                <td>₹1,25,000</td>
                <td class="invx-right">₹1,25,000</td>
              </tr>
              <tr>
                <td>
                  <div class="invx-item-name">Gold Necklace</div>
                  <div class="invx-item-sku">SKU: GN-2026-045</div>
                </td>
                <td>71131910</td>
                <td class="invx-center">1</td>
                <td>₹85,000</td>
                <td class="invx-right">₹85,000</td>
              </tr>
              <tr>
                <td>
                  <div class="invx-item-name">Pearl Earrings</div>
                  <div class="invx-item-sku">SKU: PE-2026-123</div>
                </td>
                <td>71162000</td>
                <td class="invx-center">1</td>
                <td>₹35,000</td>
                <td class="invx-right">₹35,000</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="invx-summary">
          <div class="invx-summary-box">
            <div class="invx-summary-row">
              <span>Subtotal</span>
              <strong>₹2,45,000</strong>
            </div>
            <div class="invx-summary-row">
              <span>CGST (1.5%)</span>
              <strong>₹3,675</strong>
            </div>
            <div class="invx-summary-row">
              <span>SGST (1.5%)</span>
              <strong>₹3,675</strong>
            </div>
            <div class="invx-summary-row">
              <span>Discount (5%)</span>
              <strong class="invx-discount">-₹12,250</strong>
            </div>

            <div class="invx-total">
              <span>Total Amount</span>
              <strong>₹2,40,100</strong>
            </div>
          </div>
        </div>

        <div class="invx-bottom">
          <div class="invx-note-box">
            <div class="invx-note-title">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M5 5H19V19H5V5Z" stroke-width="1.7"></path>
              </svg>
              Payment Method
            </div>
            <div class="invx-note-text">
              Bank Transfer<br>
              HDFC Bank ••••6789
            </div>
          </div>

          <div class="invx-note-box">
            <div class="invx-note-title">
              
<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_197)">
<path d="M9.9974 1.33301H3.9974C3.64377 1.33301 3.30464 1.47348 3.05459 1.72353C2.80454 1.97358 2.66406 2.31272 2.66406 2.66634V13.333C2.66406 13.6866 2.80454 14.0258 3.05459 14.2758C3.30464 14.5259 3.64377 14.6663 3.9974 14.6663H11.9974C12.351 14.6663 12.6902 14.5259 12.9402 14.2758C13.1903 14.0258 13.3307 13.6866 13.3307 13.333V4.66634L9.9974 1.33301Z" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M9.33594 1.33301V3.99967C9.33594 4.3533 9.47641 4.69244 9.72646 4.94248C9.97651 5.19253 10.3156 5.33301 10.6693 5.33301H13.3359" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6.66927 6H5.33594" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10.6693 8.66699H5.33594" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10.6693 11.333H5.33594" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_92_197">
<rect width="16" height="16" fill="white"/>
</clipPath>
</defs>
</svg>

              Notes
            </div>
            <div class="invx-note-text">
              Thank you for your business. All items come with a 1-year warranty.
            </div>
          </div>

          <div class="invx-note-box">
            <div class="invx-note-title">
             
<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_92_209)">
<path d="M5.33594 1.33301V3.99967" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10.6641 1.33301V3.99967" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M12.6667 2.66699H3.33333C2.59695 2.66699 2 3.26395 2 4.00033V13.3337C2 14.07 2.59695 14.667 3.33333 14.667H12.6667C13.403 14.667 14 14.07 14 13.3337V4.00033C14 3.26395 13.403 2.66699 12.6667 2.66699Z" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M2 6.66699H14" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_92_209">
<rect width="16" height="16" fill="white"/>
</clipPath>
</defs>
</svg>

              Terms & Conditions
            </div>
            <div class="invx-note-text">
              Payment is due within 7 days. Late payments may incur additional charges.
            </div>
          </div>
        </div>

        <div class="invx-footer">
          This is a computer-generated invoice and does not require a signature.
        </div>
      </div>
    </div>
  </div>
</body>
</html>