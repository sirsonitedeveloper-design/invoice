  <!-- /*================================
          content table
=================================
01) manage-firm.php
02) switch-firm.php
03) customer.php
04) product-list.php
05) product-details-page.php
06) product-details-form.php
07) categories.php
08) category-details.php
09) customer-form.php
10) subcategories.php
11)  purity.php
*/ -->

<script>document.addEventListener("DOMContentLoaded", function () {

  const searchInputs = document.querySelectorAll(
    "#managefirmMainSearch, #prodlistxSearch, #custdashSearchInput"
  );

  if (searchInputs.length === 0) return;

  searchInputs.forEach(input => {
    input.addEventListener("input", function () {

      const value = this.value.toLowerCase();

      // TABLES
      document.querySelectorAll("table tbody tr").forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(value) ? "" : "none";
      });

      // CARDS
      document.querySelectorAll(
        ".catgrid-card, .managefirm-card, .subcategories-card"
      ).forEach(card => {
        const text = card.innerText.toLowerCase();
        card.style.display = text.includes(value) ? "" : "none";
      });

    });
  });

});</script>
<!-- ============================global sech bar================================== -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.getElementById("managefirmMainSearch");

  if (!searchInput) return;

  searchInput.addEventListener("input", function () {
    const value = this.value.toLowerCase();

    /* =========================
       1. CATEGORY CARDS
    ==========================*/
    const cards = document.querySelectorAll(".catgrid-card");

    cards.forEach(card => {
      const text = card.innerText.toLowerCase();
      card.style.display = text.includes(value) ? "" : "none";
    });

    /* =========================
       2. TABLE ROWS
    ==========================*/
    const rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {
      const text = row.innerText.toLowerCase();
      row.style.display = text.includes(value) ? "" : "none";
    });

    /* =========================
       3. GENERIC CARDS (future use)
    ==========================*/
    const genericCards = document.querySelectorAll(
      ".managefirm-card, .custdash-template-card, .subcategories-card"
    );

    genericCards.forEach(item => {
      const text = item.innerText.toLowerCase();
      item.style.display = text.includes(value) ? "" : "none";
    });

  });
});
</script>



