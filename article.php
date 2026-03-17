<?php
require_once 'includes/functions.php';
$id = intval($_GET['id'] ?? 0);
$article = getArticleById($id);
if (!$article) { header("Location: articles.php"); exit(); }
$pageTitle = $article['title'];
include 'includes/header.php';
?>

<div class="page-hero">
    <h1 style="font-size:1.8rem;max-width:800px;margin:0 auto;"><?= sanitize($article['title']) ?></h1>
    <div style="display:flex;gap:20px;justify-content:center;margin-top:16px;flex-wrap:wrap;">
        <span style="color:rgba(255,255,255,0.6);font-size:0.85rem;"><i class="fas fa-user"></i> <?= sanitize($article['author_name']) ?></span>
        <?php if ($article['author_specialization']): ?>
            <span style="color:var(--green);font-size:0.85rem;"><i class="fas fa-briefcase"></i> <?= sanitize($article['author_specialization']) ?></span>
        <?php endif; ?>
        <span style="color:rgba(255,255,255,0.6);font-size:0.85rem;"><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($article['created_at'])) ?></span>
        <span style="color:rgba(255,255,255,0.6);font-size:0.85rem;"><i class="fas fa-eye"></i> <?= $article['views'] ?> views</span>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width:800px;">
        <div style="background:white;border-radius:16px;padding:40px;border:1px solid var(--border);line-height:1.9;font-size:0.95rem;color:#374151;">
            <span class="lawyer-spec" style="margin-bottom:20px;display:inline-block;"><?= sanitize($article['category']) ?></span>
            <div style="white-space:pre-line;"><?= nl2br(sanitize($article['content'])) ?></div>
        </div>

        <!-- Author Card -->
        <div style="margin-top:32px;background:var(--green-pale);border:1px solid var(--border);border-radius:16px;padding:28px;display:flex;gap:20px;align-items:center;flex-wrap:wrap;">
            <div class="lawyer-avatar" style="margin-bottom:0;">
                <?= strtoupper(substr($article['author_name'], 0, 1)) ?>
            </div>
            <div>
                <div style="font-weight:700;color:var(--dark);"><?= sanitize($article['author_name']) ?></div>
                <?php if ($article['author_specialization']): ?>
                    <span class="lawyer-spec"><?= sanitize($article['author_specialization']) ?></span>
                <?php endif; ?>
                <?php if ($article['author_city']): ?>
                    <div style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;"><i class="fas fa-map-marker-alt" style="color:var(--green);"></i> <?= sanitize($article['author_city']) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div style="text-align:center;margin-top:32px;">
            <a href="articles.php" class="btn btn-dark"><i class="fas fa-arrow-left"></i> Back to Articles</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
