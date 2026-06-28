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

    $message_id=$data['message_id']??null;
    if(!$message_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"message_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    try{
        // 先檢查那則消息存不存在
        $select=$conn->prepare("SELECT sender_id FROM messages WHERE id=? LIMIT 1");
        $select->bind_param("i",$message_id);
        $select->execute();
        $result=$select->get_result();

        // 如果那則消息不存在的話
        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"message_not_found"
            ]));
        }

        // 如果不是消息的發送者本人
        $row=$result->fetch_assoc();
        if($row['sender_id']!=$me){
            exit(json_encode([
                "status"=>"error",
                "message"=>"message_unauthorized"
            ]));
        }

        // 可以開始執行了
        $delete=$conn->prepare("DELETE FROM messages WHERE id=? LIMIT 1");
        $delete->bind_param("i",$message_id);
        $delete->execute();
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & delete SQL query : " . $e->getMessage());
    }
?>