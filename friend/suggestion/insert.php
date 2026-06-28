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

    $suggested_user_id=$data['suggested_user_id']??null;
    if(!$suggested_user_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"suggested_user_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }
    if($suggested_user_id==$me){
        exit(json_encode([
            "status"=>"error",
            "message"=>"cannot_friend_self"  // 不能加自己好友
        ]));
    }

    try{
        // 檢查那個推薦用戶的id是否存在
        $select=$conn->prepare("SELECT id FROM users WHERE id=? LIMIT 1");
        $select->bind_param("i",$suggested_user_id);
        $select->execute();
        $result=$select->get_result();

        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"account_not_found"
            ]));
        }

        // 檢查是不是已經有friendship記錄
        $select=$conn->prepare(
            "SELECT id,status 
            FROM friendships 
            WHERE (
                (requester_id=? AND receiver_id=?)
                OR
                (requester_id=? AND receiver_id=?)
            ) 
            LIMIT 1"
        );
        $select->bind_param("iiii",$me,$suggested_user_id,$suggested_user_id,$me);
        $select->execute();
        $result=$select->get_result();

        if($result->num_rows>0){
            $row=$result->fetch_assoc();
            $friendship_status=$row['status'];

            // 已經存在好友申請請求
            if($friendship_status=="pending"){
                exit(json_encode([
                    "status"=>"error",
                    "message"=>"friend_request_already_exists"
                ]));
            }

            // 已是好友
            if($friendship_status=="accepted"){
                exit(json_encode([
                    "status"=>"error",
                    "message"=>"already_friends"
                ]));
            }

            if($friendship_status=="rejected"){
                exit(json_encode([
                    "status"=>"error",
                    "message"=>"friend_request_rejected"
                ]));
            }
        }
        
        $status="pending";

        // 開始執行
        $insert=$conn->prepare("INSERT INTO friendships (requester_id,receiver_id,status) VALUES (?,?,?)");
        $insert->bind_param("iis",$me,$suggested_user_id,$status);
        $insert->execute();

        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & insert SQL query : " . $e->getMessage());
    }
?>