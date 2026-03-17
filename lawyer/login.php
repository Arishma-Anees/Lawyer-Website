<?php
require_once '../includes/functions.php';

if (isLoggedIn() && isRole('lawyer')) { header("Location: dashboard.php"); exit(); }
elseif (isLoggedIn()) { header("Location: ../index.php"); exit(); }

$error = ''; 
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'lawyer' AND is_active = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            // Check lawyer approval
            $chk = $conn->prepare("SELECT is_approved FROM lawyer_details WHERE user_id = ?");
            $chk->bind_param("i", $user['id']);
            $chk->execute();
            $ld = $chk->get_result()->fetch_assoc();
            if (!$ld || !$ld['is_approved']) {
                $error = 'Your lawyer account is pending admin approval. Please wait for approval before logging in.';
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role']    = $user['role'];
                $_SESSION['name']    = $user['name'];
                header("Location: dashboard.php"); exit();
            }
        } else {
            $error = 'Invalid lawyer credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawyer Login | LegalPK</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-box">
        <div class="auth-logo">
            <div class="logo-icon"><i class="fas fa-briefcase"></i></div>
            <h2>Lawyer Portal</h2>
            <p>Sign in to your practice dashboard</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= sanitize($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Lawyer Email</label>
                <input type="email" name="email" class="form-control" placeholder="counsel@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div style="position:relative;">
                    <input type="password" name="password" id="passwordField" class="form-control" placeholder="Enter password" required style="padding-right:44px;">
                    <button type="button" onclick="togglePass()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#6b7280;">
                        <i class="fas fa-eye" id="passIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-green btn-full" style="margin-top:8px;">
                <i class="fas fa-sign-in-alt"></i> Login as Lawyer
            </button>
        </form>

        <div style="text-align:center;margin-top:20px;padding-top:20px;border-top:1px solid #e5e7eb;">
            <p style="font-size:0.82rem;color:#6b7280;margin-bottom:12px;">Quick Login (Demo)</p>
            <button onclick="fillDemo('kamran@lawyerpk.com','Admin@123')" class="btn btn-sm" style="background:#eef7e7;color:#4e7a33;border-radius:6px;">
                <i class="fas fa-user-tie"></i> Default Lawyer
            </button>
        </div>

        <div class="auth-switch" style="margin-top:16px;">
            Not registered as a lawyer? <a href="../auth/register.php">Apply Now</a>
        </div>
        <div class="auth-switch">
            <a href="../index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</div>
<script>
function togglePass() {
    const f = document.getElementById('passwordField');
    const i = document.getElementById('passIcon');
    if (f.type === 'password') { f.type = 'text'; i.className = 'fas fa-eye-slash'; }
    else { f.type = 'password'; i.className = 'fas fa-eye'; }
}
function fillDemo(email, pass) {
    document.querySelector('[name="email"]').value = email;
    document.getElementById('passwordField').value = pass;
}
</script>
</body>
</html>
