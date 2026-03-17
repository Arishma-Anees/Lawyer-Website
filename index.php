<?php
require_once 'includes/functions.php';
$pageTitle = 'Home';
$pageDesc  = 'Find the best lawyers in Pakistan. Expert legal advice for criminal, family, corporate and civil law.';
$lawyers   = getApprovedLawyers(6);
$articles  = getArticles(6);
include 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-left">
            <div class="hero-badge">
                <i class="fas fa-star"></i> Pakistan's #1 Legal Platform
            </div>
            <h1 class="hero-title">
                Your Trusted<br><span>Legal Partner</span><br>in Pakistan
            </h1>
            <p class="hero-desc">
                Connect with verified, expert lawyers across Pakistan. From criminal defense to family law, corporate cases to property disputes — we've got you covered.
            </p>
            <div class="hero-btns">
                <a href="lawyers.php" class="btn-primary">
                    <i class="fas fa-search"></i> Find a Lawyer
                </a>
                <a href="auth/register.php" class="btn-outline">
                    <i class="fas fa-user-plus"></i> Join as Lawyer
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="num">500+</div>
                    <div class="label">Verified Lawyers</div>
                </div>
                <div class="hero-stat">
                    <div class="num">12K+</div>
                    <div class="label">Cases Handled</div>
                </div>
                <div class="hero-stat">
                    <div class="num">6</div>
                    <div class="label">Major Cities</div>
                </div>
            </div>
        </div>
        <div class="hero-right">
            <div class="hero-card">
                <div class="hero-card-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Verified Professionals</h3>
                <p>Every lawyer is verified by admin before going live on the platform.</p>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon"><i class="fas fa-gavel"></i></div>
                <h3>All Practice Areas</h3>
                <p>Criminal, Family, Corporate, Property, Cyber Crime law and more.</p>
            </div>
            <div class="hero-card">
                <div class="hero-card-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h3>Crime Rate Statistics</h3>
                <p>Real crime data for Pakistan cities to help you understand legal risks.</p>
            </div>
        </div>
    </div>
</section>

<!-- FEATURED LAWYERS -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fas fa-star"></i> Our Experts</div>
            <h2 class="section-title">Featured Lawyers</h2>
            <p class="section-desc">Connect with verified, experienced lawyers across Pakistan. Filter by city or specialization.</p>
        </div>
        <div class="lawyers-grid">
            <?php foreach ($lawyers as $l): ?>
            <div class="lawyer-card">
                <div class="lawyer-avatar">
                    <?php if ($l['profile_picture']): ?>
                        <img src="<?= sanitize($l['profile_picture']) ?>" alt="<?= sanitize($l['name']) ?>">
                    <?php else: ?>
                        <?= strtoupper(substr($l['name'], 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <div class="lawyer-name"><?= sanitize($l['name']) ?></div>
                <span class="lawyer-spec"><?= sanitize($l['specialization']) ?></span>
                <div class="lawyer-meta">
                    <span><i class="fas fa-map-marker-alt"></i> <?= sanitize($l['city']) ?></span>
                    <span><i class="fas fa-briefcase"></i> <?= $l['experience_years'] ?> Years Experience</span>
                </div>
                <p class="lawyer-bio"><?= sanitize($l['bio']) ?></p>
                <div class="lawyer-footer">
                    <div class="lawyer-fee">
                        <strong>Rs. <?= number_format($l['fee_per_hour']) ?></strong>
                        <span>/hour</span>
                    </div>
                    <?php if ($l['available']): ?>
                        <span class="available-badge">Available</span>
                    <?php endif; ?>
                </div>
                <a href="contact.php?lawyer_id=<?= $l['id'] ?>" class="btn btn-green btn-sm" style="margin-top:14px;width:100%;justify-content:center;">
                    <i class="fas fa-envelope"></i> Contact
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="section-cta">
            <a href="lawyers.php" class="view-all-btn">View All Lawyers <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- Practice Areas -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fas fa-gavel"></i> Services</div>
            <h2 class="section-title">Practice Areas</h2>
            <p class="section-desc">We have expert lawyers for every legal need in Pakistan.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;">
            <?php
            $areas = [
                ['icon'=>'fa-handcuffs','name'=>'Criminal Law','color'=>'#ef4444'],
                ['icon'=>'fa-heart','name'=>'Family Law','color'=>'#ec4899'],
                ['icon'=>'fa-building','name'=>'Corporate Law','color'=>'#3b82f6'],
                ['icon'=>'fa-home','name'=>'Property Law','color'=>'#f59e0b'],
                ['icon'=>'fa-laptop','name'=>'Cyber Crime','color'=>'#8b5cf6'],
                ['icon'=>'fa-file-invoice-dollar','name'=>'Tax Law','color'=>'#10b981'],
                ['icon'=>'fa-passport','name'=>'Immigration','color'=>'#06b6d4'],
                ['icon'=>'fa-landmark','name'=>'Constitutional','color'=>'#93C572'],
            ];
            foreach ($areas as $a): ?>
            <a href="lawyers.php?specialization=<?= urlencode($a['name']) ?>" style="text-decoration:none;">
                <div style="background:white;border:1px solid #d4edba;border-radius:12px;padding:24px;text-align:center;transition:all 0.3s;cursor:pointer;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(147,197,114,0.2)';" onmouseout="this.style.transform='';this.style.boxShadow='';">
                    <div style="width:52px;height:52px;border-radius:12px;background:<?= $a['color'] ?>20;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.3rem;color:<?= $a['color'] ?>;">
                        <i class="fas <?= $a['icon'] ?>"></i>
                    </div>
                    <div style="font-size:0.875rem;font-weight:600;color:#1e1e1e;"><?= $a['name'] ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- LATEST ARTICLES -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge"><i class="fas fa-newspaper"></i> Knowledge</div>
            <h2 class="section-title">Legal Articles</h2>
            <p class="section-desc">Stay informed with expert legal articles written by verified Pakistani lawyers.</p>
        </div>
        <div class="articles-grid">
            <?php foreach ($articles as $art): ?>
            <div class="article-card">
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
        <div class="section-cta">
            <a href="articles.php" class="view-all-btn">View All Articles <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section style="background:linear-gradient(135deg,#0f1a0c,#1b4012);padding:80px 24px;text-align:center;">
    <div style="max-width:700px;margin:0 auto;">
        <h2 style="font-family:'Playfair Display',serif;color:white;font-size:2.2rem;margin-bottom:16px;">Need Legal Help?</h2>
        <p style="color:rgba(255,255,255,0.65);font-size:1rem;margin-bottom:32px;line-height:1.7;">
            Connect with experienced lawyers in your city. Get expert legal advice today.
        </p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="lawyers.php" class="btn-primary"><i class="fas fa-search"></i> Find a Lawyer</a>
            <a href="crime_rates.php" class="btn-outline"><i class="fas fa-chart-bar"></i> View Crime Statistics</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
