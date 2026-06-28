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
    <link rel="stylesheet" href="../css/message.css">
</head>
<body>
    <a href="../page/friend/friend.php">Back</a>
    
    <!-- 聊天的東西 -->
    <h1 class="recipient-name"></h1>
    <div class="message-list"></div>


    <!-- 發新的消息給聊天對象 -->
    <div class="new-message">
        <form class="message-form">
            <input type="file" name="image">
            <textarea name="content" placeholder="Write something..."></textarea>
            <button type="submit">Send</button>
        </form>
    </div>



    <script>
        window.current_user_id=<?=$_SESSION['id']?>
    </script>
    <script src="../js/model.js"></script>
    <script src="../js/message.js"></script>
    <script>
        initMessage()  // 最後才呼叫
    </script>

</body>
</html>