<!-- ====================productlist on sidebar====================== -->

  <script>
  (function() {
    const firms = [{
        id: 1,
        name: "Shree Jewellers",
        place: "Main Branch"
      },
      {
        id: 2,
        name: "Shree Jewellers",
        place: "Connaught Place"
      },
      {
        id: 3,
        name: "Shree Jewellers",
        place: "South Extension"
      },
      {
        id: 4,
        name: "Shree Jewellers",
        place: "Karol Bagh"
      }
    ];

    const grid = document.getElementById("managefirmGrid");

    function renderFirms() {
      if (!grid) return;

      grid.innerHTML = "";

      if (!firms.length) {
        grid.innerHTML = '<div class="managefirm-empty">No firms found.</div>';
        return;
      }

      firms.forEach(function(firm) {
        const card = document.createElement("div");
        card.className = "managefirm-card";
        card.innerHTML = `
        <div class="managefirm-card-top">
          <div class="managefirm-card-logo">💎</div>
        </div>
        <div class="managefirm-card-name">${firm.name}</div>
        <div class="managefirm-card-place">${firm.place}</div>
        <div class="managefirm-card-actions">
          <button class="managefirm-btn managefirm-btn-edit" type="button" data-edit="${firm.id}">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_50_27)">
                <path d="M8 2H3.33333C2.97971 2 2.64057 2.14048 2.39052 2.39052C2.14048 2.64057 2 2.97971 2 3.33333V12.6667C2 13.0203 2.14048 13.3594 2.39052 13.6095C2.64057 13.8595 2.97971 14 3.33333 14H12.6667C13.0203 14 13.3594 13.8595 13.6095 13.6095C13.8595 13.3594 14 13.0203 14 12.6667V8" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12.2494 1.75015C12.5146 1.48493 12.8743 1.33594 13.2494 1.33594C13.6245 1.33594 13.9842 1.48493 14.2494 1.75015C14.5146 2.01537 14.6636 2.37508 14.6636 2.75015C14.6636 3.12522 14.5146 3.48493 14.2494 3.75015L8.24075 9.75948C8.08244 9.91765 7.88688 10.0334 7.67208 10.0962L5.75674 10.6562C5.69938 10.6729 5.63857 10.6739 5.58068 10.6591C5.5228 10.6442 5.46996 10.6141 5.42771 10.5719C5.38546 10.5296 5.35534 10.4768 5.34051 10.4189C5.32568 10.361 5.32668 10.3002 5.34341 10.2428L5.90341 8.32748C5.96643 8.11285 6.08243 7.91752 6.24075 7.75948L12.2494 1.75015Z" stroke="#0B1F3B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
              </g>
              <defs>
                <clipPath id="clip0_50_27">
                  <rect width="16" height="16" fill="white"/>
                </clipPath>
              </defs>
            </svg>
            Edit
          </button>
          <button class="managefirm-btn managefirm-btn-delete" type="button" data-delete="${firm.id}">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2 4H14" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12.6673 4V13.3333C12.6673 14 12.0007 14.6667 11.334 14.6667H4.66732C4.00065 14.6667 3.33398 14 3.33398 13.3333V4" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M5.33398 3.99967V2.66634C5.33398 1.99967 6.00065 1.33301 6.66732 1.33301H9.33398C10.0007 1.33301 10.6673 1.99967 10.6673 2.66634V3.99967" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M6.66602 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M9.33398 7.33301V11.333" stroke="#E7000B" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Delete
          </button>
        </div>
      `;
        grid.appendChild(card);
      });

      bindButtons();
    }

    function bindButtons() {
      document.querySelectorAll("[data-edit]").forEach(function(btn) {
        btn.addEventListener("click", function() {
          const id = btn.getAttribute("data-edit");
window.location.href = "edit-firm.php?id=" + encodeURIComponent(id);        });
      });

      document.querySelectorAll("[data-delete]").forEach(function(btn) {
        btn.addEventListener("click", function() {
          const id = Number(btn.getAttribute("data-delete"));
          const index = firms.findIndex(function(item) {
            return item.id === id;
          });
          if (index === -1) return;

          const ok = confirm("Are you sure you want to delete this firm?");
          if (!ok) return;

          firms.splice(index, 1);
          renderFirms();
        });
      });
    }

    function setupDropdown(dropId, btnId) {
      const drop = document.getElementById(dropId);
      const btn = document.getElementById(btnId);
      if (!drop || !btn) return;

      btn.addEventListener("click", function(e) {
        e.stopPropagation();

        document.querySelectorAll(".managefirm-dropdown").forEach(function(item) {
          if (item !== drop) {
            item.classList.remove("open");
          }
        });

        drop.classList.toggle("open");
      });
    }

    function setupProductsToggle() {
      const productToggle = document.querySelector(".managefirm-products-toggle");
      const productItem = document.querySelector(".managefirm-products-item");

      if (productToggle && productItem) {
        productToggle.addEventListener("click", function() {
          productItem.classList.toggle("open");
        });
      }
    }

    function setupSidebarToggle() {
      const page = document.querySelector(".managefirm-page");
      const toggleBtn = document.getElementById("managefirmToggleBtn");
      const overlay = document.getElementById("managefirmSidebarOverlay");

      if (!page || !toggleBtn || !overlay) return;

      toggleBtn.addEventListener("click", function(e) {
        e.preventDefault();
        e.stopPropagation();
        page.classList.toggle("managefirm-sidebar-open");
      });

      overlay.addEventListener("click", function() {
        page.classList.remove("managefirm-sidebar-open");
      });

      document.addEventListener("keydown", function(e) {
        if (e.key === "Escape") {
          page.classList.remove("managefirm-sidebar-open");
        }
      });
    }

    document.querySelectorAll(".managefirm-lang-option").forEach(function(option) {
      option.addEventListener("click", function() {
        const currentLang = document.getElementById("managefirmCurrentLang");
        const langDrop = document.getElementById("managefirmLangDrop");

        if (currentLang) {
          currentLang.textContent = option.getAttribute("data-lang");
        }

        if (langDrop) {
          langDrop.classList.remove("open");
        }
      });
    });

    document.addEventListener("click", function() {
      document.querySelectorAll(".managefirm-dropdown").forEach(function(item) {
        item.classList.remove("open");
      });
    });

    setupDropdown("managefirmLangDrop", "managefirmLangBtn");
    setupDropdown("managefirmAdminDrop", "managefirmAdminBtn");
    setupProductsToggle();
    setupSidebarToggle();
    renderFirms();
  })();
</script>


<script>
  document.addEventListener("DOMContentLoaded", function() {
    var toggleBtn = document.getElementById("managefirmToggleBtn");
    var managePage = document.querySelector(".managefirm-page");

    if (!toggleBtn || !managePage) return;

    toggleBtn.addEventListener("click", function(e) {
      e.stopPropagation();
      managePage.classList.toggle("managefirm-sidebar-open");
    });

    document.addEventListener("click", function(e) {
      var sidebar = document.querySelector(".managefirm-sidebar");
      if (!sidebar) return;

      if (
        managePage.classList.contains("managefirm-sidebar-open") &&
        !sidebar.contains(e.target) &&
        !toggleBtn.contains(e.target)
      ) {
        managePage.classList.remove("managefirm-sidebar-open");
      }
    });
  });
