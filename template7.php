<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Belle Bijoux Invoice</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root{
      --bb-bg:#f6f0ed;
      --bb-card:#f3e2dd;
      --bb-card-soft:#f8f3f1;
      --bb-peach:#efb8ab;
      --bb-peach-dark:#de9f91;
      --bb-peach-light:#f7d4cb;
      --bb-text:#6f5042;
      --bb-text-soft:#9a7e71;
      --bb-text-light:#b79a8e;
      --bb-line:#ead7d1;
      --bb-line-strong:#e6c8bf;
      --bb-white:#ffffff;
      --bb-danger:#d86d6d;
    }

    body{
      background:#1d1d1f;
      font-family:'Inter',sans-serif;
      color:var(--bb-text);
      padding:28px;
    }

    .bb-invoice{
      max-width:1000px;
      margin:0 auto;
      background:
        radial-gradient(circle at top, rgba(255,255,255,0.55), transparent 36%),
        linear-gradient(180deg, #f7f2ef 0%, #f4efec 100%);
      border:1px solid rgba(224,201,193,0.75);
      border-radius:0;
      padding:34px 40px 18px;
      box-shadow:
        0 18px 55px rgba(0,0,0,0.16),
        inset 0 1px 0 rgba(255,255,255,0.78);
    }

    .bb-top-logo{
      width:42px;
      height:42px;
      margin:0 auto 12px;
      border-radius:50%;
      background:
        radial-gradient(circle at 35% 30%, #ffd9d1 0%, #f8c9bf 35%, #efb8ab 72%, #e4a698 100%);
      display:flex;
      align-items:center;
      justify-content:center;
      box-shadow:
        inset 0 2px 7px rgba(255,255,255,0.65),
        0 6px 14px rgba(239,184,171,0.22);
      color:#fff;
      font-size:14px;
    }

    .bb-header{
      text-align:center;
      padding-top:2px;
    }

    .bb-brand{
      font-family:'Cormorant Garamond',serif;
      font-size:45px;
      line-height:0.95;
      font-weight:700;
      color:#6f4532;
      letter-spacing:0.2px;
    }

    .bb-subbrand{
      margin-top:3px;
      font-size:13px;
      line-height:1.3;
      letter-spacing:2px;
      text-transform:uppercase;
      color:#b19386;
      font-weight:600;
    }

    .bb-title{
      margin-top:16px;
      display:inline-block;
      font-family:'Cormorant Garamond',serif;
      font-size:25px;
      line-height:1.1;
      font-weight:700;
      color:#efb8ab;
      position:relative;
      padding-bottom:8px;
    }

    .bb-title::after{
      content:"";
      position:absolute;
      left:50%;
      transform:translateX(-50%);
      bottom:0;
      width:66px;
      height:2px;
      border-radius:2px;
      background:linear-gradient(90deg, transparent, #efb8ab, transparent);
    }

    .bb-contact{
      margin-top:22px;
      text-align:center;
    }

    .bb-contact p{
      font-size:13px;
      line-height:1.8;
      color:#866d61;
    }

    .bb-contact p strong{
      color:#75584a;
      font-weight:600;
    }

    .bb-divider{
      margin:24px 0 18px;
      height:1px;
      background:linear-gradient(90deg, transparent, var(--bb-line-strong), transparent);
    }

    .bb-info-grid{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:18px;
      align-items:start;
    }

    .bb-info-block h3,
    .bb-bill-card h3{
      font-family:'Cormorant Garamond',serif;
      font-size:26px;
      line-height:1.1;
      font-weight:700;
      color:#6e4f40;
      margin-bottom:10px;
    }

    .bb-detail-row{
      display:grid;
      grid-template-columns:1fr auto;
      gap:18px;
      padding:14px 0;
      border-bottom:1px solid var(--bb-line);
      align-items:center;
    }

    .bb-detail-row:last-child{
      border-bottom:none;
    }

    .bb-detail-row span{
      font-size:13px;
      line-height:1.5;
      color:#9f8478;
      font-weight:500;
    }

    .bb-detail-row strong{
      font-size:13px;
      line-height:1.5;
      color:#6e4f40;
      font-weight:700;
      text-align:right;
    }

    .bb-bill-card{
      background:
        linear-gradient(180deg, rgba(255,255,255,0.35), rgba(255,255,255,0.12)),
        #f3dbd5;
      border:1px solid rgba(234,205,197,0.8);
      border-radius:14px;
      padding:18px 18px 16px;
      box-shadow:
        0 8px 18px rgba(195,151,141,0.08),
        inset 0 1px 0 rgba(255,255,255,0.65);
    }

    .bb-bill-card p{
      font-size:13px;
      line-height:1.75;
      color:#8c7166;
    }

    .bb-bill-name{
      font-size:16px !important;
      font-weight:700;
      color:#6f5042 !important;
      margin-bottom:2px;
    }

    .bb-table-wrap{
      margin-top:22px;
      border:1px solid #edd8d1;
      border-radius:12px;
      overflow:hidden;
      background:#fcf9f7;
    }

    .bb-table{
      width:100%;
      border-collapse:collapse;
    }

    .bb-table thead th{
      background:linear-gradient(180deg, #efb8ab 0%, #e8a89a 100%);
      color:#fff;
      text-align:left;
      font-size:13px;
      line-height:1.4;
      font-weight:700;
      padding:14px 14px;
      text-transform:uppercase;
      letter-spacing:0.5px;
    }

    .bb-table thead th:first-child{
      border-top-left-radius:12px;
    }

    .bb-table thead th:last-child{
      border-top-right-radius:12px;
      text-align:right;
    }

    .bb-table tbody tr{
      background:#fdfbfa;
      border-bottom:1px solid #efe1dc;
    }

    .bb-table tbody tr:last-child{
      border-bottom:none;
    }

    .bb-table td{
      padding:15px 14px;
      vertical-align:top;
      font-size:13px;
      line-height:1.55;
      color:#8f766a;
    }

    .bb-table td:nth-child(4),
    .bb-table td:nth-child(5){
      text-align:center;
      color:#6f5042;
      font-weight:600;
      white-space:nowrap;
    }

    .bb-table td:nth-child(6){
      text-align:right;
      color:#6f5042;
      font-weight:700;
      white-space:nowrap;
    }

    .bb-desc-title{
      font-size:14px;
      line-height:1.5;
      font-weight:700;
      color:#6f5042;
      margin-bottom:3px;
    }

    .bb-desc-sub{
      font-size:13px;
      line-height:1.5;
      color:#9f8579;
    }

    .bb-summary-wrap{
      display:grid;
      grid-template-columns:1fr 290px;
      gap:20px;
      margin-top:18px;
    }

    .bb-summary{
      grid-column:2;
      padding-top:2px;
    }

    .bb-sum-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:14px;
      padding:13px 0;
      border-bottom:1px solid var(--bb-line);
    }

    .bb-sum-row span{
      font-size:13px;
      line-height:1.5;
      color:#9c8175;
      font-weight:500;
    }

    .bb-sum-row strong{
      font-size:13px;
      line-height:1.5;
      color:#6f5042;
      font-weight:700;
      white-space:nowrap;
    }

    .bb-sum-row.bb-discount strong{
      color:var(--bb-danger);
    }

    .bb-total-box{
      margin-top:12px;
      border-radius:12px;
      background:
        linear-gradient(180deg, #f3c5bb 0%, #efb8ab 100%);
      box-shadow:
        0 8px 18px rgba(239,184,171,0.24),
        inset 0 1px 0 rgba(255,255,255,0.45);
      padding:15px 16px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:14px;
    }

    .bb-total-box span{
      font-family:'Cormorant Garamond',serif;
      font-size:18px;
      line-height:1.1;
      font-weight:700;
      color:#fff8f6;
    }

    .bb-total-box strong{
      font-family:'Cormorant Garamond',serif;
      font-size:26px;
      line-height:1;
      font-weight:700;
      color:#fff;
      white-space:nowrap;
      text-shadow:0 1px 0 rgba(0,0,0,0.05);
    }

    .bb-bottom-divider{
      margin:22px 0 20px;
      height:1px;
      background:linear-gradient(90deg, transparent, var(--bb-line-strong), transparent);
    }

    .bb-bottom-grid{
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:18px;
    }

    .bb-note-card{
      background:rgba(255,255,255,0.26);
      border:1px solid #eddeda;
      border-radius:14px;
      padding:16px 16px 15px;
      box-shadow:inset 0 1px 0 rgba(255,255,255,0.55);
    }

    .bb-note-card h4{
      font-family:'Cormorant Garamond',serif;
      font-size:26px;
      line-height:1.1;
      font-weight:700;
      color:#efb8ab;
      margin-bottom:10px;
    }

    .bb-note-card p,
    .bb-note-card li{
      font-size:13px;
      line-height:1.75;
      color:#8f766a;
    }

    .bb-note-card strong{
      color:#6f5042;
      font-weight:700;
    }

    .bb-note-card ul{
      padding-left:16px;
      list-style:none;
    }

    .bb-note-card ul li{
      position:relative;
      margin-bottom:2px;
      padding-left:10px;
    }

    .bb-note-card ul li::before{
      content:"•";
      position:absolute;
      left:0;
      top:0;
      color:#d8a095;
      font-weight:700;
    }

    .bb-footer-pill{
      margin:18px auto 0;
      width:max-content;
      max-width:100%;
      background:
        linear-gradient(180deg, #f7e5e0 0%, #f3ddd7 100%);
      border:1px solid #ead3cc;
      border-radius:999px;
      padding:8px 18px;
      text-align:center;
      font-size:13px;
      line-height:1.4;
      color:#8f766a;
      box-shadow:inset 0 1px 0 rgba(255,255,255,0.65);
    }

    .bb-footer-pill span{
      color:#e4a195;
      padding:0 5px;
      font-weight:700;
    }

    @media (max-width: 900px){
      .bb-invoice{
        padding:26px 22px 18px;
      }

      .bb-brand{
        font-size:48px;
      }

      .bb-info-grid,
      .bb-bottom-grid,
      .bb-summary-wrap{
        grid-template-columns:1fr;
      }

      .bb-summary{
        grid-column:auto;
      }
    }

    @media (max-width: 767px){
      body{
        padding:12px;
      }

      .bb-invoice{
        padding:20px 14px 14px;
      }

      .bb-brand{
        font-size:36px;
      }

      .bb-subbrand{
        font-size:13px;
        letter-spacing:1.5px;
      }

      .bb-title{
        font-size:22px;
      }

      .bb-info-block h3,
      .bb-bill-card h3{
        font-size:25px;
      }

      .bb-note-card h4{
        font-size:22px;
      }

      .bb-table{
        min-width:760px;
      }

      .bb-table-wrap{
        overflow-x:auto;
      }

      .bb-total-box strong{
        font-size:24px;
      }
    }
  </style>
</head>
<body>

  <div class="bb-invoice">
    <div class="bb-header">
      <div class="bb-top-logo">
<svg width="20" height="20" viewBox="0 0 30 27" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M24.0026 15.9997C25.9893 14.053 28.0026 11.7197 28.0026 8.66634C28.0026 6.72142 27.23 4.85616 25.8547 3.48089C24.4795 2.10562 22.6142 1.33301 20.6693 1.33301C18.3226 1.33301 16.6693 1.99967 14.6693 3.99967C12.6693 1.99967 11.0159 1.33301 8.66927 1.33301C6.72435 1.33301 4.85909 2.10562 3.48382 3.48089C2.10855 4.85616 1.33594 6.72142 1.33594 8.66634C1.33594 11.733 3.33594 14.0663 5.33594 15.9997L14.6693 25.333L24.0026 15.9997Z" fill="white" stroke="white" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</div>
      <div class="bb-brand">Belle Bijoux</div>
      <div class="bb-subbrand">Fine Jewelry Boutique</div>
      <div class="bb-title">Invoice</div>

      <div class="bb-contact">
        <p>
<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13.3307 6.66634C13.3307 9.99501 9.63806 13.4617 8.39806 14.5323C8.28255 14.6192 8.14193 14.6662 7.9974 14.6662C7.85286 14.6662 7.71225 14.6192 7.59673 14.5323C6.35673 13.4617 2.66406 9.99501 2.66406 6.66634C2.66406 5.25185 3.22597 3.8953 4.22616 2.89511C5.22635 1.89491 6.58291 1.33301 7.9974 1.33301C9.41188 1.33301 10.7684 1.89491 11.7686 2.89511C12.7688 3.8953 13.3307 5.25185 13.3307 6.66634Z" stroke="#FFB7A5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M8 8.66699C9.10457 8.66699 10 7.77156 10 6.66699C10 5.56242 9.10457 4.66699 8 4.66699C6.89543 4.66699 6 5.56242 6 6.66699C6 7.77156 6.89543 8.66699 8 8.66699Z" stroke="#FFB7A5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
123 Lavelle Road, Bangalore, Karnataka 560001</p>
        <p>
<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_94_1759)">
<path d="M14.665 11.2797V13.2797C14.6657 13.4654 14.6277 13.6492 14.5533 13.8193C14.479 13.9894 14.3699 14.1421 14.233 14.2676C14.0962 14.3932 13.9347 14.4887 13.7588 14.5482C13.5829 14.6077 13.3966 14.6298 13.2117 14.6131C11.1602 14.3902 9.18966 13.6892 7.45833 12.5664C5.84755 11.5428 4.48189 10.1772 3.45833 8.56641C2.33165 6.82721 1.63049 4.84707 1.41166 2.78641C1.395 2.60205 1.41691 2.41625 1.47599 2.24082C1.53508 2.0654 1.63004 1.9042 1.75484 1.76749C1.87964 1.63077 2.03153 1.52155 2.20086 1.44675C2.37018 1.37196 2.55322 1.33325 2.73833 1.33307H4.73833C5.06187 1.32989 5.37552 1.44446 5.62084 1.65543C5.86615 1.8664 6.02638 2.15937 6.07166 2.47974C6.15608 3.11978 6.31263 3.74822 6.53833 4.35307C6.62802 4.59169 6.64744 4.85102 6.59427 5.10033C6.5411 5.34964 6.41757 5.57848 6.23833 5.75974L5.39166 6.60641C6.3407 8.27544 7.72263 9.65737 9.39166 10.6064L10.2383 9.75974C10.4196 9.5805 10.6484 9.45697 10.8977 9.4038C11.1471 9.35063 11.4064 9.37004 11.645 9.45974C12.2498 9.68544 12.8783 9.84199 13.5183 9.92641C13.8422 9.97209 14.1379 10.1352 14.3494 10.3847C14.5608 10.6343 14.6731 10.9528 14.665 11.2797Z" stroke="#FFB7A5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_94_1759">
<rect width="16" height="16" fill="white"/>
</clipPath>
</defs>
</svg>
 +91 80 1234 5678</p>
        <p>
<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_94_1764)">
<path d="M13.3359 2.66699H2.66927C1.93289 2.66699 1.33594 3.26395 1.33594 4.00033V12.0003C1.33594 12.7367 1.93289 13.3337 2.66927 13.3337H13.3359C14.0723 13.3337 14.6693 12.7367 14.6693 12.0003V4.00033C14.6693 3.26395 14.0723 2.66699 13.3359 2.66699Z" stroke="#FFB7A5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M14.6693 4.66699L8.68927 8.46699C8.48345 8.59594 8.24548 8.66433 8.0026 8.66433C7.75973 8.66433 7.52176 8.59594 7.31594 8.46699L1.33594 4.66699" stroke="#FFB7A5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_94_1764">
<rect width="16" height="16" fill="white"/>
</clipPath>
</defs>
</svg>
 hello@bellebijoux.com</p>
        <p><strong>GSTIN: 29ABCDE1234F1Z5</strong></p>
      </div>
    </div>

    <div class="bb-divider"></div>

    <div class="bb-info-grid">
      <div class="bb-info-block">
        <h3>Invoice Details</h3>

        <div class="bb-detail-row">
          <span>Invoice Number</span>
          <strong>INV-2026-0342</strong>
        </div>

        <div class="bb-detail-row">
          <span>Date</span>
          <strong>March 13, 2026</strong>
        </div>

        <div class="bb-detail-row">
          <span>Due Date</span>
          <strong>March 20, 2026</strong>
        </div>
      </div>

      <div class="bb-bill-card">
        <h3>Bill To</h3>
        <p class="bb-bill-name">Mrs. Priya Sharma</p>
        <p>45 Koramangala Layout</p>
        <p>Bangalore, Karnataka 560034</p>
        <p>Phone: +91 98765 43210</p>
        <p>Email: priya.sharma@email.com</p>
      </div>
    </div>

    <div class="bb-table-wrap">
      <table class="bb-table">
        <thead>
          <tr>
            <th style="width:38%;">Description</th>
            <th style="width:16%;">SKU</th>
            <th style="width:13%;">HSN</th>
            <th style="width:8%;">Qty</th>
            <th style="width:12%;">Rate</th>
            <th style="width:13%;">Amount</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <div class="bb-desc-title">Rose Gold Diamond Ring</div>
              <div class="bb-desc-sub">Delicate band with solitaire diamond</div>
            </td>
            <td>RGR-2026-001</td>
            <td>71131990</td>
            <td>1</td>
            <td>₹1,25,000</td>
            <td>₹1,25,000</td>
          </tr>

          <tr>
            <td>
              <div class="bb-desc-title">Pearl Strand Necklace</div>
              <div class="bb-desc-sub">Freshwater pearls with gold clasp</div>
            </td>
            <td>PSN-2026-045</td>
            <td>71182000</td>
            <td>1</td>
            <td>₹85,000</td>
            <td>₹85,000</td>
          </tr>

          <tr>
            <td>
              <div class="bb-desc-title">Vintage Sapphire Earrings</div>
              <div class="bb-desc-sub">Art deco inspired design</div>
            </td>
            <td>VSE-2026-123</td>
            <td>71131990</td>
            <td>1</td>
            <td>₹65,000</td>
            <td>₹65,000</td>
          </tr>

          <tr>
            <td>
              <div class="bb-desc-title">Delicate Gold Bracelet</div>
              <div class="bb-desc-sub">Adjustable chain with heart charm</div>
            </td>
            <td>DGB-2026-078</td>
            <td>71131910</td>
            <td>1</td>
            <td>₹45,000</td>
            <td>₹45,000</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="bb-summary-wrap">
      <div></div>

      <div class="bb-summary">
        <div class="bb-sum-row">
          <span>Subtotal</span>
          <strong>₹3,20,000</strong>
        </div>

        <div class="bb-sum-row">
          <span>CGST (1.5%)</span>
          <strong>₹4,800</strong>
        </div>

        <div class="bb-sum-row">
          <span>SGST (1.5%)</span>
          <strong>₹4,800</strong>
        </div>

        <div class="bb-sum-row bb-discount">
          <span>Discount (5%)</span>
          <strong>−₹16,000</strong>
        </div>

        <div class="bb-total-box">
          <span>Total Amount</span>
          <strong>₹3,13,600</strong>
        </div>
      </div>
    </div>

    <div class="bb-bottom-divider"></div>

    <div class="bb-bottom-grid">
      <div class="bb-note-card">
        <h4>Thank you!</h4>
        <p>We’re delighted to be part of your special moments. Each piece is crafted with love and care. Should you need any assistance, please don’t hesitate to reach out to us.</p>
        <p style="margin-top:10px;"><strong>With warm regards,</strong><br><strong>The Belle Bijoux Team</strong></p>
      </div>

      <div class="bb-note-card">
        <h4>Terms &amp; Conditions</h4>
        <ul>
          <li>All jewelry pieces are certified and hallmarked</li>
          <li>Complimentary resizing within 30 days</li>
          <li>Free cleaning and polishing for lifetime</li>
          <li>Exchange available with original invoice</li>
        </ul>
      </div>
    </div>

    <div class="bb-footer-pill"><span>♡</span> Handcrafted with love since 1995 <span>♡</span></div>
  </div>

</body>
</html>