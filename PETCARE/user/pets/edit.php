<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_login();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM pets WHERE id=? AND user_id=?'); $st->execute([$id, me()]); $pet = $st->fetch();
if (!$pet) redirect('user/pets/');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $av = upload('avatar');
    $sql = 'UPDATE pets SET name=?,species=?,breed=?,birthday=?,weight=?,gender=?'.($av?',avatar=?':'').' WHERE id=? AND user_id=?';
    $pdo->prepare($sql)->execute(array_merge(pet_data(), $av?[$av]:[], [$id, me()]));
    flash('Đã cập nhật.'); redirect('user/pets/');
}
$area='user'; $title='Sửa thú cưng'; require ROOT.'/includes/header.php'; ?>
<h1>✏️ Sửa thú cưng</h1>
<?php include ROOT.'/includes/pet_form.php'; ?>
<?php require ROOT.'/includes/footer.php';
