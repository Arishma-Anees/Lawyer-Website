<?php
require_once '../includes/functions.php';
requireRole('lawyer');
$uid = $_SESSION['user_id'];
$error = '';
$success = '';
$editMode = false;
$article = null;

// Edit mode
if (isset($_GET['edit'])) {
    $eid = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM articles WHERE id = ? AND author_id = ?");
    $stmt->bind_param("ii", $eid, $uid);
    $stmt->execute();
    $article = $stmt->get_result()->fetch_assoc();
    if ($article) { $editMode = true; }
}

$pageTitle = $editMode ? 'Edit Article' : 'Write Article';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $cat     = trim($_POST['category'] ?? 'General');
    $publish = isset($_POST['publish']) ? 1 : 0;
    $aid     = intval($_POST['article_id'] ?? 0);

    if (empty($title) || empty($content)) {
        $error = 'Title and content are required.';
    } else {
        if ($aid > 0) {
            // Update
            $stmt = $conn->prepare("UPDATE articles SET title=?, content=?, category=?, is_published=? WHERE id=? AND author_id=?");
            $stmt->bind_param("sssiii", $title, $content, $cat, $publish, $aid, $uid);
            if ($stmt->execute()) { $success = 'Article updated successfully!'; }
        } else {
            // Create
            $stmt = $conn->prepare("INSERT INTO articles (author_id, title, content, category, is_published) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isssi", $uid, $title, $content, $cat, $publish);
            if ($stmt->execute()) {
                $success = 'Article published successfully!';
                header("Location: articles.php"); exit();
            }
        }
    }
}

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
            <li><a href="articles.php"><i class="fas fa-newspaper"></i> My Articles</a></li>
            <li><a href="article_form.php" class="active"><i class="fas fa-plus-circle"></i> Write Article</a></li>
            <li><a href="contacts.php"><i class="fas fa-envelope"></i> Contact Requests</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header">
            <h1 class="dash-title"><?= $editMode ? 'Edit Article' : 'Write New Article' ?></h1>
            <p class="dash-subtitle">Share your legal expertise with the community.</p>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>

        <div style="background:white;border:1px solid var(--border);border-radius:16px;padding:36px;">
            <form method="POST">
                <?php if ($editMode): ?>
                    <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label class="form-label">Article Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter article title..." value="<?= sanitize($article['title'] ?? $_POST['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control" style="max-width:300px;">
                        <?php
                        $cats = ['Criminal Law','Family Law','Corporate Law','Civil Rights','Property Law','Cyber Crime','Tax Law','Immigration','Constitutional Law','General'];
                        $currentCat = $article['category'] ?? $_POST['category'] ?? 'General';
                        foreach ($cats as $c): ?>
                            <option value="<?= $c ?>" <?= $currentCat === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Content *</label>
                    <textarea name="content" class="form-control" rows="16" placeholder="Write your legal article here. You can use paragraphs, bullet points, and sections." required><?= sanitize($article['content'] ?? $_POST['content'] ?? '') ?></textarea>
                </div>
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
                    <input type="checkbox" name="publish" id="pubChk" <?= ($article['is_published'] ?? 1) ? 'checked' : '' ?> style="width:20px;height:20px;">
                    <label for="pubChk" style="font-weight:600;">Publish immediately</label>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> <?= $editMode ? 'Update Article' : 'Publish Article' ?></button>
                    <a href="articles.php" class="btn btn-dark"><i class="fas fa-arrow-left"></i> Cancel</a>
                </div>
            </form>
        </div>
    </main>
</div>


