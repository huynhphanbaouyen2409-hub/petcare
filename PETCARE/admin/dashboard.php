<?php
require_once __DIR__.'/../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_admin();
$c = fn($sql) => $pdo->query($sql)->fetchColumn();
$nUsers=$c("SELECT COUNT(*) FROM users WHERE role='USER'"); $nPets=$c('SELECT COUNT(*) FROM pets');
$nBook=$c("SELECT COUNT(*) FROM bookings WHERE status='pending'"); $nRescue=$c("SELECT COUNT(*) FROM rescue_posts WHERE status='pending'");
$byStatus = $pdo->query('SELECT status, COUNT(*) n FROM bookings GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
$byMonth = $pdo->query("SELECT DATE_FORMAT(booking_date,'%m/%Y') m, COUNT(*) n FROM bookings GROUP BY m ORDER BY MIN(booking_date) DESC LIMIT 6")->fetchAll();
$recent = $pdo->query('SELECT b.*, u.full_name, s.name service FROM bookings b JOIN users u ON u.id=b.user_id JOIN services s ON s.id=b.service_id ORDER BY b.id DESC LIMIT 6')->fetchAll();
$area='admin'; $title='Dashboard'; require ROOT.'/includes/header.php'; ?>
<h1>Tổng quan hệ thống</h1>
<div class="grid">
  <div class="stat s1"><b><?= $nUsers ?></b>Người dùng</div>
  <div class="stat s2"><b><?= $nPets ?></b>Thú cưng</div>
  <div class="stat s3"><b><?= $nBook ?></b>Lịch chờ xác nhận</div>
  <div class="stat s4"><b><?= $nRescue ?></b>Tin cứu hộ chờ duyệt</div>
</div>
<div class="cols" style="margin-top:20px">
  <div class="card"><h3>Lịch đặt gần đây</h3><table>
    <?php foreach ($recent as $b): ?><tr><td><?= e($b['full_name']) ?></td><td><?= e($b['service']) ?></td><td><?= dmy($b['booking_date']) ?></td><td><?= bk_badge($b['status']) ?></td></tr><?php endforeach; ?></table></div>
  <div class="card"><h3>📈 Thống kê lịch hẹn</h3>
    <?php foreach (BK as $k=>[$l,$cl]): ?><p><span class="badge <?= $cl ?>"><?= $l ?></span> <b><?= (int)($byStatus[$k] ?? 0) ?></b></p><?php endforeach; ?>
    <h4>Theo tháng</h4><?php foreach ($byMonth as $m): ?><p><?= $m['m'] ?>: <b><?= $m['n'] ?></b> lịch</p><?php endforeach; ?></div>
</div>
<?php require ROOT.'/includes/footer.php';
