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

    $post_id=$_GET['post_id']??null;   // 這樣寫的話php不會跳出警告
    if(!$post_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"post_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    try{
        // 先檢查那個id是否存在
        $select=$conn->prepare("SELECT 1 FROM posts WHERE id=? LIMIT 1");
        $select->bind_param("i",$post_id);
        $select->execute();

        // id不存在的話
        if($select->get_result()->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"post_not_found"
            ]));
        }

        $select=$conn->prepare(
            "SELECT comments.*, users.username, users.avatar 
            FROM comments
            JOIN users ON users.id=comments.user_id 
            WHERE comments.post_id=? 
            ORDER BY comments.created_at DESC"
        );

        $select->bind_param("i",$post_id);
        $select->execute();
        $result=$select->get_result();

        $comments=[];

        while($row=$result->fetch_assoc()){
            $row['username']=htmlspecialchars($row['username'],ENT_QUOTES,'UTF-8');
            $row['content']=htmlspecialchars($row['content'],ENT_QUOTES,'UTF-8');

            $comments[]=$row;
        }

        exit(json_encode([
            "status"=>"success",
            "data"=>$comments
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select SQL query :" . $e->getMessage());
    }
?>