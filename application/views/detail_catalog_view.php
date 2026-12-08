<div id="katalog" class="container my-5">
    <div class="mb-3">
        <a href="<?= site_url('catalog'); ?>" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Kembali ke Beranda
        </a>
    </div>

    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-1"><?= $selected_category_name ? html_escape($selected_category_name) : 'Daftar Sparepart'; ?></h2>
            <p class="text-muted mb-0">Temukan sparepart sesuai kategori yang Anda butuhkan.</p>
        </div>
        <span class="badge rounded-pill bg-white text-dark border px-3 py-2 align-self-start align-self-md-auto">
            <?= count($spareparts); ?> produk
        </span>
    </div>

    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <h3 class="h6 fw-bold p-3 mb-0 border-bottom">Kategori Produk</h3>
                    <nav class="list-group list-group-flush" aria-label="Navigasi kategori produk">
                        <a
                            href="<?= site_url('catalog/detail'); ?>"
                            class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 <?= $selected_category_id === NULL ? 'active' : ''; ?>"
                            <?= $selected_category_id === NULL ? 'aria-current="page"' : ''; ?>
                        >
                            <span>Semua Produk</span>
                            <i class="fa-solid fa-chevron-right small" aria-hidden="true"></i>
                        </a>
                        <?php foreach ($categories as $category): ?>
                            <?php $is_selected = $selected_category_id === (int) $category->id; ?>
                            <a
                                href="<?= site_url('catalog/detail') . '?category=' . (int) $category->id; ?>"
                                class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 <?= $is_selected ? 'active' : ''; ?>"
                                <?= $is_selected ? 'aria-current="page"' : ''; ?>
                            >
                                <span><?= html_escape($category->category_name); ?></span>
                                <i class="fa-solid fa-chevron-right small" aria-hidden="true"></i>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>
        </aside>

        <main class="col-lg-9">
            <?php if (!empty($spareparts)): ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
                    <?php foreach ($spareparts as $row): ?>
                        <div class="col">
                            <div class="card catalog-sparepart-card h-100 shadow-sm border-0">
                                <?php if (!empty($row->image)): ?>
                                    <img src="<?= base_url('assets/uploads/spareparts/' . rawurlencode($row->image)); ?>" class="card-img-top catalog-sparepart-image" alt="<?= html_escape($row->part_name); ?>" style="height: 230px; object-fit: contain; background-color: #f8f9fa;">
                                <?php else: ?>
                                    <div class="catalog-sparepart-image d-flex align-items-center justify-content-center text-secondary bg-light" style="height: 220px;" aria-label="Foto produk belum tersedia">
                                        <i class="fa-regular fa-image fa-3x" aria-hidden="true"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body catalog-sparepart-body">
                                    <div class="catalog-sparepart-heading">
                                        <div class="catalog-sparepart-badges">
                                            <span class="badge bg-secondary"><?= html_escape($row->category_name); ?></span>
                                            <span class="badge bg-warning text-dark"><?= $row->brand; ?></span>
                                        </div>
                                        <h5 class="card-title fw-bold text-dark"><?= $row->part_name; ?></h5>
                                    </div>
                                    <div class="catalog-sparepart-details">
                                        <p class="text-muted small mb-1"><strong>Part Number:</strong> <?= $row->part_number; ?></p>
                                        <p class="text-muted small mb-3"><strong>Model:</strong> <?= $row->heavy_equipment_model; ?></p>
                                    </div>
                                    <div class="catalog-sparepart-footer">
                                        <h6 class="text-primary fw-bold mb-3">Rp <?= number_format($row->price, 0, ',', '.'); ?></h6>
                                        <span class="catalog-sparepart-description">Deskripsi</span>
                                        <a href="<?= site_url('catalog/inquiry') . '?' . http_build_query(array('message' => 'Halo Admin Boss Spareparts, saya ingin bertanya dan memesan sparepart berikut: ' . $row->part_name . ' (Part Number: ' . $row->part_number . '). Mohon info ketersediaan dan harga. Terima kasih.')); ?>" class="btn btn-sm btn-success fw-bold"><i class="fa-brands fa-whatsapp me-1"></i> Tanya </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-box-open fa-2x text-secondary mb-3" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold">Belum ada sparepart di kategori ini</h3>
                        <p class="text-muted mb-3">Silakan pilih kategori lain atau lihat semua produk.</p>
                        <a href="<?= site_url('catalog/detail'); ?>" class="btn btn-outline-primary">Lihat semua produk</a>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>
