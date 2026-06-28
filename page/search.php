<?php
    session_start();

    // 防止非法入侵
    if(!isset($_SESSION['id'])){
        header("Location: ../../auth/index.php?error=illegal_access");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="../css/model.css">
    <link rel="stylesheet" href="../css/search.css">
</head>
<body>
    <a href="homepage.php">Back</a>

    <form class="search-form">
        <select name="type">
            <option value="user">User</option>
            <option value="post">Post</option>
        </select>
        <input type="text" name="keyword" placeholder="Search..." required>
        <button type="submit">Search</button>
    </form>

    <h1 class="search-title"></h1>
    <div class="search-section"></div>

    <script src="../js/model.js"></script>
    <script src="../js/search.js"></script>
    <script src="../js/suggestion.js"></script>
    <script src="../js/post.js"></script>
    <script src="../js/like.js"></script>  <!-- 沒有成功觸發自動刷新 -->
    <script>
        fillSearchForm()
        loadSearch()
    </script>
</body>
</html>