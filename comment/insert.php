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
    if(!$post_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"post_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    $content=trim($data['content']??null);
    $image=$data['image']??null;
    if(empty($content) && empty($image)){
        exit(json_encode([
            "status"=>"error",
            "message"=>"content_or_image_required"
        ]));
    }

    try{
        // 檢查post是否真實存在
        $select=$conn->prepare("SELECT 1 FROM posts WHERE id=? LIMIT 1");
        $select->bind_param("i",$post_id);
        $select->execute();

        if($select->get_result()->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"post_not_found"
            ]));
        }

        // 檢查用戶是否真實存在
        $select=$conn->prepare("SELECT 1 FROM users WHERE id=? LIMIT 1");
        $select->bind_param("i",$user_id);
        $select->execute();

        if($select->get_result()->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"invalid_session"
            ]));
        }

        // 開始執行
        $insert=$conn->prepare("INSERT INTO comments (post_id,user_id,content,image) VALUES (?,?,?,?)");
        $insert->bind_param("iiss",$post_id,$user_id,$content,$image);
        $insert->execute();
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & insert SQL query :" . $e->getMessage());
    }
?>