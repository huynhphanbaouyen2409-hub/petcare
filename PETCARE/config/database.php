<?php
// ===== CẤU HÌNH KẾT NỐI - sửa lại nếu cần =====
session_start();
define('ROOT', dirname(__DIR__));
define('BASE_URL', '/PETCARE');   // đổi nếu đặt thư mục tên khác
$DB = ['host'=>'localhost','name'=>'petcare','user'=>'root','pass'=>''];

try {
    $pdo = new PDO("mysql:host={$DB['host']};dbname={$DB['name']};charset=utf8mb4", $DB['user'], $DB['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $ex) {
    die('Không kết nối được CSDL. Hãy import database.sql và kiểm tra config/database.php');
}

// ===== Hàm tiện ích =====
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p=''){ return BASE_URL.'/'.ltrim($p,'/'); }
function redirect($p){ header('Location: '.url($p)); exit; }
function flash($m=null, $t='ok'){
    if ($m !== null) { $_SESSION['flash'] = [$m,$t]; return; }
    if (!empty($_SESSION['flash'])) { [$m,$t] = $_SESSION['flash']; unset($_SESSION['flash']); return "<div class='alert $t'>".e($m)."</div>"; }
    return '';
}
function upload($field){
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== 0) return null;
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp','gif'])) return null;
    $n = uniqid('img_').'.'.$ext;
    move_uploaded_file($_FILES[$field]['tmp_name'], ROOT.'/assets/uploads/'.$n);
    return $n;
}
function img($f){ return $f ? url('assets/uploads/'.$f) : url('assets/images/placeholder.svg'); }
function money($n){ return number_format($n,0,',','.').'đ'; }
function dmy($d){ return $d ? date('d/m/Y', strtotime($d)) : '—'; }

const BK = ['pending'=>['Chờ xác nhận','b-yellow'],'confirmed'=>['Đã xác nhận','b-lav'],'done'=>['Hoàn thành','b-green'],'cancelled'=>['Đã hủy','b-pink']];
const RESCUE_TYPE = ['rescue'=>'Cần cứu hộ','lost'=>'Thất lạc','found'=>'Được tìm thấy'];
function bk_badge($s){ [$l,$c] = BK[$s]; return "<span class='badge $c'>$l</span>"; }
// Xanh: đã hoàn thành | Vàng: sắp đến hạn (<=30 ngày) | Hồng: quá hạn
function vacc_badge($d){
    if (!$d) return "<span class='badge b-green'>Đã hoàn thành</span>";
    $diff = (strtotime($d) - strtotime('today')) / 86400;
    if ($diff < 0)   return "<span class='badge b-pink'>Quá hạn</span>";
    if ($diff <= 30) return "<span class='badge b-yellow'>Sắp đến hạn</span>";
    return "<span class='badge b-green'>Đã hoàn thành</span>";
}
function pet_data(){
    return [trim($_POST['name']), $_POST['species'], trim($_POST['breed']), $_POST['birthday'] ?: null, $_POST['weight'] !== '' ? $_POST['weight'] : null, $_POST['gender']];
}
function notify($pdo, $uid, $msg){ $pdo->prepare('INSERT INTO notifications(user_id,message) VALUES(?,?)')->execute([$uid,$msg]); }

// ===== Lịch đặt theo ca (Thứ 2 → Thứ 7) =====
date_default_timezone_set('Asia/Ho_Chi_Minh');
const SLOTS = ['am'=>['Ca sáng','08:00:00','08:00 – 11:30'], 'pm'=>['Ca chiều','13:30:00','13:30 – 17:00']];
const SLOT_CAPACITY = 1; // mỗi ca nhận tối đa bao nhiêu lịch (1 = ca đã có người đặt là kín)
function week_monday($offset){ return strtotime('monday this week +'.(int)$offset.' week', strtotime('today')); }
function slot_key($t){ foreach (SLOTS as $k=>$s) if ($s[1] === $t) return $k; return null; }
function slot_label($t){ $k = slot_key($t); return $k ? SLOTS[$k][0] : substr($t,0,5); }
function slot_past($d,$k){ return strtotime($d.' '.SLOTS[$k][1]) <= time(); }
function slot_taken($pdo,$d,$k){
    $s = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE booking_date=? AND booking_time=? AND status<>'cancelled'");
    $s->execute([$d, SLOTS[$k][1]]); return (int)$s->fetchColumn();
}
