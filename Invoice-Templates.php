<?php include 'includes/header.php'; ?>


<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">

    <?php include 'includes/main.php'; ?>

<!-- 
    <section class="custdash-wrapper">

      <div class="custdash-container-full">

        <div class="custdash-topbar">
          <div>
            <h2 class="custdash-heading">Invoice Templates</h2>
            <p class="custdash-subtext">Choose and customize your invoice templates</p>
          </div>
        </div>

        <div class="custdash-template-grid">

          <div class="custdash-template-card ">

            <div class="custdash-template-preview">
              <iframe src="template1.php"></iframe>
              <span class="custdash-check">✔</span>
            </div>

            <div class="bottom">
              <h4>Basic Template</h4>
              <p>Simple and clean layout</p>

              <div class="custdash-template-actions">
                <button class="btn-primary">Use Template</button>
                <button class="btn-light" onclick="openPreview('template1.php')">Preview</button>
              </div>

            </div>
          </div>
          <div class="custdash-template-card">


            <div class="custdash-template-preview">
              <iframe src="template2.php"></iframe>
            </div>
            <span class="custdash-check">✔</span>

            <div class="bottom">
              <h4>Classic Template</h4>
              <p>Traditional invoice design</p>

              <div class="custdash-template-actions">
                <button class="btn-primary">Use Template</button>
                <button class="btn-light" onclick="openPreview('template2.php')">Preview</button>
              </div>
            </div>
          </div>

          <div class="custdash-template-card">

            <div class="custdash-template-preview"> <iframe src="template3.php"></iframe>
            </div>
            <span class="custdash-check">✔</span>

            <div class="bottom">
              <h4>Modern Template</h4>
              <p>Stylish and minimal design</p>

              <div class="custdash-template-actions">
                <button class="btn-primary">Use Template</button>
                <button class="btn-light" onclick="openPreview('template3.php')">Preview</button>
              </div>
            </div>


          </div>
          <div class="custdash-template-card">

            <div class="custdash-template-preview"> <iframe src="template4.php"></iframe>
            </div>
            <span class="custdash-check">✔</span>

            <div class="bottom">
              <h4>Premium Template</h4>
              <p>Luxury invoice design</p>

              <div class="custdash-template-actions">
                <button class="btn-primary">Use Template</button>
                <button class="btn-light" onclick="openPreview('template4.php')">Preview</button>
              </div>
            </div>
          </div>


          <div class="custdash-template-card">

            <div class="custdash-template-preview"> <iframe src="template5.php"></iframe>
            </div>
            <span class="custdash-check">✔</span>

            <div class="bottom">
              <h4>Business Template</h4>
              <p>Professional corporate style</p>

              <div class="custdash-template-actions">
                <button class="btn-primary">Use Template</button>
                <button class="btn-light" onclick="openPreview('template5.php')">Preview</button>
              </div>
            </div>
          </div>

          <div class="custdash-template-card">

            <div class="custdash-template-preview"> <iframe src="template6.php"></iframe>
            </div>
            <span class="custdash-check">✔</span>

            <div class="bottom">
              <h4>Elegant Template</h4>
              <p>Smooth and refined look</p>

              <div class="custdash-template-actions">
                <button class="btn-primary">Use Template</button>
                <button class="btn-light" onclick="openPreview('template6.php')">Preview</button>
              </div>
            </div>
          </div>

          <div class="custdash-template-card">

            <div class="custdash-template-preview"> <iframe src="template7.php"></iframe>
            </div>
            <span class="custdash-check">✔</span>

            <div class="bottom">
              <h4>Creative Template</h4>
              <p>Unique and colorful design</p>

              <div class="custdash-template-actions">
                <button class="btn-primary">Use Template</button>
                <button class="btn-light" onclick="openPreview('template7.php')">Preview</button>
              </div>
            </div>
          </div>


          <div class="custdash-template-card">

            <div class="custdash-template-preview"> <iframe src="template8.php"></iframe>
            </div>
            <span class="custdash-check">✔</span>

            <div class="bottom">
              <h4>Minimal Template</h4>
              <p>Clean and distraction-free</p>

              <div class="custdash-template-actions">
                <button class="btn-primary">Use Template</button>
                <button class="btn-light" onclick="openPreview('template8.php')">Preview</button>
              </div>

            </div>

          </div>

        </div>
    </section> -->
    <div class="invtpl-wrap">
  <div class="invtpl-head">
    <h2 class="invtpl-title">Invoice Templates</h2>
    <p class="invtpl-subtitle">Choose and customize your invoice templates</p>
  </div>

  <div class="invtpl-grid">
    <!-- Card 1 -->
    <div class="invtpl-card invtpl-card-active" data-template="Classic Template">
      <button class="invtpl-selectmark" type="button" aria-label="Selected template">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M7 12.5L10.2 15.7L17 9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>

      <div class="invtpl-thumb">
  <iframe src="template1.php"></iframe>
