<?php
require_once '../includes/functions.php';
requireRole('lawyer');
$pageTitle = 'My Achievements';
$uid = $_SESSION['user_id'];
$success = '';
$error = '';

// Add Achievement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $year = trim($_POST['year'] ?? '');

    if (empty($title) || empty($year)) {
        $error = 'Title and Year are required.';
    } else {
        $stmt = $conn->prepare("INSERT INTO lawyer_achievements (lawyer_id, title, description, year) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $uid, $title, $desc, $year);
        if ($stmt->execute()) {
            $success = 'Achievement added successfully!';
        } else {
            $error = 'Failed to add achievement.';
        }
    }
}

// Delete Achievement
if (isset($_GET['delete'])) {
    $did = intval($_GET['delete']);
    $conn->query("DELETE FROM lawyer_achievements WHERE id = $did AND lawyer_id = $uid");
    header("Location: achievements.php"); exit();
}

$achievements = $conn->query("SELECT * FROM lawyer_achievements WHERE lawyer_id = $uid ORDER BY year DESC, created_at DESC")->fetch_all(MYSQLI_ASSOC);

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
            <li><a href="profile.php"><i class="fas fa-user-edit"></i> My Profile</a></li>
            <li><a href="achievements.php" class="active"><i class="fas fa-trophy"></i> Achievements</a></li>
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
            <h1 class="dash-title">My Achievements</h1>
            <p class="dash-subtitle">Highlight your awards, big case wins, and professional milestones.</p>
        </div>

        <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>

        <!-- Add New Achievement Form -->
        <div style="background:white;border:1px solid var(--border);border-radius:16px;padding:24px;margin-bottom:24px;">
            <h3 style="font-size:1.1rem;margin-bottom:16px;"><i class="fas fa-plus-circle" style="color:var(--green);"></i> Add New Milestone</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div style="display:grid;grid-template-columns:3fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Title/Award Name *</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Best Corporate Lawyer" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Year *</label>
                        <input type="number" name="year" class="form-control" min="1950" max="<?= date('Y') ?>" value="<?= date('Y') ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Short Description (Optional)</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Briefly describe the context..."></textarea>
                </div>
                <button type="submit" class="btn btn-green"><i class="fas fa-save"></i> Save Achievement</button>
            </form>
        </div>

        <!-- List Achievements -->
        <div class="table-card">
            <div class="table-card-header">
                <h3 class="table-card-title">Your Milestones</h3>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Year</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th style="width:100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($achievements)): ?>
                            <tr><td colspan="4" style="text-align:center;">No achievements added yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($achievements as $a): ?>
                                <tr>
                                    <td style="font-weight:700;color:var(--green-dark);"><?= sanitize($a['year']) ?></td>
                                    <td style="font-weight:600;"><?= sanitize($a['title']) ?></td>
                                    <td><?= sanitize($a['description']) ?></td>
                                    <td>
                                        <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this achievement?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
