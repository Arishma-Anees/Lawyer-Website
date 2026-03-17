<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit;
}
$base_url = 'http://localhost/Lawyer%20Website/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Justitia</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard-layout">

<div class="sidebar">
    <div class="sidebar-header">
        <h3>Justitia User</h3>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
            <li><a href="submit_article.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'submit_article.php' ? 'active' : ''; ?>"><i class="fas fa-file-medical"></i> Submit Article</a></li>
            <li><a href="my_articles.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'my_articles.php' ? 'active' : ''; ?>"><i class="fas fa-file-alt"></i> My Articles</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>
</div>

<div class="main-content">
    <div class="top-bar">
        <h2>User Portal</h2>
        <div class="user-info">
            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </div>
    </div>
