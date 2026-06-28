<?php
    // 主要用來單一刷新post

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
    $post_id=$_GET['post_id']??null;
    if(!$post_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"post_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    try{
        // 檢查post id是否存在
        $select=$conn->prepare("SELECT 1 FROM posts WHERE id=? LIMIT 1");
        $select->bind_param("i",$post_id);
        $select->execute();

        // 不存在的話
        if($select->get_result()->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"post_not_found"
            ]));
        }

        // id存在的話
        $select=$conn->prepare(
            "SELECT 
                posts.*, 
                users.username, 
                users.avatar, 
                COUNT(likes.id) AS like_count,
            IF(my_like.user_id IS NOT NULL,1,0) AS is_liked
            FROM posts 
            JOIN users 
                ON users.id=posts.user_id 
            LEFT JOIN likes 
                ON likes.post_id=posts.id 
            LEFT JOIN likes AS my_like
                ON my_like.post_id=posts.id
                AND my_like.user_id=?
            WHERE posts.id=? 
            GROUP BY posts.id"
        );

        $select->bind_param("ii",$me,$post_id);
        $select->execute();
        $result=$select->get_result();

        $row=$result->fetch_assoc();     // 只會有一筆資料 所以不需要while

        $row['username']=htmlspecialchars($row['username'],ENT_QUOTES,'UTF-8');
        $row['title']=htmlspecialchars($row['title'],ENT_QUOTES,'UTF-8');
        $row['content']=htmlspecialchars($row['content'],ENT_QUOTES,'UTF-8');
        
        exit(json_encode([
            "status"=>"success",
            "data"=>$row
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select SQL query :" . $e->getMessage());
    }

?>
