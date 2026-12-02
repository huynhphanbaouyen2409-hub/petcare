<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id=(int)$_POST['id'];
    if ($id === me()) flash('Không thể thao tác trên chính mình.','err');
    else {
        if ($_POST['a']==='lock') $pdo->prepare('UPDATE users SET is_locked=1-is_locked WHERE id=?')->execute([$id]);
        if ($_POST['a']==='del') $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
        flash('Đã cập nhật.');
    }
    redirect('admin/users/');
}
$users = $pdo->query('SELECT u.*, (SELECT COUNT(*) FROM pets WHERE user_id=u.id) npets FROM users u ORDER BY id')->fetchAll();
$area='admin'; $title='Quản lý người dùng'; require ROOT.'/includes/header.php'; ?>
<h1>👥 Quản lý người dùng</h1>
<div class="card table-wrap"><table><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>SĐT</th><th>Quyền</th><th>Thú cưng</th><th>Trạng thái</th><th></th></tr>
<?php foreach ($users as $u): ?><tr><td><?= $u['id'] ?></td><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['phone']) ?></td>
<td><span class="badge b-lav"><?= $u['role'] ?></span></td><td><?= $u['npets'] ?></td>
<td><?= $u['is_locked'] ? '<span class="badge b-pink">Đã khóa</span>' : '<span class="badge b-green">Hoạt động</span>' ?></td>
<td><a class="btn btn-sm btn-lav" href="edit.php?id=<?= $u['id'] ?>">Sửa</a>
<form method="post" class="inline"><input type="hidden" name="id" value="<?= $u['id'] ?>"><button name="a" value="lock" class="btn btn-sm"><?= $u['is_locked']?'Mở khóa':'Khóa' ?></button>
<button name="a" value="del" class="btn btn-sm btn-pink" onclick="return confirm('Xóa người dùng và toàn bộ dữ liệu?')">Xóa</button></form></td></tr><?php endforeach; ?></table></div>
<?php require ROOT.'/includes/footer.php';
