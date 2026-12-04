document.addEventListener('DOMContentLoaded', function () {
    // =========================================================================
    // 1. PEMULIHAN TAB SIDEBAR AKTIF SETELAH REDIRECT / SUBMIT FORM
    // =========================================================================
    const tabStorageKey = 'perpus_admin_active_tab';

    document.querySelectorAll('[data-bs-toggle="pill"]').forEach(tabBtn => {
        tabBtn.addEventListener('shown.bs.tab', function (e) {
            const targetSelector = e.target.getAttribute('data-bs-target');
            if (targetSelector) {
                sessionStorage.setItem(tabStorageKey, targetSelector);
            }
        });
    });

    const serverForcedTab  = window.ADMIN_ACTIVE_TAB || '';
    const savedTabSelector = serverForcedTab || sessionStorage.getItem(tabStorageKey);

    if (savedTabSelector) {
        const targetTabTrigger = document.querySelector(`[data-bs-toggle="pill"][data-bs-target="${savedTabSelector}"]`);
        if (targetTabTrigger && typeof bootstrap !== 'undefined') {
            new bootstrap.Tab(targetTabTrigger).show();
        }
    }

    // Fungsi global untuk pindah tab lewat tombol di dalam konten (misal tombol "+ Tambah Buku")
    window.switchSidebarTab = function (tabSelector) {
        const trigger = document.querySelector(`[data-bs-toggle="pill"][data-bs-target="${tabSelector}"]`);
        if (trigger && typeof bootstrap !== 'undefined') {
            new bootstrap.Tab(trigger).show();
        }
    };

    // =========================================================================
    // 2. DROPDOWN KELAS OTOMATIS BERDASARKAN JENJANG BUKU
    // =========================================================================
    const kelasByJenjang = {
        'SD/MI': ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
        'SMP':   ['Kelas 7', 'Kelas 8', 'Kelas 9'],
        'SMA':   ['Kelas 10', 'Kelas 11', 'Kelas 12']
    };

    function populateBookKelas(jenjangVal, kelasSelectEl, wrapperEl = null, selectedKelas = '') {
        if (!kelasSelectEl) return;
        kelasSelectEl.innerHTML = '<option value="">Semua Kelas</option>';

        if (kelasByJenjang[jenjangVal]) {
            if (wrapperEl) wrapperEl.style.display = '';
            kelasByJenjang[jenjangVal].forEach(kls => {
                const opt = document.createElement('option');
                opt.value = kls;
                opt.textContent = kls;
                if (kls === selectedKelas) opt.selected = true;
                kelasSelectEl.appendChild(opt);
            });
        } else {
            if (wrapperEl) wrapperEl.style.display = 'none';
        }
    }

    // Form Tambah Buku
    const addJenjangEl = document.getElementById('add_target_jenjang');
    const addKelasEl   = document.getElementById('add_target_kelas');
    const addKelasWrap = document.getElementById('add_target_kelas_wrapper');

    addJenjangEl?.addEventListener('change', () => {
        populateBookKelas(addJenjangEl.value, addKelasEl, addKelasWrap);
    });

    // =========================================================================
    // 3. MODAL EDIT BUKU
    // =========================================================================
    const editJenjangEl   = document.getElementById('edit_book_jenjang');
    const editKelasEl     = document.getElementById('edit_book_kelas');
    const editKelasWrap   = document.getElementById('edit_book_kelas_wrapper');
    const editBookModalEl = document.getElementById('editBookModal');

    editJenjangEl?.addEventListener('change', () => {
        populateBookKelas(editJenjangEl.value, editKelasEl, editKelasWrap);
    });

    editBookModalEl?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        if (!btn) return;
        const editLiveEl = document.getElementById('edit_book_live');
        if (editLiveEl) {
            editLiveEl.checked = (btn.dataset.live === '1');
        }

        const form = document.getElementById('editBookForm');
        const baseAdminUrl = window.ADMIN_BASE_URL || (window.location.origin + '/admin');
        if (form) {
            form.action = `${baseAdminUrl}/books/update/${btn.dataset.id}`;
        }

        document.getElementById('edit_book_judul').value    = btn.dataset.judul || '';
        document.getElementById('edit_book_category').value = btn.dataset.category || '';
        document.getElementById('edit_book_jenjang').value  = btn.dataset.jenjang || 'Semua';
        document.getElementById('edit_book_penulis').value  = btn.dataset.penulis || '';
        document.getElementById('edit_book_penerbit').value = btn.dataset.penerbit || '';
        document.getElementById('edit_book_tahun').value    = btn.dataset.tahun || '';
        document.getElementById('edit_book_sinopsis').value = btn.dataset.sinopsis || '';
        document.getElementById('edit_book_preview').value  = btn.dataset.preview || 5;

        populateBookKelas(
            btn.dataset.jenjang || 'Semua',
            editKelasEl,
            editKelasWrap,
            btn.dataset.kelas || ''
        );
    });

    // =========================================================================
    // 3B. MODAL EDIT KATEGORI
    // =========================================================================
    const editCategoryModalEl = document.getElementById('editCategoryModal');
    editCategoryModalEl?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        if (!btn) return;

        const form = document.getElementById('editCategoryForm');
        const baseAdminUrl = window.ADMIN_BASE_URL || (window.location.origin + '/admin');
        if (form) {
            form.action = `${baseAdminUrl}/categories/update/${btn.dataset.id}`;
        }

        const namaInput = document.getElementById('edit_nama_kategori');
        if (namaInput) {
            namaInput.value = btn.dataset.nama || '';
        }
    });

    // =========================================================================
    // 4. MANAJEMEN KOLEKSI BUKU: FILTER, SORTING, PAGINASI & BULK DELETE
    // =========================================================================
    const booksTbody      = document.getElementById('adminBooksTbody');
    const searchInput     = document.getElementById('adminBookSearch');
    const filterJenjang   = document.getElementById('adminFilterJenjang');
    const filterKelas     = document.getElementById('adminFilterKelas');
    const filterCategory  = document.getElementById('adminFilterCategory');
    const sortBooksSelect = document.getElementById('adminSortBooks');
    const resetFilterBtn  = document.getElementById('adminResetBookFilter');
    const perPageSelect   = document.getElementById('adminBookPerPage');
    const pageInfoEl      = document.getElementById('adminBookPageInfo');
    const paginationEl    = document.getElementById('adminBookPagination');
    const checkAllBooks   = document.getElementById('checkAllBooks');
    const bulkDeleteForm  = document.getElementById('bulkDeleteForm');
    const bulkDeleteIds   = document.getElementById('bulkDeleteIds');
    const selectedCountEl = document.getElementById('selectedBookCount');

    if (booksTbody) {
        const allBookRows = Array.from(booksTbody.querySelectorAll('tr.book-row'));
        let currentPage   = 1;

        filterJenjang?.addEventListener('change', function () {
            const val = this.value;
            if (filterKelas) {
                filterKelas.innerHTML = '<option value="">Semua Kelas</option>';
                if (kelasByJenjang[val]) {
                    filterKelas.disabled = false;
                    kelasByJenjang[val].forEach(kls => {
                        const opt = document.createElement('option');
                        opt.value = kls;
                        opt.textContent = kls;
                        filterKelas.appendChild(opt);
                    });
                } else {
                    filterKelas.disabled = true;
                }
            }
            currentPage = 1;
            renderAdminBooksTable();
        });

        function renderAdminBooksTable() {
            const kw      = (searchInput?.value || '').trim().toLowerCase();
            const jenjang = filterJenjang?.value || '';
            const kelas   = filterKelas?.value || '';
            const catId   = filterCategory?.value || '';
            const sortBy  = sortBooksSelect?.value || 'newest';
            const perPage = parseInt(perPageSelect?.value || '10', 10);

            // 1. Filter data
            let filtered = allBookRows.filter(row => {
                const judul   = (row.dataset.judul || '').toLowerCase();
                const penulis = (row.dataset.penulis || '').toLowerCase();
                const matchKw      = !kw || judul.includes(kw) || penulis.includes(kw);
                const matchJenjang = !jenjang || (row.dataset.jenjang || '') === jenjang;
                const matchKelas   = !kelas || (row.dataset.kelas || '') === kelas;
                const matchCat     = !catId || (row.dataset.category || '') === catId;
                return matchKw && matchJenjang && matchKelas && matchCat;
            });

            // 2. Urutkan (Sorting)
            filtered.sort((a, b) => {
                if (sortBy === 'newest') return parseInt(b.dataset.id || '0', 10) - parseInt(a.dataset.id || '0', 10);
                if (sortBy === 'oldest') return parseInt(a.dataset.id || '0', 10) - parseInt(b.dataset.id || '0', 10);
                if (sortBy === 'title_asc') return (a.dataset.judul || '').localeCompare(b.dataset.judul || '');
                if (sortBy === 'title_desc') return (b.dataset.judul || '').localeCompare(a.dataset.judul || '');
                if (sortBy === 'preview_desc') return parseInt(b.dataset.preview || '0', 10) - parseInt(a.dataset.preview || '0', 10);
                return 0;
            });

            // 3. Paginasi
            const totalItems = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * perPage;
            const endIdx   = startIdx + perPage;

            allBookRows.forEach(r => r.style.display = 'none');
            const visibleRows = filtered.slice(startIdx, endIdx);
            visibleRows.forEach(r => {
                r.style.display = '';
                booksTbody.appendChild(r);
            });

            // Pesan jika tidak ditemukan
            let emptyRow = booksTbody.querySelector('.filter-empty-row');
            if (totalItems === 0 && allBookRows.length > 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.className = 'filter-empty-row';
                    emptyRow.innerHTML = '<td colspan="7" class="text-center text-muted py-4">Tidak ada buku yang cocok dengan filter tersebut.</td>';
                    booksTbody.appendChild(emptyRow);
                }
                emptyRow.style.display = '';
            } else if (emptyRow) {
                emptyRow.style.display = 'none';
            }

            // Update info & tombol halaman
            if (pageInfoEl) {
                const showStart = totalItems === 0 ? 0 : startIdx + 1;
                const showEnd   = Math.min(endIdx, totalItems);
                pageInfoEl.textContent = `Menampilkan ${showStart}–${showEnd} dari ${totalItems} buku`;
            }

            if (paginationEl) {
                paginationEl.innerHTML = '';
                if (totalPages > 1) {
                    for (let p = 1; p <= totalPages; p++) {
                        const li = document.createElement('li');
                        li.className = `page-item ${p === currentPage ? 'active' : ''}`;
                        li.innerHTML = `<button type="button" class="page-link rounded-3">${p}</button>`;
                        li.addEventListener('click', () => {
                            currentPage = p;
                            renderAdminBooksTable();
                        });
                        paginationEl.appendChild(li);
                    }
                }
            }

            if (checkAllBooks) checkAllBooks.checked = false;
            updateBulkDeleteState();
        }

        function updateBulkDeleteState() {
            const checkedBoxes = Array.from(booksTbody.querySelectorAll('.book-checkbox:checked'));
            if (checkedBoxes.length > 0) {
                bulkDeleteForm?.classList.remove('d-none');
                if (selectedCountEl) selectedCountEl.textContent = checkedBoxes.length;
                if (bulkDeleteIds) bulkDeleteIds.value = checkedBoxes.map(cb => cb.value).join(',');
            } else {
                bulkDeleteForm?.classList.add('d-none');
            }
        }

        searchInput?.addEventListener('input', () => { currentPage = 1; renderAdminBooksTable(); });
        filterKelas?.addEventListener('change', () => { currentPage = 1; renderAdminBooksTable(); });
        filterCategory?.addEventListener('change', () => { currentPage = 1; renderAdminBooksTable(); });
        sortBooksSelect?.addEventListener('change', () => { currentPage = 1; renderAdminBooksTable(); });
        perPageSelect?.addEventListener('change', () => { currentPage = 1; renderAdminBooksTable(); });

        resetFilterBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (filterJenjang) filterJenjang.value = '';
            if (filterKelas) {
                filterKelas.innerHTML = '<option value="">Semua Kelas</option>';
                filterKelas.disabled = true;
            }
            if (filterCategory) filterCategory.value = '';
            if (sortBooksSelect) sortBooksSelect.value = 'newest';
            currentPage = 1;
            renderAdminBooksTable();
        });

        checkAllBooks?.addEventListener('change', function () {
            const visibleCheckboxes = Array.from(booksTbody.querySelectorAll('tr.book-row'))
                .filter(r => r.style.display !== 'none')
                .map(r => r.querySelector('.book-checkbox'));
            visibleCheckboxes.forEach(cb => { if (cb) cb.checked = this.checked; });
            updateBulkDeleteState();
        });

        booksTbody.addEventListener('change', function (e) {
            if (e.target.classList.contains('book-checkbox')) {
                updateBulkDeleteState();
            }
        });

        // Jalankan render pertama kali
        renderAdminBooksTable();
    }
});
