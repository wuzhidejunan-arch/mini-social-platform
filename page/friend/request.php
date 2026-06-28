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
    <title>Friend Requests</title>
    <link rel="stylesheet" href="../../css/model.css">
    <link rel="stylesheet" href="../../css/request.css">
</head>
<body>
    <a href="friend.php">Back</a>

    <h1>Friend Requests</h1>
    <div class="request-list"></div>

    <script src="../../js/model.js"></script>
    <script src="../../js/request.js"></script>
    <script>
        loadRequest()
    </script>
</body>
</html>