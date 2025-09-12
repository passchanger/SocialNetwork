<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';

$db = (new Database())->getConnection();
$userModel = new User($db);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname   = $_POST['fullname'] ?? '';
    $email      = $_POST['email'] ?? '';
    $password   = $_POST['password'] ?? '';
    $rePassword = $_POST['re_password'] ?? '';
    $age        = (int)($_POST['age'] ?? 0);

    $errors = [];

    // --- Password confirmation ---
    if ($password !== $rePassword) {
        $errors[] = "Passwords do not match";
    }

    // --- Profile Picture Upload ---
    $profilePic = "default.png";
    if (!empty($_FILES['profile_pic']['name'])) {
        $uploadDir = __DIR__ . "/../public/uploads/profile_pics/";
        $fileName  = time() . "_" . basename($_FILES['profile_pic']['name']);
        $target    = $uploadDir . $fileName;

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "gif"];

        if (!in_array($ext, $allowed)) {
            $errors[] = "Only JPG, PNG, GIF allowed";
        } elseif ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
            $errors[] = "File size must be under 2MB";
        } elseif (!move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {
            $errors[] = "Failed to upload profile picture";
        } else {
            $profilePic = $fileName; // ✅ Save uploaded file
        }
    }

    // --- Register User ---
    if (empty($errors)) {
        if ($userModel->emailExists($email)) {
            $errors[] = "Email already registered";
        } else {
            if ($userModel->signup($fullname, $email, $password, $age, $profilePic)) {
                $_SESSION['flash_success'] = "Signup successful. Please login.";
                header("Location: login.php");
                exit;
            } else {
                $errors[] = "Signup failed. Try again.";
            }
        }
    }
}


$title = "Signup";
include "header.php";
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h2 class="mb-3">Create Account</h2>
                <?php if ($errors): ?>
                    <div class="alert alert-danger"><?= implode("<br>", $errors); ?></div>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data"> <!-- ✅ file upload enabled -->
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Re-Password</label>
                            <input type="password" name="re_password" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Upload Profile Picture</label>
                        <input type="file" name="profile_pic" class="form-control" accept="image/*" required>
                    </div>
                    <button class="btn btn-primary w-100">Signup</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>