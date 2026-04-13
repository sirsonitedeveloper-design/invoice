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
            <h2 class="custdash-heading">MMs</h2>
            <p class="custdash-subtext">Manage stone sizes in millimeters</p>
          </div>
          <!-- <a href="#" class="custdash-add-btn">
            <span>+</span>
            <span>Add Size</span>
          </a> -->
  <button  class="custdash-add-btn" onclick="openModal()">+ Add Size</button>
<?php include 'mm.modal.php'; ?>

        </div>

        <!-- TABLE -->

        <div class="custdash-table-card">
          <div class="custdash-table-scroll">
            <div class="custdash-table-card">
              <div class="custdash-table-scroll">

                <table class="custdash-table mm-table">

                  <thead>
                    <tr>
                      <th>NAME</th>
                      <th>TYPE</th>
                      <th>DESCRIPTION</th>
                      <th class="text-right">ACTIONS</th>
                    </tr>
                  </thead>

                  <tbody>

                    <tr>
                      <td>1.0 MM</td>
                      <td>Standard</td>
                      <td>1.0 millimeter size</td>
                     <td class="actions">
                         <div class="purity-actions">
  <button type="button" onclick="openModal(event)" class="subcategories-action-btn1">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                      </button>
                        <span class="icon delete" onclick="deleteRow(this)"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <g clip-path="url(#clip0_52_1303)">
                              <path d="M2 4H14" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M12.6667 4V13.3333C12.6667 14 12 14.6667 11.3333 14.6667H4.66666C3.99999 14.6667 3.33333 14 3.33333 13.3333V4" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M5.33333 3.99967V2.66634C5.33333 1.99967 5.99999 1.33301 6.66666 1.33301H9.33333C10 1.33301 10.6667 1.99967 10.6667 2.66634V3.99967" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M6.66667 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M9.33333 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                              <clipPath id="clip0_52_1303">
                                <rect width="16" height="16" fill="white" />
                              </clipPath>
                            </defs>
                          </svg></span>
</div>
                      </td>
                    </tr>

                    <tr>
                      <td>1.5 MM</td>
                      <td>Standard</td>
                      <td>1.5 millimeter size</td>
                      <td class="actions">
                         <div class="purity-actions">
  <button type="button" onclick="openModal(event)" class="subcategories-action-btn1">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                      </button>
                        <span class="icon delete" onclick="deleteRow(this)"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <g clip-path="url(#clip0_52_1303)">
                              <path d="M2 4H14" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M12.6667 4V13.3333C12.6667 14 12 14.6667 11.3333 14.6667H4.66666C3.99999 14.6667 3.33333 14 3.33333 13.3333V4" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M5.33333 3.99967V2.66634C5.33333 1.99967 5.99999 1.33301 6.66666 1.33301H9.33333C10 1.33301 10.6667 1.99967 10.6667 2.66634V3.99967" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M6.66667 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M9.33333 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                              <clipPath id="clip0_52_1303">
                                <rect width="16" height="16" fill="white" />
                              </clipPath>
                            </defs>
                          </svg></span>
</div>
                      </td>
                    </tr>

                    <tr>
                      <td>2.0 MM</td>
                      <td>Standard</td>
                      <td>2.0 millimeter size</td>
                      <td class="actions">
                         <div class="purity-actions">
  <button type="button" onclick="openModal(event)" class="subcategories-action-btn1">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                      </button>
                        <span class="icon delete" onclick="deleteRow(this)"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <g clip-path="url(#clip0_52_1303)">
                              <path d="M2 4H14" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M12.6667 4V13.3333C12.6667 14 12 14.6667 11.3333 14.6667H4.66666C3.99999 14.6667 3.33333 14 3.33333 13.3333V4" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M5.33333 3.99967V2.66634C5.33333 1.99967 5.99999 1.33301 6.66666 1.33301H9.33333C10 1.33301 10.6667 1.99967 10.6667 2.66634V3.99967" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M6.66667 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M9.33333 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                              <clipPath id="clip0_52_1303">
                                <rect width="16" height="16" fill="white" />
                              </clipPath>
                            </defs>
                          </svg></span>
</div>
                      </td>
                    </tr>

                    <tr>
                      <td>2.5 MM</td>
                      <td>Standard</td>
                      <td>2.5 millimeter size</td>
                     <td class="actions">
                         <div class="purity-actions">
  <button type="button" onclick="openModal(event)" class="subcategories-action-btn1">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                      </button>
                        <span class="icon delete" onclick="deleteRow(this)"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <g clip-path="url(#clip0_52_1303)">
                              <path d="M2 4H14" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M12.6667 4V13.3333C12.6667 14 12 14.6667 11.3333 14.6667H4.66666C3.99999 14.6667 3.33333 14 3.33333 13.3333V4" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M5.33333 3.99967V2.66634C5.33333 1.99967 5.99999 1.33301 6.66666 1.33301H9.33333C10 1.33301 10.6667 1.99967 10.6667 2.66634V3.99967" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M6.66667 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M9.33333 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                              <clipPath id="clip0_52_1303">
                                <rect width="16" height="16" fill="white" />
                              </clipPath>
                            </defs>
                          </svg></span>
</div>
                      </td>
                    </tr>

                    <tr>
                      <td>3.0 MM</td>
                      <td>Standard</td>
                      <td>3.0 millimeter size</td>
                      <td class="actions">
                         <div class="purity-actions">
  <button type="button" onclick="openModal(event)" class="subcategories-action-btn1">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                      </button>
                        <span class="icon delete" onclick="deleteRow(this)"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <g clip-path="url(#clip0_52_1303)">
                              <path d="M2 4H14" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M12.6667 4V13.3333C12.6667 14 12 14.6667 11.3333 14.6667H4.66666C3.99999 14.6667 3.33333 14 3.33333 13.3333V4" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M5.33333 3.99967V2.66634C5.33333 1.99967 5.99999 1.33301 6.66666 1.33301H9.33333C10 1.33301 10.6667 1.99967 10.6667 2.66634V3.99967" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M6.66667 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                              <path d="M9.33333 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                              <clipPath id="clip0_52_1303">
                                <rect width="16" height="16" fill="white" />
                              </clipPath>
                            </defs>
                          </svg></span>
</div>
                      </td>
                    </tr>

                  </tbody>

                </table>

              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

  </main>

</div>

<?php include 'includes/footer.php'; ?>