<?php include 'includes/header.php'; ?>


<div class="managefirm-page">

  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">

    <?php include 'includes/main.php'; ?>


    <section class="custdash-wrapper">

      <div class="custdash-container-full">

        <!-- HEADER -->
        <div class="custdash-topbar">
          <div>
            <h2 class="custdash-heading">Invoice Templates</h2>
            <p class="custdash-subtext">Choose and customize your invoice templates</p>
          </div>
        </div>

        <!-- GRID -->
        <div class="custdash-template-grid">

          <!-- CARD ACTIVE -->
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
          <!-- CARD -->
          <div class="custdash-template-card">


            <div class="custdash-template-preview">
              <iframe src="template2.php"></iframe>
            </div>
            <!-- <div class="custdash-template-preview">📄</div> -->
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

          <!-- CARD -->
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
          <!-- CARD -->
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
    </section>
</div>
<?php include 'includes/footer.php'; ?>