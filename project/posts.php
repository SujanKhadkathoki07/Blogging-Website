<?php

include 'components/connect.php';

session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}

include 'components/like_post.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>

    <!-- Font Awesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    <!-- Inline CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .posts-container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .heading {
            text-align: center;
            margin-bottom: 20px;
            font-size: 2em;
            color: #333;
        }

        .box-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .box {
            flex: 1 1 calc(33.33% - 20px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 400px;
            max-width: calc(33.33% - 20px);
            background: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            box-sizing: border-box;
        }

        .post-admin {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .post-admin i {
            font-size: 1.2em;
            margin-right: 10px;
            color: #555;
        }

        .post-admin div {
            color: #999;
            font-size: 0.9em;
        }

        .post-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .post-title {
            font-weight: bold;
            font-size: 1.2em;
            margin-bottom: 10px;
            color: #333;
        }

        .post-content {
            color: #555;
            font-size: 0.95em;
            line-height: 1.5;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            text-overflow: ellipsis;
            margin-bottom: 10px;
        }

        .inline-btn {
            display: inline-block;
            background: #007BFF;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            font-size: 0.9em;
            margin-bottom: 10px;
        }

        .post-cat {
            color: #555;
            font-size: 0.9em;
            text-decoration: none;
        }

        .post-cat i {
            margin-right: 5px;
        }

        .icons {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .icons a, .icons button {
            color: #555;
            text-decoration: none;
            font-size: 0.9em;
        }

        .icons button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1em;
        }
    </style>
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="posts-container">
    <h1 class="heading">Latest Posts</h1>

    <div class="box-container">
        <?php
        $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE status = ?");
        $select_posts->execute(['active']);
        if ($select_posts->rowCount() > 0) {
            while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {

                $post_id = $fetch_posts['id'];

                $count_post_comments = $conn->prepare("SELECT * FROM `comments` WHERE post_id = ?");
                $count_post_comments->execute([$post_id]);
                $total_post_comments = $count_post_comments->rowCount();

                $count_post_likes = $conn->prepare("SELECT * FROM `likes` WHERE post_id = ?");
                $count_post_likes->execute([$post_id]);
                $total_post_likes = $count_post_likes->rowCount();

                $confirm_likes = $conn->prepare("SELECT * FROM `likes` WHERE user_id = ? AND post_id = ?");
                $confirm_likes->execute([$user_id, $post_id]);
        ?>
        <form class="box" method="post">
            <input type="hidden" name="post_id" value="<?= $post_id; ?>">
            <input type="hidden" name="admin_id" value="<?= $fetch_posts['admin_id']; ?>">
            <div class="post-admin">
                <i class="fas fa-user"></i>
                <div>
                    <a href="author_posts.php?author=<?= $fetch_posts['name']; ?>" style="color: #007BFF; text-decoration: none; font-weight: bold;"><?= $fetch_posts['name']; ?></a>
                    <div><?= $fetch_posts['date']; ?></div>
                </div>
            </div>
            
            <?php if ($fetch_posts['image'] != '') { ?>
            <img src="uploaded_img/<?= $fetch_posts['image']; ?>" class="post-image" alt="">
            <?php } ?>

            <div class="post-title"><?= $fetch_posts['title']; ?></div>
            <div class="post-content"><?= $fetch_posts['content']; ?></div>
            <a href="view_post.php?post_id=<?= $post_id; ?>" class="inline-btn">Read More</a>
            <a href="category.php?category=<?= $fetch_posts['category']; ?>" class="post-cat"> 
                <i class="fas fa-tag"></i> <span><?= $fetch_posts['category']; ?></span>
            </a>
            <div class="icons">
                <a href="view_post.php?post_id=<?= $post_id; ?>"><i class="fas fa-comment"></i><span>(<?= $total_post_comments; ?>)</span></a>
                <button type="submit" name="like_post">
                    <i class="fas fa-heart" style="<?php if ($confirm_likes->rowCount() > 0) { echo 'color: var(--red);'; } ?>"></i>
                    <span>(<?= $total_post_likes; ?>)</span>
                </button>
            </div>
        </form>
        <?php
            }
        } else {
            echo '<p style="text-align: center; color: #999;">No posts added yet!</p>';
        }
        ?>
    </div>
</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
