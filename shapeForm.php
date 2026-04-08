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
<path d="M6.91591 8.33366C6.80848 8.33952 6.70153 8.31556 6.60687 8.26443C6.51221 8.2133 6.43354 8.13698 6.37955 8.04393C6.32556 7.95087 6.29836 7.84469 6.30095 7.73714C6.30354 7.62958 6.33583 7.52484 6.39424 7.43449L9.49924 2.50033C9.54803 2.41247 9.61869 2.3387 9.70437 2.28618C9.79006 2.23367 9.88786 2.20418 9.98829 2.20057C10.0887 2.19697 10.1884 2.21937 10.2776 2.26561C10.3668 2.31185 10.4426 2.38036 10.4976 2.46449L13.5826 7.41699C13.6434 7.50432 13.6791 7.60662 13.686 7.71281C13.6928 7.819 13.6705 7.92504 13.6214 8.01945C13.5723 8.11386 13.4983 8.19305 13.4075 8.24843C13.3166 8.30381 13.2123 8.33329 13.1059 8.33366H6.91591Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M7.5 11.667H3.33333C2.8731 11.667 2.5 12.0401 2.5 12.5003V16.667C2.5 17.1272 2.8731 17.5003 3.33333 17.5003H7.5C7.96024 17.5003 8.33333 17.1272 8.33333 16.667V12.5003C8.33333 12.0401 7.96024 11.667 7.5 11.667Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M14.5846 17.5003C16.1955 17.5003 17.5013 16.1945 17.5013 14.5837C17.5013 12.9728 16.1955 11.667 14.5846 11.667C12.9738 11.667 11.668 12.9728 11.668 14.5837C11.668 16.1945 12.9738 17.5003 14.5846 17.5003Z" stroke="white" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



              </div>
              <h2 class="customerform-page-title">Add New Shape</h2>
                   

            </div>
               <!-- <p>Fill in the details to create a new packet</p> -->
          </div>
  <!-- FORM -->
 <form class="customerform-main-form">

  <div class="customerform-form-block">

    <!-- ROW 1 -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Shape Name <span>*</span></label>
        <input class="customerform-input" placeholder="Enter shape name">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Shape Code <span>*</span></label>
        <input class="customerform-input" placeholder="RND, SQR, OVL, etc.">
      </div>
    </div>

    <!-- ROW 2 -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Type <span>*</span></label>
        <input class="customerform-input">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Category <span>*</span></label>
        <input class="customerform-input">
      </div>
    </div>

    <!-- ROW 3 -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Popularity <span>*</span></label>
        <input class="customerform-input">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Dimensions <span>*</span></label>
        <input class="customerform-input" placeholder="e.g., Equal length and width">
      </div>
    </div>

    <!-- DESCRIPTION -->
    <div class="customerform-field-col">
      <label class="customerform-label">Description <span>*</span></label>
      <textarea class="newproduct-textarea"  placeholder="Enter shape description"></textarea>
    </div>

    <!-- CHARACTERISTICS + IDEAL -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Characteristics <span>*</span></label>
        <textarea class="newproduct-textarea "  placeholder="Key characteristics of this shape"></textarea>
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Ideal For <span>*</span></label>
        <textarea class="newproduct-textarea"  placeholder="What jewelry types is this shape ideal for?"></textarea>
      </div>
    </div>

    <!-- SORT + STATUS -->
    <div class="customerform-field-row">
      <div class="customerform-field-col">
        <label class="customerform-label">Sort Order <span>*</span></label>
        <input class="customerform-input " placeholder="1">
      </div>

      <div class="customerform-field-col">
        <label class="customerform-label">Status <span>*</span></label>
        <input class="customerform-input">
      </div>
    </div>

  </div>

  <!-- FOOTER -->
  <div class="customerform-form-footer">
    <button type="button" class="customerform-btn customerform-btn-light">Cancel</button>
    <button type="submit" class="customerform-btn customerform-btn-dark">Create Shape</button>
  </div>

</form>
</div>

