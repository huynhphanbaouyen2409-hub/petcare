<?php
$menu = [['dashboard.php','📊','Dashboard'],['users/','👥','Người dùng'],['pets/','🐶','Thú cưng'],['services/','🛁','Dịch vụ'],['bookings/','📅','Lịch đặt'],['health/','💊','Sức khỏe'],['rescue/','🆘','Cứu hộ']];
?>
<aside class="sidebar">
  <div class="sb-head">🐾 PETCARE <span class="badge b-green">ADMIN</span></div>
  <div class="sb-title">MENU</div>
  <?php foreach ($menu as [$p,$i,$l]):
    $act = (strpos($_SERVER['REQUEST_URI'], '/admin/'.rtrim($p,'/')) !== false) ? 'active' : ''; ?>
    <a class="<?= $act ?>" href="<?= url('admin/'.$p) ?>"><?= $i ?> <?= $l ?></a>
  <?php endforeach; ?>
  <hr><a href="<?= url('index.php') ?>">🌐 Xem website</a><a href="<?= url('auth/logout.php') ?>">🚪 Đăng xuất</a>
</aside>
