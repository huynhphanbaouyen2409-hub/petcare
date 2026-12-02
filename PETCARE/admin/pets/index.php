<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') { $pdo->prepare('DELETE FROM pets WHERE id=?')->execute([(int)$_POST['id']]); flash('Đã xóa hồ sơ thú cưng.'); redirect('admin/pets/'); }
$pets = $pdo->query('SELECT p.*, u.full_name owner FROM pets p JOIN users u ON u.id=p.user_id ORDER BY p.id DESC')->fetchAll();
$area='admin'; $title='Quản lý thú cưng'; require ROOT.'/includes/header.php'; ?>
<h1>🐶 Quản lý thú cưng</h1>
<div class="card table-wrap"><table><tr><th>Ảnh</th><th>Tên</th><th>Loài / giống</th><th>Ngày sinh</th><th>Cân nặng</th><th>Chủ nuôi</th><th></th></tr>
<?php foreach ($pets as $p): ?><tr><td><img src="<?= img($p['avatar']) ?>" width="48" height="48" style="border-radius:50%;object-fit:cover"></td><td><?= e($p['name']) ?></td><td><?= e($p['species']) ?> / <?= e($p['breed']) ?></td><td><?= dmy($p['birthday']) ?></td><td><?= e($p['weight']) ?> kg</td><td><?= e($p['owner']) ?></td>
<td><form method="post" onsubmit="return confirm('Xóa hồ sơ này?')"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-pink">Xóa</button></form></td></tr><?php endforeach; ?></table></div>
<?php require ROOT.'/includes/footer.php';
