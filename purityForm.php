
        <?php include 'includes/header.php'; ?>

<div class="managefirm-page">
        <?php include 'includes/sidebar.php'; ?>
 <main class="managefirm-main">
 <?php include 'includes/main.php'; ?>
    <div class="customerform-page-card">

      <!-- HEADER -->
      <div class="customerform-page-head">
        <div class="customerform-page-head-left">
          <div class="customerform-page-icon">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_54_2650)">
<path d="M8.28086 12.9162C8.20647 12.6278 8.05615 12.3646 7.84555 12.154C7.63494 11.9434 7.37176 11.7931 7.08336 11.7187L1.97086 10.4004C1.88364 10.3756 1.80687 10.3231 1.75221 10.2508C1.69754 10.1784 1.66797 10.0902 1.66797 9.99956C1.66797 9.90889 1.69754 9.82069 1.75221 9.74835C1.80687 9.67601 1.88364 9.62348 1.97086 9.59872L7.08336 8.27956C7.37166 8.20523 7.63477 8.05503 7.84537 7.84459C8.05596 7.63414 8.20634 7.37113 8.28086 7.08289L9.5992 1.97039C9.6237 1.88282 9.67618 1.80567 9.74863 1.75072C9.82108 1.69576 9.90951 1.66602 10.0004 1.66602C10.0914 1.66602 10.1798 1.69576 10.2523 1.75072C10.3247 1.80567 10.3772 1.88282 10.4017 1.97039L11.7192 7.08289C11.7936 7.37128 11.9439 7.63447 12.1545 7.84507C12.3651 8.05567 12.6283 8.20599 12.9167 8.28039L18.0292 9.59789C18.1171 9.62214 18.1946 9.67456 18.2499 9.74712C18.3052 9.81968 18.3351 9.90836 18.3351 9.99956C18.3351 10.0908 18.3052 10.1794 18.2499 10.252C18.1946 10.3245 18.1171 10.377 18.0292 10.4012L12.9167 11.7187C12.6283 11.7931 12.3651 11.9434 12.1545 12.154C11.9439 12.3646 11.7936 12.6278 11.7192 12.9162L10.4009 18.0287C10.3764 18.1163 10.3239 18.1934 10.2514 18.2484C10.179 18.3033 10.0905 18.3331 9.99961 18.3331C9.90868 18.3331 9.82025 18.3033 9.7478 18.2484C9.67535 18.1934 9.62287 18.1163 9.59836 18.0287L8.28086 12.9162Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M16.667 2.5V5.83333" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M18.3333 4.16699H15" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M3.33301 14.167V15.8337" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M4.16667 15H2.5" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_54_2650">
<rect width="20" height="20" fill="white"/>
</clipPath>
</defs>
</svg>

          </div>
          <h2 class="customerform-page-title">Add New Purity Standard</h2>
        </div>
      </div>

      <!-- FORM -->
      <form class="customerform-main-form">

        <!-- BASIC -->
        <div class="customerform-form-block">
          <h4 class="customerform-block-title">BASIC INFORMATION</h4>

          <!-- Purity Name -->
          <div class="customerform-field-row customerform-field-row-single">
            <div class="customerform-field-col">
              <label class="customerform-label">Purity Name <span>*</span></label>
              <input class="customerform-input" placeholder="e.g., 22K Gold, 925 Silver">
            </div>
          </div>

          <!-- Metal + Percentage -->
          <div class="customerform-field-row">
            <div class="customerform-field-col">
              <label class="customerform-label">Metal Type <span>*</span></label>
              <input class="customerform-input">
            </div>

            <div class="customerform-field-col">
              <label class="customerform-label">Purity Percentage <span>*</span></label>
              <input class="customerform-input" placeholder="e.g., 91.6%, 99.9%">
            </div>
          </div>

          <!-- Hallmark -->
          <div class="customerform-field-row customerform-field-row-single">
            <div class="customerform-field-col">
              <label class="customerform-label">Hallmark Code <span>*</span></label>
              <input class="customerform-input" placeholder="e.g., K22, 925, PT950">
            </div>
          </div>

          <!-- Description -->
          <div class="customerform-field-row customerform-field-row-single">
            <div class="customerform-field-col">
              <label class="customerform-label">Description <span>*</span></label>
              <input class="customerform-input" placeholder="e.g., 91.6% Pure Gold">
            </div>
          </div>
        </div>

        <!-- USAGE -->
        <div class="customerform-form-block">
          <h4 class="customerform-block-title">USAGE INFORMATION</h4>

          <div class="customerform-field-row customerform-field-row-single">
            <div class="customerform-field-col">
              <label class="customerform-label">Commonly Used For</label>
              <input class="customerform-input" placeholder="e.g., Traditional Jewellery, Coins, Investment">
            </div>
          </div>

          <div class="customerform-field-row customerform-field-row-single">
            <div class="customerform-field-col">
              <label class="customerform-label">Additional Notes</label>
              <textarea class="customerform-input" style="height:100px;" placeholder="Enter any additional notes or specifications"></textarea>
            </div>
          </div>
        </div>

        <!-- FOOTER -->
        <div class="customerform-form-footer">
          <button type="button" class="customerform-btn customerform-btn-light"onclick="window.location.href='purity.php'">Cancel</button>
         
          <button type="submit" class="customerform-btn customerform-btn-dark">Add Purity</button>
        </div>

      </form>

    </div>
  </div>
</section>