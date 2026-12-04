<!-- Hero Section -->
<header class="hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Pusat Suku Cadang Alat Berat & Diesel Terlengkap No 1 Indonesia</h1>
        <p class="lead text-light mb-4">menyediakan suku cadang untuk alat berat dan mesin diesel</p>
        <a href="<?= site_url('catalog/detail') ?>" class="btn btn-warning btn-lg fw-bold px-4">Lihat Katalog Sparepart</a>
    </div>
</header>

<!-- Brand Logo Slider -->
<section class="container my-5 text-center" aria-label="Merek alat berat yang kami dukung">
    <h5 class="text-muted mb-4">MEREK ALAT BERAT YANG KAMI DUKUNG</h5>
    <div class="brand-slider">
        <div class="brand-slider-track">
            <div class="brand-slider-group">
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Changlin.png') ?>" alt="Changlin"></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Doosan.png') ?>" alt="Doosan"></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Hino.png') ?>" alt="Hino"></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Hitachi.png') ?>" alt="Hitachi"></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo JCB.png') ?>" alt="JCB"></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Komatsu.png') ?>" alt="Komatsu"></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Mingyu.png') ?>" alt="Mingyu"></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo SEM.png') ?>" alt="SEM"></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Sumitomo.png') ?>" alt="Sumitomo"></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo XGMA.png') ?>" alt="XGMA"></div>
            </div>
            <div class="brand-slider-group" aria-hidden="true">
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Changlin.png') ?>" alt=""></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Doosan.png') ?>" alt=""></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Hino.png') ?>" alt=""></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Hitachi.png') ?>" alt=""></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo JCB.png') ?>" alt=""></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Komatsu.png') ?>" alt=""></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Mingyu.png') ?>" alt=""></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo SEM.png') ?>" alt=""></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo Sumitomo.png') ?>" alt=""></div>
                <div class="brand-slide-item"><img src="<?= base_url('assets/client/Logo XGMA.png') ?>" alt=""></div>
            </div>
        </div>
    </div>
</section>

<!-- About Us -->
<section id="tentang-kami" class="container my-5 text-center">
    <div class="mx-auto" style="max-width: 800px;">
        <h2 class="fw-bold mb-3">Tentang Boss Sparepart</h2>
        <p class="text-muted mb-0">Boss Sparepart menyediakan suku cadang untuk alat berat dan mesin diesel. Kami mendukung berbagai merek, termasuk Komatsu, Hitachi, Doosan, JCB, Sumitomo, dan lainnya. Hubungi kami untuk menanyakan ketersediaan part yang sesuai dengan kebutuhan alat Anda.</p>
    </div>
</section>

