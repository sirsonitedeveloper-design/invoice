<?php
$sidebarActive = isset($sidebarActive)
    ? $sidebarActive
    : basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="managefirm-sidebar">
    <a href="dashboard.html" class="managefirm-brand">
        <img src="assets/img/logo.png" class="managefirm-logo-img">

    </a>

    <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">Main</div>
        <ul class="managefirm-menu">
            <li>
                <a href="index.php">
                    <span class="managefirm-icon">
                        <svg viewBox="0 0 24 24">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M7.5 2.5H3.33333C2.8731 2.5 2.5 2.8731 2.5 3.33333V9.16667C2.5 9.6269 2.8731 10 3.33333 10H7.5C7.96024 10 8.33333 9.6269 8.33333 9.16667V3.33333C8.33333 2.8731 7.96024 2.5 7.5 2.5Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16.666 2.5H12.4993C12.0391 2.5 11.666 2.8731 11.666 3.33333V5.83333C11.666 6.29357 12.0391 6.66667 12.4993 6.66667H16.666C17.1263 6.66667 17.4993 6.29357 17.4993 5.83333V3.33333C17.4993 2.8731 17.1263 2.5 16.666 2.5Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16.666 10H12.4993C12.0391 10 11.666 10.3731 11.666 10.8333V16.6667C11.666 17.1269 12.0391 17.5 12.4993 17.5H16.666C17.1263 17.5 17.4993 17.1269 17.4993 16.6667V10.8333C17.4993 10.3731 17.1263 10 16.666 10Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M7.5 13.333H3.33333C2.8731 13.333 2.5 13.7061 2.5 14.1663V16.6663C2.5 17.1266 2.8731 17.4997 3.33333 17.4997H7.5C7.96024 17.4997 8.33333 17.1266 8.33333 16.6663V14.1663C8.33333 13.7061 7.96024 13.333 7.5 13.333Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                    </span>
                    Dashboard
                </a>
            </li>
        </ul>
    </div>

    <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">Firm Management</div>
        <ul class="managefirm-menu">
            <li>
                <a href="manage-firm.php" class="<?= $sidebarActive === 'manage-firm' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_50_139)">
                                <path d="M5 18.3337V3.33366C5 2.89163 5.17559 2.46771 5.48816 2.15515C5.80072 1.84259 6.22464 1.66699 6.66667 1.66699H13.3333C13.7754 1.66699 14.1993 1.84259 14.5118 2.15515C14.8244 2.46771 15 2.89163 15 3.33366V18.3337H5Z" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M4.99935 10H3.33268C2.89065 10 2.46673 10.1756 2.15417 10.4882C1.84161 10.8007 1.66602 11.2246 1.66602 11.6667V16.6667C1.66602 17.1087 1.84161 17.5326 2.15417 17.8452C2.46673 18.1577 2.89065 18.3333 3.33268 18.3333H4.99935" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M15 7.5H16.6667C17.1087 7.5 17.5326 7.6756 17.8452 7.98816C18.1577 8.30072 18.3333 8.72464 18.3333 9.16667V16.6667C18.3333 17.1087 18.1577 17.5326 17.8452 17.8452C17.5326 18.1577 17.1087 18.3333 16.6667 18.3333H15" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8.33398 5H11.6673" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8.33398 8.33301H11.6673" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8.33398 11.667H11.6673" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8.33398 15H11.6673" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_50_139">
                                    <rect width="20" height="20" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                    Manage Firms
                </a>
            </li>
            <li>
                <a href="switch-firm.php" class="<?= $sidebarActive === 'switch-firm' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_50_139)">
                                <path d="M5 18.3337V3.33366C5 2.89163 5.17559 2.46771 5.48816 2.15515C5.80072 1.84259 6.22464 1.66699 6.66667 1.66699H13.3333C13.7754 1.66699 14.1993 1.84259 14.5118 2.15515C14.8244 2.46771 15 2.89163 15 3.33366V18.3337H5Z" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M4.99935 10H3.33268C2.89065 10 2.46673 10.1756 2.15417 10.4882C1.84161 10.8007 1.66602 11.2246 1.66602 11.6667V16.6667C1.66602 17.1087 1.84161 17.5326 2.15417 17.8452C2.46673 18.1577 2.89065 18.3333 3.33268 18.3333H4.99935" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M15 7.5H16.6667C17.1087 7.5 17.5326 7.6756 17.8452 7.98816C18.1577 8.30072 18.3333 8.72464 18.3333 9.16667V16.6667C18.3333 17.1087 18.1577 17.5326 17.8452 17.8452C17.5326 18.1577 17.1087 18.3333 16.6667 18.3333H15" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8.33398 5H11.6673" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8.33398 8.33301H11.6673" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8.33398 11.667H11.6673" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8.33398 15H11.6673" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_50_139">
                                    <rect width="20" height="20" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                    Switch Firm
                </a>
            </li>
        </ul>
    </div>

    <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">Customers</div>
        <ul class="managefirm-menu">
            <li>
                <a href="customer.php" class="<?= $sidebarActive === 'customer' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M13.3327 17.5V15.8333C13.3327 14.9493 12.9815 14.1014 12.3564 13.4763C11.7313 12.8512 10.8834 12.5 9.99935 12.5H4.99935C4.11529 12.5 3.26745 12.8512 2.64233 13.4763C2.01721 14.1014 1.66602 14.9493 1.66602 15.8333V17.5" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M7.49935 9.16667C9.3403 9.16667 10.8327 7.67428 10.8327 5.83333C10.8327 3.99238 9.3403 2.5 7.49935 2.5C5.6584 2.5 4.16602 3.99238 4.16602 5.83333C4.16602 7.67428 5.6584 9.16667 7.49935 9.16667Z" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M18.334 17.5001V15.8334C18.3334 15.0948 18.0876 14.3774 17.6351 13.7937C17.1826 13.2099 16.5491 12.793 15.834 12.6084" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M13.334 2.6084C14.051 2.79198 14.6865 3.20898 15.1403 3.79366C15.5942 4.37833 15.8405 5.09742 15.8405 5.83757C15.8405 6.57771 15.5942 7.2968 15.1403 7.88147C14.6865 8.46615 14.051 8.88315 13.334 9.06673" stroke="CurrentColor" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    Customers
                </a>
            </li>
        </ul>
    </div>

    <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">Inventory</div>
        <ul class="managefirm-menu">
            <li class="managefirm-products-item">
                <button type="button" class="managefirm-products-toggle">
                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_50_165)">
                                <path d="M9.16667 18.1079C9.42003 18.2542 9.70744 18.3312 10 18.3312C10.2926 18.3312 10.58 18.2542 10.8333 18.1079L16.6667 14.7746C16.9198 14.6285 17.13 14.4183 17.2763 14.1653C17.4225 13.9122 17.4997 13.6252 17.5 13.3329V6.66626C17.4997 6.37399 17.4225 6.08693 17.2763 5.83389C17.13 5.58086 16.9198 5.37073 16.6667 5.22459L10.8333 1.89126C10.58 1.74498 10.2926 1.66797 10 1.66797C9.70744 1.66797 9.42003 1.74498 9.16667 1.89126L3.33333 5.22459C3.08022 5.37073 2.86998 5.58086 2.72372 5.83389C2.57745 6.08693 2.5003 6.37399 2.5 6.66626V13.3329C2.5003 13.6252 2.57745 13.9122 2.72372 14.1653C2.86998 14.4183 3.08022 14.6285 3.33333 14.7746L9.16667 18.1079Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M10 18.3333V10" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M2.74219 5.83301L10.0005 9.99967L17.2589 5.83301" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M6.25 3.55859L13.75 7.85026" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_50_165">
                                    <rect width="20" height="20" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                    Products
                    <span class="managefirm-menu-arrow">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 6l6 6-6 6"></path>
                        </svg>
                    </span>
                </button>

                <ul class="managefirm-product-submenu">
                    <li>
                        <a href="product-list.php" class="<?= $sidebarActive === 'product-list' ? 'active' : ''; ?>">
                            <span class="managefirm-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M6.66602 5H15.8327" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    <path d="M6.66602 10H15.8327" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    <path d="M6.66602 15H15.8327" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    <path d="M3.33268 5H3.34016" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    <path d="M3.33268 10H3.34016" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    <path d="M3.33268 15H3.34016" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                </svg>
                            </span>
                            Product List
                        </a>
                    </li>

                    <li>
                        <a href="categories.php" class="<?= $sidebarActive === 'categories' ? 'active' : ''; ?>">
                            <span class="managefirm-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.9168 2.5H5.91683C4.99635 2.5 4.25016 3.24619 4.25016 4.16667V9.16667C4.25016 10.0871 4.99635 10.8333 5.91683 10.8333H10.9168C11.8373 10.8333 12.5835 10.0871 12.5835 9.16667V4.16667C12.5835 3.24619 11.8373 2.5 10.9168 2.5Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M14.083 14.167H14.0913" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    <path d="M14.083 9.16699H14.0913" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    <path d="M9.08301 14.167H9.09134" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    <path d="M9.08301 9.16699H9.09134" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                </svg>
                            </span>
                            Category
                        </a>
                    </li>

                    <li>
                        <a href="subcategories.php" class="<?= $sidebarActive === 'subcategories' ? 'active' : ''; ?>">
                            <span class="managefirm-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M5.83398 5H14.1673" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    <path d="M5.83398 10H12.5007" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    <path d="M5.83398 15H10.0007" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                </svg>
                            </span>
                            Subcategory
                        </a>
                    </li>

                    <li>
                        <a href="metal-rates.php" class="<?= $sidebarActive === 'metal-rates' ? 'active' : ''; ?>">
                            <span class="managefirm-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M4.16602 14.167L8.33268 10.0003L10.8327 12.5003L15.8327 7.50033" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M12.5 7.5H15.8333V10.8333" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            Metal Rates
                        </a>
                    </li>

                    <li>
                        <a href="purity.php" class="<?= $sidebarActive === 'purity' ? 'active' : ''; ?>">
                            <span class="managefirm-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10 2.5C10 2.5 5.83333 7.08333 5.83333 10C5.83333 12.3012 7.69881 14.1667 10 14.1667C12.3012 14.1667 14.1667 12.3012 14.1667 10C14.1667 7.08333 10 2.5 10 2.5Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M10 14.167V17.5003" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                </svg>
                            </span>
                            Purity
                        </a>
                    </li>

                   
                </ul>

             
            </li>
             <li>
                <a href="inventory.php" class="<?= $sidebarActive === 'inventory' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                       <span class="managefirm-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M3.33398 5.83301H16.6673" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                    <path d="M5.00065 5.83301V15.833C5.00065 16.2932 5.37375 16.6663 5.83398 16.6663H14.1673C14.6276 16.6663 15.0007 16.2932 15.0007 15.833V5.83301" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M7.5 9.16699H12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                                </svg>
                            </span>
                    </span>
                   Inventory
                </a>
            </li>
        </ul>


        
    </div>







    <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">Packet Management</div>
        <ul class="managefirm-menu">
            <li>
                <a href="packet.php">
                    <span class="managefirm-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 2l8 4.5v11L12 22 4 17.5v-11L12 2z"></path>
                            <path d="M12 22V12"></path>
                            <path d="M20 6.5l-8 5.5-8-5.5"></path>
                        </svg>
                    </span>
                    Packets
                </a>
            </li>
        </ul>
    </div>

    <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">Masters</div>
        <ul class="managefirm-menu">
            <li>
                <a href="stone.php" class="<?= $sidebarActive === 'stone.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_50_195)">
                                <path d="M4.99935 2.5H14.9993L18.3327 7.5L9.99935 18.3333L1.66602 7.5L4.99935 2.5Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9.16602 2.5L6.66602 7.5L9.99935 18.3333L13.3327 7.5L10.8327 2.5" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M1.66602 7.5H18.3327" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_50_195">
                                    <rect width="20" height="20" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                    Stones
                </a>
            </li>


            <li>
                

                <a href="clarities.php" class="<?= $sidebarActive === 'clarities' ? 'active' : ''; ?>">

                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_50_202)">
                                <path d="M5.83333 13.5837C7.66667 13.5837 9.16667 12.0587 9.16667 10.2087C9.16667 9.24199 8.69167 8.32533 7.74167 7.55033C6.79167 6.77533 6.075 5.62533 5.83333 4.41699C5.59167 5.62533 4.88333 6.78366 3.925 7.55033C2.96667 8.31699 2.5 9.25033 2.5 10.2087C2.5 12.0587 4 13.5837 5.83333 13.5837Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M10.4659 5.49993C11.039 4.58421 11.4453 3.57414 11.6659 2.5166C12.0826 4.59993 13.3326 6.59994 14.9992 7.93327C16.6659 9.2666 17.4992 10.8499 17.4992 12.5166C17.504 13.6685 17.1666 14.7959 16.5299 15.7558C15.8932 16.7158 14.9857 17.4651 13.9227 17.9087C12.8596 18.3523 11.6887 18.4703 10.5585 18.2477C9.42832 18.0251 8.38966 17.4719 7.57422 16.6583" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_50_202">
                                    <rect width="20" height="20" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                    Clarities
                </a>
            </li>

            <li>
                 <a href="color.php" class="<?= $sidebarActive === 'color' ? 'active' : ''; ?>">
            
                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_50_208)">
                                <path d="M11.2507 5.83333C11.4808 5.83333 11.6673 5.64679 11.6673 5.41667C11.6673 5.18655 11.4808 5 11.2507 5C11.0205 5 10.834 5.18655 10.834 5.41667C10.834 5.64679 11.0205 5.83333 11.2507 5.83333Z" fill="#364153" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M14.5827 9.16634C14.8128 9.16634 14.9993 8.97979 14.9993 8.74967C14.9993 8.51956 14.8128 8.33301 14.5827 8.33301C14.3526 8.33301 14.166 8.51956 14.166 8.74967C14.166 8.97979 14.3526 9.16634 14.5827 9.16634Z" fill="#364153" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M7.08268 6.66634C7.3128 6.66634 7.49935 6.47979 7.49935 6.24967C7.49935 6.01956 7.3128 5.83301 7.08268 5.83301C6.85256 5.83301 6.66602 6.01956 6.66602 6.24967C6.66602 6.47979 6.85256 6.66634 7.08268 6.66634Z" fill="#364153" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M5.41667 10.8333C5.64679 10.8333 5.83333 10.6468 5.83333 10.4167C5.83333 10.1865 5.64679 10 5.41667 10C5.18655 10 5 10.1865 5 10.4167C5 10.6468 5.18655 10.8333 5.41667 10.8333Z" fill="#364153" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9.99935 1.66699C5.41602 1.66699 1.66602 5.41699 1.66602 10.0003C1.66602 14.5837 5.41602 18.3337 9.99935 18.3337C10.771 18.3337 11.3727 17.712 11.3727 16.927C11.3727 16.5628 11.2227 16.2312 11.0085 15.9895C10.7668 15.7487 10.6435 15.4462 10.6435 15.052C10.6404 14.8686 10.6742 14.6864 10.7429 14.5163C10.8116 14.3463 10.9139 14.1918 11.0436 14.0621C11.1733 13.9324 11.3278 13.8301 11.4979 13.7614C11.6679 13.6926 11.8501 13.6588 12.0335 13.662H13.6968C16.2393 13.662 18.326 11.5762 18.326 9.03366C18.3035 5.01033 14.5502 1.66699 9.99935 1.66699Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            </g>
                            <defs>
                                <clipPath id="clip0_50_208">
                                    <rect width="20" height="20" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                    Colors
                </a>
            </li>

            <li>
                                 <a href="cuts.php" class="<?= $sidebarActive === 'cuts' ? 'active' : ''; ?>">

                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5C6.38071 7.5 7.5 6.38071 7.5 5C7.5 3.61929 6.38071 2.5 5 2.5C3.61929 2.5 2.5 3.61929 2.5 5C2.5 6.38071 3.61929 7.5 5 7.5Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M6.76758 6.7666L10.0009 9.99993" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M16.6676 3.33301L6.76758 13.233" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M5 17.5C6.38071 17.5 7.5 16.3807 7.5 15C7.5 13.6193 6.38071 12.5 5 12.5C3.61929 12.5 2.5 13.6193 2.5 15C2.5 16.3807 3.61929 17.5 5 17.5Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12.334 12.333L16.6673 16.6663" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    Cuts
                </a>
            </li>

            <li>
                     <a href="shapes.php" class="<?= $sidebarActive === 'shapes' ? 'active' : ''; ?>">
              
                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M6.91664 8.33366C6.80921 8.33952 6.70226 8.31556 6.6076 8.26443C6.51294 8.2133 6.43427 8.13698 6.38028 8.04393C6.32629 7.95087 6.29909 7.84469 6.30168 7.73714C6.30428 7.62958 6.33656 7.52484 6.39497 7.43449L9.49997 2.50033C9.54876 2.41247 9.61942 2.3387 9.70511 2.28618C9.79079 2.23367 9.88859 2.20418 9.98902 2.20057C10.0895 2.19697 10.1891 2.21937 10.2783 2.26561C10.3676 2.31185 10.4433 2.38036 10.4983 2.46449L13.5833 7.41699C13.6441 7.50432 13.6799 7.60662 13.6867 7.71281C13.6936 7.819 13.6712 7.92504 13.6221 8.01945C13.573 8.11386 13.4991 8.19305 13.4082 8.24843C13.3173 8.30381 13.213 8.33329 13.1066 8.33366H6.91664Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M7.5 11.667H3.33333C2.8731 11.667 2.5 12.0401 2.5 12.5003V16.667C2.5 17.1272 2.8731 17.5003 3.33333 17.5003H7.5C7.96024 17.5003 8.33333 17.1272 8.33333 16.667V12.5003C8.33333 12.0401 7.96024 11.667 7.5 11.667Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M14.5834 17.5003C16.1942 17.5003 17.5 16.1945 17.5 14.5837C17.5 12.9728 16.1942 11.667 14.5834 11.667C12.9725 11.667 11.6667 12.9728 11.6667 14.5837C11.6667 16.1945 12.9725 17.5003 14.5834 17.5003Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    Shapes
                </a>
            </li>
            <li>
                                     <a href="mms.php" class="<?= $sidebarActive === 'mms' ? 'active' : ''; ?>">

              
                    <span class="managefirm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="19" viewBox="0 0 20 19" fill="none">
                            <path d="M17.75 12.7498C17.9365 12.9356 18.0844 13.1564 18.1854 13.3995C18.2863 13.6426 18.3383 13.9033 18.3383 14.1665C18.3383 14.4297 18.2863 14.6904 18.1854 14.9335C18.0844 15.1766 17.9365 15.3974 17.75 15.5832L15.5834 17.7498C15.3975 17.9363 15.1768 18.0842 14.9337 18.1852C14.6906 18.2861 14.4299 18.3381 14.1667 18.3381C13.9035 18.3381 13.6428 18.2861 13.3997 18.1852C13.1566 18.0842 12.9358 17.9363 12.75 17.7498L2.25002 7.24983C1.87548 6.87348 1.66522 6.36413 1.66522 5.83317C1.66522 5.30221 1.87548 4.79285 2.25002 4.4165L4.41668 2.24984C4.79304 1.8753 5.30239 1.66504 5.83335 1.66504C6.36431 1.66504 6.87367 1.8753 7.25002 2.24984L17.75 12.7498Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12.0833 10.4167L13.75 8.75" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9.58331 7.91667L11.25 6.25" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M7.08331 5.41667L8.74998 3.75" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M14.5833 12.9167L16.25 11.25" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    MMs
                </a>

                                                     <a href="chalnis.php" class="<?= $sidebarActive === 'chalnis' ? 'active' : ''; ?>">

                    <span class="managefirm-icon">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M10.0013 18.3337C14.6037 18.3337 18.3346 14.6027 18.3346 10.0003C18.3346 5.39795 14.6037 1.66699 10.0013 1.66699C5.39893 1.66699 1.66797 5.39795 1.66797 10.0003C1.66797 14.6027 5.39893 18.3337 10.0013 18.3337Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

                    </span>
                    Chalnis
                </a>
            </li>
        </ul>
    </div>


     <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">SALES</div>
        <ul class="managefirm-menu">
            <li>
                <!-- <a href="transaction.php"> -->

                 <a href="transaction.php" class="<?= $sidebarActive === 'transaction' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M6.66536 18.3337C7.1256 18.3337 7.4987 17.9606 7.4987 17.5003C7.4987 17.0401 7.1256 16.667 6.66536 16.667C6.20513 16.667 5.83203 17.0401 5.83203 17.5003C5.83203 17.9606 6.20513 18.3337 6.66536 18.3337Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M15.8333 18.3337C16.2936 18.3337 16.6667 17.9606 16.6667 17.5003C16.6667 17.0401 16.2936 16.667 15.8333 16.667C15.3731 16.667 15 17.0401 15 17.5003C15 17.9606 15.3731 18.3337 15.8333 18.3337Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M1.70703 1.70801H3.3737L5.59036 12.058C5.67168 12.4371 5.88259 12.7759 6.18679 13.0162C6.49099 13.2565 6.86945 13.3833 7.25703 13.3747H15.407C15.7863 13.3741 16.1541 13.2441 16.4496 13.0062C16.745 12.7683 16.9505 12.4368 17.032 12.0663L18.407 5.87467H4.26536" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>


                    </span>
                   Transactions
                </a>
            </li>
        </ul>
    </div>




     <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">Invoices</div>
        <ul class="managefirm-menu">
            <li>
                <!-- <a href="transaction.php"> -->

                 <a href="Invoice-List.php" class="<?= $sidebarActive === 'Invoice-List.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M12.5026 1.66699H5.0026C4.56058 1.66699 4.13665 1.84259 3.82409 2.15515C3.51153 2.46771 3.33594 2.89163 3.33594 3.33366V16.667C3.33594 17.109 3.51153 17.5329 3.82409 17.8455C4.13665 18.1581 4.56058 18.3337 5.0026 18.3337H15.0026C15.4446 18.3337 15.8686 18.1581 16.1811 17.8455C16.4937 17.5329 16.6693 17.109 16.6693 16.667V5.83366L12.5026 1.66699Z" stroke="black" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M11.6641 1.66699V5.00033C11.6641 5.44235 11.8397 5.86628 12.1522 6.17884C12.4648 6.4914 12.8887 6.66699 13.3307 6.66699H16.6641" stroke="black" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M8.33073 7.5H6.66406" stroke="black" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3307 10.833H6.66406" stroke="black" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3307 14.167H6.66406" stroke="black" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



                    </span>
                   Invoice List
                </a>
            </li>

             <li>
                <a href="#">

                 <!-- <a href="Invoice-Templates.php" class="<?= $sidebarActive === 'Invoice-Templates.php' ? 'active' : ''; ?>"> -->
                    <span class="managefirm-icon">
                   <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M3.33594 1.66699V18.3337L5.0026 17.5003L6.66927 18.3337L8.33594 17.5003L10.0026 18.3337L11.6693 17.5003L13.3359 18.3337L15.0026 17.5003L16.6693 18.3337V1.66699L15.0026 2.50033L13.3359 1.66699L11.6693 2.50033L10.0026 1.66699L8.33594 2.50033L6.66927 1.66699L5.0026 2.50033L3.33594 1.66699Z"
    stroke="black" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
  
  <path d="M13.3307 6.66699H8.33073C7.8887 6.66699 7.46478 6.84259 7.15222 7.15515C6.83966 7.46771 6.66406 7.89163 6.66406 8.33366C6.66406 8.77569 6.83966 9.19961 7.15222 9.51217C7.46478 9.82473 7.8887 10.0003 8.33073 10.0003H11.6641C12.1061 10.0003 12.53 10.1759 12.8426 10.4885C13.1551 10.801 13.3307 11.225 13.3307 11.667C13.3307 12.109 13.1551 12.5329 12.8426 12.8455C12.53 13.1581 12.1061 13.3337 11.6641 13.3337H6.66406"
    stroke="black" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
  
  <path d="M10 14.5837V5.41699"
    stroke="black" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>


                    </span>
