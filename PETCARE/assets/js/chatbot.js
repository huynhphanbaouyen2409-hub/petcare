(function () {
  const btn = document.getElementById('chat-btn'), box = document.getElementById('chat-box'),
        body = document.getElementById('chat-body'), form = document.getElementById('chat-form'),
        inp = document.getElementById('chat-input');
  const kb = [
    [/vaccine|tiêm|phòng/i, 'Chó thường cần tiêm phòng Care, Parvo, viêm gan, dại... tùy độ tuổi. Bạn nên đưa bé đến bác sĩ thú y để được tư vấn lịch phù hợp nhé! 🐶'],
    [/tắm|spa|lông/i, 'Chó nên tắm 2–4 tuần/lần, mèo ít hơn. Bạn có thể đặt lịch tắm & cắt tỉa ở mục Dịch vụ nhé!'],
    [/ăn|thức ăn/i, 'Hãy chọn thức ăn đúng độ tuổi và giống, chia nhỏ bữa, luôn có nước sạch. Tránh socola, hành, nho.'],
    [/giá|phí/i, 'Bảng giá chi tiết có ở mục Dịch vụ. Tắm từ 150.000đ, cắt tỉa từ 200.000đ.'],
    [/giun/i, 'Nên tẩy giun định kỳ 3 tháng/lần cho thú cưng trưởng thành.'],
    [/xin chào|hello|hi/i, 'Xin chào! 🐾 Mình có thể giúp gì cho bạn?']
  ];
  function add(text, who) {
    const d = document.createElement('div'); d.className = 'msg ' + who; d.textContent = text;
    body.appendChild(d); body.scrollTop = body.scrollHeight;
  }
  add('Xin chào! 🐾 Mình là PETCARE AI. Bạn cần mình hỗ trợ điều gì?', 'bot');
  btn.onclick = () => { box.hidden = !box.hidden; };
  form.onsubmit = (ev) => {
    ev.preventDefault();
    const q = inp.value.trim(); if (!q) return;
    add(q, 'me'); inp.value = '';
    const hit = kb.find(([re]) => re.test(q));
    setTimeout(() => add(hit ? hit[1] : 'Mình chưa hiểu rõ câu hỏi. Bạn hãy liên hệ bác sĩ thú y hoặc hotline 0900 000 001 nhé!', 'bot'), 400);
  };
})();
