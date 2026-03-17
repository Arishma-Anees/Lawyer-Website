<?php
require_once '../includes/functions.php';
requireLogin();
$pageTitle = 'My Profile';
$uid = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $city  = trim($_POST['city'] ?? '');

    if (empty($name)) {
        $error = 'Name is required.';
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, phone=?, city=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $phone, $city, $uid);
        if ($stmt->execute()) {
            $_SESSION['name'] = $name;
            $success = 'Profile updated!';
        }
    }
}

// Change password
if (isset($_POST['change_password'])) {
    $current  = $_POST['current_password'] ?? '';
    $newpass   = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_new'] ?? '';
    $user = getUserById($uid);

    if (!password_verify($current, $user['password_hash'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($newpass) < 8) {
        $error = 'New password must be at least 8 characters.';
    } elseif ($newpass !== $confirm) {
        $error = 'New passwords do not match.';
    } else {
        $hash = password_hash($newpass, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password_hash='$hash' WHERE id=$uid");
        $success = 'Password changed successfully!';
    }
}

$user = getUserById($uid);
include '../includes/header.php';
?>

<div class="page-hero">
    <h1>My Profile</h1>
    <p>Manage your account information.</p>
</div>

<section class="section">
    <div class="container" style="max-width:700px;">
        <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>

        <!-- Profile Info -->
        <div style="background:white;border:1px solid var(--border);border-radius:16px;padding:36px;margin-bottom:24px;">
            <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:20px;color:var(--dark);">
                <i class="fas fa-user" style="color:var(--green);margin-right:8px;"></i> Personal Information
            </h3>
            <form method="POST">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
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
                            <option value="">Select</option>
                            <?php foreach (['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta','Multan','Faisalabad'] as $c): ?>
                                <option value="<?= $c ?>" <?= ($user['city'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-green" style="margin-top:8px;"><i class="fas fa-save"></i> Update</button>
            </form>
        </div>

        <!-- Change Password -->
        <div style="background:white;border:1px solid var(--border);border-radius:16px;padding:36px;">
            <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:20px;color:var(--dark);">
                <i class="fas fa-lock" style="color:var(--green);margin-right:8px;"></i> Change Password
            </h3>
            <form method="POST">
                <input type="hidden" name="change_password" value="1">
                <div class="form-group">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Min 8 characters" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_new" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark" style="margin-top:8px;"><i class="fas fa-key"></i> Change Password</button>
            </form>
        </div>

        <div style="text-align:center;margin-top:24px;">
            <a href="../index.php" class="btn btn-green"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</section>


