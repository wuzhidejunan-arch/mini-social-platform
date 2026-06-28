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
    <title></title>
    <link rel="stylesheet" href="../css/model.css">
    <link rel="stylesheet" href="../css/profile.css">
    <link rel="stylesheet" href="../css/homepage.css">
</head>
<body>
    <button type="button" class="profile-back-btn">Back</button>
    
    <!-- profile的資料 -->
    <div class="profile-section"></div>

    <!-- 該用戶的所有貼文 -->
    <h2 class="post-list-title"></h2>
    <div class="post-list"></div>



    <script>
        window.current_user_id=<?=$_SESSION['id']?>
    </script>
    <script src="../js/model.js"></script>
    <script src="../js/post.js"></script>
    <script src="../js/comment.js"></script>
    <script src="../js/like.js"></script>
    <!-- 最後才呼叫 不然loadPost的function沒法執行 -->
    <script src="../js/profile.js"></script>
    <script>
        profileBack()   // 回到profile上一頁的
    </script>

</body>
</html>