<?php
    mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
    
    ini_set("display_errors",1);
    ini_set("display_startup_errors",1);
    error_reporting(E_ALL);

    function handleError($message){
        error_log($message);
        exit(json_encode([
            "status"=>"error",
            "message"=>"server_error"
        ]));
    }
?>