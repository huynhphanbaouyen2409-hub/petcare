<?php
require_once __DIR__.'/../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_login();
$q = function($sql){ global $pdo; $s=$pdo->prepare($sql); $s->execute([me()]); return $s; };
$nPets = $q('SELECT COUNT(*) FROM pets WHERE user_id=?')->fetchColumn();
$nBook = $q("SELECT COUNT(*) FROM bookings WHERE user_id=? AND status IN('pending','confirmed')")->fetchColumn();
$nVacc = $q("SELECT COUNT(*) FROM vaccinations v JOIN pets p ON p.id=v.pet_id WHERE p.user_id=? AND v.next_due_date<=DATE_ADD(CURDATE(),INTERVAL 30 DAY)")->fetchColumn();
$notes = $q('SELECT * FROM notifications WHERE user_id=? ORDER BY id DESC LIMIT 5')->fetchAll();
$pdo->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([me()]);
$area='user'; $title='Tổng quan'; require ROOT.'/includes/header.php'; ?>
<h1>Xin chào, <?= e($_SESSION['user']['name']) ?> 👋</h1>
<div class="grid">
  <div class="stat s1"><b><?= $nPets ?></b>Thú cưng</div>
  <div class="stat s2"><b><?= $nBook ?></b>Lịch hẹn sắp tới</div>
  <div class="stat s3"><b><?= $nVacc ?></b>Mũi tiêm sắp/quá hạn</div>
</div>
<div class="cols" style="margin-top:20px">
  <div class="card"><h3>🔔 Thông báo</h3>
    <?php foreach ($notes as $n): ?><p><?= e($n['message']) ?><br><small class="muted"><?= dmy($n['created_at']) ?></small></p><?php endforeach; if(!$notes) echo '<p class="muted">Chưa có thông báo.</p>'; ?>
  </div>
  <div class="card"><h3>Lối tắt</h3>
    <p><a class="btn btn-sm" href="pets/">🐶 Thú cưng</a> <a class="btn btn-sm btn-mint" href="health/">💊 Sức khỏe</a></p>
    <p><a class="btn btn-sm btn-pink" href="bookings/">📅 Đặt lịch</a> <a class="btn btn-sm btn-lav" href="profile.php">👤 Hồ sơ</a></p>
  </div>
</div>
<?php require ROOT.'/includes/footer.php';
