<?php include 'includes/header.php'; ?>

<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">

    <?php include 'includes/main.php'; ?>

    <!-- USE CUSTOMER CLASSES -->
    <section class="custdash-wrapper">
      <div class="custdash-container-full">

        <div class="custdash-topbar">
          <div class="custdash-head-left">
            <h2 class="custdash-heading">Colors</h2>
            <p class="custdash-subtext">Manage color grades and variants</p>
          </div>
          <!-- <a href="colorform.php" class="custdash-add-btn">
            <span>+</span>
            <span>Add Color</span>
          </a> -->

                          
      <button  class="custdash-add-btn" onclick="openModal()">+ Add Color</button>
<?php include 'Color-modal.php'; ?>
        </div>
       
        <div class="custdash-table-card">
          <div class="custdash-table-scroll">

            <table class="custdash-table">

              <thead>
                <tr>
                  <!-- <th>COLOR</th> -->
                  <th>NAME</th>
                  <th>TYPE</th>
                  <th>GRADE</th>
                  <th>DESCRIPTION</th>
                  <th class="text-right">ACTIONS</th>
                </tr>
              </thead>

              <tbody>

                <tr>
                  <!-- <td>
                    <span class="color-dot color-white"></span>
                    <span class="code">D</span>

                  </td> -->
                  <td>D (Colorless)</td>
                  <td><span class="badge blue">Diamond</span></td>
                  <td>Colorless</td>
                  <td>Absolutely colorless, highest grade</td>

                  <td class="actions">
                     <div class="purity-actions">
                    <a href="color-details-page.php" class="icon1 view">
                      <span class="icon view">

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </span>
                    </a>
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
                  <!-- <td>
                    <span class="color-dot color-white"></span>
                    <span class="code">E</span>

                  </td> -->
                  <td>Yellow Gold</td>
                  <td><span class="badge blue">Gold</span></td>
                  <td>Standard</td>
                  <td>Traditional yellow gold color</td>

                  <td class="actions">
                     <div class="purity-actions">
                    <a href="color-details-page.php" class="icon1 view">
                      <span class="icon view">

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </span>
                    </a>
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
                  <!-- <td>
                    <div class="row-left">

                      <span class="color-dot color-white"></span> <span class="code">F</span>
                    </div>

                  </td> -->
                  <td>F (Colorless)</td>
                  <td><span class="badge blue">Diamond</span></td>
                  <td>Colorless</td>
                  <td>Colorless, slight color detected</td>

                    <td class="actions">
                     <div class="purity-actions">
                    <a href="color-details-page.php" class="icon1 view">
                      <span class="icon view">

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </span>
                    </a>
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
                  <!-- <td>
                    <div class="row-left">
                      <input type="checkbox" /> 
                      <span class="color-dot color-white"></span>
                      <span class="code">G</span>

                    </div> 
                  </td> -->
                  <td>G (Near Colorless)</td>
                  <td><span class="badge blue">Diamond</span></td>
                  <td>Near Colorless</td>
                  <td>Near colorless, slight warmth</td>

                    <td class="actions">
                     <div class="purity-actions">
                    <a href="color-details-page.php" class="icon1 view">
                      <span class="icon view">

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </span>
                    </a>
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
                  <!-- <td>
                    <div class="row-left">
                      <span class="color-dot color-yellow"></span>
                      <span class="code">YG</span>
                    </div>
                  </td> -->
                  <td>Yellow Gold</td>
                  <td><span class="badge blue">Gold</span></td>
                  <td>Standard</td>
                  <td>Traditional yellow gold color</td>

                   <td class="actions">
                     <div class="purity-actions">
                    <a href="color-details-page.php" class="icon1 view">
                      <span class="icon view">

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </span>
                    </a>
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
                  <!-- <td>
                    <div class="row-left">
                      <span class="color-dot color-rose"></span>
                      <span class="code">RG</span>
                    </div>
                  </td> -->
                  <td>Rose Gold</td>
                  <td><span class="badge blue">Gold</span></td>
                  <td>Standard</td>
                  <td>Romantic rose gold color</td>

                   <td class="actions">
                     <div class="purity-actions">
                    <a href="color-details-page.php" class="icon1 view">
                      <span class="icon view">

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </span>
                    </a>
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
                  <!-- <td>
                    <div class="row-left">
                      <span class="color-dot color-grey"></span>
                      <span class="code">WG</span>
                    </div>
                  </td> -->
                  <td>White Gold</td>
                  <td><span class="badge blue">Gold</span></td>
                  <td>Standard</td>
                  <td>Modern white gold color</td>

                    <td class="actions">
                     <div class="purity-actions">
                    <a href="color-details-page.php" class="icon1 view">
                      <span class="icon view">

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </span>
                    </a>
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
                  <!-- <td>
                    <div class="row-left">
                      <span class="color-dot color-blue"></span>
                      <span class="code">FB</span>
                    </div> -->
                  </td>
                  <td>Fancy Blue</td>
                  <td><span class="badge blue">Diamond</span></td>
                  <td>Fancy Color</td>
                  <td>Rare fancy blue diamond color</td>

                  <td class="actions">
                     <div class="purity-actions">
                    <a href="color-details-page.php" class="icon1 view">
                      <span class="icon view">

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                          <path d="M1.37466 8.23224C1.3191 8.08256 1.3191 7.91792 1.37466 7.76824C1.9158 6.45614 2.83434 5.33427 4.01384 4.54484C5.19335 3.75541 6.58069 3.33398 8 3.33398C9.4193 3.33398 10.8066 3.75541 11.9861 4.54484C13.1657 5.33427 14.0842 6.45614 14.6253 7.76824C14.6809 7.91792 14.6809 8.08256 14.6253 8.23224C14.0842 9.54434 13.1657 10.6662 11.9861 11.4556C10.8066 12.2451 9.4193 12.6665 8 12.6665C6.58069 12.6665 5.19335 12.2451 4.01384 11.4556C2.83434 10.6662 1.9158 9.54434 1.37466 8.23224Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                          <path d="M8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z" stroke="#3FA9F5" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                      </span>
                    </a>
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

      <?php include 'includes/footer.php'; ?>