<?php
require_once 'includes/functions.php';
requireLogin();
$pageTitle = 'Notifications';
$uid = $_SESSION['user_id'];

// Mark as read
if (isset($_GET['read'])) {
    $nid = intval($_GET['read']);
    $conn->query("UPDATE notifications SET is_read = 1 WHERE id = $nid AND user_id = $uid");
    $link = $conn->query("SELECT link FROM notifications WHERE id = $nid")->fetch_assoc();
    
    if ($link && !empty($link['link']) && $link['link'] !== '#') { 
        header("Location: " . $link['link']); 
        exit(); 
    }
    header("Location: notifications.php"); 
    exit();
}

// Mark all read
if (isset($_GET['mark_all'])) {
    $conn->query("UPDATE notifications SET is_read = 1 WHERE user_id = $uid");
    header("Location: notifications.php"); exit();
}

// Client Reply to Lawyer Logic
$reply_success = '';
$reply_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['client_reply_id'])) {
    $req_id = intval($_POST['client_reply_id']);
    $reply_msg = trim($_POST['reply_message'] ?? '');
    
    $check = $conn->query("SELECT lawyer_id, client_name, (SELECT name FROM users WHERE id = lawyer_id) as lawyer_name FROM contact_requests WHERE id = $req_id AND client_id = $uid");
    if ($check && $check->num_rows > 0) {
        $req = $check->fetch_assoc();
        if (!empty($reply_msg)) {
            $safeMsg = "Client " . sanitize($req['client_name']) . " replied: " . strip_tags($reply_msg);
            createNotification($req['lawyer_id'], $safeMsg, 'contacts.php');
            $conn->query("UPDATE contact_requests SET status='pending' WHERE id=$req_id");
            $reply_success = "Your reply to " . sanitize($req['lawyer_name']) . " has been sent.";
        } else {
            $reply_error = "Message cannot be empty.";
        }
    }
}

$stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50");
$stmt->bind_param("i", $uid);
$stmt->execute();
$notifs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<div class="page-hero">
    <h1>Notifications</h1>
    <p>Stay updated with latest activities on your account.</p>
</div>

<section class="section">
    <div class="container" style="max-width:700px;">
        <?php if ($reply_success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $reply_success ?></div><?php endif; ?>
        <?php if ($reply_error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $reply_error ?></div><?php endif; ?>

        <?php 
        // Show reply form if ?reply_to_req=XX is present
        if (isset($_GET['reply_to_req'])): 
            $reply_to = intval($_GET['reply_to_req']);
            $checkLawyer = $conn->query("SELECT (SELECT name FROM users WHERE id = lawyer_id) as lname FROM contact_requests WHERE id = $reply_to AND client_id = $uid");
            if ($checkLawyer && $checkLawyer->num_rows > 0):
                $lname = $checkLawyer->fetch_assoc()['lname'];
        ?>
            <div style="background:var(--green-pale);border:1px solid var(--border);border-radius:12px;padding:24px;margin-bottom:24px;">
                <h3 style="margin-bottom:12px;color:var(--dark);font-size:1.1rem;">Reply to <?= sanitize($lname) ?></h3>
                <form method="POST" action="notifications.php">
                    <input type="hidden" name="client_reply_id" value="<?= $reply_to ?>">
                    <textarea name="reply_message" class="form-control" rows="4" required placeholder="Type your response to the lawyer here..."></textarea>
                    <div style="margin-top:12px;display:flex;gap:8px;">
                        <button type="submit" class="btn btn-green"><i class="fas fa-paper-plane"></i> Send Reply</button>
                        <a href="notifications.php" class="btn btn-dark" style="color:#fff;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        <?php 
            endif;
        endif; 
        ?>

        <?php if (!empty($notifs)): ?>
            <div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
                <a href="?mark_all=1" class="btn btn-sm btn-dark"><i class="fas fa-check-double"></i> Mark All Read</a>
            </div>
            <?php foreach ($notifs as $n): ?>
            <a href="?read=<?= $n['id'] ?>" style="text-decoration:none;display:flex;align-items:start;gap:14px;padding:18px;background:<?= $n['is_read'] ? '#fff' : 'var(--green-pale)' ?>;border:1px solid var(--border);border-radius:12px;margin-bottom:10px;transition:all 0.3s;<?= !$n['is_read'] ? 'border-left:4px solid var(--green);' : '' ?>" onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.05)'" onmouseout="this.style.boxShadow=''">
                <div style="width:40px;height:40px;background:<?= $n['is_read'] ? '#f3f4f6' : 'rgba(147,197,114,0.2)' ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;color:<?= $n['is_read'] ? 'var(--text-muted)' : 'var(--green-dark)' ?>;flex-shrink:0;">
                    <i class="fas fa-bell"></i>
                </div>
                <div style="flex:1;">
                    <p style="font-size:0.875rem;color:var(--dark);margin-bottom:4px;"><?= sanitize($n['message']) ?></p>
                    <span style="font-size:0.75rem;color:var(--text-muted);"><?= timeAgo($n['created_at']) ?></span>
                </div>
                <?php if (!$n['is_read']): ?>
                    <span style="width:8px;height:8px;background:var(--green);border-radius:50%;flex-shrink:0;margin-top:8px;"></span>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-bell-slash"></i>
                <h3>No notifications</h3>
                <p>You're all caught up!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
