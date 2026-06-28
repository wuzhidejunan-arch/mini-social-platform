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

    $message_id=$data['message_id']??null;
    if(!$message_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"message_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    $content=trim($data['content']??null);
    $new_image=$data['new_image']??null;
    if(empty($content) && empty($new_image)){
        exit(json_encode([
            "status"=>"error",
            "message"=>"content_or_image_required"
        ]));
    }

    try{
        $select=$conn->prepare("SELECT sender_id FROM messages WHERE id=? LIMIT 1");
        $select->bind_param("i",$message_id);
        $select->execute();
        $result=$select->get_result();

        // 檢查message的id是否存在
        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"message_not_found"
            ]));
        }

        // 檢查是否為發消息的本人
        $row=$result->fetch_assoc();
        if($row['sender_id']!=$me){
            exit(json_encode([
                "status"=>"error",
                "message"=>"message_unauthorized"
            ]));
        }

        // 可以開始執行了
        // 先檢查照片有沒有要更新
        if(!empty($new_image)){
            $update=$conn->prepare(
                "UPDATE messages 
                SET content=?,image=?
                WHERE id=?
                LIMIT 1"
            );
            $update->bind_param("ssi",$content,$new_image,$message_id);
        
        }else{
            $update=$conn->prepare(
                "UPDATE messages 
                SET content=?
                WHERE id=?
                LIMIT 1"
            );
            $update->bind_param("si",$content,$message_id);
        }

        $update->execute();
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & update SQL query : " . $e->getMessage());
    }
?>