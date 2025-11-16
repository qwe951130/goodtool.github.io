<?php
session_start();

// 라이센스 파일
define('LICENSE_FILE', __DIR__ . '/licenses.json');

// 관리자 자격증명 파일 (해시 저장)
define('ADMIN_CREDS_FILE', __DIR__ . '/admin_creds.json');

// 초기 라이센스 파일 생성
if(!file_exists(LICENSE_FILE)){
    file_put_contents(LICENSE_FILE, json_encode([]));
}

// admin_creds.json이 없을 경우 알림 (관리자 계정 생성 필요)
if(!file_exists(ADMIN_CREDS_FILE)){
    // 파일 없으면 관리자 계정이 미설정 상태임을 알리도록 처리
    // 보통은 create_admin.php로 초기 계정 생성 후 삭제 권장
    // file_put_contents(ADMIN_CREDS_FILE, json_encode(['user'=>'admin','pass_hash'=>'...']));
}
?>