Invoice Templates                </a>
            </li>
        </ul>
    </div>





    
     <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">ACCOUNTING REPORTS</div>
        <ul class="managefirm-menu">
            <li>
                <!-- <a href="transaction.php"> -->

                 <a href="Invoice-List.php" class="<?= $sidebarActive === 'Invoice-List.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                     <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M15.0026 1.66699H5.0026C4.08213 1.66699 3.33594 2.41318 3.33594 3.33366V16.667C3.33594 17.5875 4.08213 18.3337 5.0026 18.3337H15.0026C15.9231 18.3337 16.6693 17.5875 16.6693 16.667V3.33366C16.6693 2.41318 15.9231 1.66699 15.0026 1.66699Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6.66406 5H13.3307" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3359 11.667V15.0003" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3359 8.33301H13.3443" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10 8.33301H10.0083" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6.66406 8.33301H6.6724" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10 11.667H10.0083" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6.66406 11.667H6.6724" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10 15H10.0083" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6.66406 15H6.6724" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>


                    </span>
                 Trial Balance
                </a>
            </li>

             <li>
                <!-- <a href="transaction.php"> -->

                 <a href="ledger.php" class="<?= $sidebarActive === 'Invoice-Templates.php' ? 'ledger' : ''; ?>">
                    <span class="managefirm-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M10 5.83301V17.4997" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M2.4974 15C2.27638 15 2.06442 14.9122 1.90814 14.7559C1.75186 14.5996 1.66406 14.3877 1.66406 14.1667V3.33333C1.66406 3.11232 1.75186 2.90036 1.90814 2.74408C2.06442 2.5878 2.27638 2.5 2.4974 2.5H6.66406C7.54812 2.5 8.39596 2.85119 9.02109 3.47631C9.64621 4.10143 9.9974 4.94928 9.9974 5.83333C9.9974 4.94928 10.3486 4.10143 10.9737 3.47631C11.5988 2.85119 12.4467 2.5 13.3307 2.5H17.4974C17.7184 2.5 17.9304 2.5878 18.0867 2.74408C18.2429 2.90036 18.3307 3.11232 18.3307 3.33333V14.1667C18.3307 14.3877 18.2429 14.5996 18.0867 14.7559C17.9304 14.9122 17.7184 15 17.4974 15H12.4974C11.8344 15 11.1985 15.2634 10.7296 15.7322C10.2608 16.2011 9.9974 16.837 9.9974 17.5C9.9974 16.837 9.734 16.2011 9.26516 15.7322C8.79632 15.2634 8.16044 15 7.4974 15H2.4974Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



                    </span>
