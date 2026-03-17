<?php
require_once '../includes/functions.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$pageTitle = 'My Articles';

if (isset($_GET['delete'])) {
    $del = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM articles WHERE id = ? AND author_id = ?");
    $stmt->bind_param("ii", $del, $user_id);
    if ($stmt->execute()) {
        header("Location: articles.php?success=deleted");
        exit();
    }
}

$articles = [];
$stmt = $conn->prepare("SELECT * FROM articles WHERE author_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) { $articles[] = $row; }

include '../includes/header.php';
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?= strtoupper(substr($_SESSION['name'], 0, 1)) ?></div>
            <div class="sidebar-name"><?= sanitize($_SESSION['name']) ?></div>
            <div class="sidebar-role">Client Account</div>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-label">Overview</li>
            <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
            <li><a href="bookmarks.php"><i class="fas fa-bookmark"></i> Bookmarks</a></li>
            <li class="menu-label">My Contributions</li>
            <li><a href="articles.php" class="active"><i class="fas fa-newspaper"></i> My Articles</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header" style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <h1 class="dash-title">My Articles</h1>
                <p class="dash-subtitle">Submit your own legal articles. Subject to admin approval.</p>
            </div>
            <a href="article_form.php" class="btn btn-green"><i class="fas fa-plus"></i> Submit New Article</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> Action completed successfully.</div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title">My Submissions</span>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($articles)): ?>
                            <tr><td colspan="5" style="text-align:center;">You haven't submitted any articles yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($articles as $a): ?>
                                <tr>
                                    <td><strong><?= sanitize($a['title']) ?></strong></td>
                                    <td><span class="badge badge-gray"><?= sanitize($a['category']) ?></span></td>
                                    <td><?= date('d M Y', strtotime($a['created_at'])) ?></td>
                                    <td>
                                        <?php if ($a['is_published']): ?>
                                            <span class="badge badge-success">Approved & Published</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pending Review</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display:flex;gap:8px;">
                                            <a href="article_form.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-dark" title="Edit"><i class="fas fa-edit"></i></a>
                                            <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this article?');"><i class="fas fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
