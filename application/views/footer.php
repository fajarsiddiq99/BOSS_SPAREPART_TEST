<?php $boss_inquiry_url = site_url('catalog/inquiry'); ?>
<style>
    .boss-footer {
        color: #c5c5ce;
        background: #17171d;
    }

    .boss-footer-cta {
        border-bottom: 1px solid rgba(255, 255, 255, .1);
        background: linear-gradient(110deg, #21131d, #17171d 65%);
    }

    .boss-footer-accent {
        color: #ff009d;
    }

    .boss-footer h2,
    .boss-footer h3 {
        color: #fff;
    }

    .boss-footer h3 {
        margin-bottom: 1rem;
        font-family: inherit !important;
        font-size: .9rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .boss-footer p {
        color: #a9a9b3;
    }

    .boss-footer-link {
        display: inline-flex;
        align-items: center;
        gap: .65rem;
        color: #c5c5ce;
        text-decoration: none;
    }

    .boss-footer-link:hover,
    .boss-footer-link:focus-visible {
        color: #fff;
    }

    .boss-footer-link i {
        width: 1rem;
        color: #ff009d;
        text-align: center;
    }

    .boss-footer-socials {
        display: flex;
        flex-wrap: wrap;
        gap: .65rem;
    }

    .boss-footer-social {
        display: inline-flex;
        width: 2.5rem;
        height: 2.5rem;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 50%;
        color: #fff;
        font-size: 1.1rem;
    }

    .boss-footer-social img {
        width: 1.25rem;
        height: 1.25rem;
        object-fit: contain;
    }

    .boss-footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, .1);
        color: #92929c;
        font-size: .875rem;
    }

    .boss-whatsapp-float {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 1030;
        display: inline-flex;
        width: 58px;
        height: 58px;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        background: #25d366;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .28);
        color: #fff;
        font-size: 32px;
        line-height: 1;
        text-decoration: none;
        transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease;
    }

    .boss-whatsapp-float:hover {
        transform: translateY(-3px);
        background: #1ebe5d;
        box-shadow: 0 7px 20px rgba(0, 0, 0, .32);
        color: #fff;
    }

    .boss-whatsapp-float:focus-visible {
        outline: 3px solid #fff;
        outline-offset: 3px;
    }

    @media (max-width: 575.98px) {
        .boss-whatsapp-float {
            right: 16px;
            bottom: 16px;
            width: 54px;
            height: 54px;
            font-size: 29px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .boss-whatsapp-float {
            transition: none;
        }
    }
</style>

<footer class="boss-footer">
    <div class="boss-footer-cta py-4 py-md-5">
        <div class="container d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <p class="boss-footer-accent fw-bold text-uppercase small mb-2">Butuh bantuan mencari part?</p>
                <h2 class="h4 fw-bold mb-0">Kami siap membantu kebutuhan alat Anda.</h2>
            </div>
            <a class="btn btn-success fw-bold px-4 py-2 align-self-start align-self-md-center"
               href="<?= $boss_inquiry_url; ?>">
                <i class="fa-brands fa-whatsapp me-2" aria-hidden="true"></i>Hubungi Kami
            </a>
        </div>
    </div>

    <div class="container py-5">
        <div class="row g-4 g-lg-5">
            <div class="col-12 col-lg-4">
                <a class="d-inline-flex align-items-center gap-3 text-decoration-none mb-3" href="<?= site_url('catalog'); ?>">
                    <img src="<?= base_url('assets/' . rawurlencode('LOGO FIX BOSS SPAREPARTS.png')); ?>"
                         alt="Logo Boss Spare Parts"
                         width="58"
                         height="46"
                         style="object-fit: contain;">
                    <span class="fw-bold text-white">BOSS<span class="boss-footer-accent">SPAREPARTS</span></span>
                </a>
                <p class="mb-0" style="max-width: 390px;">
                    Penyedia suku cadang untuk alat berat dan mesin diesel. Tanyakan ketersediaan part yang sesuai dengan kebutuhan Anda.
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <h3>Navigasi</h3>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a class="boss-footer-link" href="<?= site_url('catalog/detail'); ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>Katalog sparepart</a></li>
                    <li><a class="boss-footer-link" href="<?= site_url('catalog') . '#tentang-kami'; ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>Tentang kami</a></li>
                    <li><a class="boss-footer-link" href="<?= site_url('catalog') . '#artikel'; ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>Artikel & informasi</a></li>
                    <li><a class="boss-footer-link" href="<?= site_url('catalog') . '#companyProfilePreview'; ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>Company Profile</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h3>Hubungi kami</h3>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li>
                        <a class="boss-footer-link" href="<?= $boss_inquiry_url; ?>">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>WhatsApp: 0822-2423-1983
                        </a>
                    </li>
                    <li>
                        <a class="boss-footer-link" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode('Dusun Krikilan Krikilan Kec. Driyorejo Kabupaten Gresik Jawa Timur'); ?>" target="_blank" rel="noopener noreferrer">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <span>Dusun Krikilan, Kec. Driyorejo, Kabupaten Gresik, Jawa Timur</span>
                        </a>
                    </li>
                    <li><span class="boss-footer-link"><i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i>Suku cadang alat berat & mesin diesel</span></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h3>Marketplace & media sosial</h3>
                <div class="boss-footer-socials" aria-label="Akun marketplace dan media sosial">
                    <a class="boss-footer-social" href="https://s.shopee.co.id/AUulKdAvat" target="_blank" rel="noopener noreferrer" aria-label="Kunjungi toko Boss Spareparts di Shopee" title="Shopee">
                        <img src="https://cdn.simpleicons.org/shopee/EE4D2D" alt="">
                    </a>
                    <a class="boss-footer-social" href="https://tk.tokopedia.com/ZSg1cB4Ef/" target="_blank" rel="noopener noreferrer" aria-label="Kunjungi toko Boss Spareparts di Tokopedia" title="Tokopedia">
                        <img src="https://www.tokopedia.com/favicon.ico" alt="">
                    </a>
                    <a class="boss-footer-social" href="https://www.tiktok.com/@boss.spareparts.id?_r=1&amp;_t=ZS-9AXOGe5Np6z" target="_blank" rel="noopener noreferrer" aria-label="Kunjungi akun TikTok Boss Spareparts" title="TikTok">
                        <img src="https://cdn.simpleicons.org/tiktok/FFFFFF" alt="">
                    </a>
                    <a class="boss-footer-social" href="https://instagram.com/boss.spareparts.id?cplk=aXhmaHZ2Y3k5dDhv" target="_blank" rel="noopener noreferrer" aria-label="Kunjungi akun Instagram Boss Spareparts" title="Instagram">
                        <img src="https://cdn.simpleicons.org/instagram/E4405F" alt="">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="boss-footer-bottom py-3">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <span>&copy; <?= date('Y'); ?> Boss Sparepart. Hak cipta dilindungi.</span>
            <a class="boss-footer-link" href="<?= site_url('catalog'); ?>"><i class="fa-solid fa-arrow-up" aria-hidden="true"></i>Kembali ke atas</a>
        </div>
    </div>
</footer>
<a class="boss-whatsapp-float"
   href="<?= $boss_inquiry_url; ?>"
   aria-label="Hubungi Boss Spareparts melalui WhatsApp">
    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
</a>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
