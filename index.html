<?php
include "admin_config.php";

$error = "";

// admin_creds.json 읽기
$creds = null;
if(file_exists(ADMIN_CREDS_FILE)){
    $creds = json_decode(file_get_contents(ADMIN_CREDS_FILE), true);
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if(!$creds){
        $error = "관리자 계정이 설정되어 있지 않습니다. create_admin.php로 계정을 생성하세요.";
    } else {
        // 사용자명 비교(타임어택 공격 완화: strcmp 대신 hash_equals 권장)
        if(hash_equals($creds['user'], $user) && password_verify($pass, $creds['pass_hash'])){
            // 세션 시작 보장
            if(session_status() !== PHP_SESSION_ACTIVE) session_start();
            // 세션 하드닝: regenerate session id
            session_regenerate_id(true);
            $_SESSION['admin_logged'] = true;
            header("Location: admin_panel.php");
            exit;
        } else {
            $error = "아이디 또는 비밀번호가 올바르지 않습니다.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login</title>
<style>
/* 반응형 모바일 우선 스타일 */
:root{
    --bg: #f4f6f8;
    --card: #ffffff;
    --primary: #3498db;
    --primary-dark: #2980b9;
    --muted: #6b7280;
}
*{box-sizing:border-box}
html,body{height:100%;}
body{font-family:Arial,sans-serif;background:var(--bg);margin:0;padding:0;display:flex;align-items:center;justify-content:center;}
.container{
    width:92%;
    max-width:420px;
    margin:6vh auto;
    background:var(--card);
    padding:20px 18px;
    box-shadow:0 6px 20px rgba(16,24,40,0.08);
    border-radius:12px;
}
.header{display:flex;align-items:center;gap:12px;margin-bottom:8px}
.logo{width:44px;height:44px;border-radius:8px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700}
h2{margin:0;font-size:1.25rem}
.description{color:var(--muted);font-size:0.95rem;margin-top:6px}
form{margin-top:14px}
label{display:block;font-size:0.9rem;margin-bottom:6px;color:#222}
input[type="text"],input[type="password"]{
    width:100%;
    padding:14px 12px;
    margin-bottom:12px;
    border-radius:8px;
    border:1px solid #e2e8f0;
    font-size:1rem;
}
input:focus{outline:none;box-shadow:0 0 0 3px rgba(52,152,219,0.12);border-color:var(--primary)}
button{
    width:100%;
    padding:14px 12px;
    background:var(--primary);
    color:#fff;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:1rem;
}
button:active{transform:translateY(1px)}
button:hover{background:var(--primary-dark)}
.error{color:#ef4444;text-align:center;margin-top:12px;background:rgba(239,68,68,0.06);padding:8px;border-radius:8px}
.footer{margin-top:12px;text-align:center;color:var(--muted);font-size:0.85rem}
#installBtn {
    width:100%;
    padding:14px 12px;
    color:#fff;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:1rem;
}
#installBtn:active {transform:translateY(1px)}
#installBtn:hover {background:#059669;} /* 살짝 어두운 초록 */
/* 큰 화면에서 중앙 세로 정렬을 좀 더 여유있게 */
@media (min-height:700px){
    .container{margin:8vh auto}
}

/* 데스크탑에서 카드 크기 조정 */
@media (min-width:768px){
    body{background:linear-gradient(180deg,#f7fafc,#f4f6f8)}
    .container{padding:28px}
}
</style>
<!-- PWA Meta -->
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#3498db">
<link rel="apple-touch-icon" href="/icons/icon-192.png">
<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('/service-worker.js')
        .then(reg => console.log('Service Worker registered:', reg.scope))
        .catch(err => console.error('Service Worker registration failed:', err));
    });
  }
</script>
</head>
<body>
<div class="container" role="main">
    <div class="header">
        <div class="logo" aria-hidden="true">A</div>
        <div>
            <h2>관리자 로그인</h2>
        </div>
    </div>

    <form method="post" autocomplete="on" novalidate>
        <label for="username">아이디</label>
        <input id="username" name="username" type="text" placeholder="Username" required autofocus autocomplete="username">

        <label for="password">비밀번호</label>
        <input id="password" name="password" type="password" placeholder="Password" required autocomplete="current-password">

        <button type="submit" aria-label="로그인">로그인</button>
    </form>
    <!-- 앱 설치 버튼 항상 표시 -->
    <button id="installBtn">
  앱 설치
</button>

<script>
let deferredPrompt;
const installBtn = document.getElementById('installBtn');

// 브라우저가 PWA 설치 가능할 때 이벤트 발생
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault(); // 자동 설치 프롬프트 막기
    deferredPrompt = e;
    installBtn.style.display = 'block'; // 버튼 표시
});

// 버튼 클릭 시 설치 프롬프트
installBtn.addEventListener('click', async () => {
    if(deferredPrompt){
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        if(outcome === 'accepted'){
            console.log('사용자가 앱 설치를 수락했습니다.');
        } else {
            console.log('사용자가 앱 설치를 거부했습니다.');
        }
        deferredPrompt = null;
        installBtn.style.display = 'none'; // 설치 후 버튼 숨김
    }
});

// 기존 SW 등록 유지
if('serviceWorker' in navigator){
    navigator.serviceWorker.register('sw.js')
    .then(() => console.log('Service Worker registered'))
    .catch(err => console.error('SW registration failed:', err));
}
</script>

    <?php if($error) : ?>
        <div class="error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
</div>
</body>
</html>
