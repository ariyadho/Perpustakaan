<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' stop-color='%23ff3b5c'/%3E%3Cstop offset='100%25' stop-color='%237b2cbf'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='url(%23g)'/%3E%3Cg transform='translate(14, 14) scale(0.07)' fill='%23ffffff'%3E%3Cpath d='M160 96a96 96 0 1 1 192 0A96 96 0 1 1 160 96zm80 152V512l-48.4-24.2c-20.9-10.4-43.5-17-66.8-19.3l-96-9.6C12.5 457.2 0 443.5 0 427V224c0-17.7 14.3-32 32-32H62.3c63.6 0 125.6 19.6 177.7 56zm32 264V248c52.1-36.4 114.1-56 177.7-56H480c17.7 0 32 14.3 32 32V427c0 16.4-12.5 30.2-28.8 31.8l-96 9.6c-23.2 2.3-45.9 8.9-66.8 19.3L272 512z'/%3E%3C/g%3E%3C/svg%3E">
    
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/glass-theme.css?v=3') ?>">
</head>
<body class="glass-body">

   <!-- Navbar -->
   <nav class="navbar navbar-expand-lg glass-navbar sticky-top px-3 px-md-5 py-3 shadow-sm">
       <div class="container-fluid">
           <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url('/') ?>" style="color: #7b2cbf;">
               <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm"
                     style="width: 40px; height: 40px; background: linear-gradient(45deg, #ff3b5c, #7b2cbf);">
                   <i class="fa-solid fa-book-open-reader"></i>
               </span>
               <span>Perpus<span style="color: #ff3b5c;">Ceria</span></span>
           </a>

           <div class="d-flex align-items-center gap-2">
               <?php if (session()->get('isLoggedIn')): ?>
                   <?php $dashUrl = in_array(session()->get('role'), ['admin', 'superadmin'], true) ? 'admin/dashboard' : 'member/dashboard'; ?>
                   <a href="<?= base_url($dashUrl) ?>" class="btn btn-kid-gradient btn-sm">
                       <i class="fa-solid fa-gauge-high me-1"></i> Dashboard (<?= esc(session()->get('nama_lengkap')) ?>)
                   </a>
                   <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm rounded-3">
                       <i class="fa-solid fa-right-from-bracket"></i>Keluar
                   </a>
               <?php else: ?>
                   <a href="<?= base_url('login') ?>" class="btn btn-outline-dark btn-sm rounded-3 fw-semibold px-3">
                       <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk
                   </a>
                   <a href="<?= base_url('register') ?>" class="btn btn-kid-gradient btn-sm px-3">
                       <i class="fa-solid fa-user-plus me-1"></i> Daftar Gratis
                   </a>
               <?php endif; ?>
           </div>
       </div>
   </nav>

    <div class="container py-5 pb-5">
        <!-- Flash Message -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success rounded-4 shadow-sm border-0 mb-4">
                <i class="fa-solid fa-circle-check me-2"></i><?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-4 shadow-sm border-0 mb-4">
                <i class="fa-solid fa-triangle-exclamation me-2"></i><?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Hero & Filter Pencarian -->
        <div class="glass-card p-4 p-md-5 mb-4 text-center">
            <h1 class="fw-bold mb-2" style="color: #5a189a;">
                <i class="fa-solid fa-books text-danger me-2"></i>Jelajahi Dunia Lewat Buku!
            </h1>
            <p class="text-muted mb-4">Pilih jenjang dan kelasmu, lalu nikmati sensasi membaca buku seperti lembaran nyata.</p>

            <!-- Pil Filter Jenjang -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-3" id="jenjangPills">
                <?php
                $jenjangList = [
                    ''       => 'Semua Jenjang',
                    'SD/MI'  => 'SD / MI',
                    'SMP'    => 'SMP',
                    'SMA'    => 'SMA',
                    'Umum'   => 'Umum',
                ];
                $activeJenjang = $filter['jenjang'] ?? '';
                ?>
                <?php foreach ($jenjangList as $val => $label): ?>
                    <button type="button"
                            class="btn btn-sm rounded-pill px-3 fw-semibold jenjang-pill <?= $activeJenjang === $val ? 'btn-kid-gradient' : 'btn-light border' ?>"
                            data-jenjang="<?= esc($val, 'attr') ?>">
                        <i class="fa-solid fa-graduation-cap me-1"></i><?= esc($label) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Form Pencarian & Filter Lanjutan -->
            <form action="<?= base_url('/') ?>" method="get" id="filterForm" class="row g-2 justify-content-center align-items-center">
                <input type="hidden" name="jenjang" id="inputJenjang" value="<?= esc($activeJenjang, 'attr') ?>">
                <input type="hidden" name="per_page" id="inputPerPage" value="<?= (int) ($perPage ?? 12) ?>">

                <!-- Input Kata Kunci -->
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-4">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>
                        <input type="text" name="q" id="inputKeyword"
                               class="form-control border-start-0 rounded-end-4"
                               placeholder="Ketik judul buku atau penulis..."
                               value="<?= esc($filter['q'] ?? '', 'attr') ?>">
                    </div>
                </div>

                <!-- Filter Kelas (Dinamis sesuai Jenjang) -->
                <div class="col-6 col-md-2" id="kelasFilterCol" style="<?= in_array($activeJenjang, ['SD/MI', 'SMP', 'SMA'], true) ? '' : 'display: none;' ?>">
                    <select name="kelas" id="selectKelas" class="form-select rounded-4">
                        <option value="">Semua Kelas</option>
                        <?php
                        $kelasMap = [
                            'SD/MI' => ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
                            'SMP'   => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
                            'SMA'   => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
                        ];
                        $activeKelas = $filter['kelas'] ?? '';
                        if (isset($kelasMap[$activeJenjang])):
                            foreach ($kelasMap[$activeJenjang] as $kls):
                        ?>
                                <option value="<?= esc($kls, 'attr') ?>" <?= $activeKelas === $kls ? 'selected' : '' ?>>
                                    <?= esc($kls) ?>
                                </option>
                        <?php
                            endforeach;
                        endif;
                        ?>
                    </select>
                </div>

                <!-- Filter Kategori -->
                <div class="col-6 col-md-3">
                    <select name="kategori" id="selectKategori" class="form-select rounded-4">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= ($filter['kategori'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Tombol Cari -->
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-kid-gradient w-100 rounded-4 fw-bold">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- Kontainer Hasil Rak Buku & Pagination (Diperbarui via AJAX) -->
        <div id="bookResultsContainer">
            <?= view('home/partials/book_grid', [
                'books'         => $books,
                'pager'         => $pager,
                'perPage'       => $perPage,
                'totalBooks'    => $totalBooks,
                'bookmarkedIds' => $bookmarkedIds ?? [],
            ]) ?>
        </div>
    </div>

    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm       = document.getElementById('filterForm');
        const inputJenjang     = document.getElementById('inputJenjang');
        const inputPerPage     = document.getElementById('inputPerPage');
        const inputKeyword     = document.getElementById('inputKeyword');
        const selectKelas      = document.getElementById('selectKelas');
        const kelasFilterCol   = document.getElementById('kelasFilterCol');
        const selectKategori   = document.getElementById('selectKategori');
        const resultsContainer = document.getElementById('bookResultsContainer');
        const jenjangPills     = document.querySelectorAll('.jenjang-pill');

        const kelasByJenjang = {
            'SD/MI': ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
            'SMP':   ['Kelas 7', 'Kelas 8', 'Kelas 9'],
            'SMA':   ['Kelas 10', 'Kelas 11', 'Kelas 12']
        };

        // Perbarui opsi kelas saat jenjang berganti
        function updateKelasDropdown(jenjangVal, preserveSelected = false) {
            const currentVal = preserveSelected ? selectKelas.value : '';
            selectKelas.innerHTML = '<option value="">Semua Kelas</option>';

            if (kelasByJenjang[jenjangVal]) {
                kelasFilterCol.style.display = '';
                kelasByJenjang[jenjangVal].forEach(kls => {
                    const opt = document.createElement('option');
                    opt.value = kls;
                    opt.textContent = kls;
                    if (kls === currentVal) opt.selected = true;
                    selectKelas.appendChild(opt);
                });
            } else {
                kelasFilterCol.style.display = 'none';
            }
        }

       // Bangun URL relatif dari form filter (bebas bentrok http/https)
      function buildFilterUrl() {
         const params = new URLSearchParams();

         if (inputJenjang.value) params.set('jenjang', inputJenjang.value);
         if (selectKelas.value) params.set('kelas', selectKelas.value);
         if (selectKategori.value) params.set('kategori', selectKategori.value);
         if (inputKeyword.value.trim()) params.set('q', inputKeyword.value.trim());
         
         // Selalu sertakan per_page (termasuk 12) agar query string konsisten
         params.set('per_page', inputPerPage.value || '12');

         const queryString = params.toString();
         return window.location.pathname + (queryString ? '?' + queryString : '');
     }

        // Ambil konten rak buku via AJAX
        async function fetchBooks(targetUrl, pushHistory = true) {
            try {
                resultsContainer.style.opacity = '0.5';
                resultsContainer.style.transition = 'opacity 0.2s ease';

                const response = await fetch(targetUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) throw new Error('Gagal memuat daftar buku');

                const html = await response.text();
                resultsContainer.innerHTML = html;

                if (pushHistory) {
                    window.history.pushState({ url: targetUrl }, '', targetUrl);
                }
            } catch (error) {
                console.error('Error memuat buku:', error);
            } finally {
                resultsContainer.style.opacity = '1';
            }
        }

        // 1. Klik pil jenjang
        jenjangPills.forEach(pill => {
            pill.addEventListener('click', function () {
                const selectedJenjang = this.dataset.jenjang || '';
                inputJenjang.value = selectedJenjang;

                jenjangPills.forEach(p => {
                    p.classList.remove('btn-kid-gradient');
                    p.classList.add('btn-light', 'border');
                });
                this.classList.remove('btn-light', 'border');
                this.classList.add('btn-kid-gradient');

                updateKelasDropdown(selectedJenjang, false);
                fetchBooks(buildFilterUrl());
            });
        });

        // 2. Submit form pencarian
        filterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            fetchBooks(buildFilterUrl());
        });

        // 3. Perubahan dropdown kelas & kategori
        selectKelas.addEventListener('change', () => fetchBooks(buildFilterUrl()));
        selectKategori.addEventListener('change', () => fetchBooks(buildFilterUrl()));

        // 4. Event delegation di dalam kontainer hasil (Pagination, Per Page, Bookmark)
        resultsContainer.addEventListener('change', function (e) {
            if (e.target && e.target.id === 'per_page') {
                inputPerPage.value = e.target.value;
                fetchBooks(buildFilterUrl());
            }
        });

        resultsContainer.addEventListener('click', function (e) {
	        const pageLink = e.target.closest('#ajaxPaginationBox a, .pagination a');
	        if (pageLink && pageLink.getAttribute('href')) {
	            e.preventDefault();

	            const parsedUrl = new URL(pageLink.href, window.location.origin);
	            if (!parsedUrl.searchParams.has('per_page')) {
	                parsedUrl.searchParams.set('per_page', inputPerPage.value || '12');
	            }

	            const targetRelativeUrl = window.location.pathname + '?' + parsedUrl.searchParams.toString();
	            fetchBooks(targetRelativeUrl);
	            resultsContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
	        }
	    });

        // 5. Toggle favorit (bookmark) via AJAX agar tidak reload halaman
        resultsContainer.addEventListener('submit', async function (e) {
            const bmForm = e.target.closest('.bookmark-form');
            if (!bmForm) return;

            e.preventDefault();
            const btn  = bmForm.querySelector('button[type="submit"]');
            const icon = btn?.querySelector('i');

            try {
                const formData = new FormData(bmForm);
                const res = await fetch(bmForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await res.json();
                if (data.status === 'added') {
                    btn.classList.remove('btn-light', 'text-danger');
                    btn.classList.add('btn-danger', 'text-white');
                    if (icon) icon.className = 'fa-solid fa-heart';
                } else if (data.status === 'removed') {
                    btn.classList.remove('btn-danger', 'text-white');
                    btn.classList.add('btn-light', 'text-danger');
                    if (icon) icon.className = 'fa-regular fa-heart';
                }
            } catch (err) {
                bmForm.submit();
            }
        });

        // 6. Dukung tombol Back / Forward browser
        window.addEventListener('popstate', function () {
            fetchBooks(window.location.href, false);
        });
    });
    </script>
</body>
</html>
