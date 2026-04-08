<?php include 'includes/header.php'; ?>
<!-------------product-list.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>


    <section class="prodlistx-page">
      <div class="prodlistx-head">
        <div class="prodlistx-head-left">
          <h1 class="prodlistx-title">Product List</h1>
          <p class="prodlistx-subtitle">Manage your jewellery inventory</p>
        </div>

        <a href="product-details-form.php" class="prodlistx-add-btn">
          <span class="prodlistx-add-icon">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M12 5V19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </span>
          Add Product
        </a>
      </div>

      <div class="prodlistx-toolbar">
        <div class="prodlistx-search-wrap">
          <span class="prodlistx-search-icon">
            <svg viewBox="0 0 24 24" fill="none">
              <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"></circle>
              <path d="M20 20L17 17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
            </svg>
          </span>
          <input type="text" id="prodlistxSearch" class="prodlistx-search-input" placeholder="Search products..." />
        </div>

        <button type="button" class="prodlistx-filter-btn" id="prodlistxFilterBtn">
          <span class="prodlistx-filter-icon">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M4 5H20L14 12V18L10 20V12L4 5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
            </svg>
          </span>
          Category Filter
        </button>
      </div>

      <div class="prodlistx-table-card">
        <div class="prodlistx-table-wrap">
          <table class="prodlistx-table">
            <thead>
              <tr>
                <th>PRODUCT NAME</th>
                <th>CATEGORY</th>
                <th>WEIGHT</th>
                <th>PURITY</th>
                <th>PRICE</th>
                <th>STOCK</th>
                <th>ACTIONS</th>
              </tr>
            </thead>

            <tbody id="prodlistxTableBody">
              <tr data-category="Rings">
                <td data-label="Product Name">Diamond Ring</td>
                <td data-label="Category">Rings</td>
                <td data-label="Weight">5.2g</td>
                <td data-label="Purity">22K</td>
                <td data-label="Price">₹1,25,000</td>
                <td data-label="Stock">
                  <span class="prodlistx-stock prodlistx-stock-green">12 units</span>
                </td>
                <td data-label="Actions">
                  <div class="prodlistx-actions">
                    <a href="product-details-page.php?id=1" class="prodlistx-action prodlistx-view" title="View">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M2 12C4.5 7.5 8 5 12 5C16 5 19.5 7.5 22 12C19.5 16.5 16 19 12 19C8 19 4.5 16.5 2 12Z" stroke="currentColor" stroke-width="2"></path>
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"></circle>
                      </svg>
                    </a>

                    <button type="button" class="prodlistx-action prodlistx-edit" title="Edit">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12.25 1.75015C12.5152 1.48493 12.8749 1.33594 13.25 1.33594C13.6251 1.33594 13.9848 1.48493 14.25 1.75015C14.5152 2.01537 14.6642 2.37508 14.6642 2.75015C14.6642 3.12522 14.5152 3.48493 14.25 3.75015L8.24134 9.75948C8.08304 9.91765 7.88748 10.0334 7.67267 10.0962L5.75734 10.6562C5.69997 10.6729 5.63917 10.6739 5.58128 10.6591C5.52339 10.6442 5.47056 10.6141 5.4283 10.5719C5.38605 10.5296 5.35593 10.4768 5.3411 10.4189C5.32627 10.361 5.32727 10.3002 5.34401 10.2428L5.90401 8.32748C5.96702 8.11285 6.08303 7.91752 6.24134 7.75948L12.25 1.75015Z" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>

                    <button type="button" class="prodlistx-action prodlistx-delete" title="Delete">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 7H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M10 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M14 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
                        <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="2"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>

              <tr data-category="Necklaces">
                <td data-label="Product Name">Gold Necklace</td>
                <td data-label="Category">Necklaces</td>
                <td data-label="Weight">28.5g</td>
                <td data-label="Purity">22K</td>
                <td data-label="Price">₹1,45,000</td>
                <td data-label="Stock">
                  <span class="prodlistx-stock prodlistx-stock-yellow">8 units</span>
                </td>
                <td data-label="Actions">
                  <div class="prodlistx-actions">
                    <button type="button" class="prodlistx-action prodlistx-view" title="View">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M2 12C4.5 7.5 8 5 12 5C16 5 19.5 7.5 22 12C19.5 16.5 16 19 12 19C8 19 4.5 16.5 2 12Z" stroke="currentColor" stroke-width="2"></path>
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"></circle>
                      </svg>
                    </button>

                    <button type="button" class="prodlistx-action prodlistx-edit" title="Edit">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12.25 1.75015C12.5152 1.48493 12.8749 1.33594 13.25 1.33594C13.6251 1.33594 13.9848 1.48493 14.25 1.75015C14.5152 2.01537 14.6642 2.37508 14.6642 2.75015C14.6642 3.12522 14.5152 3.48493 14.25 3.75015L8.24134 9.75948C8.08304 9.91765 7.88748 10.0334 7.67267 10.0962L5.75734 10.6562C5.69997 10.6729 5.63917 10.6739 5.58128 10.6591C5.52339 10.6442 5.47056 10.6141 5.4283 10.5719C5.38605 10.5296 5.35593 10.4768 5.3411 10.4189C5.32627 10.361 5.32727 10.3002 5.34401 10.2428L5.90401 8.32748C5.96702 8.11285 6.08303 7.91752 6.24134 7.75948L12.25 1.75015Z" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>

                    <button type="button" class="prodlistx-action prodlistx-delete" title="Delete">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 7H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M10 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M14 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
                        <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="2"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>

              <tr data-category="Earrings">
                <td data-label="Product Name">Diamond Earrings</td>
                <td data-label="Category">Earrings</td>
                <td data-label="Weight">4.8g</td>
                <td data-label="Purity">18K</td>
                <td data-label="Price">₹85,000</td>
                <td data-label="Stock">
                  <span class="prodlistx-stock prodlistx-stock-green">15 units</span>
                </td>
                <td data-label="Actions">
                  <div class="prodlistx-actions">
                    <button type="button" class="prodlistx-action prodlistx-view" title="View">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M2 12C4.5 7.5 8 5 12 5C16 5 19.5 7.5 22 12C19.5 16.5 16 19 12 19C8 19 4.5 16.5 2 12Z" stroke="currentColor" stroke-width="2"></path>
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"></circle>
                      </svg>
                    </button>

                    <button type="button" class="prodlistx-action prodlistx-edit" title="Edit">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12.25 1.75015C12.5152 1.48493 12.8749 1.33594 13.25 1.33594C13.6251 1.33594 13.9848 1.48493 14.25 1.75015C14.5152 2.01537 14.6642 2.37508 14.6642 2.75015C14.6642 3.12522 14.5152 3.48493 14.25 3.75015L8.24134 9.75948C8.08304 9.91765 7.88748 10.0334 7.67267 10.0962L5.75734 10.6562C5.69997 10.6729 5.63917 10.6739 5.58128 10.6591C5.52339 10.6442 5.47056 10.6141 5.4283 10.5719C5.38605 10.5296 5.35593 10.4768 5.3411 10.4189C5.32627 10.361 5.32727 10.3002 5.34401 10.2428L5.90401 8.32748C5.96702 8.11285 6.08303 7.91752 6.24134 7.75948L12.25 1.75015Z" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>

                    <button type="button" class="prodlistx-action prodlistx-delete" title="Delete">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 7H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M10 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M14 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
                        <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="2"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>

              <tr data-category="Bracelets">
                <td data-label="Product Name">Gold Bracelet</td>
                <td data-label="Category">Bracelets</td>
                <td data-label="Weight">12.3g</td>
                <td data-label="Purity">22K</td>
                <td data-label="Price">₹62,000</td>
                <td data-label="Stock">
                  <span class="prodlistx-stock prodlistx-stock-yellow">10 units</span>
                </td>
                <td data-label="Actions">
                  <div class="prodlistx-actions">
                    <button type="button" class="prodlistx-action prodlistx-view" title="View">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M2 12C4.5 7.5 8 5 12 5C16 5 19.5 7.5 22 12C19.5 16.5 16 19 12 19C8 19 4.5 16.5 2 12Z" stroke="currentColor" stroke-width="2"></path>
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"></circle>
                      </svg>
                    </button>

                    <button type="button" class="prodlistx-action prodlistx-edit" title="Edit">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12.25 1.75015C12.5152 1.48493 12.8749 1.33594 13.25 1.33594C13.6251 1.33594 13.9848 1.48493 14.25 1.75015C14.5152 2.01537 14.6642 2.37508 14.6642 2.75015C14.6642 3.12522 14.5152 3.48493 14.25 3.75015L8.24134 9.75948C8.08304 9.91765 7.88748 10.0334 7.67267 10.0962L5.75734 10.6562C5.69997 10.6729 5.63917 10.6739 5.58128 10.6591C5.52339 10.6442 5.47056 10.6141 5.4283 10.5719C5.38605 10.5296 5.35593 10.4768 5.3411 10.4189C5.32627 10.361 5.32727 10.3002 5.34401 10.2428L5.90401 8.32748C5.96702 8.11285 6.08303 7.91752 6.24134 7.75948L12.25 1.75015Z" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>

                    <button type="button" class="prodlistx-action prodlistx-delete" title="Delete">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 7H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M10 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M14 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
                        <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="2"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>

              <tr data-category="Chains">
                <td data-label="Product Name">Silver Chain</td>
                <td data-label="Category">Chains</td>
                <td data-label="Weight">15.2g</td>
                <td data-label="Purity">925</td>
                <td data-label="Price">₹8,500</td>
                <td data-label="Stock">
                  <span class="prodlistx-stock prodlistx-stock-green">25 units</span>
                </td>
                <td data-label="Actions">
                  <div class="prodlistx-actions">
                    <button type="button" class="prodlistx-action prodlistx-view" title="View">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M2 12C4.5 7.5 8 5 12 5C16 5 19.5 7.5 22 12C19.5 16.5 16 19 12 19C8 19 4.5 16.5 2 12Z" stroke="currentColor" stroke-width="2"></path>
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"></circle>
                      </svg>
                    </button>

                    <button type="button" class="prodlistx-action prodlistx-edit" title="Edit">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12.25 1.75015C12.5152 1.48493 12.8749 1.33594 13.25 1.33594C13.6251 1.33594 13.9848 1.48493 14.25 1.75015C14.5152 2.01537 14.6642 2.37508 14.6642 2.75015C14.6642 3.12522 14.5152 3.48493 14.25 3.75015L8.24134 9.75948C8.08304 9.91765 7.88748 10.0334 7.67267 10.0962L5.75734 10.6562C5.69997 10.6729 5.63917 10.6739 5.58128 10.6591C5.52339 10.6442 5.47056 10.6141 5.4283 10.5719C5.38605 10.5296 5.35593 10.4768 5.3411 10.4189C5.32627 10.361 5.32727 10.3002 5.34401 10.2428L5.90401 8.32748C5.96702 8.11285 6.08303 7.91752 6.24134 7.75948L12.25 1.75015Z" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                      </svg>
                    </button>

                    <button type="button" class="prodlistx-action prodlistx-delete" title="Delete">
                      <svg viewBox="0 0 24 24" fill="none">
                        <path d="M4 7H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M10 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M14 11V17" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
                        <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="2"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>
</div>
<!------------------product-list.php end---------------------->
<?php include 'includes/footer.php'; ?>