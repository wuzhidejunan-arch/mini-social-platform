<?php
    session_start();
    session_unset();
    session_destroy();

    $reason=$_GET['reason']??null;
    if($reason=="invalid_session"){
        header("Location: index.php?error=invalid_session");

    }else{
        header("Location: index.php?success=logout");
    }

    exit();
?>