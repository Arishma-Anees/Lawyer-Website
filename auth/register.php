<?php
require_once '../includes/functions.php';

if (isLoggedIn()) { header("Location: ../index.php"); exit(); }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $role     = $_POST['role'] ?? 'client';
    $city     = trim($_POST['city'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['client', 'lawyer'])) {
        $error = 'Invalid role selected.';
    } else {
        // Check if email already exists
        $chk = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $chk->bind_param("s", $email);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $error = 'This email address is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, role, city, phone) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $email, $hash, $role, $city, $phone);

            if ($stmt->execute()) {
                $new_id = $conn->insert_id;

                if ($role === 'lawyer') {
                    $spec = trim($_POST['specialization'] ?? '');
                    $bio  = trim($_POST['bio'] ?? '');
                    $bar  = trim($_POST['bar_number'] ?? '');
                    $exp  = intval($_POST['experience'] ?? 0);

                    $ld = $conn->prepare("INSERT INTO lawyer_details (user_id, specialization, bio, bar_council_number, experience_years, city) VALUES (?, ?, ?, ?, ?, ?)");
                    $ld->bind_param("issssi", $new_id, $spec, $bio, $bar, $exp, $city);
                    $ld->execute();

                    // Notify admin
                    $admin = $conn->query("SELECT id FROM users WHERE role='admin' LIMIT 1")->fetch_assoc();
                    if ($admin) {
                        createNotification($admin['id'], "New lawyer registration: $name is awaiting approval.", '../admin/lawyers.php');
                    }

                    $success = 'Your lawyer account has been created! It is pending admin approval. You will be able to login once approved.';
                } else {
                    $success = 'Account created successfully! You can now <a href="login.php">login here</a>.';
                }
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | LegalPK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .auth-box { max-width: 560px; }
        .role-selector { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
        .role-card { border: 2px solid #e5e7eb; border-radius: 10px; padding: 16px; cursor: pointer; transition: all 0.3s; text-align: center; }
        .role-card:hover { border-color: #93C572; }
        .role-card input[type="radio"] { display: none; }
        .role-card.selected { border-color: #93C572; background: #eef7e7; }
        .role-card .role-icon { font-size: 1.8rem; margin-bottom: 8px; }
        .role-card .role-name { font-weight: 700; color: #1e1e1e; font-size: 0.9rem; }
        .role-card .role-desc { font-size: 0.75rem; color: #6b7280; margin-top: 4px; }
        .lawyer-fields { display: none; border: 1px solid #d4edba; border-radius: 10px; padding: 20px; background: #f8fdf5; margin-bottom: 16px; }
        .lawyer-fields.show { display: block; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media(max-width:480px) { .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="auth-page">
    <div class="auth-box">
        <div class="auth-logo">
            <div class="logo-icon"><i class="fas fa-balance-scale"></i></div>
            <h2>Create Account</h2>
            <p>Join Pakistan's legal community</p>
        </div>

        <div class="auth-tabs">
            <a href="login.php" class="auth-tab">Login</a>
            <a href="register.php" class="auth-tab active">Register</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" action="" id="regForm">
            <!-- Role Selector -->
            <p style="font-size:0.85rem;font-weight:600;color:#374151;margin-bottom:10px;">I am registering as:</p>
            <div class="role-selector">
                <label class="role-card selected" id="card-client">
                    <input type="radio" name="role" value="client" checked onchange="switchRole('client')">
                    <div class="role-icon">👤</div>
                    <div class="role-name">Client</div>
                    <div class="role-desc">Find lawyers & legal advice</div>
                </label>
                <label class="role-card" id="card-lawyer">
                    <input type="radio" name="role" value="lawyer" onchange="switchRole('lawyer')">
                    <div class="role-icon">⚖️</div>
                    <div class="role-name">Lawyer</div>
                    <div class="role-desc">Get listed & find clients</div>
                </label>
            </div>

            <!-- Basic Fields -->
            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" placeholder="Muhammad Ali Khan" value="<?= sanitize($_POST['name'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="03001234567" value="<?= sanitize($_POST['phone'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">City</label>
                <select name="city" class="form-control">
                    <option value="">Select City</option>
                    <?php foreach (['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta','Multan','Faisalabad','Sialkot','Hyderabad'] as $c): ?>
                        <option value="<?= $c ?>" <?= ($_POST['city'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password *</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                </div>
            </div>

            <!-- Lawyer-only Fields -->
            <div class="lawyer-fields" id="lawyerFields">
                <p style="font-size:0.875rem;font-weight:700;color:#4e7a33;margin-bottom:16px;"><i class="fas fa-briefcase"></i> Lawyer Professional Details</p>
                <div class="alert alert-warning" style="font-size:0.8rem;padding:10px 14px;">
                    <i class="fas fa-info-circle"></i> Your account will require <strong>admin approval</strong> before you can login.
                </div>
                <div class="form-group">
                    <label class="form-label">Specialization *</label>
                    <select name="specialization" class="form-control">
                        <option value="">Select Specialization</option>
                        <?php foreach (getAvailableSpecializations() as $s): ?>
                            <option value="<?= $s ?>" <?= ($_POST['specialization'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Bar Council Number</label>
                        <input type="text" name="bar_number" class="form-control" placeholder="e.g. KHI-2010-1234" value="<?= sanitize($_POST['bar_number'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Years of Experience</label>
                        <input type="number" name="experience" class="form-control" placeholder="e.g. 10" min="0" max="60" value="<?= sanitize($_POST['experience'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Bio / About</label>
                    <textarea name="bio" class="form-control" rows="3" placeholder="Brief description of your expertise..."><?= sanitize($_POST['bio'] ?? '') ?></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-green btn-full" style="margin-top:8px;">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        <?php endif; ?>

        <div class="auth-switch">
            Already have an account? <a href="login.php">Login here</a>
        </div>
        <div class="auth-switch" style="margin-top:8px;">
            <a href="../index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</div>
<script>
function switchRole(role) {
    document.getElementById('card-client').classList.toggle('selected', role === 'client');
    document.getElementById('card-lawyer').classList.toggle('selected', role === 'lawyer');
    document.getElementById('lawyerFields').classList.toggle('show', role === 'lawyer');
}
</script>
</body>
</html>
