<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

$db = (new Database())->getConnection();

$post_id  = intval($_POST['post_id'] ?? 0);
$reaction = $_POST['reaction'] ?? '';
$user_id  = $_SESSION['user_id'];

if (!$post_id || !in_array($reaction, ['like', 'dislike'])) {
    echo json_encode(["success" => false, "message" => "Invalid post or reaction"]);
    exit;
}

// DEBUG: log POST data
// error_log("React POST: " . print_r($_POST,true));

// Insert reaction (multiple allowed)
$stmt = $db->prepare("INSERT INTO post_reactions (post_id, user_id, reaction) VALUES (?,?,?)");
$stmt->bind_param("iis", $post_id, $user_id, $reaction);

if (!$stmt->execute()) {
    echo json_encode(["success" => false, "message" => "DB Error: " . $stmt->error]);
    exit;
}

// Fetch updated counts
    $stmt = $db->prepare("SELECT 
    SUM(reaction='like') AS likes,
    SUM(reaction='dislike') AS dislikes
    FROM post_reactions WHERE post_id=?");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

echo json_encode([
    "success" => true,
    "likes" => (int)$result['likes'],
    "dislikes" => (int)$result['dislikes']
]);
