<?php
require_once '../includes/functions.php';
requireRole('admin');
$pageTitle = 'Manage Users';

// Delete user
if (isset($_GET['delete'])) {
    $did = intval($_GET['delete']);
    if ($did !== $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id = $did AND role != 'admin'");
    }
    header("Location: users.php"); exit();
}

// Toggle active
if (isset($_GET['toggle'])) {
    $tid = intval($_GET['toggle']);
    $conn->query("UPDATE users SET is_active = NOT is_active WHERE id = $tid AND id != " . $_SESSION['user_id']);
    header("Location: users.php"); exit();
}

$role_filter = $_GET['role'] ?? '';
$where = "WHERE 1=1";
if ($role_filter) { $where .= " AND role = '" . $conn->real_escape_string($role_filter) . "'"; }
$users = $conn->query("SELECT * FROM users $where ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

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
            <li><a href="users.php" class="active"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="lawyers.php"><i class="fas fa-user-tie"></i> Lawyers</a></li>
            <li><a href="articles.php"><i class="fas fa-newspaper"></i> Articles</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header">
            <h1 class="dash-title">Manage Users</h1>
            <p class="dash-subtitle">View and manage all registered users on the platform.</p>
        </div>

        <!-- Filter -->
        <div style="display:flex;gap:8px;margin-bottom:24px;">
            <a href="users.php" class="city-tab-btn <?= !$role_filter ? 'active' : '' ?>">All (<?= count($users) ?>)</a>
            <a href="users.php?role=client" class="city-tab-btn <?= $role_filter === 'client' ? 'active' : '' ?>">Clients</a>
            <a href="users.php?role=lawyer" class="city-tab-btn <?= $role_filter === 'lawyer' ? 'active' : '' ?>">Lawyers</a>
            <a href="users.php?role=admin" class="city-tab-btn <?= $role_filter === 'admin' ? 'active' : '' ?>">Admins</a>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>City</th><th>Status</th><th>Registered</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td style="font-weight:600;"><?= sanitize($u['name']) ?></td>
                            <td><?= sanitize($u['email']) ?></td>
                            <td><span class="badge <?= $u['role'] === 'admin' ? 'badge-danger' : ($u['role'] === 'lawyer' ? 'badge-success' : 'badge-gray') ?>"><?= ucfirst($u['role']) ?></span></td>
                            <td><?= sanitize($u['city'] ?? '-') ?></td>
                            <td>
                                <?php if ($u['is_active']): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Disabled</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                    <a href="?toggle=<?= $u['id'] ?>" class="btn btn-sm <?= $u['is_active'] ? 'btn-dark' : 'btn-green' ?>" title="Toggle Active">
                                        <i class="fas fa-<?= $u['is_active'] ? 'ban' : 'check' ?>"></i>
                                    </a>
                                    <?php if ($u['role'] !== 'admin'): ?>
                                        <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')"><i class="fas fa-trash"></i></a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="color:var(--text-muted);font-size:0.78rem;">You</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>


