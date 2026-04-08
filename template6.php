<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Luxe Jewellers Invoice</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --lux-bg: #060606;
      --lux-card: #0a0a0a;
      --lux-gold: #c9a227;
      --lux-gold-soft: #8e6b13;
      --lux-green: #00b98c;
      --lux-green-dark: #008f6c;
      --lux-text: #f5f1e8;
      --lux-muted: #b7ab95;
      --lux-line: rgba(201, 162, 39, 0.48);
      --lux-line-soft: rgba(201, 162, 39, 0.18);
    }

    body {
      background: #1a1a1a;
      font-family: 'Inter', sans-serif;
      color: var(--lux-text);
      padding: 28px;
    }

    .invoice-wrap {
      max-width: 1120px;
      margin: 0 auto;
      background:
        radial-gradient(circle at 50% 0%, rgba(201,162,39,0.08), transparent 28%),
        radial-gradient(circle at 50% 100%, rgba(201,162,39,0.06), transparent 25%),
        linear-gradient(180deg, #070707 0%, #040404 100%);
      border: 1px solid rgba(201, 162, 39, 0.14);
      box-shadow:
        0 24px 80px rgba(0,0,0,0.62),
        inset 0 0 0 1px rgba(255,255,255,0.02);
      position: relative;
      overflow: hidden;
    }

    .invoice-wrap::before,
    .invoice-wrap::after {
      content: "";
      position: absolute;
      left: 0;
      width: 100%;
      height: 4px;
      z-index: 2;
      background:
        linear-gradient(
          90deg,
          transparent 0%,
          rgba(201,162,39,0.18) 8%,
          rgba(255,225,130,0.98) 18%,
          rgba(201,162,39,1) 34%,
          rgba(255,243,177,1) 50%,
          rgba(201,162,39,1) 66%,
          rgba(255,225,130,0.98) 82%,
          rgba(201,162,39,0.18) 92%,
          transparent 100%
        );
      box-shadow:
        0 0 12px rgba(201,162,39,0.5),
        0 0 22px rgba(201,162,39,0.28);
    }

    .invoice-wrap::before {
      top: 0;
    }

    .invoice-wrap::after {
      bottom: 0;
    }

    .invoice-inner {
      padding: 34px 42px 34px;
      position: relative;
      z-index: 1;
    }

    .brand-top {
      text-align: center;
      padding-top: 8px;
      margin-bottom: 34px;
    }

    .brand-icon {
      width: 54px;
      height: 54px;
      margin: 0 auto 14px;
      border-radius: 50%;
      background: linear-gradient(180deg, #0ed39f 0%, #06966f 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      box-shadow:
        0 0 0 2px rgba(255,255,255,0.04),
        0 0 18px rgba(0,185,140,0.25);
    }

    .brand-icon::after {
      content: "";
      position: absolute;
      width: 10px;
      height: 10px;
      right: -2px;
      top: 3px;
      border-radius: 50%;
      background: var(--lux-gold);
      box-shadow: 0 0 10px rgba(201,162,39,0.8);
    }

    .brand-icon svg {
      width: 24px;
      height: 24px;
      fill: #fff;
    }

    .brand-name {
      font-family: 'Cormorant Garamond', serif;
      font-size: 35px;
      line-height: 1;
      font-weight: 700;
      color: var(--lux-gold);
      letter-spacing: 0.6px;
    }

    .brand-est {
      margin-top: 4px;
      font-size: 13px;
      font-weight: 500;
      color: #a88b39;
      letter-spacing: 4px;
      text-transform: uppercase;
      display: inline-flex;
      align-items: center;
      gap: 12px;
    }

    .brand-est::before,
    .brand-est::after {
      content: "";
      width: 62px;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(201,162,39,0.7), transparent);
    }

    .brand-sub {
      margin-top: 14px;
      font-family: 'Cormorant Garamond', serif;
      font-size: 23px;
      color: var(--lux-green);
      letter-spacing: 1px;
    }

    .top-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 34px;
      margin-bottom: 28px;
    }

    .section-label {
      font-size: 13px;
      font-weight: 600;
      color: var(--lux-gold);
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-bottom: 10px;
    }

    .section-line {
      width: 100%;
      height: 1px;
      background: linear-gradient(90deg, rgba(201,162,39,0.7), rgba(201,162,39,0.15), transparent);
      margin-bottom: 16px;
    }

    .from-card {
      padding-right: 18px;
    }

    .from-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 30px;
      font-weight: 600;
      color: #ebddbb;
      margin-bottom: 10px;
    }

    .from-lines p,
    .from-lines div {
      font-size: 14px;
      line-height: 1.75;
      color: #d6ccbb;
    }

    .from-lines .icon-line {
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }

    .from-lines .icon-line svg {
      width: 15px;
      height: 15px;
      margin-top: 3px;
      fill: var(--lux-green);
      flex-shrink: 0;
    }

    .gst-pan {
      margin-top: 16px;
      font-size: 13px;
      line-height: 1.7;
      color: var(--lux-gold);
    }

    .details-table {
      width: 100%;
      border-collapse: collapse;
    }

    .details-table tr {
      border-bottom: 1px solid rgba(255,255,255,0.04);
    }

    .details-table tr:last-child {
      border-bottom: none;
    }

    .details-table td {
      padding: 16px 0;
      font-size: 14px;
      color: #d8cfbf;
      vertical-align: middle;
    }

    .details-table td:last-child {
      text-align: right;
      font-weight: 600;
      color: #fff7e2;
    }

    .settled-badge {
      display: inline-block;
      padding: 6px 14px;
      background: linear-gradient(180deg, #0ccf99 0%, #079d77 100%);
      color: #04261d !important;
      font-size: 13px !important;
      font-weight: 800 !important;
      letter-spacing: 1px;
      border-radius: 2px;
      text-transform: uppercase;
      box-shadow: 0 0 12px rgba(0,185,140,0.25);
    }

    .bill-box {
      border: 1px solid rgba(0,185,140,0.75);
      border-radius: 6px;
      padding: 18px 20px;
      margin-bottom: 28px;
      background: linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.005));
      box-shadow: inset 0 0 0 1px rgba(0,185,140,0.08);
    }

    .bill-grid {
      display: grid;
      grid-template-columns: 1.15fr 1fr 1fr;
      gap: 18px;
      align-items: start;
    }

    .bill-col h4 {
      font-size: 13px;
      text-transform: none;
      font-weight: 500;
      color: #bfb3a0;
      margin-bottom: 8px;
    }

    .bill-col p {
      font-size: 14px;
      color: #f2ecde;
      line-height: 1.65;
    }

    .bill-name {
      font-family: 'Cormorant Garamond', serif;
      font-size: 30px !important;
      font-weight: 600;
      line-height: 1.1 !important;
    }

    .items-table-wrap {
      margin-top: 8px;
    }

    .items-table {
      width: 100%;
      border-collapse: collapse;
    }

    .items-table thead th {
      text-align: left;
      padding: 16px 0 14px;
      border-bottom: 1px solid rgba(201,162,39,0.72);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 3px;
      color: var(--lux-gold);
      text-transform: uppercase;
    }

    .items-table tbody tr {
      border-bottom: 1px solid rgba(201,162,39,0.52);
    }

    .items-table td {
      padding: 18px 0;
      vertical-align: top;
      font-size: 14px;
      color: #ece3d5;
    }

    .items-table th:nth-child(2),
    .items-table td:nth-child(2),
    .items-table th:nth-child(3),
    .items-table td:nth-child(3),
    .items-table th:nth-child(4),
    .items-table td:nth-child(4),
    .items-table th:nth-child(5),
    .items-table td:nth-child(5) {
      text-align: right;
    }

    .item-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 28px;
      font-weight: 600;
      line-height: 1.12;
      color: #f4ead8;
      margin-bottom: 6px;
    }

    .item-sub {
      font-size: 13px;
      color: #9c927f;
      line-height: 1.55;
    }

    .amount-cell,
    .rate-cell,
    .qty-cell,
    .hsn-cell {
      white-space: nowrap;
    }

    .qty-cell,
    .amount-cell {
      font-weight: 700;
      color: #fff4de;
    }

    .summary-row {
      display: grid;
      grid-template-columns: 1fr 370px;
      gap: 30px;
      margin-top: 24px;
      align-items: start;
    }

    .summary-box {
      margin-left: auto;
      width: 100%;
    }

    .sum-line {
      display: flex;
      justify-content: space-between;
      gap: 16px;
      padding: 15px 0;
      border-bottom: 1px solid rgba(201,162,39,0.38);
      font-size: 14px;
      color: #d9cfbf;
    }

    .sum-line strong {
      color: #fff0d5;
      font-weight: 700;
    }

    .total-highlight {
      margin-top: 10px;
      padding-top: 18px;
      border-top: 2px solid var(--lux-gold);
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 20px;
    }

    .total-label {
      font-family: 'Cormorant Garamond', serif;
      font-size: 28px;
      color: var(--lux-gold);
      line-height: 1.05;
    }

    .total-note {
      font-size: 13px;
      color: #938a7c;
      margin-top: 6px;
      line-height: 1.5;
      max-width: 250px;
    }

    .total-value {
      font-family:Arial, Helvetica, sans-serif;
      font-size: 30px;
      line-height: 0.95;
      font-weight: 700;
      color: var(--lux-green);
      text-shadow: 0 0 14px rgba(0,185,140,0.15);
      white-space: nowrap;
    }

    .bottom-sections {
      margin-top: 34px;
      padding-top: 28px;
      border-top: 1px solid rgba(201,162,39,0.64);
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 32px;
    }

    .bottom-block h5 {
      font-size: 13px;
      font-weight: 700;
      color: var(--lux-gold);
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-bottom: 12px;
    }

    .bottom-block p,
    .bottom-block div {
      font-size: 14px;
      line-height: 1.75;
      color: #ddd1c0;
    }

    .bottom-strong {
      font-weight: 700;
      color: #ffffff;
    }

    .signature-line {
      margin-top: 36px;
      height: 1px;
      width: 100%;
      background: linear-gradient(90deg, rgba(201,162,39,0.8), rgba(201,162,39,0.2), transparent);
    }

    .signature-name {
      margin-top: 10px;
      font-size: 13px;
      color: #b4a891;
    }

    .footer-note {
      margin-top: 28px;
      padding-top: 16px;
      border-top: 1px solid rgba(255,255,255,0.04);
      text-align: center;
      font-family: 'Cormorant Garamond', serif;
      font-size: 15px;
      color: #8f8577;
      font-style: italic;
    }

    @media (max-width: 991px) {
      .invoice-inner {
        padding: 28px 24px 28px;
      }

      .brand-name {
        font-size: 42px;
      }

      .top-grid,
      .bill-grid,
      .summary-row,
      .bottom-sections {
        grid-template-columns: 1fr;
      }

      .summary-box {
        max-width: 100%;
      }

      .total-highlight {
        flex-direction: column;
        align-items: flex-start;
      }

      .total-value {
        font-size: 44px;
      }
    }

    @media (max-width: 767px) {
      body {
        padding: 12px;
      }

      .invoice-inner {
        padding: 22px 16px 22px;
      }

      .brand-icon {
        width: 48px;
        height: 48px;
      }

      .brand-name {
        font-size: 32px;
      }

      .brand-sub {
        font-size: 19px;
      }

      .from-title {
        font-size: 26px;
      }

      .bill-name {
        font-size: 28px !important;
      }

      .item-title {
        font-size: 24px;
      }

      .total-label {
        font-size: 30px;
      }

      .total-value {
        font-size: 38px;
      }

      .items-table {
        min-width: 760px;
      }

      .items-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      .items-table-wrap::-webkit-scrollbar {
        height: 7px;
      }

      .items-table-wrap::-webkit-scrollbar-thumb {
        background: rgba(201,162,39,0.45);
        border-radius: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="invoice-wrap">
    <div class="invoice-inner">

      <div class="brand-top">
        <div class="brand-icon">
          <svg viewBox="0 0 24 24">
            <path d="M7.2 4h9.6l3.2 4.1L12 20 4 8.1 7.2 4Zm1.5 2.2-1.6 2h2.8l1.1-2H8.7Zm4.1 0-1.1 2h2.6l-1.1-2h-.4Zm2.7 0 1.1 2h2.2l-1.6-2h-1.7ZM8 10.3 12 16l4-5.7H8Z"/>
          </svg>
        </div>

        <div class="brand-name">LUXE JEWELLERS</div>
        <div class="brand-est">Est. 1985</div>
        <div class="brand-sub">INVOICE</div>
      </div>

      <div class="top-grid">
        <div class="from-card">
          <div class="section-label">From</div>
          <div class="section-line"></div>

          <div class="from-title">Luxe Jewellers</div>

          <div class="from-lines">
            <div class="icon-line">
              <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
              <div>
                The Luxury Plaza, 88 Marine Drive<br>
                Mumbai, Maharashtra 400002
              </div>
            </div>

            <div class="icon-line">
              <svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.466 15.466 0 0 0 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1C10.07 21 3 13.93 3 5c0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.24.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2Z"/></svg>
              <div>+91 22 6789 1234</div>
            </div>

            <div class="icon-line">
              <svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v.4l10 6.25L22 6.4V6a2 2 0 0 0-2-2Zm2 4.75-9.47 5.92a1 1 0 0 1-1.06 0L2 8.75V18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8.75Z"/></svg>
              <div>info@luxejewellers.com</div>
            </div>
          </div>

          <div class="gst-pan">
            GSTIN: 27ABCDE1234F1Z5<br>
            PAN: ABCDE1234F
          </div>
        </div>

        <div>
          <div class="section-label">Invoice Details</div>
          <div class="section-line"></div>

          <table class="details-table">
            <tr>
              <td>Invoice Number</td>
              <td>LX-2026-0342</td>
            </tr>
            <tr>
              <td>Date of Issue</td>
              <td>13 March 2026</td>
            </tr>
            <tr>
              <td>Due Date</td>
              <td>20 March 2026</td>
            </tr>
            <tr>
              <td>Payment Status</td>
              <td><span class="settled-badge">Settled</span></td>
            </tr>
          </table>
        </div>
      </div>

      <div class="bill-box">
        <div class="section-label" style="margin-bottom:14px;">Bill To</div>
        <div class="bill-grid">
          <div class="bill-col">
            <h4>Client Name</h4>
            <p class="bill-name">Mrs. Anjali Mehta</p>
          </div>

          <div class="bill-col">
            <h4>Address</h4>
            <p>Windermere Heights<br>Malabar Hill, Mumbai 400006</p>
          </div>

          <div class="bill-col">
            <h4>Contact</h4>
            <p>+91 98765 00011<br>anjali.mehta@email.com</p>
          </div>
        </div>
      </div>

      <div class="items-table-wrap">
        <table class="items-table">
          <thead>
            <tr>
              <th style="width:46%;">Description</th>
              <th style="width:14%;">HSN</th>
              <th style="width:10%;">Qty</th>
              <th style="width:15%;">Rate</th>
              <th style="width:15%;">Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="item-title">Emerald &amp; Diamond Tennis Bracelet</div>
                <div class="item-sub">18K White Gold, 5.2ct Colombian Emeralds</div>
              </td>
              <td class="hsn-cell">71131990</td>
              <td class="qty-cell">1</td>
              <td class="rate-cell">₹4,85,000</td>
              <td class="amount-cell">₹4,85,000</td>
            </tr>

            <tr>
              <td>
                <div class="item-title">Diamond Eternity Ring</div>
                <div class="item-sub">Platinum 950, 2.8ct VS Diamonds</div>
              </td>
              <td class="hsn-cell">71131990</td>
              <td class="qty-cell">1</td>
              <td class="rate-cell">₹3,25,000</td>
              <td class="amount-cell">₹3,25,000</td>
            </tr>

            <tr>
              <td>
                <div class="item-title">Sapphire Pendant Necklace</div>
                <div class="item-sub">18K Yellow Gold, 4.5ct Ceylon Sapphire</div>
              </td>
              <td class="hsn-cell">71131910</td>
              <td class="qty-cell">1</td>
              <td class="rate-cell">₹2,65,000</td>
              <td class="amount-cell">₹2,65,000</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="summary-row">
        <div></div>

        <div class="summary-box">
          <div class="sum-line">
            <span>Subtotal</span>
            <strong>₹10,75,000</strong>
          </div>
          <div class="sum-line">
            <span>CGST (1.5%)</span>
            <strong>₹16,125</strong>
          </div>
          <div class="sum-line">
            <span>SGST (1.5%)</span>
            <strong>₹16,125</strong>
          </div>

          <div class="total-highlight">
            <div>
              <div class="total-label">Total Amount</div>
            </div>
            <div class="total-value">₹11,07,250</div>
          </div>
          <div class="total-note">(Ten Lakh Ninety-Two Thousand Two Hundred Twenty-Five Rupees Only)</div>
        </div>
      </div>

      <div class="bottom-sections">
        <div class="bottom-block">
          <h5>Payment Method</h5>
          <p class="bottom-strong">Wire Transfer</p>
          <p>HDFC Private Banking</p>
          <p>Ref: TXN20260313LX456</p>
        </div>

        <div class="bottom-block">
          <h5>Terms &amp; Conditions</h5>
          <p>All pieces are certified and come with lifetime authenticity guarantee. <br>Returns accepted within 30 days.</p>
        </div>

        <div class="bottom-block">
          <h5>Authorized Signature</h5>
          <div class="signature-line"></div>
          <div class="signature-name">Luxe Jewellers Pvt Ltd</div>
        </div>
      </div>

      <div class="footer-note">
        Thank you for choosing Luxe Jewellers. We are honored to be part of your precious moments.
      </div>
    </div>
  </div>

</body>
</html>