</div>
      <div class="invtpl-content">
        <h3 class="invtpl-card-title">Classic Template</h3>
        <p class="invtpl-card-text">Traditional invoice design</p>

        <div class="invtpl-actions">
          <button type="button" class="invtpl-btn invtpl-btn-primary invtpl-use-btn">Use Template</button>
          <button type="button" class="invtpl-btn invtpl-btn-light invtpl-preview-btn">Preview</button>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="invtpl-card" data-template="Modern Template">
      <button class="invtpl-selectmark" type="button" aria-label="Selected template">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M7 12.5L10.2 15.7L17 9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>

      <div class="invtpl-thumb">
  <iframe src="template2.php"></iframe>
      </div>

      <div class="invtpl-content">
        <h3 class="invtpl-card-title">Modern Template</h3>
        <p class="invtpl-card-text">Contemporary invoice layout</p>

        <div class="invtpl-actions">
          <button type="button" class="invtpl-btn invtpl-btn-primary invtpl-use-btn">Use Template</button>
          <button type="button" class="invtpl-btn invtpl-btn-light invtpl-preview-btn">Preview</button>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="invtpl-card" data-template="Minimal Template">
      <button class="invtpl-selectmark" type="button" aria-label="Selected template">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M7 12.5L10.2 15.7L17 9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>

      <div class="invtpl-thumb">
  <iframe src="template3.php"></iframe>
      </div>

      <div class="invtpl-content">
        <h3 class="invtpl-card-title">Minimal Template</h3>
        <p class="invtpl-card-text">Clean and simple design</p>

        <div class="invtpl-actions">
          <button type="button" class="invtpl-btn invtpl-btn-primary invtpl-use-btn">Use Template</button>
          <button type="button" class="invtpl-btn invtpl-btn-light invtpl-preview-btn">Preview</button>
        </div>
      </div>
    </div>

    <!-- Card 4 -->
    <div class="invtpl-card" data-template="Premium Template">
      <button class="invtpl-selectmark" type="button" aria-label="Selected template">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M7 12.5L10.2 15.7L17 9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>

      <div class="invtpl-thumb">
  <iframe src="template4.php"></iframe>
      </div>

      <div class="invtpl-content">
        <h3 class="invtpl-card-title">Premium Template</h3>
        <p class="invtpl-card-text">Luxury invoice design</p>

        <div class="invtpl-actions">
          <button type="button" class="invtpl-btn invtpl-btn-primary invtpl-use-btn">Use Template</button>
          <button type="button" class="invtpl-btn invtpl-btn-light invtpl-preview-btn">Preview</button>
        </div>
      </div>
    </div>


    <div class="invtpl-card" data-template="Premium Template">
      <button class="invtpl-selectmark" type="button" aria-label="Selected template">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M7 12.5L10.2 15.7L17 9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>

      <div class="invtpl-thumb">
  <iframe src="template5.php"></iframe>
      </div>

      <div class="invtpl-content">
        <h3 class="invtpl-card-title">Business Template</h3>
        <p class="invtpl-card-text">Professional corporate style</p>

        <div class="invtpl-actions">
          <button type="button" class="invtpl-btn invtpl-btn-primary invtpl-use-btn">Use Template</button>
          <button type="button" class="invtpl-btn invtpl-btn-light invtpl-preview-btn">Preview</button>
        </div>
      </div>

      

  </div>
    <div class="invtpl-card" data-template="Premium Template">
      <button class="invtpl-selectmark" type="button" aria-label="Selected template">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M7 12.5L10.2 15.7L17 9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>

      <div class="invtpl-thumb">
  <iframe src="template6.php"></iframe>
      </div>

      <div class="invtpl-content">
        <h3 class="invtpl-card-title">Elegant Template</h3>
        <p class="invtpl-card-text">Smooth and refined look</p>

        <div class="invtpl-actions">
          <button type="button" class="invtpl-btn invtpl-btn-primary invtpl-use-btn">Use Template</button>
          <button type="button" class="invtpl-btn invtpl-btn-light invtpl-preview-btn">Preview</button>
        </div>
      </div>
    </div>
  <div class="invtpl-card" data-template="Premium Template">
      <button class="invtpl-selectmark" type="button" aria-label="Selected template">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M7 12.5L10.2 15.7L17 9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>

      <div class="invtpl-thumb">
  <iframe src="template7.php"></iframe>
      </div>

      <div class="invtpl-content">
        <h3 class="invtpl-card-title">Creative Template</h3>
        <p class="invtpl-card-text">Unique and colorful design</p>

        <div class="invtpl-actions">
          <button type="button" class="invtpl-btn invtpl-btn-primary invtpl-use-btn">Use Template</button>
          <button type="button" class="invtpl-btn invtpl-btn-light invtpl-preview-btn">Preview</button>
        </div>
      </div>
    </div>
  <div class="invtpl-card" data-template="Premium Template">
      <button class="invtpl-selectmark" type="button" aria-label="Selected template">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M7 12.5L10.2 15.7L17 9" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>

      <div class="invtpl-thumb">
  <iframe src="template8.php"></iframe>
      </div>

      <div class="invtpl-content">
        <h3 class="invtpl-card-title">Minimal Template</h3>
        <p class="invtpl-card-text">Minimal Template</p>

        <div class="invtpl-actions">
          <button type="button" class="invtpl-btn invtpl-btn-primary invtpl-use-btn">Use Template</button>
          <button type="button" class="invtpl-btn invtpl-btn-light invtpl-preview-btn">Preview</button>
        </div>
      </div>
    </div>

</div>



</div>
<?php include 'includes/footer.php'; ?>