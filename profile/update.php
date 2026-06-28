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

    $user_id=$data['user_id']??null;
    if(!$user_id){
        exit(json_encode([
            "status"=>"error",
            "message"=>"user_id_missing"  // resultMessage沒記錄 所以alert會顯示預設的內容
        ]));
    }

    $username=trim($data['username']??null);
    $gender=trim($data['gender']??null);
    $birthday=trim($data['birthday']??null);
    $location=trim($data['location']??null);
    $bio=trim($data['bio']??null);
    $new_avatar=$data['new_avatar']??null;

    // username不能空
    if(empty($username)){
        exit(json_encode([
            "status"=>"error",
            "message"=>"username_empty"
        ]));
    }

    try{
        $select=$conn->prepare("SELECT 1 FROM users WHERE id=? LIMIT 1");
        $select->bind_param("i",$user_id);
        $select->execute();
        $result=$select->get_result();

        // 檢查user的id是否存在
        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"account_not_found"
            ]));
        }

        // 檢查是否為用戶本人
        $row=$result->fetch_assoc();
        if($user_id!=$me){
            exit(json_encode([
                "status"=>"error",
                "message"=>"profile_unauthorized"
            ]));
        }

        // 檢查username是否為重複
        $select=$conn->prepare("SELECT 1 FROM users WHERE username=? AND id!=? LIMIT 1");
        $select->bind_param("si",$username,$user_id);
        $select->execute();
        if($select->get_result()->num_rows>0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"username_exists"
            ]));
        }

        // 可以開始執行了
        // 先檢查照片有沒有要更新
        if(!empty($new_avatar)){
            $update=$conn->prepare(
                "UPDATE users 
                SET username=?,gender=?,birthday=?,location=?,bio=?,avatar=?
                WHERE id=?
                LIMIT 1"
            );
            $update->bind_param("ssssssi",$username,$gender,$birthday,$location,$bio,$new_avatar,$user_id);
        
        }else{
            $update=$conn->prepare(
                "UPDATE users 
                SET username=?,gender=?,birthday=?,location=?,bio=?
                WHERE id=?
                LIMIT 1"
            );
            $update->bind_param("sssssi",$username,$gender,$birthday,$location,$bio,$user_id);
        }

        $update->execute();
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select & update SQL query : " . $e->getMessage());
    }
?>