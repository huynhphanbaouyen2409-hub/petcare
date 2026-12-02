<?php $u = $_SESSION['user'] ?? null; ?>
<header class="navbar"><div class="nav-in">
  <a class="logo" href="<?= url('index.php') ?>">🐾 PETCARE</a>
  <nav>
    <a href="<?= url('index.php') ?>">Trang chủ</a>
    <a href="<?= url('user/pets/') ?>">Thú cưng của tôi</a>
    <a href="<?= url('user/services/') ?>">Dịch vụ</a>
    <a href="<?= url('user/bookings/') ?>">Đặt lịch</a>
    <a href="<?= url('user/rescue/') ?>">Cứu hộ</a>
    <a href="<?= url('index.php#contact') ?>">Liên hệ</a>
  </nav>
  <div class="nav-user">
  <?php if ($u): ?>
    <?php if ($u['role']==='ADMIN'): ?><a class="btn btn-sm btn-lav" href="<?= url('admin/dashboard.php') ?>">Quản trị</a><?php endif; ?>
    <a href="<?= url('user/dashboard.php') ?>">Xin chào, <?= e($u['name']) ?></a>
    <a class="btn btn-sm btn-out" href="<?= url('auth/logout.php') ?>">Đăng xuất</a>
  <?php else: ?>
    <a href="<?= url('auth/register.php') ?>">Đăng ký</a>
    <a class="btn btn-sm" href="<?= url('auth/login.php') ?>">Đăng nhập</a>
  <?php endif; ?>
  </div>
</div></header>