</script>

<script>
  /*================================
     02) switch-firm. php start
=================================*/

  function loadCards() {
    const cards = document.querySelectorAll(".swfirmx-card");
    console.log("card length:", cards.length);
    cards.forEach(function(card) {
      card.addEventListener("click", function() {
        // remove all active
        cards.forEach(function(c) {
          c.classList.remove("swfirmx-card-active");
        });

        // add active to clicked
        this.classList.add("swfirmx-card-active");
      });
    });
  }

  /*switch-firm.php end*/
</script>

<script>
  /*=======================================
      03)  customer.php start
========================================*/
  window.addEventListener('load', function() {
    const searchInput = document.getElementById('custdashSearchInput');
    const filterBtn = document.getElementById('custdashFilterBtn');
    const filterPanel = document.getElementById('custdashFilterPanel');
    const cityFilter = document.getElementById('custdashCityFilter');
    const applyFilterBtn = document.getElementById('custdashApplyFilter');
    const resetFilterBtn = document.getElementById('custdashResetFilter');
    const addBtn = document.getElementById('custdashAddBtn');
    const tableBody = document.getElementById('custdashTableBody');
    const emptyState = document.getElementById('custdashEmptyState');

    if (!searchInput || !filterBtn || !filterPanel || !cityFilter || !applyFilterBtn || !resetFilterBtn || !addBtn || !tableBody || !emptyState) {
      return;
    }

    //  ADD CUSTOMER REDIRECT FIX
    addBtn.addEventListener('click', function() {
      window.location.href = 'customer-form.php';
    });

    let activeCity = 'all';

    function getRows() {
      return Array.from(tableBody.querySelectorAll('.custdash-row'));
    }

    function applySearchAndFilter() {
      const searchValue = searchInput.value.trim().toLowerCase();
      const rows = getRows();
      let visibleCount = 0;

      rows.forEach(function(row) {
        const name = (row.dataset.name || '').toLowerCase();
        const phone = (row.dataset.phone || '').toLowerCase();
        const email = (row.dataset.email || '').toLowerCase();
        const address = (row.dataset.address || '').toLowerCase();

        const matchSearch =
          name.includes(searchValue) ||
          phone.includes(searchValue) ||
          email.includes(searchValue) ||
          address.includes(searchValue);

        const matchCity =
          activeCity === 'all' || row.dataset.address === activeCity;

        if (matchSearch && matchCity) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      emptyState.style.display = visibleCount === 0 ? '' : 'none';
    }

    filterBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      filterPanel.classList.toggle('custdash-filter-open');
    });

    document.addEventListener('click', function(e) {
      if (!filterPanel.contains(e.target) && !filterBtn.contains(e.target)) {
        filterPanel.classList.remove('custdash-filter-open');
      }
    });

    applyFilterBtn.addEventListener('click', function() {
      activeCity = cityFilter.value;
      applySearchAndFilter();
      filterPanel.classList.remove('custdash-filter-open');
    });

    resetFilterBtn.addEventListener('click', function() {
      cityFilter.value = 'all';
      activeCity = 'all';
      searchInput.value = '';
      applySearchAndFilter();
      filterPanel.classList.remove('custdash-filter-open');
    });

    searchInput.addEventListener('input', applySearchAndFilter);

    applySearchAndFilter();
  });
</script>


<script>
  /*================================
    04)  product-list.php start
=================================*/

  /*=============================
   05) product-details-page.php
  ===============================*/

  document.addEventListener("DOMContentLoaded", function() {
    const closeIcon = document.querySelector(".productdetails-closeicon");
    const closeBtn = document.querySelector(".productdetails-btn-close");

    function goToProductPage() {
      window.location.href = "product-list.php";
    }

    if (closeIcon) {
      closeIcon.addEventListener("click", goToProductPage);
    }

    if (closeBtn) {
      closeBtn.addEventListener("click", goToProductPage);
    }
  });
</script>

