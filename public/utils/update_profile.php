<?php
session_start();
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../classes/User.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$db = (new Database())->getConnection();
$userModel = new User($db);

$id = $_SESSION['user_id'];

// Update name
if (isset($_POST['field']) && $_POST['field'] === 'full_name') {
    $newName = trim($_POST['value']);
    $userModel->update($id, ['full_name' => $newName]);
    echo json_encode(['success' => true]);
    exit;
}

// Update profile picture
if (isset($_FILES['profile_pic'])) {
    $file = $_FILES['profile_pic'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newFileName = uniqid() . "." . $ext;
    $target = __DIR__ . "/../uploads/profile_pics/" . $newFileName;
    move_uploaded_file($file['tmp_name'], $target);
    $userModel->update($id, ['profile_pic' => $newFileName]);
    echo json_encode(['success' => true, 'profile_pic' => $newFileName]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Nothing to update']);
