<?php include 'includes/header.php'; ?>
<!-------------customer.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>

    <section class="custdash-wrapper">
      <div class="custdash-container">

        <div class="custdash-topbar">
          <div class="custdash-head-left">
            <h2 class="custdash-heading">Customers</h2>
            <p class="custdash-subtext">Manage your customer database</p>
          </div>

          <button type="button" class="custdash-add-btn" id="custdashAddBtn">
            <span>
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M8 3V13M3 8H13" stroke="white" stroke-width="2" stroke-linecap="round" />
              </svg>
            </span>
            <span>Add Customer</span>
          </button>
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
              <option value="all">All Cities</option>
              <option value="New Delhi">New Delhi</option>
              <option value="Mumbai">Mumbai</option>
              <option value="Ahmedabad">Ahmedabad</option>
              <option value="Bangalore">Bangalore</option>
              <option value="Hyderabad">Hyderabad</option>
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
              <thead>
                <tr>
                  <th>CUSTOMER<br>NAME</th>
                  <th>PHONE</th>
                  <th>EMAIL</th>
                  <th>ADDRESS</th>
                  <th>TOTAL<br>PURCHASE</th>
                  <th>ACTIONS</th>
                </tr>
              </thead>
              <tbody id="custdashTableBody">
                <tr class="custdash-row" data-name="Rajesh Kumar" data-phone="+91 98765 43210" data-email="rajesh@example.com" data-address="New Delhi" data-purchase="₹4,56,000">
                  <td>Rajesh Kumar</td>
                  <td>
                    <span class="custdash-phone-top">+91</span>
                    <span class="custdash-phone-bottom">98765 43210</span>
                  </td>
                  <td>rajesh@example.com</td>
                  <td>New Delhi</td>
                  <td>₹4,56,000</td>
                  <td>
                    <div class="custdash-actions">
                      <button type="button" class="custdash-action-btn custdash-view-btn" title="View">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                          <path d="M2 12C3.8 7.8 7.4 5 12 5C16.6 5 20.2 7.8 22 12C20.2 16.2 16.6 19 12 19C7.4 19 3.8 16.2 2 12Z" stroke-width="1.8" />
                          <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                        </svg>
                      </button>
                      <button type="button" class="custdash-action-btn custdash-edit-btn" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M12.25 1.75015C12.5152 1.48493 12.8749 1.33594 13.25 1.33594C13.6251 1.33594 13.9848 1.48493 14.25 1.75015C14.5152 2.01537 14.6642 2.37508 14.6642 2.75015C14.6642 3.12522 14.5152 3.48493 14.25 3.75015L8.24134 9.75948C8.08304 9.91765 7.88748 10.0334 7.67267 10.0962L5.75734 10.6562C5.69997 10.6729 5.63917 10.6739 5.58128 10.6591C5.52339 10.6442 5.47056 10.6141 5.4283 10.5719C5.38605 10.5296 5.35593 10.4768 5.3411 10.4189C5.32627 10.361 5.32727 10.3002 5.34401 10.2428L5.90401 8.32748C5.96702 8.11285 6.08303 7.91752 6.24134 7.75948L12.25 1.75015Z" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </button>
                      <button type="button" class="custdash-action-btn custdash-delete-btn" title="Delete">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                          <path d="M3 6H21" stroke-width="1.8" stroke-linecap="round" />
                          <path d="M8 6V4C8 3.44772 8.44772 3 9 3H15C15.5523 3 16 3.44772 16 4V6" stroke-width="1.8" />
                          <path d="M19 6L18.133 18.142C18.0578 19.1948 17.1818 20 16.1263 20H7.87368C6.81825 20 5.9422 19.1948 5.86698 18.142L5 6" stroke-width="1.8" />
                          <path d="M10 11V16M14 11V16" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>

                <tr class="custdash-row" data-name="Priya Sharma" data-phone="+91 98765 43211" data-email="priya@example.com" data-address="Mumbai" data-purchase="₹3,25,000">
                  <td>Priya Sharma</td>
                  <td>
                    <span class="custdash-phone-top">+91</span>
                    <span class="custdash-phone-bottom">98765 43211</span>
                  </td>
                  <td>priya@example.com</td>
                  <td>Mumbai</td>
                  <td>₹3,25,000</td>
                  <td>
                    <div class="custdash-actions">
                      <button type="button" class="custdash-action-btn custdash-view-btn" title="View">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                          <path d="M2 12C3.8 7.8 7.4 5 12 5C16.6 5 20.2 7.8 22 12C20.2 16.2 16.6 19 12 19C7.4 19 3.8 16.2 2 12Z" stroke-width="1.8" />
                          <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                        </svg>
                      </button>
                      <button type="button" class="custdash-action-btn custdash-edit-btn" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M12.25 1.75015C12.5152 1.48493 12.8749 1.33594 13.25 1.33594C13.6251 1.33594 13.9848 1.48493 14.25 1.75015C14.5152 2.01537 14.6642 2.37508 14.6642 2.75015C14.6642 3.12522 14.5152 3.48493 14.25 3.75015L8.24134 9.75948C8.08304 9.91765 7.88748 10.0334 7.67267 10.0962L5.75734 10.6562C5.69997 10.6729 5.63917 10.6739 5.58128 10.6591C5.52339 10.6442 5.47056 10.6141 5.4283 10.5719C5.38605 10.5296 5.35593 10.4768 5.3411 10.4189C5.32627 10.361 5.32727 10.3002 5.34401 10.2428L5.90401 8.32748C5.96702 8.11285 6.08303 7.91752 6.24134 7.75948L12.25 1.75015Z" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </button>
                      <button type="button" class="custdash-action-btn custdash-delete-btn" title="Delete">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                          <path d="M3 6H21" stroke-width="1.8" stroke-linecap="round" />
                          <path d="M8 6V4C8 3.44772 8.44772 3 9 3H15C15.5523 3 16 3.44772 16 4V6" stroke-width="1.8" />
                          <path d="M19 6L18.133 18.142C18.0578 19.1948 17.1818 20 16.1263 20H7.87368C6.81825 20 5.9422 19.1948 5.86698 18.142L5 6" stroke-width="1.8" />
                          <path d="M10 11V16M14 11V16" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>

                <tr class="custdash-row" data-name="Amit Patel" data-phone="+91 98765 43212" data-email="amit@example.com" data-address="Ahmedabad" data-purchase="₹2,15,000">
                  <td>Amit Patel</td>
                  <td>
                    <span class="custdash-phone-top">+91</span>
                    <span class="custdash-phone-bottom">98765 43212</span>
                  </td>
                  <td>amit@example.com</td>
                  <td>Ahmedabad</td>
                  <td>₹2,15,000</td>
                  <td>
                    <div class="custdash-actions">
                      <button type="button" class="custdash-action-btn custdash-view-btn" title="View">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                          <path d="M2 12C3.8 7.8 7.4 5 12 5C16.6 5 20.2 7.8 22 12C20.2 16.2 16.6 19 12 19C7.4 19 3.8 16.2 2 12Z" stroke-width="1.8" />
                          <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                        </svg>
                      </button>
                      <button type="button" class="custdash-action-btn custdash-edit-btn" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M12.25 1.75015C12.5152 1.48493 12.8749 1.33594 13.25 1.33594C13.6251 1.33594 13.9848 1.48493 14.25 1.75015C14.5152 2.01537 14.6642 2.37508 14.6642 2.75015C14.6642 3.12522 14.5152 3.48493 14.25 3.75015L8.24134 9.75948C8.08304 9.91765 7.88748 10.0334 7.67267 10.0962L5.75734 10.6562C5.69997 10.6729 5.63917 10.6739 5.58128 10.6591C5.52339 10.6442 5.47056 10.6141 5.4283 10.5719C5.38605 10.5296 5.35593 10.4768 5.3411 10.4189C5.32627 10.361 5.32727 10.3002 5.34401 10.2428L5.90401 8.32748C5.96702 8.11285 6.08303 7.91752 6.24134 7.75948L12.25 1.75015Z" stroke="#4A5565" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </button>
                      <button type="button" class="custdash-action-btn custdash-delete-btn" title="Delete">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                          <path d="M3 6H21" stroke-width="1.8" stroke-linecap="round" />
                          <path d="M8 6V4C8 3.44772 8.44772 3 9 3H15C15.5523 3 16 3.44772 16 4V6" stroke-width="1.8" />
                          <path d="M19 6L18.133 18.142C18.0578 19.1948 17.1818 20 16.1263 20H7.87368C6.81825 20 5.9422 19.1948 5.86698 18.142L5 6" stroke-width="1.8" />
                          <path d="M10 11V16M14 11V16" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                      </button>
                    </div>
                  </td>
                </tr>

                <tr id="custdashEmptyState" class="custdash-empty-row" style="display:none;">
                  <td colspan="6">No customers found.</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </section>

  </main>
</div>
<!---------------------customer.php end---------------------->
<?php include 'includes/footer.php'; ?>






















