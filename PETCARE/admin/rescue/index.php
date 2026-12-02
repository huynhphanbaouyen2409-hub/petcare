<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id=(int)$_POST['id'];
    if ($_POST['a']==='del') $pdo->prepare('DELETE FROM rescue_posts WHERE id=?')->execute([$id]);
    elseif (in_array($_POST['a'],['approved','hidden'])) {
        $pdo->prepare('UPDATE rescue_posts SET status=? WHERE id=?')->execute([$_POST['a'],$id]);
        if ($_POST['a']==='approved') { $o=$pdo->prepare('SELECT user_id,title FROM rescue_posts WHERE id=?'); $o->execute([$id]); if($r=$o->fetch()) notify($pdo,$r['user_id'],'Bài "'.$r['title'].'" đã được duyệt.'); }
    }
    flash('Đã cập nhật bài đăng.'); redirect('admin/rescue/');
}
$list = $pdo->query('SELECT r.*, u.full_name FROM rescue_posts r JOIN users u ON u.id=r.user_id ORDER BY FIELD(r.status,"pending","approved","hidden"), r.id DESC')->fetchAll();
$lb=['pending'=>['Chờ duyệt','b-yellow'],'approved'=>['Đã duyệt','b-green'],'hidden'=>['Đã ẩn','b-pink']];
$area='admin'; $title='Quản lý cứu hộ'; require ROOT.'/includes/header.php'; ?>
<h1>🆘 Duyệt bài cứu hộ</h1>
<div class="card table-wrap"><table><tr><th>Loại</th><th>Tiêu đề</th><th>Người đăng</th><th>Địa điểm</th><th>Trạng thái</th><th></th></tr>
<?php foreach ($list as $r): ?><tr><td><?= RESCUE_TYPE[$r['type']] ?></td><td><?= e($r['title']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['location']) ?></td><td><span class="badge <?= $lb[$r['status']][1] ?>"><?= $lb[$r['status']][0] ?></span></td>
<td><form method="post"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button name="a" value="approved" class="btn btn-sm btn-mint">Duyệt</button> <button name="a" value="hidden" class="btn btn-sm">Ẩn</button> <button name="a" value="del" class="btn btn-sm btn-pink" onclick="return confirm('Xóa bài?')">Xóa</button></form></td></tr><?php endforeach; ?></table></div>
<?php require ROOT.'/includes/footer.php';
