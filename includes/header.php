<?php require_once __DIR__ . '/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' . SITE_NAME : SITE_NAME . ' - Legal Services Pakistan' ?></title>
    <meta name="description" content="<?= isset($pageDesc) ? sanitize($pageDesc) : 'Find the best lawyers in Pakistan. Expert legal advice for criminal, family, corporate and civil law cases.' ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar" id="mainNav">
    <div class="nav-container">
        <a href="<?= SITE_URL ?>/index.php" class="nav-logo">
            <i class="fas fa-balance-scale"></i>
            <span>Legal<span class="logo-accent">PK</span></span>
        </a>

        <div class="nav-links" id="navLinks">
            <a href="<?= SITE_URL ?>/index.php" class="nav-link">Home</a>
            <a href="<?= SITE_URL ?>/lawyers.php" class="nav-link">Find Lawyers</a>
            <a href="<?= SITE_URL ?>/articles.php" class="nav-link">Legal Articles</a>
            <a href="<?= SITE_URL ?>/crime_rates.php" class="nav-link">Crime Rates</a>
            <a href="<?= SITE_URL ?>/about.php" class="nav-link">About</a>
        </div>

        <!-- Search Form -->
        <form class="nav-search" action="<?= SITE_URL ?>/search.php" method="GET">
            <input type="text" name="q" placeholder="Search lawyers, articles..." value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>

        <!-- Auth/User Area -->
        <div class="nav-auth">
            <?php if (isLoggedIn()): ?>
                <?php $notifCount = getUnreadNotificationCount(); ?>
                <a href="<?= SITE_URL ?>/notifications.php" class="nav-notif" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <?php if ($notifCount > 0): ?>
                        <span class="notif-badge"><?= $notifCount ?></span>
                    <?php endif; ?>
                </a>
                <div class="nav-user-menu">
                    <button class="nav-user-btn">
                        <?php $user = getCurrentUser(); ?>
                        <div class="user-avatar">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                        <span><?= sanitize(explode(' ', $user['name'])[0]) ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="nav-dropdown">
                        <?php if (isRole('admin')): ?>
                            <a href="<?= SITE_URL ?>/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Admin Panel</a>
                        <?php elseif (isRole('lawyer')): ?>
                            <a href="<?= SITE_URL ?>/lawyer/dashboard.php"><i class="fas fa-briefcase"></i> My Dashboard</a>
                            <a href="<?= SITE_URL ?>/lawyer/profile.php"><i class="fas fa-user-edit"></i> Edit Profile</a>
                        <?php else: ?>
                            <a href="<?= SITE_URL ?>/client/profile.php"><i class="fas fa-user"></i> My Profile</a>
                            <a href="<?= SITE_URL ?>/client/bookmarks.php"><i class="fas fa-bookmark"></i> My Bookmarks</a>
                        <?php endif; ?>
                        <a href="<?= SITE_URL ?>/notifications.php"><i class="fas fa-bell"></i> Notifications</a>
                        <hr>
                        <?php if (isRole('admin')): ?>
                            <a href="<?= SITE_URL ?>/admin/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        <?php elseif (isRole('lawyer')): ?>
                            <a href="<?= SITE_URL ?>/lawyer/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        <?php else: ?>
                            <a href="<?= SITE_URL ?>/client/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="nav-user-menu">
                    <button class="btn-nav-login" style="background:transparent;border:none;cursor:pointer;font-family:inherit;font-size:0.85rem;color:rgba(255,255,255,0.85);font-weight:500;">
                        Login <i class="fas fa-caret-down" style="font-size:0.75rem;margin-left:4px;"></i>
                    </button>
                    <div class="nav-dropdown">
                        <a href="<?= SITE_URL ?>/client/login.php"><i class="fas fa-user" style="color:var(--green);width:16px;text-align:center;"></i> Client Login</a>
                        <a href="<?= SITE_URL ?>/lawyer/login.php"><i class="fas fa-briefcase" style="color:var(--green);width:16px;text-align:center;"></i> Lawyer Login</a>
                        <a href="<?= SITE_URL ?>/admin/login.php"><i class="fas fa-shield-alt" style="color:var(--green);width:16px;text-align:center;"></i> Admin Login</a>
                    </div>
                </div>
                <a href="<?= SITE_URL ?>/auth/register.php" class="btn-nav-register">Register</a>
            <?php endif; ?>
        </div>

        <button class="nav-hamburger" id="navToggle">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>
<div class="nav-spacer"></div>
