<?php
require_once __DIR__.'/config/database.php';
$area='public'; $title='Trang chủ';
// Hiện ảnh thật nếu bạn bỏ file vào assets/images/, chưa có thì hiện biểu tượng thay thế
function pic($file,$emoji){
    return file_exists(ROOT.'/assets/images/'.$file) ? '<img src="'.url('assets/images/'.$file).'" alt="">' : '<div class="ph">'.$emoji.'</div>';
}
$posts = $pdo->query("SELECT * FROM rescue_posts WHERE status='approved' ORDER BY id DESC LIMIT 3")->fetchAll();
$care = [['care-1.jpg','Tắm & spa thư giãn','Nước ấm, sữa tắm dịu nhẹ, sấy khô cẩn thận.'],
         ['care-2.jpg','Chăm sóc móng ','Cắt và mài móng an toàn cho thú cưng.'],
         ['care-3.jpg','Cắt tỉa tạo kiểu','Tạo kiểu theo giống, vệ sinh móng và tai.'],
         ['care-4.jpg','Vệ sinh tai','Làm sạch tai, phòng viêm nhiễm tai cho thứ cưng.']];
$stories = [['Mít','🐕','story-1.jpg','được cứu từ bãi đất trống ở Sơn Trà','Mít bị bỏ rơi khi mới 2 tháng tuổi, gầy yếu và nhiễm ve. Sau 3 tuần điều trị và tiêm phòng tại PETCARE, bé đã khỏe mạnh và có gia đình mới.','Nhận nuôi bởi gia đình chị Lan, quận Hải Châu – 10/2026'],
            ['Bơ','🐈','story-2.jpg','chú mèo mắc kẹt dưới gầm cầu','Bơ được tình nguyện viên đưa về sau cơn mưa lớn. Nhờ cộng đồng chia sẻ bài đăng cứu hộ, chỉ 5 ngày sau Bơ đã tìm được chủ mới.','Nhận nuôi bởi anh Minh, quận Thanh Khê – 09/2026'],
            ['Lu','🐶','story-3.jpg','từ chú chó lạc thành thành viên của gia đình','Lu bị lạc nhiều ngày, không ai nhận. Sau khi được chăm sóc và huấn luyện cơ bản, Lu về với một gia đình có hai bạn nhỏ.','Nhận nuôi bởi gia đình cô Hà, quận Sơn Trà – 11/2026']];
require ROOT.'/includes/header.php'; ?>
<section class="hx">
  <div>
    <span class="hx-tag">Chúng tôi yêu thú cưng 🐶</span>
    <h1>Sẵn sàng chăm sóc<br>bé <em>Pet</em> của bạn</h1>
    <p>Mùa hè đến rồi, thú cưng cũng cần được chăm sóc đặc biệt. PETCARE giúp bạn quản lý hồ sơ sức khỏe, đặt lịch spa theo tuần và kết nối cộng đồng cứu hộ tại Đà Nẵng.</p>
    <div class="hx-btns"><a class="btn btn-coral" href="<?= url('user/bookings/') ?>">Bắt đầu ngay</a><a class="play" href="#stories" title="Xem câu chuyện">▶</a></div>
  </div>
  <div class="hx-art">
    <span class="spark" style="top:10px;left:10px">✦</span><span class="spark" style="bottom:0;right:0;color:#f7a7b4;font-size:34px">✦</span>
    <div class="hx-circle"><?= pic('hero.png','🐕') ?></div>
    <div class="float f1"><b>Tư vấn giống loài</b>Bác sĩ PETCARE tư vấn miễn phí giống chó, mèo phù hợp với gia đình bạn.</div>
    <div class="float f2"><b>✂️ Dịch vụ </b>Cho chó & mèo</div>
  </div>
</section>
<div class="sv3">
  <div class="sv p"><div class="ic">📓</div><h3>Sổ sức khỏe thú cưng</h3><p>Theo dõi lịch tiêm phòng, tẩy giun, cân nặng và hồ sơ khám bệnh dễ dàng.</p></div>
  <div class="sv r"><div class="ic">🐾</div><h3>Trợ lý AI tư vấn thú cưng </h3><p>Giải đáp nhanh mọi thắc mắc về dinh dưỡng, huấn luyện và sức khỏe của thú cưng.</p></div>
  <div class="sv b"><div class="ic">✂️</div><h3>Spa & cắt tỉa lông</h3><p>Tắm, cắt tỉa, vệ sinh tai móng nhẹ nhàng với thợ chăm sóc giàu kinh nghiệm.</p></div>
</div>

<h2 class="sec-title">Một ngày chăm sóc tại PETCARE</h2>
<div class="gal"><?php foreach ($care as [$f,$t,$d]): ?>
  <figure><?= pic($f,'🐾') ?><figcaption><b><?= $t ?></b><br><small class="muted"><?= $d ?></small></figcaption></figure>
<?php endforeach; ?></div>

<style>
.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:44px}
.stats .stat{text-align:center;padding:28px 18px;border-radius:24px;border:2px solid #fff;box-shadow:0 8px 22px rgba(123,92,196,.10);transition:.2s}
.stats .stat:hover{transform:translateY(-4px);box-shadow:0 12px 26px rgba(123,92,196,.16)}
.stats .ic{display:grid;place-items:center;width:54px;height:54px;margin:0 auto 12px;border-radius:50%;background:#fff;font-size:26px;box-shadow:0 4px 10px rgba(0,0,0,.08)}
.stats b{display:block;font-family:'Fraunces',serif;font-size:38px;line-height:1.1;color:#4a1f14}
.stats small{display:block;margin-top:8px;color:#7a6f8f;font-size:14px}
@media(max-width:800px){.stats{grid-template-columns:1fr}}
</style>

<div class="stats">
  <div class="stat s1"><span class="ic">🐾</span><b>1.200+</b><small>Lượt thú cưng được chăm sóc</small></div>
  <div class="stat s2"><span class="ic">🏡</span><b>320+</b><small>Bé tìm được mái ấm mới</small></div>
  <div class="stat s3"><span class="ic">🕘</span><b>Thứ 2 – 7</b><small>Mở cửa 2 ca sáng & chiều</small></div>
</div>

<h2 class="sec-title" id="stories">Câu chuyện nhận nuôi từ cứu hộ</h2>
<?php foreach ($stories as [$n,$em,$f,$h,$tx,$by]): ?>
<article class="story card"><div class="story-img"><?= pic($f,$em) ?></div>
  <div><span class="badge b-green">Đã có mái ấm 🏡</span><h3><?= e($n) ?> – <?= e($h) ?></h3><p><?= e($tx) ?></p><small class="muted"><?= e($by) ?></small></div></article>
<?php endforeach; ?>

<h2 class="sec-title">Đang chờ một mái ấm</h2>
<div class="grid">
<?php foreach ($posts as $p): ?>
  <div class="card"><span class="badge b-pink"><?= RESCUE_TYPE[$p['type']] ?></span><h3><?= e($p['title']) ?></h3><p>📍 <?= e($p['location']) ?></p><a href="<?= url('user/rescue/view.php?id='.$p['id']) ?>">Xem chi tiết →</a></div>
<?php endforeach; if (!$posts) echo '<p class="muted">Hiện chưa có tin cứu hộ.</p>'; ?>
</div>
<p style="text-align:center"><a class="btn btn-pink" href="<?= url('user/rescue/') ?>">Xem tất cả & đăng tin cứu hộ</a></p>
<?php require ROOT.'/includes/footer.php';
