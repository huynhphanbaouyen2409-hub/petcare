<?php
require_once __DIR__.'/../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_login();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $pdo->prepare('UPDATE users SET full_name=?, phone=? WHERE id=?')->execute([trim($_POST['full_name']), trim($_POST['phone']), me()]);
    $_SESSION['user']['name'] = trim($_POST['full_name']);
    if ($_POST['password'] !== '') {
        if (strlen($_POST['password']) < 6) { flash('Mật khẩu tối thiểu 6 ký tự.','err'); redirect('user/profile.php'); }
        $pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($_POST['password'],PASSWORD_DEFAULT), me()]);
    }
    flash('Đã cập nhật hồ sơ.'); redirect('user/profile.php');
}
$st = $pdo->prepare('SELECT * FROM users WHERE id=?'); $st->execute([me()]); $u = $st->fetch();
$area='user'; $title='Hồ sơ cá nhân'; require ROOT.'/includes/header.php'; ?>
<h1>Hồ sơ cá nhân</h1>
<form method="post" class="card auth">
  <label>Email</label><input value="<?= e($u['email']) ?>" disabled>
  <label>Họ tên</label><input name="full_name" required value="<?= e($u['full_name']) ?>">
  <label>Số điện thoại</label><input name="phone" value="<?= e($u['phone']) ?>">
  <label>Mật khẩu mới (bỏ trống nếu không đổi)</label><input type="password" name="password">
  <p><button class="btn">Cập nhật</button></p>
</form>
<?php require ROOT.'/includes/footer.php';
