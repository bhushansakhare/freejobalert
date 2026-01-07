<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobAlert Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="logo">
        <i class="fas fa-briefcase"></i>
        JobAlert Admin
    </div>

    <div class="header-actions">
        <button class="mobile-toggle" id="menuBtn">
            <i class="fas fa-bars"></i>
        </button>
        <span class="admin-name"><?php echo $_SESSION['admin_username']; ?></span>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</header>
