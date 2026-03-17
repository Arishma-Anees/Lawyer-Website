<?php
require_once '../includes/functions.php';
requireRole('admin');
$pageTitle = 'Manage Lawyers';

// Approve lawyer
if (isset($_GET['approve'])) {
    $uid = intval($_GET['approve']);
    $conn->query("UPDATE lawyer_details SET is_approved = 1 WHERE user_id = $uid");
    createNotification($uid, "Congratulations! Your lawyer account has been approved. You can now login and start using the platform.", '../lawyer/dashboard.php');
    header("Location: lawyers.php"); exit();
}

// Reject / Delete lawyer
if (isset($_GET['reject'])) {
    $uid = intval($_GET['reject']);
    $conn->query("UPDATE lawyer_details SET is_approved = 0 WHERE user_id = $uid");
    createNotification($uid, "Your lawyer account application has been rejected. Please contact admin for more information.");
    header("Location: lawyers.php"); exit();
}

// Revoke approval
if (isset($_GET['revoke'])) {
    $uid = intval($_GET['revoke']);
    $conn->query("UPDATE lawyer_details SET is_approved = 0 WHERE user_id = $uid");
    createNotification($uid, "Your lawyer account has been suspended by admin.");
    header("Location: lawyers.php"); exit();
}

$filter = $_GET['filter'] ?? 'all';
$where = "";
if ($filter === 'pending') { $where = "AND ld.is_approved = 0"; }
elseif ($filter === 'approved') { $where = "AND ld.is_approved = 1"; }

$lawyers = $conn->query("SELECT u.*, ld.specialization, ld.bio, ld.experience_years, ld.bar_council_number, ld.is_approved, ld.fee_per_hour 
                          FROM users u JOIN lawyer_details ld ON u.id = ld.user_id 
                          WHERE u.role = 'lawyer' $where 
                          ORDER BY ld.is_approved ASC, u.created_at DESC")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['name'], 0, 1)) ?></div>
            <div class="sidebar-name"><?= sanitize($_SESSION['name']) ?></div>
            <div class="sidebar-role">Administrator</div>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-label">Main</li>
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="lawyers.php" class="active"><i class="fas fa-user-tie"></i> Lawyers</a></li>
            <li><a href="articles.php"><i class="fas fa-newspaper"></i> Articles</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header">
            <h1 class="dash-title">Manage Lawyers</h1>
            <p class="dash-subtitle">Approve, reject, or manage lawyer accounts.</p>
        </div>

        <!-- Filter -->
        <div style="display:flex;gap:8px;margin-bottom:24px;">
            <a href="lawyers.php" class="city-tab-btn <?= $filter === 'all' ? 'active' : '' ?>">All</a>
            <a href="lawyers.php?filter=pending" class="city-tab-btn <?= $filter === 'pending' ? 'active' : '' ?>">⏳ Pending</a>
            <a href="lawyers.php?filter=approved" class="city-tab-btn <?= $filter === 'approved' ? 'active' : '' ?>">✅ Approved</a>
        </div>

        <?php if (empty($lawyers)): ?>
            <div class="no-results"><i class="fas fa-user-tie"></i><h3>No lawyers found</h3></div>
        <?php else: ?>
        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Name</th><th>Email</th><th>Specialization</th><th>City</th><th>Exp</th><th>Bar #</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($lawyers as $l): ?>
                        <tr>
                            <td style="font-weight:600;"><?= sanitize($l['name']) ?></td>
                            <td><?= sanitize($l['email']) ?></td>
                            <td><span class="badge badge-blue"><?= sanitize($l['specialization'] ?? 'N/A') ?></span></td>
                            <td><?= sanitize($l['city'] ?? '-') ?></td>
                            <td><?= $l['experience_years'] ?> yrs</td>
                            <td><?= sanitize($l['bar_council_number'] ?? '-') ?></td>
                            <td>
                                <?php if ($l['is_approved']): ?>
                                    <span class="badge badge-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td style="white-space:nowrap;">
                                <?php if (!$l['is_approved']): ?>
                                    <a href="?approve=<?= $l['id'] ?>" class="btn btn-green btn-sm"><i class="fas fa-check"></i> Approve</a>
                                    <a href="?reject=<?= $l['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Reject this lawyer?')"><i class="fas fa-times"></i></a>
                                <?php else: ?>
                                    <a href="?revoke=<?= $l['id'] ?>" class="btn btn-sm btn-dark" onclick="return confirm('Revoke approval for this lawyer?')"><i class="fas fa-ban"></i> Revoke</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </main>
</div>


