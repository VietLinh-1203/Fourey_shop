// FOUREYSHOP - JavaScript chính
(function () {
  const BASE = window.BASE_URL || document.querySelector('meta[name="base-url"]')?.content || '';

  // ---- Dropdown danh mục: mở khi hover (CSS), click chỉ để hỗ trợ mobile ----
  const catBtn = document.getElementById('catBtn');
  const catMenu = document.getElementById('catMenu');
  const catWrap = document.querySelector('.cat-dropdown');
  if (catBtn && catWrap) {
    catBtn.addEventListener('click', (e) => { e.stopPropagation(); catWrap.classList.toggle('open'); });
    document.addEventListener('click', (e) => { if (!catWrap.contains(e.target)) catWrap.classList.remove('open'); });
  }

  // ---- Toast ----
  const toast = document.getElementById('toast');
  window.showToast = function (msg) {
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add('show');
    clearTimeout(window.__t);
    window.__t = setTimeout(() => toast.classList.remove('show'), 2200);
  };

  // ---- Cập nhật badge giỏ hàng ----
  function setBadge(count) {
    const b = document.getElementById('cartBadge');
    if (!b) return;
    b.textContent = count > 99 ? '99+' : count;
    b.style.display = count > 0 ? 'flex' : 'none';
  }

  // ---- Thêm vào giỏ (AJAX) ----
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-add-to-cart]');
    if (!btn) return;
    e.preventDefault();
    const id = btn.getAttribute('data-add-to-cart');
    const qtyInput = document.getElementById('qtyInput');
    const quantity = qtyInput ? parseInt(qtyInput.value) || 1 : 1;
    const fd = new FormData();
    fd.append('id', id);
    fd.append('quantity', quantity);
    fetch(window.CART_ADD_URL, { method: 'POST', body: fd })
      .then((r) => r.json())
      .then((res) => {
        if (res.ok) { setBadge(res.count); showToast(res.message); }
        else showToast(res.message || 'Có lỗi xảy ra');
      })
      .catch(() => showToast('Lỗi kết nối'));
  });

  // ---- Mua ngay: thêm vào giỏ rồi chuyển sang trang đặt hàng ----
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-buy-now]');
    if (!btn) return;
    e.preventDefault();
    const id = btn.getAttribute('data-buy-now');
    const qtyInput = document.getElementById('qtyInput');
    const quantity = qtyInput ? parseInt(qtyInput.value) || 1 : 1;
    const fd = new FormData();
    fd.append('id', id);
    fd.append('quantity', quantity);
    fetch(window.CART_ADD_URL, { method: 'POST', body: fd })
      .then((r) => r.json())
      .then((res) => {
        if (res.ok) {
          setBadge(res.count);
          window.location.href = (BASE ? BASE + '/' : '') + 'checkout';
        } else {
          showToast(res.message || 'Không thêm được vào giỏ');
        }
      })
      .catch(() => showToast('Lỗi kết nối'));
  });

  // ---- Số lượng trên trang chi tiết ----
  const qtyInput = document.getElementById('qtyInput');
  if (qtyInput) {
    document.querySelectorAll('[data-qty]').forEach((b) => {
      b.addEventListener('click', () => {
        let v = parseInt(qtyInput.value) || 1;
        v += b.dataset.qty === 'plus' ? 1 : -1;
        qtyInput.value = Math.max(1, v);
      });
    });
  }

  // ---- Gallery ảnh ----
  document.querySelectorAll('[data-thumb]').forEach((img) => {
    img.addEventListener('click', () => {
      document.getElementById('mainImg').src = img.src;
      document.querySelectorAll('[data-thumb]').forEach((t) => t.classList.remove('active'));
      img.classList.add('active');
    });
  });

  // ---- Cập nhật số lượng trong giỏ ----
  document.querySelectorAll('[data-cart-qty]').forEach((sel) => {
    sel.addEventListener('change', function () {
      const fd = new FormData();
      fd.append('id', this.dataset.cartQty);
      fd.append('quantity', this.value);
      fetch(window.CART_UPDATE_URL, { method: 'POST', body: fd })
        .then((r) => r.json())
        .then(() => location.reload());
    });
  });

  // ---- PC Builder (kiểu PCPartPicker) ----
  const builder = document.getElementById('pcBuilder');
  if (builder) {
    const totalEl = document.getElementById('builderTotal');
    const countEl = document.getElementById('builderCount');
    const wattEl = document.getElementById('builderWatt');
    const psuEl = document.getElementById('builderPsu');
    const addBtn = document.getElementById('builderAddCart');
    const rows = Array.from(builder.querySelectorAll('[data-row]'));
    const totalParts = rows.length;

    function format(n) { return n.toLocaleString('vi-VN') + 'đ'; }

    function recalc() {
      let total = 0, watt = 0, chosen = 0;
      rows.forEach((row) => {
        const sel = row.querySelector('select');
        const opt = sel.options[sel.selectedIndex];
        const price = parseInt(opt.dataset.price || '0');
        const priceCell = row.querySelector('[data-cell-price]');
        const chosenEl = row.querySelector('[data-chosen]');
        if (opt.value) {
          chosen++;
          watt += parseInt(row.dataset.watt || '0');
          total += price;
          priceCell.textContent = format(price);
          chosenEl.innerHTML = opt.dataset.image
            ? '<img src="' + opt.dataset.image + '" alt=""><span>' + opt.dataset.name + '</span>'
            : '<span>' + opt.dataset.name + '</span>';
        } else {
          priceCell.textContent = '—';
          chosenEl.innerHTML = '';
        }
      });
      totalEl.textContent = format(total);
      countEl.textContent = chosen + ' / ' + totalParts;
      wattEl.textContent = watt + ' W';
      // Nguồn đề xuất: công suất + 30% dự phòng, làm tròn lên bội số 50
      if (watt > 0) {
        const psu = Math.ceil((watt * 1.3) / 50) * 50;
        psuEl.textContent = psu + 'W trở lên';
      } else {
        psuEl.textContent = '—';
      }
      if (addBtn) addBtn.disabled = chosen === 0;
    }

    builder.querySelectorAll('select').forEach((s) =>
      s.addEventListener('change', recalc)
    );

    builder.querySelectorAll('[data-clear]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const sel = btn.closest('[data-row]').querySelector('select');
        sel.selectedIndex = 0;
        recalc();
      });
    });

    // Thêm tất cả linh kiện đã chọn vào giỏ hàng
    if (addBtn) {
      addBtn.addEventListener('click', async () => {
        const ids = [];
        rows.forEach((row) => {
          const sel = row.querySelector('select');
          if (sel.value) ids.push(sel.value);
        });
        if (!ids.length) return;
        addBtn.disabled = true;
        addBtn.textContent = 'Đang thêm...';
        let count = 0;
        for (const id of ids) {
          const fd = new FormData();
          fd.append('id', id);
          fd.append('quantity', 1);
          try {
            const res = await fetch(window.CART_ADD_URL, { method: 'POST', body: fd }).then((r) => r.json());
            if (res.ok) count = res.count;
          } catch (e) {}
        }
        const badge = document.getElementById('cartBadge');
        if (badge) { badge.textContent = count > 99 ? '99+' : count; badge.style.display = count > 0 ? 'flex' : 'none'; }
        showToast('Đã thêm ' + ids.length + ' linh kiện vào giỏ hàng');
        addBtn.textContent = '🛒 Thêm tất cả vào giỏ';
        addBtn.disabled = false;
      });
    }

    recalc();
  }
})();
