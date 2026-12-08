ALTER TABLE `categories`
    ADD COLUMN `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER `slug`;

UPDATE `categories`
SET `category_name` = 'Mesin (Engine) & Pendingin',
    `slug` = 'mesin-engine-pendingin',
    `sort_order` = 4
WHERE `id` = 1;

UPDATE `categories`
SET `category_name` = 'Undercarriage & Fastener',
    `slug` = 'undercarriage-fastener',
    `sort_order` = 7
WHERE `id` = 2;

UPDATE `categories`
SET `category_name` = 'Sistem Hidrolik & Pompa Beton',
    `slug` = 'sistem-hidrolik-pompa-beton',
    `sort_order` = 3
WHERE `id` = 3;

UPDATE `categories`
SET `category_name` = 'Filter (Filtrasi)',
    `slug` = 'filter-filtrasi',
    `sort_order` = 2
WHERE `id` = 4;

UPDATE `categories`
SET `category_name` = 'Kelistrikan (Electrical)',
    `slug` = 'kelistrikan-electrical',
    `sort_order` = 1
WHERE `id` = 5;

INSERT INTO `categories` (`id`, `category_name`, `slug`, `sort_order`) VALUES
    (6, 'Lifting, Rigging & Tools', 'lifting-rigging-tools', 5),
    (7, 'Bearing & Seal', 'bearing-seal', 6),
    (8, 'Sistem Pengereman (Brake System)', 'sistem-pengereman-brake-system', 8),
    (9, 'Transmisi & Kopling (Drivetrain)', 'transmisi-kopling-drivetrain', 9),
    (10, 'Attachment & Ground Engaging Tools (GET)', 'attachment-ground-engaging-tools-get', 10),
    (11, 'Konstruksi & Prestressing', 'konstruksi-prestressing', 11),
    (12, 'Pengelasan (Welding)', 'pengelasan-welding', 12),
    (13, 'Instrumen & Alat Ukur', 'instrumen-alat-ukur', 13),
    (14, 'Ban & Karet (Tire & Rubber)', 'ban-karet-tire-rubber', 14),
    (15, 'Aksesoris Kabin & Umum', 'aksesoris-kabin-umum', 15)
ON DUPLICATE KEY UPDATE
    `category_name` = VALUES(`category_name`),
    `slug` = VALUES(`slug`),
    `sort_order` = VALUES(`sort_order`);
