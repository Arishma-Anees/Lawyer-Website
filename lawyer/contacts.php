<?php
require_once '../includes/functions.php';
requireRole('lawyer');
$pageTitle = 'Contact Requests';
$uid = $_SESSION['user_id'];

// Update status
if (isset($_GET['status']) && isset($_GET['id'])) {
    $cid = intval($_GET['id']);
    $newStatus = $_GET['status'];
    if (in_array($newStatus, ['viewed','closed'])) {
        $conn->query("UPDATE contact_requests SET status='$newStatus' WHERE id=$cid AND lawyer_id=$uid");
    }
    header("Location: contacts.php"); exit();
}

$reply_success = '';
$reply_error = '';

// Handle direct in-app reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_id'])) {
    $req_id = intval($_POST['reply_id']);
    $reply_msg = trim($_POST['reply_message'] ?? '');
    
    // Get the client ID
    $check = $conn->query("SELECT client_id, client_name FROM contact_requests WHERE id = $req_id AND lawyer_id = $uid");
    if ($check && $check->num_rows > 0) {
        $req = $check->fetch_assoc();
        if ($req['client_id'] && !empty($reply_msg)) {
            $safeMsg = "Lawyer reply to your request: " . strip_tags($reply_msg);
            $replyLink = '?reply_to_req=' . $req_id;
            createNotification($req['client_id'], $safeMsg, $replyLink); // notification sent to client
            $conn->query("UPDATE contact_requests SET status='replied' WHERE id=$req_id AND lawyer_id=$uid");
            $reply_success = "Reply sent to " . sanitize($req['client_name']) . " successfully.";
        } else {
            $reply_error = "Cannot send in-app reply to guest users or empty messages.";
        }
    }
}

$contacts = $conn->query("SELECT * FROM contact_requests WHERE lawyer_id = $uid ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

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
            <li><a href="articles.php"><i class="fas fa-newspaper"></i> My Articles</a></li>
            <li><a href="article_form.php"><i class="fas fa-plus-circle"></i> Write Article</a></li>
            <li><a href="contacts.php" class="active"><i class="fas fa-envelope"></i> Contact Requests</a></li>
            <li class="menu-label">Other</li>
            <li><a href="../notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> View Site</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-main">
        <div class="dash-header">
            <h1 class="dash-title">Contact Requests</h1>
            <p class="dash-subtitle">View and manage consultation requests from clients.</p>
        </div>

        <?php if ($reply_success): ?><div class="alert alert-success"><?= $reply_success ?></div><?php endif; ?>
        <?php if ($reply_error): ?><div class="alert alert-error"><?= $reply_error ?></div><?php endif; ?>

        <?php if (empty($contacts)): ?>
            <div class="no-results">
                <i class="fas fa-envelope-open"></i>
                <h3>No contact requests yet</h3>
                <p>When clients contact you, their requests will appear here.</p>
            </div>
        <?php else: ?>
            <?php foreach ($contacts as $cr): ?>
            <div style="background:white;border:1px solid var(--border);border-radius:16px;padding:24px;margin-bottom:16px;<?= $cr['status'] === 'pending' ? 'border-left:4px solid var(--green);' : '' ?>">
                <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
                    <div>
                        <h3 style="font-size:1rem;font-weight:700;color:var(--dark);margin-bottom:4px;"><?= sanitize($cr['client_name']) ?></h3>
                        <div style="font-size:0.85rem;color:var(--text-muted);display:flex;gap:16px;flex-wrap:wrap;">
                            <span><i class="fas fa-envelope" style="color:var(--green);"></i> <?= sanitize($cr['client_email']) ?></span>
                            <?php if ($cr['client_phone']): ?>
                                <span><i class="fas fa-phone" style="color:var(--green);"></i> <?= sanitize($cr['client_phone']) ?></span>
                            <?php endif; ?>
                            <span><i class="fas fa-clock" style="color:var(--green);"></i> <?= timeAgo($cr['created_at']) ?></span>
                        </div>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <span class="badge badge-<?= $cr['status'] === 'pending' ? 'warning' : ($cr['status'] === 'replied' ? 'success' : 'gray') ?>">
                            <?= ucfirst($cr['status']) ?>
                        </span>
                        <?php if ($cr['case_type']): ?>
                            <span class="badge badge-blue"><?= sanitize($cr['case_type']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="background:var(--bg);border-radius:10px;padding:16px;font-size:0.875rem;color:#374151;line-height:1.7;margin-bottom:16px;">
                    <?= nl2br(sanitize($cr['message'])) ?>
                </div>

                <!-- Action Buttons -->
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
                    <?php if ($cr['status'] === 'pending'): ?>
                        <a href="?id=<?= $cr['id'] ?>&status=viewed" class="btn btn-sm btn-dark"><i class="fas fa-eye"></i> Mark Viewed</a>
                    <?php endif; ?>
                    <?php if ($cr['status'] !== 'replied' && $cr['client_id']): ?>
                        <button onclick="document.getElementById('reply-form-<?= $cr['id'] ?>').style.display='block';" class="btn btn-sm btn-green"><i class="fas fa-reply"></i> Send Reply</button>
                    <?php endif; ?>
                    <?php if ($cr['status'] !== 'closed'): ?>
                        <a href="?id=<?= $cr['id'] ?>&status=closed" class="btn btn-sm" style="background:#f3f4f6;color:#6b7280;"><i class="fas fa-times"></i> Close</a>
                    <?php endif; ?>
                </div>

                <!-- Hidden Reply Form -->
                <div id="reply-form-<?= $cr['id'] ?>" style="display:none;background:var(--green-pale);padding:16px;border-radius:10px;border:1px solid var(--border);">
                    <form method="POST">
                        <input type="hidden" name="reply_id" value="<?= $cr['id'] ?>">
                        <div class="form-group" style="margin-bottom:12px;">
                            <label class="form-label" style="font-size:0.8rem;">Reply to <?= sanitize($cr['client_name']) ?></label>
                            <textarea name="reply_message" class="form-control" rows="3" required placeholder="Type your response here. This will be sent as a notification to the client."></textarea>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <button type="submit" class="btn btn-sm btn-dark"><i class="fas fa-paper-plane"></i> Send</button>
                            <button type="button" class="btn btn-sm" onclick="document.getElementById('reply-form-<?= $cr['id'] ?>').style.display='none';" style="background:#fff;border:1px solid #d1d5db;color:#374151;">Cancel</button>
                        </div>
                    </form>
                </div>

            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</div>


