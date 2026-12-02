<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_admin();
$id=(int)($_GET['id'] ?? 0); $st=$pdo->prepare('SELECT * FROM users WHERE id=?'); $st->execute([$id]); $u=$st->fetch();
if (!$u) redirect('admin/users/');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $role = ($id === me()) ? 'ADMIN' : ($_POST['role']==='ADMIN' ? 'ADMIN' : 'USER');
    $pdo->prepare('UPDATE users SET full_name=?, phone=?, role=? WHERE id=?')->execute([trim($_POST['full_name']), trim($_POST['phone']), $role, $id]);
    flash('Đã cập nhật tài khoản.'); redirect('admin/users/');
}
$area='admin'; $title='Sửa người dùng'; require ROOT.'/includes/header.php'; ?>
<h1>✏️ Cập nhật tài khoản</h1>
<form method="post" class="card" style="max-width:480px">
  <label>Email</label><input value="<?= e($u['email']) ?>" disabled>
  <label>Họ tên</label><input name="full_name" value="<?= e($u['full_name']) ?>" required>
  <label>SĐT</label><input name="phone" value="<?= e($u['phone']) ?>">
  <label>Quyền</label><select name="role"><option <?= $u['role']==='USER'?'selected':'' ?>>USER</option><option <?= $u['role']==='ADMIN'?'selected':'' ?>>ADMIN</option></select>
  <p><button class="btn">Lưu</button> <a href="./">Hủy</a></p>
</form>
<?php require ROOT.'/includes/footer.php';
