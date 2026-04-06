
<div class="admin-layout">

    <!-- SIDEBAR -->
    <div class="sidebar">
<img src="assets/images/logo.png" alt="logo" class="logo">

        <p class="menu-title">MAIN</p>

        
        <a href="index.php" class="menu-item " onclick="setActive(event, this)">
            <span class="icon"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.5 2.5H3.33333C2.8731 2.5 2.5 2.8731 2.5 3.33333V9.16667C2.5 9.6269 2.8731 10 3.33333 10H7.5C7.96024 10 8.33333 9.6269 8.33333 9.16667V3.33333C8.33333 2.8731 7.96024 2.5 7.5 2.5Z" stroke="grey" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M16.666 2.5H12.4993C12.0391 2.5 11.666 2.8731 11.666 3.33333V5.83333C11.666 6.29357 12.0391 6.66667 12.4993 6.66667H16.666C17.1263 6.66667 17.4993 6.29357 17.4993 5.83333V3.33333C17.4993 2.8731 17.1263 2.5 16.666 2.5Z" stroke="grey" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M16.666 10H12.4993C12.0391 10 11.666 10.3731 11.666 10.8333V16.6667C11.666 17.1269 12.0391 17.5 12.4993 17.5H16.666C17.1263 17.5 17.4993 17.1269 17.4993 16.6667V10.8333C17.4993 10.3731 17.1263 10 16.666 10Z" stroke="grey" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M7.5 13.333H3.33333C2.8731 13.333 2.5 13.7061 2.5 14.1663V16.6663C2.5 17.1266 2.8731 17.4997 3.33333 17.4997H7.5C7.96024 17.4997 8.33333 17.1266 8.33333 16.6663V14.1663C8.33333 13.7061 7.96024 13.333 7.5 13.333Z" stroke="grey" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/ stock>
</svg>
</span>
            <span>Dashboard</span>
        </a>

        <p class="menu-title">FIRM MANAGEMENT</p>
        <a href="clarities.php" class="menu-item" onclick="setActive(event, this)">
             <span class="icon">
  <img src="/assets/images/icons/firm.svg" alt="icon" />
</span>
            <span>Manage Firms</span>
        </a>
<a href="#" class="menu-item"onclick="setActive(event, this)" >
             <span class="icon">
  <img src="/assets/images/icons/firm.svg" alt="icon" />
</span>
            <span>Switch Firm</span>
        </a>
        <p class="menu-title">CUSTOMERS</p>
        <a href="#" class="menu-item" onclick="setActive(event, this)">
   <span class="icon">
  <img src="/assets/images/icons/customer.svg" alt="icon" />
</span>
            <span>Customers</span>
        </a>

        <p class="menu-title">INVENTORY</p>
       <a href="#" class="menu-item" onclick="toggleMenu(event, this)">
         <span class="icon">
  <img src="/assets/images/icons/products.svg" alt="icon" />
</span>
  <span>Products</span>
  
  <span class="arrow">›</span>
</a>

<div class="submenu">
  <a href="#">Item 1</a>
  <a href="#">Item 2</a>
  <a href="#">Hydraulic Tools</a>
  <a href="#">Bolt Tensioners</a>
  <a href="#">Pumps</a>
</div>

<div class="submenu" id="productMenu">
  <a href="#">Hydraulic Tools</a>
  <a href="#">Bolt Tensioners</a>
  <a href="#">Pumps</a>
</div>

        <a href="#" class="menu-item "onclick="setActive(event, this)">
              <span class="icon">
  <img src="/assets/images/icons/inventory.svg" alt="icon" />
</span>
            <span>Inventory</span>
        </a>

        <!-- <p class="menu-title">PACKET MANAGEMENT</p>
        <a href="packetsManagement.php" class="menu-item" onclick="loadPage(event, this)" >
            <span class="icon">
  <img src="/assets/images/icons/products.svg" alt="icon" />
</span>
            <span>Packets</span>
        </a> -->
 <p class="menu-title">PACKET MANAGEMENT</p>
        <!-- <p class="menu-item">Packets</p> -->
<a href="packet.php" class="menu-item"onclick="loadPage(event, this)">
  <img src="assets/images/icons/products.svg" alt="icon" class="menu-icon">
  Packets
