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
    <title>Friend List</title>
    <link rel="stylesheet" href="../../css/model.css">
    <link rel="stylesheet" href="../../css/friend.css">
</head>
<body>
    <nav>
        <a href="../homepage.php">Back</a>
        <a href="request.php">Friend Requests</a>
        <a href="suggestion.php">Friend Suggestions</a>
    </nav>

    <h1>All Friends</h1>
    <div class="friend-list"></div>

    <script src="../../js/model.js"></script>
    <script src="../../js/friend.js"></script>
    <script>
        loadFriend()
    </script>

</body>
</html>