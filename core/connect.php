<?php
    require_once "handle_error.php";

    $host="localhost";
    $user="root";
    $pass="";
    $db="mini_social_platform";

    try{
        $conn=new mysqli($host,$user,$pass,$db);

    }catch(mysqli_sql_exception $e){
        handleError("Error connect to database :" . $e->getMessage());
    }
?>