Ledger            </a>
            </li>

            <li>
                <!-- <a href="transaction.php"> -->

                 <a href="dayBook.php" class="<?= $sidebarActive === 'Invoice-Templates.php' ? 'dayBook' : ''; ?>">
                    <span class="managefirm-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M6.66406 1.66699V5.00033" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3359 1.66699V5.00033" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M15.8333 3.33301H4.16667C3.24619 3.33301 2.5 4.0792 2.5 4.99967V16.6663C2.5 17.5868 3.24619 18.333 4.16667 18.333H15.8333C16.7538 18.333 17.5 17.5868 17.5 16.6663V4.99967C17.5 4.0792 16.7538 3.33301 15.8333 3.33301Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M2.5 8.33301H17.5" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



                    </span>
Day Book            </a>
            </li>

             <li>
                <!-- <a href="transaction.php"> -->

                 <a href="expenses.php" class="<?= $sidebarActive === 'expenses.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M10 1.66699V18.3337" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M14.1667 4.16699H7.91667C7.14312 4.16699 6.40125 4.47428 5.85427 5.02126C5.30729 5.56825 5 6.31011 5 7.08366C5 7.85721 5.30729 8.59907 5.85427 9.14605C6.40125 9.69303 7.14312 10.0003 7.91667 10.0003H12.0833C12.8569 10.0003 13.5987 10.3076 14.1457 10.8546C14.6927 11.4016 15 12.1434 15 12.917C15 13.6905 14.6927 14.4324 14.1457 14.9794C13.5987 15.5264 12.8569 15.8337 12.0833 15.8337H5" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



                    </span>
