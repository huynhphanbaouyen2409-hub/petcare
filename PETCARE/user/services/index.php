<?php
require_once __DIR__.'/../../config/database.php';
$services = $pdo->query('SELECT * FROM services WHERE is_active=1')->fetchAll();
$area='user'; $title='Dịch vụ'; require ROOT.'/includes/header.php'; ?>
<h1>🛁 Dịch vụ chăm sóc</h1>
<div class="grid">
<?php foreach ($services as $s): ?>
  <div class="card svc"><div class="ic"><?= e($s['icon']) ?></div><h3><?= e($s['name']) ?></h3><p><?= e($s['description']) ?></p>
  <p><b><?= money($s['price']) ?></b> • ⏱ <?= (int)$s['duration'] ?> phút</p>
  <a class="btn btn-sm btn-pink" href="../bookings/?service_id=<?= $s['id'] ?>">Đặt lịch</a></div>
<?php endforeach; ?>
</div>
<?php require ROOT.'/includes/footer.php';
