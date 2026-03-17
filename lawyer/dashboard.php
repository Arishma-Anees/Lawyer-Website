<?php
require_once '../includes/functions.php';
requireRole('lawyer');
$pageTitle = 'Lawyer Dashboard';
$uid = $_SESSION['user_id'];

$ld = getLawyerDetails($uid);
$articleCount = $conn->query("SELECT COUNT(*) as c FROM articles WHERE author_id = $uid")->fetch_assoc()['c'];
$contactCount = $conn->query("SELECT COUNT(*) as c FROM contact_requests WHERE lawyer_id = $uid")->fetch_assoc()['c'];
$pendingContacts = $conn->query("SELECT COUNT(*) as c FROM contact_requests WHERE lawyer_id = $uid AND status = 'pending'")->fetch_assoc()['c'];
$totalViews = $conn->query("SELECT SUM(views) as v FROM articles WHERE author_id = $uid")->fetch_assoc()['v'] ?? 0;

$recentContacts = $conn->query("SELECT * FROM contact_requests WHERE lawyer_id = $uid ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$recentArticles = $conn->query("SELECT * FROM articles WHERE author_id = $uid ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['name'], 0, 1)) ?></div>
            <div class="sidebar-name"><?= sanitize($_SESSION['name']) ?></div>
            <div class="sidebar-role">Lawyer &bull; <?= sanitize($ld['specialization'] ?? 'N/A') ?></div>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-label">Main</li>
            <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="profile.php" class="<?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>"><i class="fas fa-user-edit"></i> My Profile</a></li>
            <li><a href="achievements.php" class="<?= basename($_SERVER['PHP_SELF']) == 'achievements.php' ? 'active' : '' ?>"><i class="fas fa-trophy"></i> Achievements</a></li>
            <li><a href="articles.php" class="<?= basename($_SERVER['PHP_SELF']) == 'articles.php' ? 'active' : '' ?>"><i class="fas fa-newspaper"></i> My Articles</a></li>
            <li><a href="article_form.php" class="<?= basename($_SERVER['PHP_SELF']) == 'article_form.php' ? 'active' : '' ?>"><i class="fas fa-plus-circle"></i> Write Article</a></li>
            <li><a href="contacts.php" class="<?= basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active' : '' ?>"><i class="fas fa-envelope"></i> Contact Requests</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header">
            <h1 class="dash-title">Welcome, <?= sanitize(explode(' ', $_SESSION['name'])[0]) ?>!</h1>
            <p class="dash-subtitle">Here's a summary of your legal practice dashboard.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-newspaper"></i></div>
                <div><div class="stat-num"><?= $articleCount ?></div><div class="stat-label">Articles</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-eye"></i></div>
                <div><div class="stat-num"><?= $totalViews ?></div><div class="stat-label">Total Views</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-envelope"></i></div>
                <div><div class="stat-num"><?= $contactCount ?></div><div class="stat-label">Contact Requests</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                <div><div class="stat-num"><?= $pendingContacts ?></div><div class="stat-label">Pending</div></div>
            </div>
        </div>

        <!-- Recent Contact Requests -->
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title"><i class="fas fa-envelope" style="color:var(--green);margin-right:8px;"></i> Recent Contact Requests</h3>
                <a href="contacts.php" class="btn btn-sm btn-green">View All</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Client</th><th>Email</th><th>Case Type</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        <?php if (empty($recentContacts)): ?>
                            <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px;">No contact requests yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentContacts as $rc): ?>
                            <tr>
                                <td style="font-weight:600;"><?= sanitize($rc['client_name']) ?></td>
                                <td><?= sanitize($rc['client_email']) ?></td>
                                <td><span class="badge badge-blue"><?= sanitize($rc['case_type'] ?: 'General') ?></span></td>
                                <td><span class="badge badge-<?= $rc['status'] === 'pending' ? 'warning' : 'success' ?>"><?= ucfirst($rc['status']) ?></span></td>
                                <td><?= timeAgo($rc['created_at']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Articles -->
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title"><i class="fas fa-newspaper" style="color:var(--green);margin-right:8px;"></i> My Recent Articles</h3>
                <a href="article_form.php" class="btn btn-sm btn-green"><i class="fas fa-plus"></i> New Article</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Title</th><th>Category</th><th>Views</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        <?php if (empty($recentArticles)): ?>
                            <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px;">No articles yet. <a href="article_form.php">Write your first article!</a></td></tr>
                        <?php else: ?>
                            <?php foreach ($recentArticles as $ra): ?>
                            <tr>
                                <td style="font-weight:600;"><?= sanitize($ra['title']) ?></td>
                                <td><span class="badge badge-blue"><?= sanitize($ra['category']) ?></span></td>
                                <td><?= $ra['views'] ?></td>
                                <td><span class="badge badge-<?= $ra['is_published'] ? 'success' : 'warning' ?>"><?= $ra['is_published'] ? 'Published' : 'Draft' ?></span></td>
                                <td><?= timeAgo($ra['created_at']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>


