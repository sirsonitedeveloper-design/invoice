<?php include 'includes/header.php'; ?>

<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">

    <?php include 'includes/main.php'; ?>

    <!-- USE CUSTOMER CLASSES -->
    <section class="custdash-wrapper">
      <div  class="custdash-container-full"> 

        <!-- TOP BAR -->
        <div class="custdash-topbar">
          <div class="custdash-head-left">
            <h2 class="custdash-heading">Transactions</h2>
            <p class="custdash-subtext">View all sales transactions</p>
          </div>
 <!-- <a href="colorform.php" class="custdash-add-btn">
            <span>+</span>
            <span>Add Color</span>
          </a> -->
         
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


          
          <button type="button" class="custdash-filter-btn" id="custdashFilterBtn">
            <span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                <path d="M4 6H20M7 12H17M10 18H14" stroke="#334155" stroke-width="2" stroke-linecap="round" />
              </svg>
            </span>
            <span>Filter</span>
          </button>

          <div class="custdash-filter-panel" id="custdashFilterPanel">
            <label class="custdash-filter-label" for="custdashCityFilter">Filter by City</label>
           <select class="custdash-filter-select" id="custdashCityFilter">
  <option value="all">All</option>
  <option value="Completed">Completed</option>
  <option value="Pending">Pending</option>
</select>

            <div class="custdash-filter-actions">
              <button type="button" class="custdash-filter-apply" id="custdashApplyFilter">Apply</button>
              <button type="button" class="custdash-filter-reset" id="custdashResetFilter">Reset</button>
            </div>
          </div>
        </div>



        <div class="custdash-table-card">
  <div class="custdash-table-scroll">

    <table class="custdash-table">

      <thead class="txn-thead">
        <tr>
          <th>TRANSACTION ID</th>
          <th>CUSTOMER NAME</th>
          <th>PRODUCTS</th>
          <th>AMOUNT</th>
          <th>PAYMENT METHOD</th>
          <th>DATE</th>
          <th>STATUS</th>
          <th>ACTIONS</th>
        </tr>
      </thead>

      <!-- ✅ TBODY -->
      <tbody>
        <tr>
          <td>TXN-001</td>
          <td>Rajesh Kumar</td>
          <td>Diamond Ring</td>
          <td>₹1,25,000</td>
          <td>Card</td>
          <td>2026-03-11</td>
           <td><span class="status1 completed">Completed</span></td>
          <td> <span class="icon view"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
  <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</svg></span></td>
        </tr>

        <tr>
          <td>TXN-002</td>
          <td>Priya Sharma</td>
          <td>Gold Necklace</td>
          <td>₹1,45,000</td>
          <td>Cash</td>
          <td>2026-03-11</td>
 <td><span class="status1 completed">Completed</span></td>          <td> <span class="icon view"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
  <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</svg></span></td>
        </tr>

        <tr>
          <td>TXN-003</td>
          <td>Amit Patel</td>
          <td>Silver Bracelet</td>
          <td>₹8,500</td>
          <td>UPI</td>
          <td>2026-03-10</td>
          <td><span class="status1 pending">Pending</span></td>
          <td> <span class="icon view"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
  <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</svg></span></td>
        </tr>

        <tr>
          <td>TXN-004</td>
          <td>Neha Singh</td>
          <td>Diamond Earrings</td>
          <td>₹85,000</td>
          <td>Card</td>
          <td>2026-03-10</td>
 <td><span class="status1 completed">Completed</span></td>  
         <td> <span class="icon view"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
  <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
</svg></span></td>
        </tr>
      </tbody>


    </table>

  </div>
</div>

</div>

<?php include 'includes/footer.php'; ?>