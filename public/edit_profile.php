<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = (new Database())->getConnection();
$userModel = new User($db);
$user = $userModel->getById($_SESSION['user_id']);
$title = "Edit Profile";
include "header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <form action="utils/update_profile.php" method="post" enctype="multipart/form-data">
                    <!-- Profile Picture -->
                    <div class="mb-3 position-relative">
                        <img src="uploads/profile_pics/<?= htmlspecialchars($user['profile_pic']); ?>"
                            id="profile-pic-preview"
                            class="rounded-circle mb-2"
                            width="120" height="120"
                            style="object-fit:cover;">
                        <input type="file" name="profile_pic" class="form-control mt-2">
                    </div>

                    <!-- Full Name -->
                    <div class="mb-3 position-relative">
                        <label>Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']); ?>">
                        <span class="edit-icon" style="position:absolute; right:10px; top:35px; cursor:pointer;">✏️</span>
                    </div>

                    <!-- Age -->
                    <div class="mb-3 position-relative">
                        <label>Age</label>
                        <input type="number" name="age" class="form-control" value="<?= htmlspecialchars($user['age']); ?>">
                        <span class="edit-icon" style="position:absolute; right:10px; top:35px; cursor:pointer;">✏️</span>
                    </div>

                    <!-- Email (readonly) -->
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']); ?>" readonly>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Profile</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Optional: Preview profile picture on change
    const fileInput = document.querySelector('input[name="profile_pic"]');
    const preview = document.getElementById('profile-pic-preview');

    fileInput.addEventListener('change', function(e) {
        const [file] = e.target.files;
        if (file) {
            preview.src = URL.createObjectURL(file);
        }
    });
</script>

<?php include "footer.php"; ?>