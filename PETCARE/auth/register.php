<?php
require_once __DIR__.'/../config/database.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['full_name']); $email=trim($_POST['email']); $phone=trim($_POST['phone']); $pw=$_POST['password'];
    $chk = $pdo->prepare('SELECT id FROM users WHERE email=?'); $chk->execute([$email]);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) flash('Email không hợp lệ.','err');
    elseif (strlen($pw) < 6) flash('Mật khẩu tối thiểu 6 ký tự.','err');
    elseif ($pw !== $_POST['password2']) flash('Mật khẩu nhập lại không khớp.','err');
    elseif ($chk->fetch()) flash('Email đã được đăng ký.','err');
    else {
        $pdo->prepare("INSERT INTO users(full_name,email,phone,password,role) VALUES(?,?,?,?,'USER')")->execute([$name,$email,$phone,password_hash($pw,PASSWORD_DEFAULT)]);
        flash('Đăng ký thành công, hãy đăng nhập!'); redirect('auth/login.php');
    }
}
$area='public'; $title='Đăng ký'; require ROOT.'/includes/header.php'; ?>
<form method="post" class="card auth">
  <h2>🐾 Đăng ký</h2>
  <label>Họ tên</label><input name="full_name" required>
  <label>Email</label><input type="email" name="email" required>
  <label>Số điện thoại</label><input name="phone">
  <label>Mật khẩu</label><input type="password" name="password" required>
  <label>Nhập lại mật khẩu</label><input type="password" name="password2" required>
  <p><button class="btn btn-pink">Tạo tài khoản</button></p>
  <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
</form>
<?php require ROOT.'/includes/footer.php';
