<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_login();
$st = $pdo->prepare('SELECT * FROM pets WHERE user_id=?'); $st->execute([me()]); $pets = $st->fetchAll();
if (!$pets) { flash('Hãy thêm thú cưng trước.','err'); redirect('user/pets/'); }
$pet = $pets[0]; foreach ($pets as $p) if ($p['id'] == ($_GET['pet_id'] ?? 0)) $pet = $p;
$pid = (int)$pet['id'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $a = $_POST['action'];
    if ($a === 'rec') {
        $w = $_POST['weight'] !== '' ? $_POST['weight'] : null;
        $pdo->prepare('INSERT INTO health_records(pet_id,record_date,title,note,weight) VALUES(?,?,?,?,?)')->execute([$pid,$_POST['record_date'],trim($_POST['title']),trim($_POST['note']),$w]);
        if ($w) $pdo->prepare('UPDATE pets SET weight=? WHERE id=?')->execute([$w,$pid]);
    } elseif ($a === 'vac') {
        $pdo->prepare('INSERT INTO vaccinations(pet_id,vaccine_name,given_date,next_due_date) VALUES(?,?,?,?)')->execute([$pid,trim($_POST['vaccine_name']),$_POST['given_date'],$_POST['next_due_date'] ?: null]);
    } elseif ($a === 'delrec') $pdo->prepare('DELETE FROM health_records WHERE id=? AND pet_id=?')->execute([(int)$_POST['id'],$pid]);
    elseif ($a === 'delvac') $pdo->prepare('DELETE FROM vaccinations WHERE id=? AND pet_id=?')->execute([(int)$_POST['id'],$pid]);
    flash('Đã cập nhật hồ sơ sức khỏe.'); redirect('user/health/?pet_id='.$pid);
}
$recs = $pdo->prepare('SELECT * FROM health_records WHERE pet_id=? ORDER BY record_date DESC'); $recs->execute([$pid]); $recs = $recs->fetchAll();
$vacs = $pdo->prepare('SELECT * FROM vaccinations WHERE pet_id=? ORDER BY given_date DESC'); $vacs->execute([$pid]); $vacs = $vacs->fetchAll();
$area='user'; $title='Hồ sơ sức khỏe'; require ROOT.'/includes/header.php'; ?>
<h1>💊 Hồ sơ sức khỏe: <?= e($pet['name']) ?></h1>
<form method="get"><select name="pet_id" onchange="this.form.submit()" style="max-width:260px"><?php foreach ($pets as $p): ?><option value="<?= $p['id'] ?>" <?= $p['id']==$pid?'selected':'' ?>><?= e($p['name']) ?></option><?php endforeach; ?></select></form>
<div class="cols" style="margin-top:18px">
  <div class="card" style="background:var(--yellow)"><h3>💉 Lịch tiêm phòng</h3>
    <table><tr><th>Vắc-xin</th><th>Ngày tiêm</th><th>Hạn tới</th><th></th></tr>
    <?php foreach ($vacs as $v): ?><tr><td><?= e($v['vaccine_name']) ?></td><td><?= dmy($v['given_date']) ?></td><td><?= dmy($v['next_due_date']) ?><br><?= vacc_badge($v['next_due_date']) ?></td>
    <td><form method="post" onsubmit="return confirm('Xóa?')"><input type="hidden" name="action" value="delvac"><input type="hidden" name="id" value="<?= $v['id'] ?>"><button class="btn btn-sm btn-pink">x</button></form></td></tr><?php endforeach; ?></table>
    <form method="post"><input type="hidden" name="action" value="vac">
      <label>Tên vắc-xin / thuốc tẩy giun</label><input name="vaccine_name" required>
      <label>Ngày thực hiện</label><input type="date" name="given_date" required>
      <label>Hạn lần tiếp theo</label><input type="date" name="next_due_date">
      <p><button class="btn btn-sm">Thêm</button></p></form>
  </div>
  <div class="card" style="background:var(--mint)"><h3>📋 Lịch sử khám & chăm sóc</h3>
    <?php foreach ($recs as $r): ?><p><b><?= dmy($r['record_date']) ?> – <?= e($r['title']) ?></b> <?= $r['weight'] ? '('.e($r['weight']).' kg)' : '' ?><br><?= e($r['note']) ?>
    <form method="post" class="inline" onsubmit="return confirm('Xóa?')"><input type="hidden" name="action" value="delrec"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-pink">x</button></form></p><?php endforeach; if(!$recs) echo '<p class="muted">Chưa có ghi chú.</p>'; ?>
    <form method="post"><input type="hidden" name="action" value="rec">
      <label>Ngày</label><input type="date" name="record_date" required>
      <label>Nội dung (khám, tẩy giun...)</label><input name="title" required>
      <label>Cân nặng (kg)</label><input type="number" step="0.1" name="weight">
      <label>Ghi chú tình trạng sức khỏe</label><textarea name="note" rows="2"></textarea>
      <p><button class="btn btn-sm btn-mint">Thêm</button></p></form>
  </div>
</div>
<?php require ROOT.'/includes/footer.php';
