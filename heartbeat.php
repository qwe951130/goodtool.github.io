<?php
include "admin_config.php";

$key = $_GET['key'] ?? '';
$client_ip = $_SERVER['REMOTE_ADDR'];
header('Content-Type: application/json');

if (!$key) {
    echo json_encode(["status" => "error", "message" => "No license key"]);
    exit;
}

$licenses = json_decode(file_get_contents(LICENSE_FILE), true);

if (isset($licenses[$key])) {
    $license = $licenses[$key];

    // 1. 만료일 체크
    if (!empty($license['expire'])) {
        $expire_ts = strtotime($license['expire'] . " 23:59:59");
        if (time() > $expire_ts) {
            // 만료 처리: JSON 갱신
            $licenses[$key]['active'] = false;
            $licenses[$key]['used'] = false;
            $licenses[$key]['ip'] = null;
            $licenses[$key]['last_seen'] = 0;

            file_put_contents(
                LICENSE_FILE,
                json_encode($licenses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            echo json_encode([
                "status" => "error",
                "message" => "License expired on " . $license['expire']
            ]);
            exit;
        }
    }

    // 2. 하트비트 타임아웃 체크 (예: 60초)
    $timeout = 60;
    if ($license['last_seen'] > 0 && (time() - $license['last_seen']) > $timeout) {
        $licenses[$key]['used'] = false;
        $licenses[$key]['ip'] = null;
        $licenses[$key]['last_seen'] = 0;

        file_put_contents(
            LICENSE_FILE,
            json_encode($licenses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        echo json_encode([
            "status" => "error",
            "message" => "Heartbeat timeout, license released"
        ]);
        exit;
    }

    // 3. 정상 하트비트 처리
    if ($license['ip'] === $client_ip && $license['used'] && $license['active']) {
        $licenses[$key]['last_seen'] = time();

        file_put_contents(
            LICENSE_FILE,
            json_encode($licenses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        echo json_encode([
            "status" => "ok",
            "message" => "Heartbeat updated"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "License not active or IP mismatch"
        ]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "License not found"]);
}
?>