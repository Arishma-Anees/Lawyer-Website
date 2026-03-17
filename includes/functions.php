<?php
require_once __DIR__ . '/db.php';

// ============================================================
// AUTH FUNCTIONS
// ============================================================

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function requireLogin($redirect = '../client/login.php') {
    if (!isLoggedIn()) {
        header("Location: $redirect");
        exit();
    }
}

function requireRole($role, $redirect = '../index.php') {
    requireLogin();
    if (!isRole($role)) {
        header("Location: $redirect");
        exit();
    }
}

// ============================================================
// USER FUNCTIONS
// ============================================================

function getUserById($id) {
    global $conn;
    $id = intval($id);
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return getUserById($_SESSION['user_id']);
}

function getUnreadNotificationCount() {
    if (!isLoggedIn()) return 0;
    global $conn;
    $uid = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row['cnt'] ?? 0;
}

function getNotifications($limit = 10) {
    if (!isLoggedIn()) return [];
    global $conn;
    $uid = $_SESSION['user_id'];
    $limit = intval($limit);
    $stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT $limit");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function createNotification($user_id, $message, $link = null) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, link) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $message, $link);
    return $stmt->execute();
}

// ============================================================
// LAWYER FUNCTIONS
// ============================================================

function getLawyerDetails($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT ld.*, u.name, u.email, u.phone, u.city, u.profile_picture 
                            FROM lawyer_details ld 
                            JOIN users u ON ld.user_id = u.id 
                            WHERE ld.user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getApprovedLawyers($limit = 20, $city = '', $specialization = '') {
    global $conn;
    $where = "WHERE ld.is_approved = 1 AND u.is_active = 1";
    $params = [];
    $types = "";

    if (!empty($city)) {
        $where .= " AND u.city LIKE ?";
        $params[] = "%$city%";
        $types .= "s";
    }
    if (!empty($specialization)) {
        $where .= " AND ld.specialization LIKE ?";
        $params[] = "%$specialization%";
        $types .= "s";
    }

    $limit = intval($limit);
    $sql = "SELECT u.id, u.name, u.email, u.city, u.profile_picture, u.phone,
                   ld.specialization, ld.bio, ld.experience_years, ld.fee_per_hour, ld.available
            FROM users u 
            JOIN lawyer_details ld ON u.id = ld.user_id 
            $where 
            ORDER BY ld.experience_years DESC 
            LIMIT $limit";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// ============================================================
// ARTICLE FUNCTIONS
// ============================================================

function getArticles($limit = 12, $category = '') {
    global $conn;
    $where = "WHERE a.is_published = 1";
    $params = [];
    $types = "";

    if (!empty($category)) {
        $where .= " AND a.category = ?";
        $params[] = $category;
        $types .= "s";
    }

    $limit = intval($limit);
    $sql = "SELECT a.*, u.name as author_name, u.profile_picture as author_pic 
            FROM articles a 
            JOIN users u ON a.author_id = u.id 
            $where 
            ORDER BY a.created_at DESC 
            LIMIT $limit";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getArticleById($id) {
    global $conn;
    $id = intval($id);
    $stmt = $conn->prepare("SELECT a.*, u.name as author_name, u.profile_picture as author_pic, u.city as author_city,
                                   ld.specialization as author_specialization
                            FROM articles a 
                            JOIN users u ON a.author_id = u.id 
                            LEFT JOIN lawyer_details ld ON u.id = ld.user_id
                            WHERE a.id = ? AND a.is_published = 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    if ($result) {
        // Increment views
        $conn->query("UPDATE articles SET views = views + 1 WHERE id = $id");
    }
    return $result;
}

// ============================================================
// SEARCH FUNCTION
// ============================================================

function searchSite($query) {
    global $conn;
    $q = "%" . $conn->real_escape_string($query) . "%";
    $results = ['lawyers' => [], 'articles' => []];

    $stmt = $conn->prepare("SELECT u.id, u.name, u.city, ld.specialization, ld.bio 
                            FROM users u JOIN lawyer_details ld ON u.id = ld.user_id 
                            WHERE ld.is_approved = 1 AND (u.name LIKE ? OR ld.specialization LIKE ? OR u.city LIKE ?) 
                            LIMIT 5");
    $stmt->bind_param("sss", $q, $q, $q);
    $stmt->execute();
    $results['lawyers'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $stmt2 = $conn->prepare("SELECT a.id, a.title, a.category, a.created_at, u.name as author_name 
                             FROM articles a JOIN users u ON a.author_id = u.id 
                             WHERE a.is_published = 1 AND (a.title LIKE ? OR a.content LIKE ? OR a.category LIKE ?) 
                             LIMIT 5");
    $stmt2->bind_param("sss", $q, $q, $q);
    $stmt2->execute();
    $results['articles'] = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

    return $results;
}

// ============================================================
// UTILITY FUNCTIONS
// ============================================================

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return "Just now";
    if ($diff < 3600) return floor($diff / 60) . " min ago";
    if ($diff < 86400) return floor($diff / 3600) . " hrs ago";
    if ($diff < 604800) return floor($diff / 86400) . " days ago";
    return date('d M Y', $time);
}

function getLawyersCount() {
    global $conn;
    $res = $conn->query("SELECT COUNT(*) as c FROM users u JOIN lawyer_details d ON u.id = d.user_id WHERE u.role = 'lawyer' AND u.is_active = 1 AND d.is_approved = 1");
    return $res->fetch_assoc()['c'];
}

function isBookmarked($type, $item_id, $user_id = null) {
    global $conn;
    if (!$user_id) {
        if (!isLoggedIn()) return false;
        $user_id = $_SESSION['user_id'];
    }
    $stmt = $conn->prepare("SELECT id FROM bookmarks WHERE user_id = ? AND type = ? AND item_id = ?");
    $stmt->bind_param("isi", $user_id, $type, $item_id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

function getCrimeRatesByCity() {
    global $conn;
    $result = $conn->query("SELECT * FROM crime_rates ORDER BY city, crime_type");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[$row['city']][] = $row;
    }
    return $data;
}

function getAvailableSpecializations() {
    return [
        'Criminal Law',
        'Family Law',
        'Corporate & Business Law',
        'Property & Real Estate Law',
        'Civil Rights Law',
        'Tax Law',
        'Immigration Law',
        'Intellectual Property',
        'Cyber Crime Law',
        'Labor & Employment Law',
        'Constitutional Law',
        'Banking & Finance Law',
    ];
}
