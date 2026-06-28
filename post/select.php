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

    try{
        // 指定用戶id的話
        if($user_id!==null){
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
                WHERE posts.user_id=? 
                GROUP BY posts.id 
                ORDER BY posts.created_at DESC"
            );
            $select->bind_param("ii",$me,$user_id);
        
        }else{

            // 沒有指定用戶id的話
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
                GROUP BY posts.id
                ORDER BY posts.created_at DESC"
            );
            // 過後要防止block的人
            $select->bind_param("i",$me);
            
        }

        $select->execute();
        $result=$select->get_result();

        $posts=[];

        while($row=$result->fetch_assoc()){
            $row['username']=htmlspecialchars($row['username'],ENT_QUOTES,'UTF-8');
            $row['title']=htmlspecialchars($row['title'],ENT_QUOTES,'UTF-8');
            $row['content']=htmlspecialchars($row['content'],ENT_QUOTES,'UTF-8');

            $posts[]=$row;
        }

        exit(json_encode([
            "status"=>"success",
            "data"=>$posts
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select SQL query :" . $e->getMessage());
    }
?>