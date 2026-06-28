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

    try{
        // 先檢查那個id是否存在 (以防萬一)
        $select=$conn->prepare("SELECT 1 FROM users WHERE id=? LIMIT 1");
        $select->bind_param("i",$me);
        $select->execute();

        // id不存在的話
        if($select->get_result()->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"user_not_found"   // 跳預設alert
            ]));
        }

        // select query
        $select=$conn->prepare(
            "SELECT 
                users.id, 
                users.username, 
                users.avatar,
                users.bio
            FROM users 
            JOIN friendships
                ON friendships.status='accepted'
                AND (
                    (friendships.requester_id=users.id AND friendships.receiver_id=?)
                    OR 
                    (friendships.receiver_id=users.id AND friendships.requester_id=?)
                )
            WHERE users.id<>?
            ORDER BY users.id ASC"
        );

        $select->bind_param("iii",$me,$me,$me);
        $select->execute();
        $result=$select->get_result();

        $friends=[];

        while($row=$result->fetch_assoc()){
            $row['username']=htmlspecialchars($row['username'],ENT_QUOTES,'UTF-8');
            $row['bio']=htmlspecialchars($row['bio']??"",ENT_QUOTES,'UTF-8');

            $friends[]=$row;
        }

        exit(json_encode([
            "status"=>"success",
            "data"=>$friends
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select SQL query :" . $e->getMessage());
    }

?>