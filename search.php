<?php
require_once 'includes/functions.php';
$pageTitle = 'Search';
$query = trim($_GET['q'] ?? '');
$results = null;
if (!empty($query)) { $results = searchSite($query); }
include 'includes/header.php';
?>

<div class="search-hero">
    <h1>Search LegalPK</h1>
    <form method="GET" class="search-bar-big">
        <input type="text" name="q" placeholder="Search lawyers, articles, specializations..." value="<?= sanitize($query) ?>" autofocus>
        <button type="submit"><i class="fas fa-search"></i></button>
    </form>
    <?php if (!empty($query)): ?>
        <a href="https://www.google.com/search?q=<?= urlencode($query . ' Pakistan law') ?>" target="_blank" class="search-web-btn">
            <i class="fab fa-google"></i> Search on Google
        </a>
    <?php endif; ?>
</div>

<section class="section">
    <div class="container" style="max-width:900px;">
        <?php if ($results !== null): ?>
            <?php if (!empty($results['lawyers'])): ?>
                <h2 class="search-section-title"><i class="fas fa-user-tie" style="color:var(--green);margin-right:8px;"></i> Lawyers (<?= count($results['lawyers']) ?>)</h2>
                <div class="lawyers-grid" style="margin-bottom:32px;">
                    <?php foreach ($results['lawyers'] as $l): ?>
                    <div class="lawyer-card">
                        <div class="lawyer-avatar"><?= strtoupper(substr($l['name'], 0, 1)) ?></div>
                        <div class="lawyer-name"><?= sanitize($l['name']) ?></div>
                        <span class="lawyer-spec"><?= sanitize($l['specialization']) ?></span>
                        <div class="lawyer-meta">
                            <span><i class="fas fa-map-marker-alt"></i> <?= sanitize($l['city']) ?></span>
                        </div>
                        <p class="lawyer-bio"><?= sanitize($l['bio']) ?></p>
                        <a href="contact.php?lawyer_id=<?= $l['id'] ?>" class="btn btn-green btn-sm" style="margin-top:12px;width:100%;justify-content:center;"><i class="fas fa-envelope"></i> Contact</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($results['articles'])): ?>
                <h2 class="search-section-title"><i class="fas fa-newspaper" style="color:var(--green);margin-right:8px;"></i> Articles (<?= count($results['articles']) ?>)</h2>
                <?php foreach ($results['articles'] as $art): ?>
                <a href="article.php?id=<?= $art['id'] ?>" style="text-decoration:none;display:block;background:white;border:1px solid var(--border);border-radius:12px;padding:20px;margin-bottom:12px;transition:all 0.3s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(147,197,114,0.15)'" onmouseout="this.style.boxShadow=''">
                    <div style="font-weight:700;color:var(--dark);margin-bottom:6px;"><?= sanitize($art['title']) ?></div>
                    <div style="font-size:0.78rem;color:var(--text-muted);">
                        <span><i class="fas fa-user"></i> <?= sanitize($art['author_name']) ?></span> &bull;
                        <span><i class="fas fa-tag"></i> <?= sanitize($art['category']) ?></span> &bull;
                        <span><i class="fas fa-calendar"></i> <?= date('d M Y', strtotime($art['created_at'])) ?></span>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (empty($results['lawyers']) && empty($results['articles'])): ?>
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No results found for "<?= sanitize($query) ?>"</h3>
                    <p>Try different keywords or <a href="https://www.google.com/search?q=<?= urlencode($query . ' Pakistan law') ?>" target="_blank">search on Google</a>.</p>
                </div>
            <?php endif; ?>
        <?php elseif (empty($query)): ?>
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h3>Enter a search term</h3>
                <p>Search for lawyers by name, city, specialization, or search legal articles.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
