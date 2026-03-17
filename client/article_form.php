<?php
require_once '../includes/functions.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$pageTitle = 'Submit Article';
$article_id = intval($_GET['id'] ?? 0);
$article = null;

$error = '';
$success = '';

if ($article_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM articles WHERE id = ? AND author_id = ?");
    $stmt->bind_param("ii", $article_id, $user_id);
    $stmt->execute();
    $article = $stmt->get_result()->fetch_assoc();
    if (!$article) { header("Location: articles.php"); exit(); }
    $pageTitle = 'Edit Article';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (empty($title) || empty($category) || empty($content)) {
        $error = 'Please fill all required fields.';
    } else {
        if ($article_id) {
            $stmt = $conn->prepare("UPDATE articles SET title = ?, category = ?, content = ?, is_published = 0 WHERE id = ? AND author_id = ?");
            $stmt->bind_param("sssii", $title, $category, $content, $article_id, $user_id);
            if ($stmt->execute()) {
                // Re-submitting needs admin approval again
                $success = 'Article updated and submitted for admin review successfully.';
                $article = ['title' => $title, 'category' => $category, 'content' => $content];
            } else {
                $error = 'Error updating article.';
            }
        } else {
            $stmt = $conn->prepare("INSERT INTO articles (author_id, title, category, content, is_published) VALUES (?, ?, ?, ?, 0)");
            $stmt->bind_param("isss", $user_id, $title, $category, $content);
            if ($stmt->execute()) {
                $article_id = $conn->insert_id;
                header("Location: articles.php?success=created");
                exit();
            } else {
                $error = 'Error creating article.';
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="dashboard-layout">
    <aside class="sidebar">
        <!-- sidebar content omitted for brevity, same as others -->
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
        <div class="dash-header">
            <h1 class="dash-title"><?= $article_id ? 'Edit Article' : 'Submit New Article' ?></h1>
            <p class="dash-subtitle">Share legal insights or your experiences. All submissions are reviewed by an Admin before publishing.</p>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

        <div class="auth-box" style="max-width:800px;margin:0;">
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Article Title *</label>
                    <input type="text" name="title" class="form-control" value="<?= $article ? sanitize($article['title']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php foreach (['Criminal Law','Family Law','Corporate Law','Civil Rights','Property Law','Cyber Crime','General Legal Advice'] as $c): ?>
                            <option value="<?= $c ?>" <?= ($article && $article['category'] === $c) ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Content *</label>
                    <textarea name="content" class="form-control" rows="12" required><?= $article ? sanitize($article['content']) : '' ?></textarea>
                </div>
                
                <div style="display:flex;gap:12px;margin-top:24px;">
                    <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> <?= $article_id ? 'Update & Submit for Review' : 'Submit for Review' ?></button>
                    <a href="articles.php" class="btn btn-dark" style="color:#fff;text-decoration:none;">Cancel</a>
                </div>
            </form>
        </div>
    </main>
</div>
