<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <p class="text-uppercase fw-bold small mb-2" style="color: #ff009d;">Hubungi Boss Spareparts</p>
                    <h1 class="h3 fw-bold mb-2">Tanya ketersediaan sparepart</h1>
                    <p class="text-muted mb-4">Isi data berikut. Pesan akan dicatat agar admin dapat menindaklanjutinya, lalu Anda akan diarahkan ke WhatsApp.</p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger" role="alert"><?= html_escape($error); ?></div>
                    <?php endif; ?>

                    <form action="<?= site_url('catalog/send_inquiry'); ?>" method="post">
                        <div class="mb-3">
                            <label for="customer_name" class="form-label fw-semibold">Nama</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" maxlength="100" required value="<?= html_escape($customer_name); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="whatsapp" class="form-label fw-semibold">Nomor WhatsApp</label>
                            <input type="tel" class="form-control" id="whatsapp" name="whatsapp" maxlength="20" required value="<?= html_escape($whatsapp); ?>" placeholder="Contoh: 081234567890">
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label fw-semibold">Pesan / sparepart yang dicari</label>
                            <textarea class="form-control" id="message" name="message" rows="5" maxlength="2000" required><?= html_escape($message); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-success fw-bold px-4 py-2">
                            <i class="fa-brands fa-whatsapp me-2" aria-hidden="true"></i>Simpan &amp; lanjut ke WhatsApp
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