Expenses          </a>
            </li>

             <li>
                <!-- <a href="transaction.php"> -->

                 <a href="balance.php" class="<?= $sidebarActive === 'balance.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M17.5008 9.99969C17.9608 9.99969 18.3383 9.62552 18.2925 9.16802C18.1004 7.25483 17.2526 5.46694 15.8928 4.10746C14.533 2.74797 12.7449 1.90055 10.8317 1.70886C10.3733 1.66302 10 2.04052 10 2.50052V9.16719C10 9.3882 10.0878 9.60016 10.2441 9.75644C10.4004 9.91273 10.6123 10.0005 10.8333 10.0005L17.5008 9.99969Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M17.6727 13.2417C17.1426 14.4955 16.3134 15.6002 15.2576 16.4595C14.2019 17.3187 12.9517 17.9063 11.6164 18.1707C10.2812 18.4352 8.90142 18.3685 7.59785 17.9766C6.29429 17.5846 5.10659 16.8793 4.13858 15.9223C3.17058 14.9653 2.45174 13.7857 2.04493 12.4867C1.63811 11.1877 1.5557 9.8088 1.8049 8.47059C2.05409 7.13238 2.62731 5.87559 3.47444 4.81009C4.32156 3.74459 5.4168 2.90283 6.6644 2.3584" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



                    </span>
 Balance Sheet            </a>
            </li>

             <li>
                <!-- <a href="transaction.php"> -->

                 <a href="profit-loss.php" class="<?= $sidebarActive === 'profit-loss.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                     <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M18.3307 14.1663L11.2474 7.08301L7.08073 11.2497L1.66406 5.83301" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3359 14.167H18.3359V9.16699" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



                    </span>
