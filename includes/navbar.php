




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>

<link rel="stylesheet" href="../assets/css/style.css"></head>
<body>


<?php
$name = "Admin";
$email = "admin@sirsonite.com";
?>

<header class="navbar">
    <div class="nav-container">
<!-- <img src="../assets/images/logo.png" alt="logo" class="logo"> -->


        <div class="nav-left">
        </div>

        <!-- CENTER -->
        <div class="nav-center">
            <div class="search-box">
                <span class="icon"><span class="icon">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
  <circle cx="11" cy="11" r="7" stroke="#9CA3AF" stroke-width="2"/>
  <path d="M20 20L17 17" stroke="#9CA3AF" stroke-width="2" stroke-linecap="round"/>
</svg>
</span></span>
                <input type="text" placeholder="Search...">
            </div>
        </div>

        <!-- RIGHT -->
        <div class="nav-right">

            <!-- LANGUAGE -->
            <div class="dropdown">
                <div class="dropdown-toggle">
                    🌐 <span>English</span>
                    <span class="arrow"><svg class="arrow-icon" width="14" height="14" viewBox="0 0 24 24">
  <path d="M6 9L12 15L18 9" stroke="#6B7280" stroke-width="2"/>
</svg></span>
                </div>
                <div class="dropdown-menu">
                    <p>English</p>
                    <p>Hindi</p>
                    <p>Marathi</p>
                </div>
            </div>

            <!-- USER -->
            <div class="dropdown">
                <div class="dropdown-toggle user-toggle">

                    <div class="avatar">
                        <?php echo strtoupper($name[0]); ?>
                    </div>

                    <div class="user-text">
                        <p class="name"><?php echo $name; ?></p>
                        <p class="email"><?php echo $email; ?></p>
                    </div>

                    <span class="arrow"><svg class="arrow-icon" width="14" height="14" viewBox="0 0 24 24">
  <path d="M6 9L12 15L18 9" stroke="#6B7280" stroke-width="2"/>
</svg></span>
                </div>

                <div class="dropdown-menu">
                    <p>Profile</p>
                    <p>Settings</p>
                    <p>Logout</p>
                </div>
            </div>

        </div>

    </div>
</header> <!-- ✅ IMPORTANT -->

<script src="../assets/js/script.js"></script>
</body>
</html>
