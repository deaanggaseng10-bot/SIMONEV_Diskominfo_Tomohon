/* SIMONEV — JavaScript pendukung */
document.addEventListener('DOMContentLoaded', function () {
  /* Toast (pesan sementara di bawah layar) */
  window.toast = function (m, err) {
    const t = document.getElementById('ts'); if (!t) return;
    t.textContent = m; t.classList.toggle('err', !!err); t.style.opacity = 1;
    clearTimeout(window._t); window._t = setTimeout(function () { t.style.opacity = 0; }, 3500);
  };
  const ts = document.getElementById('ts');
  if (ts && ts.dataset.msg) window.toast(ts.dataset.msg, ts.dataset.err === '1');

  /* Animasi progress bar */
  document.querySelectorAll('.progress-x .bar[data-width]').forEach(function (b) {
    const w = b.dataset.width;
    b.style.width = '0%';
    requestAnimationFrame(function () { setTimeout(function () { b.style.width = w + '%'; }, 60); });
  });

  /* Isi nilai form dari objek (untuk modal edit / old input) */
  function isiForm(form, data) {
    Object.keys(data || {}).forEach(function (nama) {
      const el = form.elements[nama];
      if (!el || el.type === 'file' || el.type === 'password' || nama === '_token' || nama === '_method') return;
      const nilai = data[nama];
      if (el.type === 'checkbox') { el.checked = (nilai === true || nilai === 1 || nilai === '1' || nilai === 'on'); return; }
      el.value = (nilai === null || nilai === undefined) ? '' : nilai;
    });
    form.querySelectorAll('select').forEach(function (s) { s.dispatchEvent(new Event('change')); });
  }

  /* Modal CRUD generik: tombol membawa data-mode, data-action, data-item */
  document.querySelectorAll('.crud-modal').forEach(function (modalEl) {
    const form = modalEl.querySelector('form');
    const judul = modalEl.querySelector('.modal-title');
    const spoof = form.querySelector('input[name="_method"]');
    const modeInput = form.querySelector('input[name="_mode"]');
    const actionInput = form.querySelector('input[name="_action"]');

    function siapkan(mode, action, item, teksJudul, pertahankanError) {
      form.reset();
      if (!pertahankanError) {
        form.querySelectorAll('.is-invalid').forEach(function (e) { e.classList.remove('is-invalid'); });
        form.querySelectorAll('.invalid-feedback').forEach(function (e) { e.remove(); });
      }
      form.action = action;
      if (spoof) { spoof.disabled = (mode !== 'edit'); spoof.value = 'PUT'; }
      if (modeInput) modeInput.value = mode;
      if (actionInput) actionInput.value = action;
      if (judul && teksJudul) judul.textContent = teksJudul;
      modalEl.querySelectorAll('[data-edit-only]').forEach(function (e) { e.classList.toggle('d-none', mode !== 'edit'); });
      modalEl.querySelectorAll('[data-create-only]').forEach(function (e) { e.classList.toggle('d-none', mode === 'edit'); });
      // atribut required untuk kata sandi/berkas hanya saat tambah
      modalEl.querySelectorAll('[data-required-create]').forEach(function (e) { e.required = (mode !== 'edit'); });
      modalEl.querySelectorAll('[data-lock-edit]').forEach(function (e) { e.disabled = false; });
      if (mode === 'edit') isiForm(form, item);
      else isiForm(form, item || {});
      if (mode === 'edit') modalEl.querySelectorAll('[data-lock-edit]').forEach(function (e) { e.disabled = true; });
    }

    modalEl.addEventListener('show.bs.modal', function (ev) {
      const btn = ev.relatedTarget;
      if (!btn) return; // dibuka lewat skrip (setelah validasi gagal)
      const mode = btn.dataset.mode || 'create';
      const item = btn.dataset.item ? JSON.parse(btn.dataset.item) : {};
      siapkan(mode, btn.dataset.action, item, btn.dataset.title);
    });

    // Validasi server gagal -> buka kembali modal dengan input lama
    const old = window.__OLD;
    if (old && old._modal === modalEl.id) {
      siapkan(old._mode || 'create', old._action || form.dataset.createAction, old, null, true);
      if (old._mode === 'edit' && judul) judul.textContent = judul.dataset.editTitle || judul.textContent;
      new bootstrap.Modal(modalEl).show();
    }
  });

  /* Dropdown bergantung: target mengikuti kegiatan yang dipilih */
  document.querySelectorAll('select[data-filter-target]').forEach(function (kegiatan) {
    const target = document.querySelector(kegiatan.dataset.filterTarget);
    if (!target) return;
    function saring() {
      const id = kegiatan.value;
      let adaTerpilih = false;
      Array.from(target.options).forEach(function (o) {
        if (!o.value) return;
        const cocok = o.dataset.kegiatan === id;
        o.hidden = !cocok; o.disabled = !cocok;
        if (cocok && o.selected) adaTerpilih = true;
      });
      if (!adaTerpilih) target.value = '';
    }
    kegiatan.addEventListener('change', saring);
    saring();
  });

  /* Konfirmasi hapus (modal) */
  const hapusModal = document.getElementById('hapusModal');
  if (hapusModal) {
    hapusModal.addEventListener('show.bs.modal', function (ev) {
      const b = ev.relatedTarget;
      hapusModal.querySelector('form').action = b.dataset.action;
      hapusModal.querySelector('.hapus-nama').textContent = b.dataset.nama || 'data ini';
    });
  }

  /* Tombol cetak */
  document.querySelectorAll('[data-print]').forEach(function (b) { b.addEventListener('click', function () { window.print(); }); });

  /* Pratinjau gambar dokumentasi */
  const previewModal = document.getElementById('previewModal');
  if (previewModal) {
    previewModal.addEventListener('show.bs.modal', function (ev) {
      const b = ev.relatedTarget;
      previewModal.querySelector('.modal-title').textContent = b.dataset.judul;
      previewModal.querySelector('.preview-body').innerHTML = '';
      const url = b.dataset.url;
      if (b.dataset.tipe === 'pdf') {
        const f = document.createElement('iframe'); f.src = url; f.style.cssText = 'width:100%;height:75vh;border:0';
        previewModal.querySelector('.preview-body').appendChild(f);
      } else {
        const i = document.createElement('img'); i.src = url; i.className = 'img-fluid rounded';
        previewModal.querySelector('.preview-body').appendChild(i);
      }
    });
  }
});
