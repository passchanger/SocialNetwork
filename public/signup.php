<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';

$db = (new Database())->getConnection();
$userModel = new User($db);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $age      = (int)($_POST['age'] ?? 0);

    $profilePic = "default.png";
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

$title = "Signup";
include "header.php"; // <- base layout
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h2 class="mb-3">Create Account</h2>
                <?php if ($errors): ?>
                    <div class="alert alert-danger"><?= implode("<br>", $errors); ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Signup</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>