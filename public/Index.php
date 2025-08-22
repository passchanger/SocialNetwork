<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Post.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = (new Database())->getConnection();
$userModel = new User($db);
$postModel = new Post($db);

$user  = $userModel->getById($_SESSION['user_id']);
$posts = $postModel->listAll();

$title = "Home";
include "header.php";
?>

<div class="row">
    <!-- Left Sidebar (Profile) -->
    <div class="col-md-3">
        <div class="card text-center shadow-sm mb-3">
            <div class="card-body">
                <img src="../uploads/profile_pics/<?= htmlspecialchars($user['profile_pic']); ?>"
                    class="rounded-circle mb-3"
                    width="120" height="120"
                    style="object-fit:cover;">
                <h4><?= htmlspecialchars($user['fullname']); ?></h4>
                <p class="text-muted mb-1"><?= htmlspecialchars($user['email']); ?></p>
                <p><span class="badge bg-secondary">Age: <?= $user['age']; ?></span></p>

                <div class="d-grid gap-2">
                    <a href="edit_profile.php" class="btn btn-outline-primary btn-sm">✏️ Edit Profile</a>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">🚪 Logout</a>
                    <a href="#" class="btn btn-outline-success btn-sm">🔗 Share Profile</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Feed -->
    <div class="col-md-9">
        <!-- New Post Form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form action="utils/add_post.php" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <textarea name="description" class="form-control" placeholder="What's on your mind?" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button class="btn btn-primary">Post</button>
                </form>
            </div>
        </div>

        <!-- Feed Posts -->
        <?php foreach ($posts as $p): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <img src="../uploads/profile_pics/<?= htmlspecialchars($p['profile_pic']); ?>"
                            class="rounded-circle me-2" width="40" height="40">
                        <div>
                            <strong><?= htmlspecialchars($p['fullname']); ?></strong><br>
                            <small class="text-muted"><?= date("d M Y", strtotime($p['created_at'])); ?></small>
                        </div>
                    </div>
                    <p><?= nl2br(htmlspecialchars($p['description'])); ?></p>
                    <?php if ($p['image']): ?>
                        <img src="../uploads/posts/<?= htmlspecialchars($p['image']); ?>" class="img-fluid rounded mb-2">
                    <?php endif; ?>

                    <!-- Like / Dislike -->
                    <div>
                        <button class="btn btn-sm btn-outline-success react-btn"
                            data-id="<?= $p['id']; ?>" data-reaction="like">
                            👍 Like (<span id="likes-<?= $p['id']; ?>"><?= $p['likes']; ?></span>)
                        </button>
                        <button class="btn btn-sm btn-outline-danger react-btn"
                            data-id="<?= $p['id']; ?>" data-reaction="dislike">
                            👎 Dislike (<span id="dislikes-<?= $p['id']; ?>"><?= $p['dislikes']; ?></span>)
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).on("click", ".react-btn", function(e) {
        e.preventDefault();
        let postId = $(this).data("id");
        let reaction = $(this).data("reaction");

        $.post("utils/react.php", {
            post_id: postId,
            reaction: reaction
        }, function(res) {
            if (res.error) {
                alert(res.error);
            } else {
                $("#likes-" + postId).text(res.likes);
                $("#dislikes-" + postId).text(res.dislikes);
            }
        }, "json");
    });
</script>

<?php include "footer.php"; ?>