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

    $friend_id=$data['friend_id']??null;
    if(!$friend_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"friend_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    if($friend_id==$me){
        exit(json_encode([
            "status"=>"error",
            "message"=>"cannot_friend_self"
        ]));
    }

    $status="accepted";

    try{
        // 先檢查是不是好友
        $select=$conn->prepare(
            "SELECT id 
            FROM friendships 
            WHERE status=? 
            AND (
                (requester_id=? AND receiver_id=?)
                OR 
                (requester_id=? AND receiver_id=?)
            )
            LIMIT 1"
        );

        $select->bind_param("siiii",$status,$me,$friend_id,$friend_id,$me);
        $select->execute();
        $result=$select->get_result();

        // 如果並不是好友的話
        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"not_friends"
            ]));
        }

        $row=$result->fetch_assoc();
        $id=$row['id'];   // friendshipsd的id

        // 可以開始執行了
        $delete=$conn->prepare("DELETE FROM friendships WHERE id=? LIMIT 1");
        $delete->bind_param("i",$id);
        $delete->execute();
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & delete SQL query : " . $e->getMessage());
    }
?>