<style>
    .company-profile-preview-trigger {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        border: 0;
        padding: 1rem;
        background: transparent;
        color: #dc3545;
        cursor: pointer;
    }

    .company-profile-preview-pages {
        position: relative;
        display: flex;
        width: 100%;
        max-width: 300px;
        min-height: 235px;
        align-items: center;
        justify-content: center;
        gap: .4rem;
        perspective: 1000px;
    }

    .company-profile-preview-pages::after {
        position: absolute;
        top: 5%;
        bottom: 5%;
        left: 50%;
        width: 2px;
        background: rgba(0, 0, 0, .14);
        content: "";
        pointer-events: none;
    }

    .company-profile-preview-pages img {
        width: calc(50% - .2rem);
        max-height: 225px;
        object-fit: contain;
        background: #fff;
        box-shadow: 0 5px 16px rgba(0, 0, 0, .18);
        transition: transform .35s ease, opacity .35s ease;
    }

    .company-profile-preview-trigger .company-profile-preview-pages.is-turning img:first-child {
        opacity: .25;
        transform: rotateY(-75deg);
    }

    .company-profile-preview-trigger .company-profile-preview-pages.is-turning img:last-child {
        opacity: .25;
        transform: rotateY(75deg);
    }

    .company-profile-preview-pages img:first-child {
        transform-origin: right center;
    }

    .company-profile-preview-pages img:last-child {
        transform-origin: left center;
    }

    .company-profile-preview-trigger:hover .company-profile-preview-pages img:first-child,
    .company-profile-preview-trigger:focus-visible .company-profile-preview-pages img:first-child {
        transform: rotateY(-12deg);
    }

    .company-profile-preview-trigger:hover .company-profile-preview-pages img:last-child,
    .company-profile-preview-trigger:focus-visible .company-profile-preview-pages img:last-child {
        transform: rotateY(5deg);
    }

    .company-profile-preview-trigger > span:last-child {
        color: #6c757d;
        font-size: .875rem;
        margin-top: .75rem;
        text-align: center;
    }

    .company-profile-preview-trigger:focus-visible {
        border-radius: .5rem;
        outline: 3px solid #dc3545;
        outline-offset: 2px;
    }

    .company-profile-preview-trigger .company-profile-preview-pages {
        transition: transform .35s ease;
    }

    .company-profile-preview-trigger:hover .company-profile-preview-pages,
    .company-profile-preview-trigger:focus-visible .company-profile-preview-pages {
        transform: translateY(-2px);
    }

    .company-profile-book-cover img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        background: #fff;
    }

    .company-profile-book-stage {
        position: relative;
        height: min(72vh, 720px);
        min-height: 320px;
        overflow: hidden;
        background: #f8f9fa;
        perspective: 1800px;
    }

    .company-profile-slide-image,
    .company-profile-book-cover {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .company-profile-slide-image {
        z-index: 1;
        object-fit: contain;
        background: #fff;
        transform-origin: left center;
        backface-visibility: hidden;
        transition: transform .35s ease, opacity .35s ease;
    }

    .company-profile-book-stage.is-turning-next .company-profile-slide-image {
        opacity: .25;
        transform: rotateY(-82deg);
    }

    .company-profile-book-stage.is-turning-previous .company-profile-slide-image {
        opacity: .25;
        transform-origin: right center;
        transform: rotateY(82deg);
    }

    .company-profile-preview-status {
        position: absolute;
        z-index: 2;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        background: #fff;
        color: #6c757d;
        text-align: center;
    }

    .company-profile-preview-status[hidden] {
        display: none !important;
    }

    .company-profile-book-cover {
        top: 0;
        right: 0;
        bottom: 0;
        left: 50%;
        z-index: 3;
        width: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-left: 5px solid rgba(120, 0, 50, .2);
        background: #fff;
        box-shadow: -10px 0 22px rgba(0, 0, 0, .12);
        color: #dc3545;
        transform: rotateY(0);
        transform-origin: left center;
        transform-style: preserve-3d;
        backface-visibility: hidden;
        transition: transform 1.1s cubic-bezier(.68, -.15, .3, 1.2), opacity .25s ease 1s;
    }

    .company-profile-modal.show .company-profile-book-cover {
        opacity: 0;
        pointer-events: none;
        transform: rotateY(-165deg);
    }

    @media (prefers-reduced-motion: reduce) {
        .company-profile-preview-pages img,
        .company-profile-preview-trigger .company-profile-preview-pages,
        .company-profile-book-cover,
        .company-profile-slide-image {
            transition: none;
        }
    }
</style>

<!-- Company Profile Preview -->
<section id="download-company-profile" class="container my-5">
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="row g-0 align-items-center">
            <div class="col-md-8 p-4 p-md-5">
                <p class="text-dark fw-bold text-uppercase small mb-2">Company Profile Boss Spareparts</p>
                <h2 class="fw-bold mb-3">Kenali Boss Spareparts Lebih Dekat</h2>
                <p class="text-muted mb-4">Lihat company profile kami untuk mengetahui informasi perusahaan, layanan, produk, serta dukungan suku cadang alat berat dan mesin diesel.</p>
                <a class="btn btn-warning text-dark btn-lg fw-bold px-4"
                   href="<?= base_url('assets/pdf_assets/' . rawurlencode('Katalog Boss Spareparts Final.pdf')); ?>"
                   download="Katalog Boss Spareparts.pdf">
                    <i class="fa-solid fa-download me-2" aria-hidden="true"></i>Download Company Profile
                </a>
            </div>
            <div class="col-md-4 text-center p-4" style="background: linear-gradient(135deg, #fff1f8, #f8f9fa);">
                <button class="company-profile-preview-trigger"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#companyProfilePreview"
                        aria-label="Pratinjau Company Profile Boss Spareparts">
                    <span class="company-profile-preview-pages" id="companyProfilePreviewPages" aria-hidden="true">
                        <img id="companyProfilePreviewPageLeft" src="<?= base_url('assets/pdf_assets/' . rawurlencode('Katalog Boss Spareparts Final_Page1.jpg')); ?>" alt="">
                        <img id="companyProfilePreviewPageRight" src="<?= base_url('assets/pdf_assets/' . rawurlencode('Katalog Boss Spareparts Final_Page2.jpg')); ?>" alt="">
                    </span>
                    <span>Klik untuk pratinjau</span>
                </button>
            </div>
        </div>
    </div>
</section>

<div class="modal fade company-profile-modal" id="companyProfilePreview" tabindex="-1" aria-labelledby="companyProfilePreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h2 class="modal-title fs-5 fw-bold" id="companyProfilePreviewTitle">Company Profile Boss Spareparts</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup pratinjau"></button>
            </div>
            <div class="modal-body p-2 p-md-3">
                <div class="company-profile-book-stage"
                     id="companyProfileSlideshow"
                     data-page-base="<?= base_url('assets/pdf_assets/' . rawurlencode('Katalog Boss Spareparts Final_Page')); ?>">
                    <p class="company-profile-preview-status" id="companyProfileSlideStatus" role="status" aria-live="polite" hidden></p>
                    <img class="company-profile-slide-image"
                         id="companyProfileSlideImage"
                         src="<?= base_url('assets/pdf_assets/' . rawurlencode('Katalog Boss Spareparts Final_Page1.jpg')); ?>"
                         alt="Halaman 1 dari Katalog Boss Spareparts">
                    <div class="company-profile-book-cover" aria-hidden="true">
                        <img src="<?= base_url('assets/pdf_assets/' . rawurlencode('Katalog Boss Spareparts Final_Page1.jpg')); ?>" alt="">
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-2 py-3">
                    <button class="btn btn-outline-secondary" id="companyProfilePreviousPage" type="button" aria-label="Halaman sebelumnya" disabled>
                        <i class="fa-solid fa-chevron-left me-sm-1" aria-hidden="true"></i><span class="d-none d-sm-inline">Sebelumnya</span>
                    </button>
                    <span class="fw-semibold text-muted text-center" id="companyProfilePageCounter" aria-live="polite">Halaman 1 dari 26</span>
                    <button class="btn btn-outline-secondary" id="companyProfileNextPage" type="button" aria-label="Halaman selanjutnya">
                        <span class="d-none d-sm-inline">Selanjutnya</span><i class="fa-solid fa-chevron-right ms-sm-1" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var companyProfileModal = document.getElementById('companyProfilePreview');
        var companyProfileSlideshow = document.getElementById('companyProfileSlideshow');
        var companyProfileSlideImage = document.getElementById('companyProfileSlideImage');
        var companyProfileBookCoverImage = companyProfileModal.querySelector('.company-profile-book-cover img');
        var companyProfileStatus = companyProfileModal.querySelector('.company-profile-preview-status');
        var companyProfilePageCounter = document.getElementById('companyProfilePageCounter');
        var companyProfilePreviousPage = document.getElementById('companyProfilePreviousPage');
        var companyProfileNextPage = document.getElementById('companyProfileNextPage');
        var companyProfilePageBase = companyProfileSlideshow.getAttribute('data-page-base');
        var companyProfileCurrentPage = 1;
        var companyProfilePageCount = 26;
        var companyProfileIsTurning = false;
        var companyProfilePreviewPages = document.getElementById('companyProfilePreviewPages');
        var companyProfilePreviewPageImages = [
            document.getElementById('companyProfilePreviewPageLeft'),
            document.getElementById('companyProfilePreviewPageRight')
        ];
        var companyProfilePreviewButtons = document.querySelectorAll('[data-bs-target="#companyProfilePreview"]');
        var companyProfilePreviewFirstPage = 1;
        var companyProfilePreviewTimer = null;
        var companyProfilePreviewChanging = false;
        var companyProfilePreviewTrigger = companyProfilePreviewPages.parentElement;
        var companyProfileReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        function updateCompanyProfileControls() {
            companyProfilePreviousPage.disabled = companyProfileIsTurning || companyProfileCurrentPage === 1;
            companyProfileNextPage.disabled = companyProfileIsTurning || companyProfileCurrentPage === companyProfilePageCount;
            companyProfilePageCounter.textContent = 'Halaman ' + companyProfileCurrentPage + ' dari ' + companyProfilePageCount;
        }

        function setCompanyProfilePreviewPages(firstPage) {
            if (companyProfilePreviewChanging) {
                return;
            }

            if (firstPage > 25) {
                firstPage = 1;
            }

            companyProfilePreviewChanging = true;
            var pages = [firstPage, firstPage + 1];
            var loadedImages = 0;
            var failed = false;
            var previews = pages.map(function (pageNumber) {
                var preview = new Image();
                preview.onload = function () {
                    loadedImages += 1;
                    if (loadedImages !== pages.length || failed) {
                        return;
                    }

                    companyProfilePreviewPages.classList.add('is-turning');
                    window.setTimeout(function () {
                        companyProfilePreviewPageImages[0].src = previews[0].src;
                        companyProfilePreviewPageImages[1].src = previews[1].src;
                        companyProfilePreviewFirstPage = firstPage;
                        companyProfilePreviewPages.classList.remove('is-turning');
                        companyProfilePreviewChanging = false;
                    }, companyProfileReducedMotion.matches ? 0 : 350);
                };
                preview.onerror = function () {
                    failed = true;
                    companyProfilePreviewChanging = false;
                    companyProfilePreviewPages.classList.remove('is-turning');
                    console.error('Gagal memuat halaman ' + pageNumber + ' preview Company Profile.');
                };
                preview.src = companyProfilePageBase + pageNumber + '.jpg';
                return preview;
            });
        }

        function startCompanyProfilePreview() {
            if (companyProfilePreviewTimer !== null || companyProfileReducedMotion.matches) {
                return;
            }

            companyProfilePreviewTimer = window.setInterval(function () {
                if (!document.hidden && !companyProfileModal.classList.contains('show')) {
                    setCompanyProfilePreviewPages(companyProfilePreviewFirstPage + 2);
                }
            }, 3000);
        }

        function stopCompanyProfilePreview() {
            if (companyProfilePreviewTimer !== null) {
                window.clearInterval(companyProfilePreviewTimer);
                companyProfilePreviewTimer = null;
            }
        }

        function turnCompanyProfilePage(direction) {
            var nextPage = companyProfileCurrentPage + direction;
            if (companyProfileIsTurning || nextPage < 1 || nextPage > companyProfilePageCount) {
                return;
            }

            companyProfileIsTurning = true;
            companyProfileStatus.hidden = true;
            updateCompanyProfileControls();

            var nextPageImage = new Image();
            nextPageImage.onload = function () {
                var animationClass = direction > 0 ? 'is-turning-next' : 'is-turning-previous';
                companyProfileSlideshow.classList.add(animationClass);

                window.setTimeout(function () {
                    companyProfileCurrentPage = nextPage;
                    companyProfileSlideImage.src = nextPageImage.src;
                    companyProfileSlideImage.alt = 'Halaman ' + nextPage + ' dari Katalog Boss Spareparts';
                    companyProfileSlideshow.classList.remove(animationClass);
                    companyProfileIsTurning = false;
                    updateCompanyProfileControls();
                }, 350);
            };

            nextPageImage.onerror = function () {
                companyProfileIsTurning = false;
                companyProfileStatus.textContent = 'Halaman ' + nextPage + ' gagal dimuat. Silakan coba kembali.';
                companyProfileStatus.hidden = false;
                console.error('Gagal memuat halaman ' + nextPage + ' Company Profile.');
                updateCompanyProfileControls();
            };

            nextPageImage.src = companyProfilePageBase + nextPage + '.jpg';
        }

        companyProfilePreviousPage.addEventListener('click', function () {
            turnCompanyProfilePage(-1);
        });

        companyProfileNextPage.addEventListener('click', function () {
            turnCompanyProfilePage(1);
        });

        Array.prototype.forEach.call(companyProfilePreviewButtons, function (button) {
            button.addEventListener('click', function () {
                companyProfileCurrentPage = companyProfilePreviewFirstPage;
                companyProfileSlideImage.src = companyProfilePageBase + companyProfileCurrentPage + '.jpg';
                companyProfileSlideImage.alt = 'Halaman ' + companyProfileCurrentPage + ' dari Katalog Boss Spareparts';
                companyProfileBookCoverImage.src = companyProfileSlideImage.src;
                updateCompanyProfileControls();
            });
        });

        companyProfilePreviewTrigger.addEventListener('focusin', stopCompanyProfilePreview);
        companyProfilePreviewTrigger.addEventListener('focusout', startCompanyProfilePreview);
        startCompanyProfilePreview();

        companyProfileModal.addEventListener('hidden.bs.modal', function () {
            startCompanyProfilePreview();

            if (window.location.hash === '#companyProfilePreview') {
                window.history.replaceState(null, document.title, window.location.pathname + window.location.search);
            }
        });

        companyProfileModal.addEventListener('show.bs.modal', stopCompanyProfilePreview);

        document.addEventListener('keydown', function (event) {
            if (!companyProfileModal.classList.contains('show')) {
                return;
            }

            if (event.key === 'ArrowLeft') {
                turnCompanyProfilePage(-1);
            } else if (event.key === 'ArrowRight') {
                turnCompanyProfilePage(1);
            }
        });

        function openCompanyProfilePreview() {
            if (window.location.hash === '#companyProfilePreview') {
                bootstrap.Modal.getOrCreateInstance(companyProfileModal).show();
            }
        }

        window.addEventListener('hashchange', openCompanyProfilePreview);
        openCompanyProfilePreview();
    });
</script>

<!-- Daftar Produk Baru-->




<!-- Articles -->
<section id="artikel" class="container my-5 text-center">
    <h2 class="fw-bold mb-4">Artikel & Informasi</h2>
    <?php if (!empty($articles)): ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 justify-content-center">
            <?php foreach ($articles as $article): ?>
                <div class="col">
                    <article class="article-card card h-100 shadow-sm border-0">
                        <?php if (!empty($article->image)): ?>
                            <img src="<?= base_url('assets/uploads/articles/' . rawurlencode($article->image)); ?>" class="article-card-image card-img-top" alt="<?= html_escape($article->title); ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <p class="text-muted small mb-2"><?= html_escape(date('d-m-Y', strtotime($article->created_at))); ?></p>
                            <h5 class="card-title fw-bold"><?= html_escape($article->title); ?></h5>
                            <p class="card-text text-muted" style="display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden;"><?= html_escape(strip_tags($article->content)); ?></p>
                            <a href="<?= site_url('catalog/artikel/' . (int) $article->id); ?>" class="btn btn-outline-primary btn-sm">Baca selengkapnya</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted">Artikel akan segera hadir.</p>
    <?php endif; ?>
</section>
