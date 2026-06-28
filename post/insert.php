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

    $title=trim($data['title']??null);
    $content=trim($data['content']??null);
    $image=$data['image']??null;

    if(empty($title)){
        exit(json_encode([
            "status"=>"error",
            "message"=>"title_empty"
        ]));
    }

    try{
        // 檢查用戶是否真實存在
        $select=$conn->prepare("SELECT 1 FROM users WHERE id=? LIMIT 1");
        $select->bind_param("i",$me);
        $select->execute();

        if($select->get_result()->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"invalid_session"
            ]));
        }

        $insert=$conn->prepare("INSERT INTO posts (user_id,title,content,image) VALUES (?,?,?,?)");
        $insert->bind_param("isss",$me,$title,$content,$image);
        $insert->execute();
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & insert SQL query :" . $e->getMessage());
    }
?>