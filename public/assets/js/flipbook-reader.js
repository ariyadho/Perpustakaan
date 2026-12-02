import * as pdfjsLib from '../vendor/pdfjs/pdf.mjs';

document.addEventListener('DOMContentLoaded', async function () {
    const config        = window.READER_CONFIG;
    const readerBody    = document.getElementById('readerBody');
    const wrapperEl     = document.getElementById('flipbook-wrapper');
    const zoomStage     = document.getElementById('flipbook-zoom-stage');
    const bookContainer = document.getElementById('flipbook-container');
    const loader        = document.getElementById('loading-indicator');
    const loaderText    = document.getElementById('loading-progress');
    const pageInfo      = document.getElementById('page-info');
    const btnPrev       = document.getElementById('btn-prev');
    const btnNext       = document.getElementById('btn-next');
    const jumpForm      = document.getElementById('jump-page-form');
    const jumpInput     = document.getElementById('jump-page-input');
    const btnJump       = document.getElementById('btn-jump-page');

    // Nonaktifkan klik kanan di area baca
    document.addEventListener('contextmenu', event => event.preventDefault());

    // Set path worker PDF.js ke file .mjs lokal
    pdfjsLib.GlobalWorkerOptions.workerSrc = config.workerSrc;

    // --- 1. PENGATURAN EFEK SUARA KERTAS ---
    let soundEnabled = true;
    const audioEl    = document.getElementById('page-flip-audio');
    const btnSound   = document.getElementById('btn-toggle-sound');
    const soundIcon  = document.getElementById('sound-icon');

    function playSynthPaperSound() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const bufferSize = ctx.sampleRate * 0.18;
            const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
            const data = buffer.getChannelData(0);

            for (let i = 0; i < bufferSize; i++) {
                data[i] = (Math.random() * 2 - 1) * Math.exp(-i / (ctx.sampleRate * 0.05));
            }

            const noise = ctx.createBufferSource();
            noise.buffer = buffer;

            const filter = ctx.createBiquadFilter();
            filter.type = 'bandpass';
            filter.frequency.value = 1200;

            const gain = ctx.createGain();
            gain.gain.setValueAtTime(0.25, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.17);

            noise.connect(filter);
            filter.connect(gain);
            gain.connect(ctx.destination);
            noise.start();
        } catch (e) {}
    }

    function playFlipSound() {
        if (!soundEnabled) return;
        if (audioEl && audioEl.readyState >= 2) {
            audioEl.currentTime = 0;
            audioEl.play().catch(() => playSynthPaperSound());
        } else {
            playSynthPaperSound();
        }
    }

    btnSound?.addEventListener('click', () => {
        soundEnabled = !soundEnabled;
        if (soundEnabled) {
            soundIcon.className = 'fa-solid fa-volume-high text-danger';
            playFlipSound();
        } else {
            soundIcon.className = 'fa-solid fa-volume-xmark text-muted';
        }
    });

    // --- 2. PENGATURAN ZOOM & AUTO-FIT FULLSCREEN ---
    let baseScale      = 1.0; // Skala otomatis (1.0 saat normal, otomatis membesar saat fullscreen)
    let userZoomOffset = 0.0; // Penyesuaian manual dari tombol + / -
    const zoomTextEl   = document.getElementById('zoom-level-text');

    function applyTransformScale() {
        const finalScale = Math.max(0.5, Math.min(2.8, baseScale + userZoomOffset));
        zoomStage.style.transform = `scale(${finalScale.toFixed(3)})`;

        // Aktifkan scroll hanya jika pengguna memperbesar melebihi batas layar
        wrapperEl.classList.toggle('is-zoomed', userZoomOffset > 0.05);

        if (zoomTextEl) {
            const displayPercent = Math.round((1 + userZoomOffset) * 100);
            zoomTextEl.textContent = `${displayPercent}%`;
        }
    }

    function recalculateScreenFit() {
        if (!document.fullscreenElement) {
            baseScale = 1.0;
            applyTransformScale();
            return;
        }

        const navEl    = document.querySelector('nav.navbar');
        const footerEl = document.querySelector('footer');

        const navHeight    = navEl ? navEl.offsetHeight : 52;
        const footerHeight = footerEl ? footerEl.offsetHeight : 52;

        // Gunakan tinggi viewport aktual (visualViewport atau innerHeight) dikurangi navbar & footer
        const viewportH = window.visualViewport ? window.visualViewport.height : window.innerHeight;
        const viewportW = window.visualViewport ? window.visualViewport.width : window.innerWidth;

        const availWidth  = viewportW - 20;
        const availHeight = viewportH - navHeight - footerHeight - 16;

        const bookWidth   = bookContainer.offsetWidth || 880;
        const bookHeight  = bookContainer.offsetHeight || 600;

        const scaleX = availWidth / bookWidth;
        const scaleY = availHeight / bookHeight;

        // Ambil skala yang pas agar buku penuh tetapi tidak menabrak tombol navigasi bawah
        baseScale = Math.max(0.6, Math.min(scaleX, scaleY));
        userZoomOffset = 0.0;
        applyTransformScale();
    }

    document.getElementById('btn-zoom-in')?.addEventListener('click', () => {
        if (userZoomOffset < 1.2) {
            userZoomOffset += 0.15;
            applyTransformScale();
        }
    });

    document.getElementById('btn-zoom-out')?.addEventListener('click', () => {
        if (userZoomOffset > -0.3) {
            userZoomOffset -= 0.15;
            applyTransformScale();
        }
    });

    document.getElementById('btn-zoom-reset')?.addEventListener('click', () => {
        userZoomOffset = 0.0;
        applyTransformScale();
    });

    // --- 3. PENGATURAN FULLSCREEN ---
    const btnFullscreen  = document.getElementById('btn-fullscreen');
    const fullscreenIcon = document.getElementById('fullscreen-icon');

    btnFullscreen?.addEventListener('click', () => {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(() => {});
        } else {
            document.exitFullscreen().catch(() => {});
        }
    });

    document.addEventListener('fullscreenchange', () => {
        const isFs = !!document.fullscreenElement;
        readerBody.classList.toggle('is-fullscreen', isFs);
        if (fullscreenIcon) {
            fullscreenIcon.className = isFs ? 'fa-solid fa-compress text-danger' : 'fa-solid fa-expand';
        }
        // Beri jeda singkat agar transisi tinggi layar penuh selesai sebelum menghitung skala
        setTimeout(recalculateScreenFit, 120);
    });

    window.addEventListener('resize', () => {
        if (document.fullscreenElement) {
            recalculateScreenFit();
        }
    });
    
    window.addEventListener('orientationchange', () => {
        if (document.fullscreenElement) {
            setTimeout(recalculateScreenFit, 200);
        }
    });

    // --- 4. MEMUAT & MERENDER PDF KE STPAGEFLIP ---
    try {
        if (typeof St === 'undefined' || !St.PageFlip) {
            throw new Error('Library animasi StPageFlip (page-flip.browser.js) tidak ditemukan.');
        }

        const loadingTask = pdfjsLib.getDocument(config.pdfUrl);
        const pdfDoc = await loadingTask.promise;
        const totalPdfPages = pdfDoc.numPages;

        const pagesToRender = config.isLoggedIn
            ? totalPdfPages
            : Math.min(config.maxPreview, totalPdfPages);

        for (let pageNum = 1; pageNum <= pagesToRender; pageNum++) {
            loaderText.textContent = `Merender halaman ${pageNum} dari ${pagesToRender}...`;

            const page = await pdfDoc.getPage(pageNum);
            // Gunakan scale 2.0 agar tetap tajam dan jernih saat diperbesar ke Fullscreen
            const viewport = page.getViewport({ scale: 2.0 });

            const pageDiv = document.createElement('div');
            pageDiv.className = 'page-canvas-container';
            if (pageNum === 1) pageDiv.setAttribute('data-density', 'hard');

            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            await page.render({
                canvasContext: context,
                viewport: viewport
            }).promise;

            pageDiv.appendChild(canvas);
            bookContainer.appendChild(pageDiv);
        }

        // Halaman kunci pratinjau untuk tamu
        if (!config.isLoggedIn && totalPdfPages > config.maxPreview) {
            const lockDiv = document.createElement('div');
            lockDiv.className = 'page-canvas-container locked-page';
            lockDiv.innerHTML = `
                <div class="p-3">
                    <div class="mb-3 text-danger"><i class="fa-solid fa-lock fa-3x"></i></div>
                    <h5 class="fw-bold text-dark mb-2">Batas Pratinjau (${config.maxPreview} Halaman)</h5>
                    <p class="small text-muted mb-4">
                        Daftar gratis sekarang untuk membaca buku <strong>"${config.bookTitle}"</strong> sampai selesai (${totalPdfPages} halaman)!
                    </p>
                    <a href="${config.registerUrl}" class="btn btn-kid-gradient btn-sm w-100 mb-2">
                        <i class="fa-solid fa-user-plus me-1"></i> Daftar Gratis
                    </a>
                    <a href="${config.loginUrl}" class="btn btn-outline-dark btn-sm w-100 rounded-3">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk Akun
                    </a>
                </div>
            `;
            bookContainer.appendChild(lockDiv);
        }

        loader.style.display = 'none';
        zoomStage.style.display = 'flex';
        btnPrev.disabled = false;
        btnNext.disabled = false;
        jumpInput.disabled = false;
        jumpInput.max = pagesToRender;
        btnJump.disabled = false;

        const pageFlip = new St.PageFlip(bookContainer, {
            width: 440,
            height: 600,
            size: 'stretch',
            minWidth: 280,
            maxWidth: 580,
            minHeight: 380,
            maxHeight: 760,
            maxShadowOpacity: 0.5,
            showCover: true,
            mobileScrollSupport: false
        });

        pageFlip.loadFromHTML(document.querySelectorAll('.page-canvas-container'));

        // Lompat ke halaman terakhir jika user sudah login
        if (config.isLoggedIn && config.lastPage > 1 && config.lastPage <= totalPdfPages) {
            pageFlip.flip(config.lastPage - 1);
        }

        const updatePageStatus = (currentIndex) => {
            const currentPage = currentIndex + 1;
            pageInfo.textContent = `Hal ${currentPage} / ${totalPdfPages}`;
            jumpInput.value = currentPage;

            if (config.isLoggedIn && currentPage <= totalPdfPages) {
                const formData = new FormData();
                formData.append('book_id', config.bookId);
                formData.append('page', currentPage);
                formData.append(config.csrfName, config.csrfHash);

                fetch(config.saveProgressUrl, {
                    method: 'POST',
                    body: formData
                }).catch(() => {});
            }
        };

        updatePageStatus(pageFlip.getCurrentPageIndex());

        pageFlip.on('flip', (e) => {
            playFlipSound();
            updatePageStatus(e.data);
        });

        btnPrev.addEventListener('click', () => pageFlip.flipPrev());
        btnNext.addEventListener('click', () => pageFlip.flipNext());

        document.addEventListener('keydown', (e) => {
            if (document.activeElement === jumpInput) return;
            if (e.key === 'ArrowLeft') pageFlip.flipPrev();
            if (e.key === 'ArrowRight') pageFlip.flipNext();
        });

        // --- 5. FITUR LOMPAT HALAMAN (JUMP TO PAGE) ---
        jumpForm.addEventListener('submit', (e) => {
            e.preventDefault();
            let targetPage = parseInt(jumpInput.value, 10);

            if (isNaN(targetPage) || targetPage < 1) {
                targetPage = 1;
            } else if (targetPage > pagesToRender) {
                targetPage = pagesToRender;
            }

            jumpInput.value = targetPage;
            pageFlip.turnToPage(targetPage - 1);
            playFlipSound();
        });

    } catch (error) {
        console.error('Flipbook Error:', error);
        loader.innerHTML = `
            <div class="text-danger mb-2"><i class="fa-solid fa-triangle-exclamation fa-2x"></i></div>
            <h6 class="fw-bold text-danger">Gagal Memuat Buku</h6>
            <p class="small text-muted mb-0">${error.message}</p>
        `;
    }
});