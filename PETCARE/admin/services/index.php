<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (($_POST['action'] ?? '')==='del') $pdo->prepare('DELETE FROM services WHERE id=?')->execute([(int)$_POST['id']]);
    else $pdo->prepare('INSERT INTO services(name,description,price,duration,icon) VALUES(?,?,?,?,?)')->execute([trim($_POST['name']),trim($_POST['description']),(int)$_POST['price'],(int)$_POST['duration'],trim($_POST['icon']) ?: '🐾']);
    flash('Đã cập nhật dịch vụ.'); redirect('admin/services/');
}
$list = $pdo->query('SELECT * FROM services ORDER BY id')->fetchAll();
$area='admin'; $title='Quản lý dịch vụ'; require ROOT.'/includes/header.php'; ?>
<h1>🛁 Quản lý dịch vụ</h1>
<div class="card table-wrap"><table><tr><th></th><th>Tên</th><th>Giá</th><th>Thời lượng</th><th>Trạng thái</th><th></th></tr>
<?php foreach ($list as $s): ?><tr><td><?= e($s['icon']) ?></td><td><?= e($s['name']) ?></td><td><?= money($s['price']) ?></td><td><?= (int)$s['duration'] ?>'</td><td><?= $s['is_active']?'<span class="badge b-green">Đang bán</span>':'<span class="badge b-pink">Ẩn</span>' ?></td>
<td><a class="btn btn-sm btn-lav" href="edit.php?id=<?= $s['id'] ?>">Sửa</a>
<form method="post" class="inline" onsubmit="return confirm('Xóa dịch vụ (và lịch đặt liên quan)?')"><input type="hidden" name="action" value="del"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="btn btn-sm btn-pink">Xóa</button></form></td></tr><?php endforeach; ?></table></div>
<h2>➕ Thêm dịch vụ</h2>
<form method="post" class="card"><div class="cols"><div><label>Tên</label><input name="name" required></div><div><label>Biểu tượng (emoji)</label><input name="icon" maxlength="4"></div>
<div><label>Giá (VNĐ)</label><input type="number" name="price" min="0" required></div><div><label>Thời lượng (phút)</label><input type="number" name="duration" min="5" value="60"></div></div>
<label>Mô tả</label><textarea name="description" rows="2"></textarea><p><button class="btn">Thêm</button></p></form>
<?php require ROOT.'/includes/footer.php';
