<?php
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to bookmark.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$type = $_POST['type'] ?? '';
$item_id = intval($_POST['item_id'] ?? 0);

if (!in_array($type, ['article', 'lawyer']) || $item_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters.']);
    exit();
}

// Check if already bookmarked
$check = $conn->prepare("SELECT id FROM bookmarks WHERE user_id = ? AND type = ? AND item_id = ?");
$check->bind_param("isi", $user_id, $type, $item_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    // Remove bookmark
    $del = $conn->prepare("DELETE FROM bookmarks WHERE user_id = ? AND type = ? AND item_id = ?");
    $del->bind_param("isi", $user_id, $type, $item_id);
    $del->execute();
    echo json_encode(['success' => true, 'action' => 'removed', 'message' => 'Bookmark removed.']);
} else {
    // Add bookmark
    $add = $conn->prepare("INSERT INTO bookmarks (user_id, type, item_id) VALUES (?, ?, ?)");
    $add->bind_param("isi", $user_id, $type, $item_id);
    $add->execute();
    echo json_encode(['success' => true, 'action' => 'added', 'message' => 'Bookmarked successfully.']);
}
?>
