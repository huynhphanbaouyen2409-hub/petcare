<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_admin();
$id=(int)($_GET['id'] ?? 0); $st=$pdo->prepare('SELECT * FROM services WHERE id=?'); $st->execute([$id]); $s=$st->fetch();
if (!$s) redirect('admin/services/');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare('UPDATE services SET name=?,description=?,price=?,duration=?,icon=?,is_active=? WHERE id=?')->execute([trim($_POST['name']),trim($_POST['description']),(int)$_POST['price'],(int)$_POST['duration'],trim($_POST['icon']) ?: '🐾',isset($_POST['is_active'])?1:0,$id]);
    flash('Đã lưu dịch vụ.'); redirect('admin/services/');
}
$area='admin'; $title='Sửa dịch vụ'; require ROOT.'/includes/header.php'; ?>
<h1>✏️ Sửa dịch vụ</h1>
<form method="post" class="card" style="max-width:560px">
<label>Tên</label><input name="name" value="<?= e($s['name']) ?>" required><label>Biểu tượng</label><input name="icon" value="<?= e($s['icon']) ?>">
<label>Giá</label><input type="number" name="price" value="<?= (int)$s['price'] ?>"><label>Thời lượng (phút)</label><input type="number" name="duration" value="<?= (int)$s['duration'] ?>">
<label>Mô tả</label><textarea name="description" rows="3"><?= e($s['description']) ?></textarea>
<label><input type="checkbox" name="is_active" style="width:auto" <?= $s['is_active']?'checked':'' ?>> Đang bán</label>
<p><button class="btn">Lưu</button> <a href="./">Hủy</a></p></form>
<?php require ROOT.'/includes/footer.php';
