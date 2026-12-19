<?php
$header_user = get_current_user_data();
$header_name = $header_user ? $header_user["name"] : "Inventory Manager";
$header_user_id = $header_user ? $header_user["id"] : "INV101";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($page_title); ?> - CoreDesk</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="top-header">
    <div class="brand">
        <div class="brand-logo">💻</div>
        <div class="brand-name">
            <strong>CoreDesk</strong>
            <span>Computer Shop</span>
        </div>
        <p class="header-panel-name">Inventory Manager Panel</p>
    </div>
    <div class="header-user">
        <div class="user-details">
            <strong>Inventory Manager</strong>
            <small><?php echo e($header_name); ?> (<?php echo e($header_user_id); ?>)</small>
        </div>
        <a href="<?php echo e(url('profile')); ?>" class="user-avatar" title="View Profile">
            <img src="pics/user-face.png" alt="Profile">
        </a>
        <a href="<?php echo e(url('profile')); ?>" class="profile-arrow" title="View Profile">▾</a>
    </div>
</header>
<div class="page-layout">
    <aside class="sidebar">
        <a class="side-link <?php echo $active_page === "dashboard" ? "active" : ""; ?>" href="<?php echo e(url('dashboard')); ?>">Dashboard</a>
        <a class="side-link <?php echo $active_page === "add-product" ? "active" : ""; ?>" href="<?php echo e(url('add-product')); ?>">Add Product</a>
        <a class="side-link <?php echo $active_page === "manage-products" ? "active" : ""; ?>" href="<?php echo e(url('manage-products')); ?>">Manage Products</a>
        <a class="side-link <?php echo $active_page === "stock" ? "active" : ""; ?>" href="<?php echo e(url('stock')); ?>">Stock</a>
        <a class="side-link <?php echo $active_page === "suppliers" ? "active" : ""; ?>" href="<?php echo e(url('suppliers')); ?>">Suppliers</a>
        <a class="side-link <?php echo $active_page === "low-stock" ? "active" : ""; ?>" href="<?php echo e(url('low-stock')); ?>">Low Stock</a>
        <a class="side-link <?php echo $active_page === "settings" ? "active" : ""; ?>" href="<?php echo e(url('settings')); ?>">Settings</a>
        <div class="sidebar-bottom">
            <a class="logout-link" href="<?php echo e(url('logout')); ?>">⇥ &nbsp; Log Out</a>
        </div>
    </aside>
    <main class="main">
        <?php show_message(); ?>
