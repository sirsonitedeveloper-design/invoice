<?php include 'includes/header.php'; ?>
<!-------------subcategories.php---------------------->
<div class="managefirm-page">
    <?php include 'includes/sidebar.php'; ?>

    <main class="managefirm-main">
        <?php include 'includes/main.php'; ?>

        <div class="subcategories-page">
            <div class="subcategories-head">
                <div class="subcategories-head-left">
                    <h1 class="subcategories-title">Subcategories</h1>
                    <p class="subcategories-subtitle">Manage product subcategories</p>
                </div>

                <a href="add-subcategory.html" class="subcategories-add-btn">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 5v14"></path>
                        <path d="M5 12h14"></path>
                    </svg>
                    Add Subcategory
                </a>
            </div>

            <div class="subcategories-grid" id="subcategoriesGrid">
                <div class="subcategories-card">
                    <div class="subcategories-card-top">

                        <div class="subcategories-name">Engagement Rings</div>
                        <div class="subcategories-type">Rings</div>
                        <div class="subcategories-count">22 Products</div>
                    </div>
                    <div class="subcategories-actions">
                        <a href="edit-subcategory.html?id=1" class="subcategories-action-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Edit
                        </a>
                        <button type="button" class="subcategories-action-btn subcategories-delete-btn" onclick="deleteSubcategory(this)">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 6h18"></path>
                                <path d="M8 6V4h8v2"></path>
                                <path d="M19 6l-1 14H6L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>

                <div class="subcategories-card">
                    <div class="subcategories-card-top">

                        <div class="subcategories-name">Wedding Bands</div>
                        <div class="subcategories-type">Rings</div>
                        <div class="subcategories-count">18 Products</div>
                    </div>
                    <div class="subcategories-actions">
                        <a href="edit-subcategory.html?id=2" class="subcategories-action-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Edit
                        </a>
                        <button type="button" class="subcategories-action-btn subcategories-delete-btn" onclick="deleteSubcategory(this)">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 6h18"></path>
                                <path d="M8 6V4h8v2"></path>
                                <path d="M19 6l-1 14H6L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>

                <div class="subcategories-card">
                    <div class="subcategories-card-top">

                        <div class="subcategories-name">Gold Chains</div>
                        <div class="subcategories-type">Necklaces</div>
                        <div class="subcategories-count">15 Products</div>
                    </div>
                    <div class="subcategories-actions">
                        <a href="edit-subcategory.html?id=3" class="subcategories-action-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Edit
                        </a>
                        <button type="button" class="subcategories-action-btn subcategories-delete-btn" onclick="deleteSubcategory(this)">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 6h18"></path>
                                <path d="M8 6V4h8v2"></path>
                                <path d="M19 6l-1 14H6L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>

                <div class="subcategories-card">
                    <div class="subcategories-card-top">

                        <div class="subcategories-name">Diamond Necklaces</div>
                        <div class="subcategories-type">Necklaces</div>
                        <div class="subcategories-count">12 Products</div>
                    </div>
                    <div class="subcategories-actions">
                        <a href="edit-subcategory.html?id=4" class="subcategories-action-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Edit
                        </a>
                        <button type="button" class="subcategories-action-btn subcategories-delete-btn" onclick="deleteSubcategory(this)">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 6h18"></path>
                                <path d="M8 6V4h8v2"></path>
                                <path d="M19 6l-1 14H6L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>

                <div class="subcategories-card">
                    <div class="subcategories-card-top">

                        <div class="subcategories-name">Studs</div>
                        <div class="subcategories-type">Earrings</div>
                        <div class="subcategories-count">28 Products</div>
                    </div>
                    <div class="subcategories-actions">
                        <a href="edit-subcategory.html?id=5" class="subcategories-action-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Edit
                        </a>
                        <button type="button" class="subcategories-action-btn subcategories-delete-btn" onclick="deleteSubcategory(this)">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 6h18"></path>
                                <path d="M8 6V4h8v2"></path>
                                <path d="M19 6l-1 14H6L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>

                <div class="subcategories-card">
                    <div class="subcategories-card-top">

                        <div class="subcategories-name">Hoops</div>
                        <div class="subcategories-type">Earrings</div>
                        <div class="subcategories-count">20 Products</div>
                    </div>
                    <div class="subcategories-actions">
                        <a href="edit-subcategory.html?id=6" class="subcategories-action-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Edit
                        </a>
                        <button type="button" class="subcategories-action-btn subcategories-delete-btn" onclick="deleteSubcategory(this)">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 6h18"></path>
                                <path d="M8 6V4h8v2"></path>
                                <path d="M19 6l-1 14H6L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>

                <div class="subcategories-card">
                    <div class="subcategories-card-top">

                        <div class="subcategories-name">Bangles</div>
                        <div class="subcategories-type">Bracelets</div>
                        <div class="subcategories-count">16 Products</div>
                    </div>
                    <div class="subcategories-actions">
                        <a href="edit-subcategory.html?id=7" class="subcategories-action-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Edit
                        </a>
                        <button type="button" class="subcategories-action-btn subcategories-delete-btn" onclick="deleteSubcategory(this)">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 6h18"></path>
                                <path d="M8 6V4h8v2"></path>
                                <path d="M19 6l-1 14H6L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>

                <div class="subcategories-card">
                    <div class="subcategories-card-top">

                        <div class="subcategories-name">Tennis Bracelets</div>
                        <div class="subcategories-type">Bracelets</div>
                        <div class="subcategories-count">10 Products</div>
                    </div>
                    <div class="subcategories-actions">
                        <a href="edit-subcategory.html?id=8" class="subcategories-action-btn">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.2499 1.75015C12.5151 1.48493 12.8748 1.33594 13.2499 1.33594C13.625 1.33594 13.9847 1.48493 14.2499 1.75015C14.5151 2.01537 14.6641 2.37508 14.6641 2.75015C14.6641 3.12522 14.5151 3.48493 14.2499 3.75015L8.24123 9.75948C8.08293 9.91765 7.88737 10.0334 7.67257 10.0962L5.75723 10.6562C5.69987 10.6729 5.63906 10.6739 5.58117 10.6591C5.52329 10.6442 5.47045 10.6141 5.4282 10.5719C5.38594 10.5296 5.35583 10.4768 5.341 10.4189C5.32617 10.361 5.32717 10.3002 5.3439 10.2428L5.9039 8.32748C5.96692 8.11285 6.08292 7.91752 6.24123 7.75948L12.2499 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Edit
                        </a>
                        <button type="button" class="subcategories-action-btn subcategories-delete-btn" onclick="deleteSubcategory(this)">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 6h18"></path>
                                <path d="M8 6V4h8v2"></path>
                                <path d="M19 6l-1 14H6L5 6"></path>
                                <path d="M10 11v6"></path>
                                <path d="M14 11v6"></path>
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<!----------------subcategories.php end---------------------->
<?php include 'includes/footer.php'; ?>