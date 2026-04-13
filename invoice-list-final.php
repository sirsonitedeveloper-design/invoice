<?php include 'includes/header.php'; ?>
<!-------------customer-form.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>

    <section class="txinvpage">

      <div class="txinvtop">
        <div>
          <h2 class="txinvtitle">Invoice Preview</h2>
          <p class="txinvsub">INV-2026-001</p>
        </div>
      </div>

      <div class="txinvbody">
        <div class="txinvcard">

          <div class="txinvhead">
            <div>
              <h1 class="txinvbrandtitle">Shree Jewellers Pvt Ltd</h1>
              <p class="txinvmeta">
                456 Commercial Street, Bangalore 560001<br>
                GSTIN: 29AABCS1234F1Z5<br>
                Phone: +91 80 2222 3333<br>
                Email: info@shreejewellers.com
              </p>
            </div>

            <div style="text-align:right;">
              <div class="txinvbadge">INVOICE</div>
              <p class="txinvrightmeta">
                Invoice # INV-2026-001<br>
                Date: 2026-03-11<br>
                Due Date: 2026-03-25
              </p>
            </div>
          </div>

          <div class="txinvsection">
            <div>
              <p class="txinvlabel">Bill To:</p>
              <h3 class="txinvcustname">Rajesh Kumar</h3>
              <p class="txinvcustmeta">
                123 MG Road, Bangalore<br>
                Email: rajesh.kumar@email.com<br>
                Phone: +91 98765 43210
              </p>
            </div>

            <span class="txinvpaid">Paid</span>
          </div>

          <table class="txinvtable">
            <thead>
              <tr>
                <th>Description</th>
                <th>HSN/SAC</th>
                <th>Qty</th>
                <th>Rate</th>
                <th>Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <div class="txinvitemname">Diamond Ring</div>
                  <div class="txinvitemsub">SKU: DR-2026-001</div>
                </td>
                <td>7113</td>
                <td>1</td>
                <td>₹1,25,000</td>
                <td>₹1,25,000</td>
              </tr>
            </tbody>
          </table>

          <div class="txinvsummary">
            <div class="txinvsumline"><span>Subtotal</span><strong>₹1,25,000</strong></div>
            <div class="txinvsumline"><span>CGST</span><strong>₹1,875</strong></div>
            <div class="txinvsumline"><span>SGST</span><strong>₹1,875</strong></div>
            <div class="txinvsumline txinvsumlinegreen"><span>Discount</span><strong>-₹5,000</strong></div>

            <div class="txinvtotal">
              <span>Total</span>
              <span class="txinvtotalvalue">₹1,23,750</span>
            </div>
          </div>

          <div class="txinvbottominfo">
            <div>
              <p class="txinvinfohead">Payment Method</p>
              <p class="txinvinfotext">Credit Card</p>
            </div>

            <div>
              <p class="txinvinfohead">Notes</p>
              <p class="txinvinfotext">Thank you for your business</p>
            </div>
          </div>

          <div class="txinvterms">
            <p class="txinvtermshead">TERMS & CONDITIONS</p>
            <p class="txinvtermstext">
              Payment due within 14 days. Late payment subject to 2% monthly interest.
            </p>
          </div>

          <div class="txinvsign">
            This is a computer-generated invoice.
          </div>

          <div class="txinvfooter">
            <button class="txinvbtn">Close</button>
            <button class="txinvbtn">Edit Invoice</button>
            <button class="txinvbtn txinvbtnprimary">Download PDF</button>
          </div>

        </div>
      </div>

    </section>
  </main>
</div>

<?php include 'includes/footer.php'; ?>