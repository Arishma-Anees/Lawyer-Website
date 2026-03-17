<?php
require_once '../includes/functions.php';
requireRole('lawyer');
$pageTitle = 'My Articles';
$uid = $_SESSION['user_id'];

// Delete article
if (isset($_GET['delete'])) {
    $did = intval($_GET['delete']);
    $conn->query("DELETE FROM articles WHERE id = $did AND author_id = $uid");
    header("Location: articles.php"); exit();
}

$articles = $conn->query("SELECT * FROM articles WHERE author_id = $uid ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['name'], 0, 1)) ?></div>
            <div class="sidebar-name"><?= sanitize($_SESSION['name']) ?></div>
            <div class="sidebar-role">Lawyer</div>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-label">Main</li>
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="profile.php"><i class="fas fa-user-edit"></i> My Profile</a></li>
            <li><a href="articles.php" class="active"><i class="fas fa-newspaper"></i> My Articles</a></li>
            <li><a href="article_form.php"><i class="fas fa-plus-circle"></i> Write Article</a></li>
            <li><a href="contacts.php"><i class="fas fa-envelope"></i> Contact Requests</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header" style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;">
            <div>
                <h1 class="dash-title">My Articles</h1>
                <p class="dash-subtitle">Manage your published and draft articles.</p>
            </div>
            <a href="article_form.php" class="btn btn-green"><i class="fas fa-plus"></i> Write New Article</a>
        </div>

        <?php if (empty($articles)): ?>
            <div class="no-results">
                <i class="fas fa-newspaper"></i>
                <h3>No articles yet</h3>
                <p><a href="article_form.php">Write your first article</a> to share your legal expertise.</p>
            </div>
        <?php else: ?>
        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Title</th><th>Category</th><th>Views</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($articles as $art): ?>
                        <tr>
                            <td style="font-weight:600;max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <?= sanitize($art['title']) ?>
                            </td>
                            <td><span class="badge badge-blue"><?= sanitize($art['category']) ?></span></td>
                            <td><?= $art['views'] ?></td>
                            <td><span class="badge badge-<?= $art['is_published'] ? 'success' : 'warning' ?>"><?= $art['is_published'] ? 'Published' : 'Draft' ?></span></td>
                            <td><?= date('d M Y', strtotime($art['created_at'])) ?></td>
                            <td style="white-space:nowrap;">
                                <a href="article_form.php?edit=<?= $art['id'] ?>" class="btn btn-sm btn-dark"><i class="fas fa-edit"></i></a>
                                <a href="../article.php?id=<?= $art['id'] ?>" target="_blank" class="btn btn-sm btn-green"><i class="fas fa-eye"></i></a>
                                <a href="?delete=<?= $art['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this article?')"><i class="fas fa-trash"></i></a>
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


