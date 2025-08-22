<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Login required"]);
    exit;
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../classes/Post.php';

$db = (new Database())->getConnection();
$postModel = new Post($db);

$postId = (int)($_POST['post_id'] ?? 0);
$reaction = $_POST['reaction'] ?? 'like';

$result = $postModel->react($_SESSION['user_id'], $postId, $reaction);
echo json_encode($result);
