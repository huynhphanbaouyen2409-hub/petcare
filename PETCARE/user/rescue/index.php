<?php
require_once __DIR__.'/../../config/database.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_once ROOT.'/includes/auth_check.php'; require_login();
    $t = array_key_exists($_POST['type'], RESCUE_TYPE) ? $_POST['type'] : 'rescue';
    $pdo->prepare('INSERT INTO rescue_posts(user_id,type,title,content,location,contact,image) VALUES(?,?,?,?,?,?,?)')
        ->execute([me(),$t,trim($_POST['title']),trim($_POST['content']),trim($_POST['location']),trim($_POST['contact']),upload('image')]);
    flash('Đã gửi bài, chờ Admin kiểm duyệt trước khi hiển thị.'); redirect('user/rescue/');
}
$type = $_GET['type'] ?? '';
$sql = "SELECT r.*, u.full_name FROM rescue_posts r JOIN users u ON u.id=r.user_id WHERE r.status='approved'".($type && isset(RESCUE_TYPE[$type]) ? ' AND r.type='.$pdo->quote($type) : '').' ORDER BY r.id DESC';
$posts = $pdo->query($sql)->fetchAll();
$area='user'; $title='Cứu hộ'; require ROOT.'/includes/header.php'; ?>
<h1>🆘 Hỗ trợ cứu hộ</h1>
<p><a class="btn btn-sm btn-out" href="?">Tất cả</a> <?php foreach (RESCUE_TYPE as $k=>$l): ?><a class="btn btn-sm btn-out" href="?type=<?= $k ?>"><?= $l ?></a> <?php endforeach; ?></p>
<div class="grid">
<?php foreach ($posts as $p): ?>
  <div class="card"><?php if ($p['image']): ?><img src="<?= img($p['image']) ?>" style="width:100%;height:170px;object-fit:cover;border-radius:12px"><?php endif; ?>
  <span class="badge b-pink"><?= RESCUE_TYPE[$p['type']] ?></span><h3><?= e($p['title']) ?></h3>
  <p>📍 <?= e($p['location']) ?><br>📞 <?= e($p['contact']) ?></p><a href="view.php?id=<?= $p['id'] ?>">Chi tiết & bình luận →</a></div>
<?php endforeach; if (!$posts) echo '<p class="muted">Chưa có bài đăng.</p>'; ?>
</div>
<h2>📢 Đăng tin cứu hộ</h2>
<?php if (empty($_SESSION['user'])): ?><div class="alert err">Vui lòng <a href="<?= url('auth/login.php') ?>">đăng nhập</a> để đăng tin.</div><?php else: ?>
<form method="post" enctype="multipart/form-data" class="card">
  <label>Loại tin</label><select name="type"><?php foreach (RESCUE_TYPE as $k=>$l): ?><option value="<?= $k ?>"><?= $l ?></option><?php endforeach; ?></select>
  <label>Tiêu đề</label><input name="title" required>
  <label>Nội dung</label><textarea name="content" rows="3" required></textarea>
  <label>Địa điểm</label><input name="location"><label>Liên hệ</label><input name="contact">
  <label>Hình ảnh</label><input type="file" name="image" accept="image/*">
  <p><button class="btn btn-pink">Gửi bài</button></p>
</form><?php endif; ?>
<?php require ROOT.'/includes/footer.php';
