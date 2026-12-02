<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT r.*, u.full_name FROM rescue_posts r JOIN users u ON u.id=r.user_id WHERE r.id=? AND r.status='approved'"); $st->execute([$id]); $p = $st->fetch();
if (!$p) redirect('user/rescue/');
if ($_SERVER['REQUEST_METHOD']==='POST' && trim($_POST['content']) !== '') {
    require_login();
    $pdo->prepare('INSERT INTO comments(post_id,user_id,content) VALUES(?,?,?)')->execute([$id, me(), trim($_POST['content'])]);
    redirect('user/rescue/view.php?id='.$id);
}
$cm = $pdo->prepare('SELECT c.*, u.full_name FROM comments c JOIN users u ON u.id=c.user_id WHERE post_id=? ORDER BY c.id'); $cm->execute([$id]); $cm = $cm->fetchAll();
$area='user'; $title=$p['title']; require ROOT.'/includes/header.php'; ?>
<a href="./">← Quay lại</a>
<div class="card"><span class="badge b-pink"><?= RESCUE_TYPE[$p['type']] ?></span><h1><?= e($p['title']) ?></h1>
<?php if ($p['image']): ?><img src="<?= img($p['image']) ?>" style="max-width:100%;max-height:360px;border-radius:12px"><?php endif; ?>
<p><?= nl2br(e($p['content'])) ?></p><p>📍 <?= e($p['location']) ?> • 📞 <?= e($p['contact']) ?><br><small class="muted">Đăng bởi <?= e($p['full_name']) ?> – <?= dmy($p['created_at']) ?></small></p></div>
<h3>💬 Bình luận (<?= count($cm) ?>)</h3>
<?php foreach ($cm as $c): ?><div class="card"><b><?= e($c['full_name']) ?></b> <small class="muted"><?= dmy($c['created_at']) ?></small><br><?= e($c['content']) ?></div><?php endforeach; ?>
<?php if (!empty($_SESSION['user'])): ?><form method="post" class="card"><textarea name="content" rows="2" maxlength="500" required placeholder="Viết bình luận..."></textarea><p><button class="btn btn-sm">Gửi</button></p></form>
<?php else: ?><p><a href="<?= url('auth/login.php') ?>">Đăng nhập</a> để bình luận.</p><?php endif; ?>
<?php require ROOT.'/includes/footer.php';
