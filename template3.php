<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tax Invoice</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --ti-red: #8d1120;
      --ti-red-dark: #78101b;
      --ti-red-deep: #6f0d18;
      --ti-gold: #d5a63f;
      --ti-gold-2: #efcd73;
      --ti-gold-3: #fff1b7;
      --ti-gold-4: #b9851a;
      --ti-paper: #f7f2e9;
      --ti-paper-2: #fbf8f1;
      --ti-text: #7e2b22;
      --ti-text-dark: #6a2019;
      --ti-muted: #8f7157;
      --ti-line: #dfc06f;
    }

    html,
    body {
      overflow-x: hidden;
    }

    body {
      background: #fff;
      font-family: "Georgia", "Times New Roman", serif;
      color: var(--ti-text);
      padding: 8px;
    }

    .taxbill-wrap {
      width: 100%;
      max-width: 790px;
      margin: 0 auto;
      background: var(--ti-paper);
      border: 4px solid var(--ti-red);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
      overflow: hidden;
    }

    .taxbill-inner {
      padding: 0 22px 18px;
      border-top: 2px solid #d8a52c;
      border-bottom: 2px solid #d8a52c;
      background: linear-gradient(180deg, #faf8f2 0%, #f7f3ea 100%);
    }

    .taxbill-head {
      background: linear-gradient(180deg, #9b1125 0%, #88101f 55%, #7b0f1c 100%);
      text-align: center;
      color: #fff;
      margin: 0 -22px;
      padding: 12px 14px 8px;
      border-bottom: 2px solid #dbab34;
      position: relative;
    }

    .taxbill-head-top {
      font-size: 32px;
      line-height: 1;
      color: #dcae31;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .taxbill-brand {
      font-size: 34px;
      line-height: 1.03;
      color: #ffffff;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
      font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
      text-shadow: 0 1px 0 rgba(255,255,255,0.08);
    }

    .taxbill-brand-line {
      width: 320px;
      height: 3px;
      margin: 8px auto 6px;
      border-radius: 999px;
      background:
        linear-gradient(90deg,
          rgba(0,0,0,0) 0%,
          #c7921b 10%,
          #f5de8b 30%,
          #fff7cf 50%,
          #f5de8b 70%,
          #c7921b 90%,
          rgba(0,0,0,0) 100%);
      box-shadow:
        0 0 8px rgba(245, 213, 115, 0.45),
        0 1px 0 rgba(255,255,255,0.3) inset;
    }

    .taxbill-since {
      margin-top: 2px;
      font-size: 13px;
      line-height: 1.2;
      letter-spacing: 3px;
      color: #d6b04c;
      font-weight: 700;
      text-transform: uppercase;
    }

    .taxbill-subhead {
      margin: 0 -22px;
      padding: 10px 16px 9px;
      text-align: center;
      border-bottom: 2px solid #b98087;
      background: #faf7f1;
      font-family: Arial, Helvetica, sans-serif;
    }

    .taxbill-subhead p {
      font-size: 14px;
      line-height: 1.55;
      color: #8a6456;
      font-weight: 600;
    }

    .taxbill-title {
      margin: 14px 0 12px;
      border: 2px solid #a72433;
      text-align: center;
      padding: 10px 12px 8px;
      background: #fbf8f1;
      box-shadow: inset 0 1px 0 rgba(255,255,255,0.55);
    }

    .taxbill-title h1 {
      font-size: 24px;
      line-height: 1.15;
      color: #9a2532;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
    }

    .taxbill-topgrid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-bottom: 12px;
    }

    .taxbill-box {
      border: 2px solid #a72433;
      background: #fbf8f1;
      padding: 10px 10px 8px;
      min-height: 185px;
    }

    .taxbill-box-title {
      font-size: 15px;
      line-height: 1.3;
      font-weight: 700;
      text-transform: uppercase;
      color: #9d2431;
      margin-bottom: 8px;
      padding-bottom: 5px;
      border-bottom: 1px solid transparent;
      border-image: linear-gradient(90deg, #d9af42 0%, #f5dc86 45%, #d9af42 100%) 1;
      font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
    }

    .taxbill-detail-table {
      width: 100%;
      border-collapse: collapse;
    }

    .taxbill-detail-table td {
      padding: 8px 0;
      border-bottom: 1px solid transparent;
      border-image: linear-gradient(90deg, #e6c875 0%, #f7e5a9 50%, #e6c875 100%) 1;
      font-size: 14px;
      line-height: 1.45;
      vertical-align: top;
    }

    .taxbill-detail-table tr:last-child td {
      border-bottom: none;
    }

    .taxbill-detail-table td:first-child {
      width: 43%;
      color: #7a5b45;
      font-weight: 700;
    }

    .taxbill-detail-table td:last-child {
      text-align: right;
      color: #8f1624;
      font-weight: 700;
      font-family: Arial, Helvetica, sans-serif;
    }

    .taxbill-customer-name {
      font-size: 15px;
      line-height: 1.4;
      font-weight: 700;
      color: #9b2533;
      margin-bottom: 4px;
    }

    .taxbill-customer-text {
      font-size: 14px;
      line-height: 1.65;
      color: #7c604d;
    }

    .taxbill-customer-text .strong {
      color: #7a523f;
      font-weight: 700;
    }

    .taxbill-table-wrap {
      border: 2px solid #a72433;
      background: #fbf8f1;
      overflow-x: hidden;
    }

    .taxbill-table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    .taxbill-table thead th {
      background: linear-gradient(180deg, #9a1324 0%, #87101e 100%);
      color: #efc14f;
      font-size: 14px;
      line-height: 1.3;
      font-weight: 700;
      padding: 8px 8px;
      border-right: 1px solid #b23747;
      text-transform: uppercase;
      text-align: center;
      font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
    }

    .taxbill-table thead th:first-child {
      text-align: left;
    }

    .taxbill-table thead th:last-child {
      border-right: none;
    }

    .taxbill-table tbody td {
      padding: 10px 8px;
      border-top: 1px solid #d8b564;
      border-right: 1px solid #e2c98d;
      font-size: 14px;
      line-height: 1.5;
      color: #7e5e4d;
      text-align: center;
      vertical-align: middle;
      background: rgba(255, 255, 255, 0.18);
      word-break: break-word;
      font-family: Arial, Helvetica, sans-serif;
    }

    .taxbill-table tbody td:last-child {
      border-right: none;
      font-family: Arial, Helvetica, sans-serif;
    }

    .taxbill-table tbody td:first-child {
      font-family: Arial, Helvetica, sans-serif;
      text-align: left;
    }

    .taxbill-item-name {
      font-size: 15px;
      line-height: 1.35;
      font-weight: 700;
      color: #9a2030;
      margin-bottom: 3px;
    }

    .taxbill-item-meta {
      font-size: 13px;
      line-height: 1.45;
      color: #8a6752;
    }

    .taxbill-strong {
      color: #8e1624;
      font-weight: 700;
    }

    .taxbill-mid {
      display: grid;
      grid-template-columns: 1fr 290px;
      gap: 14px;
      align-items: start;
      margin-top: 10px;
      margin-bottom: 10px;
      min-height: 208px;
    }

    .taxbill-spacer {
      min-height: 100%;
    }

    .taxbill-summary {
      border: 2px solid #a72433;
      background: #fbf8f1;
    }

    .taxbill-summary-head {
      background: linear-gradient(180deg, #9a1324 0%, #87101e 100%);
      color: #efc14f;
      text-align: center;
      padding: 8px 10px;
      font-size: 14px;
      line-height: 1.3;
      font-weight: 700;
      text-transform: uppercase;
      border-bottom: 1px solid #b23644;
      font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
      letter-spacing: 0.5px;
    }

    .taxbill-summary-body {
      padding: 10px 12px 12px;
    }

    .taxbill-sum-row {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      align-items: center;
      padding: 10px 0;
      border-bottom: 1px solid transparent;
      border-image: linear-gradient(90deg, #e0bb57 0%, #f6e4a5 50%, #e0bb57 100%) 1;
      font-size: 14px;
      line-height: 1.4;
      color: #7a5e49;
      font-weight: 700;
      font-family: Arial, Helvetica, sans-serif;
    }

    .taxbill-sum-row:last-of-type {
      border-bottom: none;
    }

    .taxbill-sum-row strong {
      color: #8f1624;
      font-size: 14px;
      font-weight: 700;
      text-align: right;
    }

    .taxbill-sum-row .red {
      color: #d61f1f;
    }

    .taxbill-total {
      margin-top: 9px;
      border-top: 2px solid #8f1624;
      background: linear-gradient(180deg, #991324 0%, #86101e 100%);
      color: #efc14f;
      padding: 11px 12px 8px;
      text-align: center;
      font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif
    }

    .taxbill-total-line {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      align-items: center;
      font-weight: 700;
      font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
    }

    .taxbill-total-line span {
      font-size: 18px;
      line-height: 1.2;
      text-transform: uppercase;
      color: #efc14f;
    }

    .taxbill-total-line strong {
      font-size: 29px;
      line-height: 1;
      color: #efc14f;
      font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
    }

    .taxbill-total-note {
      margin-top: 6px;
      color: #fff4d8;
      font-size: 12px;
      line-height: 1.35;
    }

    .taxbill-terms {
      margin-top: 6px;
      border: 2px solid #a72433;
      background: #fbf8f1;
      padding: 10px 14px 12px;
    }

    .taxbill-terms-title {
      font-size: 15px;
      line-height: 1.3;
      font-weight: 700;
      text-transform: uppercase;
      color: #9d2431;
      padding-bottom: 5px;
      margin-bottom: 8px;
      border-bottom: 1px solid transparent;
      border-image: linear-gradient(90deg, #d9af42 0%, #f5dc86 45%, #d9af42 100%) 1;
      font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
    }

    .taxbill-terms ul {
      padding-left: 16px;
    }

    .taxbill-terms li {
      font-size: 14px;
      line-height: 1.65;
      color: #7a5e49;
    }

    .taxbill-bottom {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-top: 12px;
    }

    .taxbill-signbox {
      border: 2px solid #a72433;
      background: #fbf8f1;
      min-height: 165px;
      padding: 10px 12px 12px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .taxbill-sign-title {
      font-size: 14px;
      line-height: 1.3;
      font-weight: 700;
      text-transform: uppercase;
      color: #9d2431;
      text-align: center;
      margin-bottom: 14px;
      font-family: "Palatino Linotype", "Book Antiqua", Georgia, serif;
    }

    .taxbill-seal-area {
      width: 100%;
      max-width: 255px;
      min-height: 94px;
      border: 2px dashed #d8ad2d;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: auto;
      margin-bottom: 7px;
      background: rgba(255,255,255,0.25);
    }

    .taxbill-seal-circle {
      width: 66px;
      height: 66px;
      border: 4px solid #981727;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #981727;
      font-size: 11px;
      line-height: 1.15;
      font-weight: 700;
      text-align: center;
      background: #faf8f1;
    }

    .taxbill-seal-label {
      font-size: 14px;
      line-height: 1.3;
      color: #7d5e4d;
      font-weight: 700;
      text-align: center;
    }

    .taxbill-sign-spacer {
      flex: 1;
      width: 100%;
    }

    .taxbill-sign-line {
      width: 100%;
      border-top: 3px solid #981727;
      margin-top: auto;
      margin-bottom: 6px;
    }

    .taxbill-sign-label {
      font-size: 14px;
      line-height: 1.3;
      color: #7d5e4d;
      font-weight: 700;
      text-align: center;
      width: 100%;
    }

    .taxbill-footer {
      margin-top: 12px;
      border: 2px solid #dfbe60;
      text-align: center;
      padding: 10px 12px;
      color: #9b2533;
      font-size: 14px;
      line-height: 1.5;
      font-style: italic;
      font-weight: 700;
      background: #faf7ef;
      position: relative;
    }

    .taxbill-footer::before,
    .taxbill-footer::after {
      content: "";
      position: absolute;
      left: 10px;
      right: 10px;
      height: 1px;
      background: linear-gradient(90deg, transparent 0%, #f7e39c 20%, #d4a63e 50%, #f7e39c 80%, transparent 100%);
      opacity: 0.95;
    }

    .taxbill-footer::before {
      top: -2px;
    }

    .taxbill-footer::after {
      bottom: -2px;
    }

    @media (max-width: 767px) {
      body {
        padding: 4px;
      }

      .taxbill-wrap {
        max-width: 100%;
      }

      .taxbill-inner {
        padding: 0 10px 12px;
      }

      .taxbill-head,
      .taxbill-subhead {
        margin-left: -10px;
        margin-right: -10px;
      }

      .taxbill-brand {
        font-size: 24px;
        letter-spacing: 2px;
      }

      .taxbill-head-top {
        font-size: 24px;
      }

      .taxbill-brand-line {
        width: 96px;
      }

      .taxbill-title h1 {
        font-size: 20px;
      }

      .taxbill-topgrid,
      .taxbill-bottom,
      .taxbill-mid {
        grid-template-columns: 1fr;
      }

      .taxbill-mid {
        min-height: auto;
      }

      .taxbill-summary {
        max-width: 100%;
      }

      .taxbill-table {
        min-width: 100%;
      }

      .taxbill-table thead th,
      .taxbill-table tbody td {
        font-size: 14px;
        padding-left: 6px;
        padding-right: 6px;
      }

      .taxbill-total-line span {
        font-size: 16px;
      }

      .taxbill-total-line strong {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>
  <div class="taxbill-wrap">
    <div class="taxbill-inner">
      <div class="taxbill-head">
        <div class="taxbill-head-top">श्री ज्वेलर्स</div>
        <div class="taxbill-brand">SHREE JEWELLERS</div>
        <div class="taxbill-brand-line"></div>
        <div class="taxbill-since">Since 1975</div>
      </div>

      <div class="taxbill-subhead">
        <p>123, Jewellers Street, Zaveri Bazaar, Mumbai – 400 002, Maharashtra</p>
        <p>Phone: +91 22 2345 6789 | Mobile: +91 98765 43210</p>
        <p>Email: info@shreejewellers.com | GSTIN: 27ABCDE1234F1Z5</p>
      </div>

      <div class="taxbill-title">
        <h1>Tax Invoice</h1>
      </div>

      <div class="taxbill-topgrid">
        <div class="taxbill-box">
          <div class="taxbill-box-title">Invoice Details</div>
          <table class="taxbill-detail-table">
            <tr>
              <td>Invoice No:</td>
              <td>SJ/2026/0342</td>
            </tr>
            <tr>
              <td>Date:</td>
              <td>13-03-2026</td>
            </tr>
            <tr>
              <td>Time:</td>
              <td>02:30 PM</td>
            </tr>
            <tr>
              <td>Sales Person:</td>
              <td>Rajesh Kumar</td>
            </tr>
          </table>
        </div>

        <div class="taxbill-box">
          <div class="taxbill-box-title">Customer Details</div>
          <div class="taxbill-customer-name">Mrs. Priya Sharma</div>
          <div class="taxbill-customer-text">
            45 Koramangala Layout<br>
            Bangalore, Karnataka – 560034<br>
            <span class="strong">Phone:</span> +91 98765 43210<br>
            <span class="strong">Email:</span> priya.sharma@email.com
          </div>
        </div>
      </div>

      <div class="taxbill-table-wrap">
        <table class="taxbill-table">
          <thead>
            <tr>
              <th style="width: 37%;">Item Name</th>
              <th style="width: 10%;">HSN</th>
              <th style="width: 7%;">Qty</th>
              <th style="width: 16%;">Gold Wt (g)</th>
              <th style="width: 14%;">Rate</th>
              <th style="width: 16%;">Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="taxbill-item-name">22K Gold Necklace Set</div>
                <div class="taxbill-item-meta">
                  Purity: 22K (916)<br>
                  Code: GN-2026-045
                </div>
              </td>
              <td class="taxbill-strong">71131910</td>
              <td class="taxbill-strong">1</td>
              <td class="taxbill-strong">45.80</td>
              <td class="taxbill-strong">₹6,200/g</td>
              <td class="taxbill-strong">₹2,83,960</td>
            </tr>

            <tr>
              <td>
                <div class="taxbill-item-name">Diamond Ring</div>
                <div class="taxbill-item-meta">
                  Purity: 18K (750)<br>
                  Code: DR-2026-001
                </div>
              </td>
              <td class="taxbill-strong">71131990</td>
              <td class="taxbill-strong">1</td>
              <td class="taxbill-strong">3.50</td>
              <td class="taxbill-strong">₹5,800/g</td>
              <td class="taxbill-strong">₹20,300</td>
            </tr>

            <tr>
              <td>
                <div class="taxbill-item-name">Gold Bangles (Pair)</div>
                <div class="taxbill-item-meta">
                  Purity: 22K (916)<br>
                  Code: GB-2026-078
                </div>
              </td>
              <td class="taxbill-strong">71131910</td>
              <td class="taxbill-strong">2</td>
              <td class="taxbill-strong">28.40</td>
              <td class="taxbill-strong">₹6,200/g</td>
              <td class="taxbill-strong">₹1,76,080</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="taxbill-mid">
        <div class="taxbill-spacer"></div>

        <div class="taxbill-summary">
          <div class="taxbill-summary-head">Payment Summary</div>
          <div class="taxbill-summary-body">
            <div class="taxbill-sum-row">
              <span>Subtotal:</span>
              <strong>₹4,80,340</strong>
            </div>
            <div class="taxbill-sum-row">
              <span>Making Charges (8%):</span>
              <strong>₹38,427</strong>
            </div>
            <div class="taxbill-sum-row">
              <span>CGST (1.5%):</span>
              <strong>₹7,781</strong>
            </div>
            <div class="taxbill-sum-row">
              <span>SGST (1.5%):</span>
              <strong>₹7,781</strong>
            </div>
            <div class="taxbill-sum-row">
              <span>Discount (3%):</span>
              <strong class="red">−₹15,994</strong>
            </div>

            <div class="taxbill-total">
              <div class="taxbill-total-line">
                <span>Total Amount:</span>
                <strong>₹5,18,335</strong>
              </div>
              <div class="taxbill-total-note">
                (Five Lakh Eighteen Thousand Three Hundred Thirty-Five Rupees Only)
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="taxbill-terms">
        <div class="taxbill-terms-title">Terms &amp; Conditions</div>
        <ul>
          <li>All items are hallmarked as per BIS standards.</li>
          <li>Exchange is subject to current gold rate and making charges.</li>
          <li>Goods once sold will not be taken back or exchanged without proper authorization.</li>
          <li>All disputes subject to Mumbai jurisdiction only.</li>
          <li>This invoice must be retained for warranty and exchange purposes.</li>
        </ul>
      </div>

      <div class="taxbill-bottom">
        <div class="taxbill-signbox">
          <div class="taxbill-sign-title">For Shree Jewellers</div>
          <div class="taxbill-seal-area">
            <div class="taxbill-seal-circle">SHOP<br>SEAL</div>
          </div>
          <div class="taxbill-seal-label">Official Seal</div>
        </div>

        <div class="taxbill-signbox">
          <div class="taxbill-sign-title">Authorized Signatory</div>
          <div class="taxbill-sign-spacer"></div>
          <div class="taxbill-sign-line"></div>
          <div class="taxbill-sign-label">Signature &amp; Date</div>
        </div>
      </div>

      <div class="taxbill-footer">
        "Thank you for your valuable purchase. Visit us again for more exquisite designs."
      </div>
    </div>
  </div>
</body>
</html>