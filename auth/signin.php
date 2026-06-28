<?php
    session_start();
    require_once "../core/handle_error.php";
    require "../core/connect.php";
    header("Content-Type: application/json; charset=UTF-8");

    $json=file_get_contents("php://input");
    $data=json_decode($json,true);

    if(!$data){
        exit(json_encode([
            "status"=>"error",
            "message"=>"invalid_json"
        ]));
    }

    $email=trim($data['email']??null);
    $password=trim($data['password']??null);

    // 檢查資料不能空
    if(empty($email)){
        exit(json_encode([
            "status"=>"error",
            "message"=>"email_empty"
        ]));
    }
    if(empty($password)){
        exit(json_encode([
            "status"=>"error",
            "message"=>"password_empty"
        ]));
    }

    try{
        $select=$conn->prepare("SELECT id,username,email,password,avatar FROM users WHERE email=? LIMIT 1");
        $select->bind_param("s",$email);
        $select->execute();
        $result=$select->get_result();

        // 找不到這個email賬戶
        if($result->num_rows==0){
            exit(json_encode([
                "status"=>"error",
                "message"=>"account_not_found"
            ]));
        }

        $row=$result->fetch_assoc();

        // 密碼錯誤
        if(!password_verify($password,$row['password'])){
            exit(json_encode([
                "status"=>"error",
                "message"=>"password_incorrect"
            ]));
        }

        // 登入成功
        $_SESSION['id']=$row['id'];
        $_SESSION['username']=$row['username'];
        $_SESSION['email']=$row['email'];
        $_SESSION['avatar']=$row['avatar'];
        exit(json_encode([
            "status"=>"success"
        ]));

    }catch(Exception $e){
        handleError("Failed to execute select SQL query :" . $e->getMessage());
    }
?>