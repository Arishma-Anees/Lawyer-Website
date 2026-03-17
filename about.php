<?php
require_once 'includes/functions.php';
$pageTitle = 'About Us';
include 'includes/header.php';
?>

<div class="page-hero">
    <h1>About LegalPK</h1>
    <p>Pakistan's premier legal services platform connecting clients with verified lawyers.</p>
</div>

<section class="section">
    <div class="container" style="max-width:900px;">
        <div style="background:white;border:1px solid var(--border);border-radius:16px;padding:48px;margin-bottom:40px;">
            <h2 style="font-family:'Playfair Display',serif;font-size:1.8rem;color:var(--dark);margin-bottom:20px;">Our Mission</h2>
            <p style="line-height:1.8;color:#374151;margin-bottom:20px;">
                LegalPK was founded with a simple but powerful vision: <strong>making legal services accessible to every Pakistani citizen</strong>.
                We believe that everyone deserves quality legal representation, regardless of their location or background.
            </p>
            <p style="line-height:1.8;color:#374151;margin-bottom:20px;">
                Our platform connects clients with verified, experienced lawyers across all major cities in Pakistan.
                Whether you need help with a criminal case, family dispute, property matter, or corporate legal issue — we've got you covered.
            </p>

            <h2 style="font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--dark);margin:40px 0 20px;">Why Choose LegalPK?</h2>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                <?php
                $points = [
                    ['icon'=>'fa-shield-alt','title'=>'Verified Lawyers','desc'=>'Every lawyer is verified by our admin team before being listed.'],
                    ['icon'=>'fa-map-marked-alt','title'=>'Nationwide Coverage','desc'=>'Lawyers in Karachi, Lahore, Islamabad, Peshawar, Quetta & more.'],
                    ['icon'=>'fa-chart-bar','title'=>'Crime Data','desc'=>'Real crime statistics for Pakistan cities to inform your decisions.'],
                    ['icon'=>'fa-newspaper','title'=>'Legal Knowledge','desc'=>'Expert articles on Pakistani law to educate and inform.'],
                ];
                foreach ($points as $p): ?>
                <div style="display:flex;gap:14px;">
                    <div style="width:44px;height:44px;background:var(--green-pale);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--green-dark);flex-shrink:0;">
                        <i class="fas <?= $p['icon'] ?>"></i>
                    </div>
                    <div>
                        <h4 style="font-size:0.95rem;font-weight:700;color:var(--dark);margin-bottom:4px;"><?= $p['title'] ?></h4>
                        <p style="font-size:0.85rem;color:var(--text-muted);line-height:1.5;"><?= $p['desc'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <h2 style="font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--dark);margin:40px 0 20px;">How It Works</h2>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;text-align:center;">
                <div style="padding:24px;">
                    <div style="width:56px;height:56px;background:var(--green);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.5rem;font-weight:800;color:var(--dark);">1</div>
                    <h4 style="margin-bottom:8px;color:var(--dark);">Search</h4>
                    <p style="font-size:0.85rem;color:var(--text-muted);">Find lawyers by city, specialization, or name.</p>
                </div>
                <div style="padding:24px;">
                    <div style="width:56px;height:56px;background:var(--green);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.5rem;font-weight:800;color:var(--dark);">2</div>
                    <h4 style="margin-bottom:8px;color:var(--dark);">Connect</h4>
                    <p style="font-size:0.85rem;color:var(--text-muted);">Send a consultation request to your chosen lawyer.</p>
                </div>
                <div style="padding:24px;">
                    <div style="width:56px;height:56px;background:var(--green);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.5rem;font-weight:800;color:var(--dark);">3</div>
                    <h4 style="margin-bottom:8px;color:var(--dark);">Get Help</h4>
                    <p style="font-size:0.85rem;color:var(--text-muted);">Get expert legal advice and representation.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
