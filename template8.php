<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Maharaja Jewellers Invoice</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    :root{
      --mj-bg:#f5f3ef;
      --mj-paper:#f7f5f1;
      --mj-purple:#693fb0;
      --mj-purple-dark:#55329b;
      --mj-gold:#d8b33f;
      --mj-gold-soft:#ead79a;
      --mj-text:#5b4c87;
      --mj-muted:#8b7caf;
      --mj-border:#d7bb61;
      --mj-shadow:0 20px 50px rgba(34,17,60,.12);
    }
    body{
      background:#1b1b1b;
      font-family:'Inter',sans-serif;
      padding:18px;
      color:var(--mj-text);
    }
    .mj-page{
      max-width:980px;
      margin:0 auto;
      background:linear-gradient(180deg,#faf8f5 0%,#f3f0eb 100%);
      border-radius:20px;
      box-shadow:var(--mj-shadow);
      overflow:hidden;
      border:1px solid rgba(216,179,63,.18);
      position:relative;
    }
    .mj-page::before{
      content:"";
      position:absolute;
      inset:0;
      pointer-events:none;
      box-shadow:inset 0 0 0 1px rgba(255,255,255,.45);
      border-radius:20px;
    }

    .mj-header{
      background:linear-gradient(90deg,var(--mj-purple-dark) 0%, var(--mj-purple) 100%);
      padding:22px 28px 20px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      border-bottom:3px solid var(--mj-gold);
      position:relative;
    }
    .mj-brand{display:flex;align-items:center;gap:14px}
    .mj-logo{
      width:52px;height:52px;border-radius:50%;
      background:radial-gradient(circle at 30% 30%, #f8de79 0%, #ddb632 58%, #b98f15 100%);
      box-shadow:0 8px 18px rgba(0,0,0,.22), inset 0 2px 3px rgba(255,255,255,.35);
      display:flex;align-items:center;justify-content:center;flex:none;
    }
    .mj-logo svg{width:26px;height:26px;fill:none;stroke:#fff;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
    .mj-brand-title{
      font-family:'Cinzel',serif;
      color:#fff;
      font-size:20px;
      font-weight:700;
      line-height:1.1;
      letter-spacing:.2px;
    }
    .mj-brand-sub{
      color:#efe8ff;
      font-size:11px;
      text-transform:uppercase;
      letter-spacing:1.2px;
      margin-top:3px;
    }
    .mj-collection{
      color:#fff;
      text-align:center;
      min-width:120px;
    }
    .mj-collection-mark{
      display:flex;align-items:center;justify-content:center;gap:8px;
      margin-bottom:4px;
    }
    .mj-collection-mark::before,.mj-collection-mark::after{
      content:"";width:30px;height:1px;background:rgba(255,255,255,.55)
    }
    .mj-collection-mark svg{width:20px;height:20px;stroke:#d8b33f;fill:none;stroke-width:1.7}
    .mj-collection small{font-size:11px;color:#efe8ff}

    .mj-body{padding:30px 30px 24px}

    .mj-title{text-align:center;margin-top:2px}
    .mj-title h1{
      font-family:'Cinzel',serif;
      font-size:40px;
      line-height:1;
      color:var(--mj-purple-dark);
      letter-spacing:.6px;
      font-weight:700;
    }
    .mj-title-accent{
      display:flex;align-items:center;justify-content:center;gap:10px;
      margin-top:8px;margin-bottom:26px;
    }
    .mj-title-accent::before,.mj-title-accent::after{
      content:"";width:64px;height:2px;background:linear-gradient(90deg,transparent,var(--mj-border),transparent)
    }
    .mj-title-accent svg{width:20px;height:20px;stroke:var(--mj-gold);fill:none;stroke-width:1.7}

    .mj-top{
      display:grid;
      grid-template-columns:1fr 1.05fr;
      gap:36px;
      align-items:start;
    }
    .mj-section-heading{
      font-family:'Cinzel',serif;
      color:var(--mj-purple-dark);
      font-size:16px;
      font-weight:700;
      margin-bottom:16px;
    }
    .mj-details-list{display:grid;gap:12px}
    .mj-detail-item{display:flex;gap:10px;align-items:flex-start}
    .mj-detail-icon{
      width:30px;height:30px;flex:none;margin-top:2px;
      display:flex;align-items:center;justify-content:center;
    }
    .mj-detail-icon svg{width:20px;height:20px;stroke:var(--mj-gold);fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
    .mj-detail-label{font-size:13px;font-weight:700;color:var(--mj-purple-dark);margin-bottom:2px}
    .mj-detail-text{font-size:13px;line-height:1.4;color:#8475a9}

    .mj-info-boxes{display:grid;gap:10px}
    .mj-info-row{
      border:1.6px solid rgba(216,179,63,.82);
      border-radius:8px;
      background:rgba(255,255,255,.38);
      padding:12px 14px;
      display:flex;justify-content:space-between;align-items:center;gap:14px;
      min-height:46px;
    }
    .mj-info-row span{font-size:13px;font-weight:700;color:var(--mj-purple-dark)}
    .mj-info-row strong{font-size:13px;color:#c49d1d;font-weight:800}
    .mj-info-row .mj-date{color:var(--mj-purple-dark)}

    .mj-divider{
      height:2px;
      background:linear-gradient(90deg, rgba(216,179,63,.1), rgba(216,179,63,.95), rgba(216,179,63,.1));
      margin:24px 0 20px;
      border-radius:2px;
    }

    .mj-billed{
      border:1.8px solid rgba(216,179,63,.95);
      border-radius:14px;
      padding:18px 18px 16px;
      background:linear-gradient(180deg, rgba(255,255,255,.32), rgba(255,255,255,.18));
    }
    .mj-billed-title{
      display:flex;align-items:center;gap:8px;
      font-family:'Cinzel',serif;
      color:var(--mj-purple-dark);
      font-size:14px;font-weight:700;
      margin-bottom:14px;
    }
    .mj-billed-title svg{width:14px;height:14px;stroke:var(--mj-gold);fill:none;stroke-width:1.7}
    .mj-billed-grid{
      display:grid;
      grid-template-columns:1.1fr 1fr 1fr;
      gap:18px;
    }
    .mj-mini-label{font-size:12px;font-weight:600;color:#7d70a0;margin-bottom:5px}
    .mj-customer-name{font-size:14px;font-weight:800;color:var(--mj-purple-dark);line-height:1.35}
    .mj-mini-text{font-size:13px;line-height:1.45;color:#6f6295}

    .mj-table-wrap{
      margin-top:22px;
      border:1.8px solid rgba(216,179,63,.95);
      border-radius:12px;
      overflow:hidden;
      background:rgba(255,255,255,.24);
    }
    table{width:100%;border-collapse:collapse}
    .mj-table thead th{
      background:linear-gradient(90deg,var(--mj-purple-dark) 0%, var(--mj-purple) 100%);
      color:#fff;
      padding:14px 14px;
      font-family:'Cinzel',serif;
      font-size:13px;
      font-weight:700;
      text-align:left;
      white-space:nowrap;
    }
    .mj-table thead th:nth-child(2),
    .mj-table thead th:nth-child(3),
    .mj-table thead th:nth-child(4),
    .mj-table thead th:nth-child(5){text-align:right}
    .mj-table tbody tr{background:transparent}
    .mj-table tbody tr+tr td{border-top:1.4px solid rgba(216,179,63,.65)}
    .mj-table td{
      padding:14px 14px;
      vertical-align:top;
      font-size:13px;
      color:#6a5f89;
    }
    .mj-table td:nth-child(2),
    .mj-table td:nth-child(3),
    .mj-table td:nth-child(4),
    .mj-table td:nth-child(5){text-align:right;white-space:nowrap}
    .mj-item-title{font-size:14px;font-weight:800;color:var(--mj-purple-dark);margin-bottom:3px;line-height:1.35}
    .mj-item-sub{font-size:13px;color:#8a7eab;line-height:1.4}
    .mj-amount{font-weight:800;color:var(--mj-purple-dark)}

    .mj-lower{
      display:grid;
      grid-template-columns:1fr 290px;
      gap:28px;
      align-items:start;
      margin-top:22px;
    }
    .mj-summary{
      border:1.8px solid rgba(216,179,63,.95);
      border-radius:14px;
      padding:18px 18px 16px;
      background:linear-gradient(180deg, rgba(255,255,255,.42), rgba(255,255,255,.18));
      box-shadow:0 10px 24px rgba(109,83,34,.05);
    }
    .mj-summary h3{
      text-align:center;
      font-family:'Cinzel',serif;
      color:var(--mj-purple-dark);
      font-size:14px;
      margin-bottom:14px;
      font-weight:700;
    }
    .mj-summary-row{
      display:flex;justify-content:space-between;gap:12px;
      padding:9px 0;
      font-size:13px;
      color:#6b5f8b;
      border-bottom:1.2px solid rgba(216,179,63,.62);
    }
    .mj-summary-row strong{font-size:13px;color:var(--mj-purple-dark);font-weight:800}
    .mj-summary-row.discount strong{color:#d51616}
    .mj-total-label{
      text-align:center;
      padding-top:14px;
      font-family:'Cinzel',serif;
      color:#6d5b97;
      font-size:12px;
      font-weight:700;
    }
    .mj-total-value{
      text-align:center;
      font-family:'Cinzel',serif;
      color:#c9a328;
      font-size:28px;
      line-height:1.15;
      font-weight:700;
      margin-top:6px;
      text-shadow:0 2px 0 rgba(255,255,255,.45);
    }

    .mj-footer-divider{
      height:2px;
      background:linear-gradient(90deg, rgba(216,179,63,.12), rgba(216,179,63,.95), rgba(216,179,63,.12));
      margin:20px 0 16px;
    }
    .mj-footer{
      display:grid;
      grid-template-columns:1fr 1fr 1fr;
      gap:26px;
      align-items:start;
    }
    .mj-foot-title{
      display:flex;align-items:center;gap:7px;
      font-family:'Cinzel',serif;
      color:var(--mj-purple-dark);
      font-size:15px;
      font-weight:700;
      margin-bottom:10px;
    }
    .mj-foot-title svg{width:15px;height:15px;stroke:var(--mj-gold);fill:none;stroke-width:1.7}
    .mj-foot-text,.mj-foot-list li{
      font-size:13px;
      color:#6f6293;
      line-height:1.65;
      list-style:none;
    }
    .mj-foot-list li::before{content:"• ";color:var(--mj-gold)}
    .mj-sign-line{
      width:100%;height:1.6px;background:#8f81b0;margin-top:42px;margin-bottom:8px;border-radius:2px
    }
    .mj-sign-name{font-size:12px;color:var(--mj-purple-dark);font-weight:700;text-align:center}

    .mj-thanks{
      text-align:center;
      margin-top:16px;
      color:#493381;
      font-size:12px;
    }
    .mj-thanks-mark{margin-bottom:6px}
    .mj-thanks-mark svg{width:25px;height:25px;stroke:var(--mj-gold);fill:none;stroke-width:1.7}

    @media (max-width:900px){
      .mj-body{padding:24px 20px 22px}
      .mj-title h1{font-size:44px}
      .mj-top,.mj-lower,.mj-footer,.mj-billed-grid{grid-template-columns:1fr}
      .mj-summary{max-width:360px;margin-left:auto}
    }
    @media (max-width:640px){
      body{padding:10px}
      .mj-header{padding:16px 16px 14px;gap:10px}
      .mj-brand-title{font-size:17px}
      .mj-brand-sub{font-size:10px;letter-spacing:.8px}
      .mj-collection{display:none}
      .mj-body{padding:18px 14px 18px}
      .mj-title h1{font-size:34px}
      .mj-table-wrap{overflow-x:auto}
      .mj-table{min-width:760px}
      .mj-summary{max-width:100%}
      .mj-total-value{font-size:24px}
    }
  </style>
</head>
<body>
  <div class="mj-page">
    <div class="mj-header">
      <div class="mj-brand">
        <div class="mj-logo">
          
<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M19.2684 5.44313C19.3404 5.31247 19.4461 5.20352 19.5745 5.12763C19.7029 5.05175 19.8493 5.01172 19.9984 5.01172C20.1476 5.01172 20.294 5.05175 20.4224 5.12763C20.5508 5.20352 20.6565 5.31247 20.7284 5.44313L25.6484 14.7831C25.7658 14.9994 25.9295 15.187 26.1279 15.3325C26.3264 15.478 26.5546 15.5777 26.7961 15.6246C27.0376 15.6714 27.2866 15.6642 27.525 15.6034C27.7634 15.5427 27.9854 15.4299 28.1751 15.2731L35.3034 9.16646C35.4403 9.05516 35.6089 8.99015 35.785 8.98079C35.9612 8.97143 36.1357 9.0182 36.2836 9.11437C36.4315 9.21054 36.545 9.35114 36.6079 9.51594C36.6707 9.68075 36.6797 9.86125 36.6334 10.0315L31.9101 27.1081C31.8137 27.4576 31.606 27.7661 31.3184 27.9868C31.0309 28.2076 30.6793 28.3286 30.3168 28.3315H9.68176C9.31899 28.3289 8.96695 28.2081 8.67908 27.9873C8.39122 27.7665 8.18325 27.4578 8.08676 27.1081L3.36509 10.0331C3.31885 9.86291 3.3278 9.68241 3.39066 9.51761C3.45353 9.35281 3.56707 9.2122 3.71493 9.11604C3.86279 9.01987 4.03736 8.9731 4.2135 8.98246C4.38963 8.99182 4.55826 9.05683 4.6951 9.16813L11.8218 15.2748C12.0114 15.4315 12.2334 15.5443 12.4719 15.6051C12.7103 15.6659 12.9592 15.6731 13.2008 15.6262C13.4423 15.5794 13.6705 15.4796 13.8689 15.3342C14.0673 15.1887 14.2311 15.0011 14.3484 14.7848L19.2684 5.44313Z" stroke="white" stroke-width="3.33333" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M8.33594 35H31.6693" stroke="white" stroke-width="3.33333" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

        </div>
        <div>
          <div class="mj-brand-title">Maharaja Jewellers</div>
          <div class="mj-brand-sub">Purveyors of Fine Jewelry Since 1947</div>
        </div>
      </div>
      <div class="mj-collection">
        <div class="mj-collection-mark">
          <span></span>
          <svg viewBox="0 0 24 24"><path d="M5 17h14M6 17l-2-8 5 4 3-7 3 7 5-4-2 8"/></svg>
          <span></span>
        </div>
        <small>Royal Collection</small>
      </div>
    </div>

    <div class="mj-body">
      <div class="mj-title">
        <h1>INVOICE</h1>
        <div class="mj-title-accent">
          <svg viewBox="0 0 24 24"><path d="M5 17h14M6 17l-2-8 5 4 3-7 3 7 5-4-2 8"/></svg>
        </div>
      </div>

      <div class="mj-top">
        <div>
          <div class="mj-section-heading">Our Details</div>
          <div class="mj-details-list">
            <div class="mj-detail-item">
              <div class="mj-detail-icon"><svg viewBox="0 0 24 24"><path d="M12 21s-6-5.2-6-10a6 6 0 1 1 12 0c0 4.8-6 10-6 10Z"/><circle cx="12" cy="11" r="2.4"/></svg></div>
              <div>
                <div class="mj-detail-label">Address</div>
                <div class="mj-detail-text">Royal Palace Road, Brigade Road<br>Bangalore, Karnataka 560001</div>
              </div>
            </div>
            <div class="mj-detail-item">
              <div class="mj-detail-icon"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 11.2 19a19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.7l.5 3.2a2 2 0 0 1-.6 1.8L7 10.6a16 16 0 0 0 6.4 6.4l1.9-1.9a2 2 0 0 1 1.8-.6l3.2.5A2 2 0 0 1 22 16.9Z"/></svg></div>
              <div>
                <div class="mj-detail-label">Contact</div>
                <div class="mj-detail-text">+91 80 2345 6789</div>
              </div>
            </div>
            <div class="mj-detail-item">
              <div class="mj-detail-icon"><svg viewBox="0 0 24 24"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg></div>
              <div>
                <div class="mj-detail-label">Email</div>
                <div class="mj-detail-text">info@maharajajewellers.com</div>
              </div>
            </div>
            <div class="mj-detail-item">
              <div class="mj-detail-icon"><svg viewBox="0 0 24 24"><path d="M7 3h8l4 4v14H7z"/><path d="M15 3v4h4"/><path d="M10 13h6M10 17h6M10 9h3"/></svg></div>
              <div>
                <div class="mj-detail-label">GSTIN</div>
                <div class="mj-detail-text">29ABCDE1234F1Z5</div>
              </div>
            </div>
          </div>
        </div>

        <div>
          <div class="mj-section-heading">Invoice Information</div>
          <div class="mj-info-boxes">
            <div class="mj-info-row"><span>Invoice Number</span><strong>INV-2026-0342</strong></div>
            <div class="mj-info-row"><span>Invoice Date</span><strong class="mj-date">March 13, 2026</strong></div>
            <div class="mj-info-row"><span>Due Date</span><strong class="mj-date">March 20, 2026</strong></div>
          </div>
        </div>
      </div>

      <div class="mj-divider"></div>

      <div class="mj-billed">
        <div class="mj-billed-title">
          <svg viewBox="0 0 24 24"><path d="M5 17h14M6 17l-2-8 5 4 3-7 3 7 5-4-2 8"/></svg>
          <span>Billed To</span>
        </div>
        <div class="mj-billed-grid">
          <div>
            <div class="mj-mini-label">Customer Name</div>
            <div class="mj-customer-name">Mrs. Ananya Verma</div>
          </div>
          <div>
            <div class="mj-mini-label">Address</div>
            <div class="mj-mini-text">Whitefield Estate, Plot 12<br>Bangalore, Karnataka 560066</div>
          </div>
          <div>
            <div class="mj-mini-label">Contact Details</div>
            <div class="mj-mini-text">+91 98765 43210<br>ananya.verma@email.com</div>
          </div>
        </div>
      </div>

      <div class="mj-table-wrap">
        <table class="mj-table">
          <thead>
            <tr>
              <th style="width:48%">Description</th>
              <th style="width:12%">HSN</th>
              <th style="width:10%">Qty</th>
              <th style="width:15%">Rate</th>
              <th style="width:15%">Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="mj-item-title">Royal Kundan Bridal Set</div>
                <div class="mj-item-sub">22K Gold with precious stones, complete set</div>
              </td>
              <td>71131910</td>
              <td>1</td>
              <td>₹4,50,000</td>
              <td class="mj-amount">₹4,50,000</td>
            </tr>
            <tr>
              <td>
                <div class="mj-item-title">Diamond Wedding Necklace</div>
                <div class="mj-item-sub">18K White Gold, 1.5ct VS-VVS Diamonds</div>
              </td>
              <td>71131990</td>
              <td>1</td>
              <td>₹8,50,000</td>
              <td class="mj-amount">₹8,50,000</td>
            </tr>
            <tr>
              <td>
                <div class="mj-item-title">Emerald Maharani Earrings</div>
                <div class="mj-item-sub">22K Gold, Colombian Emeralds with diamonds</div>
              </td>
              <td>71131990</td>
              <td>1</td>
              <td>₹3,25,000</td>
              <td class="mj-amount">₹3,25,000</td>
            </tr>
            <tr>
              <td>
                <div class="mj-item-title">Ruby Maang Tikka</div>
                <div class="mj-item-sub">Traditional design with Burma rubies</div>
              </td>
              <td>71131910</td>
              <td>1</td>
              <td>₹1,75,000</td>
              <td class="mj-amount">₹1,75,000</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mj-lower">
        <div></div>
        <div class="mj-summary">
          <h3>Payment Summary</h3>
          <div class="mj-summary-row"><span>Subtotal</span><strong>₹18,00,000</strong></div>
          <div class="mj-summary-row"><span>CGST (1.5%)</span><strong>₹27,000</strong></div>
          <div class="mj-summary-row"><span>SGST (1.5%)</span><strong>₹27,000</strong></div>
          <div class="mj-summary-row discount"><span>Discount (5%)</span><strong>−₹90,000</strong></div>
          <div class="mj-total-label">Total Amount</div>
          <div class="mj-total-value">₹17,64,000</div>
        </div>
      </div>

      <div class="mj-footer-divider"></div>

      <div class="mj-footer">
        <div>
          <div class="mj-foot-title">
            <svg viewBox="0 0 24 24"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>
            <span>Payment Method</span>
          </div>
          <div class="mj-foot-text">
            Mode: Bank Transfer<br>
            Bank: HDFC Bank<br>
            A/c: 50200012345678<br>
            IFSC: HDFC0000123
          </div>
        </div>

        <div>
          <div class="mj-foot-title">
            <svg viewBox="0 0 24 24"><path d="M7 3h8l4 4v14H7z"/><path d="M15 3v4h4"/><path d="M10 13h6M10 17h6M10 9h3"/></svg>
            <span>Terms &amp; Conditions</span>
          </div>
          <ul class="mj-foot-list">
            <li>All items are BIS hallmarked</li>
            <li>Diamond certification included</li>
            <li>1-year warranty on making</li>
            <li>Exchange with 10% deduction</li>
            <li>Lifetime free cleaning</li>
          </ul>
        </div>

        <div>
          <div class="mj-foot-title">
            <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
            <span>Authorized Signature</span>
          </div>
          <div class="mj-sign-line"></div>
          <div class="mj-sign-name">Manager, Maharaja Jewellers</div>
        </div>
      </div>

      <div class="mj-thanks">
        <div class="mj-thanks-mark"><svg viewBox="0 0 24 24"><path d="M5 17h14M6 17l-2-8 5 4 3-7 3 7 5-4-2 8"/></svg></div>
        Thank you for choosing Maharaja Jewellers
      </div>
    </div>
  </div>
</body>
</html>