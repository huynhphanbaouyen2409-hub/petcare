<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_login();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM pets WHERE id=? AND user_id=?')->execute([(int)$_POST['id'], me()]); flash('Đã xóa thú cưng.');
    } elseif (trim($_POST['name']) !== '') {
        $pdo->prepare('INSERT INTO pets(user_id,name,species,breed,birthday,weight,gender,avatar) VALUES(?,?,?,?,?,?,?,?)')
            ->execute(array_merge([me()], pet_data(), [upload('avatar')])); flash('Đã thêm thú cưng.');
    }
    redirect('user/pets/');
}
$st = $pdo->prepare('SELECT * FROM pets WHERE user_id=? ORDER BY id DESC'); $st->execute([me()]); $pets = $st->fetchAll();
$area='user'; $title='Thú cưng của tôi'; require ROOT.'/includes/header.php'; ?>
<h1>🐶 Thú cưng của tôi</h1>
<div class="grid">
<?php foreach ($pets as $p): ?>
  <div class="card pet-card">
    <img src="<?= img($p['avatar']) ?>" alt="">
    <h3><?= e($p['name']) ?></h3>
    <p><?= e($p['species']) ?> • <?= e($p['breed'] ?: 'Chưa rõ giống') ?><br>
       🎂 <?= dmy($p['birthday']) ?> • ⚖️ <?= e($p['weight'] ?? '—') ?> kg • <?= $p['gender']==='male'?'♂ Đực':'♀ Cái' ?></p>
    <div class="acts">
      <a class="btn btn-sm btn-mint" href="../health/?pet_id=<?= $p['id'] ?>">Hồ sơ sức khỏe</a>
      <a class="btn btn-sm btn-lav" href="edit.php?id=<?= $p['id'] ?>">Sửa</a>
      <form method="post" class="inline" onsubmit="return confirm('Xóa thú cưng này?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn btn-sm btn-pink">Xóa</button></form>
    </div>
  </div>
<?php endforeach; if (!$pets) echo '<p class="muted">Bạn chưa có thú cưng nào.</p>'; ?>
</div>
<h2>➕ Thêm thú cưng mới</h2>
<?php $pet = []; include ROOT.'/includes/pet_form.php'; ?>
<?php require ROOT.'/includes/footer.php';
