<?php
    require_once "../core/handle_error.php";
    require "../core/connect.php";
    header("Content-Type: application/json; charset=UTF-8");

    session_start();
    if(!isset($_SESSION['id'])){
        exit(json_encode([
            "status"=>"error",
            "message"=>"invalid_session"
        ]));
    }

    // 檢查URL有沒有帶id
    $user_id=$_GET['user_id']??null;
    if(!$user_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"user_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    try{
        // 先檢查那個id是否存在
        $select=$conn->prepare("SELECT 1 FROM users WHERE id=? LIMIT 1");
        $select->bind_param("i",$user_id);
        $select->execute();

        // id不存在的話
        if($select->get_result()->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"user_not_found"   // 跳預設alert
            ]));
        }

        // id存在的話
        $select=$conn->prepare("SELECT id, username, avatar, gender, birthday, location, bio FROM users WHERE id=? LIMIT 1");
        $select->bind_param("i",$user_id);
        $select->execute();
        $result=$select->get_result();

        $row=$result->fetch_assoc();
        $row['username']=htmlspecialchars($row['username'],ENT_QUOTES,'UTF-8');
        $row['location']=htmlspecialchars($row['location']??"",ENT_QUOTES,'UTF-8');
        $row['bio']=htmlspecialchars($row['bio']??"",ENT_QUOTES,'UTF-8');

        exit(json_encode([
            "status"=>"success",
            "data"=>$row
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select SQL query :" . $e->getMessage());
    }
?>