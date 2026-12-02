<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST' && isset(BK[$_POST['status']])) {
    $id=(int)$_POST['id'];
    $pdo->prepare('UPDATE bookings SET status=? WHERE id=?')->execute([$_POST['status'],$id]);
    $b=$pdo->prepare('SELECT user_id,booking_date FROM bookings WHERE id=?'); $b->execute([$id]); $b=$b->fetch();
    if ($b) notify($pdo,$b['user_id'],'Lịch hẹn ngày '.dmy($b['booking_date']).' đã chuyển sang: '.BK[$_POST['status']][0]);
    flash('Đã cập nhật trạng thái.'); redirect('admin/bookings/');
}
$list = $pdo->query('SELECT b.*, u.full_name, p.name pet, s.name service FROM bookings b JOIN users u ON u.id=b.user_id JOIN pets p ON p.id=b.pet_id JOIN services s ON s.id=b.service_id ORDER BY b.booking_date DESC, b.booking_time DESC')->fetchAll();
$area='admin'; $title='Quản lý lịch đặt'; require ROOT.'/includes/header.php'; ?>
<h1>📅 Quản lý lịch đặt</h1>
<div class="card table-wrap"><table><tr><th>Ngày giờ</th><th>Khách</th><th>Thú cưng</th><th>Dịch vụ</th><th>Ghi chú</th><th>Trạng thái</th></tr>
<?php foreach ($list as $b): ?><tr><td><?= dmy($b['booking_date']) ?> – <?= slot_label($b['booking_time']) ?></td><td><?= e($b['full_name']) ?></td><td><?= e($b['pet']) ?></td><td><?= e($b['service']) ?></td><td><?= e($b['note']) ?></td>
<td><form method="post"><input type="hidden" name="id" value="<?= $b['id'] ?>"><select name="status" onchange="this.form.submit()"><?php foreach (BK as $k=>[$l]): ?><option value="<?= $k ?>" <?= $b['status']===$k?'selected':'' ?>><?= $l ?></option><?php endforeach; ?></select></form></td></tr><?php endforeach; ?></table></div>
<?php require ROOT.'/includes/footer.php';
