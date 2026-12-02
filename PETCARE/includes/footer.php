</main>
<?php if (($area ?? 'public') !== 'admin'): ?>
<footer id="contact" class="footer">
  <div><div class="logo">🐾 PETCARE</div>
    <p><i>“Yêu thương từng bước chân nhỏ.”</i></p>
    <p class="muted">Chăm sóc – Cứu hộ – Kết nối nhận nuôi thú cưng tại Đà Nẵng.</p></div>
  <div><b>Liên hệ</b><br>📍 123 Nguyễn Văn Linh, Q. Hải Châu, TP. Đà Nẵng<br>📞 0905 123 456<br>✉️ hello@petcare.vn</div>
  <div><b>Giờ làm việc</b><br>Thứ 2 – Thứ 7<br>Ca sáng: 08:00 – 11:30<br>Ca chiều: 13:30 – 17:00<br>Chủ nhật nghỉ</div>
  <div><b>Liên kết</b><br><a href="<?= url('user/services/') ?>">Dịch vụ</a><br><a href="<?= url('user/bookings/') ?>">Đặt lịch</a><br><a href="<?= url('user/rescue/') ?>">Cứu hộ & nhận nuôi</a></div>
</footer>
<div class="copy">© 2026 PETCARE – Đồ án cơ sở · Đà Nẵng</div>
<button id="chat-btn" title="Chat với PETCARE AI">💬</button>
<div id="chat-box" hidden>
  <div class="chat-head">🐾 <div><b>PETCARE AI</b><br><small>Trợ lý chăm sóc thú cưng</small></div><span class="badge b-green">Online</span></div>
  <div id="chat-body"></div>
  <form id="chat-form"><input id="chat-input" placeholder="Nhập câu hỏi của bạn..." autocomplete="off"><button class="btn btn-sm">➤</button></form>
  <small class="chat-note">Giao diện minh họa, trả lời theo từ khóa.</small>
</div>
<script src="<?= url('assets/js/chatbot.js') ?>"></script>
<?php endif; ?>
</body></html>