<script>
  /*================================
06) product-details-form.php start
=================================*/

  (function() {
    var imageInput = document.getElementById("newproductImage");
    var previewImg = document.getElementById("newproductPreviewImg");

    if (imageInput && previewImg) {
      imageInput.addEventListener("change", function(event) {
        var file = event.target.files && event.target.files[0];
        if (!file) return;

        var reader = new FileReader();
        reader.onload = function(e) {
          previewImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
      });
    }
  })();
</script>
<script>


  document.querySelector(".newproduct-btn-cancel").addEventListener("click", function() {
    window.history.back();
  });
</script>


<!-- ==========================================product list filter==================================== -->
 <script>
document.addEventListener("DOMContentLoaded", function () {

  const searchInput = document.getElementById("prodlistxSearch");
  const filterBtn = document.getElementById("prodlistxFilterBtn");
  const tableRows = document.querySelectorAll("#prodlistxTableBody tr");

  let selectedCategory = "";

  function applyFilter() {
    const searchValue = searchInput.value.toLowerCase();

    tableRows.forEach(row => {
      const text = row.innerText.toLowerCase();
      const rowCategory = (row.getAttribute("data-category") || "").toLowerCase();

      const matchSearch = text.includes(searchValue);
      const matchCategory =
        selectedCategory === "" || rowCategory.includes(selectedCategory);

      row.style.display = (matchSearch && matchCategory) ? "" : "none";
    });
  }

  searchInput.addEventListener("keyup", applyFilter);

  filterBtn.addEventListener("click", function () {
    const category = prompt("Enter category (Rings, Necklaces...)");

    if (category === null) return;

    selectedCategory = category.trim().toLowerCase();
    applyFilter();
  });

});
</script>
<script>
  /*================================
   07)   categories.php start
  ==================================*/
  document.addEventListener("DOMContentLoaded", function() {

    document.querySelectorAll(".catgrid-btn-delete").forEach(function(btn) {

      btn.addEventListener("click", function() {

        const card = btn.closest(".catgrid-card");
        const name = card.querySelector(".catgrid-card-title").innerText;

        const confirmDelete = confirm("Delete category: " + name + " ?");

        if (confirmDelete) {
          card.remove();
        }

      });

    });

  });
</script>

<script>
  /*================================
   08) category-details.php 
=================================*/


  (function() {
    const categoryDetailsModal = document.getElementById("categoryDetailsModal");
    const categoryDetailsCloseIcon = document.getElementById("categoryDetailsCloseIcon");
    const categoryDetailsBottomClose = document.getElementById("categoryDetailsBottomClose");

    function closeCategoryDetailsModal() {
      if (categoryDetailsModal) {
        categoryDetailsModal.style.display = "none";
      }
    }

    if (categoryDetailsCloseIcon) {
      categoryDetailsCloseIcon.addEventListener("click", closeCategoryDetailsModal);
    }

    if (categoryDetailsBottomClose) {
      categoryDetailsBottomClose.addEventListener("click", closeCategoryDetailsModal);
    }
  })();
</script>

<script>
  /*================================
   09) customer-form.php 
=================================*/
  const customerCloseBtn = document.getElementById("customerCloseBtn");
  const customerCancelBtn = document.getElementById("customerCancelBtn");

  function closeCustomerPage() {
    // 👉 customer list page URL इथे टाका
    window.location.href = "customer.php";
  }

  if (customerCloseBtn) {
    customerCloseBtn.addEventListener("click", closeCustomerPage);
  }

  if (customerCancelBtn) {
    customerCancelBtn.addEventListener("click", closeCustomerPage);
  }

  document.addEventListener("keydown", function(e) {
    if (e.key === "Escape") {
      closeCustomerPage();
    }
  });
</script>



<script>
  /*================================
   10) subcategories.php
   =================================*/

  function deleteSubcategory(button) {
    const card = button.closest(".subcategories-card");
    if (!card) return;

    const ok = confirm("Are you sure you want to delete this subcategory?");
    if (!ok) return;

    card.remove();
  }
</script>


<script>
  /*================================
   11) inventory.php
   =================================*/
  const inventoryData = [{
      product: "Diamond Ring",
      category: "Rings",
      weight: "5.2g",
      stock: "12 units",
      status: "In Stock"
    },
    {
      product: "Gold Necklace",
      category: "Necklaces",
      weight: "28.5g",
      stock: "8 units",
      status: "In Stock"
    },
    {
      product: "Diamond Earrings",
      category: "Earrings",
      weight: "4.8g",
      stock: "15 units",
      status: "In Stock"
    },
    {
      product: "Gold Bracelet",
      category: "Bracelets",
      weight: "12.3g",
      stock: "3 units",
      status: "Low Stock"
    },
    {
      product: "Silver Chain",
      category: "Chains",
      weight: "15.2g",
      stock: "25 units",
      status: "In Stock"
    }
  ];

  const inventoryTableBody = document.getElementById("inventoryTableBody");
  const inventorySearchInput = document.getElementById("inventorySearchInput");
  const inventoryFilterBtn = document.getElementById("inventoryFilterBtn");
  const inventoryFilterPanel = document.getElementById("inventoryFilterPanel");
  const inventoryCategoryFilter = document.getElementById("inventoryCategoryFilter");
  const inventoryStatusFilter = document.getElementById("inventoryStatusFilter");
  const inventoryApplyFilter = document.getElementById("inventoryApplyFilter");
  const inventoryResetFilter = document.getElementById("inventoryResetFilter");

  function renderInventoryRows(data) {
    inventoryTableBody.innerHTML = "";

    data.forEach(function(item) {
      const tr = document.createElement("tr");

      const statusClass =
        item.status === "Low Stock" ?
        "inventory-status inventory-status-low" :
        "inventory-status inventory-status-instock";

      tr.innerHTML = `
          <td>${item.product}</td>
          <td>${item.category}</td>
          <td>${item.weight}</td>
          <td>${item.stock}</td>
          <td><span class="${statusClass}">${item.status}</span></td>
        `;

      inventoryTableBody.appendChild(tr);
    });
  }

  function filterInventory() {
    const searchValue = inventorySearchInput.value.toLowerCase().trim();
    const categoryValue = inventoryCategoryFilter.value;
    const statusValue = inventoryStatusFilter.value;

    const filtered = inventoryData.filter(function(item) {
      const matchesSearch =
        item.product.toLowerCase().includes(searchValue) ||
        item.category.toLowerCase().includes(searchValue) ||
        item.weight.toLowerCase().includes(searchValue) ||
        item.stock.toLowerCase().includes(searchValue) ||
        item.status.toLowerCase().includes(searchValue);

      const matchesCategory = categoryValue === "" || item.category === categoryValue;
      const matchesStatus = statusValue === "" || item.status === statusValue;

      return matchesSearch && matchesCategory && matchesStatus;
    });

    renderInventoryRows(filtered);
  }

  inventoryFilterBtn.addEventListener("click", function(e) {
    e.stopPropagation();
    inventoryFilterPanel.classList.toggle("inventory-filter-open");
  });

  inventoryApplyFilter.addEventListener("click", function() {
    filterInventory();
    inventoryFilterPanel.classList.remove("inventory-filter-open");
  });

  inventoryResetFilter.addEventListener("click", function() {
    inventoryCategoryFilter.value = "";
    inventoryStatusFilter.value = "";
    inventorySearchInput.value = "";
    renderInventoryRows(inventoryData);
    inventoryFilterPanel.classList.remove("inventory-filter-open");
  });

  inventorySearchInput.addEventListener("input", filterInventory);

  document.addEventListener("click", function(e) {
    if (!inventoryFilterPanel.contains(e.target) && !inventoryFilterBtn.contains(e.target)) {
      inventoryFilterPanel.classList.remove("inventory-filter-open");
    }
  });

  renderInventoryRows(inventoryData);
</script>

<script>
  /*================================
          12) purity.php
  =================================*/
  function deletePurity(button) {
    const row = button.closest("tr");
    if (!row) return;

    const ok = confirm("Are you sure you want to delete this purity?");
    if (!ok) return;

    row.remove();
  }
</script>

<script>
  document.querySelectorAll(".dropdown").forEach(dropdown => {
    dropdown.addEventListener("click", function(e) {
      e.stopPropagation();

      document.querySelectorAll(".dropdown").forEach(d => {
        if (d !== dropdown) d.classList.remove("active");
      });

      this.classList.toggle("active");
    });
  });

  document.addEventListener("click", () => {
    document.querySelectorAll(".dropdown").forEach(d => {
      d.classList.remove("active");
    });
  });

  document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('salesChart');

    if (window.myChart) {
      window.myChart.destroy();
    }

    window.myChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Earnings',
          data: [12000, 15000, 18000, 22000, 25000, 28000],
          borderColor: '#3b82f6',
          borderWidth: 3,
          tension: 0.4,
          // borderDash: [6],
          pointRadius: 5
        }]
      },
      options: {
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          x: {
            grid: {
              borderDash: [4, 4]
            }
          },
          y: {
            grid: {
              borderDash: [4, 4]
            }
          }
        }
      }
    });


    const ctx2 = document.getElementById('donutChart');

    new Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: ['Gold', 'Silver', 'Diamond'],
        datasets: [{
          data: [45, 30, 25],
          backgroundColor: [
            '#c9a227', // gold
            '#bdbdbd', // silver
            '#9bd3e0' // diamond (light blue)
          ],

          // 🔥 THIS CREATES GAP BETWEEN SEGMENTS
          borderWidth: 6,
          borderColor: '#fff',

          // 🔥 THIS MAKES RING THICKNESS
          cutout: '65%'
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: false // you already have custom legend
          }
        }
      }
    });
  });

  function toggleMenu(e, el) {
    e.preventDefault();

    const submenu = el.nextElementSibling;

    submenu.classList.toggle("active");
    el.classList.toggle("active");
  }

  function setActive(event, el) {
    // event.preventDefault();

    document.querySelectorAll('.menu-item').forEach(item => {
      item.classList.remove('active');
    });

    el.classList.add('active');
  }



  function deleteRow(element) {
    // get the row (tr)
    const row = element.closest("tr");

    // optional confirm
    if (confirm("Are you sure you want to delete this packet?")) {
      row.remove();
    }
  }

  function goBack() {
    window.location.href = "packet.php"; // your packets page
  }

  function toggleMenu(event, el) {
    event.preventDefault();

    const submenu = el.nextElementSibling;

    // Close others
    document.querySelectorAll('.submenu').forEach(menu => {
      if (menu !== submenu) {
        menu.classList.remove('active');
      }
    });

    // Toggle current
    submenu.classList.toggle('active');
  }
