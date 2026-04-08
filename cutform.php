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
<path d="M5 7.5C6.38071 7.5 7.5 6.38071 7.5 5C7.5 3.61929 6.38071 2.5 5 2.5C3.61929 2.5 2.5 3.61929 2.5 5C2.5 6.38071 3.61929 7.5 5 7.5Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6.76562 6.7666L9.99896 9.99993" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M16.6656 3.33301L6.76562 13.233" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M5 17.5C6.38071 17.5 7.5 16.3807 7.5 15C7.5 13.6193 6.38071 12.5 5 12.5C3.61929 12.5 2.5 13.6193 2.5 15C2.5 16.3807 3.61929 17.5 5 17.5Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M12.332 12.333L16.6654 16.6663" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



              </div>
              <h2 class="customerform-page-title">Add New Cut</h2>
                   

            </div>
               <!-- <p>Fill in the details to create a new packet</p> -->
          </div>
  <!-- FORM -->
 <form class="customerform-main-form">

  <div class="customerform-form-block">

    <!-- ROW 1 -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Cut Name <span>*</span></label>
        <input class="customerform-input" placeholder="Enter cut name">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Cut Code <span>*</span></label>
        <input class="customerform-input" placeholder="RB, PR, EM, etc.">
      </div>
    </div>

    <!-- ROW 2 -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Type <span>*</span></label>
        <input class="customerform-input">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Number of Facets <span>*</span></label>
        <input class="customerform-input" placeholder="58">
      </div>
    </div>

    <!-- ROW 3 -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Grade <span>*</span></label>
        <input class="customerform-input">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Popularity <span>*</span></label>
        <input class="customerform-input">
      </div>
    </div>

    <!-- DESCRIPTION -->
    <div class="customerform-field-col">
      <label class="customerform-label">Description <span>*</span></label>
      <textarea class="customerform-input" style="height:100px;" placeholder="Enter cut description"></textarea>
    </div>

    <!-- CHARACTERISTICS + IDEAL -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Characteristics <span>*</span></label>
        <textarea class="customerform-input" style="height:100px;" placeholder="Key characteristics of this cut"></textarea>
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Ideal For <span>*</span></label>
        <textarea class="customerform-input" style="height:100px;" placeholder="What jewelry types is this cut ideal for?"></textarea>
      </div>
    </div>

    <!-- SORT + STATUS -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Sort Order <span>*</span></label>
        <input class="customerform-input" placeholder="1">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Status <span>*</span></label>
        <input class="customerform-input">
      </div>
    </div>

  </div>

  <!-- FOOTER -->
  <div class="customerform-form-footer">
    <button type="button" class="customerform-btn customerform-btn-light" onclick="window.location.href='cuts.php'">
      Cancel
    </button>
    <button type="submit" class="customerform-btn customerform-btn-dark">
      Create Cut
    </button>
  </div>

</form>
</div>

