const page = document.querySelector('[data-mahasiswa-crud]');

if (page) {
    const form = page.querySelector('[data-mahasiswa-form]');
    const list = page.querySelector('[data-mahasiswa-list]');
    const feedback = page.querySelector('[data-feedback]');
    const apiStatus = page.querySelector('[data-api-status]');
    const submitButton = page.querySelector('[data-submit]');
    const cancelButton = page.querySelector('[data-cancel]');
    const formTitle = page.querySelector('[data-form-title]');
    const endpoint = '/api/mahasiswa';
    let editingId = null;

    function showFeedback(message, type = 'danger') {
        feedback.textContent = message;
        feedback.className = `alert alert-${type}`;
    }

    function clearFeedback() {
        feedback.textContent = '';
        feedback.className = 'alert d-none';
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                Accept: 'application/json',
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...options.headers,
            },
        });

        if (!response.ok) {
            const result = await response.json().catch(() => ({}));
            const errors = Object.values(result.errors || {}).flat();
            throw new Error(errors.join(' ') || result.message || `Request gagal (${response.status}).`);
        }

        return response.status === 204 ? null : response.json();
    }

    function renderRows(mahasiswa) {
        list.replaceChildren();

        if (!mahasiswa.length) {
            const row = list.insertRow();
            const cell = row.insertCell();
            cell.colSpan = 5;
            cell.className = 'text-center text-muted py-4';
            cell.textContent = 'Belum ada data mahasiswa.';
            return;
        }

        mahasiswa.forEach((item) => {
            const row = list.insertRow();
            [item.nim, item.nama, item.prodi, item.angkatan].forEach((value) => {
                row.insertCell().textContent = value;
            });

            const actions = row.insertCell();
            actions.className = 'text-nowrap';

            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.className = 'btn btn-sm btn-outline-primary me-2';
            editButton.textContent = 'Ubah';
            editButton.addEventListener('click', () => beginEdit(item));

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'btn btn-sm btn-outline-danger';
            deleteButton.textContent = 'Hapus';
            deleteButton.addEventListener('click', () => removeMahasiswa(item));

            actions.append(editButton, deleteButton);
        });
    }

    async function loadMahasiswa() {
        const mahasiswa = await request(endpoint);
        if (!Array.isArray(mahasiswa)) {
            throw new Error('Format respons API tidak sesuai: daftar mahasiswa harus berupa array.');
        }
        renderRows(mahasiswa);
    }

    function resetForm() {
        form.reset();
        editingId = null;
        formTitle.textContent = 'Tambah Mahasiswa';
        submitButton.textContent = 'Simpan';
        cancelButton.classList.add('d-none');
    }

    function beginEdit(mahasiswa) {
        editingId = mahasiswa.id;
        form.elements.nim.value = mahasiswa.nim;
        form.elements.nama.value = mahasiswa.nama;
        form.elements.prodi.value = mahasiswa.prodi;
        form.elements.angkatan.value = mahasiswa.angkatan;
        formTitle.textContent = 'Ubah Mahasiswa';
        submitButton.textContent = 'Perbarui';
        cancelButton.classList.remove('d-none');
        clearFeedback();
        form.elements.nim.focus();
    }

    async function removeMahasiswa(mahasiswa) {
        if (!window.confirm(`Hapus data ${mahasiswa.nama}?`)) {
            return;
        }

        try {
            await request(`${endpoint}/${mahasiswa.id}`, { method: 'DELETE' });
            await loadMahasiswa();
            showFeedback('Data mahasiswa berhasil dihapus.', 'success');
            if (editingId === mahasiswa.id) {
                resetForm();
            }
        } catch (error) {
            showFeedback(error.message);
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearFeedback();

        const data = Object.fromEntries(new FormData(form));
        data.angkatan = Number(data.angkatan);
        const url = editingId ? `${endpoint}/${editingId}` : endpoint;

        try {
            await request(url, {
                method: editingId ? 'PUT' : 'POST',
                body: JSON.stringify(data),
            });
            resetForm();
            await loadMahasiswa();
            showFeedback('Data mahasiswa berhasil disimpan.', 'success');
        } catch (error) {
            showFeedback(error.message);
        }
    });

    cancelButton.addEventListener('click', resetForm);

    request(endpoint)
        .then((mahasiswa) => {
            if (!Array.isArray(mahasiswa)) {
                throw new Error('Format respons API tidak sesuai: daftar mahasiswa harus berupa array.');
            }
            renderRows(mahasiswa);
            apiStatus.textContent = 'API terhubung';
            apiStatus.className = 'badge text-bg-success';
            submitButton.disabled = false;
        })
        .catch((error) => {
            apiStatus.textContent = 'API tidak tersedia';
            apiStatus.className = 'badge text-bg-danger';
            list.replaceChildren();
            showFeedback(`Pemeriksaan API gagal: ${error.message}`);
        });
}
