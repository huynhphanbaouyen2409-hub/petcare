<?php
require_once __DIR__.'/../../config/database.php'; require_once ROOT.'/includes/auth_check.php'; require_login();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (($_POST['action'] ?? '') === 'cancel') {
        $pdo->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND user_id=? AND status IN('pending','confirmed')")->execute([(int)$_POST['id'], me()]);
        flash('Đã hủy lịch.');
    } else {
        $own = $pdo->prepare('SELECT id FROM pets WHERE id=? AND user_id=?'); $own->execute([(int)$_POST['pet_id'], me()]);
        $sv = $pdo->prepare('SELECT id FROM services WHERE id=? AND is_active=1'); $sv->execute([(int)$_POST['service_id']]);
        if (!$own->fetch() || !$sv->fetch()) flash('Dữ liệu không hợp lệ.','err');
        else {
            [$d, $k] = array_pad(explode('|', $_POST['slot'] ?? ''), 2, '');
            $valid = $d !== '' && strtotime($d) && date('Y-m-d', strtotime($d)) === $d && isset(SLOTS[$k]) && date('N', strtotime($d)) <= 6 && !slot_past($d, $k);
            if (!$valid) flash('Vui lòng chọn một ca còn trống trong lịch tuần.', 'err');
            elseif (slot_taken($pdo, $d, $k) >= SLOT_CAPACITY) flash('Ca này vừa có người đặt, vui lòng chọn ca khác.', 'err');
            else {
                $pdo->prepare('INSERT INTO bookings(user_id,pet_id,service_id,booking_date,booking_time,note) VALUES(?,?,?,?,?,?)')
                    ->execute([me(), (int)$_POST['pet_id'], (int)$_POST['service_id'], $d, SLOTS[$k][1], trim($_POST['note'])]);
                flash('Đặt lịch thành công, vui lòng chờ xác nhận!');
            }
        }
    }
    redirect('user/bookings/');
}
$pets = $pdo->prepare('SELECT id,name FROM pets WHERE user_id=?'); $pets->execute([me()]); $pets = $pets->fetchAll();
$services = $pdo->query('SELECT id,name,price FROM services WHERE is_active=1')->fetchAll();
$list = $pdo->prepare('SELECT b.*, p.name pet, s.name service FROM bookings b JOIN pets p ON p.id=b.pet_id JOIN services s ON s.id=b.service_id WHERE b.user_id=? ORDER BY b.booking_date DESC, b.booking_time DESC');
$list->execute([me()]); $list = $list->fetchAll();
$sel = (int)($_GET['service_id'] ?? 0);
$week = isset($_GET['week']) ? max(0, min(4, (int)$_GET['week'])) : (date('N') == 7 ? 1 : 0);
$mon = week_monday($week);
$days = []; for ($i = 0; $i < 6; $i++) $days[] = strtotime("+$i day", $mon);
$taken = [];
$tk = $pdo->prepare("SELECT booking_date, booking_time, user_id FROM bookings WHERE booking_date BETWEEN ? AND ? AND status<>'cancelled'");
$tk->execute([date('Y-m-d', $days[0]), date('Y-m-d', $days[5])]);
foreach ($tk->fetchAll() as $r) {
    $sk = slot_key($r['booking_time']); if (!$sk) continue;
    $key = $r['booking_date'].'|'.$sk;
    $taken[$key]['n'] = ($taken[$key]['n'] ?? 0) + 1;
    if ($r['user_id'] == me()) $taken[$key]['mine'] = true;
}
$area='user'; $title='Đặt lịch'; require ROOT.'/includes/header.php'; ?>
<h1>📅 Đặt lịch dịch vụ</h1>
<?php if (!$pets): ?><div class="alert err">Bạn cần <a href="../pets/">thêm thú cưng</a> trước khi đặt lịch.</div><?php else: ?>
<form method="post" class="card">
  <div class="cols">
    <div><label>1. Chọn thú cưng</label><select name="pet_id"><?php foreach ($pets as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['name']) ?></option><?php endforeach; ?></select></div>
    <div><label>2. Chọn dịch vụ</label><select name="service_id"><?php foreach ($services as $s): ?><option value="<?= $s['id'] ?>" <?= $sel==$s['id']?'selected':'' ?>><?= e($s['name']) ?> – <?= money($s['price']) ?></option><?php endforeach; ?></select></div>
  </div>
  <label>3. Chọn ca mong muốn trong tuần (Thứ 2 – Thứ 7)</label>
  <div class="week-nav">
    <span><?php if ($week > 0): ?><a class="btn btn-sm btn-out" href="?week=<?= $week-1 ?>&service_id=<?= $sel ?>">← Tuần trước</a><?php endif; ?></span>
    <b>Tuần <?= date('d/m', $days[0]) ?> – <?= date('d/m/Y', $days[5]) ?></b>
    <span><?php if ($week < 4): ?><a class="btn btn-sm btn-out" href="?week=<?= $week+1 ?>&service_id=<?= $sel ?>">Tuần sau →</a><?php endif; ?></span>
  </div>
  <div class="table-wrap"><table class="week">
    <tr><th></th><?php foreach ($days as $i => $ts): ?><th>Thứ <?= $i+2 ?><br><small><?= date('d/m', $ts) ?></small></th><?php endforeach; ?></tr>
    <?php foreach (SLOTS as $k => [$sname, $stime, $srange]): ?>
    <tr><th><?= $sname ?><br><small><?= $srange ?></small></th>
      <?php foreach ($days as $ts): $d = date('Y-m-d', $ts); $info = $taken["$d|$k"] ?? []; ?>
      <td>
        <?php if (slot_past($d, $k)): ?><span class="slot past">Đã qua</span>
        <?php elseif (!empty($info['mine'])): ?><span class="slot mine">Bạn đã đặt</span>
        <?php elseif (($info['n'] ?? 0) >= SLOT_CAPACITY): ?><span class="slot full">Đã có người đặt</span>
        <?php else: ?><label class="slot free"><input type="radio" name="slot" value="<?= $d.'|'.$k ?>" required> Còn trống</label>
        <?php endif; ?>
      </td>
      <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <label>4. Ghi chú</label><textarea name="note" rows="2"></textarea>
  <p><button class="btn btn-pink">5. Xác nhận đặt lịch</button></p>
</form>
<?php endif; ?>
<h2>Lịch của tôi</h2>
<div class="card table-wrap"><table>
  <tr><th>Ngày giờ</th><th>Thú cưng</th><th>Dịch vụ</th><th>Ghi chú</th><th>Trạng thái</th><th></th></tr>
  <?php foreach ($list as $b): ?><tr>
    <td><?= dmy($b['booking_date']) ?> – <?= slot_label($b['booking_time']) ?></td><td><?= e($b['pet']) ?></td><td><?= e($b['service']) ?></td><td><?= e($b['note']) ?></td><td><?= bk_badge($b['status']) ?></td>
    <td><?php if (in_array($b['status'], ['pending','confirmed'])): ?><form method="post" class="inline" onsubmit="return confirm('Hủy lịch này?')"><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn btn-sm btn-pink">Hủy</button></form><?php endif; ?></td>
  </tr><?php endforeach; if (!$list) echo '<tr><td colspan="6" class="muted">Chưa có lịch đặt.</td></tr>'; ?>
</table></div>
<?php require ROOT.'/includes/footer.php';
