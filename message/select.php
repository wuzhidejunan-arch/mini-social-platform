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
        // 單單拿對方的username而已
        $recipient_select=$conn->prepare("SELECT username FROM users WHERE id=? LIMIT 1");
        $recipient_select->bind_param("i",$user_id);
        $recipient_select->execute();

        $recipient=$recipient_select->get_result()->fetch_assoc();
        $recipient['username']=htmlspecialchars($recipient['username'],ENT_QUOTES,'UTF-8');

        // 拿所有資料
        $select=$conn->prepare(
            "SELECT 
                users.avatar,
                users.username,
                messages.id,
                messages.sender_id,
                messages.content,
                messages.image,
                messages.created_at
            FROM users
            JOIN messages
                ON messages.sender_id=users.id
            WHERE (messages.sender_id=? AND messages.receiver_id=?)
                OR (messages.sender_id=? AND messages.receiver_id=?)
            ORDER BY messages.created_at ASC"
        );
        $select->bind_param("iiii",$user_id,$me,$me,$user_id);
        $select->execute();
        $result=$select->get_result();

        $messages=[];

        while($row=$result->fetch_assoc()){
            $row['username']=htmlspecialchars($row['username'],ENT_QUOTES,'UTF-8');
            $row['content']=htmlspecialchars($row['content']??"",ENT_QUOTES,'UTF-8');
        
            $messages[]=$row;
        }
        

        exit(json_encode([
            "status"=>"success",
            "recipient"=>$recipient,
            "data"=>$messages
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select SQL query :" . $e->getMessage());
    }
?>