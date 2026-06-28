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
    $me=$_SESSION['id'];

    $json=file_get_contents("php://input");
    $data=json_decode($json,true);
    if(!$data){
        exit(json_encode([
            "status"=>"error",
            "message"=>"invalid_json"
        ]));
    }

    $post_id=$data['post_id']??null;
    if(!$post_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"post_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    try{
        // 先檢查文章存不存在
        $select=$conn->prepare("SELECT user_id FROM posts WHERE id=? LIMIT 1");
        $select->bind_param("i",$post_id);
        $select->execute();
        $result=$select->get_result();

        // 如果文章不存在的話
        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"post_not_found"
            ]));
        }

        // 如果操作者不是貼主本人
        $row=$result->fetch_assoc();
        if($row['user_id']!=$me){
            exit(json_encode([
                "status"=>"error",
                "message"=>"post_unauthorized"
            ]));
        }

        // 可以開始執行了
        $delete=$conn->prepare("DELETE FROM posts WHERE id=? LIMIT 1");
        $delete->bind_param("i",$post_id);
        $delete->execute();
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & delete SQL query : " . $e->getMessage());
    }
?>