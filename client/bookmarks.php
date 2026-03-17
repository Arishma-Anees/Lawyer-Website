<?php
require_once '../includes/functions.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$pageTitle = 'My Bookmarks';

// Get Bookmarked Lawyers
$bLawyers = [];
$stmt = $conn->prepare("SELECT l.*, u.name, u.email, u.phone, u.profile_picture FROM bookmarks b JOIN lawyer_details l ON b.item_id = l.id JOIN users u ON l.user_id = u.id WHERE b.user_id = ? AND b.type = 'lawyer'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) { $bLawyers[] = $row; }

// Get Bookmarked Articles
$bArticles = [];
$stmt = $conn->prepare("SELECT a.*, u.name as author_name FROM bookmarks b JOIN articles a ON b.item_id = a.id JOIN users u ON a.author_id = u.id WHERE b.user_id = ? AND b.type = 'article'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) { $bArticles[] = $row; }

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
            <li><a href="bookmarks.php" class="active"><i class="fas fa-bookmark"></i> Bookmarks</a></li>
            <li class="menu-label">My Contributions</li>
            <li><a href="articles.php"><i class="fas fa-newspaper"></i> My Articles</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header">
            <h1 class="dash-title">My Bookmarks</h1>
            <p class="dash-subtitle">Savvily manage your favorite articles and lawyers.</p>
        </div>

        <h3 style="margin-bottom:16px;color:var(--dark);">Saved Lawyers</h3>
        <?php if (empty($bLawyers)): ?>
            <div class="alert alert-gray" style="background:var(--white);border:1px solid var(--border);">You haven't bookmarked any lawyers yet.</div>
        <?php else: ?>
            <div class="lawyers-grid" style="margin-bottom:40px;">
                <?php foreach ($bLawyers as $l): ?>
                    <div class="lawyer-card" style="position:relative;">
                        <button class="bookmark-btn active" onclick="toggleBookmark(this, 'lawyer', <?= $l['id'] ?>); setTimeout(()=>location.reload(), 500);" style="position:absolute;top:20px;right:20px;background:none;border:none;font-size:1.4rem;cursor:pointer;color:var(--green-dark);"><i class="fas fa-bookmark"></i></button>
                        <div class="lawyer-avatar"><?= strtoupper(substr($l['name'], 0, 1)) ?></div>
                        <div class="lawyer-name"><?= sanitize($l['name']) ?></div>
                        <span class="lawyer-spec"><?= sanitize($l['specialization']) ?></span>
                        <div class="lawyer-meta"><span><i class="fas fa-map-marker-alt"></i> <?= sanitize($l['city']) ?></span></div>
                        <div style="margin-top:16px;"><a href="../contact.php?lawyer_id=<?= $l['id'] ?>" class="btn btn-green btn-sm btn-full"><i class="fas fa-envelope"></i> Contact</a></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h3 style="margin-bottom:16px;color:var(--dark);">Saved Articles</h3>
        <?php if (empty($bArticles)): ?>
            <div class="alert alert-gray" style="background:var(--white);border:1px solid var(--border);">You haven't bookmarked any articles yet.</div>
        <?php else: ?>
            <div class="articles-grid">
                <?php foreach ($bArticles as $art): ?>
                    <div class="article-card" style="position:relative;">
                        <button class="bookmark-btn active" onclick="toggleBookmark(this, 'article', <?= $art['id'] ?>); setTimeout(()=>location.reload(), 500);" style="position:absolute;top:15px;right:15px;background:rgba(255,255,255,0.9);border-radius:50%;width:35px;height:35px;border:none;font-size:1.1rem;cursor:pointer;color:var(--green-dark);z-index:10;display:flex;align-items:center;justify-content:center;box-shadow:var(--shadow);"><i class="fas fa-bookmark"></i></button>
                        <div class="article-img"><i class="fas fa-gavel"></i></div>
                        <div class="article-body">
                            <h3 class="article-title"><a href="../article.php?id=<?= $art['id'] ?>"><?= sanitize($art['title']) ?></a></h3>
                            <div class="article-meta" style="margin-bottom:0;"><span><i class="fas fa-user"></i> <?= sanitize($art['author_name']) ?></span></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</div>
