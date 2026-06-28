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

    $json=file_get_contents("php://input");
    $data=json_decode($json,true);
    if(!$data){
        exit(json_encode([
            "status"=>"error",
            "message"=>"invalid_json"
        ]));
    }

    $user_id=$_SESSION['id'];
    $post_id=$data['post_id']??null;
    if(empty($post_id)){
        exit(json_encode([
            "status"=>"error",
            "message"=>"post_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    try{
        // 先檢查文章是否存在
        $select=$conn->prepare("SELECT 1 FROM posts WHERE id=? LIMIT 1");
        $select->bind_param("i",$post_id);
        $select->execute();

        // 如果文章不存在
        if($select->get_result()->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"post_not_found"
            ]));
        }

        // 檢查是否點讚過這篇貼文
        $select=$conn->prepare("SELECT 1 FROM likes WHERE post_id=? AND user_id=? LIMIT 1");
        $select->bind_param("ii",$post_id,$user_id);
        $select->execute();

        if($select->get_result()->num_rows==0){
            // 如果沒有點讚過
            $insert=$conn->prepare("INSERT INTO likes (post_id,user_id) VALUES (?,?)");
            $insert->bind_param("ii",$post_id,$user_id);
            $insert->execute();

        }else{
            // 如果有點讚過
            $delete=$conn->prepare("DELETE FROM likes WHERE post_id=? AND user_id=? LIMIT 1");
            $delete->bind_param("ii",$post_id,$user_id);
            $delete->execute();
        }

        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & insert/delete SQL query :" . $e->getMessage());
    }

?>