<?php
require_once 'includes/functions.php';
$pageTitle = 'Crime Rates in Pakistan';
$crimeData = getCrimeRatesByCity();
$cities = array_keys($crimeData);
include 'includes/header.php';
?>

<div class="crime-hero">
    <h1>Crime Statistics</h1>
    <p>Real crime rate data for major cities across Pakistan. Understand the legal landscape of your area.</p>
</div>

<section class="section">
    <div class="container">
        <!-- City Tabs -->
        <div class="city-tabs">
            <?php foreach ($cities as $i => $city): ?>
                <button class="city-tab-btn <?= $i === 0 ? 'active' : '' ?>" onclick="showCity('<?= $city ?>', this)"><?= $city ?></button>
            <?php endforeach; ?>
        </div>

        <!-- City Panels -->
        <?php foreach ($cities as $i => $city): ?>
        <div class="crime-panel <?= $i === 0 ? 'active' : '' ?>" id="panel-<?= str_replace(' ', '', $city) ?>">
            <h2 style="font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--dark);margin-bottom:8px;">
                <i class="fas fa-map-marker-alt" style="color:var(--green);"></i> <?= $city ?>
            </h2>
            <p style="color:var(--text-muted);margin-bottom:28px;font-size:0.9rem;">Crime statistics for year <?= $crimeData[$city][0]['year'] ?? '2024' ?></p>

            <!-- Summary Row -->
            <?php
            $totalReported = array_sum(array_column($crimeData[$city], 'cases_reported'));
            $totalSolved   = array_sum(array_column($crimeData[$city], 'cases_solved'));
            $solveRate      = $totalReported > 0 ? round(($totalSolved / $totalReported) * 100) : 0;
            ?>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;margin-bottom:32px;">
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-file-alt"></i></div>
                    <div>
                        <div class="stat-num"><?= number_format($totalReported) ?></div>
                        <div class="stat-label">Total Reported</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <div class="stat-num"><?= number_format($totalSolved) ?></div>
                        <div class="stat-label">Cases Solved</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-percentage"></i></div>
                    <div>
                        <div class="stat-num"><?= $solveRate ?>%</div>
                        <div class="stat-label">Solve Rate</div>
                    </div>
                </div>
            </div>

            <!-- Crime Cards -->
            <div class="crime-grid">
                <?php foreach ($crimeData[$city] as $crime): ?>
                <?php $pct = $crime['cases_reported'] > 0 ? round(($crime['cases_solved'] / $crime['cases_reported']) * 100) : 0; ?>
                <div class="crime-card">
                    <div class="crime-type"><i class="fas fa-exclamation-triangle"></i> <?= sanitize($crime['crime_type']) ?></div>
                    <div class="crime-stat"><span class="crime-stat-label">Reported</span><span class="crime-stat-val"><?= number_format($crime['cases_reported']) ?></span></div>
                    <div class="crime-stat"><span class="crime-stat-label">Solved</span><span class="crime-stat-val"><?= number_format($crime['cases_solved']) ?></span></div>
                    <div class="crime-stat"><span class="crime-stat-label">Solve Rate</span><span class="crime-stat-val"><?= $pct ?>%</span></div>
                    <div class="progress-bar"><div class="progress-fill" style="width:<?= $pct ?>%;"></div></div>
                    <?php if ($crime['description']): ?>
                        <p style="font-size:0.78rem;color:var(--text-muted);margin-top:12px;"><?= sanitize($crime['description']) ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- CTA -->
        <div style="text-align:center;margin-top:48px;background:var(--green-pale);border-radius:16px;padding:40px;border:1px solid var(--border);">
            <h3 style="font-family:'Playfair Display',serif;color:var(--dark);font-size:1.4rem;margin-bottom:12px;">Need Legal Advice?</h3>
            <p style="color:var(--text-muted);margin-bottom:20px;">Connect with a lawyer in your city for expert legal counsel.</p>
            <a href="lawyers.php" class="btn btn-green"><i class="fas fa-search"></i> Find a Lawyer</a>
        </div>
    </div>
</section>

<script>
function showCity(city, btn) {
    document.querySelectorAll('.crime-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.city-tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('panel-' + city.replace(/\s/g,'')).classList.add('active');
    btn.classList.add('active');
}
</script>

<?php include 'includes/footer.php'; ?>
