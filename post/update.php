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

    $post_id=$data['post_id']??null;
    if(!$post_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"post_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    $title=trim($data['title']??null);
    $content=trim($data['content']??null);
    $new_image=$data['new_image']??null;

    if(empty($title)){
        exit(json_encode([
            "status"=>"error",
            "message"=>"title_empty"
        ]));
    }

    try{
        $select=$conn->prepare("SELECT user_id FROM posts WHERE id=? LIMIT 1");
        $select->bind_param("i",$post_id);
        $select->execute();
        $result=$select->get_result();

        // 檢查post的id是否存在
        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"post_not_found"
            ]));
        }

        // 檢查是否為貼主本人
        $row=$result->fetch_assoc();
        if($row['user_id']!=$me){
            exit(json_encode([
                "status"=>"error",
                "message"=>"post_unauthorized"
            ]));
        }

        // 可以開始執行了
        // 先檢查照片有沒有要更新
        if(!empty($new_image)){
            $update=$conn->prepare(
                "UPDATE posts 
                SET title=?,content=?,image=?
                WHERE id=?
                LIMIT 1"
            );
            $update->bind_param("sssi",$title,$content,$new_image,$post_id);
        
        }else{
            $update=$conn->prepare(
                "UPDATE posts 
                SET title=?,content=?
                WHERE id=?
                LIMIT 1"
            );
            $update->bind_param("ssi",$title,$content,$post_id);
        }

        $update->execute();
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & update SQL query : " . $e->getMessage());
    }
?>