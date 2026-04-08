<?php include 'includes/header.php'; ?>

<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>
 <main class="managefirm-main">
      <?php include 'includes/main.php'; ?>


    <section class="customerform-page-section">
        <div class="customerform-page-wrap">

        <div class="customerform-page-card">
  <div class="customerform-page-head">
            <div class="customerform-page-head-left">
              <div class="customerform-page-icon">
               <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_70_5337)">
<path d="M11.2487 5.83333C11.4788 5.83333 11.6654 5.64679 11.6654 5.41667C11.6654 5.18655 11.4788 5 11.2487 5C11.0186 5 10.832 5.18655 10.832 5.41667C10.832 5.64679 11.0186 5.83333 11.2487 5.83333Z" fill="white" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M14.5846 9.16634C14.8148 9.16634 15.0013 8.97979 15.0013 8.74967C15.0013 8.51956 14.8148 8.33301 14.5846 8.33301C14.3545 8.33301 14.168 8.51956 14.168 8.74967C14.168 8.97979 14.3545 9.16634 14.5846 9.16634Z" fill="white" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M7.08464 6.66634C7.31475 6.66634 7.5013 6.47979 7.5013 6.24967C7.5013 6.01956 7.31475 5.83301 7.08464 5.83301C6.85452 5.83301 6.66797 6.01956 6.66797 6.24967C6.66797 6.47979 6.85452 6.66634 7.08464 6.66634Z" fill="white" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M5.41667 10.8333C5.64679 10.8333 5.83333 10.6468 5.83333 10.4167C5.83333 10.1865 5.64679 10 5.41667 10C5.18655 10 5 10.1865 5 10.4167C5 10.6468 5.18655 10.8333 5.41667 10.8333Z" fill="white" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10.0013 1.66699C5.41797 1.66699 1.66797 5.41699 1.66797 10.0003C1.66797 14.5837 5.41797 18.3337 10.0013 18.3337C10.773 18.3337 11.3746 17.712 11.3746 16.927C11.3746 16.5628 11.2246 16.2312 11.0105 15.9895C10.7688 15.7487 10.6455 15.4462 10.6455 15.052C10.6423 14.8686 10.6761 14.6864 10.7448 14.5163C10.8136 14.3463 10.9158 14.1918 11.0456 14.0621C11.1753 13.9324 11.3298 13.8301 11.4998 13.7614C11.6699 13.6926 11.8521 13.6588 12.0355 13.662H13.6988C16.2413 13.662 18.328 11.5762 18.328 9.03366C18.3055 5.01033 14.5521 1.66699 10.0013 1.66699Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<clipPath id="clip0_70_5337">
<rect width="20" height="20" fill="white"/>
</clipPath>
</defs>
</svg>


              </div>
              <h2 class="customerform-page-title">Add New Color</h2>
                   

            </div>
               <!-- <p>Fill in the details to create a new packet</p> -->
          </div>
  <!-- FORM -->
 <form class="customerform-main-form">

  <!-- BASIC -->
  <div class="customerform-form-block">
    <!-- <p class="customerform-block-title">BASIC INFORMATION</p> -->

    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Color Name <span>*</span></label>
        <input class="customerform-input" placeholder="Enter color name">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Color Code <span>*</span></label>
        <input class="customerform-input" placeholder="D, E, YG, etc.">
      </div>
    </div>

    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Type <span>*</span></label>
        <input class="customerform-input">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Grade <span>*</span></label>
        <input class="customerform-input">
      </div>
    </div>

    <!-- COLOR VALUE -->
    <div class="customerform-field-col">
      <label class="customerform-label">Color Value <span>*</span></label>
      <div class="color-input-group">
        <span class="color-preview"></span>
        <input class="customerform-input" placeholder="#FFFFFF">
      </div>
      <small class="color-help">Click the color box to use color picker or enter hex manually</small>
    </div>

    <!-- PRESETS -->
    <div class="customerform-field-col">
      <label class="customerform-label">Quick Select (Presets)</label>

      <div class="color-presets">

        <div class="preset"><span style="background:#fff;"></span>White</div>
        <div class="preset"><span style="background:#f5f5f5;"></span>Off-White</div>
        <div class="preset"><span style="background:#facc15;"></span>Yellow Gold</div>
        <div class="preset"><span style="background:#b76e79;"></span>Rose Gold</div>
        <div class="preset"><span style="background:#d1d5db;"></span>White Gold</div>
        <div class="preset"><span style="background:#9ca3af;"></span>Silver</div>

        <div class="preset"><span style="background:#e5e7eb;"></span>Platinum</div>
        <div class="preset"><span style="background:#3b82f6;"></span>Blue</div>
        <div class="preset"><span style="background:#fda4af;"></span>Pink</div>
        <div class="preset"><span style="background:#86efac;"></span>Green</div>
        <div class="preset"><span style="background:#fef08a;"></span>Yellow</div>
        <div class="preset"><span style="background:#ef4444;"></span>Red</div>

      </div>
    </div>

   <!-- DESCRIPTION -->
<div class="colorform-group">
  <!-- <label class="colorform-label">Description <span>*</span></label> -->
        <label class="customerform-label">Description <span>*</span></label>

  <textarea class="colorform-textarea" placeholder="Enter color description"></textarea>
</div>

<!-- SORT + STATUS -->
<div class="colorform-row">
  <div class="colorform-col">
    
    <label class="customerform-label">Sort Order <span>*</span></label>
    <input class="colorform-input" placeholder="1">
  </div>

  <div class="colorform-col">
    <label class="customerform-label">Status <span>*</span></label>
    <input class="colorform-input">
  </div>
</div>

  <!-- FOOTER -->
  <div class="customerform-form-footer">
    <button type="button" class="customerform-btn customerform-btn-light" onclick="window.location.href='color.php'">Cancel</button>
    <button type="submit" class="customerform-btn customerform-btn-dark">Create Color</button>
  </div>

</form>
</div>

