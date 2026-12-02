<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_admin();
$vacs = $pdo->query('SELECT v.*, p.name pet, u.full_name owner FROM vaccinations v JOIN pets p ON p.id=v.pet_id JOIN users u ON u.id=p.user_id ORDER BY (v.next_due_date IS NULL), v.next_due_date')->fetchAll();
$recs = $pdo->query('SELECT h.*, p.name pet FROM health_records h JOIN pets p ON p.id=h.pet_id ORDER BY h.record_date DESC LIMIT 30')->fetchAll();
$area='admin'; $title='Quản lý sức khỏe'; require ROOT.'/includes/header.php'; ?>
<h1>💊 Theo dõi hồ sơ chăm sóc</h1>
<div class="card table-wrap"><h3>Lịch tiêm phòng (xếp theo hạn gần nhất)</h3><table><tr><th>Thú cưng</th><th>Chủ nuôi</th><th>Vắc-xin</th><th>Ngày tiêm</th><th>Hạn tiếp</th><th>Trạng thái</th></tr>
<?php foreach ($vacs as $v): ?><tr><td><?= e($v['pet']) ?></td><td><?= e($v['owner']) ?></td><td><?= e($v['vaccine_name']) ?></td><td><?= dmy($v['given_date']) ?></td><td><?= dmy($v['next_due_date']) ?></td><td><?= vacc_badge($v['next_due_date']) ?></td></tr><?php endforeach; ?></table></div>
<div class="card table-wrap"><h3>Lịch sử khám & chăm sóc gần đây</h3><table><tr><th>Ngày</th><th>Thú cưng</th><th>Nội dung</th><th>Ghi chú</th></tr>
<?php foreach ($recs as $r): ?><tr><td><?= dmy($r['record_date']) ?></td><td><?= e($r['pet']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['note']) ?></td></tr><?php endforeach; ?></table></div>
<?php require ROOT.'/includes/footer.php';
