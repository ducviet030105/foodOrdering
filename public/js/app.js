/* Café – JS dùng chung: stepper số lượng, modal xác nhận, loading khi submit, vòng quay chọn món */
document.addEventListener('DOMContentLoaded', () => {
  // ----- Nút +/- số lượng -----
  document.querySelectorAll('.qty-pill').forEach((pill) => {
    const input = pill.querySelector('input');
    pill.querySelectorAll('[data-step]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const step = parseInt(btn.dataset.step, 10);
        const min = parseInt(input.min || '1', 10);
        const max = parseInt(input.max || '99', 10);
        input.value = Math.min(max, Math.max(min, (parseInt(input.value, 10) || min) + step));
      });
    });
  });

  // ----- Loading khi submit form (chống bấm nhiều lần) -----
  document.querySelectorAll('form[data-loading]').forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('button[type=submit], button:not([type])');
      if (btn && !btn.disabled) {
        setTimeout(() => {
          btn.disabled = true;
          btn.dataset.orig = btn.innerHTML;
          btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang xử lý...';
        }, 0);
      }
    });
  });

  // ----- Modal xác nhận xóa / hành động nguy hiểm -----
  const modalEl = document.getElementById('confirmModal');
  if (modalEl && window.bootstrap) {
    const modal = new bootstrap.Modal(modalEl);
    let pendingForm = null;
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
      form.addEventListener('submit', (e) => {
        if (form.dataset.confirmed === '1') return;
        e.preventDefault();
        pendingForm = form;
        modalEl.querySelector('.confirm-text').textContent = form.dataset.confirm;
        modal.show();
      });
    });
    modalEl.querySelector('.confirm-ok').addEventListener('click', () => {
      if (pendingForm) {
        pendingForm.dataset.confirmed = '1';
        modal.hide();
        pendingForm.requestSubmit();
      }
    });
  }

  initWheel();
});

/* ================= Vòng quay chọn món ngẫu nhiên ================= */
function initWheel() {
  const root = document.getElementById('spin');
  if (!root) return;

  const canvas = root.querySelector('canvas');
  const btn = root.querySelector('#spinBtn');
  const select = root.querySelector('#spinCategory');
  const resultBox = root.querySelector('#spinResult');
  const ctx = canvas.getContext('2d');
  const COLORS = ['#ff9800', '#ffe0b2', '#ffb74d', '#fff3e0', '#fb8c00', '#ffcc80', '#f57c00', '#ffd9a0'];
  let items = [];
  let rotation = 0;
  let spinning = false;

  const size = 600;
  canvas.width = size;
  canvas.height = size;

  async function load() {
    const url = new URL(root.dataset.url, window.location.origin);
    if (select && select.value) url.searchParams.set('category', select.value);
    try {
      const res = await fetch(url, { headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error('HTTP ' + res.status);
      items = (await res.json()).items || [];
    } catch (e) {
      items = [];
      resultBox.innerHTML = '<div class="alert alert-danger mb-0">Không tải được danh sách món. Vui lòng thử lại.</div>';
    }
    canvas.style.transition = 'none';
    rotation = 0;
    canvas.style.transform = 'rotate(0deg)';
    draw();
    btn.disabled = items.length < 2;
    if (items.length < 2 && items.length >= 0) {
      resultBox.innerHTML = '<div class="text-muted text-center">Cần ít nhất 2 món còn hàng để quay.</div>';
    } else {
      resultBox.innerHTML = '';
    }
  }

  function draw() {
    ctx.clearRect(0, 0, size, size);
    const n = items.length || 1;
    const seg = (2 * Math.PI) / n;
    const cx = size / 2;
    for (let i = 0; i < n; i++) {
      const start = -Math.PI / 2 + i * seg; // món 0 bắt đầu từ đỉnh, theo chiều kim đồng hồ
      ctx.beginPath();
      ctx.moveTo(cx, cx);
      ctx.arc(cx, cx, cx, start, start + seg);
      ctx.closePath();
      ctx.fillStyle = COLORS[i % COLORS.length];
      ctx.fill();
      ctx.strokeStyle = '#fff';
      ctx.lineWidth = 4;
      ctx.stroke();

      if (!items[i]) continue;
      ctx.save();
      ctx.translate(cx, cx);
      ctx.rotate(start + seg / 2);
      ctx.textAlign = 'right';
      ctx.fillStyle = i % 2 === 0 ? '#fff' : '#5d3a00';
      ctx.font = '600 26px Poppins, sans-serif';
      let label = items[i].name;
      if (label.length > 16) label = label.slice(0, 15) + '…';
      ctx.fillText(label, cx - 46, 9);
      ctx.font = '34px sans-serif';
      ctx.fillText(items[i].emoji, cx - 18 - ctx.measureText(label).width - 40, 12);
      ctx.restore();
    }
  }

  function spin() {
    if (spinning || items.length < 2) return;
    spinning = true;
    btn.disabled = true;
    resultBox.innerHTML = '';

    const n = items.length;
    const segDeg = 360 / n;
    const winner = Math.floor(Math.random() * n);
    // Đưa tâm ô thắng cuộc lên mũi tên ở đỉnh vòng quay.
    const target = 360 - (winner + 0.5) * segDeg;
    const current = ((rotation % 360) + 360) % 360;
    const delta = 360 * 6 + ((target - current + 360) % 360);
    rotation += delta;

    canvas.style.transition = 'transform 4.5s cubic-bezier(.12,.8,.12,1)';
    canvas.style.transform = `rotate(${rotation}deg)`;

    const done = () => {
      canvas.removeEventListener('transitionend', done);
      spinning = false;
      btn.disabled = false;
      showResult(items[winner]);
    };
    canvas.addEventListener('transitionend', done);
  }

  function showResult(item) {
    const token = document.querySelector('meta[name=csrf-token]').content;
    const media = item.image
      ? `<img src="${item.image}" alt="" class="rounded-4" style="width:96px;height:96px;object-fit:cover">`
      : `<div class="thumb" style="width:96px;height:96px;font-size:3.4rem">${item.emoji}</div>`;
    resultBox.innerHTML = `
      <div class="panel border border-warning-subtle d-flex gap-3 align-items-center flex-wrap">
        ${media}
        <div class="flex-grow-1">
          <div class="text-muted small">🎉 Hôm nay bạn nên ăn:</div>
          <div class="fw-bold fs-5"></div>
          <div class="price">${item.price}</div>
        </div>
        <div class="d-flex flex-column gap-2">
          <form method="POST" action="${item.add_url}">
            <input type="hidden" name="_token" value="${token}">
            <input type="hidden" name="quantity" value="1">
            <button class="btn btn-cafe w-100">Thêm vào giỏ</button>
          </form>
          <a class="btn btn-outline-cafe btn-sm" href="${item.url}">Xem chi tiết</a>
        </div>
      </div>`;
    resultBox.querySelector('.fw-bold').textContent = item.name; // textContent: chống XSS
  }

  btn.addEventListener('click', spin);
  if (select) select.addEventListener('change', load);
  load();
}
