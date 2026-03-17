<?php
require_once '../includes/functions.php';
requireRole('admin');
$pageTitle = 'Admin Dashboard';

// Stats
$totalUsers    = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='client'")->fetch_assoc()['c'];
$totalLawyers  = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='lawyer'")->fetch_assoc()['c'];
$pendingLawyers= $conn->query("SELECT COUNT(*) as c FROM lawyer_details WHERE is_approved=0")->fetch_assoc()['c'];
$totalArticles = $conn->query("SELECT COUNT(*) as c FROM articles")->fetch_assoc()['c'];
$totalContacts = $conn->query("SELECT COUNT(*) as c FROM contact_requests WHERE status='pending'")->fetch_assoc()['c'];

// Recent users
$recentUsers = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
// Pending lawyers
$pendingList = $conn->query("SELECT u.*, ld.specialization, ld.experience_years, ld.bar_council_number 
                              FROM users u JOIN lawyer_details ld ON u.id = ld.user_id 
                              WHERE ld.is_approved = 0 ORDER BY u.created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div class="dashboard-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['name'], 0, 1)) ?></div>
            <div class="sidebar-name"><?= sanitize($_SESSION['name']) ?></div>
            <div class="sidebar-role">Administrator</div>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-label">Main</li>
            <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="lawyers.php"><i class="fas fa-user-tie"></i> Lawyers</a></li>
            <li><a href="articles.php"><i class="fas fa-newspaper"></i> Articles</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="dashboard-main">
        <div class="dash-header">
            <h1 class="dash-title">Admin Dashboard</h1>
            <p class="dash-subtitle">Welcome back, <?= sanitize($_SESSION['name']) ?>! Here's an overview of your platform.</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-users"></i></div>
                <div><div class="stat-num"><?= $totalUsers ?></div><div class="stat-label">Clients</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-user-tie"></i></div>
                <div><div class="stat-num"><?= $totalLawyers ?></div><div class="stat-label">Lawyers</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                <div><div class="stat-num"><?= $pendingLawyers ?></div><div class="stat-label">Pending Approvals</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-newspaper"></i></div>
                <div><div class="stat-num"><?= $totalArticles ?></div><div class="stat-label">Articles</div></div>
            </div>
        </div>

        <!-- Pending Lawyer Approvals -->
        <?php if (!empty($pendingList)): ?>
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title"><i class="fas fa-exclamation-circle" style="color:var(--green);margin-right:8px;"></i> Pending Lawyer Approvals</h3>
                <a href="lawyers.php" class="btn btn-sm btn-green">View All</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr><th>Name</th><th>Email</th><th>Specialization</th><th>Experience</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingList as $pl): ?>
                        <tr>
                            <td style="font-weight:600;"><?= sanitize($pl['name']) ?></td>
                            <td><?= sanitize($pl['email']) ?></td>
                            <td><span class="badge badge-blue"><?= sanitize($pl['specialization']) ?></span></td>
                            <td><?= $pl['experience_years'] ?> yrs</td>
                            <td>
                                <a href="lawyers.php?approve=<?= $pl['id'] ?>" class="btn btn-green btn-sm"><i class="fas fa-check"></i> Approve</a>
                                <a href="lawyers.php?reject=<?= $pl['id'] ?>" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Recent Users -->
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title"><i class="fas fa-user-plus" style="color:var(--green);margin-right:8px;"></i> Recent Registrations</h3>
                <a href="users.php" class="btn btn-sm btn-dark">View All</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>City</th><th>Registered</th></tr></thead>
                    <tbody>
                        <?php foreach ($recentUsers as $ru): ?>
                        <tr>
                            <td style="font-weight:600;"><?= sanitize($ru['name']) ?></td>
                            <td><?= sanitize($ru['email']) ?></td>
                            <td>
                                <span class="badge <?= $ru['role'] === 'admin' ? 'badge-danger' : ($ru['role'] === 'lawyer' ? 'badge-success' : 'badge-gray') ?>">
                                    <?= ucfirst($ru['role']) ?>
                                </span>
                            </td>
                            <td><?= sanitize($ru['city'] ?? '-') ?></td>
                            <td><?= timeAgo($ru['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>


