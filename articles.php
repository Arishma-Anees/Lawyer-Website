<?php
require_once 'includes/functions.php';
$pageTitle = 'Legal Articles';
$category = $_GET['category'] ?? '';
$articles = getArticles(50, $category);
include 'includes/header.php';
?>

<div class="page-hero">
    <h1>Legal Articles</h1>
    <p>Expert legal articles by verified Pakistani lawyers. Stay informed about your rights.</p>
</div>

<section class="section">
    <div class="container">
        <!-- Category Filters -->
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:36px;justify-content:center;">
            <a href="articles.php" class="city-tab-btn <?= empty($category) ? 'active' : '' ?>">All</a>
            <?php foreach (['Criminal Law','Family Law','Corporate Law','Civil Rights','Property Law','Cyber Crime'] as $cat): ?>
                <a href="articles.php?category=<?= urlencode($cat) ?>" class="city-tab-btn <?= $category === $cat ? 'active' : '' ?>"><?= $cat ?></a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($articles)): ?>
            <div class="no-results">
                <i class="fas fa-newspaper"></i>
                <h3>No articles found</h3>
                <p>Try a different category or <a href="articles.php">view all articles</a>.</p>
            </div>
        <?php else: ?>
            <div class="articles-grid">
                <?php foreach ($articles as $art): ?>
                <div class="article-card" style="position:relative;">
                    
                    <?php 
                    $bookmarked = isBookmarked('article', $art['id']); 
                    ?>
                    <button class="bookmark-btn <?= $bookmarked ? 'active' : '' ?>" 
                            onclick="toggleBookmark(this, 'article', <?= $art['id'] ?>)" 
                            style="position:absolute;top:15px;right:15px;background:rgba(255,255,255,0.9);border-radius:50%;width:35px;height:35px;border:none;font-size:1.1rem;cursor:pointer;color:<?= $bookmarked ? 'var(--green-dark)' : 'var(--text-muted)' ?>;transition:var(--transition);z-index:10;display:flex;align-items:center;justify-content:center;box-shadow:var(--shadow);">
                        <i class="<?= $bookmarked ? 'fas' : 'far' ?> fa-bookmark"></i>
                    </button>

                    <div class="article-img">
                        <i class="fas fa-gavel"></i>
                        <span class="article-cat"><?= sanitize($art['category']) ?></span>
                    </div>
                    <div class="article-body">
                        <div class="article-meta">
                            <span><i class="fas fa-user"></i> <?= sanitize($art['author_name']) ?></span>
                            <span><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($art['created_at'])) ?></span>
                        </div>
                        <h3 class="article-title">
                            <a href="article.php?id=<?= $art['id'] ?>"><?= sanitize($art['title']) ?></a>
                        </h3>
                        <p class="article-excerpt"><?= sanitize(strip_tags($art['content'])) ?></p>
                    </div>
                    <div class="article-footer">
                        <a href="article.php?id=<?= $art['id'] ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                        <span class="views-count"><i class="fas fa-eye"></i> <?= $art['views'] ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
