<?php
include "admin_config.php";

$key = $_GET['key'] ?? '';
$client_ip = $_SERVER['REMOTE_ADDR'];
header('Content-Type: application/json');

$licenses = json_decode(file_get_contents(LICENSE_FILE), true);

if(isset($licenses[$key])){
    if($licenses[$key]['ip'] === $client_ip){
        $licenses[$key]['used'] = false;
        $licenses[$key]['ip'] = null;
        $licenses[$key]['last_seen'] = 0;
        file_put_contents(LICENSE_FILE, json_encode($licenses, JSON_PRETTY_PRINT));
        echo json_encode(["status"=>"ok","message"=>"License released"]);
    } else {
        echo json_encode(["status"=>"error","message"=>"IP mismatch"]);
    }
} else {
    echo json_encode(["status"=>"error","message"=>"License not found"]);
}
?>