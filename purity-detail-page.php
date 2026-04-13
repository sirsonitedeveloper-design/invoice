<?php include 'includes/header.php'; ?>
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>
    <section class="puritypage">
      <div class="puritycard" id="purityCard">
        <div class="puritytop">
          <div class="puritytop-left">
            <span class="puritytop-iconwrap">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 3L13.7 7.3L18 9L13.7 10.7L12 15L10.3 10.7L6 9L10.3 7.3L12 3Z" stroke="white" stroke-width="1.6" stroke-linejoin="round" />
                <path d="M18 3V6" stroke="white" stroke-width="1.6" stroke-linecap="round" />
                <path d="M19.5 4.5H16.5" stroke="white" stroke-width="1.6" stroke-linecap="round" />
              </svg>
            </span>

            <div class="puritytop-text">
              <h2 class="puritytop-title">Purity Details</h2>
              <p class="puritytop-subtitle">Metal purity standard information</p>
            </div>
          </div>

          <button type="button" class="puritytop-close" id="purityTopClose" aria-label="Close">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              <path d="M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </button>
        </div>

        <div class="puritybody">
          <div class="purityhero">
            <div class="puritybadge-circle">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 3.75C15.4518 3.75 18.25 6.54822 18.25 10C18.25 11.8275 17.4653 13.4717 16.2145 14.6156L16.9772 19.0338C17.0678 19.5588 16.5088 19.9568 16.0403 19.705L12 17.5346L7.95967 19.705C7.4912 19.9568 6.93217 19.5588 7.02282 19.0338L7.78547 14.6156C6.53467 13.4717 5.75 11.8275 5.75 10C5.75 6.54822 8.54822 3.75 12 3.75Z" stroke="#CF8500" stroke-width="2" stroke-linejoin="round" />
              </svg>
            </div>

            <h1 class="puritymain-title"><strong>24K Gold</strong></h1>
            <p class="puritymain-subtitle">99.9% Pure Gold</p>

            <div class="puritytags">
              <span class="puritytag puritytag-gold">Gold</span>
              <span class="puritytag puritytag-blue">99.9%</span>
            </div>
          </div>

          <hr class="puritydivider" />

          <div class="puritystats">
            <div class="puritystat-box puritystat-blue">
              <div class="puritystat-top">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 16L8 12L11 15L18 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M14 8H18V12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M6 5V8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M4.5 6.5H7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                <span class="puritystat-label">Purity Percentage</span>
              </div>
              <div class="puritystat-value">99.9%</div>
            </div>

            <div class="puritystat-box puritystat-purple">
              <div class="puritystat-top">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M12 14.5C14.0711 14.5 15.75 12.8211 15.75 10.75C15.75 8.67893 14.0711 7 12 7C9.92893 7 8.25 8.67893 8.25 10.75C8.25 12.8211 9.92893 14.5 12 14.5Z" stroke="currentColor" stroke-width="1.8" />
                  <path d="M12 14.5V18.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M9.5 18.5H14.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M12 4V5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
                <span class="puritystat-label">Hallmark Code</span>
              </div>
              <div class="puritystat-value">K24</div>
            </div>
          </div>

          <div class="purityinfo">
            <h3 class="puritysection-title">Usage Information</h3>

            <div class="purityinfo-item">
              <p class="purityinfo-label">Metal Type</p>
              <p class="purityinfo-value">Gold</p>
            </div>

            <div class="purityinfo-item">
              <p class="purityinfo-label">Commonly Used For</p>
              <p class="purityinfo-value">Coins, Bars, Investment</p>
            </div>

            <div class="purityinfo-item">
              <p class="purityinfo-label">Additional Notes</p>
              <p class="purityinfo-value">Purest form of gold, very soft and malleable</p>
            </div>
          </div>
        </div>

        <div class="purityfooter">
          <button type="button" class="puritybtn puritybtn-close" id="purityBottomClose">Close</button>

          <a href="edit-purity.php" class="puritybtn puritybtn-edit">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M12 20H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              <path d="M16.5 3.5C17.3284 2.67157 18.6716 2.67157 19.5 3.5C20.3284 4.32843 20.3284 5.67157 19.5 6.5L8 18L3 19L4 14L16.5 3.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
            </svg>
            Edit Purity
          </a>
        </div>
      </div>
    </section>

  </main>
</div>

<?php include 'includes/footer.php'; ?>