</script>

<!-- =========================transaction filter========================== -->
<script>
  const filterBtn = document.getElementById("custdashFilterBtn");
  const filterPanel = document.getElementById("custdashFilterPanel");
  const applyBtn = document.getElementById("custdashApplyFilter");
  const resetBtn = document.getElementById("custdashResetFilter");
  const select = document.getElementById("custdashCityFilter");
  const rows = document.querySelectorAll(".custdash-table tbody tr");

  // Toggle panel
  filterBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    filterPanel.classList.toggle("show");
  });

  // Close outside
  document.addEventListener("click", (e) => {
    if (!filterBtn.contains(e.target) && !filterPanel.contains(e.target)) {
      filterPanel.classList.remove("show");
    }
  });

  // Apply filter
  applyBtn.addEventListener("click", () => {
    const value = select.value;

    rows.forEach(row => {
      const statusEl = row.querySelector(".status1");
      if (!statusEl) return;

      const status1 = statusEl.innerText.trim();

      if (value === "all" || status1 === value) {
        row.style.display = "";
      } else {
        row.style.display = "none";
      }
    });

    filterPanel.classList.remove("show");
  });

  // Reset filter
  resetBtn.addEventListener("click", () => {
    select.value = "all";

    rows.forEach(row => row.style.display = "");

    filterPanel.classList.remove("show");
  });
