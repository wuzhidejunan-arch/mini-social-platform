<?php
    session_start();

    // 防止非法入侵
    if(!isset($_SESSION['id'])){
        header("Location: ../auth/index.php?error=illegal_access");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link rel="stylesheet" href="../css/model.css">
    <link rel="stylesheet" href="../css/homepage.css">
</head>
<body>
    <nav>
        <a href="../auth/logout.php">LOG OUT</a>
        <a href="profile.php?user_id=<?=$_SESSION['id']?>">My Profile</a>
        <a href="friend/friend.php">Friend List</a>
    </nav>

    <form class="search-form">
        <select name="type">
            <option value="user">User</option>
            <option value="post">Post</option>
        </select>
        <input type="text" name="keyword" placeholder="Search..." required>
        <button type="submit">Search</button>
    </form>

    <h1>Welcome! <?=htmlspecialchars($_SESSION['username'],ENT_QUOTES,'UTF-8')?></h1>
    <img src="<?=$_SESSION['avatar']?>" alt="User's avatar">

    <h2>New Post</h2>
    <div class="new-post">
        <form class="post-form">
            <label>
                Title :
                <input type="text" name="title" required>
            </label>
            <label>
                Content :
                <textarea name="content" placeholder="Write something..."></textarea>
            </label>
            <label>
                Image :
                <input type="file" name="image">
            </label>
            <button type="submit">Post</button>
        </form>
    </div>

    <h2>All Posts</h2>
    <div class="post-list"></div>

    <script>
        window.current_user_id=<?=$_SESSION['id']?>
    </script>
    <script src="../js/model.js"></script>
    <script src="../js/post.js"></script>
    <script src="../js/comment.js"></script>
    <script src="../js/like.js"></script>
    <script src="../js/search.js"></script>
    <script>
        loadPosts()   // 最後才呼叫
    </script>
</body>
</html>