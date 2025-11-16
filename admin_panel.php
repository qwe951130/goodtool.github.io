<?php
session_start();
include "admin_config.php";

if(!isset($_SESSION['admin_logged'])){
    header("Location: login.php");
    exit;
}

// 라이선스 데이터 불러오기
$licenses = json_decode(file_get_contents(LICENSE_FILE), true) ?? [];

// 라이선스 추가
if(isset($_POST['add'])){
    $key = $_POST['key'] ?? '';
    $expire = $_POST['expire'] ?? '';
    if($key && $expire){
        $licenses[$key] = [
            'active' => true,
            'expire' => $expire,
            'used' => false,
            'ip' => null,
            'last_seen' => 0
        ];
        $fp = fopen(LICENSE_FILE, 'w');
        if($fp){
            flock($fp, LOCK_EX);
            fwrite($fp, json_encode($licenses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }
}

// 라이선스 삭제
if(isset($_POST['delete'])){
    $key = $_POST['key'] ?? '';
    if($key && isset($licenses[$key])){
        unset($licenses[$key]);
        $fp = fopen(LICENSE_FILE, 'w');
        if($fp){
            flock($fp, LOCK_EX);
            fwrite($fp, json_encode($licenses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }
}

// 라이선스 강제 로그아웃
if(isset($_POST['force_logout'])){
    $key = $_POST['key'] ?? '';
    if($key && isset($licenses[$key])){
        $licenses[$key]['used'] = false;
        $licenses[$key]['ip'] = null;
        $licenses[$key]['last_seen'] = 0;
        $fp = fopen(LICENSE_FILE, 'w');
        if($fp){
            flock($fp, LOCK_EX);
            fwrite($fp, json_encode($licenses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }
}

// 로그아웃 (관리자 세션)
if(isset($_GET['logout'])){
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Panel</title>
<style>
:root {
    --primary: #3498db;
    --primary-dark: #2980b9;
    --danger: #e74c3c;
    --danger-dark: #c0392b;
    --success: #2ecc71;
    --success-dark: #27ae60;
    --bg: #f4f6f8;
    --card: #fff;
    --text: #333;
}
* { box-sizing: border-box; }
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
    background: var(--bg);
    margin: 0;
    padding: 0;
}
.container {
    width: 92%;
    max-width: 1000px;
    margin: 40px auto;
    background: var(--card);
    padding: 20px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    border-radius: 12px;
}
h2, h3 { color: var(--text); margin-top: 0; }
.header-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 0;
    margin-bottom: 20px;
    gap: 16px;
    flex-wrap: nowrap;
}
.logout {
    background: var(--danger);
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    padding: 8px 14px;
    transition: background 0.2s;
    margin-left: auto;
}
.logout:hover { background: var(--danger-dark); }
form input[type=text], form input[type=date] {
    width: 100%;
    max-width: 250px;
    padding: 10px 12px;
    margin: 6px 6px 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 1rem;
}
form button {
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    color: #fff;
    cursor: pointer;
    font-size: 0.95rem;
    transition: background 0.2s;
}
button.generate { background: var(--success); }
button.generate:hover { background: var(--success-dark); }
form button[name=add] { background: var(--primary); }
form button[name=add]:hover { background: var(--primary-dark); }
button.delete { background: var(--danger); }
button.delete:hover { background: var(--danger-dark); }
button.force { background: #f39c12; }
button.force:hover { background: #d35400; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    min-width: 600px;
}
table th, table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
    font-size: 0.9rem;
}
table th { background: var(--primary); color: #fff; }
table tr:nth-child(even) { background: #f9fafb; }
.table-wrapper { overflow-x: auto; -webkit-overflow-scrolling: touch; }
#licenseKey[readonly] {
    background-color: #e9ecef;
    cursor: not-allowed;
}
</style>
</head>
<body>
<div class="container">
    <h2 class="header-title">
        관리자 패널
        <a href='?logout=1' class='logout'>로그아웃</a>
    </h2>

    <h3>라이선스 추가</h3>
    <form method="post" id="addLicenseForm">
        <input type="text" name="key" id="licenseKey" placeholder="License Key" required readonly>
        <input type="date" name="expire" id="expireDate" required>
        <button type="button" class="generate" onclick="generateKey()">랜덤키 생성</button>
        <button type="submit" name="add">추가</button>
    </form>

    <h3>라이선스 목록</h3>
    <div class="table-wrapper">
        <table>
            <tr><th>Key</th><th>Expire</th><th>Active</th><th>Used</th><th>IP</th><th>Action</th></tr>
            <?php foreach($licenses as $k=>$v): ?>
            <tr>
                <td><?php echo htmlspecialchars($k) ?></td>
                <td><?php echo htmlspecialchars($v['expire']) ?></td>
                <td><?php echo $v['active'] ? 'Yes' : 'No' ?></td>
                <td><?php echo $v['used'] ? 'Yes' : 'No' ?></td>
                <td><?php echo $v['ip'] ?? '-' ?></td>
                <td>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="key" value="<?php echo htmlspecialchars($k) ?>">
                        <button type="submit" name="delete" class="delete">삭제</button>
                    </form>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="key" value="<?php echo htmlspecialchars($k) ?>">
                        <button type="submit" name="force_logout" class="force">강제 로그아웃</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<script>
function generateKey(){
    let chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    let key = '';
    for(let i = 0; i < 13; i++){
        key += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('licenseKey').value = key;
    let dateField = document.getElementById('expireDate');
    if(!dateField.value){
        let today = new Date();
        let month = ('0' + (today.getMonth() + 1)).slice(-2);
        let day = ('0' + today.getDate()).slice(-2);
        dateField.value = today.getFullYear() + '-' + month + '-' + day;
    }
}
</script>
</body>
</html>