<?php
require_once 'includes/functions.php';
$pageTitle = 'Find Lawyers';
$city = $_GET['city'] ?? '';
$specialization = $_GET['specialization'] ?? '';
$lawyers = getApprovedLawyers(50, $city, $specialization);
include 'includes/header.php';
?>

<div class="page-hero">
    <h1>Find a Lawyer</h1>
    <p>Search verified lawyers by city or specialization across Pakistan.</p>
</div>

<section class="section">
    <div class="container">
        <!-- Filters -->
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:36px;background:#fff;padding:24px;border-radius:12px;border:1px solid var(--border);">
            <select name="city" class="form-control" style="max-width:220px;">
                <option value="">All Cities</option>
                <?php foreach (['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta','Multan','Faisalabad'] as $c): ?>
                    <option value="<?= $c ?>" <?= $city === $c ? 'selected' : '' ?>><?= $c ?></option>
                <?php endforeach; ?>
            </select>
            <select name="specialization" class="form-control" style="max-width:260px;">
                <option value="">All Specializations</option>
                <?php foreach (getAvailableSpecializations() as $s): ?>
                    <option value="<?= $s ?>" <?= $specialization === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-green"><i class="fas fa-filter"></i> Filter</button>
            <?php if ($city || $specialization): ?>
                <a href="lawyers.php" class="btn btn-dark btn-sm"><i class="fas fa-times"></i> Clear</a>
            <?php endif; ?>
        </form>

        <?php if (empty($lawyers)): ?>
            <div class="no-results">
                <i class="fas fa-user-slash"></i>
                <h3>No lawyers found</h3>
                <p>Try adjusting your filters or <a href="lawyers.php">view all lawyers</a>.</p>
            </div>
        <?php else: ?>
            <p style="color:var(--text-muted);margin-bottom:20px;font-size:0.875rem;"><?= count($lawyers) ?> lawyer(s) found</p>
            <div class="lawyers-grid">
                <?php foreach ($lawyers as $l): ?>
                <div class="lawyer-card">
                    <div class="lawyer-avatar">
                        <?php if (!empty($l['profile_picture'])): ?>
                            <img src="<?= sanitize($l['profile_picture']) ?>" alt="">
                        <?php else: ?>
                            <?= strtoupper(substr($l['name'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    
                    <?php 
                    $bookmarked = isBookmarked('lawyer', $l['id']); 
                    ?>
                    <button class="bookmark-btn <?= $bookmarked ? 'active' : '' ?>" 
                            onclick="toggleBookmark(this, 'lawyer', <?= $l['id'] ?>)" 
                            style="position:absolute;top:20px;right:20px;background:none;border:none;font-size:1.4rem;cursor:pointer;color:<?= $bookmarked ? 'var(--green-dark)' : 'var(--text-muted)' ?>;transition:var(--transition);">
                        <i class="<?= $bookmarked ? 'fas' : 'far' ?> fa-bookmark"></i>
                    </button>

                    <div class="lawyer-name"><?= sanitize($l['name']) ?></div>
                    <span class="lawyer-spec"><?= sanitize($l['specialization']) ?></span>
                    <div class="lawyer-meta">
                        <span><i class="fas fa-map-marker-alt"></i> <?= sanitize($l['city']) ?></span>
                        <span><i class="fas fa-briefcase"></i> <?= $l['experience_years'] ?> Years Experience</span>
                        <?php if ($l['phone']): ?>
                            <span><i class="fas fa-phone"></i> <?= sanitize($l['phone']) ?></span>
                        <?php endif; ?>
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
                        <i class="fas fa-envelope"></i> Contact Lawyer
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
