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

    try{
        // 先檢查那個id是否存在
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

        // id存在的話
        $select=$conn->prepare(
            "SELECT 
                users.id,
                users.avatar,
                users.username,
                users.bio
            FROM users
            LEFT JOIN friendships 
                ON (
                    (friendships.requester_id=? AND friendships.receiver_id=users.id)
                    OR
                    (friendships.requester_id=users.id AND friendships.receiver_id=?)
                )
            WHERE users.id<>?
                AND friendships.id IS NULL
            ORDER BY users.id ASC"
        );
        $select->bind_param("iii",$me,$me,$me);
        $select->execute();
        $result=$select->get_result();

        $suggestions=[];

        while($row=$result->fetch_assoc()){
            $row['username']=htmlspecialchars($row['username'],ENT_QUOTES,'UTF-8');
            $row['bio']=htmlspecialchars($row['bio']??"",ENT_QUOTES,'UTF-8');
        
            $suggestions[]=$row;
        }
        

        exit(json_encode([
            "status"=>"success",
            "data"=>$suggestions
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select SQL query :" . $e->getMessage());
    }
?>