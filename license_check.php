<?php
include "admin_config.php";

$key = $_GET['key'] ?? '';
$client_ip = $_SERVER['REMOTE_ADDR'];
header('Content-Type: application/json');

if(!$key){
    echo json_encode(["status"=>"error","message"=>"No license key"]);
    exit;
}

$licenses = json_decode(file_get_contents(LICENSE_FILE), true);

if(isset($licenses[$key])){
    $license = $licenses[$key];
    $today = date("Y-m-d");

    // 만료/비활성 체크
    if(!$license['active'] || $today > $license['expire']){
        echo json_encode(["status"=>"error","message"=>"License expired or inactive"]);
        exit;
    }

    // 하트비트 타임아웃 체크 (예: 60초)
    $timeout = 60;
    if($license['last_seen'] > 0 && (time() - $license['last_seen']) > $timeout){
        $licenses[$key]['used'] = false;
        $licenses[$key]['ip'] = null;
        file_put_contents(LICENSE_FILE, json_encode($licenses, JSON_PRETTY_PRINT));
        echo json_encode(["status"=>"error","message"=>"Heartbeat timeout, license released"]);
        exit;
    }

    // 이미 사용 중인지 확인
    if($license['used']){
        echo json_encode(["status"=>"error","message"=>"License already in use"]);
        exit;
    }

    // 사용 가능 시 → 활성화
    $licenses[$key]['used'] = true;
    $licenses[$key]['ip'] = $client_ip;
    $licenses[$key]['last_seen'] = time();
    file_put_contents(LICENSE_FILE, json_encode($licenses, JSON_PRETTY_PRINT));

    // 남은 일수 계산
    $expire_date = new DateTime($license['expire']);
    $today_date = new DateTime($today);
    $days_left = max(0, $expire_date->diff($today_date)->days);

    echo json_encode([
        "status"=>"ok",
        "message"=>"License valid",
        "days_left"=>$days_left
    ]);
} else {
    echo json_encode(["status"=>"error","message"=>"License not found"]);
}
?>