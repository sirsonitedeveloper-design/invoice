<?php include 'includes/header.php'; ?>
<!-------------purity.php---------------------->
<div class="managefirm-page">
    <?php include 'includes/sidebar.php'; ?>

    <main class="managefirm-main">
        <?php include 'includes/main.php'; ?>

        <div class="purity-page">
            <div class="purity-head">
                <div class="purity-head-left">
                    <h1 class="purity-title">Purity</h1>
                    <p class="purity-subtitle">Manage metal purity standards</p>
                </div>

                <a href="purityForm.php" class="purity-add-btn">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 5v14"></path>
                        <path d="M5 12h14"></path>
                    </svg>
                    Add Purity
                </a>
            </div>

            <div class="purity-table-card">
                <div class="purity-table-wrap">
                    <table class="purity-table" id="purityTable">
                        <thead>
                            <tr>
                                <th>Purity Name</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>24K Gold</td>
                                <td><span class="purity-badge purity-badge-gold">Gold</span></td>
                                <td>99.9% Pure Gold</td>
                                <td>
                                    <div class="purity-actions">
                                        <a href="view-purity.html?id=1" class="purity-action-btn purity-view-btn" title="View">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        <a href="edit-purity.html?id=1" class="purity-action-btn purity-edit-btn" title="Edit">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                                            </svg>
                                        </a>

                                        <button type="button" class="purity-action-btn purity-delete-btn" title="Delete" onclick="deletePurity(this)">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M3 6h18"></path>
                                                <path d="M8 6V4h8v2"></path>
                                                <path d="M19 6l-1 14H6L5 6"></path>
                                                <path d="M10 11v6"></path>
                                                <path d="M14 11v6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>22K Gold</td>
                                <td><span class="purity-badge purity-badge-gold">Gold</span></td>
                                <td>91.6% Pure Gold</td>
                                <td>
                                    <div class="purity-actions">
                                        <a href="view-purity.html?id=2" class="purity-action-btn purity-view-btn" title="View">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        <a href="edit-purity.html?id=2" class="purity-action-btn purity-edit-btn" title="Edit">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                                            </svg>
                                        </a>

                                        <button type="button" class="purity-action-btn purity-delete-btn" title="Delete" onclick="deletePurity(this)">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M3 6h18"></path>
                                                <path d="M8 6V4h8v2"></path>
                                                <path d="M19 6l-1 14H6L5 6"></path>
                                                <path d="M10 11v6"></path>
                                                <path d="M14 11v6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>18K Gold</td>
                                <td><span class="purity-badge purity-badge-gold">Gold</span></td>
                                <td>75% Pure Gold</td>
                                <td>
                                    <div class="purity-actions">
                                        <a href="view-purity.html?id=3" class="purity-action-btn purity-view-btn" title="View">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        <a href="edit-purity.html?id=3" class="purity-action-btn purity-edit-btn" title="Edit">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                                            </svg>
                                        </a>

                                        <button type="button" class="purity-action-btn purity-delete-btn" title="Delete" onclick="deletePurity(this)">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M3 6h18"></path>
                                                <path d="M8 6V4h8v2"></path>
                                                <path d="M19 6l-1 14H6L5 6"></path>
                                                <path d="M10 11v6"></path>
                                                <path d="M14 11v6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>14K Gold</td>
                                <td><span class="purity-badge purity-badge-gold">Gold</span></td>
                                <td>58.5% Pure Gold</td>
                                <td>
                                    <div class="purity-actions">
                                        <a href="view-purity.html?id=4" class="purity-action-btn purity-view-btn" title="View">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        <a href="edit-purity.html?id=4" class="purity-action-btn purity-edit-btn" title="Edit">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                                            </svg>
                                        </a>

                                        <button type="button" class="purity-action-btn purity-delete-btn" title="Delete" onclick="deletePurity(this)">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M3 6h18"></path>
                                                <path d="M8 6V4h8v2"></path>
                                                <path d="M19 6l-1 14H6L5 6"></path>
                                                <path d="M10 11v6"></path>
                                                <path d="M14 11v6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>925 Silver</td>
                                <td><span class="purity-badge purity-badge-silver">Silver</span></td>
                                <td>92.5% Pure Silver (Sterling)</td>
                                <td>
                                    <div class="purity-actions">
                                        <a href="view-purity.html?id=5" class="purity-action-btn purity-view-btn" title="View">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        <a href="edit-purity.html?id=5" class="purity-action-btn purity-edit-btn" title="Edit">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                                            </svg>
                                        </a>

                                        <button type="button" class="purity-action-btn purity-delete-btn" title="Delete" onclick="deletePurity(this)">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M3 6h18"></path>
                                                <path d="M8 6V4h8v2"></path>
                                                <path d="M19 6l-1 14H6L5 6"></path>
                                                <path d="M10 11v6"></path>
                                                <path d="M14 11v6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td>999 Silver</td>
                                <td><span class="purity-badge purity-badge-silver">Silver</span></td>
                                <td>99.9% Pure Silver</td>
                                <td>
                                    <div class="purity-actions">
                                        <a href="view-purity.html?id=6" class="purity-action-btn purity-view-btn" title="View">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>

                                        <a href="edit-purity.html?id=6" class="purity-action-btn purity-edit-btn" title="Edit">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                                            </svg>
                                        </a>

                                        <button type="button" class="purity-action-btn purity-delete-btn" title="Delete" onclick="deletePurity(this)">
                                            <svg viewBox="0 0 24 24">
                                                <path d="M3 6h18"></path>
                                                <path d="M8 6V4h8v2"></path>
                                                <path d="M19 6l-1 14H6L5 6"></path>
                                                <path d="M10 11v6"></path>
                                                <path d="M14 11v6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
<?php include 'includes/footer.php'; ?>