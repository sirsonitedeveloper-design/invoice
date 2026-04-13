<?php include 'includes/header.php'; ?>


<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">

    <?php include 'includes/main.php'; ?>

    <!-- USE CUSTOMER CLASSES -->
    <section class="custdash-wrapper">
      <div class="custdash-container-full">

        <!-- TOP BAR -->
        <div class="custdash-topbar">
          <div class="custdash-head-left">
            <h2 class="custdash-heading">Day Book</h2>
            <p class="custdash-subtext">Daily financial transactions</p>
          </div>

          <div class="custdash-actions">
            <!-- <button class="custdash-btn light"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_67_1224)">
<path d="M6.66406 1.66699V5.00033" stroke="#0B1F3B" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3359 1.66699V5.00033" stroke="#0B1F3B" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M15.8333 3.33301H4.16667C3.24619 3.33301 2.5 4.0792 2.5 4.99967V16.6663C2.5 17.5868 3.24619 18.333 4.16667 18.333H15.8333C16.7538 18.333 17.5 17.5868 17.5 16.6663V4.99967C17.5 4.0792 16.7538 3.33301 15.8333 3.33301Z" stroke="#0B1F3B" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M2.5 8.33301H17.5" stroke="#0B1F3B" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_67_1224">
<rect width="20" height="20" fill="white"/>
</clipPath>
</defs>
</svg>
 Select Date</button> -->
            <div class="date-filter">

              <!-- BUTTON -->
              <button class="custdash-btn light" onclick="toggleDateDropdown()">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <g clip-path="url(#clip0_67_1224)">
                    <path d="M6.66406 1.66699V5.00033" stroke="#0B1F3B" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M13.3359 1.66699V5.00033" stroke="#0B1F3B" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M15.8333 3.33301H4.16667C3.24619 3.33301 2.5 4.0792 2.5 4.99967V16.6663C2.5 17.5868 3.24619 18.333 4.16667 18.333H15.8333C16.7538 18.333 17.5 17.5868 17.5 16.6663V4.99967C17.5 4.0792 16.7538 3.33301 15.8333 3.33301Z" stroke="#0B1F3B" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M2.5 8.33301H17.5" stroke="#0B1F3B" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                  </g>
                  <defs>
                    <clipPath id="clip0_67_1224">
                      <rect width="20" height="20" fill="white" />
                    </clipPath>
                  </defs>
                </svg> Select Date
              </button>

              <!-- DROPDOWN -->
              <div class="date-dropdown" id="dateDropdown">
                <input type="date" onchange="handleDate(this.value)">
              </div>

            </div>

            <button class="custdash-add-btn"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14 10V12.6667C14 13.0203 13.8595 13.3594 13.6095 13.6095C13.3594 13.8595 13.0203 14 12.6667 14H3.33333C2.97971 14 2.64057 13.8595 2.39052 13.6095C2.14048 13.3594 2 13.0203 2 12.6667V10" stroke="#fff" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M4.66406 6.66699L7.9974 10.0003L11.3307 6.66699" stroke="#fff" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M8 10V2" stroke="#fff" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
              </svg> Export</button>
          </div>
        </div>

        <!-- TABLE -->
        <div class="custdash-table-card">
          <div class="custdash-table-scroll">
            <table class="custdash-table daybook-table">

              <thead>
                <tr>
                  <th>TIME</th>
                  <th>TYPE</th>
                  <th>DESCRIPTION</th>
                  <th class="text-right">AMOUNT</th>
                  <th class="text-right">BALANCE</th>
                </tr>
              </thead>

              <tbody>

                <tr>
                  <td>10:30 AM</td>
                  <td><span class="badge success">Sale</span></td>
                  <td>Diamond Ring - Rajesh Kumar</td>
                  <td class="text-right">₹1,25,000</td>
                  <td class="text-right">₹1,25,000</td>
                </tr>

                <tr>
                  <td>11:15 AM</td>
                  <td><span class="badge success">Sale</span></td>
                  <td>Gold Necklace - Priya Sharma</td>
                  <td class="text-right">₹1,45,000</td>
                  <td class="text-right">₹2,70,000</td>
                </tr>

                <tr>
                  <td>02:30 PM</td>
                  <td><span class="badge info">Purchase</span></td>
                  <td>Raw Materials - Supplier A</td>
                  <td class="text-right negative">-₹85,000</td>
                  <td class="text-right">₹1,85,000</td>
                </tr>

                <tr>
                  <td>04:45 PM</td>
                  <td><span class="badge danger">Expense</span></td>
                  <td>Store Rent Payment</td>
                  <td class="text-right negative">-₹25,000</td>
                  <td class="text-right">₹1,60,000</td>
                </tr>

              </tbody>

            </table>
          </div>
        </div>

      </div>
    </section>
  </main>

</div>

<?php include 'includes/footer.php'; ?>