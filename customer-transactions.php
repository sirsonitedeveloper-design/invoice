<?php include 'includes/header.php'; ?>

<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">

    <?php include 'includes/main.php'; ?>

    <div class="custdash-wrapper">
      <div class="custdash-container-full">

        <!-- HEADER -->
        <div class="custdash-head-left">
          <h2 class="custdash-heading">Customer Transactions</h2>
          <p class="custdash-subtext">View all customer financial transactions</p>
        </div>

        <div class="custdash-toolbar" id="custdashToolbar">
          <div class="custdash-search-wrap">
            <span class="custdash-search-icon">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none">
                <path d="M21 21L16.65 16.65M18 11C18 14.866 14.866 18 11 18C7.13401 18 4 14.866 4 11C4 7.13401 7.13401 4 11 4C14.866 4 18 7.13401 18 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg>
            </span>
            <input type="text" class="custdash-search-input" id="custdashSearchInput" placeholder="Search customers...">
          </div>

          <div class="custdash-filter-wrapper">

            <!-- SEARCH -->
            <!-- <input 
    type="text" 
    id="searchInput" 
    class="custdash-filter-input"
    placeholder="Search customer transactions..." 
    onkeyup="filterTable()"
  > -->

            <!-- FILTER BUTTON -->
            <button type="button" class="custdash-filter-btn" id="custdashFilterBtn">
              <span>
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.33043 16.6667C8.33036 16.8215 8.37344 16.9733 8.45484 17.1051C8.53624 17.2368 8.65273 17.3433 8.79126 17.4125L10.4579 18.2458C10.585 18.3093 10.7262 18.3393 10.8681 18.3329C11.01 18.3264 11.148 18.2838 11.2688 18.2091C11.3896 18.1344 11.4893 18.03 11.5584 17.9059C11.6276 17.7818 11.6638 17.6421 11.6638 17.5V11.6667C11.6639 11.2537 11.8175 10.8554 12.0946 10.5492L18.1138 3.89167C18.2216 3.77213 18.2926 3.6239 18.318 3.4649C18.3434 3.3059 18.3222 3.14294 18.257 2.99573C18.1918 2.84851 18.0853 2.72335 17.9504 2.63538C17.8156 2.5474 17.6581 2.50038 17.4971 2.5H2.4971C2.33593 2.50006 2.17825 2.54685 2.04314 2.6347C1.90803 2.72255 1.80129 2.84769 1.73585 2.99497C1.67041 3.14225 1.64908 3.30534 1.67445 3.46449C1.69981 3.62364 1.77078 3.77203 1.87876 3.89167L7.8996 10.5492C8.17671 10.8554 8.33024 11.2537 8.33043 11.6667V16.6667Z" stroke="#0B1F3B" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

              </span>
              <span>Filter</span>
            </button>

            <!-- FILTER PANEL -->
            <div class="custdash-filter-panel" id="custdashFilterPanel">

              <label class="custdash-filter-label">Filter by Type</label>

              <select class="custdash-filter-select" id="typeFilter">
                <option value="">All</option>
                <option value="Sale">Sale</option>
                <option value="Payment">Payment</option>
              </select>

              <div class="custdash-filter-actions">
                <button type="button" class="custdash-filter-apply" onclick="applyFilter()">Apply</button>
                <button type="button" class="custdash-filter-reset" onclick="resetFilter()">Reset</button>
              </div>

            </div>

          </div>
        </div>

        <!-- TABLE -->
        <div class="custdash-table-card">
          <div class="custdash-table-scroll">

            <table class="custdash-table" id="customerTable">

              <thead>
                <tr>
                  <th>CUSTOMER</th>
                  <th>TYPE</th>
                  <th>AMOUNT</th>
                  <th>DATE</th>
                  <th>STATUS</th>
                </tr>
              </thead>

              <tbody>

                <tr>
                  <td>Rajesh Kumar</td>
                  <td><span class="badge sale">Sale</span></td>
                  <td>₹1,25,000</td>
                  <td>2026-03-11</td>
                  <td><span class="badge success">Completed</span></td>
                </tr>

                <tr>
                  <td>Priya Sharma</td>
                  <td><span class="badge sale">Sale</span></td>
                  <td>₹1,45,000</td>
                  <td>2026-03-11</td>
                  <td><span class="badge success">Completed</span></td>
                </tr>

                <tr>
                  <td>Amit Patel</td>
                  <td><span class="badge payment">Payment</span></td>
                  <td>₹50,000</td>
                  <td>2026-03-10</td>
                  <td><span class="badge received">Received</span></td>
                </tr>

                <tr>
                  <td>Neha Singh</td>
                  <td><span class="badge sale">Sale</span></td>
                  <td>₹85,000</td>
                  <td>2026-03-10</td>
                  <td><span class="badge success">Completed</span></td>
                </tr>

                <tr>
                  <td>Vikram Reddy</td>
                  <td><span class="badge payment">Payment</span></td>
                  <td>₹30,000</td>
                  <td>2026-03-09</td>
                  <td><span class="badge pending">Pending</span></td>
                </tr>

              </tbody>

            </table>

          </div>
        </div>

      </div>
    </div>

  </main>
</div>
<?php include 'includes/footer.php'; ?>