<?php
session_start();
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../classes/Post.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
    $db = (new Database())->getConnection();
    $postModel = new Post($db);

    $postId = (int) $_POST['post_id'];
    $userId = $_SESSION['user_id'];

    // Check if post belongs to logged-in user
    $post = $postModel->getById($postId);

    if ($post && $post['user_id'] == $userId) {
        $postModel->delete($postId);
    }
}

header("Location: ../index.php");
exit;