</script>

<!-- ===============================day book======================== -->
<script>
  function toggleDateDropdown() {
    const dropdown = document.getElementById("dateDropdown");
    dropdown.style.display =
      dropdown.style.display === "block" ? "none" : "block";
  }

  function handleDate(date) {
    alert("Selected Date: " + date);
  }
</script>

<!-- ===========================================customer transaction============================ -->
<script>
  /* APPLY FILTER */
  function applyFilter() {
    let type = document.getElementById("typeFilter").value;
    let rows = document.querySelectorAll("#customerTable tbody tr");

    rows.forEach(row => {
      let cellText = row.children[1].innerText.trim();

      if (type === "" || cellText === type) {
        row.style.display = "";
      } else {
        row.style.display = "none";
      }
    });

    document.getElementById("custdashFilterPanel").style.display = "none";
  }

  /* RESET FILTER */
  function resetFilter() {
    document.getElementById("typeFilter").value = "";

    let rows = document.querySelectorAll("#customerTable tbody tr");
    rows.forEach(row => {
      row.style.display = "";
    });
  }
</script>
<script>
  /* APPLY FILTER */
  function applyFilter() {
    let type = document.getElementById("typeFilter").value;
    let rows = document.querySelectorAll("#customerTable tbody tr");

    rows.forEach(row => {
      let cellText = row.children[1].innerText.trim();

      if (type === "" || cellText === type) {
        row.style.display = "";
      } else {
        row.style.display = "none";
      }
    });

    document.getElementById("custdashFilterPanel").style.display = "none";
  }

  /* RESET FILTER */
  function resetFilter() {
    document.getElementById("typeFilter").value = "";

    let rows = document.querySelectorAll("#customerTable tbody tr");
    rows.forEach(row => {
      row.style.display = "";
    });
  }
</script>

<!-- ========================templates============================ -->
<script>
const cards = document.querySelectorAll(".invtpl-card");

cards.forEach(card => {
  card.addEventListener("click", function () {

    // remove active from all
    cards.forEach(c => c.classList.remove("invtpl-card-active"));

    // add active to clicked
    card.classList.add("invtpl-card-active");

  });
});
</script>
<script>
document.querySelectorAll(".invtpl-preview-btn").forEach(btn => {
  btn.addEventListener("click", function (e) {
    e.stopPropagation();

    const card = btn.closest(".invtpl-card");
    const iframe = card.querySelector(".invtpl-thumb iframe");

    if (iframe) {
      window.open(iframe.src, "_blank"); // opens template page
    }
  });
});
</script>
<!-- =====================================catergory details page============================ -->
<script>
  function openCategory(category) {
    window.location.href = "category-details.php?category=" + category;
  }
