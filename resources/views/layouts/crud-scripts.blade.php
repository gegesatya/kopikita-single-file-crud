<script>
  document.addEventListener('DOMContentLoaded', function () {
    const clearErrors = function (scope) {
      scope.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
      scope.querySelectorAll('.invalid-feedback').forEach(function (el) {
        el.textContent = '';
        el.style.display = 'none';
      });
    };

    const showModal = function (modalEl) {
      const opened = document.querySelectorAll('.modal.show');
      if (opened.length) {
        opened.forEach(function (m) {
          const inst = bootstrap.Modal.getInstance(m);
          if (inst) inst.hide();
        });
        setTimeout(function () { bootstrap.Modal.getOrCreateInstance(modalEl).show(); }, 350);
      } else {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    };

    // 1. Klik tombol Tambah/Edit (data-crud-open) dan Hapus (data-crud-delete)
    document.addEventListener('click', function (e) {
      const openBtn = e.target.closest('[data-crud-open]');
      if (openBtn) {
        const modalEl = document.querySelector(openBtn.dataset.crudOpen);
        const form = modalEl.querySelector('form.crud-form');
        const method = (openBtn.dataset.method || 'POST').toUpperCase();
        const mode = (method === 'POST') ? 'create' : 'edit';
        const values = openBtn.dataset.values ? JSON.parse(openBtn.dataset.values) : {};

        form.reset();
        clearErrors(form);
        form.setAttribute('action', openBtn.dataset.action);

        const methodInput = form.querySelector('input[name="_method"]');
        methodInput.value = method;
        methodInput.disabled = (method === 'POST');

        form.querySelectorAll('[data-mode-only]').forEach(function (el) {
          el.classList.toggle('d-none', el.dataset.modeOnly !== mode);
        });

        modalEl.querySelector('.modal-title').textContent = openBtn.dataset.title || '';
        const label = modalEl.querySelector('.crud-submit-label');
        if (label && openBtn.dataset.submit) label.textContent = openBtn.dataset.submit;

        Object.keys(values).forEach(function (name) {
          const field = form.querySelector('[name="' + name + '"]');
          if (field) field.value = values[name] === null ? '' : values[name];
        });

        showModal(modalEl);
        return;
      }

      const delBtn = e.target.closest('[data-crud-delete]');
      if (delBtn) {
        const modalEl = document.querySelector(delBtn.dataset.crudDelete);
        modalEl.querySelector('form').setAttribute('action', delBtn.dataset.action);
        modalEl.querySelector('.crud-delete-name').textContent = delBtn.dataset.name || '';
        const note = modalEl.querySelector('.crud-delete-note');
        if (note) note.textContent = delBtn.dataset.note || '';
        showModal(modalEl);
      }
    });

    // 2. Bersihkan form dan error setiap modal ditutup
    document.querySelectorAll('.modal').forEach(function (modal) {
      modal.addEventListener('hidden.bs.modal', function () {
        const form = this.querySelector('form.crud-form');
        if (form) {
          form.reset();
          clearErrors(form);
        }
      });
    });

    // 3. Kirim form lewat Fetch agar validasi Laravel tampil tanpa menutup modal
    document.addEventListener('submit', function (e) {
      const form = e.target;
      if (!form.matches('form.crud-form')) return;
      e.preventDefault();

      clearErrors(form);

      const submitBtn = document.querySelector('button[type="submit"][form="' + form.id + '"]');
      const originalHtml = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
      }
      const restoreBtn = function () {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalHtml;
        }
      };

      fetch(form.getAttribute('action'), {
        method: 'POST',
        body: new FormData(form),
        redirect: 'manual',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
      })
      .then(function (response) {
        if (response.status === 422) {
          return response.json().then(function (data) {
            Object.keys(data.errors || {}).forEach(function (name) {
              const input = form.querySelector('[name="' + name + '"]');
              if (!input) return;
              input.classList.add('is-invalid');
              let feedback = input.parentNode.querySelector('.invalid-feedback');
              if (!feedback) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                input.parentNode.appendChild(feedback);
              }
              feedback.textContent = data.errors[name][0];
              feedback.style.display = 'block';
            });
            restoreBtn();
          });
        }
        if (response.type === 'opaqueredirect' || response.ok) {
          window.location.reload();
          return;
        }
        restoreBtn();
        alert('Terjadi kesalahan (' + response.status + '). Silakan coba lagi.');
      })
      .catch(function () {
        restoreBtn();
        alert('Koneksi bermasalah. Silakan coba lagi.');
      });
    });

    // 4. Buka modal otomatis jika ada query ?create=1, ?edit=ID, atau ?detail=ID
    const params = new URLSearchParams(window.location.search);
    if (params.has('create')) {
      const btn = document.querySelector('[data-crud-open][data-method="POST"]');
      if (btn) btn.click();
      window.history.replaceState({}, '', window.location.pathname);
    } else if (params.has('edit')) {
      const btn = document.querySelector('[data-crud-open][data-action$="/' + params.get('edit') + '"]');
      if (btn) btn.click();
      window.history.replaceState({}, '', window.location.pathname);
    } else if (params.has('detail')) {
      const modalEl = document.getElementById('detailModal-' + params.get('detail'));
      if (modalEl) showModal(modalEl);
      window.history.replaceState({}, '', window.location.pathname);
    }
  });
</script>
