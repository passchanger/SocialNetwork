<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../classes/Post.php';

$db = (new Database())->getConnection();
$postModel = new Post($db);

$desc = $_POST['description'] ?? '';
$image = null;

if (!empty($_FILES['image']['name'])) {
    $target = __DIR__ . '/../../public/uploads/posts/';
    if (!is_dir($target)) mkdir($target, 0777, true);
    $file = time() . "_" . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $target . $file);
    $image = $file;
}

$postModel->add($_SESSION['user_id'], $desc, $image);
header("Location: ../index.php");
exit;