</script>
<!-- =============================================modal=============================== -->
<script>
  function openModal() {
  document.getElementById("expenseModal").style.display = "flex";
}

function closeModal() {
  document.getElementById("expenseModal").style.display = "none";
}

/* CLOSE ON OUTSIDE CLICK */
window.onclick = function(e) {
  let modal = document.getElementById("expenseModal");
  if (e.target === modal) {
    modal.style.display = "none";
  }
}
</script>
<script>
function openModal(e) {
  if (e) e.stopPropagation(); // ✅ STOP card click

  document.getElementById("expenseModal").style.display = "flex";
}

function closeModal() {
  document.getElementById("expenseModal").style.display = "none";
}
</script>
<!-- ==============================================transaction======================================= -->

<script>
  (function () {
    const tableBody = document.getElementById("custtrxTbody");

    document.querySelectorAll(".custtrx-delete-btn").forEach(function (button) {
      button.addEventListener("click", function () {
        const row = this.closest("tr");
        if (row && confirm("Delete this transaction?")) {
          row.remove();
        }
      });
    });

    document.querySelectorAll(".custtrx-refund-btn").forEach(function (button) {
      button.addEventListener("click", function () {
        const row = this.closest("tr");
        if (!row) return;

        const typeBadge = row.querySelector(".custtrx-badge");
        if (typeBadge) {
          typeBadge.textContent = "Advance Refund";
          typeBadge.classList.remove("custtrx-badge-receipt");
          typeBadge.classList.add("custtrx-badge-refund");
        }

        this.remove();
        alert("Refund action completed.");
      });
    });

    const filterBtn = document.getElementById("custtrxFilterBtn");
    if (filterBtn) {
      filterBtn.addEventListener("click", function () {
        alert("Filter button clicked.");
      });
    }

    const downloadBtn = document.getElementById("custtrxDownloadBtn");
    if (downloadBtn) {
      downloadBtn.addEventListener("click", function () {
        alert("Download button clicked.");
      });
    }

    const printBtn = document.getElementById("custtrxPrintBtn");
    if (printBtn) {
      printBtn.addEventListener("click", function () {
        window.print();
      });
    }

    const addBtn = document.getElementById("custtrxAddBtn");
    if (addBtn) {
      addBtn.addEventListener("click", function () {
      });
    }
  })();
</script>

<!-- ===============================add transaction============================================ -->
 
<script>
  (function () {
    const form = document.getElementById("newcusttrxForm");
    const cancelBtn = document.getElementById("newcusttrxCancelBtn");
    const filterBtn = document.getElementById("newcusttrxFilterBtn");
    const downloadBtn = document.getElementById("newcusttrxDownloadBtn");
    const printBtn = document.getElementById("newcusttrxPrintBtn");

    if (form) {
      form.addEventListener("submit", function (e) {
        e.preventDefault();

        const customer = document.getElementById("newcusttrxCustomer");
        const date = document.getElementById("newcusttrxDate");
        const type = document.getElementById("newcusttrxType");
        const method = document.getElementById("newcusttrxMethod");
        const amount = document.getElementById("newcusttrxAmount");

        if (!customer.value.trim()) {
          alert("Please choose customer.");
          customer.focus();
          return;
        }

        if (!date.value.trim()) {
          alert("Please select transaction date.");
          date.focus();
          return;
        }

        if (!type.value.trim()) {
          alert("Please select transaction type.");
          type.focus();
          return;
        }

        if (!method.value.trim()) {
          alert("Please select payment method.");
          method.focus();
          return;
        }

        if (!amount.value || Number(amount.value) < 0) {
          alert("Please enter valid amount.");
          amount.focus();
          return;
        }

        alert("Transaction saved successfully.");
      });
    }

    if (cancelBtn) {
      cancelBtn.addEventListener("click", function () {
        form.reset();
        document.getElementById("newcusttrxDate").value = "2026-04-09";
        document.getElementById("newcusttrxAmount").value = "0.00";
        document.getElementById("newcusttrxRef").value = "Ref No";
        document.getElementById("newcusttrxNarration").value = "Description/Notes";
      });
    }

    if (filterBtn) {
      filterBtn.addEventListener("click", function () {
        alert("Filter button clicked.");
      });
    }

    if (downloadBtn) {
      downloadBtn.addEventListener("click", function () {
        alert("Download button clicked.");
      });
    }

    if (printBtn) {
      printBtn.addEventListener("click", function () {
        window.print();
      });
    }
  })();
</script>

<!-- ==================================trail-balanece==================== -->

</style>

