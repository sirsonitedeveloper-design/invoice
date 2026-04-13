
<?php include 'includes/header.php'; ?>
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
<?php include 'includes/footer.php'; ?>