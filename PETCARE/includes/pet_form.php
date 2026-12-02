<?php $p = $pet ?? []; ?>
<form method="post" enctype="multipart/form-data" class="card">
  <label>Tên thú cưng</label><input name="name" required value="<?= e($p['name'] ?? '') ?>">
  <label>Loài</label><select name="species"><?php foreach (['Chó','Mèo','Khác'] as $s): ?><option <?= ($p['species'] ?? '')===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select>
  <label>Giống</label><input name="breed" value="<?= e($p['breed'] ?? '') ?>">
  <label>Ngày sinh</label><input type="date" name="birthday" max="<?= date('Y-m-d') ?>" value="<?= e($p['birthday'] ?? '') ?>">
  <label>Cân nặng (kg)</label><input type="number" step="0.1" min="0" name="weight" value="<?= e($p['weight'] ?? '') ?>">
  <label>Giới tính</label><select name="gender"><option value="male" <?= ($p['gender'] ?? '')==='male'?'selected':'' ?>>Đực</option><option value="female" <?= ($p['gender'] ?? '')==='female'?'selected':'' ?>>Cái</option></select>
  <label>Ảnh đại diện</label><input type="file" name="avatar" accept="image/*">
  <p><button class="btn">Lưu thú cưng</button></p>
</form>
