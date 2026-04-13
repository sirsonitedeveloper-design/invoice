<?php include 'includes/header.php'; ?>
<!-------------customer-form.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>

    <div class="inventory-page">
      <h1 class="inventory-title">Inventory</h1>
      <p class="inventory-subtitle">Track your stock levels and inventory</p>

      <div class="inventory-stats">
        <div class="inventory-stat-card">
          <div>
            <div class="inventory-stat-label">Total Items</div>
            <div class="inventory-stat-value" id="inventoryTotalItems">248</div>
          </div>
          <div class="inventory-stat-icon inventory-icon-blue">
            <svg viewBox="0 0 24 24">
              <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
              <path d="M3.29 7L12 12l8.71-5"></path>
              <path d="M12 22V12"></path>
            </svg>
          </div>
        </div>

        <div class="inventory-stat-card">
          <div>
            <div class="inventory-stat-label">Available Stock</div>
            <div class="inventory-stat-value" id="inventoryAvailableStock">186</div>
          </div>
          <div class="inventory-stat-icon inventory-icon-green">
            <svg viewBox="0 0 24 24">
              <path d="M3 7h18"></path>
              <path d="M7 7V5a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v2"></path>
              <rect x="5" y="7" width="14" height="13" rx="2"></rect>
            </svg>
          </div>
        </div>

        <div class="inventory-stat-card">
          <div>
            <div class="inventory-stat-label">Low Stock Alerts</div>
            <div class="inventory-stat-value" id="inventoryLowStock">12</div>
          </div>
          <div class="inventory-stat-icon inventory-icon-red">
            <svg viewBox="0 0 24 24">
              <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
              <path d="M12 9v4"></path>
              <path d="M12 17h.01"></path>
            </svg>
          </div>
        </div>
      </div>

      <div class="inventory-toolbar">
        <div class="inventory-search">
          <svg viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="M20 20l-3.5-3.5"></path>
          </svg>
          <input type="text" id="inventorySearchInput" placeholder="Search inventory..." />
        </div>

        <button type="button" class="inventory-filter-btn" id="inventoryFilterBtn">
          <svg viewBox="0 0 24 24">
            <path d="M3 4h18l-7 8v6l-4 2v-8L3 4z"></path>
          </svg>
          Filter
        </button>

        <div class="inventory-filter-panel" id="inventoryFilterPanel">
          <label class="inventory-filter-label" for="inventoryCategoryFilter">Category</label>
          <select class="inventory-filter-select" id="inventoryCategoryFilter">
            <option value="">All Categories</option>
            <option value="Rings">Rings</option>
            <option value="Necklaces">Necklaces</option>
            <option value="Earrings">Earrings</option>
            <option value="Bracelets">Bracelets</option>
            <option value="Chains">Chains</option>
          </select>

          <label class="inventory-filter-label" for="inventoryStatusFilter" style="margin-top:12px;">Status</label>
          <select class="inventory-filter-select" id="inventoryStatusFilter">
            <option value="">All Status</option>
            <option value="In Stock">In Stock</option>
            <option value="Low Stock">Low Stock</option>
          </select>

          <div class="inventory-filter-actions">
            <button type="button" class="inventory-filter-apply" id="inventoryApplyFilter">Apply</button>
            <button type="button" class="inventory-filter-reset" id="inventoryResetFilter">Reset</button>
          </div>
        </div>
      </div>

      <div class="inventory-table-card">
        <div class="inventory-table-wrap">
          <table class="inventory-table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Weight</th>
                <th>Stock Quantity</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="inventoryTableBody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>
<?php include 'includes/footer.php'; ?>