Profit & Loss         </a>
            </li>

             <li>
                <!-- <a href="transaction.php"> -->

                 <a href="customer-transactions.php" class="<?= $sidebarActive === 'customer-transactions.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
         <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13.3307 17.5V15.8333C13.3307 14.9493 12.9795 14.1014 12.3544 13.4763C11.7293 12.8512 10.8815 12.5 9.9974 12.5H4.9974C4.11334 12.5 3.26549 12.8512 2.64037 13.4763C2.01525 14.1014 1.66406 14.9493 1.66406 15.8333V17.5" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M7.4974 9.16667C9.33835 9.16667 10.8307 7.67428 10.8307 5.83333C10.8307 3.99238 9.33835 2.5 7.4974 2.5C5.65645 2.5 4.16406 3.99238 4.16406 5.83333C4.16406 7.67428 5.65645 9.16667 7.4974 9.16667Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M18.3359 17.5001V15.8334C18.3354 15.0948 18.0896 14.3774 17.6371 13.7937C17.1846 13.2099 16.551 12.793 15.8359 12.6084" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3359 2.6084C14.0529 2.79198 14.6885 3.20898 15.1423 3.79366C15.5961 4.37833 15.8425 5.09742 15.8425 5.83757C15.8425 6.57771 15.5961 7.2968 15.1423 7.88147C14.6885 8.46615 14.0529 8.88315 13.3359 9.06673" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



                    </span>
