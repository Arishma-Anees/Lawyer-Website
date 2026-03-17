<?php
require_once '../includes/functions.php';
requireRole('admin');
$pageTitle = 'Manage Articles';

// Delete article
if (isset($_GET['delete'])) {
    $did = intval($_GET['delete']);
    $conn->query("DELETE FROM articles WHERE id = $did");
    header("Location: articles.php"); exit();
}

// Toggle publish
if (isset($_GET['toggle'])) {
    $tid = intval($_GET['toggle']);
    $conn->query("UPDATE articles SET is_published = NOT is_published WHERE id = $tid");
    header("Location: articles.php"); exit();
}

$articles = $conn->query("SELECT a.*, u.name as author_name, u.role as author_role 
                           FROM articles a JOIN users u ON a.author_id = u.id 
                           ORDER BY a.created_at DESC")->fetch_all(MYSQLI_ASSOC);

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
            <li><a href="lawyers.php"><i class="fas fa-user-tie"></i> Lawyers</a></li>
            <li><a href="articles.php" class="active"><i class="fas fa-newspaper"></i> Articles</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header">
            <h1 class="dash-title">Manage Articles</h1>
            <p class="dash-subtitle">Moderate articles submitted by users and lawyers on the platform.</p>
        </div>

        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">All Articles (<?= count($articles) ?>)</h3>
            </div>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Views</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($articles as $art): ?>
                        <tr>
                            <td style="font-weight:600;max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <a href="../article.php?id=<?= $art['id'] ?>" target="_blank" style="color:var(--dark);text-decoration:none;"><?= sanitize($art['title']) ?></a>
                            </td>
                            <td><?= sanitize($art['author_name']) ?></td>
                            <td><span class="badge badge-blue"><?= sanitize($art['category']) ?></span></td>
                            <td><?= $art['views'] ?></td>
                            <td>
                                <?php if ($art['is_published']): ?>
                                    <span class="badge badge-success">Published</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y', strtotime($art['created_at'])) ?></td>
                            <td style="white-space:nowrap;">
                                <a href="?toggle=<?= $art['id'] ?>" class="btn btn-sm <?= $art['is_published'] ? 'btn-dark' : 'btn-green' ?>" title="Toggle Publish">
                                    <i class="fas fa-<?= $art['is_published'] ? 'eye-slash' : 'eye' ?>"></i>
                                </a>
                                <a href="?delete=<?= $art['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this article?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>


