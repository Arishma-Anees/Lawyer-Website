<?php
require_once '../includes/functions.php';
requireRole('lawyer');
$pageTitle = 'Edit Profile';
$uid = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $spec = trim($_POST['specialization'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $bar = trim($_POST['bar_number'] ?? '');
    $exp = intval($_POST['experience'] ?? 0);
    $fee = floatval($_POST['fee'] ?? 0);
    $contact = trim($_POST['contact_number'] ?? '');
    $avail = isset($_POST['available']) ? 1 : 0;

    if (empty($name)) {
        $error = 'Name is required.';
    } else {
        $conn->query("UPDATE users SET name='" . $conn->real_escape_string($name) . "', phone='" . $conn->real_escape_string($phone) . "', city='" . $conn->real_escape_string($city) . "' WHERE id=$uid");
        $conn->query("UPDATE lawyer_details SET specialization='" . $conn->real_escape_string($spec) . "', bio='" . $conn->real_escape_string($bio) . "', bar_council_number='" . $conn->real_escape_string($bar) . "', experience_years=$exp, fee_per_hour=$fee, contact_number='" . $conn->real_escape_string($contact) . "', available=$avail, city='" . $conn->real_escape_string($city) . "' WHERE user_id=$uid");
        $_SESSION['name'] = $name;
        $success = 'Profile updated successfully!';
    }
}

$user = getUserById($uid);
$ld = getLawyerDetails($uid);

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
            <li><a href="profile.php" class="active"><i class="fas fa-user-edit"></i> My Profile</a></li>
            <li><a href="articles.php"><i class="fas fa-newspaper"></i> My Articles</a></li>
            <li><a href="article_form.php"><i class="fas fa-plus-circle"></i> Write Article</a></li>
            <li><a href="contacts.php"><i class="fas fa-envelope"></i> Contact Requests</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header">
            <h1 class="dash-title">Edit Profile</h1>
            <p class="dash-subtitle">Update your professional profile visible to clients.</p>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>

        <div style="background:white;border:1px solid var(--border);border-radius:16px;padding:36px;">
            <form method="POST">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email (cannot change)</label>
                        <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">City</label>
                        <select name="city" class="form-control">
                            <option value="">Select City</option>
                            <?php foreach (['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta','Multan','Faisalabad'] as $c): ?>
                                <option value="<?= $c ?>" <?= ($user['city'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Specialization</label>
                        <select name="specialization" class="form-control">
                            <option value="">Select</option>
                            <?php foreach (getAvailableSpecializations() as $s): ?>
                                <option value="<?= $s ?>" <?= ($ld['specialization'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bar Council Number</label>
                        <input type="text" name="bar_number" class="form-control" value="<?= sanitize($ld['bar_council_number'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Years of Experience</label>
                        <input type="number" name="experience" class="form-control" value="<?= $ld['experience_years'] ?? 0 ?>" min="0" max="60">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fee per Hour (Rs.)</label>
                        <input type="number" name="fee" class="form-control" value="<?= $ld['fee_per_hour'] ?? 0 ?>" min="0" step="100">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact_number" class="form-control" value="<?= sanitize($ld['contact_number'] ?? '') ?>">
                    </div>
                    <div class="form-group" style="display:flex;align-items:center;gap:10px;margin-top:32px;">
                        <input type="checkbox" name="available" id="availChk" <?= ($ld['available'] ?? 1) ? 'checked' : '' ?> style="width:20px;height:20px;">
                        <label for="availChk" style="font-weight:600;">Available for Consultations</label>
                    </div>
                </div>
                <div class="form-group" style="margin-top:16px;">
                    <label class="form-label">Bio / About</label>
                    <textarea name="bio" class="form-control" rows="5"><?= sanitize($ld['bio'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-green" style="margin-top:16px;"><i class="fas fa-save"></i> Save Profile</button>
            </form>
        </div>
    </main>
</div>


