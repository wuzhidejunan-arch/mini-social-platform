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

    // 檢查URL有沒有帶type和keyword
    $type=trim($_GET['type']??null);
    $keyword=trim($_GET['keyword']??null);
    if(!$type || !$keyword){
        exit(json_encode([
            "status"=>"error",
            "message"=>"type_and_keyword_required"
        ]));
    }


    try{
        // 先檢查type是不是user
        if($type=="user"){
            $select=$conn->prepare("SELECT id,username,avatar,bio FROM users WHERE username LIKE CONCAT('%',?,'%')");
            $select->bind_param("s",$keyword);
            $select->execute();

            $result=$select->get_result();

            $users=[];

            while($row=$result->fetch_assoc()){
                $row['username']=htmlspecialchars($row['username'],ENT_QUOTES,'UTF-8');
                $row['bio']=htmlspecialchars($row['bio']??"",ENT_QUOTES,'UTF-8');

                $users[]=$row;
            }

            exit(json_encode([
                "status"=>"success",
                "data"=>$users
            ]));
        }
        

        // 先檢查type是不是post
        if($type=="post"){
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
                WHERE posts.title LIKE CONCAT('%',?,'%') 
                    OR posts.content LIKE CONCAT('%',?,'%') 
                GROUP BY posts.id
                ORDER BY posts.created_at DESC"
            );
            $select->bind_param("iss",$me,$keyword,$keyword);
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
        }


    }catch(Exception $e){
        handleError("Failed to execute select SQL query :" . $e->getMessage());
    }
?>