<?php
require_once 'includes/functions.php';
$pageTitle = 'Contact Lawyer';
$lawyer_id = intval($_GET['lawyer_id'] ?? 0);

if (!isLoggedIn()) {
    header("Location: client/login.php?msg=" . urlencode("Please login to contact any lawyer."));
    exit();
}

$lawyer = null;
if ($lawyer_id) { $lawyer = getLawyerDetails($lawyer_id); }

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lid    = intval($_POST['lawyer_id'] ?? 0);
    $cname  = trim($_POST['client_name'] ?? '');
    $cemail = trim($_POST['client_email'] ?? '');
    $cphone = trim($_POST['client_phone'] ?? '');
    $msg    = trim($_POST['message'] ?? '');
    $ctype  = trim($_POST['case_type'] ?? '');

    if (empty($cname) || empty($cemail) || empty($msg) || !$lid) {
        $error = 'Please fill in all required fields.';
    } else {
        $cid = isLoggedIn() ? $_SESSION['user_id'] : null;
        $stmt = $conn->prepare("INSERT INTO contact_requests (client_id, lawyer_id, client_name, client_email, client_phone, message, case_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisssss", $cid, $lid, $cname, $cemail, $cphone, $msg, $ctype);
        if ($stmt->execute()) {
            createNotification($lid, "New contact request from $cname.", '../lawyer/contacts.php');
            $success = 'Your message has been sent to the lawyer. They will contact you soon!';
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div class="page-hero">
    <h1>Contact <?= $lawyer ? sanitize($lawyer['name']) : 'a Lawyer' ?></h1>
    <p>Send a consultation request. The lawyer will respond via email.</p>
</div>

<section class="section">
    <div class="container" style="max-width:800px;">
        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
            <div style="text-align:center;margin-top:24px;">
                <a href="lawyers.php" class="btn btn-green"><i class="fas fa-arrow-left"></i> Back to Lawyers</a>
            </div>
        <?php else: ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
            <?php endif; ?>

            <?php if (!isLoggedIn()): ?>
                <div class="alert alert-info"><i class="fas fa-info-circle"></i> <a href="auth/login.php">Login</a> to auto-fill your details, or fill in the form below.</div>
            <?php endif; ?>

            <?php if ($lawyer): ?>
                <div style="background:var(--green-pale);border:1px solid var(--border);border-radius:16px;padding:24px;margin-bottom:32px;display:flex;gap:20px;align-items:center;flex-wrap:wrap;">
                    <div class="lawyer-avatar" style="margin-bottom:0;"><?= strtoupper(substr($lawyer['name'], 0, 1)) ?></div>
                    <div>
                        <div style="font-weight:700;color:var(--dark);"><?= sanitize($lawyer['name']) ?></div>
                        <span class="lawyer-spec"><?= sanitize($lawyer['specialization']) ?></span>
                        <div style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;">
                            <i class="fas fa-map-marker-alt" style="color:var(--green);"></i> <?= sanitize($lawyer['city']) ?> &bull;
                            <i class="fas fa-briefcase" style="color:var(--green);"></i> <?= $lawyer['experience_years'] ?> yrs experience
                        </div>
                    </div>
                </div>

                <?php 
                $achievements = $conn->query("SELECT * FROM lawyer_achievements WHERE lawyer_id = {$lawyer['user_id']} ORDER BY year DESC")->fetch_all(MYSQLI_ASSOC);
                if (!empty($achievements)):
                ?>
                <div style="background:white;border:1px solid var(--border);border-radius:16px;padding:24px;margin-bottom:32px;">
                    <h3 style="margin-bottom:16px;font-size:1.1rem;color:var(--dark);"><i class="fas fa-trophy" style="color:var(--amber, #f59e0b);"></i> Notable Achievements</h3>
                    <div style="display:flex;flex-direction:column;gap:12px;">
                        <?php foreach ($achievements as $a): ?>
                            <div style="padding-bottom:12px;border-bottom:1px solid var(--border);last-child:border-bottom:none;">
                                <div style="font-weight:600;color:var(--dark);display:flex;justify-content:space-between;">
                                    <span><?= sanitize($a['title']) ?></span>
                                    <span style="color:var(--green-dark);"><?= sanitize($a['year']) ?></span>
                                </div>
                                <?php if (!empty($a['description'])): ?>
                                    <p style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;"><?= sanitize($a['description']) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="contact-form-box">
                <form method="POST">
                    <input type="hidden" name="lawyer_id" value="<?= $lawyer_id ?>">
                    <?php $user = getCurrentUser(); ?>
                    <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group">
                            <label class="form-label">Your Name *</label>
                            <input type="text" name="client_name" class="form-control" value="<?= $user ? sanitize($user['name']) : '' ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="client_email" class="form-control" value="<?= $user ? sanitize($user['email']) : '' ?>" required>
                        </div>
                    </div>
                    <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="text" name="client_phone" class="form-control" value="<?= $user ? sanitize($user['phone'] ?? '') : '' ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Case Type</label>
                            <select name="case_type" class="form-control">
                                <option value="">Select Case Type</option>
                                <?php foreach (getAvailableSpecializations() as $s): ?>
                                    <option value="<?= $s ?>"><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message *</label>
                        <textarea name="message" class="form-control" rows="6" placeholder="Describe your legal situation briefly..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-green btn-full"><i class="fas fa-paper-plane"></i> Send Message</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</section>


