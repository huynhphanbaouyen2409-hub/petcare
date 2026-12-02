<?php
require_once __DIR__.'/../config/database.php';
if (!empty($_SESSION['user'])) redirect('user/dashboard.php');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $st = $pdo->prepare('SELECT * FROM users WHERE email=?'); $st->execute([trim($_POST['email'])]); $u = $st->fetch();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        if ($u['is_locked']) flash('Tài khoản đã bị khóa.', 'err');
        else {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id'=>$u['id'],'name'=>$u['full_name'],'role'=>$u['role']];
            redirect($u['role']==='ADMIN' ? 'admin/dashboard.php' : 'user/dashboard.php');
        }
    } else flash('Email hoặc mật khẩu không đúng.', 'err');
}
$area='public'; $title='Đăng nhập'; require ROOT.'/includes/header.php'; ?>
<form method="post" class="card auth">
  <h2>🐾 Đăng nhập</h2>
  <label>Email</label><input type="email" name="email" required>
  <label>Mật khẩu</label><input type="password" name="password" required>
  <p><button class="btn btn-pink">Đăng nhập</button></p>
  <p>Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
</form>
<?php require ROOT.'/includes/footer.php';