Customer Transactions          </a>
            </li>

            
        </ul>
    </div>


     
     <div class="managefirm-menu-group">
        <div class="managefirm-menu-title">ITEM REPORTS</div>
        <ul class="managefirm-menu">
            <li>
                <!-- <a href="transaction.php"> -->

                 <a href="available-stock.php" class="<?= $sidebarActive === 'available-stock.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                     <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M18.3307 6.95845V16.6668C18.3307 17.1088 18.1551 17.5327 17.8426 17.8453C17.53 18.1579 17.1061 18.3334 16.6641 18.3334H3.33073C2.8887 18.3334 2.46478 18.1579 2.15222 17.8453C1.83966 17.5327 1.66406 17.1088 1.66406 16.6668V6.95845C1.6654 6.62607 1.76609 6.30169 1.9532 6.02697C2.1403 5.75226 2.40527 5.53976 2.71406 5.41678L9.38073 2.75012C9.77672 2.59241 10.2181 2.59241 10.6141 2.75012L17.2807 5.41678C17.5895 5.53976 17.8545 5.75226 18.0416 6.02697C18.2287 6.30169 18.3294 6.62607 18.3307 6.95845Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M5 15H15" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M5 11.667H15" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M15 8.33301H5V18.333H15V8.33301Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



                    </span>
                Available Stock
                </a>
            </li>

              <li>
                <!-- <a href="transaction.php"> -->

                 <a href="sold-stock.php" class="<?= $sidebarActive === 'sold-stock.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                     <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M13.3359 13.3337L15.0026 15.0003L18.3359 11.667" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M17.5 8.33293V6.66626C17.4997 6.37399 17.4225 6.08693 17.2763 5.83389C17.13 5.58086 16.9198 5.37073 16.6667 5.22459L10.8333 1.89126C10.58 1.74498 10.2926 1.66797 10 1.66797C9.70744 1.66797 9.42003 1.74498 9.16667 1.89126L3.33333 5.22459C3.08022 5.37073 2.86998 5.58086 2.72372 5.83389C2.57745 6.08693 2.5003 6.37399 2.5 6.66626V13.3329C2.5003 13.6252 2.57745 13.9122 2.72372 14.1653C2.86998 14.4183 3.08022 14.6285 3.33333 14.7746L9.16667 18.1079C9.42003 18.2542 9.70744 18.3312 10 18.3312C10.2926 18.3312 10.58 18.2542 10.8333 18.1079L12.5 17.1579" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6.25 3.55859L13.75 7.85026" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M2.74219 5.83301L10.0005 9.99967L17.2589 5.83301" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10 18.3333V10" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>


                    </span>
                Sold Stock
                </a>
            </li>
              <li>
                <!-- <a href="transaction.php"> -->

                 <a href="stock-summary.php" class="<?= $sidebarActive === 'stock-summary.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M12.4974 1.66699H7.4974C7.03716 1.66699 6.66406 2.04009 6.66406 2.50033V4.16699C6.66406 4.62723 7.03716 5.00033 7.4974 5.00033H12.4974C12.9576 5.00033 13.3307 4.62723 13.3307 4.16699V2.50033C13.3307 2.04009 12.9576 1.66699 12.4974 1.66699Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3359 3.33301H15.0026C15.4446 3.33301 15.8686 3.5086 16.1811 3.82116C16.4937 4.13372 16.6693 4.55765 16.6693 4.99967V16.6663C16.6693 17.1084 16.4937 17.5323 16.1811 17.8449C15.8686 18.1574 15.4446 18.333 15.0026 18.333H5.0026C4.56058 18.333 4.13665 18.1574 3.82409 17.8449C3.51153 17.5323 3.33594 17.1084 3.33594 16.6663V4.99967C3.33594 4.55765 3.51153 4.13372 3.82409 3.82116C4.13665 3.5086 4.56058 3.33301 5.0026 3.33301H6.66927" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10 9.16699H13.3333" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10 13.333H13.3333" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6.66406 9.16699H6.6724" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M6.66406 13.333H6.6724" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>



                    </span>
              Stock Summary
                </a>
            </li>
              <li>
                <!-- <a href="transaction.php"> -->

                 <a href="old-metal.php" class="<?= $sidebarActive === 'old-metal.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                   <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M6.66406 11.667C9.42549 11.667 11.6641 9.42842 11.6641 6.66699C11.6641 3.90557 9.42549 1.66699 6.66406 1.66699C3.90264 1.66699 1.66406 3.90557 1.66406 6.66699C1.66406 9.42842 3.90264 11.667 6.66406 11.667Z" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M15.0755 8.6416C15.8633 8.93529 16.5643 9.42288 17.1136 10.0593C17.663 10.6957 18.0431 11.4603 18.2186 12.2825C18.3942 13.1047 18.3596 13.9579 18.1181 14.7631C17.8765 15.5684 17.4358 16.2998 16.8367 16.8896C16.2376 17.4794 15.4995 17.9087 14.6905 18.1376C13.8816 18.3666 13.0279 18.3879 12.2086 18.1995C11.3892 18.0111 10.6306 17.6192 10.0029 17.0599C9.37514 16.5007 8.89855 15.7922 8.61719 14.9999" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M5.83594 5H6.66927V8.33333" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.9229 11.5664L14.5062 12.1581L12.1562 14.5081" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>


                    </span>
             Old Metal Received
                </a>
            </li>
</div>


<div class="managefirm-menu-group">
        <div class="managefirm-menu-title">SETTINGS</div>
        <ul class="managefirm-menu">
            <li>
                <!-- <a href="transaction.php"> -->

                 <a href="available-stock.php" class="<?= $sidebarActive === 'available-stock.php' ? 'active' : ''; ?>">
                    <span class="managefirm-icon">
                     <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M7.5 17.5H4.16667C3.72464 17.5 3.30072 17.3244 2.98816 17.0118C2.67559 16.6993 2.5 16.2754 2.5 15.8333V4.16667C2.5 3.72464 2.67559 3.30072 2.98816 2.98816C3.30072 2.67559 3.72464 2.5 4.16667 2.5H7.5" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.3359 14.1663L17.5026 9.99967L13.3359 5.83301" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M17.5 10H7.5" stroke="#364153" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
</svg>




                    </span>
                Logout
                </a>
            </li>
</ul>
</div>
</aside>