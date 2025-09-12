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
<style>
    /* Profile Picture Hover Effect */
    .profile-pic-wrapper {
        position: relative;
        display: inline-block;
    }

    .profile-pic-wrapper:hover .edit-icon-pic {
        display: inline-block !important;
    }

    .profile-name-container:hover .edit-icon-name {
        display: inline-block !important;
    }

    .profile-pic {
        border: 3px solid #f8f9fa;
        transition: transform 0.2s ease-in-out;
    }

    .profile-pic:hover {
        transform: scale(1.05);
    }

    /* Card Improvements */
    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }

    .card-body {
        padding: 1.2rem;
    }

    /* Post form */
    textarea.form-control {
        border-radius: 10px;
        border: 1px solid #ddd;
        resize: none;
    }

    textarea.form-control:focus {
        box-shadow: 0 0 5px rgba(13, 110, 253, 0.5);
    }

    /* Reaction Buttons */
    .react-btn {
        border-radius: 20px;
        transition: all 0.2s;
    }

    .react-btn:hover {
        transform: scale(1.05);
    }

    /* Post Image */
    .post-img {
        border-radius: 12px;
        max-height: 250px;
        object-fit: cover;
    }

    /* Background */
    body {
        background-color: #f5f7fa;
    }
</style>

<div class="row justify-content-center px-2">
    <!-- Profile Sidebar -->
    <div class="col-lg-3 col-md-4 col-sm-12 mt-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <!-- Profile Picture -->
                <!-- Profile Picture -->
                <div class="profile-pic-wrapper position-relative text-center mb-3">
                    <img src="uploads/profile_pics/<?= htmlspecialchars($user['profile_pic']); ?>"
                        class="rounded-circle profile-pic"
                        width="120" height="120" style="object-fit:cover;">
                    <span class="edit-icon-pic position-absolute bottom-0 end-0 bg-white border rounded-circle px-2 py-1 shadow-sm" style="display:none;">✏️</span>
                </div>

                <!-- Name -->
                <div class="profile-name-container position-relative text-center">
                    <h4 class="mb-1 d-inline-block">
                        <span class="name-text"><?= htmlspecialchars($user['full_name']); ?></span>
                        <span class="edit-icon-name" style="display:none; cursor:pointer;">✏️</span>
                    </h4>
                </div>

                <p class="text-muted mb-1"><?= htmlspecialchars($user['email']); ?></p>
                <p><span class="badge bg-secondary">Age: <?= $user['age']; ?></span>
                    <span class="edit-icon-name" style="display:none; cursor:pointer;">✏️</span>
                </p>

                <div class="d-grid gap-2 mt-3">
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">🚪 Logout</a>
                    <a href="#" class="btn btn-outline-success btn-sm">🔗 Share Profile</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Feed -->
    <div class="col-lg-6 col-md-8 col-sm-12 mt-3">
        <!-- New Post Form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form action="utils/add_post.php" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <textarea name="description" class="form-control" placeholder="What's on your mind?" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button class="btn btn-primary">➕ Add</button>
                </form>
            </div>
        </div>

        <!-- Feed Posts -->
        <?php foreach ($posts as $p): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <img src="uploads/profile_pics/<?= htmlspecialchars($p['profile_pic']); ?>"
                            class="rounded-circle me-2" width="40" height="40">
                        <div>
                            <strong><?= htmlspecialchars($p['full_name']); ?></strong><br>
                            <small class="text-muted">Posted on - <?= date("d M Y", strtotime($p['created_at'])); ?></small>
                        </div>
                    </div>

                    <p><?= nl2br(htmlspecialchars($p['description'])); ?></p>
                    <?php if ($p['image']): ?>
                        <img src="uploads/posts/<?= htmlspecialchars($p['image']); ?>" class="img-fluid post-img mb-2 w-100 ">
                    <?php endif; ?>

                    <!-- Like / Dislike -->
                    <div class="d-flex gap-2 mb-2">
                        <button style="border: none;" type="button" class="btn btn-sm btn-outline-primary react-btn"
                            data-id="<?= $p['id']; ?>" data-reaction="like">
                            👍 Like (<span id="likes-<?= $p['id']; ?>"><?= $p['likes']; ?></span>)
                        </button>
                        <button style="border: none;" type="button" class="btn btn-sm btn-outline-dark react-btn"
                            data-id="<?= $p['id']; ?>" data-reaction="dislike">
                            👎 Dislike (<span id="dislikes-<?= $p['id']; ?>"><?= $p['dislikes']; ?></span>)
                        </button>
                        <!-- Delete button -->
                        <?php if ($p['user_id'] == $_SESSION['user_id']): ?>
                            <form action="utils/delete_post.php" method="post" onsubmit="return confirm('Delete this post?');" class="ms-auto">
                                <input type="hidden" name="post_id" value="<?= $p['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger ms-auto">🗑 Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>


                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).on("click", ".react-btn", function() {
        let post_id = $(this).data("id");
        let reaction = $(this).data("reaction");

        console.log("Clicked:", post_id, reaction); // Debug

        $.post("utils/react.php", {
            post_id,
            reaction
        }, function(res) {
            console.log("Response:", res); // Debug
            try {
                let data = (typeof res === "string") ? JSON.parse(res) : res;
                if (data.success) {
                    $("#likes-" + post_id).text(data.likes);
                    $("#dislikes-" + post_id).text(data.dislikes);
                } else {
                    alert(data.message || "Error updating reaction");
                }
            } catch (e) {
                console.error("Invalid JSON:", res);
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Hover effects for icons
        $(".profile-name").hover(
            function() {
                $(this).find(".edit-icon-name").show();
            },
            function() {
                $(this).find(".edit-icon-name").hide();
            }
        );
        $(".profile-pic-wrapper").hover(
            function() {
                $(this).find(".edit-icon-pic").show();
            },
            function() {
                $(this).find(".edit-icon-pic").hide();
            }
        );

        // Edit Name
        $(".edit-icon-name").on("click", function() {
            const nameElem = $(".name-text");
            const currentName = nameElem.text().trim();

            // Replace only the text with an input field
            nameElem.html('<input type="text" class="form-control form-control-sm name-input" value="' + currentName + '">');
            $(".name-input").focus();

            $(".name-input").on("blur", function() {
                const newName = $(this).val().trim();

                // Send update via AJAX
                $.post("utils/update_profile.php", {
                    field: 'full_name',
                    value: newName
                }, function(res) {
                    try {
                        const data = JSON.parse(res);
                        if (data.success) {
                            // Update the name text only
                            $(".name-text").text(newName);
                        } else {
                            alert(data.message || "Failed to update name");
                            $(".name-text").text(currentName); // revert on error
                        }
                    } catch (e) {
                        console.error("Invalid response:", res);
                        $(".name-text").text(currentName);
                    }
                });
            });
        });

        // Edit Profile Picture
        $(".edit-icon-pic").on("click", function() {
            const fileInput = $('<input type="file" accept="image/*" style="display:none;" name="profile_pic">');
            $("body").append(fileInput);
            fileInput.click();

            fileInput.on("change", function() {
                const file = this.files[0];
                const formData = new FormData();
                formData.append('profile_pic', file);

                $.ajax({
                    url: "utils/update_profile.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        const data = JSON.parse(res);
                        if (data.success) {
                            $(".profile-pic").attr("src", "uploads/profile_pics/" + data.profile_pic + "?t=" + new Date().getTime());
                        } else {
                            alert(data.message || "Failed to update profile picture");
                        }
                    }
                });
            });
        });
    });
</script>




<?php include "footer.php"; ?>