<script>
(function () {
  const filterBtn = document.getElementById("trialbalxFilterBtn");
  const resetBtn = document.getElementById("trialbalxResetBtn");
  const fromDate = document.getElementById("trialbalxFromDate");
  const toDate = document.getElementById("trialbalxToDate");
  const tbody = document.getElementById("trialbalxTbody");
  const totalDebitEl = document.getElementById("trialbalxTotalDebit");
  const totalCreditEl = document.getElementById("trialbalxTotalCredit");

  if (!tbody) return;

  const allRows = Array.from(tbody.querySelectorAll("tr"));
  const dataRows = allRows.filter(function (row) {
    return !row.classList.contains("trialbalx-total-row");
  });

  function activateRow(clickedRow) {
    dataRows.forEach(function (row) {
      row.classList.remove("trialbalx-active-row");
    });
    clickedRow.classList.add("trialbalx-active-row");
  }

  dataRows.forEach(function (row) {
    row.addEventListener("click", function (e) {
      if (e.target.tagName.toLowerCase() === "a") {
        e.preventDefault();
      }
      activateRow(this);
    });
  });

  function parseDateValue(value) {
    if (!value) return null;
    return new Date(value + "T00:00:00");
  }

  function parseAmount(text) {
    return parseFloat(String(text).replace(/,/g, "")) || 0;
  }

  function formatAmount(num) {
    return num.toLocaleString("en-IN", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }

  function updateTotals() {
    let totalDebit = 0;
    let totalCredit = 0;

    dataRows.forEach(function (row) {
      if (!row.classList.contains("trialbalx-hidden-row")) {
        const debitCell = row.querySelector(".trialbalx-debit");
        const creditCell = row.querySelector(".trialbalx-credit");

        totalDebit += parseAmount(debitCell ? debitCell.textContent : 0);
        totalCredit += parseAmount(creditCell ? creditCell.textContent : 0);
      }
    });

    totalDebitEl.textContent = formatAmount(totalDebit);
    totalCreditEl.textContent = formatAmount(totalCredit);
  }

  if (filterBtn) {
    filterBtn.addEventListener("click", function () {
      const fromVal = parseDateValue(fromDate.value);
      const toVal = parseDateValue(toDate.value);

      if (!fromVal && !toVal) {
        alert("Please select From Date or To Date.");
        return;
      }

      if (fromVal && toVal && fromVal > toVal) {
        alert("From Date should not be greater than To Date.");
        return;
      }

      let visibleCount = 0;

      dataRows.forEach(function (row) {
        const rowDateValue = row.getAttribute("data-date");
        const rowDate = parseDateValue(rowDateValue);
        let isVisible = true;

        if (fromVal && rowDate && rowDate < fromVal) {
          isVisible = false;
        }

        if (toVal && rowDate && rowDate > toVal) {
          isVisible = false;
        }

        if (isVisible) {
          row.classList.remove("trialbalx-hidden-row");
          visibleCount++;
        } else {
          row.classList.add("trialbalx-hidden-row");
          row.classList.remove("trialbalx-active-row");
        }
      });

      updateTotals();

      if (visibleCount === 0) {
        alert("No records found for selected date range.");
      }
    });
  }

  if (resetBtn) {
    resetBtn.addEventListener("click", function () {
      fromDate.value = "";
      toDate.value = "";

      dataRows.forEach(function (row) {
        row.classList.remove("trialbalx-hidden-row");
        row.classList.remove("trialbalx-active-row");
      });

      const defaultRow = tbody.querySelector('tr[data-name="Silver Sales"]');
      if (defaultRow) {
        defaultRow.classList.add("trialbalx-active-row");
      }

      updateTotals();
    });
  }

  updateTotals();
})();
</script>


<!-- ==============================profit and loss================================= -->
 <script>
    const plstmtCtx = document.getElementById('plstmtProfitChart').getContext('2d');

    new Chart(plstmtCtx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          data: [45000, 52000, 48000, 61000, 58000, 68000],
          backgroundColor: '#4a9ddd',
          borderRadius: 4,
          borderSkipped: false,
          barPercentage: 0.85,
          categoryPercentage: 0.9
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                return ' ₹' + context.raw.toLocaleString('en-IN');
              }
            }
          }
        },
        layout: {
          padding: {
            top: 4,
            right: 4,
            bottom: 0,
            left: 0
          }
        },
        scales: {
          x: {
            grid: {
              display: true,
              color: '#edf1f5',
              drawBorder: false
            },
            ticks: {
              color: '#7f8b9c',
              font: {
                size: 13
              }
            }
          },
          y: {
            min: 0,
            max: 80000,
            ticks: {
              stepSize: 20000,
              color: '#7f8b9c',
              font: {
                size: 13
              },
              callback: function(value) {
                return value.toString();
              }
            },
            grid: {
              color: '#edf1f5',
              drawBorder: false
            }
          }
        }
      }
    });
  </script>