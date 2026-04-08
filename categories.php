<?php include 'includes/header.php'; ?>
<!-------------categories.php---------------------->
<div class="managefirm-page">
  <?php include 'includes/sidebar.php'; ?>

  <main class="managefirm-main">
    <?php include 'includes/main.php'; ?>

    <section class="catgrid-page">
      <div class="catgrid-head">
        <div class="catgrid-head-left">
          <h1 class="catgrid-title">Categories</h1>
          <p class="catgrid-subtitle">Manage product categories</p>
        </div>

        <a href="customer-form.php" class="catgrid-add-btn">
          <span class="catgrid-add-icon">
            <svg viewBox="0 0 24 24" fill="none">
              <path d="M12 5V19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              <path d="M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </span>
          Add Category
        </a>
      </div>

      <div class="catgrid-list" id="catgridList">

        <div class="catgrid-card">
          <div class="catgrid-card-body">
            <h3 class="catgrid-card-title">Rings</h3>
            <p class="catgrid-card-count">45 Products</p>
          </div>
          <div class="catgrid-card-actions">
            <a href="edit-category.php" class="catgrid-btn catgrid-btn-edit">
              <span class="catgrid-btn-icon">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </span>
              Edit
            </a>

            <button type="button" class="catgrid-btn catgrid-btn-delete">
              <span class="catgrid-btn-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M10 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M14 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="1.8" />
                </svg>
              </span>
              Delete
            </button>
          </div>
        </div>

        <div class="catgrid-card">
          <div class="catgrid-card-body">
            <h3 class="catgrid-card-title">Necklaces</h3>
            <p class="catgrid-card-count">32 Products</p>
          </div>
          <div class="catgrid-card-actions">
            <a href="category-details.php" class="catgrid-btn catgrid-btn-edit">
              <span class="catgrid-btn-icon">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </span>
              Edit
            </a>

            <button type="button" class="catgrid-btn catgrid-btn-delete">
              <span class="catgrid-btn-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M10 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M14 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="1.8" />
                </svg>
              </span>
              Delete
            </button>
          </div>
        </div>

        <div class="catgrid-card">
          <div class="catgrid-card-body">
            <h3 class="catgrid-card-title">Earrings</h3>
            <p class="catgrid-card-count">58 Products</p>
          </div>
          <div class="catgrid-card-actions">
            <a href="edit-category.php" class="catgrid-btn catgrid-btn-edit">
              <span class="catgrid-btn-icon">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </span>
              Edit
            </a>

            <button type="button" class="catgrid-btn catgrid-btn-delete">
              <span class="catgrid-btn-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M10 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M14 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="1.8" />
                </svg>
              </span>
              Delete
            </button>
          </div>
        </div>

        <div class="catgrid-card">
          <div class="catgrid-card-body">
            <h3 class="catgrid-card-title">Bracelets</h3>
            <p class="catgrid-card-count">28 Products</p>
          </div>
          <div class="catgrid-card-actions">
            <a href="edit-category.php" class="catgrid-btn catgrid-btn-edit">
              <span class="catgrid-btn-icon">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </span>
              Edit
            </a>

            <button type="button" class="catgrid-btn catgrid-btn-delete">
              <span class="catgrid-btn-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M10 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M14 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="1.8" />
                </svg>
              </span>
              Delete
            </button>
          </div>
        </div>

        <div class="catgrid-card">
          <div class="catgrid-card-body">
            <h3 class="catgrid-card-title">Chains</h3>
            <p class="catgrid-card-count">42 Products</p>
          </div>
          <div class="catgrid-card-actions">
            <a href="edit-category.php" class="catgrid-btn catgrid-btn-edit">
              <span class="catgrid-btn-icon">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </span>
              Edit
            </a>

            <button type="button" class="catgrid-btn catgrid-btn-delete">
              <span class="catgrid-btn-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M10 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M14 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="1.8" />
                </svg>
              </span>
              Delete
            </button>
          </div>
        </div>

        <div class="catgrid-card">
          <div class="catgrid-card-body">
            <h3 class="catgrid-card-title">Crowns</h3>
            <p class="catgrid-card-count">12 Products</p>
          </div>
          <div class="catgrid-card-actions">
            <a href="edit-category.php" class="catgrid-btn catgrid-btn-edit">
              <span class="catgrid-btn-icon">
                 <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </span>
              Edit
            </a>

            <button type="button" class="catgrid-btn catgrid-btn-delete">
              <span class="catgrid-btn-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M10 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M14 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="1.8" />
                </svg>
              </span>
              Delete
            </button>
          </div>
        </div>

        <div class="catgrid-card">
          <div class="catgrid-card-body">
            <h3 class="catgrid-card-title">Anklets</h3>
            <p class="catgrid-card-count">18 Products</p>
          </div>
          <div class="catgrid-card-actions">
            <a href="edit-category.php" class="catgrid-btn catgrid-btn-edit">
              <span class="catgrid-btn-icon">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </span>
              Edit
            </a>

            <button type="button" class="catgrid-btn catgrid-btn-delete">
              <span class="catgrid-btn-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M10 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M14 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="1.8" />
                </svg>
              </span>
              Delete
            </button>
          </div>
        </div>

        <div class="catgrid-card">
          <div class="catgrid-card-body">
            <h3 class="catgrid-card-title">Pendants</h3>
            <p class="catgrid-card-count">36 Products</p>
          </div>
          <div class="catgrid-card-actions">
            <a href="edit-category.php" class="catgrid-btn catgrid-btn-edit">
              <span class="catgrid-btn-icon">
                 <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
              </span>
              Edit
            </a>

            <button type="button" class="catgrid-btn catgrid-btn-delete">
              <span class="catgrid-btn-icon">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4 7H20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M10 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M14 11V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                  <path d="M6 7L7 19C7.1 20.1 8 21 9.1 21H14.9C16 21 16.9 20.1 17 19L18 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                  <path d="M9 7V4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V7" stroke="currentColor" stroke-width="1.8" />
                </svg>
              </span>
              Delete
            </button>
          </div>
        </div>

      </div>
    </section>
  </main>
</div>
<!-------------categories.php end---------------------->
<?php include 'includes/footer.php'; ?>