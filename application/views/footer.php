<?php
$boss_inquiry_url = site_url('catalog/inquiry');
$boss_whatsapp_url = 'https://wa.me/6282224231983';
$boss_admin_message = 'Halo Admin Boss Spareparts, saya ingin bertanya mengenai produk dan ketersediaan sparepart. Mohon dibantu.';
$boss_admin_whatsapp_url = $boss_whatsapp_url . '?' . http_build_query(array('text' => $boss_admin_message));
?>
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
        padding: 0;
        cursor: pointer;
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

    .boss-support-menu,
    .boss-ai-chat {
        position: fixed;
        right: 24px;
        bottom: 94px;
        z-index: 1040;
        width: 350px;
        max-width: calc(100vw - 32px);
        overflow: hidden;
        border: 1px solid rgba(220, 53, 69, .16);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 12px 36px rgba(32, 20, 28, .2);
        color: #25232a;
    }

    .boss-support-menu[hidden],
    .boss-ai-chat[hidden] {
        display: none !important;
    }

    .boss-support-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .9rem 1rem;
        background: linear-gradient(120deg, #fd008b, #dc3545);
        color: #fff;
    }

    .boss-support-header strong {
        font-size: .95rem;
    }

    .boss-support-close {
        display: inline-flex;
        width: 2rem;
        height: 2rem;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, .18);
        color: #fff;
    }

    .boss-support-close:hover,
    .boss-support-close:focus-visible {
        background: rgba(255, 255, 255, .3);
    }

    .boss-support-content {
        padding: 1rem;
    }

    .boss-support-option {
        display: flex;
        width: 100%;
        align-items: center;
        gap: .85rem;
        padding: .8rem;
        border: 1px solid #ece8eb;
        border-radius: .8rem;
        background: #fff;
        color: #25232a;
        text-align: left;
        text-decoration: none;
        transition: border-color .2s ease, background-color .2s ease, transform .2s ease;
    }

    .boss-support-option + .boss-support-option {
        margin-top: .65rem;
    }

    .boss-support-option:hover,
    .boss-support-option:focus-visible {
        transform: translateY(-2px);
        border-color: #fd008b;
        background: #fff5f9;
        color: #25232a;
    }

    .boss-support-option-icon {
        display: inline-flex;
        width: 2.6rem;
        height: 2.6rem;
        flex: 0 0 2.6rem;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #fff0f6;
        color: #e51b70;
        font-size: 1.15rem;
    }

    .boss-support-option-admin .boss-support-option-icon {
        background: #e8f9ef;
        color: #168a4a;
    }

    .boss-support-option-copy {
        display: grid;
        gap: .15rem;
    }

    .boss-support-option-copy small {
        color: #74717a;
    }

    .boss-ai-chat {
        display: flex;
        max-height: min(520px, calc(100vh - 120px));
        flex-direction: column;
    }

    .boss-ai-chat-heading {
        display: flex;
        align-items: center;
        gap: .6rem;
    }

    .boss-ai-demo-badge {
        padding: .16rem .4rem;
        border-radius: 1rem;
        background: rgba(255, 255, 255, .2);
        font-size: .65rem;
        font-weight: 700;
        letter-spacing: .04em;
    }

    .boss-ai-chat-messages {
        display: flex;
        min-height: 170px;
        flex: 1;
        flex-direction: column;
        gap: .65rem;
        overflow-y: auto;
        padding: 1rem;
        background: #faf8f9;
    }

    .boss-ai-message {
        max-width: 88%;
        align-self: flex-start;
        padding: .65rem .8rem;
        border-radius: .9rem .9rem .9rem .2rem;
        background: #fff;
        box-shadow: 0 1px 4px rgba(0, 0, 0, .08);
        font-size: .9rem;
        line-height: 1.45;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .boss-ai-message-user {
        align-self: flex-end;
        border-radius: .9rem .9rem .2rem .9rem;
        background: #ffe8f2;
    }

    .boss-ai-chat-form {
        display: flex;
        gap: .5rem;
        padding: .75rem 1rem .5rem;
    }

    .boss-ai-chat-input {
        min-width: 0;
        flex: 1;
        border: 1px solid #ded9dd;
        border-radius: 1.3rem;
        padding: .55rem .85rem;
        font: inherit;
        font-size: .9rem;
    }

    .boss-ai-chat-input:focus {
        border-color: #fd008b;
        outline: 2px solid rgba(253, 0, 139, .14);
    }

    .boss-ai-send {
        width: 2.45rem;
        height: 2.45rem;
        flex: 0 0 2.45rem;
        border: 0;
        border-radius: 50%;
        background: #fd008b;
        color: #fff;
    }

    .boss-ai-chat-note {
        margin: 0;
        padding: 0 .9rem .6rem;
        color: #74717a;
        font-size: .72rem;
        text-align: center;
    }

    .boss-ai-handoff {
        display: block;
        margin: 0 .9rem .9rem;
        padding: .65rem .8rem;
        border-radius: .55rem;
        background: #198754;
        color: #fff;
        font-size: .88rem;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
    }

    .boss-ai-handoff:hover,
    .boss-ai-handoff:focus-visible {
        background: #157347;
        color: #fff;
    }

    @media (max-width: 575.98px) {
        .boss-whatsapp-float {
            right: 16px;
            bottom: 16px;
            width: 54px;
            height: 54px;
            font-size: 29px;
        }

        .boss-support-menu,
        .boss-ai-chat {
            right: 16px;
            bottom: 82px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .boss-whatsapp-float,
        .boss-support-option {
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
                    <li><a class="boss-footer-link" href="<?= site_url('catalog') . '#produk'; ?>"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i>Kategori Produk</a></li>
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
<div class="boss-support-widget">
    <div class="boss-support-menu" id="bossSupportMenu" role="dialog" aria-label="Pilih layanan bantuan" hidden>
        <div class="boss-support-header">
            <strong>Ada yang bisa kami bantu?</strong>
            <button class="boss-support-close" type="button" data-close-support aria-label="Tutup menu bantuan">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
        <div class="boss-support-content">
            <p class="small text-muted mb-3">Pilih cara untuk bertanya.</p>
            <button class="boss-support-option" type="button" id="bossOpenAiChat">
                <span class="boss-support-option-icon"><i class="fa-solid fa-robot" aria-hidden="true"></i></span>
                <span class="boss-support-option-copy">
                    <strong>Tanya AI</strong>
                    <small>Chat demo dengan asisten virtual</small>
                </span>
            </button>
            <a class="boss-support-option boss-support-option-admin"
               href="<?= html_escape($boss_admin_whatsapp_url); ?>"
               target="_blank"
               rel="noopener noreferrer">
                <span class="boss-support-option-icon"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                <span class="boss-support-option-copy">
                    <strong>Tanya Admin</strong>
                    <small>Lanjut ke WhatsApp Boss Spareparts</small>
                </span>
            </a>
        </div>
    </div>

    <section class="boss-ai-chat" id="bossAiChat" role="dialog" aria-label="Chat demo Tanya AI" data-whatsapp-url="<?= html_escape($boss_whatsapp_url); ?>" hidden>
        <div class="boss-support-header">
            <div class="boss-ai-chat-heading">
                <strong>Asisten Boss Spareparts</strong>
                <span class="boss-ai-demo-badge">DEMO</span>
            </div>
            <button class="boss-support-close" type="button" data-close-chat aria-label="Tutup chat">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
        <div class="boss-ai-chat-messages" id="bossAiChatMessages" aria-live="polite"></div>
        <form class="boss-ai-chat-form" id="bossAiChatForm">
            <label class="visually-hidden" for="bossAiChatInput">Tulis pertanyaan</label>
            <input class="boss-ai-chat-input" id="bossAiChatInput" type="text" maxlength="500" placeholder="Tulis pertanyaan..." autocomplete="off" required>
            <button class="boss-ai-send" type="submit" aria-label="Kirim pertanyaan">
                <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
            </button>
        </form>
        <p class="boss-ai-chat-note">Mode demo: jawaban belum terhubung ke AI atau data stok.</p>
        <a class="boss-ai-handoff" id="bossAiHandoff" href="<?= html_escape($boss_admin_whatsapp_url); ?>" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp me-1" aria-hidden="true"></i>Teruskan percakapan ke Admin
        </a>
    </section>

    <button class="boss-whatsapp-float"
            id="bossSupportLauncher"
            type="button"
            aria-controls="bossSupportMenu"
            aria-expanded="false"
            aria-label="Pilih Tanya AI atau Tanya Admin">
    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </button>
</div>
<script>
    (function () {
        var launcher = document.getElementById('bossSupportLauncher');
        var menu = document.getElementById('bossSupportMenu');
        var chat = document.getElementById('bossAiChat');
        var openAiButton = document.getElementById('bossOpenAiChat');
        var closeMenuButton = menu.querySelector('[data-close-support]');
        var closeChatButton = chat.querySelector('[data-close-chat]');
        var chatForm = document.getElementById('bossAiChatForm');
        var chatInput = document.getElementById('bossAiChatInput');
        var chatMessages = document.getElementById('bossAiChatMessages');
        var handoffLink = document.getElementById('bossAiHandoff');
        var messages = [];

        function showPanel(panel) {
            menu.hidden = panel !== 'menu';
            chat.hidden = panel !== 'chat';
            launcher.setAttribute('aria-expanded', panel === 'closed' ? 'false' : 'true');
        }

        function addMessage(role, text) {
            var message = document.createElement('div');
            message.className = 'boss-ai-message' + (role === 'user' ? ' boss-ai-message-user' : '');
            message.textContent = text;
            chatMessages.appendChild(message);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            messages.push({ role: role, text: text });
        }

        function openChat() {
            if (messages.length === 0) {
                addMessage('assistant', 'Halo! Saya asisten virtual Boss Spareparts versi demo. Saya bisa membantu menyiapkan pertanyaan Anda untuk admin.');
            }
            showPanel('chat');
            chatInput.focus();
        }

        launcher.addEventListener('click', function () {
            showPanel(menu.hidden && chat.hidden ? 'menu' : 'closed');
        });

        openAiButton.addEventListener('click', openChat);

        closeMenuButton.addEventListener('click', function () {
            showPanel('closed');
            launcher.focus();
        });

        closeChatButton.addEventListener('click', function () {
            showPanel('menu');
            openAiButton.focus();
        });

        chatForm.addEventListener('submit', function (event) {
            event.preventDefault();
            var question = chatInput.value.trim();
            if (!question) {
                return;
            }

            addMessage('user', question);
            chatInput.value = '';
            addMessage('assistant', 'Terima kasih atas pertanyaannya. Ini masih mode demo, jadi saya belum dapat memastikan stok atau harga. Teruskan percakapan ke admin agar dibantu dengan informasi terbaru.');
        });

        handoffLink.addEventListener('click', function () {
            var transcript = messages.map(function (message) {
                return (message.role === 'user' ? 'Pelanggan' : 'Asisten demo') + ': ' + message.text;
            }).join('\n');
            var handoffMessage = 'Halo Admin Boss Spareparts, mohon bantu menindaklanjuti percakapan ini:\n' + transcript;
            var whatsappUrl = new URL(chat.dataset.whatsappUrl);
            whatsappUrl.searchParams.set('text', handoffMessage);
            handoffLink.href = whatsappUrl.toString();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && (!menu.hidden || !chat.hidden)) {
                showPanel('closed');
                launcher.focus();
            }
        });
    }());
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
