<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shree Jewellers Invoice</title>
  <style>
    * {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  background: linear-gradient(180deg, #f4f6f7 0%, #eceff1 100%);
  font-family: Inter, "Segoe UI", Arial, sans-serif;
  color: #2f3b4a;
  padding: 0;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-rendering: optimizeLegibility;
}

.sjinv-page {
  width: 100%;
  max-width: 860px;
  margin: 0 auto;
  background: linear-gradient(180deg, #fbfbfb 0%, #f5f7f7 100%);
  border: 1px solid #d7e6e6;
  padding: 24px 22px 18px;
  overflow: hidden;
  box-shadow: 0 14px 34px rgba(14, 41, 45, 0.08);
}

.sjinv-top {
  display: grid;
  grid-template-columns: 1fr 370px;
  gap: 20px;
  align-items: stretch;
}

.sjinv-brand {
  padding-top: 2px;
}

.sjinv-brand-head {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  margin-bottom: 12px;
}

.sjinv-brand-icon {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  background: linear-gradient(180deg, #11a5a7 0%, #078d90 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  flex-shrink: 0;
  margin-top: 1px;
  box-shadow: 0 8px 16px rgba(8, 145, 148, 0.18);
}

.sjinv-brand-icon svg {
  width: 18px;
  height: 18px;
  display: block;
  fill: currentColor;
}

.sjinv-brand-title {
  font-size: 20px;
  line-height: 1.1;
  font-weight: 700;
  color: #029294;
  letter-spacing: -0.02em;
  margin-bottom: 2px;
}

.sjinv-brand-sub {
  font-size: 13px;
  line-height: 1.35;
  font-weight: 500;
  color: #697784;
}

.sjinv-brand-list {
  display: grid;
  gap: 8px;
  margin-bottom: 12px;
}

.sjinv-brand-row {
  display: flex;
  align-items: flex-start;
  gap: 7px;
  font-size: 13px;
  line-height: 1.45;
  font-weight: 500;
  color: #5f6c79;
}

.sjinv-brand-row svg {
  width: 13px;
  height: 13px;
  stroke: #0b989a;
  flex-shrink: 0;
  margin-top: 2px;
}

.sjinv-brand-meta {
  margin-top: 8px;
}

.sjinv-brand-meta strong {
  display: block;
  font-size: 13px;
  line-height: 1.45;
  font-weight: 700;
  color: #2f3844;
  margin-bottom: 2px;
}

.sjinv-brand-meta span {
  display: block;
  font-size: 13px;
  line-height: 1.45;
  font-weight: 500;
  color: #5f6c79;
}

.sjinv-taxbox {
  background: #E0F5F5;

  border-radius: 12px;
  padding: 18px 16px 16px;
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.55);
}

.sjinv-taxhead {
  display: flex;
  align-items: center;
  gap: 7px;
  margin-bottom: 14px;
  color: #008f91;
  font-size: 15px;
  line-height: 1.2;
  font-weight: 700;
  text-transform: uppercase;
}

.sjinv-taxhead svg {
  width: 15px;
  height: 15px;
  stroke: currentColor;
  flex-shrink: 0;
}

.sjinv-taxgrid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px 18px;
}

.sjinv-taxitem small {
  display: block;
  font-size: 13px;
  line-height: 1.35;
  font-weight: 500;
  color: #66737f;
  margin-bottom: 4px;
}

.sjinv-taxitem strong {
  display: block;
  font-size: 13px;
  line-height: 1.4;
  font-weight: 700;
  color: #273240;
}

.sjinv-paid {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  color: #08a46d;
  font-size: 13px;
  line-height: 1.2;
  font-weight: 700;
  text-transform: uppercase;
}

.sjinv-paid svg {
  width: 16px;
  height: 16px;
  stroke: currentColor;
}

.sjinv-line {
  width: 100%;
  height: 3px;
  background: linear-gradient(90deg, #0ea5a7 0%, #18b4b6 50%, #0ea5a7 100%);
  border-radius: 999px;
  margin: 18px 0 20px;
  box-shadow: 0 3px 10px rgba(10, 150, 152, 0.14);
}

.sjinv-card {
  background: linear-gradient(180deg, #f8f9f9 0%, #f3f6f6 100%);
  border: 1.5px solid #d3e5e5;
  border-radius: 10px;
  padding: 16px 16px 15px;
  box-shadow: 0 6px 18px rgba(9, 54, 58, 0.04);
}

.sjinv-card-head {
  display: flex;
  align-items: center;
  gap: 6px;
  color: #009093;
  font-size: 14px;
  line-height: 1.2;
  font-weight: 700;
  text-transform: uppercase;
  margin-bottom: 14px;
}

.sjinv-card-head svg {
  width: 14px;
  height: 14px;
  stroke: currentColor;
  flex-shrink: 0;
}

.sjinv-billgrid {
  display: grid;
  grid-template-columns: 1.1fr 1.05fr 1fr;
  gap: 18px;
}

.sjinv-label {
  font-size: 13px;
  line-height: 1.35;
  font-weight: 500;
  color: #66737f;
  margin-bottom: 6px;
}

.sjinv-value-strong {
  font-size: 13px;
  line-height: 1.45;
  font-weight: 700;
  color: #2e3846;
  margin-bottom: 2px;
}

.sjinv-value {
  font-size: 13px;
  line-height: 1.55;
  font-weight: 500;
  color: #42505f;
}

.sjinv-value-lite {
  font-size: 13px;
  line-height: 1.45;
  font-weight: 500;
  color: #8b97a2;
}

.sjinv-tablebox {
  margin-top: 20px;
  border: 1px solid #0d999b;
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
  box-shadow: 0 10px 22px rgba(8, 112, 114, 0.08);
}

.sjinv-table {
  width: 100%;
  border-collapse: collapse;
  table-layout: fixed;
}

.sjinv-table thead th {
  background: linear-gradient(180deg, #0b9a9c 0%, #088d8f 100%);
  color: #ffffff;
  font-size: 11px;
  line-height: 1.25;
  font-weight: 700;
  text-transform: uppercase;
  padding: 11px 6px;
  text-align: center;
  letter-spacing: 0.01em;
  border-right: none;
}

.sjinv-table thead th:nth-child(1) { width: 23%; text-align: left; padding-left: 12px; }
.sjinv-table thead th:nth-child(2) { width: 10%; }
.sjinv-table thead th:nth-child(3) { width: 10%; }
.sjinv-table thead th:nth-child(4) { width: 9%; }
.sjinv-table thead th:nth-child(5) { width: 10%; }
.sjinv-table thead th:nth-child(6) { width: 9%; }
.sjinv-table thead th:nth-child(7) { width: 10%; }
.sjinv-table thead th:nth-child(8) { width: 6%; }
.sjinv-table thead th:nth-child(9) { width: 11%; }
.sjinv-table thead th:nth-child(10) { width: 12%; }

.sjinv-table tbody td {
  background: #fbfbfb;
  border-top: 1px solid #d7e6e6;
  padding: 12px 6px;
  text-align: center;
  vertical-align: middle;
  font-size: 13px;
  line-height: 1.45;
  font-weight: 600;
  color: #374250;
}

.sjinv-table tbody tr:nth-child(even) td {
  background: #f7fbfb;
}

.sjinv-table tbody tr:first-child td {
  border-top: none;
}

.sjinv-table tbody td:nth-child(1) {
  text-align: left;
  padding-left: 12px;
}

.sjinv-table tbody td:nth-child(2),
.sjinv-table tbody td:nth-child(3) {
  font-size: 12px;
  line-height: 1.35;
  font-weight: 500;
  color: #66737f;
}

.sjinv-purity {
  color: #0397b0 !important;
  font-weight: 700 !important;
}

.sjinv-qty {
  color: #099497 !important;
  font-weight: 700 !important;
}

.sjinv-rate {
  color: #2e3846;
  font-weight: 600;
}

.sjinv-amt {
  color: #029294 !important;
  font-weight: 700 !important;
}

.sjinv-desc-title {
  font-size: 13px;
  line-height: 1.45;
  font-weight: 700;
  color: #2e3846;
  margin-bottom: 2px;
}

.sjinv-desc-sub {
  font-size: 13px;
  line-height: 1.35;
  font-weight: 500;
  color: #8894a0;
}

.sjinv-summary-rowwrap {
  display: flex;
  justify-content: flex-end;
  margin-top: 18px;
  margin-bottom: 18px;
}

.sjinv-summary {
  width: 320px;
  border: 1px solid #099497;
  border-radius: 10px;
  overflow: hidden;
  background: linear-gradient(180deg, #e4f3f3 0%, #d9eded 100%);
  box-shadow: 0 10px 24px rgba(5, 108, 111, 0.08);
}

.sjinv-summary-head {
  background: linear-gradient(180deg, #0b9a9c 0%, #088d8f 100%);
  color: #fff;
  text-align: center;
  font-size: 14px;
  line-height: 1.2;
  font-weight: 700;
  padding: 10px 12px;
  text-transform: uppercase;
}

.sjinv-summary-body {
  padding: 12px 12px 14px;
}

.sjinv-summary-item {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 10px;
  align-items: center;
  background: rgba(255,255,255,0.75);
  border-radius: 5px;
  padding: 8px 10px;
  margin-bottom: 7px;
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.45);
}

.sjinv-summary-item span {
  font-size: 13px;
  line-height: 1.4;
  font-weight: 500;
  color: #596674;
}

.sjinv-summary-item strong {
  font-size: 13px;
  line-height: 1.4;
  font-weight: 700;
  color: #394453;
}

.sjinv-summary-item .sjinv-disc {
  color: #ff1f28;
}

.sjinv-summary-total {
  margin-top: 8px;
  background: linear-gradient(180deg, #0b9a9c 0%, #078b8e 100%);
  border-radius: 9px;
  padding: 13px 14px 12px;
  color: #fff;
  box-shadow: 0 10px 18px rgba(7, 139, 142, 0.18);
}

.sjinv-summary-totalrow {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-bottom: 5px;
}

.sjinv-summary-totalrow span {
  font-size: 15px;
  line-height: 1.1;
  font-weight: 700;
  text-transform: uppercase;
}

.sjinv-summary-totalrow strong {
  font-size: 20px;
  line-height: 1;
  font-weight: 800;
  letter-spacing: -0.02em;
}

.sjinv-summary-note {
  text-align: center;
  font-size: 11px;
  line-height: 1.35;
  font-weight: 500;
  color: rgb(247 244 244 / 92%);
}

.sjinv-paycard {
 background: #E0F5F5;

  border: 1px solid #0d999b;
  border-radius: 10px;
  padding: 16px 14px 15px;
  margin-bottom: 22px;
  box-shadow: 0 8px 18px rgba(7, 126, 128, 0.06);
}

.sjinv-paygrid {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 18px;
}

.sjinv-paygrid .sjinv-value-strong {
  color: #273240;
}

.sjinv-paygrid .sjinv-value-lite {
  color: #029294;
  font-weight: 700;
}

.sjinv-bottom {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  margin-bottom: 18px;
}

.sjinv-terms {
  min-height: 242px;
}

.sjinv-terms ul {
  padding-left: 15px;
  display: grid;
  gap: 8px;
}

.sjinv-terms li {
  font-size: 13px;
  line-height: 1.5;
  font-weight: 500;
  color: #566372;
}

.sjinv-rightcol {
  display: grid;
  gap: 14px;
}

.sjinv-thanks {
  background: #E0F5F5;

  border: none;
  min-height: 96px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 14px 18px;
  box-shadow: 0 6px 18px rgba(8, 98, 101, 0.04);
}

.sjinv-thanks-title {
  text-align: center;
  font-size: 18px;
  line-height: 1.15;
  font-weight: 700;
  color: #009093;
  margin-bottom: 6px;
}

.sjinv-thanks-text {
  text-align: center;
  font-size: 13px;
  line-height: 1.55;
  font-weight: 500;
  color: #65727f;
}

.sjinv-sign {
  min-height: 133px;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
}

.sjinv-signbox {
  margin-top: 8px;
  flex: 1;
  display: flex;
  align-items: flex-end;
  justify-content: center;
  position: relative;
  padding-bottom: 16px;
}

.sjinv-signbox::before {
  content: "";
  position: absolute;
  left: 0;
  right: 0;
  bottom: 33px;
  height: 2px;
  background: #8ed1d2;
}

.sjinv-signtext {
  font-size: 13px;
  line-height: 1;
  font-weight: 600;
  color: #4b5766;
}

.sjinv-footer {
  background: linear-gradient(180deg, #0b9a9c 0%, #088d8f 100%);
  border-radius: 9px;
  text-align: center;
  color: #ffffff;
  font-size: 13px;
  line-height: 1.45;
  font-weight: 500;
  padding: 10px 14px;
  box-shadow: 0 10px 18px rgba(7, 139, 142, 0.16);
}

@media (max-width: 767px) {
  .sjinv-page {
    max-width: 100%;
    border: none;
  }

  .sjinv-top,
  .sjinv-billgrid,
  .sjinv-paygrid,
  .sjinv-bottom {
    grid-template-columns: 1fr;
  }

  .sjinv-summary-rowwrap {
    justify-content: stretch;
  }

  .sjinv-summary {
    width: 100%;
  }

  .sjinv-table thead th {
    font-size: 10px;
    padding: 10px 4px;
  }

  .sjinv-table tbody td {
    font-size: 13px;
    padding: 10px 4px;
  }
}
  </style>
</head>
<body>
  <div class="sjinv-page">
    <div class="sjinv-top">
      <div class="sjinv-brand">
        <div class="sjinv-brand-head">
          <div class="sjinv-brand-icon">
            
<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.9974 4H23.9974L29.3307 12L15.9974 29.3333L2.66406 12L7.9974 4Z" stroke="white" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M14.6641 4L10.6641 12L15.9974 29.3333L21.3307 12L17.3307 4" stroke="white" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M2.66406 12H29.3307" stroke="white" stroke-width="2.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

          </div>
          <div>
            <div class="sjinv-brand-title">Shree Jewellers</div>
            <div class="sjinv-brand-sub">Premium Jewelry Store</div>
          </div>
        </div>

        <div class="sjinv-brand-list">
          <div class="sjinv-brand-row">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M12 21C12 21 18 15.4 18 10A6 6 0 1 0 6 10C6 15.4 12 21 12 21Z" stroke-width="1.8"/>
              <circle cx="12" cy="10" r="2.4" stroke-width="1.8"/>
            </svg>
            <span>123 MG Road, Commercial Street, Bangalore, Karnataka 560001</span>
          </div>

          <div class="sjinv-brand-row">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M5 4H9L11 9L8.5 10.5C9.57143 12.6714 11.3286 14.4286 13.5 15.5L15 13L20 15V19C20 19.5304 19.7893 20.0391 19.4142 20.4142C19.0391 20.7893 18.5304 21 18 21C14.005 20.757 10.2371 19.0608 7.3934 16.2166C4.54922 13.3729 2.84303 9.60504 2.6 5.61C2.6 5.07957 2.81071 4.57086 3.18579 4.19579C3.56086 3.82071 4.06957 3.61 4.6 3.61H5" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>+91 80 1234 5678 | +91 98765 43210</span>
          </div>

          <div class="sjinv-brand-row">
            <svg viewBox="0 0 24 24" fill="none">
              <rect x="3.5" y="5.5" width="17" height="13" rx="2" stroke-width="1.8"/>
              <path d="M4.5 7L12 12.5L19.5 7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>info@shreejewellers.com</span>
          </div>
        </div>

        <div class="sjinv-brand-meta">
          <strong>GSTIN: 29ABCDE1234F1Z5</strong>
          <span>PAN: ABCDE1234F</span>
        </div>
      </div>

      <div class="sjinv-taxbox">
        <div class="sjinv-taxhead">
          <svg viewBox="0 0 24 24" fill="none">
            <path d="M7 3H14L19 8V21H7V3Z" stroke-width="1.8"/>
            <path d="M14 3V8H19" stroke-width="1.8"/>
            <path d="M10 12H16" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M10 16H16" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
          <span>Tax Invoice</span>
        </div>

        <div class="sjinv-taxgrid">
          <div class="sjinv-taxitem">
            <small>Invoice Number</small>
            <strong>INV-2026-0342</strong>
          </div>

          <div class="sjinv-taxitem">
            <small>Invoice Date</small>
            <strong>13-03-2026</strong>
          </div>

          <div class="sjinv-taxitem">
            <small>Due Date</small>
            <strong>20-03-2026</strong>
          </div>

          <div class="sjinv-taxitem">
            <small>Sales Person</small>
            <strong>Rajesh Kumar</strong>
          </div>

          <div class="sjinv-taxitem">
            <small>Payment Status</small>
            <div class="sjinv-paid">
              <svg viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                <path d="M8 12.5L10.8 15.1L16.2 9.6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span>Paid</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sjinv-line"></div>

    <div class="sjinv-card">
      <div class="sjinv-card-head">
        <svg viewBox="0 0 24 24" fill="none">
          <circle cx="12" cy="8" r="3" stroke-width="1.8"/>
          <path d="M6 19C6.8 15.9 9.2 14 12 14C14.8 14 17.2 15.9 18 19" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <span>Bill To</span>
      </div>

      <div class="sjinv-billgrid">
        <div>
          <div class="sjinv-label">Customer Name</div>
          <div class="sjinv-value-strong">Mrs. Priya Sharma</div>
          <div class="sjinv-value-lite">Customer ID: CUST-2026-456</div>
        </div>

        <div>
          <div class="sjinv-label">Address</div>
          <div class="sjinv-value">
            45 Koramangala Layout<br>
            Bangalore, Karnataka 560034
          </div>
        </div>

        <div>
          <div class="sjinv-label">Contact</div>
          <div class="sjinv-value">
            Phone: +91 98765 43210<br>
            Email: priya.sharma@email.com
          </div>
        </div>
      </div>
    </div>

    <div class="sjinv-tablebox">
      <table class="sjinv-table">
        <thead>
          <tr>
            <th>Description</th>
            <th>SKU</th>
            <th>HSN</th>
            <th>Purity</th>
            <th>Gross Wt<br>(g)</th>
            <th>Net Wt<br>(g)</th>
            <th>Stone Wt<br>(g)</th>
            <th>Qty</th>
            <th>Rate</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <div class="sjinv-desc-title">Diamond Solitaire Ring</div>
              <div class="sjinv-desc-sub">1.2ct Diamond, VVS1</div>
            </td>
            <td>DR-2026-<br>001</td>
            <td>71131990</td>
            <td class="sjinv-purity">18K<br>(750)</td>
            <td>4.50</td>
            <td>3.50</td>
            <td>1.00</td>
            <td class="sjinv-qty">1</td>
            <td class="sjinv-rate">₹1,25,000</td>
            <td class="sjinv-amt">₹1,25,000</td>
          </tr>

          <tr>
            <td>
              <div class="sjinv-desc-title">Gold Necklace Set</div>
              <div class="sjinv-desc-sub">Ruby stones</div>
            </td>
            <td>GN-2026-<br>045</td>
            <td>71131910</td>
            <td class="sjinv-purity">22K<br>(916)</td>
            <td>48.20</td>
            <td>45.80</td>
            <td>2.40</td>
            <td class="sjinv-qty">1</td>
            <td class="sjinv-rate">₹2,83,960</td>
            <td class="sjinv-amt">₹2,83,960</td>
          </tr>

          <tr>
            <td>
              <div class="sjinv-desc-title">Pearl Drop Earrings</div>
              <div class="sjinv-desc-sub">Natural Pearls</div>
            </td>
            <td>PE-2026-<br>123</td>
            <td>71162000</td>
            <td class="sjinv-purity">18K<br>(750)</td>
            <td>6.80</td>
            <td>4.20</td>
            <td>2.60</td>
            <td class="sjinv-qty">1</td>
            <td class="sjinv-rate">₹35,000</td>
            <td class="sjinv-amt">₹35,000</td>
          </tr>

          <tr>
            <td>
              <div class="sjinv-desc-title">Gold Bangles (Pair)</div>
              <div class="sjinv-desc-sub">Emerald stones</div>
            </td>
            <td>GB-2026-<br>078</td>
            <td>71131910</td>
            <td class="sjinv-purity">22K<br>(916)</td>
            <td>30.00</td>
            <td>28.40</td>
            <td>1.60</td>
            <td class="sjinv-qty">2</td>
            <td class="sjinv-rate">₹88,040</td>
            <td class="sjinv-amt">₹1,76,080</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="sjinv-summary-rowwrap">
      <div class="sjinv-summary">
        <div class="sjinv-summary-head">Payment Breakdown</div>
        <div class="sjinv-summary-body">
          <div class="sjinv-summary-item">
            <span>Subtotal</span>
            <strong>₹6,20,040</strong>
          </div>
          <div class="sjinv-summary-item">
            <span>Making Charges (8%)</span>
            <strong>₹49,603</strong>
          </div>
          <div class="sjinv-summary-item">
            <span>CGST (1.5%)</span>
            <strong>₹10,045</strong>
          </div>
          <div class="sjinv-summary-item">
            <span>SGST (1.5%)</span>
            <strong>₹10,045</strong>
          </div>
          <div class="sjinv-summary-item">
            <span>Discount (3%)</span>
            <strong class="sjinv-disc">−₹18,601</strong>
          </div>

          <div class="sjinv-summary-total">
            <div class="sjinv-summary-totalrow">
              <span>Total Amount</span>
              <strong>₹6,71,131</strong>
            </div>
            <div class="sjinv-summary-note">
              (Six Lakh Ninety-Seven Thousand Seven Hundred Seventy Rupees Only)
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="sjinv-paycard">
      <div class="sjinv-card-head" style="margin-bottom: 12px;">
        <svg viewBox="0 0 24 24" fill="none">
          <rect x="4" y="6" width="16" height="12" rx="2" stroke-width="1.8"/>
          <path d="M4 10H20" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <span>Payment Information</span>
      </div>

      <div class="sjinv-paygrid">
        <div>
          <div class="sjinv-label">Payment Method</div>
          <div class="sjinv-value-strong">Bank Transfer</div>
          <div class="sjinv-value">HDFC Bank</div>
        </div>

        <div>
          <div class="sjinv-label">Transaction ID</div>
          <div class="sjinv-value-lite">TXN20260313AB456</div>
        </div>

        <div>
          <div class="sjinv-label">Payment Date</div>
          <div class="sjinv-value-strong">13-03-2026, 02:45 PM</div>
        </div>
      </div>
    </div>

    <div class="sjinv-bottom">
      <div class="sjinv-card sjinv-terms">
        <div class="sjinv-card-head" style="margin-bottom: 12px;">
          <span>Terms &amp; Conditions</span>
        </div>
        <ul>
          <li>All items are BIS hallmarked and certified for purity.</li>
          <li>Exchange is subject to current market rates and making charges.</li>
          <li>Items can be exchanged within 30 days with original invoice.</li>
          <li>Free cleaning and polishing for lifetime on gold jewelry.</li>
          <li>All disputes are subject to Bangalore jurisdiction only.</li>
        </ul>
      </div>

      <div class="sjinv-rightcol">
        <div class="sjinv-card sjinv-thanks">
          <div class="sjinv-thanks-title">Thank You!</div>
          <div class="sjinv-thanks-text">
            We appreciate your business. For any queries or support,
            please contact us at info@shreejewellers.com or call +91 80 1234 5678.
          </div>
        </div>

        <div class="sjinv-card sjinv-sign">
          <div class="sjinv-card-head" style="margin-bottom: 0;">
            <span>Authorized Signatory</span>
          </div>
          <div class="sjinv-signbox">
            <div class="sjinv-signtext">Signature &amp; Stamp</div>
          </div>
        </div>
      </div>
    </div>

    <div class="sjinv-footer">
      This is a computer-generated invoice. For authenticity, please verify at www.shreejewellers.com/verify
    </div>
  </div>
</body>
</html>