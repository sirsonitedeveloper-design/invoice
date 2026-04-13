<?php include 'includes/header.php'; ?>

  <div class="invx-page">
    <div class="invx-card">
      <div class="invx-top">
        <div class="invx-brand">
          <div class="invx-logo">

            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M7.0026 3.5H21.0026L25.6693 10.5L14.0026 25.6667L2.33594 10.5L7.0026 3.5Z" stroke="white" stroke-width="2.33333" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M12.8359 3.5L9.33594 10.5L14.0026 25.6667L18.6693 10.5L15.1693 3.5" stroke="white" stroke-width="2.33333" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M2.33594 10.5H25.6693" stroke="white" stroke-width="2.33333" stroke-linecap="round" stroke-linejoin="round" />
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
                  <path d="M9.9974 1.33301H3.9974C3.64377 1.33301 3.30464 1.47348 3.05459 1.72353C2.80454 1.97358 2.66406 2.31272 2.66406 2.66634V13.333C2.66406 13.6866 2.80454 14.0258 3.05459 14.2758C3.30464 14.5259 3.64377 14.6663 3.9974 14.6663H11.9974C12.351 14.6663 12.6902 14.5259 12.9402 14.2758C13.1903 14.0258 13.3307 13.6866 13.3307 13.333V4.66634L9.9974 1.33301Z" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M9.33594 1.33301V3.99967C9.33594 4.3533 9.47641 4.69244 9.72646 4.94248C9.97651 5.19253 10.3156 5.33301 10.6693 5.33301H13.3359" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M6.66927 6H5.33594" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M10.6693 8.66699H5.33594" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M10.6693 11.333H5.33594" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                  <clipPath id="clip0_92_197">
                    <rect width="16" height="16" fill="white" />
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
                  <path d="M5.33594 1.33301V3.99967" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M10.6641 1.33301V3.99967" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.6667 2.66699H3.33333C2.59695 2.66699 2 3.26395 2 4.00033V13.3337C2 14.07 2.59695 14.667 3.33333 14.667H12.6667C13.403 14.667 14 14.07 14 13.3337V4.00033C14 3.26395 13.403 2.66699 12.6667 2.66699Z" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M2 6.66699H14" stroke="#E17100" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                  <clipPath id="clip0_92_209">
                    <rect width="16" height="16" fill="white" />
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
<?php include 'includes/footer.php'; ?>