</a>    

<!-- <a href="packet.php" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/ston.svg" alt="icon" class="menu-icon">
  Create Package
</a>    

        -->

        <p class="menu-title">MASTERS</p>
<a href="stons.php" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/ston.svg" alt="icon" class="menu-icon">
  Stones
</a>    

<a href="clarities.php" class="menu-item"onclick="loadPage(event, this)">

<!-- <a href="#" class="menu-item" onclick="setActive(event, this)"> -->
  <img src="assets/images/icons/clarities.svg" alt="icon" class="menu-icon">
  Clarities
</a>

<a href="#" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/color.svg" alt="icon" class="menu-icon">
  Colors
</a>

<a href="#" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/cuts.svg" alt="icon" class="menu-icon">
  Cuts
</a>
<a href="#" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/shapes.svg" alt="icon" class="menu-icon">
  Shapes
</a>

<a href="#" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/mms.svg" alt="icon" class="menu-icon">
  MMs
</a>

<a href="#" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/chalnis.svg" alt="icon" class="menu-icon">
  Chalnis
</a>
        <p class="menu-title">SALES</p>
        <a href="#" class="menu-item" onclick="setActive(event, this)">
            <span class="icon"> <span class="icon">
  <img src="/assets/images/icons/transction.svg" alt="icon" />
</span></span>
            <span>Transactions</span>
        </a>

        <p class="menu-title">INVOICES</p>

        <a href="#" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/invoice.svg" alt="icon" class="menu-icon">
  Invoice List
</a>

    <a href="#" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/invoiceTemplet.svg" alt="icon" class="menu-icon">
 Invoice Templates
</a>
        <!-- <a href="#" class="menu-item">Invoice List</a> -->
        <!-- <a href="#" class="menu-item">Invoice Templates</a> -->

        <p class="menu-title">ACCOUNTING REPORTS</p>

        <a href="#" class="menu-item" onclick="setActive(event, this)">
  <img src="assets/images/icons/trial.svg" alt="icon" class="menu-icon">
 Trial Balance
</a>

      <a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/ledger.svg" alt="icon" class="menu-icon">
 Ledger
</a>
    <a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/day.svg" alt="icon" class="menu-icon">
 Day Book
</a>

  <a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/expenses.svg" alt="icon" class="menu-icon">
 Expenses
</a>

<a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/balance.svg" alt="icon" class="menu-icon">
 Balance Sheet
</a>
<a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/profit.svg" alt="icon" class="menu-icon">
 Profit & Loss
</a>

<a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/customer.svg" alt="icon" class="menu-icon">
 Customer Transactions
</a>
        <!-- <a href="#" class="menu-item">Trial Balance</a> -->
        <!-- <a href="#" class="menu-item">Ledger</a> -->
        <!-- <a href="#" class="menu-item">Day Book</a> -->
        <!-- <a href="#" class="menu-item">Expenses</a> -->
        <!-- <a href="#" class="menu-item">Balance Sheet</a> -->
        <!-- <a href="#" class="menu-item">Profit & Loss</a>
        <a href="#" class="menu-item">Customer Transactions</a> -->

        <p class="menu-title">ITEM REPORTS</p>


        <a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/avalable.svg" alt="icon" class="menu-icon">
Available Stock</a>

      <a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/sold.svg" alt="icon" class="menu-icon">
Sold Stock
</a>
      <a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/stock.svg" alt="icon" class="menu-icon">
 Stock Summary
</a>
      <a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/old.svg" alt="icon" class="menu-icon">
 Old Metal Received
</a>
        <!-- <a href="#" class="menu-item">Available Stock</a>
        <a href="#" class="menu-item">Sold Stock</a>
        <a href="#" class="menu-item">Stock Summary</a>
        <a href="#" class="menu-item">Old Metal Received</a> -->

        <p class="menu-title">SETTINGS</p>
        <!-- <a href="#" class="menu-item logout">Logout</a> -->
          <a href="#" class="menu-item"onclick="setActive(event, this)">
  <img src="assets/images/icons/logout.svg" alt="icon" class="menu-icon">
Logout</a>

    </div>
