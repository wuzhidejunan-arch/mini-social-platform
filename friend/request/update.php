<?php
    require_once "../../core/handle_error.php";
    require "../../core/connect.php";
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

    $requester_id=$data['requester_id']??null;
    if(!$requester_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"requester_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    $status = $data['status'] ?? null;
    if(!$status){
        exit(json_encode([
            "status"=>"error",
            "message"=>"status_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    try{
        // 檢查那個請求者的id是否存在
        $select=$conn->prepare("SELECT id FROM users WHERE id=? LIMIT 1");
        $select->bind_param("i",$requester_id);
        $select->execute();
        $result=$select->get_result();

        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"account_not_found"
            ]));
        }

        // 檢查是不是有先發送請求
        $select=$conn->prepare("SELECT id,status FROM friendships WHERE requester_id=? AND receiver_id=? LIMIT 1");
        $select->bind_param("ii",$requester_id,$me);
        $select->execute();
        $result=$select->get_result();

        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"friend_request_not_found"
            ]));
        }

        // 不是pending的status的話
        $row=$result->fetch_assoc();
        $friendship_status=$row['status'];
        if($friendship_status!=="pending"){
            exit(json_encode([
                "status"=>"error",
                "message"=>"friend_request_already_handled"
            ]));
        }

        $friendship_id=$row['id'];

        // 開始執行
        $update=$conn->prepare("UPDATE friendships SET status=? WHERE id=? LIMIT 1");
        $update->bind_param("si",$status,$friendship_id);
        $update->execute();
        
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & update SQL query : " . $e->getMessage());
    }
?>