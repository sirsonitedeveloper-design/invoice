<?php include 'includes/header.php'; ?>

<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>
  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>


    <section class="customerform-page-section">
      <div class="customerform-page-wrap">

        <div class="customerform-page-card">
          <div class="customerform-page-head">
            <div class="customerform-page-head-left">
              <div class="customerform-page-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12.5026 1.66699H5.0026C4.56058 1.66699 4.13665 1.84259 3.82409 2.15515C3.51153 2.46771 3.33594 2.89163 3.33594 3.33366V16.667C3.33594 17.109 3.51153 17.5329 3.82409 17.8455C4.13665 18.1581 4.56058 18.3337 5.0026 18.3337H15.0026C15.4446 18.3337 15.8686 18.1581 16.1811 17.8455C16.4937 17.5329 16.6693 17.109 16.6693 16.667V5.83366L12.5026 1.66699Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M11.6641 1.66699V5.00033C11.6641 5.44235 11.8397 5.86628 12.1522 6.17884C12.4648 6.4914 12.8887 6.66699 13.3307 6.66699H16.6641" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M8.33073 7.5H6.66406" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M13.3307 10.833H6.66406" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M13.3307 14.167H6.66406" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>


              </div>
              <h2 class="customerform-page-title">Create New Invoice</h2>


            </div>

          </div>
          <!-- FORM -->
          <form class="customerform-main-form">

            <!-- ===== INVOICE DETAILS ===== -->
            <div class="customerform-form-block">
              <p class="customerform-block-title">Invoice Details</p>

              <div class="grid-3 customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">Invoice Number <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="INV-2026-001">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">Invoice Date <span>*</span></label>
                  <input type="date" class="customerform-input">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">Due Date <span>*</span></label>
                  <input type="date" class="customerform-input">
                </div>
              </div>
            </div>

            <!-- ===== CUSTOMER INFO ===== -->
            <div class="customerform-form-block">
              <p class="customerform-block-title">Customer Information</p>

              <div class="grid-2 customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">Customer Name <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="Enter name">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">Email <span>*</span></label>
                  <input type="email" class="customerform-input" placeholder="email@gmail.com">
                </div>
              </div>


              <div class="grid-2 customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">Phone <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="+91 98765 43210">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">GST Number</label>
                  <input type="text" class="customerform-input" placeholder="22AAAA0000A1Z5">
                </div>
              </div>

              <div class="customerform-field-col">
                <label class="customerform-label">Address</label>
                <textarea class="customerform-input" placeholder="Enter address"></textarea>
              </div>
            </div>
            <section class="packet-section">

              <!-- PRODUCT HEADER -->
              <div class="product-table">

                <div class="product-header">
                  <span>Category</span>
                  <span>Sub Category</span>
                  <span>Product Name</span>
                  <span>Pre Code</span>
                  <span>Post Code</span>
                  <span>Metal Rate</span>
                  <span>Qty</span>
                  <span>GS Wt</span>
                  <span>Net Wt</span>
                  <span>Fn Wt</span>
                  <span>Size</span>
                  <span>Wastage %</span>
                  <span>Mkg</span>
                  <span>Mkg Type</span>
                  <span>Mkg Amt</span>
                  <span>Gold Price</span>
                  <span>Final price</span>
                </div>

                <div class="product-row">
                  <input value="Gold">
                  <input value="Ring">
                  <input value="Ring wom">
                  <input value="RNG">
                  <input value="1">
                  <input value="140C">
                  <input value="4">
                  <input value="">
                  <input value="">
                  <input value="">
                  <input value="">
                  <input value="2.00">
                  <input value="">
                  <input value="Value">
                  <input value="100">
                  <input value="666">
                  <input value="690">
                </div>

              </div>

              <!-- PACKETS -->
              <div class="packet-card">

                <div class="packet-title">Packets</div>

                <div class="table-responsive">
                  <table class="packet-table">
                    <thead>
                      <tr>
                        <th>Packet No</th>
                        <th>Pieces</th>
                        <th>Cert.No.</th>
                        <th>Stone</th>
                        <th>Clarity</th>
                        <th>Color</th>
                        <th>Cut</th>
                        <th>Shape</th>
                        <th>Chalni</th>
                        <th>MM</th>
                        <th>Wt(CT)</th>
                        <th>Wt(GM)</th>
                        <th>UOM</th>
                        <th>Rate</th>
                        <th>Amount</th>
                      </tr>
                    </thead>

                    <tbody>
                      <tr>
                        <td><input value="002"></td>
                        <td><input value="1"></td>
                        <td><input value="sgsf43E"></td>
                        <td><input value="Ruby"></td>
                        <td><input value="fgb"></td>
                        <td><input value="fdg"></td>
                        <td><input value="gfd"></td>
                        <td><input value="xng"></td>
                        <td><input value="bf"></td>
                        <td><input value="0-1"></td>
                        <td><input value="2.00"></td>
                        <td><input value="0.40C"></td>
                        <td><input value="CT"></td>
                        <td><input value="1200"></td>
                        <td><input value="2400"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>

              </div>

            </section>

            <section class="billing-section">

              <!-- ================= ADDED ITEMS ================= -->
              <div class="card">
                <h3 class="section-title">Added Items</h3>

                <div class="table-responsive">
                  <table class="custom-table">
                    <thead>
                      <tr>
                        <th>Product</th>
                        <th>Code</th>
                        <th>Barcode</th>
                        <th>Net Wt</th>
                        <th>Fn Wt</th>
                        <th>Metal Rate</th>
                        <th>Making</th>
                        <th>Diamond Amt</th>
                        <th>Stone Amt</th>
                        <th>Pkt Amt</th>
                        <th>Final Amt</th>
                        <th>Action</th>
                      </tr>
                    </thead>

                    <tbody>
                      <tr>
                        <td>Ring women</td>
                        <td>RNG-1</td>
                        <td>1001</td>
                        <td>4.6</td>
                        <td>4.692</td>
                        <td>14000</td>
                        <td>1000.00</td>
                        <td>₹0.00</td>
                        <td>₹0.00</td>
                        <td>₹2400.00</td>
                        <td class="final">₹69088.00</td>
                        <td class="action">
                          <button class="btn edit">Edit</button>
                          <button class="btn delete">X</button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- ================= EXCHANGE ================= -->
              <div class="card">
                <div class="exchange-header">
                  <h3 class="section-title">Exchange/Old Gold</h3>
                  <button class="btn add">+ Add Item</button>
                </div>

                <div class="table-responsive">
                  <table class="custom-table">
                    <thead>
                      <tr>
                        <th>Description</th>
                        <th>Metal</th>
                        <th>Purity</th>
                        <th>Gross</th>
                        <th>Less</th>
                        <th>Net</th>
                        <th>Fine</th>
                        <th>Wanted Amt</th>
                        <th>Rate</th>
                        <th>Amount</th>
                        <th>Action</th>
                      </tr>
                    </thead>

                    <tbody>
                      <tr class="input-row">
                        <td><input type="text"></td>
                        <td><input type="text" value="Go"></td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="text" disabled></td>
                        <td><input type="text" disabled></td>
                        <td><input type="text"></td>
                        <td><input type="text"></td>
                        <td><input type="text" disabled></td>
                        <td><button class="btn delete">X</button></td>
                      </tr>
                    </tbody>
                  </table>
                </div>

              </div>

            </section>


            <section class="udhar-section">

              <!-- ===== HEADER TABLE ===== -->
              <div class="card">
                <h3 class="section-title red">Customer Unsettled Advance/Udhar</h3>

                <div class="table-responsive">
                  <table class="custom-table">
                    <thead>
                      <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Total Amount</th>
                        <th>Remaining Amount</th>
                        <th>Settle Amount</th>
                        <th>Action</th>
                      </tr>
                    </thead>

                    <tbody>
                      <tr>
                        <td>10-03-2026</td>
                        <td><span class="badge">advance</span></td>
                        <td>₹16000.00</td>
                        <td>₹16000.00</td>
                        <td>
                          <input type="text" placeholder="0.00" class="max">
                        </td>
                        <td>
                          <button class="btn max">Max</button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- ===== MAIN GRID ===== -->
              <div class="udhar-grid">

                <!-- LEFT SIDE -->
                <div class="card">
                  <div class="form-row">
                    <label>Total Making Charge</label>
                    <span>₹1000.00</span>
                  </div>

                  <div class="form-row">
                    <label>Making Discount %</label>
                    <input type="text" value="0">
                    <span>₹0.00</span>
                  </div>

                  <div class="form-row">
                    <label>Total Diamond/Stone/Pict</label>
                    <span>₹2400.00</span>
                  </div>

                  <div class="form-row">
                    <label>Diamond Discount %</label>
                    <input type="text" value="0">
                    <span>₹0.00</span>
                  </div>

                  <div class="form-row bold">
                    <label>Taxable Amount</label>
                    <span>₹69088.00</span>
                  </div>

                  <div class="form-row">
                    <label>Total Exchange</label>
                    <span>₹0.00</span>
                  </div>

                  <div class="form-row">
                    <label>Final Discount %</label>
                    <input type="text" value="0">
                    <span>₹0.00</span>
                  </div>

                  <div class="form-row">
                    <label>CGST %</label>
                    <input type="text" value="0">
                    <span>₹0.00</span>
                  </div>

                  <div class="form-row">
                    <label>SGST %</label>
                    <input type="text" value="0">
                    <span>₹0.00</span>
                  </div>

                  <div class="form-row">
                    <label>IGST %</label>
                    <input type="text" value="0.00">
                    <span>₹0.00</span>
                  </div>

                  <div class="total">
                    Total Amount ₹69088.00
                  </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="card">
                  <div class="form-row">
                    <label>Cash Received</label>
                    <input type="text" value="0">
                  </div>

                  <div class="form-row">
                    <label>Bank Received</label>
                    <input type="text" value="0">
                  </div>

                  <div class="form-row">
                    <label>Online Received</label>
                    <input type="text" value="0">
                  </div>

                  <div class="form-row">
                    <label>Card Received</label>
                    <input type="text" value="0.00">
                  </div>

                  <div class="remaining">
                    Remaining Amount ₹69088.00
                  </div>
                </div>

              </div>

            </section>



            <!-- ===== INVOICE ITEMS ===== -->
            <div class="customerform-form-block">

              <!-- HEADER -->
              <div class="invoice-items-head">
                <p class="customerform-block-title">Invoice Items</p>

                <button type="button" class="add-item-btn">
                  + Add Item
                </button>
              </div>

              <!-- ITEM BOX -->
              <div class="invoice-item-box">

                <!-- ROW 1 -->
                <div class="grid-4 customerform-field-row">
                  <div>
                    <label class="customerform-label">Item Name *</label>
                    <input type="text" class="customerform-input" placeholder="Diamond Ring">
                  </div>

                  <div>
                    <label class="customerform-label">SKU</label>
                    <input type="text" class="customerform-input" placeholder="DR-001">
                  </div>

                  <div>
                    <label class="customerform-label">HSN/SAC</label>
                    <input type="text" class="customerform-input" placeholder="7113">
                  </div>

                  <div>
                    <label class="customerform-label">Qty *</label>
                    <input type="number" class="customerform-input" value="1">
                  </div>
                </div>

                <!-- ROW 2 -->
                <div class="grid-2 customerform-field-row mt-10">
                  <div>
                    <label class="customerform-label">Rate *</label>
                    <input type="text" class="customerform-input" placeholder="₹1,25,000">
                  </div>

                  <div>
                    <label class="customerform-label">Amount *</label>
                    <input type="text" class="customerform-input" placeholder="₹1,25,000">
                  </div>
                </div>

              </div>

            </div>

            <!-- ===== PAYMENT ===== -->
            <div class="customerform-form-block">
              <p class="customerform-block-title">Payment & Additional Information</p>

              <div class="grid-2 customerform-field-row">
                <div class="customerform-field-col">
                  <label class="customerform-label">Payment Method <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="Cash / Card / UPI">
                </div>

                <div class="customerform-field-col">
                  <label class="customerform-label">Payment Status <span>*</span></label>
                  <input type="text" class="customerform-input" placeholder="Paid / Pending">
                </div>
              </div>

              <div class="customerform-field-col">
                <label class="customerform-label">Notes</label>
                <textarea class="customerform-input" placeholder="Additional notes"></textarea>
              </div>

              <div class="customerform-field-col">
                <label class="customerform-label">Terms & Conditions</label>
                <textarea class="customerform-input" placeholder="Enter terms"></textarea>
              </div>
            </div>

            <!-- ===== FOOTER ===== -->
            <div class="customerform-form-footer">
              <button type="button" class="customerform-btn customerform-btn-light">Cancel</button>
              <button type="submit" class="customerform-btn customerform-btn-dark">Create Invoice</button>
            </div>

          </form>
        </div>