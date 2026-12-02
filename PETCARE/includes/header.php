<?php $area = $area ?? 'public'; $title = $title ?? 'PETCARE'; ?>
<!DOCTYPE html>
<html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> | PETCARE</title>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500&family=Nunito:wght@700;800&family=Fraunces:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= url('assets/css/'.($area==='admin'?'admin':'user').'.css') ?>">
</head><body class="area-<?= $area ?>">
<?php if ($area === 'admin') { include ROOT.'/includes/sidebar.php'; echo '<main class="admin-main">'; }
else { include ROOT.'/includes/navbar.php'; echo '<main class="container">'; }
echo flash();
