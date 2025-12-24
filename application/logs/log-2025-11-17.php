<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-11-17 00:00:48 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 00:00:48 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 00:00:48 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 00:00:48 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 00:01:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:03:07 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-17 00:03:09 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/U7b149t.php 56
ERROR - 2025-11-17 00:03:24 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 00:03:24 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 00:03:24 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 00:03:24 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 00:03:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:03:49 --> Severity: Warning --> Undefined array key "nama_foto" /var/www/html/application/controllers/Main.php 173
ERROR - 2025-11-17 00:03:49 --> Severity: Warning --> Undefined array key "isi_foto" /var/www/html/application/controllers/Main.php 174
ERROR - 2025-11-17 00:03:49 --> Severity: Warning --> Undefined array key "url_image" /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 00:03:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 00:03:49 --> Severity: Warning --> Undefined array key "tanggal_posting" /var/www/html/application/views/foto_tunggal.php 123
ERROR - 2025-11-17 00:03:49 --> Severity: Warning --> Undefined array key -1 /var/www/html/application/helpers/tgl_indo_helper.php 18
ERROR - 2025-11-17 00:03:49 --> Severity: Warning --> Undefined array key "hits" /var/www/html/application/views/foto_tunggal.php 140
ERROR - 2025-11-17 00:04:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:07:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:08:13 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 00:08:13 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 00:08:13 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 00:08:13 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 00:08:28 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 00:08:28 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 00:08:28 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 00:08:28 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 00:09:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:09:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:10:11 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:10:12 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:10:12 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:11:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:12:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-17 00:12:29 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:12:29 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:12:29 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:18:09 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:18:09 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:18:09 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:18:50 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 00:18:50 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 00:18:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:19:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 00:19:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:19:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 00:19:13 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 00:19:13 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 00:19:13 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 00:19:13 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 00:20:16 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:20:16 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:20:16 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:20:23 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:20:23 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:20:23 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:20:24 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:20:25 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:20:25 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:22:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:22:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:22:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:22:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 00:22:06 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 00:22:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:22:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:25:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:32:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:34:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:35:44 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:35:44 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:35:44 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:36:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:36:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:37:06 --> 404 Page Not Found: Apple_touch_icon_152x152_precomposedpng/index
ERROR - 2025-11-17 00:37:06 --> 404 Page Not Found: Apple_touch_icon_152x152png/index
ERROR - 2025-11-17 00:37:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 00:37:06 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 00:37:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:37:06 --> 404 Page Not Found: Apple_touch_icon_152x152_precomposedpng/index
ERROR - 2025-11-17 00:37:06 --> 404 Page Not Found: Apple_touch_icon_152x152png/index
ERROR - 2025-11-17 00:37:07 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 00:37:07 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 00:37:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:37:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:37:58 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-17 00:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:45:16 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:45:17 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:45:17 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:46:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:47:36 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:47:36 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:47:36 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:50:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:52:23 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 00:52:24 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 00:52:24 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 00:53:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 00:53:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 00:53:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 00:53:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 00:53:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 00:53:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:00:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:00:00 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 01:00:00 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 01:00:57 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 01:00:58 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 01:00:58 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 01:02:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:03:10 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 01:03:10 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 01:03:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:03:33 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 01:03:33 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 01:03:33 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 01:04:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:04:24 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 01:04:24 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 01:04:24 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 01:05:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 01:05:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:05:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 01:06:30 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 01:06:30 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 01:06:30 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 01:08:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:11:58 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 01:11:59 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 01:11:59 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 01:13:34 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 01:13:34 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 01:13:34 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 01:13:40 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 01:13:40 --> 404 Page Not Found: Artikel/wp_login.php
ERROR - 2025-11-17 01:17:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:21:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:21:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 01:21:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 01:24:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:25:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:26:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:34:20 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 01:34:20 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 01:34:20 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 01:34:20 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 01:34:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:40:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:43:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:48:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:48:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:48:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:51:12 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 01:51:13 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 01:51:13 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 01:51:15 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 01:51:16 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 01:51:16 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 01:51:18 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 01:51:19 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 01:51:19 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 01:51:21 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 01:51:21 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 01:51:22 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 01:51:24 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 01:51:25 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 01:51:25 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 01:51:27 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 01:51:28 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 01:51:29 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 01:51:31 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 01:51:31 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 01:51:32 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 01:51:34 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 01:51:35 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 01:51:36 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 01:51:37 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 01:51:38 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 01:51:39 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 01:51:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:51:40 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 01:51:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:51:41 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 01:51:42 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 01:51:44 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 01:51:44 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 01:51:45 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 01:51:47 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 01:51:47 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 01:51:48 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 01:51:50 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 01:51:50 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 01:51:51 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 01:51:53 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 01:51:53 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 01:51:54 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 01:52:13 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 01:52:13 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 01:52:14 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 01:52:16 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 01:52:16 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 01:52:17 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 01:52:19 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 01:52:20 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 01:52:20 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 01:52:22 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 01:52:22 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 01:52:23 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 01:52:25 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 01:52:25 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 01:52:26 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 01:52:28 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 01:52:28 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 01:52:29 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 01:52:31 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 01:52:32 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 01:52:32 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 01:52:34 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 01:52:35 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 01:52:35 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 01:52:37 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 01:52:38 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 01:52:38 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 01:54:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:54:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 01:57:29 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-17 01:57:34 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-17 01:57:36 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-17 01:57:39 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-17 01:57:44 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-17 02:01:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:04:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:07:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 02:07:52 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 02:07:53 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 02:07:53 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 02:07:53 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 02:07:53 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 02:07:53 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 02:07:53 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 02:07:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:07:53 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 02:07:53 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 02:17:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 02:17:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:17:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 02:26:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:29:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 02:29:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 02:34:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:34:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:47:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:49:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:57:05 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 02:57:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 02:57:05 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 02:57:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 03:03:33 --> 404 Page Not Found: 
ERROR - 2025-11-17 03:13:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 03:32:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 03:34:50 --> 404 Page Not Found: _/index
ERROR - 2025-11-17 03:39:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 03:39:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 03:39:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 03:41:50 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 03:50:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 03:55:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 03:55:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 03:59:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 04:09:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 04:15:25 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 04:15:34 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 04:22:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 04:29:34 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 04:30:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 04:35:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 04:38:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 04:40:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 04:40:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 04:40:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 04:45:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 04:48:08 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 04:48:08 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 04:48:08 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 04:52:34 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 04:52:35 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 04:52:35 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 04:53:49 --> 404 Page Not Found: Lakip_files/Laporan%20realisasi%20anggaran.pdf
ERROR - 2025-11-17 04:56:51 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 04:56:51 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 04:56:51 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 04:58:14 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 04:58:14 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 04:58:14 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 04:58:52 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 04:58:52 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 04:58:52 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 05:00:20 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 05:00:21 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 05:00:22 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 05:00:25 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 05:00:25 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 05:00:26 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 05:00:29 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 05:00:30 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 05:00:31 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 05:00:34 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 05:00:34 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 05:00:35 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 05:00:38 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 05:00:38 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 05:00:39 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 05:00:44 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 05:00:45 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 05:00:45 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 05:00:48 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-17 05:00:48 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-17 05:00:50 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 05:00:50 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 05:00:51 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 05:00:55 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:00:56 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:00:57 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:00:59 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 05:00:59 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 05:01:00 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 05:01:02 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 05:01:03 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 05:01:04 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 05:01:06 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 05:01:06 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 05:01:07 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 05:01:10 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:01:11 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:01:11 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:01:15 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 05:01:15 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 05:01:16 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 05:01:19 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 05:01:20 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 05:01:20 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 05:01:43 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 05:01:44 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 05:01:45 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 05:01:48 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 05:01:48 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 05:01:49 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 05:01:52 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 05:01:52 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 05:01:53 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 05:01:56 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 05:01:56 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 05:01:57 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 05:02:00 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 05:02:01 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 05:02:01 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 05:02:04 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 05:02:04 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 05:02:05 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 05:02:07 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 05:02:08 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 05:02:08 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 05:02:11 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 05:02:12 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 05:02:13 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 05:02:16 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 05:02:17 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 05:02:17 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 05:04:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:07:36 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-17 05:07:38 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-17 05:07:39 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-17 05:07:42 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-17 05:07:45 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: 0php/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: Wtsphp/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: 01php/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: 02php/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: 99php/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: S1php/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: S2php/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: S3php/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: S99php/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: Alphp/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: Djphp/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: 1xphp/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: Joxphp/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: Aaphp/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: Acphp/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: A1php/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: Alfphp/index
ERROR - 2025-11-17 05:11:49 --> 404 Page Not Found: Alfaphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Alfaphp7/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Alfacphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Alfxxphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Alfaxphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Alfaxxphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Alpaphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Mydbphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Exphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Zuphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: 281php/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Wp_aaphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Opetphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Godsendphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Sitephp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Uploads/Plugins.php
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Moderatorphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Shintaphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Rawraasphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Fvnkyphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Funkyphp/index
ERROR - 2025-11-17 05:11:50 --> 404 Page Not Found: Fuckphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Cobaphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Pngphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Casperphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Numberv2php/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Wp_loadsphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Wp_trackbackphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Database/index.php
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Database/sql.php
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Database/priv.php
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Privphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Antivirusphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Sanphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Alfasetanphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Wp_admin/wp.php
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Wp_includes/wp.php
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Wp_content/wp.php
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Wp_admin/js
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Cong/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Alpphp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Readmephp/index
ERROR - 2025-11-17 05:11:51 --> 404 Page Not Found: Paranoidhaxphp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: System/libraries
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Classes/file
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Files/leaf.php
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Wp_admin/leaf.php
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Wp_content/leaf.php
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Wp_includes/leaf.php
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Searcherphp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Wp_content/antivirus.php
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Accdocphp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Class_vendorphp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Wp_navigatephp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Sitemaps_xmlphp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Links_opmlphp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Languagephp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Defaultphp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Fierzaphp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Headerphp/index
ERROR - 2025-11-17 05:11:52 --> 404 Page Not Found: Makeasmtpphp/index
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Wp_content/xcc.php
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Wp_content/xcc.php
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Assets/css
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Captcha/priv.php
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Captcha/about.php
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Captcha/captcha.php
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Wrpoliksaphp/index
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Zonephp/index
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Silaphp/index
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Madphp/index
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Geckophp/index
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Fofiphp/index
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Swacyphp/index
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Repository/1x.php
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Repository/shinta.php
ERROR - 2025-11-17 05:11:53 --> 404 Page Not Found: Repository/jox.php
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Repository/css.php
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Nc4r3p1php/index
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Scanphp/index
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Shellterphp/index
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Editphp/index
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Editphp/index
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: 4ism3php/index
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Wp_content/cache
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Class_wp_block_supportsphp/index
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Blog_headerphp/index
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Ciauphp/index
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Themes/frontend
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Plugins/splide
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Plugins/splide
ERROR - 2025-11-17 05:11:54 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/images
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/includes
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/js
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/maint
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_admin/network
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_content/wp_navigate.php
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_content/sitemaps_xml.php
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_content/links_opml.php
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_content/language.php
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_content/default.php
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_content/class_wp_block_supports.php
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Wp_content/blog_header.php
ERROR - 2025-11-17 05:11:55 --> 404 Page Not Found: Assets/images
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Geckophp/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Geckophtml/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Wp_admin/maint
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Marijuanaphp/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Pentesphp/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Pentesterphp/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Anonsecphp/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Anonsecphp7/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Anonsecphtml/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Abbypphtml/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Abypphtml/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Miniphp/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Gel4yphp/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Gel4yphtml/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Skeinedphp/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Pwnphp/index
ERROR - 2025-11-17 05:11:56 --> 404 Page Not Found: Bakphp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Adminnnphp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Wp_admin/includes
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: 0byt3m1n1php/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Wsophp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: LazyShellphp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Sadrazamphp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Indosecphp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Alfasdonatphp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Dwqdonatphp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Wp_blog_headerphp/index
ERROR - 2025-11-17 05:11:57 --> 404 Page Not Found: Wp_cronsphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Alfasphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Itephp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Wp_includes/stats
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Lite_MARphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Wolphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Adminphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Logphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Configphtml/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Brovasphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Glockphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Sbpassphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Outlinephp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Fgggphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Scdcphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Wp_the1mephp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Mahphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Extphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Jpphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Contentphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Wp_scriptsphp/index
ERROR - 2025-11-17 05:11:58 --> 404 Page Not Found: Wp_l0ginphp/index
ERROR - 2025-11-17 05:11:59 --> 404 Page Not Found: Scannerphp/index
ERROR - 2025-11-17 05:11:59 --> 404 Page Not Found: Lestphp/index
ERROR - 2025-11-17 05:11:59 --> 404 Page Not Found: Index1php/index
ERROR - 2025-11-17 05:11:59 --> 404 Page Not Found: Index2php/index
ERROR - 2025-11-17 05:11:59 --> 404 Page Not Found: Index4php/index
ERROR - 2025-11-17 05:11:59 --> 404 Page Not Found: Terminal_rootphp/index
ERROR - 2025-11-17 05:11:59 --> 404 Page Not Found: Lanciaophp/index
ERROR - 2025-11-17 05:11:59 --> 404 Page Not Found: Diarephp/index
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Crotphp/index
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Php19php/index
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Sqlphp/index
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Images/run.php
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Easytoolsphp/index
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Dddphp/index
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Wp_includes/css
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Wp_content/settings.php
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Wp_content/info.php
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Wp_admin/widgets_log.php
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Wp_includes/pomo
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Wp_includes/pomo
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Assets/images
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Wp_admin/.templates.php
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Wp_content/.templates.php
ERROR - 2025-11-17 05:12:00 --> 404 Page Not Found: Wp_includes/.templates.php
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Creditsphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Customizephp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Configphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Wp_blog_opmlphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Edit_commentsphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Editphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Linkphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Albphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Nav_menusphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Networkphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Options_discussionphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Usersphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Wp_signupphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Options_generalphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Checkboxphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: User_newphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Asphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: DB_configshtml/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: Kiannnphp/index
ERROR - 2025-11-17 05:12:01 --> 404 Page Not Found: PluginsHandlingincphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Options_Metaphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Wolv2php/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: 303_Nothingxphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: NothingXphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Configphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Programphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Scphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Boyphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Viewsphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Hokiphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Hidphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Samplephp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Indexxphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Generalphp/index
ERROR - 2025-11-17 05:12:02 --> 404 Page Not Found: Javaphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Litephp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Javanesephp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Seobarbarphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Php_functionphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Saphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Indexphtml/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Seokphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Perkosaphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Postfsphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Votesphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Wpphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Kasphp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Infophp/index
ERROR - 2025-11-17 05:12:03 --> 404 Page Not Found: Alfa403php/index
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Lolalfphp/index
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Jembutphp/index
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Fileadminphp/index
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: FileHandlerphp/index
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: File/idx.php
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: File/alfa.php
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Filemanager/byps.php
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Filemanagerphp/index
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Filemanager/up.php
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Filemanphp/index
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Filephp/index
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Files/indexx.php
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Files/mmk.php
ERROR - 2025-11-17 05:12:04 --> 404 Page Not Found: Filesphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Files/uploader.php
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fileuploaderphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: File/uplod.php
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: File/up.php
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fbiphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fshphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Bssnphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Kominfophp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fsocietyphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fsoxhlphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fuckphp5/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fupphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fvck_php/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fx_miniphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Assets/r1.php
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Fypephp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Gelay_encphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Gmphp/index
ERROR - 2025-11-17 05:12:05 --> 404 Page Not Found: Htphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Mkphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Xmphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Lvphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Ipphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Rbsphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Sasaphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Nullphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Almphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Lolphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Tetephp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: U5mkrphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Footer_templatesphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Nahpehphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Xxxxphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Httpsphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Econfigphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Elementor_prophp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Encodedphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Encryptedphp/index
ERROR - 2025-11-17 05:12:06 --> 404 Page Not Found: Erorphp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Erorrphp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Error303php/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Get_moneyphp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Latespeada1php/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Outlinephp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Jumpingphp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Alfabusuqphp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Alfabusukphp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Kronis224php/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Nvrphp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Aknahsdfsdphp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Autentificationphp/index
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Wp_includes/block_patterns
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Assets/autentification.php
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Upload/autentification.php
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Captcha/autentification.php
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Uploads/autentification.php
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Fonts/montserrat
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-17 05:12:07 --> 404 Page Not Found: Components/get_started
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Components/button
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Components/button
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Assets/readme.php
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Get_moneyphp/index
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Latespeada1php/index
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Alfapassphp/index
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Wp_admin/alfapass.php
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Wp_content/alfapass.php
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Wp_includes/alfapass.php
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Upload/alfapass.php
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Uploads/alfapass.php
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Templates/alfapass.php
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Photo/alfapass.php
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Photos/alfapass.php
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: K0nt0ll4nc1a0c1b41php/index
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Wp_includes/Text
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Wp_samplephp/index
ERROR - 2025-11-17 05:12:08 --> 404 Page Not Found: Wp_commentsphp/index
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Uploads/js.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_includes/ID3
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_includes/ID3
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_includes/IXR
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_includes/IXR
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_includes/Cache.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_admin/lolalf.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_includes/lolalf.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_content/lolalf.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_admin/info.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_admin/.info.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_admin/.wpadmin.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_admin/.wp_admin.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_content/.wpcontent.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_content/.about.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_includes/.about.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_admin/.admin.php
ERROR - 2025-11-17 05:12:09 --> 404 Page Not Found: Wp_content/.admin.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_includes/.admin.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_content/maintenance.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Assets/alfa403.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_admin/alfa403.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_content/alfa403.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_includes/css
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Lock666php/index
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Font_editorphp/index
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Ms_functionsphp/index
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_admin/wp_login.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_includes/wp_login.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Wp_content/wp_login.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Contentsphp/index
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Loadphp/index
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: _/MQyC.php
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Themesphp/index
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Settingsphp/index
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Bottomphp/index
ERROR - 2025-11-17 05:12:10 --> 404 Page Not Found: Yearsphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Sysphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Simplebackupphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Goodsphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Buyerphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Buyphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Specialphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Clickphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Pagesphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Itemphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Searchphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Brandphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Wp_configsphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Pluginphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Functionphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Mahphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Asuphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Mmkphp/index
ERROR - 2025-11-17 05:12:11 --> 404 Page Not Found: Fckphp/index
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Aduhphp/index
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Alophp/index
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_enginephp/index
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_includes/class_wp_link.php
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_includes/wpbuff.php
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Wp_admin/includes
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Containerphp/index
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Entityphp/index
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Stylephp/index
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Constantphp/index
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Accessphp/index
ERROR - 2025-11-17 05:12:12 --> 404 Page Not Found: Localephp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Uninstallphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Arphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Knphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Wp_admin/kn.php
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Wp_content/kn.php
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Wp_includes/kn.php
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Templatesphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Geek_404php/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Iniphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Parameterphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Database_logphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Languagephp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Userphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Operator_langphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Hiddenhaxorphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Backlinkphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Diagram_langphp/index
ERROR - 2025-11-17 05:12:13 --> 404 Page Not Found: Tablecssphp/index
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Mumphp/index
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Blackmambaphp/index
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Alfabypassphp/index
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Styling_cssphp/index
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Sizephp/index
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Wp_libphp/index
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: App/app.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: App/info.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: App/alfa.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: App/system.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: App/alfa403.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: App/gecko.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: App/marijuana.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: App/media.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: App/readme.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Wp_admin/wp_lib.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Wp_content/wp_lib.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Wp_includes/wp_lib.php
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 05:12:14 --> 404 Page Not Found: Wp_admin/fm.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_content/fm.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_includes/fm.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Uploads/default.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Upload/default.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Assets/size.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Upload/size.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_admin/size.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_content/size.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_includes/size.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Cache/styling_css.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_content/uc.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_includes/assets
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_includes/radio.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_admin/radio.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Wp_content/radio.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Assets/radio.php
ERROR - 2025-11-17 05:12:15 --> 404 Page Not Found: Phpinfphp/index
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Kenapaphp/index
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Mau_ngapainphp/index
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Mau_ngapain/index
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Assets/phpinf.php
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Butani/config
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Config/internet.php
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Wp_admin/includes
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Wp_admin/network
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Wp_includes/PHPMailer
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Wp_includes/sitemaps
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Newfilephp/index
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Alfa_asliphp/index
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Alfahphp/index
ERROR - 2025-11-17 05:12:16 --> 404 Page Not Found: Marphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Abyypphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Blankphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Nopassphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Ghostphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Lncphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Koplakphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: No2php/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Other_decodephp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Otherphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Tkphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Ucenphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Wp_backupphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Xiaomphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Alpassphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Asuphtml/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Bcphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Bytephp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Digiphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Hiddenuploaderphp/index
ERROR - 2025-11-17 05:12:17 --> 404 Page Not Found: Dxxphp/index
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Laypasphtml/index
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Orbphp/index
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Phpfmphp/index
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Scan2php/index
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Lauphp/index
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Wp_trackphp/index
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Functionphp/index
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Wp_includes/template.php
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Wp_includes/ID3
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Wp_includes/Text
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Surveipelanggan/indexx.php
ERROR - 2025-11-17 05:12:18 --> 404 Page Not Found: Indoxploitphp/index
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/ts.php
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_includes/ts.php
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_content/ts.php
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/network
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/admins_ajax.php
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_includes/theme_compat
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/images
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/images
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/maint
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/abyyp.php
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_admin/blank.php
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Backend/views
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Assets/run.php
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Upload/run.php
ERROR - 2025-11-17 05:12:19 --> 404 Page Not Found: Vendor/run.php
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Plugin/run.php
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Uploads/run.php
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Cgi_bin/run.php
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Wp_admin/run.php
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Wp_content/run.php
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Wp_includes/run.php
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Fox2php/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Errorphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Startphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Xmlrsphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Hellophp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Mediaphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Chosenphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Customphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Servicephp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Xmlrpcsphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Wpadminphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Wp_meilphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Wp_lginphp/index
ERROR - 2025-11-17 05:12:20 --> 404 Page Not Found: Digitalphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wp_errorphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Includesphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wpadminssphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Xmlrpcsssphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Lib_parsephp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Managementphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Epinyinsssphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Trash236735php/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wp_configssphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Xmlsadminzzphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wp_configsssphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wp_configbakphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Class_managementphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Sample_config_optionsphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wp_admin/color.php
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wp_admin_backupsphp/index
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wp_content/color.php
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wp_admin/wp_json.php
ERROR - 2025-11-17 05:12:21 --> 404 Page Not Found: Wp_admin/content_wp.php
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Wp_includes/block_patterns
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Wp_includes/php_compat
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Wp_admin/content_config.php
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Wp_admin/js
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Wp_includes/Text
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Public/assets
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Wp_includes/images
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Cgi_bin/class_api.php
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Cgi_bin/wp_blog.php
ERROR - 2025-11-17 05:12:22 --> 404 Page Not Found: Cgi_bin/admin.php
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Wp_admin/js
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Wp_admin/network
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Resources/index.php
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Database/seeds
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Database/factories
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Database/migrations
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Bootstrap/cache
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/index.php
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/css
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/images
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/js
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/fonts
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/scss
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/plugins
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-17 05:12:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Js/index.php
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Js/js.php
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Js/chartjs
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Js/chosen
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Js/ckeditor
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Js/jquery
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: App/index.php
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Source/index.php
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Help/index.php
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Help/assets
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Help/css
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Help/js
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Media/boostrap
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Media/bootstrap_modal
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Media/css
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Media/datetimepicker
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Media/files
ERROR - 2025-11-17 05:12:24 --> 404 Page Not Found: Media/html5shim
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Media/icons
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Media/images
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Media/jquery
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Media/js
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Media/select2
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Media/tinymce
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: App/Console
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: App/Exceptions
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: App/Libraries
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: App/Providers
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Tests/Unit
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Tests/Feature
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Upgrade/index.php
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Upgrade/old_sql
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Template/index.php
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Template/default
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Template/default
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Wp_admin/alfa.php
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Wp_admin/gecko.php
ERROR - 2025-11-17 05:12:25 --> 404 Page Not Found: Wp_admin/marijuana.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/anonsec.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/mini.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/Gel4y.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/skeined.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/pwn.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/config.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/program.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/kem.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/default.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/views.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/hoki.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/hid.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/sample.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/indexx.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/general.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/lite.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/sa.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/wol.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/pra.php
ERROR - 2025-11-17 05:12:26 --> 404 Page Not Found: Wp_admin/admin.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/wolv2.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/woldigi.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/lite_MAR.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/dwqdonat.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/woldigi_OTH.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/woldigi_MAR.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/alfas.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/load88.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/myass.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/Sequence.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/.09x2.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/postfs.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/votes.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/wjsindex.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/lock666.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/font_editor.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/ms_functions.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/auth.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/form.php
ERROR - 2025-11-17 05:12:27 --> 404 Page Not Found: Wp_admin/abby.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/root.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/main.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/p37k.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/priv.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/hlya.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/lock.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/nive.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/news.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/cyber.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/mains.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/input.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/.alfa.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/b374k.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/cylul.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/fonts.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/about.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/anon7.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/colors.php
ERROR - 2025-11-17 05:12:28 --> 404 Page Not Found: Wp_admin/sym403.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/.cache.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/havk0r.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/index1.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/readme.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/images.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/server.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/bypass.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/system.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/plugin.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/mariju.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/wp_add.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/wp_ajax.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/anons79.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/uploads.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/session.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/options.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/plugins.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/.xixixi.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/content.php
ERROR - 2025-11-17 05:12:29 --> 404 Page Not Found: Wp_admin/wp_user.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/shellpw.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/wp_mails.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/htaccess.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/.uploads.php
ERROR - 2025-11-17 05:12:30 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:12:30 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:12:30 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/sessions.php
ERROR - 2025-11-17 05:12:30 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/function.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/includes.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/wp_admin.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/uploader.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/wp_cache.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/wp_links.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/user_old.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/wp_caches.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/MARIJUANA.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/gecko_new.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/gecko_old.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/wp_assets.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/litespeed.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/core_admin.php
ERROR - 2025-11-17 05:12:30 --> 404 Page Not Found: Wp_admin/uploadfile.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_admin/pluginsnew.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_admin/filemanager.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_admin/wp_security.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/0.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/alfa.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/gecko.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/marijuana.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/anonsec.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/mini.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/Gel4y.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/skeined.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/pwn.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/bak.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/0byt3m1n1.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/Wso.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/Indosec.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/Josea.php
ERROR - 2025-11-17 05:12:31 --> 404 Page Not Found: Wp_content/303_Nothingx.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/nothingX.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/config.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/program.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/sc.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/go.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/kem.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/.config.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/boy.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/views.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/hoki.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/hid.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/sample.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/lite.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/seobarbar.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/alfasdonat.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/php_function.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/filemandonat.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/sa.php
ERROR - 2025-11-17 05:12:32 --> 404 Page Not Found: Wp_content/wol.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/admin.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/alfas.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/load88.php
ERROR - 2025-11-17 05:12:33 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:12:33 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/benteke.php
ERROR - 2025-11-17 05:12:33 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:12:33 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/nani.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/perkosa.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/autoload.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/votes.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/lock666.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/font_editor.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/ms_functions.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/auth.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/form.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/abby.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/root.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/main.php
ERROR - 2025-11-17 05:12:33 --> 404 Page Not Found: Wp_content/p37k.php
ERROR - 2025-11-17 05:12:34 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/priv.php
ERROR - 2025-11-17 05:12:34 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:12:34 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:12:34 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/lock.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/cyber.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/.alfa.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/b374k.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/maria.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/cache.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/fonts.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/about.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/colors.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/sym403.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/.cache.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/readme.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/images.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/server.php
ERROR - 2025-11-17 05:12:34 --> 404 Page Not Found: Wp_content/bypass.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/system.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/inputs.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/plugin.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/teslas.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/mariju.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/wp_add.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/anons79.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/wp_ucen.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/wp_mail.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/wp_cron.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/uploads.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/session.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/options.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/plugins.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/.xixixi.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/content.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/secure.php7
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/modules.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/wp_user.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/shellpw.php
ERROR - 2025-11-17 05:12:35 --> 404 Page Not Found: Wp_content/wp_mails.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/htaccess.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/.uploads.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/sessions.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/function.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/includes.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/wp_admin.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/wp_class.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/uploader.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/database.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/defaults.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_content/MARIJUANA.php
ERROR - 2025-11-17 05:12:36 --> 404 Page Not Found: Wp_includes/marijuana.php
ERROR - 2025-11-17 05:12:37 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:12:37 --> 404 Page Not Found: Wp_includes/LazyShell.php
ERROR - 2025-11-17 05:12:37 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:12:37 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:12:37 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:12:37 --> 404 Page Not Found: Wp_includes/wol.php
ERROR - 2025-11-17 05:12:37 --> 404 Page Not Found: Wp_includes/priv.php
ERROR - 2025-11-17 05:12:38 --> 404 Page Not Found: Wp_includes/server.php
ERROR - 2025-11-17 05:12:38 --> 404 Page Not Found: Wp_includes/includes.php
ERROR - 2025-11-17 05:12:38 --> 404 Page Not Found: Wp_includes/wp_themes.php
ERROR - 2025-11-17 05:12:38 --> 404 Page Not Found: Wp_includes/Requests
ERROR - 2025-11-17 05:12:39 --> 404 Page Not Found: Wp_includes/block_patterns
ERROR - 2025-11-17 05:12:39 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-17 05:12:39 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-17 05:12:40 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-17 05:12:40 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-17 05:12:40 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-17 05:12:40 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-11-17 05:12:41 --> 404 Page Not Found: Assets/anonsec.php
ERROR - 2025-11-17 05:12:41 --> 404 Page Not Found: Assets/simple.php
ERROR - 2025-11-17 05:12:41 --> 404 Page Not Found: Assets/indexx.php
ERROR - 2025-11-17 05:12:42 --> 404 Page Not Found: Assets/nani.php
ERROR - 2025-11-17 05:12:42 --> 404 Page Not Found: Assets/asset.php
ERROR - 2025-11-17 05:12:42 --> 404 Page Not Found: Assets/plugin.php
ERROR - 2025-11-17 05:12:42 --> 404 Page Not Found: Vendor/mikey179
ERROR - 2025-11-17 05:12:43 --> 404 Page Not Found: System/helpers
ERROR - 2025-11-17 05:12:43 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:12:43 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:12:43 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:12:43 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:12:43 --> 404 Page Not Found: Program/index.php
ERROR - 2025-11-17 05:12:43 --> 404 Page Not Found: Sistem/js
ERROR - 2025-11-17 05:12:44 --> 404 Page Not Found: Uploadzipphp/index
ERROR - 2025-11-17 05:12:44 --> 404 Page Not Found: Back_upphp/index
ERROR - 2025-11-17 05:12:44 --> 404 Page Not Found: System/fonts
ERROR - 2025-11-17 05:12:44 --> 404 Page Not Found: Sphp/index
ERROR - 2025-11-17 05:12:45 --> 404 Page Not Found: Fxphp/index
ERROR - 2025-11-17 05:12:45 --> 404 Page Not Found: Mcephp/index
ERROR - 2025-11-17 05:12:45 --> 404 Page Not Found: Leafphp/index
ERROR - 2025-11-17 05:12:46 --> 404 Page Not Found: Radiophp/index
ERROR - 2025-11-17 05:12:46 --> 404 Page Not Found: Adminsphp/index
ERROR - 2025-11-17 05:12:46 --> 404 Page Not Found: Controlphp/index
ERROR - 2025-11-17 05:12:47 --> 404 Page Not Found: Wp_rootphp/index
ERROR - 2025-11-17 05:12:47 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:12:47 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:12:47 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:12:47 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:12:47 --> 404 Page Not Found: Wp_usersphp/index
ERROR - 2025-11-17 05:12:47 --> 404 Page Not Found: Assets/xs.php
ERROR - 2025-11-17 05:12:47 --> 404 Page Not Found: Wp_mailcekphp/index
ERROR - 2025-11-17 05:12:48 --> 404 Page Not Found: Administratorphp/index
ERROR - 2025-11-17 05:12:48 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-17 05:12:48 --> 404 Page Not Found: Wp_includes/block_supports
ERROR - 2025-11-17 05:12:49 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 05:12:49 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 05:13:31 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:13:31 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:13:31 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:13:31 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:13:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:16:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:16:46 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:16:46 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:16:46 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:16:46 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:21:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:23:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:23:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:23:51 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:23:51 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:23:51 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:23:51 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:23:55 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:23:55 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:23:55 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:23:55 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:24:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:25:08 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-11-17 05:28:37 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:28:37 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:28:37 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:28:37 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:30:32 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 05:30:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:31:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 05:31:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:31:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 05:33:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 05:35:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:36:05 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 05:36:05 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 05:36:05 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 05:36:05 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 05:36:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:37:54 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-17 05:37:54 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-17 05:40:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:52:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:52:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:54:00 --> 404 Page Not Found: Lakip_files/Laporan%20realisasi%20anggaran.pdf
ERROR - 2025-11-17 05:54:07 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-17 05:54:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 05:55:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:56:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 05:56:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 05:56:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 05:56:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:01:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:07:28 --> 404 Page Not Found: Api/ico
ERROR - 2025-11-17 06:08:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:08:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:09:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:11:31 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 06:11:31 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 06:11:31 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 06:11:32 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 06:11:33 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 06:11:33 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 06:12:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:13:22 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 06:13:23 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 06:13:23 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 06:14:55 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 06:14:55 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 06:14:55 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 06:17:31 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 06:17:31 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 06:17:31 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 06:17:39 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 06:17:40 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 06:17:40 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 06:18:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:18:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:18:10 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 06:18:10 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 06:18:38 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 06:18:38 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 06:18:38 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 06:19:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:21:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:21:47 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-17 06:22:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:22:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:23:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:25:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:26:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:26:09 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 06:26:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 06:26:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 06:26:09 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 06:26:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:26:11 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 06:26:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:26:11 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 06:27:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 06:27:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 06:27:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:29:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:30:47 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-17 06:30:47 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-17 06:30:47 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-17 06:30:47 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-17 06:30:47 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-17 06:30:47 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-17 06:30:47 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-17 06:30:47 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-17 06:30:47 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 06:30:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 06:31:00 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 06:31:00 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-17 06:33:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:37:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:37:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 06:38:50 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 06:40:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:40:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:40:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:40:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:40:45 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 06:42:40 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 06:42:41 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 06:42:42 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 06:42:49 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 06:42:49 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 06:42:50 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 06:42:53 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 06:42:54 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 06:42:54 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 06:43:00 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 06:43:01 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 06:43:01 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 06:43:06 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 06:43:06 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 06:43:07 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 06:43:13 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 06:43:14 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 06:43:15 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 06:43:20 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 06:43:21 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 06:43:22 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 06:43:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 06:43:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 06:43:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 06:43:35 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 06:43:36 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 06:43:36 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 06:43:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:43:38 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 06:43:39 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 06:43:39 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 06:43:45 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 06:43:46 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 06:43:47 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 06:43:55 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 06:43:56 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 06:43:56 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 06:44:00 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 06:44:01 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 06:44:01 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 06:44:07 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 06:44:08 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 06:44:09 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 06:44:51 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 06:44:52 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 06:44:53 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 06:44:56 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 06:44:56 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 06:44:57 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 06:45:05 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 06:45:06 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 06:45:07 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 06:45:10 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 06:45:10 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 06:45:11 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 06:45:17 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 06:45:18 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 06:45:18 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 06:45:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:45:23 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 06:45:23 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 06:45:24 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 06:45:30 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 06:45:31 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 06:45:31 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 06:45:35 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 06:45:35 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 06:45:36 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 06:45:41 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 06:45:42 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 06:45:42 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 06:45:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:46:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:47:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:48:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:49:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-17 06:49:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 06:49:49 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 06:51:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:55:31 --> 404 Page Not Found: Lakip_files/Laporan%20realisasi%20anggaran.pdf
ERROR - 2025-11-17 06:56:26 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 06:56:26 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 06:56:26 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 06:56:26 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 06:58:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:58:04 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-17 06:58:09 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-17 06:58:11 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-17 06:58:14 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-17 06:58:18 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-17 06:58:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:59:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:59:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 06:59:41 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 07:03:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:04:23 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 07:04:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:09:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:10:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:12:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:13:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:14:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:14:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:14:47 --> 404 Page Not Found: Lakip_files/Laporan%20realisasi%20anggaran.pdf
ERROR - 2025-11-17 07:14:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:16:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:16:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:16:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:17:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:17:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:17:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:19:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:19:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:21:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:21:44 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 07:21:44 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 07:21:44 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 07:21:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:22:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:22:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:23:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:23:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:23:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:25:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:27:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:27:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:28:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:32:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:32:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:33:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:34:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:34:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:34:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:34:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:37:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:37:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:38:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:42:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:43:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:44:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:44:29 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:44:29 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:44:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:45:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:45:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:45:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:45:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:48:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:48:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:48:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:49:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:49:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:49:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:50:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:52:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:52:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:52:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:52:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:52:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:52:32 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 07:52:33 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 07:52:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:52:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:52:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:52:33 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 07:52:33 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 07:52:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:52:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:52:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:52:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:53:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:53:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:53:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:53:17 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:53:17 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:53:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:54:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:54:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:54:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:55:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:55:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:55:50 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:55:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:55:50 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:55:53 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-17 07:56:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:56:09 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:56:28 --> 404 Page Not Found: Unduhan/KMKNo.HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 07:56:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:56:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:56:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:57:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:57:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:58:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:58:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:59:00 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 07:59:00 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 07:59:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 07:59:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:00:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:00:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:01:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:02:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:02:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:02:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:02:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:02:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:02:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:02:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:02:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:03:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:03:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:04:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:04:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:05:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:06:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:06:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:06:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:06:38 --> 404 Page Not Found: _/index
ERROR - 2025-11-17 08:06:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:06:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:07:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:07:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 08:07:36 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 08:08:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:08:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 08:08:43 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 08:10:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:10:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:11:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:11:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:11:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:11:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:11:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:11:45 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 08:11:45 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 08:11:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:11:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:11:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:11:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:11:47 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:12:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:12:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:12:13 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:12:13 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:12:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:12:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:12:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:14:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:14:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:14:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:14:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:14:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:14:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:14:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:15:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:15:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:15:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:16:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:16:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:18:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:19:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:19:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:20:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:20:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:21:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:21:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:23:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:23:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:24:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:24:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:25:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:25:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:26:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:26:40 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 08:26:40 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 08:26:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:26:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:26:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:26:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:26:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:26:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:27:11 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:27:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:27:11 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:27:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:27:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:27:29 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:27:29 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:27:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:28:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:29:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:29:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:29:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:29:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:30:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:30:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:30:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:30:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:31:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:31:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:31:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:32:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:33:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:33:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:33:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:34:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:34:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:35:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:35:38 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 08:36:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:36:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:36:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:37:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:37:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:37:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:38:18 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 08:38:46 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 08:38:46 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 08:38:46 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:38:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:38:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:39:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:39:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:39:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:39:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:40:26 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 08:40:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:40:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:40:54 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:40:54 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:40:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:40:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:40:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:42:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:43:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:43:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:45:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:46:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:46:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:46:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:46:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:46:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:46:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:46:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:46:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:47:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:48:06 --> 404 Page Not Found: _/index
ERROR - 2025-11-17 08:48:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:48:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:49:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:49:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:49:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:50:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:50:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:50:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:52:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:52:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:53:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:54:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:54:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:54:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:54:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:54:32 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 08:54:33 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 08:54:33 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 08:54:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 08:54:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 08:54:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:54:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:54:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:55:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:55:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:55:58 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 08:55:58 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 08:55:58 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 08:55:58 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 08:56:20 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 08:57:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:58:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:58:58 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 08:58:59 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-17 08:59:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 08:59:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:01:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:02:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:03:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:03:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:03:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:04:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:04:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:05:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:05:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:07:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:07:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:08:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:08:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:09:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:10:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:10:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:10:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:11:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:11:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:12:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:12:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:13:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:13:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 09:13:10 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 09:14:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:15:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:15:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:16:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:17:34 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:17:34 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:17:34 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:17:34 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:18:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:20:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:21:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:21:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:22:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:23:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:23:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:23:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:23:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:23:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:24:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:24:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:21 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 09:25:22 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 09:25:22 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 09:25:25 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 09:25:29 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 09:25:30 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 09:25:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:31 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 09:25:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:36 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 09:25:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:36 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 09:25:37 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 09:25:41 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 09:25:41 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 09:25:42 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 09:25:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:50 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 09:25:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:50 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 09:25:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:51 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 09:25:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:25:55 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 09:25:56 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 09:25:57 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 09:26:00 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 09:26:00 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 09:26:01 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 09:26:06 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 09:26:06 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 09:26:07 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 09:26:12 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 09:26:12 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 09:26:13 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 09:26:17 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 09:26:18 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 09:26:18 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 09:26:22 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 09:26:23 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 09:26:24 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 09:26:27 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 09:26:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 09:26:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 09:26:33 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 09:26:34 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 09:26:35 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 09:26:41 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 09:26:42 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 09:26:42 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 09:27:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:27:25 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 09:27:26 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 09:27:26 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 09:27:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:27:31 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 09:27:32 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 09:27:33 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 09:27:37 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 09:27:37 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 09:27:38 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 09:27:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:27:40 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 09:27:41 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 09:27:42 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 09:27:45 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 09:27:46 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 09:27:47 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 09:27:50 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 09:27:50 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 09:27:51 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 09:27:54 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 09:27:54 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 09:27:55 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 09:28:00 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 09:28:00 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 09:28:01 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 09:28:05 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 09:28:05 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 09:28:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:28:05 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 09:28:06 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 09:28:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:28:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:29:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:29:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:29:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:29:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:29:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:29:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:29:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:29:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:29:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:30:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:31:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:32:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:33:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:34:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:35:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:35:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:35:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:10 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 09:36:10 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 09:36:10 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 09:36:10 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 09:36:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 09:36:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 09:36:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:36:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:17 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 09:37:17 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 09:37:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:37:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:38:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:38:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:38:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:38:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:38:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:38:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:38:58 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:38:58 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:38:58 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:38:58 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:38:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:38:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:39:02 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:39:02 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:39:02 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:39:02 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:39:11 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:39:11 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:39:11 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:39:11 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:39:16 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:39:16 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:39:16 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:39:16 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:39:21 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:39:21 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:39:21 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:39:21 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:39:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:39:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:39:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:39:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:40:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:40:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:40:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:40:39 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:40:39 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:40:39 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:40:39 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:40:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:40:46 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-17 09:40:51 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:40:51 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:40:51 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:40:51 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:40:54 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-17 09:40:58 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-17 09:40:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:41:01 --> 404 Page Not Found: Lakip_files/LAKIP%2520Ditjen%2520Keslan%2520Semester%25201%2520Tahun%25202025_1.pdf
ERROR - 2025-11-17 09:41:02 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-17 09:41:02 --> 404 Page Not Found: Lakip_files/LAKIP%2520Ditjen%2520Keslan%2520Semester%25201%2520Tahun%25202025_1.pdf
ERROR - 2025-11-17 09:41:06 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-17 09:41:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:42:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:42:16 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 09:42:16 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 09:42:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:42:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 09:42:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:42:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 09:43:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:43:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:43:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:43:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:43:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:43:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:43:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:43:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:44:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:44:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:44:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:44:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:44:58 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 09:45:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:45:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:45:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:46:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:46:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:47:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:48:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:48:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:49:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:49:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 09:49:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 09:49:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:49:43 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:49:43 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:49:43 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:49:43 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:49:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:49:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:49:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:49:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:50:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:50:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:50:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:51:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:51:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:51:51 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:51:51 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:51:51 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:51:51 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:52:03 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:52:03 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:52:03 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:52:03 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:52:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:53:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:53:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:53:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:53:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:54:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:54:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:54:55 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:54:55 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:54:55 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:54:55 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:55:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:55:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:55:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:55:56 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:55:56 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:55:56 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:55:56 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:56:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:56:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:57:03 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 09:57:03 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 09:57:03 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 09:57:03 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 09:57:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:57:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:57:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:58:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:58:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:59:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:59:53 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 09:59:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 09:59:53 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 09:59:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:00:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:00:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:00:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:00:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:00:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:01:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:01:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:01:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:02:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:02:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:02:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:02:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:03:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:03:34 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 10:03:34 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 10:03:34 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 10:03:34 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 10:03:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:03:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:04:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:05:02 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 10:05:02 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 10:05:02 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 10:05:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:06:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:06:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:07:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:08:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:08:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:08:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:08:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:08:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:08:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:08:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:08:42 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 10:08:42 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 10:08:42 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 10:08:42 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 10:08:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 10:09:54 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 10:09:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:10:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:11:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:11:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:11:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:11:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:12:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:12:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:13:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:13:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:14:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:15:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:15:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:15:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:15:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:15:29 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 10:15:29 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 10:15:29 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 10:15:29 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 10:15:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:15:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:15:55 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:15:55 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:16:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:16:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:16:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:17:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:17:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:17:06 --> 404 Page Not Found: Portal/dokumen
ERROR - 2025-11-17 10:18:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:18:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:18:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:18:44 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:18:44 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:19:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:20:00 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 10:21:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:21:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:21:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:22:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:22:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:22:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:22:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:22:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:22:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:23:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:23:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:23:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:24:15 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:24:16 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:24:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:25:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:26:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:26:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:27:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:28:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:28:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:28:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:28:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:28:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:28:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:28:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:28:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:28:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:29:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:29:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:30:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:30:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:30:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:30:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:30:59 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 10:30:59 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 10:30:59 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 10:30:59 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 10:31:00 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 10:31:00 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 10:31:00 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 10:31:00 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 10:31:07 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 10:31:07 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 10:31:07 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 10:31:07 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 10:31:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:31:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:31:09 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:31:10 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:31:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:31:10 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:32:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:32:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:32:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:32:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:32:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:33:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:33:17 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:33:17 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:33:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:33:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:33:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:33:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:33:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:33:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:33:55 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 10:33:56 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 10:33:56 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 10:33:56 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 10:33:57 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 10:33:57 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 10:33:57 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 10:33:57 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 10:33:58 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 10:33:58 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 10:33:58 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 10:33:58 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 10:33:58 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 10:33:59 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 10:33:59 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 10:33:59 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 10:34:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:34:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:35:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:35:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:36:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:36:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:37:45 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 10:37:45 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 10:37:45 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 10:37:45 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 10:38:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:38:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:38:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:38:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:38:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:39:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:39:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:39:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:39:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:39:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:40:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:40:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:40:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:41:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:41:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:41:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:41:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:42:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:42:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:42:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:42:35 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:42:35 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:42:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:43:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:43:52 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:43:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:43:52 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:43:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:45:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:45:18 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-17 10:45:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:45:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:45:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:45:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:45:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:46:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:46:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:46:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:46:29 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:46:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:46:29 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:46:31 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:46:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:46:31 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:46:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:47:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:47:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:48:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:49:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:49:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:50:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:50:34 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 10:50:36 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 10:50:36 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 10:50:39 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 10:50:39 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 10:50:39 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 10:50:40 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 10:50:41 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 10:50:41 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 10:50:42 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 10:50:42 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 10:50:42 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 10:50:42 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 10:50:43 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 10:50:43 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 10:50:43 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 10:51:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:51:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:51:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:51:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:51:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:09 --> 404 Page Not Found: Apple_touch_icon_152x152_precomposedpng/index
ERROR - 2025-11-17 10:52:09 --> 404 Page Not Found: Apple_touch_icon_152x152png/index
ERROR - 2025-11-17 10:52:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:52:09 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:52:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:52:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:53:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:53:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:53:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:53:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:53:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:54:14 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 10:54:15 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 10:54:15 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 10:54:15 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 10:54:17 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 10:54:17 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 10:54:19 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 10:54:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:54:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:54:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:55:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:55:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:55:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:55:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:55:51 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 10:55:52 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 10:55:52 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 10:55:53 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 10:55:53 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 10:55:53 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 10:55:53 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 10:55:54 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 10:55:54 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 10:56:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:56:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:56:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:56:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:56:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:57:06 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 10:57:07 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 10:57:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:57:07 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 10:57:08 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 10:57:08 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 10:57:18 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 10:57:19 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 10:57:19 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 10:57:20 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 10:57:20 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 10:57:22 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 10:57:23 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 10:57:23 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 10:57:23 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 10:57:24 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 10:57:24 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 10:57:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:57:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 10:57:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 10:58:45 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 10:58:46 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 10:58:47 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 10:58:47 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 10:58:48 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 10:58:48 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 10:58:48 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 10:58:49 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 10:58:49 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 10:58:49 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 10:58:49 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 10:58:50 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 10:58:50 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 10:58:50 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 10:58:51 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 10:58:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:58:51 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 10:59:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:59:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:59:45 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 10:59:47 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 10:59:47 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 10:59:47 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 10:59:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:59:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:59:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 10:59:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:03 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:00:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:04 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:00:04 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:00:04 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:00:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:06 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:00:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:07 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:00:07 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:00:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:08 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:00:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:09 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:00:09 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:00:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:11 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:00:11 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:00:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:00:35 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:00:37 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:00:37 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:00:38 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:00:42 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:00:43 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:00:43 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:00:44 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:00:44 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:00:47 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:00:47 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:00:48 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:00:48 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:00:48 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:00:51 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:00:51 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:01:57 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:01:58 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:01:59 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:01:59 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:02:00 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:02:00 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:02:00 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:02:01 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:02:01 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:02:01 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:02:02 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:02:02 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:02:03 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:02:03 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:02:03 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:02:04 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:02:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:02:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:02:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:02:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:02:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:03:11 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:03:13 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:03:14 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:03:14 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:03:14 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:03:14 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:03:15 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:03:15 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:03:15 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:03:15 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:03:16 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:03:16 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:03:16 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:03:16 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:03:17 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:03:17 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:03:45 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:03:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:03:47 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:03:47 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:03:57 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 11:04:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 11:05:27 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:05:27 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:05:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:05:27 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:05:28 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:05:29 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:05:30 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:05:32 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:05:32 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:05:32 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:05:33 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:05:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:05:33 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:05:33 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:07:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:07:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:07:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:07:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:08:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:09:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:09:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:09:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:09:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:09:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:10:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:10:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:10:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:11:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:11:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:11:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:11:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:11:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:12:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:12:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:12:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:12:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:12:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:13:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:13:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:13:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:14:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:14:04 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:14:05 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:14:06 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:14:07 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:14:08 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:14:12 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:14:12 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:14:13 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:14:13 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:14:13 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:14:14 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:14:14 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:14:16 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:14:16 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:14:17 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:14:17 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:14:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:14:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:14:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:14:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:14:31 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:14:31 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:14:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:14:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:14:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:14:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:14:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:14:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:14:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:14:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:14:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:14:35 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:14:35 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:14:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:14:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:14:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:14:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:15:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:15:17 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:15:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:15:17 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:15:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:15:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:15:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:15:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:15:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:16:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:16:04 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:16:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:16:04 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:16:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:16:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:16:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:16:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:16:44 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:16:46 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:16:46 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:16:46 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:16:46 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:16:46 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:16:47 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:16:47 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:16:48 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:16:48 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:16:49 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:16:50 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:16:50 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:16:51 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:16:52 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:16:52 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:17:00 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:17:01 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:17:01 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:17:01 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:17:02 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:17:02 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:17:03 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:17:03 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:17:04 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:17:04 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:17:05 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:17:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:17:06 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:17:06 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:17:06 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:17:07 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:17:07 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:17:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:17:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:17:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:17:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:18:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:19:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:19:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:19:29 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:19:31 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:19:36 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:19:36 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:19:38 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:19:42 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:19:42 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:19:43 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:19:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:19:44 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:19:44 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:19:45 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:19:45 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:19:45 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:19:46 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:19:47 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:19:47 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:20:07 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:20:08 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:20:09 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:20:09 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:20:09 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:20:09 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:20:09 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:20:10 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:20:10 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:20:10 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:20:10 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:20:11 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:20:11 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:20:11 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:20:11 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:20:11 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:20:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:21:05 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:21:05 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:21:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:21:09 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 11:21:10 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 11:21:11 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 11:21:11 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 11:21:11 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 11:21:12 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 11:21:12 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 11:21:12 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 11:21:12 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 11:21:13 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 11:21:13 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 11:21:13 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 11:21:14 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 11:21:14 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 11:21:14 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 11:21:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:21:15 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 11:22:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:23:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:23:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:23:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:23:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:23:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:23:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:23:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:24:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:25:07 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:25:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:07 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:25:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:07 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:25:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:25:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:25:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:25:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:25:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:25:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:26:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:27:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:28:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:29:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:29:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:29:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:29:36 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Praktekmandiri.php 58
ERROR - 2025-11-17 11:29:36 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Praktekmandiri.php 58
ERROR - 2025-11-17 11:29:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:30:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:31:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:32:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 11:33:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:33:39 --> 404 Page Not Found: Unduhan/fileunduhan_1705911467_91113.pdf
ERROR - 2025-11-17 11:33:39 --> 404 Page Not Found: Unduhan/fileunduhan_1681540198_443407.pdf
ERROR - 2025-11-17 11:35:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:36:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:36:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:36:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:37:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:37:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:37:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:39:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:39:07 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 11:39:07 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 11:39:07 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 11:39:07 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 11:40:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:41:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:41:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:42:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:42:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:42:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:44:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:44:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:44:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:45:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:45:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:45:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:45:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:45:45 --> 404 Page Not Found: _/index
ERROR - 2025-11-17 11:46:04 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 11:46:05 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 11:46:06 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 11:46:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:46:11 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 11:46:12 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 11:46:13 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 11:46:18 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 11:46:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:46:19 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 11:46:20 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 11:46:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:46:22 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 11:46:22 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 11:46:23 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 11:46:25 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 11:46:26 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 11:46:27 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 11:46:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:46:31 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 11:46:31 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 11:46:32 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 11:46:35 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 11:46:36 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 11:46:37 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 11:46:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:46:46 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 11:46:46 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 11:46:47 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 11:46:53 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 11:46:53 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 11:46:54 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 11:47:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:47:04 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 11:47:05 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 11:47:05 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 11:47:09 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 11:47:10 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 11:47:10 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 11:47:19 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 11:47:19 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 11:47:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 11:47:27 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 11:47:28 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 11:47:29 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 11:47:30 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 11:47:31 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 11:47:32 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 11:47:41 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-11-17 11:47:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:47:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:47:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:47:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:47:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:47:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:06 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 11:48:07 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 11:48:08 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 11:48:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:23 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 11:48:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:27 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 11:48:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:27 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 11:48:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:30 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 11:48:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:31 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 11:48:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:32 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 11:48:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:35 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 11:48:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:35 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 11:48:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:36 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 11:48:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:48:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:48:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:43 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 11:48:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:44 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 11:48:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:44 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 11:48:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:52 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 11:48:53 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 11:48:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:48:53 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 11:48:57 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 11:48:57 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 11:48:58 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 11:49:03 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 11:49:03 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 11:49:04 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 11:49:07 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 11:49:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:08 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 11:49:09 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 11:49:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 11:49:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:49:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:50:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:37 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:51:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:51:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:51:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:52:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:27 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:53:27 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:53:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:53:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:54:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:54:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:54:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:54:15 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:54:15 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:54:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:54:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 11:54:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:54:46 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 11:55:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:56:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:56:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:57:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:57:17 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 11:57:17 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 11:57:17 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 11:57:17 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 11:57:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:57:55 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 11:58:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:58:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 11:59:00 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 12:00:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:00:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:01:23 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-17 12:01:26 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-17 12:01:29 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-17 12:01:33 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-17 12:01:36 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-17 12:01:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:02:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:02:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:02:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:02:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:02:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:03:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:03:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:04:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:04:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:04:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:04:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:04:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:05:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:05:17 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-11-17 12:05:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:05:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:05:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:06:08 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:06:08 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:06:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:07:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:07:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:07:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:07:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:07:59 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:07:59 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:08:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:08:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:09:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:12:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:12:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:13:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:14:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:14:31 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 12:15:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:15:48 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:15:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:16:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:17:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:17:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:17:23 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 12:17:23 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 12:17:23 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 12:17:23 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 12:18:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:18:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:18:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:19:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:22:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:22:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:22:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:23:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:23:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:23:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:23:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:23:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:23:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:24:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:24:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:24:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:24:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:24:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:26:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:26:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:26:47 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:27:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:27:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:27:37 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-17 12:27:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:27:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:27:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:27:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:27:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:28:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:28:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:28:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:28:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:28:37 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 12:30:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:30:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:30:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:30:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:30:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:31:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:31:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:31:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:31:47 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:31:52 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:31:52 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:31:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:32:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:32:50 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 12:32:50 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 12:32:50 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 12:32:53 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 12:32:53 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 12:32:53 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 12:33:00 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 12:33:00 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 12:33:01 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 12:33:03 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 12:33:03 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 12:33:03 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 12:33:07 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 12:33:07 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 12:33:07 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 12:33:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:33:14 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 12:33:14 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 12:33:14 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 12:33:17 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 12:33:17 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 12:33:17 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 12:33:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 12:33:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 12:33:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 12:33:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:33:23 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 12:33:23 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 12:33:23 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 12:33:26 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 12:33:26 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 12:33:26 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 12:33:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:33:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:33:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:33:32 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 12:33:32 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 12:33:32 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 12:33:34 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 12:33:35 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 12:33:35 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 12:33:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:33:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:33:38 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 12:33:38 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 12:33:39 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 12:33:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:33:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:33:43 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 12:33:43 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 12:33:44 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 12:34:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:34:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:34:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:34:13 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 12:34:13 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 12:34:13 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 12:34:19 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 12:34:19 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 12:34:19 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 12:34:23 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 12:34:24 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 12:34:24 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 12:34:30 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 12:34:30 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 12:34:31 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 12:34:33 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 12:34:33 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 12:34:33 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 12:34:37 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 12:34:38 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 12:34:38 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 12:34:44 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 12:34:45 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 12:34:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:34:45 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 12:34:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:34:50 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 12:34:50 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 12:34:50 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 12:35:02 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 12:35:02 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 12:35:03 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 12:35:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:35:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:35:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:35:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:36:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:36:58 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 12:36:58 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 12:36:58 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:36:58 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:36:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:37:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:37:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:39:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:40:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:41:16 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 12:41:16 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 12:41:16 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 12:41:16 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 12:41:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:42:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:43:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:44:52 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-11-17 12:45:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:45:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:46:07 --> 404 Page Not Found: _/index
ERROR - 2025-11-17 12:46:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:46:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:46:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:47:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:47:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:48:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:49:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:49:35 --> 404 Page Not Found: _/index
ERROR - 2025-11-17 12:51:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:51:19 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-17 12:51:21 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-17 12:51:22 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-17 12:51:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:51:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:51:27 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-17 12:51:33 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-17 12:51:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:52:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:54:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:54:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:56:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:56:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:57:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 12:57:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:57:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 12:57:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:58:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:59:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 12:59:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:00:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:00:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:00:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:00:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:00:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:00:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:00:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:00:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:01:35 --> Severity: Warning --> Undefined array key "nama_foto" /var/www/html/application/controllers/Main.php 173
ERROR - 2025-11-17 13:01:35 --> Severity: Warning --> Undefined array key "isi_foto" /var/www/html/application/controllers/Main.php 174
ERROR - 2025-11-17 13:01:35 --> Severity: Warning --> Undefined array key "url_image" /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 13:01:35 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 13:01:36 --> Severity: Warning --> Undefined array key "tanggal_posting" /var/www/html/application/views/foto_tunggal.php 123
ERROR - 2025-11-17 13:01:36 --> Severity: Warning --> Undefined array key -1 /var/www/html/application/helpers/tgl_indo_helper.php 18
ERROR - 2025-11-17 13:01:36 --> Severity: Warning --> Undefined array key "hits" /var/www/html/application/views/foto_tunggal.php 140
ERROR - 2025-11-17 13:02:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:02:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:03:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:03:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:03:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:03:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:03:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:21 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-17 13:04:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:23 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/U7b149t.php 56
ERROR - 2025-11-17 13:04:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:04:30 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 13:04:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:05:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:05:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:05:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:06:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:06:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:06:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:06:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:06:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:08:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:08:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:08:17 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 13:08:17 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 13:08:17 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 13:08:29 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 13:09:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:09:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:09:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:09:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:10:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:10:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:10:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:11:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:11:26 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 13:11:26 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 13:11:26 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 13:11:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:12:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:12:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:12:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:13:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:13:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:13:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:13:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:13:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:14:31 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 13:14:36 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 13:14:36 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 13:14:37 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 13:14:38 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 13:14:38 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 13:14:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:15:54 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 13:15:55 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 13:15:55 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 13:16:09 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-17 13:16:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:16:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:17:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:17:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:17:56 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 13:17:56 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 13:17:56 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 13:17:56 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 13:18:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:13 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 13:18:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:53 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:18:53 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:18:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:18:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:19:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:20:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:20:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:20:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:21:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:21:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:21:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:21:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:21:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:21:52 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:21:52 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:21:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:23:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:24:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:24:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:24:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:26:13 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 13:26:13 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 13:26:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:26:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:26:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:26:14 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 13:26:14 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 13:26:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:26:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:26:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:26:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:27:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:27:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:28:02 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-11-17 13:28:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:28:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:29:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:29:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:30:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:30:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:30:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:30:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:31:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:32:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:33:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:34:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:02 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 13:35:02 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 13:35:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:35:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:35:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:02 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 13:35:02 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 13:35:03 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:35:03 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:35:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:35:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:36:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:36:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:37:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:38:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:39:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:39:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:39:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:39:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:39:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:39:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:40:06 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 13:40:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:40:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:40:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:40:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:40:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:40:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:40:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:40:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:40:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:41:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:42:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:43:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:43:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:43:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:43:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:43:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:43:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:43:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:43:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:44:33 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 13:44:33 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 13:44:34 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 13:44:42 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 13:44:43 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 13:44:44 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 13:44:46 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 13:44:47 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 13:44:48 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 13:44:51 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 13:44:52 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 13:44:53 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 13:44:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:44:56 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 13:44:57 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 13:44:57 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 13:45:02 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 13:45:03 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 13:45:03 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 13:45:13 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 13:45:13 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 13:45:14 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 13:45:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:45:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:45:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:45:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:45:30 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 13:45:30 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 13:45:31 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 13:45:35 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 13:45:35 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 13:45:36 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 13:45:48 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 13:45:49 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 13:45:49 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 13:46:02 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:46:03 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:46:03 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:46:08 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 13:46:09 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 13:46:09 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 13:46:12 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 13:46:13 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 13:46:14 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 13:46:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:46:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:46:58 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 13:46:58 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 13:46:59 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 13:47:02 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 13:47:03 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 13:47:04 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 13:47:12 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 13:47:13 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 13:47:13 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 13:47:16 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 13:47:16 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 13:47:17 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 13:47:23 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 13:47:24 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 13:47:25 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 13:47:29 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 13:47:30 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 13:47:31 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 13:47:38 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 13:47:39 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 13:47:40 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 13:47:47 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 13:47:48 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 13:47:48 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 13:47:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:47:54 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 13:47:55 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 13:47:56 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 13:49:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:49:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:50:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:22 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 13:51:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:23 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 13:51:23 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 13:51:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:30 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 13:51:31 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 13:51:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:32 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 13:51:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:35 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 13:51:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:35 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 13:51:36 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 13:51:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:40 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 13:51:41 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 13:51:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:42 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 13:51:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:44 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 13:51:45 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 13:51:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:46 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 13:51:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:48 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 13:51:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:49 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 13:51:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:50 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 13:51:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:54 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 13:51:54 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 13:51:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:55 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 13:51:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:51:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:07 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:52:08 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:52:08 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:52:11 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 13:52:12 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 13:52:12 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 13:52:17 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 13:52:17 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 13:52:18 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 13:52:20 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 13:52:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:21 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 13:52:22 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 13:52:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:52:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:52:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 13:52:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:33 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 13:52:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:34 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 13:52:34 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 13:52:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:37 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 13:52:38 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 13:52:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:38 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 13:52:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:52:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:17 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 13:53:17 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 13:53:18 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 13:53:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:22 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 13:53:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:23 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 13:53:23 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 13:53:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:53:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:53:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:33 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 13:53:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:34 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 13:53:35 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 13:53:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:37 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 13:53:38 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 13:53:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:39 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 13:53:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:41 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 13:53:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:42 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 13:53:43 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 13:53:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:47 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 13:53:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:47 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 13:53:48 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 13:53:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:54 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 13:53:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:53:55 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 13:53:56 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 13:53:58 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 13:53:59 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 13:54:00 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 13:54:06 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 13:54:07 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 13:54:08 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 13:54:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:54:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:55:05 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:55:05 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:55:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:55:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:55:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:55:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 13:55:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 13:55:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:56:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:56:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:57:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:57:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:57:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:57:46 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 13:57:50 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 13:57:50 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 13:58:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:58:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 13:59:50 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 13:59:50 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 13:59:50 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 13:59:50 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:00:08 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:00:08 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:00:09 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:00:09 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:00:19 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:00:19 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:00:19 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:00:19 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:00:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:00:27 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:00:27 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:00:27 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:00:27 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:00:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:01:19 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 14:01:20 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 14:01:20 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 14:01:20 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 14:01:20 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 14:01:20 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 14:01:21 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 14:01:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:01:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:02:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:02:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:02:28 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-17 14:02:37 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-17 14:02:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:02:39 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-17 14:02:47 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-17 14:02:52 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-17 14:02:54 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-17 14:02:57 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:02:57 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:02:57 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:02:57 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:02:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:02:59 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-17 14:03:01 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-17 14:03:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:03:07 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-17 14:03:13 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-17 14:03:28 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 14:03:28 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 14:03:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 14:03:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 14:03:35 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:03:35 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:03:35 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:03:35 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:04:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:04:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:04:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:05:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:05:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:05:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:06:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:06:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:06:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:06:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:06:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:06:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:06:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:06:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:06:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:07:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:07:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:07:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:07:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:07:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:07:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:07:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:07:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:07:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:08:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:08:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:08:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:08:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:08:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:08:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:08:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:08:50 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 14:08:50 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 14:08:50 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 14:09:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:09:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 14:09:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 14:09:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:10:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:10:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:10:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:10:46 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:10:46 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:10:46 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:10:46 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:10:46 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 14:10:50 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 14:10:50 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 14:11:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:11:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:11:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:11:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:12:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:12:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:12:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:12:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:12:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:12:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:13:02 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 14:13:02 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 14:13:02 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 14:13:03 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 14:13:03 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 14:13:03 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 14:13:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:13:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:13:06 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 14:13:06 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 14:13:06 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 14:13:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:13:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:13:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:13:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:13:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:13:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 14:13:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:13:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 14:14:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:14:29 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:14:29 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:14:29 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:14:29 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:14:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:15:00 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:15:00 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:15:00 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:15:00 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:15:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:15:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:15:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:16:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:16:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:16:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:16:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:16:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:16:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:16:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:17:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:17:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:18:34 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:18:34 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:18:34 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:18:34 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:18:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:20:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:20:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:20:55 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:20:55 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:20:55 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:20:55 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:21:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:23:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:23:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 14:24:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 14:24:41 --> 404 Page Not Found: Unduhan/fileunduhan_1672123103_274891.pdf
ERROR - 2025-11-17 14:24:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:25:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:26:08 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-17 14:26:08 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-17 14:26:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:26:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:27:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:27:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:27:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:27:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:27:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:28:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:28:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:28:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:28:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:28:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:29:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:30:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:33:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:34:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:35:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:35:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:36:20 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-11-17 14:36:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:36:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:36:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:36:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:36:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:36:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:36:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:36:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:37:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:38:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:38:04 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 14:38:04 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 14:38:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:39:24 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 14:39:24 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 14:39:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 14:39:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 14:39:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:39:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:40:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:40:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:40:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:40:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:40:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 14:40:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:40:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 14:41:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:41:33 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 14:41:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:42:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:42:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:43:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:43:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:43:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:44:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:44:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:45:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:45:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:45:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 14:45:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:45:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 14:46:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:46:00 --> 404 Page Not Found: Blogenv/index
ERROR - 2025-11-17 14:46:03 --> 404 Page Not Found: React_app/.env.production
ERROR - 2025-11-17 14:46:04 --> 404 Page Not Found: Config/secrets.json
ERROR - 2025-11-17 14:46:04 --> 404 Page Not Found: Config/settings.json
ERROR - 2025-11-17 14:46:04 --> 404 Page Not Found: Configyaml/index
ERROR - 2025-11-17 14:46:04 --> 404 Page Not Found: Configyml/index
ERROR - 2025-11-17 14:46:05 --> 404 Page Not Found: Configpy/index
ERROR - 2025-11-17 14:46:05 --> 404 Page Not Found: Phpinfo/index
ERROR - 2025-11-17 14:46:05 --> 404 Page Not Found: _profiler/phpinfo
ERROR - 2025-11-17 14:46:06 --> 404 Page Not Found: Infophp/index
ERROR - 2025-11-17 14:46:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:46:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:46:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:46:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:46:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:46:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:47:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:36 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-17 14:48:38 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/U7b149t.php 56
ERROR - 2025-11-17 14:48:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:48:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:49:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:50:21 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 14:50:21 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 14:50:21 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 14:50:21 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 14:50:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:51:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:52:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:52:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:52:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:52:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:52:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:52:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:52:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:53:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:54:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:54:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:54:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:54:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:54:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:54:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:54:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:54:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:55:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:57:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:57:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:57:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:57:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:57:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:57:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:57:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:57:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:58:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:58:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:58:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:58:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:58:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:58:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:58:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:58:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:59:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 14:59:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 14:59:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:59:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:59:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:59:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:59:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:59:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:59:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 14:59:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 14:59:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 14:59:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:00:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:00:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:00:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:01:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 15:01:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:01:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 15:01:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:01:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:01:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:03:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:04:31 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 15:04:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:05:24 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-17 15:05:24 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-17 15:07:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:07:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:08:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:08:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:08:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:09:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:10:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:10:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:10:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:10:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:10:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:10:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:10:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:10:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:11:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:11:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:11:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:11:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:12:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:12:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:12:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:12:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:12:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:13:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:14:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:15:04 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 15:15:06 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 15:15:07 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 15:15:07 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 15:15:07 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 15:15:07 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 15:15:07 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 15:15:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:16:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:16:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:16:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:16:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:17:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:17:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:17:04 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 15:17:04 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 15:19:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:19:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:19:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:20:27 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 15:20:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:20:27 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 15:20:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:21:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:22:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:22:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:22:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:22:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:23:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:23:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:26:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:27:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:27:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:27:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:28:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:30:01 --> 404 Page Not Found: _/index
ERROR - 2025-11-17 15:30:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:30:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:31:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:32:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:32:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:34:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:34:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:34:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:35:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:35:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:35:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 15:35:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 15:35:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:36:07 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 15:36:08 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 15:36:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:36:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:37:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:37:04 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 15:37:04 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 15:37:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:38:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:38:23 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 15:38:23 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 15:38:23 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 15:41:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:42:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:43:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:43:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:44:15 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 15:44:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:44:15 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 15:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:45:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:46:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:46:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:46:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 15:49:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:49:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:49:37 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 15:49:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 15:49:38 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 15:49:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:51:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:51:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:52:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:54:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:55:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:55:57 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 15:55:58 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 15:55:59 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 15:57:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:58:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:58:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 15:59:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:00:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:00:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:00:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:00:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:00:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:02:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:03:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:03:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:04:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:05:48 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 16:05:48 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 16:05:48 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 16:05:49 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 16:05:49 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 16:05:49 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 16:05:49 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 16:05:49 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 16:05:49 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 16:05:49 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 16:05:49 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 16:05:49 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 16:05:50 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 16:05:50 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 16:05:50 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 16:05:50 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 16:07:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:07:49 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 16:08:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:08:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:08:54 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 16:08:54 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 16:08:54 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 16:08:54 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 16:09:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:10:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:11:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 16:11:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:12:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:12:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:13:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:14:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:14:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:15:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:17:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:17:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:17:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:18:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:18:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:19:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:19:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:19:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:21:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:21:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:21:59 --> 404 Page Not Found: Api/ico
ERROR - 2025-11-17 16:22:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:23:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:23:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:23:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:23:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:24:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:25:36 --> 404 Page Not Found: Artikel/ketahui_manfaat_intermittent_fasting_diet_puasa
ERROR - 2025-11-17 16:25:36 --> 404 Page Not Found: Artikel/ketahui_manfaat_intermittent_fasting_diet_puasa
ERROR - 2025-11-17 16:25:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:25:44 --> 404 Page Not Found: Artikel/ketahui_manfaat_intermittent_fasting_diet_puasa
ERROR - 2025-11-17 16:26:54 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 16:26:54 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 16:26:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:27:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:27:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 16:27:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 16:29:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:29:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:29:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:31:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:31:48 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 16:31:48 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 16:33:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:35:51 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 16:35:52 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 16:35:52 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 16:35:52 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 16:35:52 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 16:35:52 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 16:35:52 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 16:35:53 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 16:35:53 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 16:35:53 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 16:35:53 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 16:35:53 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 16:35:53 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 16:35:53 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 16:35:53 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 16:35:53 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 16:36:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:36:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:38:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:38:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 16:38:18 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 16:38:19 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 16:38:19 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 16:38:19 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 16:38:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:39:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:42:21 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 16:42:22 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 16:42:22 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 16:42:22 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 16:42:22 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 16:42:22 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 16:42:23 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 16:42:23 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 16:42:23 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 16:42:23 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 16:42:23 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 16:42:24 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 16:42:24 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 16:42:24 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 16:42:24 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 16:42:25 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 16:42:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:43:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:43:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 16:43:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:43:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 16:43:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:43:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:44:41 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 16:44:42 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 16:44:43 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 16:44:43 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 16:44:44 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 16:44:44 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 16:44:44 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 16:44:44 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 16:44:44 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 16:44:44 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 16:44:45 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 16:44:45 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 16:44:46 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 16:44:46 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 16:44:47 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 16:44:47 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 16:45:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-17 16:45:37 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/U7b149t.php 56
ERROR - 2025-11-17 16:48:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:49:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:49:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 16:49:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:49:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 16:50:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:50:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:51:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:54:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:54:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:56:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:57:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:58:15 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 16:58:15 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 16:58:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:59:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:59:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 16:59:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:00:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 17:00:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:00:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 17:02:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 17:02:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 17:02:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:06:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:07:38 --> 404 Page Not Found: Apple_touch_icon_152x152_precomposedpng/index
ERROR - 2025-11-17 17:07:39 --> 404 Page Not Found: Apple_touch_icon_152x152png/index
ERROR - 2025-11-17 17:07:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 17:07:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 17:09:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 17:09:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:09:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 17:09:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:09:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:10:16 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 17:10:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:10:16 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 17:10:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:10:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 17:10:40 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-17 17:11:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:12:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:12:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 17:13:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 17:13:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:16:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 17:16:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:16:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 17:18:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:19:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:19:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:20:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:21:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:23:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:23:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:23:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 17:23:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 17:23:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:23:29 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 17:23:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:23:29 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 17:24:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:26:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:30:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:30:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:31:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:31:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:31:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:31:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:31:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:31:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:31:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:31:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 17:31:18 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-17 17:33:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:33:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:33:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:34:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:34:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 17:34:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 17:35:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:35:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:35:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:36:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:37:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:38:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:38:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:38:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:40:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:41:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:42:01 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-11-17 17:44:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:44:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:45:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 17:45:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:46:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:47:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:47:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:49:06 --> 404 Page Not Found: Read/index
ERROR - 2025-11-17 17:52:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:52:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:53:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:53:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:53:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:54:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:54:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:54:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:54:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:54:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:54:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:55:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:55:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:56:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:56:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:56:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:56:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:56:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:56:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:57:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:57:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:57:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:59:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:59:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 17:59:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:00:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:00:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:00:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:00:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:01:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:03:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:04:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:04:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:04:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:05:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:05:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 18:05:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:05:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:06:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:07:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:07:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:08:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:08:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:08:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:08:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:09:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:10:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:11:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:12:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:15:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:15:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:15:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:15:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:15:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:16:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:16:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:16:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:16:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:16:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:16:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:16:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:16:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:17:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:18:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:18:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:21:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:21:38 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:21:38 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:21:38 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:21:38 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:22:10 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:22:10 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:22:10 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:22:10 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:22:12 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:22:12 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:22:12 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:22:12 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:22:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:22:24 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:22:24 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:22:24 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:22:24 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:22:30 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:22:30 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:22:30 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:22:30 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:22:39 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:22:39 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:22:39 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:22:39 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:22:40 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:22:40 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:22:40 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:22:40 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:22:48 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:22:48 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:22:48 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:22:48 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:23:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:23:31 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:23:31 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:23:31 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:23:31 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:23:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:24:02 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:24:02 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:24:02 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:24:02 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:24:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:25:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:25:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:25:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:26:14 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:26:14 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:26:14 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:26:14 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:26:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:26:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:26:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:27:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:28:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:28:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:28:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:28:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:28:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:29:46 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:29:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:29:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:29:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:30:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:32:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:32:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:32:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:32:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:32:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:33:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:33:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:33:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:34:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:34:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:34:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:34:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:34:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:34:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:35:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:35:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:36:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:36:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:38:24 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:38:24 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:38:24 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:38:24 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:38:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:39:29 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-17 18:39:29 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-17 18:39:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:39:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:41:59 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:41:59 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:41:59 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:41:59 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:42:51 --> 404 Page Not Found: Setting/index
ERROR - 2025-11-17 18:44:03 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:44:03 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:44:03 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:44:03 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:44:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:44:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:44:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:44:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:44:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:44:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:44:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:45:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:48:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:49:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:49:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:49:22 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 18:49:22 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 18:49:22 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 18:49:22 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 18:49:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:49:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:50:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:50:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:51:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:52:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:53:48 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:53:48 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:53:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:53:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:53:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:53:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:54:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:55:00 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:55:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:55:00 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:55:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:55:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:55:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:55:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:55:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 18:55:06 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 18:55:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:56:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:59:05 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-11-17 18:59:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 18:59:42 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-11-17 18:59:44 --> 404 Page Not Found: View_a/index
ERROR - 2025-11-17 19:01:22 --> 404 Page Not Found: View_/index
ERROR - 2025-11-17 19:01:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:02:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:04:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:05:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:06:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:07:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:07:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 19:07:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:09:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:09:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:09:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:10:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:10:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:11:00 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 19:11:01 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 19:11:01 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 19:11:01 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 19:11:01 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 19:11:01 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 19:11:01 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 19:11:01 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 19:11:01 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 19:11:02 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 19:11:02 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 19:11:02 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 19:11:02 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 19:11:02 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 19:11:02 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 19:11:02 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 19:11:41 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 19:11:42 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 19:11:42 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 19:11:42 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 19:11:43 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 19:11:44 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 19:11:44 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 19:12:43 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 19:12:43 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 19:12:43 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 19:12:43 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 19:12:55 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 19:12:56 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 19:12:57 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 19:12:57 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 19:12:57 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 19:12:57 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 19:12:57 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 19:12:57 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 19:12:57 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 19:12:58 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 19:12:58 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 19:12:58 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 19:12:58 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 19:12:58 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 19:12:58 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 19:12:59 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 19:13:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:14:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:14:42 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 19:14:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:14:42 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 19:14:43 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 19:14:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:14:43 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 19:14:43 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 19:14:43 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 19:14:44 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 19:14:44 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 19:14:44 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 19:14:45 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 19:14:45 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 19:14:45 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 19:14:45 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 19:14:46 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 19:14:46 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 19:14:46 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 19:14:46 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:14:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 19:14:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:14:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:15:07 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 19:15:08 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 19:15:08 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 19:15:09 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 19:15:09 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 19:15:09 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 19:15:09 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 19:15:09 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 19:15:09 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 19:15:09 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 19:15:10 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 19:15:10 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 19:15:10 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 19:15:11 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 19:15:11 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 19:15:11 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 19:15:33 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 19:15:33 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 19:15:33 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 19:15:33 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 19:16:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:19:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:19:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:20:28 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 19:20:28 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 19:20:28 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 19:20:28 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 19:21:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:21:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:21:47 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 19:21:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:23:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:23:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:23:57 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:23:57 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 19:25:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:25:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:26:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:26:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:27:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:28:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:29:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 19:29:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:29:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:29:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:29:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:29:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:29:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 19:29:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:29:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:29:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:30:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:30:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:32:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:32:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:33:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:37:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:39:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:39:56 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 19:39:56 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 19:39:56 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 19:39:56 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 19:39:56 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 19:39:56 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 19:39:57 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 19:40:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 19:40:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:40:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:40:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:40:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 19:40:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:41:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:43:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:43:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:43:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:43:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:45:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:45:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:45:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 19:45:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:46:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:47:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:47:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:48:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:49:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:50:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:50:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:50:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:50:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:51:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:51:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:51:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:52:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:52:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:53:01 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 19:53:01 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 19:53:01 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 19:53:01 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 19:55:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:56:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:56:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:56:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:58:30 --> 404 Page Not Found: Unduhan/fileunduhan_1681540198_443407.pdf
ERROR - 2025-11-17 19:58:35 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 19:58:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 19:58:35 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:00:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:00:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Public/index.php
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Servlet/codesettree
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Users/sign_in
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Login_xphp/index
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Reports/rwservlet
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Reports/rwservlet
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Cgi_bin/nobody
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: _snapshot/test
ERROR - 2025-11-17 20:00:22 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: _snapshot/test2
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: BSW_cxttongrhtm/index
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: _users/org.couchdb.user:poc
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Solr/admin
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/eng
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/get_status
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/cgitest
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/cnswebserver
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/apply
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/getCheckCode
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/guest
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/getmac
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/firmware
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/config
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/admin
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/configure
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/jscript
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/home
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/chn
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/kvm
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/htmlmgr
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/index
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/index
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/DownloadCfg
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/cht
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/non_CA_rev
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/check_user
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/configure
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: KaseyaCwWebService/ManagedIT.asmx
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/getparam
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/login
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Cgi_bin/checkCookie
ERROR - 2025-11-17 20:00:23 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/login
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/main
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/liveView
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/login_mgr
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/login.asp
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/login
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/manage
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/mlogin
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/nobody
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/menu
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/netbinary
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/nobody
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/normal_userLogin
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/luci
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/main_cgi
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/otgw
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/service
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/rulectl
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/page
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/sl_webviewer
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/ssi
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/sysconf
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/set_new_config
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/systemutil
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/status
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/top
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/t
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/variable
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/unauth
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/wanstatu
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/webcm
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/webmain
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/webproc
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/upload
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/webscr
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/webviewLogin_m64
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/webviewLogin
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/webviewer
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/welcome
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Users/registration
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Hw_syshtm/index
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Cgi_bin/DownloadCfg
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Session/login
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Php/setup.php
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Manage/webshell
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Manage/webshell
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Data/cache_template
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Php/config
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Install/includes
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Js/zimbraMail
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Scp/login.php
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Scp/login.php
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Scp/login.php
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Solr/admin
ERROR - 2025-11-17 20:00:24 --> 404 Page Not Found: Solr/admin
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Login/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: WhoAmI/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Dana_na/auth
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Config/pw_snmp.html
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Crowd/plugins
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: WhoAmI/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Login/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Login/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Index/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Wanhtm/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Login/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Solr/admin
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Cs/Satellite
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Cs/Satellite
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: Cs/Satellite
ERROR - 2025-11-17 20:00:25 --> 404 Page Not Found: _async/favicon.ico
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Objects/ozNo.txt
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Objects/SGqk.txt
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Objects/paxpg.txt
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Tools/ajax
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Login/index
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Labkey/home
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Wp_json/trx_addons
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Public/login.htm
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Public/login.htm
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Api/experimental
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Loginphp/index
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Public/login.htm
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Loginphp/index
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Loginphp/index
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Tiki_login_scrphp/index
ERROR - 2025-11-17 20:00:26 --> 404 Page Not Found: Fuel/login
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Tiki_login_scrphp/index
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Include/rcpv.txt
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Admin/index
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Global_protect/login.esp
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Tiki_indexphp/index
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Admin/index
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: WhoAmI/index
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: WhoAmI/index
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Loginphp/index
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Tos/index.php
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Setupcgi/index
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Console/login
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Admin/index.php
ERROR - 2025-11-17 20:00:27 --> 404 Page Not Found: Upload/userfiles
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Server_common/cgi_bin
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Ext_js/index.html
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Ebook/bookPerPub.php
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Register/index
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Wp_admin/admin_post.php
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Catalogsearch/advanced
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Magmi/web
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Hsqldb%0A/index
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Menu/guiw
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Zimlet/com_zimbra_webex
ERROR - 2025-11-17 20:00:28 --> 404 Page Not Found: Menu/ss
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Menu/neo
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_admin/index.php
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Menu/stc
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Graph_realtimephp/index
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Infohtml/index
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Infohtml/index
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Infohtml/index
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Goform/goform_get_cmd_process
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Ui/vropspluginui
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Cgi_bin/cgiServer
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_admin/admin_ajax.php
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Wp_admin/options.php
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Nagiosxi/login.php
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Nagiosxi/login.php
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Nagiosxi/login.php
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Nagiosxi/login.php
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Dav/server.php
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Miscphp/index
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Miscphp/index
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Owa/auth
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Assets/app
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Solr/admin
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Fpui/jsp
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Backup2cgi/index
ERROR - 2025-11-17 20:00:30 --> 404 Page Not Found: Backup2cgi/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Dlasp/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Cms/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: T/index.php
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Ecp/35bgwBStARosBshKxTwcv0p52jA@lVyA4.com
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Statushtm/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: AppGetcgi/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Backend/backend
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Bludit/admin
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Wfo/control
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: 35bgw6UltyrsuiVNq1uCgmSYnraphp/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: DashboardUser/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: X/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Wp_admin/admin_ajax.php
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Nagiosxi/login.php
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Account/edit_profile
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Geoserver/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Tree/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Qvisdvr/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Wp_admin/admin_ajax.php
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Loginhtm/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: ChangePassword/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Api/blade_user
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Login/index
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Help/admin_guide
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Client/index.php
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Api/blade_user
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: Api/blade_user
ERROR - 2025-11-17 20:00:31 --> 404 Page Not Found: STATE_ID/123
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: FormLoginAuthhtm/index
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Login/cwp_theme
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Scp/login.php
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Images/icons_title.gif
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Logo/35bgw8t7Qs8pKQX1l2vuNKva1bF.txt
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Goanywhere/auth
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Wp_admin/index
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Karmajs/index
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Login/design
ERROR - 2025-11-17 20:00:32 --> 404 Page Not Found: Images/icons_title.gif
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Archive/download
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Images/icons_title.gif
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/metform
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: User/login
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Proxy/index
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Service/0
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:33 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 20:00:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:00:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:00:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:00:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:01:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:01:48 --> 404 Page Not Found: Unduhan/KMKNo.HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 20:01:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:01:49 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-17 20:01:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:02:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:02:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:02:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:02:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:02:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:02:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:03:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:03:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:03:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:05:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:06:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:06:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:06:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:07:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:07:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:08:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:47 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:08:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:08:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:09:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:09:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:09:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:09:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:09:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:10:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:10:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:11:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:11:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:11:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:11:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:12:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:12:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:13:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:13:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:14:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:14:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:14:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:15:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:15:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:16:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:16:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:18:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:18:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:18:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:18:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:18:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:18:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:18:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:19:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:20:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:21:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:21:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:21:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:22:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:23:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:23:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:23:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:24:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:24:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:24:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:24:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:24:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:24:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:24:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:24:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:24:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:24:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:25:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:25:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:25:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:25:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:25:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:25:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:26:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:26:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:26:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:22 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 20:27:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:27 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 20:27:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:27:38 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-17 20:27:44 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-17 20:27:53 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-17 20:27:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:01 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-17 20:28:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:15 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-17 20:28:20 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 20:28:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:27 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:28:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:27 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:28:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:29 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-17 20:28:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:28:33 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 20:28:58 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-17 20:29:12 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-17 20:29:17 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-17 20:29:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:29:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:29:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:29:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:29:29 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-17 20:29:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:29:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:29:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:30:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:30:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:30:48 --> 404 Page Not Found: Lakip_files/LAKIP%2520Ditjen%2520Keslan%2520Semester%25201%2520Tahun%25202025_1.pdf
ERROR - 2025-11-17 20:30:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:31:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:31:58 --> 404 Page Not Found: Lakip_files/LAKIP%2520Ditjen%2520Keslan%2520Semester%25201%2520Tahun%25202025_1.pdf
ERROR - 2025-11-17 20:32:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:32:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:32:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:33:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:33:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:33:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:34:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:34:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:36:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:36:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:37:38 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:37:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:37:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:37:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:37:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:37:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:38:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:39:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:39:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:42:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:42:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:42:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:43:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:43:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:43:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:43:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:43:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:43:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:43:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:44:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:44:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:45:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:45:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:46:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:47:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:47:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:47:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:48:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:49:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:49:47 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:49:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:49:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:50:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:50:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:51:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:51:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:51:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:51:50 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 20:51:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:30 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-11-17 20:52:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:49 --> 404 Page Not Found: _/index
ERROR - 2025-11-17 20:52:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:52:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:53:11 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 20:53:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:54:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:54:13 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:54:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:54:13 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:54:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:54:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:54:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:54:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:56:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:56:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 20:56:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 20:56:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:57:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:58:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:58:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:58:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:58:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:58:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:58:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 20:59:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:00:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:00:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:00:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:00:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:00:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:00:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:00:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:01:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:01:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:01:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:01:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:01:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:01:53 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-17 21:01:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:01:53 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-17 21:01:53 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-17 21:01:53 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-17 21:01:53 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-17 21:01:53 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-17 21:01:53 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-17 21:01:53 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-17 21:01:54 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-17 21:01:54 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-17 21:01:54 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-17 21:01:54 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-17 21:01:54 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-17 21:01:54 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-17 21:01:54 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-17 21:01:54 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-17 21:01:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:02:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:03:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:03:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:03:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:03:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:03:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:03:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:04:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:04:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:07:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:07:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:07:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:07:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:08:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:08:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:09:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:09:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:14:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:14:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:14:46 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:14:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:14:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:14:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:17:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:17:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:17:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:17:19 --> 404 Page Not Found: Apple_touch_icon_152x152_precomposedpng/index
ERROR - 2025-11-17 21:17:19 --> 404 Page Not Found: Apple_touch_icon_152x152png/index
ERROR - 2025-11-17 21:17:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:17:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:18:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:18:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:20:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:20:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:21:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:21:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:21:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:21:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:21:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:21:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:22:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:22:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:22:26 --> 404 Page Not Found: Lakip_files/LAKIP%2520Ditjen%2520Keslan%2520Semester%25201%2520Tahun%25202025_1.pdf
ERROR - 2025-11-17 21:25:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:15 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:25:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:15 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:25:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:25:58 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:25:58 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:27:04 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 21:27:05 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 21:27:06 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 21:27:08 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:27:08 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:27:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:27:20 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 21:27:22 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 21:27:23 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-17 21:27:31 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 21:27:32 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 21:27:32 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-17 21:27:38 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 21:27:39 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 21:27:40 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-17 21:27:43 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 21:27:44 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 21:27:45 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-17 21:27:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:27:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:27:49 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 21:27:50 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 21:27:51 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-17 21:27:55 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 21:27:55 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 21:27:56 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 21:28:04 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 21:28:04 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 21:28:05 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 21:28:08 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 21:28:09 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 21:28:09 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 21:28:16 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 21:28:17 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 21:28:18 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 21:28:24 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 21:28:25 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 21:28:25 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 21:28:30 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 21:28:31 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 21:28:31 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 21:28:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:28:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:28:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:28:36 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 21:28:37 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 21:28:37 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 21:28:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:28:43 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 21:28:45 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 21:28:46 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 21:28:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:28:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:29:25 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 21:29:26 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 21:29:27 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 21:29:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:29:30 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 21:29:30 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 21:29:31 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 21:29:35 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 21:29:35 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 21:29:36 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 21:29:41 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 21:29:42 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 21:29:43 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 21:29:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:30:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:30:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:30:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:30:04 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 21:30:05 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 21:30:05 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 21:30:20 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 21:30:21 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 21:30:21 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 21:30:37 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 21:30:38 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 21:30:39 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 21:30:46 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 21:30:46 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 21:30:48 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 21:30:53 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 21:30:54 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 21:30:55 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 21:31:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:31:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:31:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:31:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:31:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:31:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:32:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:32:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:32:26 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:32:26 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:33:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:34:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:35:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:35:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:35:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:35:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:36:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:36:10 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:36:11 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:36:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:36:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:36:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:36:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:37:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:37:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:37:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:37:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:37:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:37:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:38:10 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:38:10 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:38:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:38:12 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:12 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:12 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:12 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:12 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:12 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:12 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:13 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:13 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:38:14 --> 404 Page Not Found: Ip/index
ERROR - 2025-11-17 21:38:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:39:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:39:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:40:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:40:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:40:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:40:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:40:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:40:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:40:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:40:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:40:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:41:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:41:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:41:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:41:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:41:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:41:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:42:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:42:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:42:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:42:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:42:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:42:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:43:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:43:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:43:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:43:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:43:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:44:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:44:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:44:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:44:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:44:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:44:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:13 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 21:45:14 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-17 21:45:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:45:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:46:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:46:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:46:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:46:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:46:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:46:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:46:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:46:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:47:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:47:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:48:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:48:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:48:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:49:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:49:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:49:18 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-17 21:49:25 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-17 21:49:33 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-17 21:49:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:49:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:49:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:49:42 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-17 21:49:48 --> 404 Page Not Found: Sftpjson/index
ERROR - 2025-11-17 21:49:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:49:53 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-17 21:50:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:50:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:51:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:51:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:52:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:53:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:54:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:55:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:55:24 --> 404 Page Not Found: Config/ftp.config
ERROR - 2025-11-17 21:55:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:56:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:56:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:56:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:55 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 21:57:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:55 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 21:57:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:57:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:58:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:58:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:58:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:58:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:58:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:59:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:59:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:59:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:59:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 21:59:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:00:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:00:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:00:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:01:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:03:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:04:37 --> 404 Page Not Found: Ftpconf/index
ERROR - 2025-11-17 22:04:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:04:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:05:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:07:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:08:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:08:41 --> 404 Page Not Found: Ftpconfig/index
ERROR - 2025-11-17 22:08:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:08:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 22:10:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 22:10:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:10:47 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 22:10:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 22:10:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:12:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:13:54 --> 404 Page Not Found: Ftp_configconf/index
ERROR - 2025-11-17 22:14:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:14:19 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 22:14:20 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 22:14:20 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 22:14:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:15:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:15:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:16:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:16:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:17:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:17:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:17:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:17:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:18:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:19:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:19:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:19:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:19:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:19:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:20:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:21:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:21:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 22:21:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 22:21:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:21:26 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 22:21:26 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 22:21:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:21:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:21:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:21:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:49 --> 404 Page Not Found: Ftpsconf/index
ERROR - 2025-11-17 22:22:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:22:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:23:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:23:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:23:41 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 22:23:41 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 22:23:41 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 22:24:02 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 22:24:04 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-11-17 22:24:04 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:24:05 --> 404 Page Not Found: Autoload_classmapphp/index
ERROR - 2025-11-17 22:24:06 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 22:24:07 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 22:24:08 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 22:24:09 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:24:11 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-11-17 22:24:12 --> 404 Page Not Found: Wp_includes/PHPMailer
ERROR - 2025-11-17 22:24:13 --> 404 Page Not Found: Wp_linksphp/index
ERROR - 2025-11-17 22:24:14 --> 404 Page Not Found: Wp_aaphp/index
ERROR - 2025-11-17 22:24:16 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:24:17 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:24:18 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-17 22:24:19 --> 404 Page Not Found: Xxphp/index
ERROR - 2025-11-17 22:24:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:24:20 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:24:21 --> 404 Page Not Found: Epinyinsphp/index
ERROR - 2025-11-17 22:24:23 --> 404 Page Not Found: Wp_admin/dropdown.php
ERROR - 2025-11-17 22:24:24 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-17 22:24:25 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 22:24:26 --> 404 Page Not Found: Wp_content/mah.php
ERROR - 2025-11-17 22:24:28 --> 404 Page Not Found: Wp_content/item.php
ERROR - 2025-11-17 22:24:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:24:30 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:24:30 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:24:31 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:24:32 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:24:33 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:24:34 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:24:34 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:24:35 --> 404 Page Not Found: Wp_l0ginphp/index
ERROR - 2025-11-17 22:24:36 --> 404 Page Not Found: Extphp/index
ERROR - 2025-11-17 22:24:37 --> 404 Page Not Found: Wp_l0ginphp/index
ERROR - 2025-11-17 22:25:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:25:08 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:25:08 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:25:08 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:25:08 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:25:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:25:51 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 22:25:51 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 22:25:51 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 22:26:41 --> 404 Page Not Found: Ftpsconfig/index
ERROR - 2025-11-17 22:27:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:27:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:28:05 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 22:28:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:28:05 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 22:28:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:29:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:30:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:30:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:30:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:30:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:30:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:30:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:31:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:32:20 --> 404 Page Not Found: Lakip_files/Laporan%20realisasi%20anggaran.pdf
ERROR - 2025-11-17 22:32:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:32:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:33:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:34:02 --> 404 Page Not Found: Web/config
ERROR - 2025-11-17 22:35:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:35:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:35:37 --> 404 Page Not Found: Register/index
ERROR - 2025-11-17 22:37:23 --> 404 Page Not Found: Admin/register
ERROR - 2025-11-17 22:37:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:38:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:39:43 --> 404 Page Not Found: Backend/register
ERROR - 2025-11-17 22:40:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:40:49 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:40:49 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:40:49 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:40:49 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:40:50 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:40:50 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:40:50 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:40:50 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:40:53 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:40:53 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:40:53 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:40:53 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:41:03 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:41:03 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:41:03 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:41:03 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:41:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:41:36 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:41:36 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:41:36 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:41:36 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:41:42 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:41:42 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:41:42 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:41:42 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:42:04 --> 404 Page Not Found: Auth/register
ERROR - 2025-11-17 22:42:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:42:33 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:42:33 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:42:33 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:42:33 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:42:59 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:42:59 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:42:59 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:42:59 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:43:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:44:24 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:44:24 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:44:24 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:44:24 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:44:27 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 22:44:27 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 22:44:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:44:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:44:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:45:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:07 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:46:07 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:46:07 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:46:07 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:46:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:21 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 22:46:23 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-11-17 22:46:24 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:46:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:24 --> 404 Page Not Found: Autoload_classmapphp/index
ERROR - 2025-11-17 22:46:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:26 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 22:46:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:27 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 22:46:29 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 22:46:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:30 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:46:31 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-11-17 22:46:32 --> 404 Page Not Found: Wp_includes/PHPMailer
ERROR - 2025-11-17 22:46:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:33 --> 404 Page Not Found: Wp_linksphp/index
ERROR - 2025-11-17 22:46:34 --> 404 Page Not Found: Wp_aaphp/index
ERROR - 2025-11-17 22:46:35 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:46:36 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:46:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:38 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-17 22:46:38 --> 404 Page Not Found: Xxphp/index
ERROR - 2025-11-17 22:46:39 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:46:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:41 --> 404 Page Not Found: Epinyinsphp/index
ERROR - 2025-11-17 22:46:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:43 --> 404 Page Not Found: Wp_admin/dropdown.php
ERROR - 2025-11-17 22:46:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:44 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-17 22:46:45 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-17 22:46:46 --> 404 Page Not Found: Wp_content/mah.php
ERROR - 2025-11-17 22:46:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:47 --> 404 Page Not Found: Wp_content/item.php
ERROR - 2025-11-17 22:46:47 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:46:48 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:46:49 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:46:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:50 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:46:51 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:46:52 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:46:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:52 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:46:53 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 22:46:54 --> 404 Page Not Found: Wp_l0ginphp/index
ERROR - 2025-11-17 22:46:54 --> 404 Page Not Found: Extphp/index
ERROR - 2025-11-17 22:46:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:46:55 --> 404 Page Not Found: Wp_l0ginphp/index
ERROR - 2025-11-17 22:46:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:47:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:48:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:48:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:48:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:48:55 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 22:48:55 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 22:48:55 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 22:48:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:48:58 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 22:48:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:48:58 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 22:49:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:49:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:49:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:49:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:49:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:49:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:49:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:49:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:49:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:49:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:50:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:50:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:50:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:50:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:50:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:50:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:50:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:51:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:51:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:51:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:51:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:52:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:53:06 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:53:08 --> 404 Page Not Found: Cgi_bin/nobody
ERROR - 2025-11-17 22:53:08 --> 404 Page Not Found: Cgi_bin/unauth
ERROR - 2025-11-17 22:53:10 --> 404 Page Not Found: Fuel/login
ERROR - 2025-11-17 22:53:11 --> 404 Page Not Found: Infohtml/index
ERROR - 2025-11-17 22:53:11 --> 404 Page Not Found: Infohtml/index
ERROR - 2025-11-17 22:53:12 --> 404 Page Not Found: Wp_admin/admin_ajax.php
ERROR - 2025-11-17 22:53:12 --> 404 Page Not Found: Miscphp/index
ERROR - 2025-11-17 22:53:12 --> 404 Page Not Found: Miscphp/index
ERROR - 2025-11-17 22:53:12 --> 404 Page Not Found: Owa/auth
ERROR - 2025-11-17 22:53:13 --> 404 Page Not Found: Account/edit_profile
ERROR - 2025-11-17 22:53:13 --> 404 Page Not Found: Qvisdvr/index
ERROR - 2025-11-17 22:53:14 --> 404 Page Not Found: Wp_admin/index
ERROR - 2025-11-17 22:53:15 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:53:15 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 22:53:15 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 22:53:15 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 22:53:15 --> 404 Page Not Found: Wp_json/wp
ERROR - 2025-11-17 22:53:16 --> 404 Page Not Found: Wp_json/rps_result
ERROR - 2025-11-17 22:53:16 --> 404 Page Not Found: Wp_admin/admin_post.php
ERROR - 2025-11-17 22:53:16 --> 404 Page Not Found: Wp_json/rps_result
ERROR - 2025-11-17 22:53:16 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:53:16 --> 404 Page Not Found: Live_checkshtml/index
ERROR - 2025-11-17 22:53:16 --> 404 Page Not Found: Card_scanphp/index
ERROR - 2025-11-17 22:53:17 --> 404 Page Not Found: Navpagedo/index
ERROR - 2025-11-17 22:53:17 --> 404 Page Not Found: Api/subscriber
ERROR - 2025-11-17 22:53:17 --> 404 Page Not Found: User/index
ERROR - 2025-11-17 22:53:17 --> 404 Page Not Found: ZimbraAdmin/0MVzAe6pgwe5go1D.jsp
ERROR - 2025-11-17 22:53:18 --> 404 Page Not Found: Scp/login.php
ERROR - 2025-11-17 22:53:18 --> 404 Page Not Found: Scp/login.php
ERROR - 2025-11-17 22:53:18 --> 404 Page Not Found: Scp/login.php
ERROR - 2025-11-17 22:53:19 --> 404 Page Not Found: Api/v1
ERROR - 2025-11-17 22:53:19 --> 404 Page Not Found: Api/v1
ERROR - 2025-11-17 22:53:19 --> 404 Page Not Found: Api/hassio_ingress
ERROR - 2025-11-17 22:53:19 --> 404 Page Not Found: Api/v1
ERROR - 2025-11-17 22:53:19 --> 404 Page Not Found: Api/v1
ERROR - 2025-11-17 22:53:19 --> 404 Page Not Found: Api/v1
ERROR - 2025-11-17 22:53:19 --> 404 Page Not Found: _api/web
ERROR - 2025-11-17 22:53:19 --> 404 Page Not Found: Api/v1
ERROR - 2025-11-17 22:53:20 --> 404 Page Not Found: Hoteldruid/inizio.php
ERROR - 2025-11-17 22:53:20 --> 404 Page Not Found: Main/inc
ERROR - 2025-11-17 22:53:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:53:21 --> 404 Page Not Found: Loginjsp/index
ERROR - 2025-11-17 22:53:21 --> 404 Page Not Found: Cgi_bin/account_mgr.cgi
ERROR - 2025-11-17 22:53:21 --> 404 Page Not Found: Cgi_bin/account_mgr.cgi
ERROR - 2025-11-17 22:53:21 --> 404 Page Not Found: Filex/read_raw
ERROR - 2025-11-17 22:53:21 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 22:53:21 --> 404 Page Not Found: Cslu/v1
ERROR - 2025-11-17 22:53:21 --> 404 Page Not Found: Admin/login
ERROR - 2025-11-17 22:53:21 --> 404 Page Not Found: RST_statushtm/index
ERROR - 2025-11-17 22:53:22 --> 404 Page Not Found: Indexjsp/index
ERROR - 2025-11-17 22:53:24 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:53:24 --> 404 Page Not Found: Kylin/api
ERROR - 2025-11-17 22:53:24 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:24 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Camunda/app
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Home/login
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:25 --> 404 Page Not Found: Indexasp/index
ERROR - 2025-11-17 22:53:26 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:27 --> 404 Page Not Found: Prophtm/index
ERROR - 2025-11-17 22:53:27 --> 404 Page Not Found: Fuel/login
ERROR - 2025-11-17 22:53:27 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:27 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:27 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:27 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:27 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:27 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:28 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:28 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:28 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:28 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:28 --> 404 Page Not Found: Manager/html
ERROR - 2025-11-17 22:53:28 --> 404 Page Not Found: Jmx_console/index
ERROR - 2025-11-17 22:53:30 --> 404 Page Not Found: V3/settings
ERROR - 2025-11-17 22:53:31 --> 404 Page Not Found: Console/index
ERROR - 2025-11-17 22:53:31 --> 404 Page Not Found: Fckeditor/editor
ERROR - 2025-11-17 22:53:31 --> 404 Page Not Found: V1/sys
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Phpma/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Api/api_docs
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Api/swagger
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: SmartEditor2html/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Api/doc.json
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Kemkestar/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Keslantar/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Api/api_docs
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: PhpMyAdmin/index
ERROR - 2025-11-17 22:53:32 --> 404 Page Not Found: Latest/samples
ERROR - 2025-11-17 22:53:36 --> 404 Page Not Found: Https:/keslan.kemkes.go.idoast.me
ERROR - 2025-11-17 22:53:36 --> 404 Page Not Found: Bintar/index
ERROR - 2025-11-17 22:53:36 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:36 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:37 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:37 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:37 --> 404 Page Not Found: Baktar/index
ERROR - 2025-11-17 22:53:37 --> 404 Page Not Found: Oastme/index
ERROR - 2025-11-17 22:53:37 --> 404 Page Not Found: Oastme/index
ERROR - 2025-11-17 22:53:37 --> 404 Page Not Found: Databasetar/index
ERROR - 2025-11-17 22:53:38 --> 404 Page Not Found: Https:/www.
ERROR - 2025-11-17 22:53:38 --> 404 Page Not Found: Releasetar/index
ERROR - 2025-11-17 22:53:38 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:38 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:39 --> 404 Page Not Found: Redirect/index
ERROR - 2025-11-17 22:53:39 --> 404 Page Not Found: Datatar/index
ERROR - 2025-11-17 22:53:39 --> 404 Page Not Found: Cgi_bin/redirect.cgi
ERROR - 2025-11-17 22:53:39 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:39 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:39 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:40 --> 404 Page Not Found: Settingphp/index
ERROR - 2025-11-17 22:53:40 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:40 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:40 --> 404 Page Not Found: Bitrix/redirect.php
ERROR - 2025-11-17 22:53:40 --> 404 Page Not Found: Keslankemkesgoid7z/index
ERROR - 2025-11-17 22:53:40 --> 404 Page Not Found: Bitrix/redirect.php
ERROR - 2025-11-17 22:53:41 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:41 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:41 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:41 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:42 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:42 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:42 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:42 --> 404 Page Not Found: Netcore_getcgi/index
ERROR - 2025-11-17 22:53:42 --> 404 Page Not Found: File=error/index
ERROR - 2025-11-17 22:53:42 --> 404 Page Not Found: Api/system
ERROR - 2025-11-17 22:53:42 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:43 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:43 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:43 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:43 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:43 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:43 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:43 --> 404 Page Not Found: Pmd/index.php
ERROR - 2025-11-17 22:53:43 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Ddi/server
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Yyoa/assess
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Kemkesgoidbz2/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Install/index
ERROR - 2025-11-17 22:53:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: File=error/index
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: Eam/vib
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:45 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:46 --> 404 Page Not Found: Configphpnew/index
ERROR - 2025-11-17 22:53:46 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:46 --> 404 Page Not Found: Databasebz2/index
ERROR - 2025-11-17 22:53:46 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 22:53:46 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Tmpbz2/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Tplus/img
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Plugins/webuploader
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: 35c1whmev2l8mx88McfQlpNNySkjsp/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: R9iPortal/35c1w8otUPLb5YTAz9xZLhwMMsx.jsp
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Dbbz2/index
ERROR - 2025-11-17 22:53:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 22:53:48 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:48 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:48 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:49 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:49 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:49 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:49 --> 404 Page Not Found: Wwwrootlz/index
ERROR - 2025-11-17 22:53:49 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:49 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:49 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:50 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:50 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:50 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:50 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:50 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:50 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:50 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:53:50 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Ftplz/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Adminlz/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:51 --> 404 Page Not Found: Uploadlz/index
ERROR - 2025-11-17 22:53:52 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:52 --> 404 Page Not Found: Backup_2rar/index
ERROR - 2025-11-17 22:53:52 --> 404 Page Not Found: Backuprar/index
ERROR - 2025-11-17 22:53:52 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:52 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: Srcrar/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: File=error/index
ERROR - 2025-11-17 22:53:53 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:54 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:54 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: Oldtargz/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:55 --> 404 Page Not Found: File=error/index
ERROR - 2025-11-17 22:53:56 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:56 --> 404 Page Not Found: Baktarbz2/index
ERROR - 2025-11-17 22:53:56 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:56 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:56 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:56 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:56 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:53:57 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:57 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:57 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:53:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:53:58 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:58 --> 404 Page Not Found: Kemkesgoidzip/index
ERROR - 2025-11-17 22:53:58 --> 404 Page Not Found: File=error/index
ERROR - 2025-11-17 22:53:59 --> 404 Page Not Found: Wwwrootzip/index
ERROR - 2025-11-17 22:53:59 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:53:59 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:53:59 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:53:59 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:00 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:00 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:00 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:00 --> 404 Page Not Found: Packagezip/index
ERROR - 2025-11-17 22:54:00 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:00 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:00 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:01 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:01 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:01 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:01 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:01 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:01 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:01 --> 404 Page Not Found: Databasez/index
ERROR - 2025-11-17 22:54:02 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:02 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:02 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:02 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:02 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:02 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:03 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:03 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:03 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:03 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:03 --> 404 Page Not Found: BackupsZ/index
ERROR - 2025-11-17 22:54:03 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:03 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:04 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:04 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:04 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:04 --> 404 Page Not Found: AdminZ/index
ERROR - 2025-11-17 22:54:04 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:04 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:04 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:05 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:05 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:05 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:05 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:05 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:05 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:05 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:06 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:06 --> 404 Page Not Found: Uploadtarz/index
ERROR - 2025-11-17 22:54:06 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:54:06 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:07 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:07 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:07 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:08 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:08 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:08 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:08 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:09 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:09 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:09 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:09 --> 404 Page Not Found: Uploaddb/index
ERROR - 2025-11-17 22:54:09 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:10 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:10 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:10 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:10 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:10 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:10 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:10 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:10 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:11 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:12 --> 404 Page Not Found: Keslansqlite/index
ERROR - 2025-11-17 22:54:12 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:12 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:12 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:13 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:13 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:13 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:13 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:14 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:14 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:14 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:15 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:15 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:15 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:15 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:16 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:16 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:16 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:16 --> 404 Page Not Found: Dumpsql7z/index
ERROR - 2025-11-17 22:54:17 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:17 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:17 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:17 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:17 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:17 --> 404 Page Not Found: Htdocssqlbz2/index
ERROR - 2025-11-17 22:54:17 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:18 --> 404 Page Not Found: Backupsqlbz2/index
ERROR - 2025-11-17 22:54:18 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:18 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:18 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:19 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:19 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:19 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:19 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:19 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:19 --> 404 Page Not Found: Websqlgz/index
ERROR - 2025-11-17 22:54:19 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:19 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:20 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:20 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:20 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:20 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:21 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:21 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:21 --> 404 Page Not Found: Keslankemkesgoidsqllz/index
ERROR - 2025-11-17 22:54:21 --> 404 Page Not Found: Conf/conf.sql.gz
ERROR - 2025-11-17 22:54:21 --> 404 Page Not Found: 2025sqllz/index
ERROR - 2025-11-17 22:54:21 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:22 --> 404 Page Not Found: Backup_3sqllz/index
ERROR - 2025-11-17 22:54:22 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:22 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:22 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:22 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:22 --> 404 Page Not Found: Datasqllz/index
ERROR - 2025-11-17 22:54:22 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:23 --> 404 Page Not Found: Keslansqlrar/index
ERROR - 2025-11-17 22:54:23 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:23 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:24 --> 404 Page Not Found: Baksqlrar/index
ERROR - 2025-11-17 22:54:24 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:24 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:24 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:24 --> 404 Page Not Found: Keslansqltargz/index
ERROR - 2025-11-17 22:54:25 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:25 --> 404 Page Not Found: Websitesqltargz/index
ERROR - 2025-11-17 22:54:26 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:26 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:26 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:26 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:26 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:26 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:27 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:27 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:27 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:27 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:27 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:28 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:28 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:28 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:28 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:28 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:28 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:28 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:29 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:29 --> 404 Page Not Found: Backup_2sqlzip/index
ERROR - 2025-11-17 22:54:29 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:29 --> 404 Page Not Found: Binsqlzip/index
ERROR - 2025-11-17 22:54:29 --> 404 Page Not Found: Dbsqlzip/index
ERROR - 2025-11-17 22:54:29 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:29 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:29 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:29 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:30 --> 404 Page Not Found: Srcsqlzip/index
ERROR - 2025-11-17 22:54:30 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:30 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:30 --> 404 Page Not Found: Wwwsqlz/index
ERROR - 2025-11-17 22:54:30 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:30 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:30 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:54:31 --> 404 Page Not Found: Dbsqlz/index
ERROR - 2025-11-17 22:54:31 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:31 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:31 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:31 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:31 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:31 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:31 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:32 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:32 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:32 --> 404 Page Not Found: Websqltarz/index
ERROR - 2025-11-17 22:54:32 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:32 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:32 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:33 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:33 --> 404 Page Not Found: Databasesqltarz/index
ERROR - 2025-11-17 22:54:33 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:33 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:33 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:33 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:33 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: Webappswar/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: Adminzip/index
ERROR - 2025-11-17 22:54:34 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:35 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:35 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:35 --> 404 Page Not Found: Marketfeedzip/index
ERROR - 2025-11-17 22:54:35 --> 404 Page Not Found: MFOnlinezip/index
ERROR - 2025-11-17 22:54:35 --> 404 Page Not Found: IIFLInsurancezip/index
ERROR - 2025-11-17 22:54:35 --> 404 Page Not Found: Mobzip/index
ERROR - 2025-11-17 22:54:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:54:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:54:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:55:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:55:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:55:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:55:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:56:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:56:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:56:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:57:06 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 22:57:06 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 22:57:06 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 22:57:06 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 22:59:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 22:59:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:00:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:00:52 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 23:00:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:00:52 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 23:01:56 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 23:01:56 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 23:01:56 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 23:01:56 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 23:02:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:03:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:05:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:06:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:06:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 23:06:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 23:08:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:08:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:09:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 23:10:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 23:10:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:10:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:39 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 23:11:39 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 23:11:39 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 23:11:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:11:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:13:18 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 23:13:18 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 23:13:18 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 23:13:18 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 23:14:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:14:28 --> 404 Page Not Found: Uploads/2022
ERROR - 2025-11-17 23:14:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:14:34 --> 404 Page Not Found: Uploads/2022
ERROR - 2025-11-17 23:14:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:14:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:14:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:14:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:15:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:16:00 --> 404 Page Not Found: Wp/wp_admin
ERROR - 2025-11-17 23:16:00 --> 404 Page Not Found: Wordpress/wp_admin
ERROR - 2025-11-17 23:16:00 --> 404 Page Not Found: Wp_admin/404.php
ERROR - 2025-11-17 23:16:00 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 23:16:00 --> 404 Page Not Found: Wp/wp_content
ERROR - 2025-11-17 23:16:00 --> 404 Page Not Found: Wordpress/wp_content
ERROR - 2025-11-17 23:16:00 --> 404 Page Not Found: Blog/wp_content
ERROR - 2025-11-17 23:16:00 --> 404 Page Not Found: New/wp_content
ERROR - 2025-11-17 23:16:00 --> 404 Page Not Found: Test/wp_content
ERROR - 2025-11-17 23:16:01 --> 404 Page Not Found: Old/wp_content
ERROR - 2025-11-17 23:16:01 --> 404 Page Not Found: Backup/wp_content
ERROR - 2025-11-17 23:16:01 --> 404 Page Not Found: Wp/wp_admin
ERROR - 2025-11-17 23:16:01 --> 404 Page Not Found: Wordpress/wp_admin
ERROR - 2025-11-17 23:16:01 --> 404 Page Not Found: Wp_admin/404.php
ERROR - 2025-11-17 23:16:01 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 23:16:01 --> 404 Page Not Found: Wp/wp_content
ERROR - 2025-11-17 23:16:01 --> 404 Page Not Found: Wordpress/wp_content
ERROR - 2025-11-17 23:16:02 --> 404 Page Not Found: Blog/wp_content
ERROR - 2025-11-17 23:16:02 --> 404 Page Not Found: New/wp_content
ERROR - 2025-11-17 23:16:02 --> 404 Page Not Found: Test/wp_content
ERROR - 2025-11-17 23:16:02 --> 404 Page Not Found: Old/wp_content
ERROR - 2025-11-17 23:16:02 --> 404 Page Not Found: Backup/wp_content
ERROR - 2025-11-17 23:16:03 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 23:16:03 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 23:16:03 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 23:16:03 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 23:16:03 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 23:16:03 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-17 23:16:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:16:04 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 23:16:04 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 23:16:04 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 23:16:04 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:04 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:05 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:05 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 23:16:05 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 23:16:05 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-17 23:16:06 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 23:16:06 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 23:16:06 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-17 23:16:06 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 23:16:06 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 23:16:06 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-17 23:16:07 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:07 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:07 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:07 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:07 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:07 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:08 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 23:16:08 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 23:16:08 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-17 23:16:09 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 23:16:09 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 23:16:09 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 23:16:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:16:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:16:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 23:16:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 23:16:12 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 23:16:12 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 23:16:13 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-17 23:16:13 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 23:16:13 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 23:16:13 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 23:16:14 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 23:16:14 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 23:16:14 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-17 23:16:14 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 23:16:14 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 23:16:14 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-17 23:16:15 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 23:16:15 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 23:16:15 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-17 23:16:15 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 23:16:15 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 23:16:15 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-17 23:16:16 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 23:16:16 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 23:16:16 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-17 23:16:17 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 23:16:17 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 23:16:17 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-17 23:16:17 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 23:16:17 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 23:16:17 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-17 23:16:18 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-17 23:16:18 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-17 23:16:18 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-17 23:16:18 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 23:16:19 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 23:16:19 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-17 23:16:19 --> 404 Page Not Found: Uploads/pengumuman
ERROR - 2025-11-17 23:16:19 --> 404 Page Not Found: Uploads/pengumuman
ERROR - 2025-11-17 23:16:19 --> 404 Page Not Found: Uploads/pengumuman
ERROR - 2025-11-17 23:16:19 --> 404 Page Not Found: Wp_plugins/alfacgiapi
ERROR - 2025-11-17 23:16:19 --> 404 Page Not Found: Wp_plugins/alfacgiapi
ERROR - 2025-11-17 23:16:20 --> 404 Page Not Found: Wp_plugins/alfacgiapi
ERROR - 2025-11-17 23:16:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:22 --> 404 Page Not Found: Home/alfacgiapi
ERROR - 2025-11-17 23:16:22 --> 404 Page Not Found: Home/alfacgiapi
ERROR - 2025-11-17 23:16:22 --> 404 Page Not Found: Home/alfacgiapi
ERROR - 2025-11-17 23:16:22 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 23:16:22 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 23:16:22 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-17 23:16:23 --> 404 Page Not Found: Img/alfacgiapi
ERROR - 2025-11-17 23:16:23 --> 404 Page Not Found: Img/alfacgiapi
ERROR - 2025-11-17 23:16:23 --> 404 Page Not Found: Img/alfacgiapi
ERROR - 2025-11-17 23:16:23 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 23:16:23 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 23:16:24 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 23:16:24 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:24 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:24 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:16:25 --> 404 Page Not Found: Assets/images
ERROR - 2025-11-17 23:16:25 --> 404 Page Not Found: Assets/images
ERROR - 2025-11-17 23:16:25 --> 404 Page Not Found: Assets/images
ERROR - 2025-11-17 23:16:26 --> 404 Page Not Found: Assets/cw
ERROR - 2025-11-17 23:16:26 --> 404 Page Not Found: Assets/cw
ERROR - 2025-11-17 23:16:26 --> 404 Page Not Found: Assets/cw
ERROR - 2025-11-17 23:16:26 --> 404 Page Not Found: Wp_includes/pomo
ERROR - 2025-11-17 23:16:26 --> 404 Page Not Found: Wp_includes/pomo
ERROR - 2025-11-17 23:16:26 --> 404 Page Not Found: Wp_includes/pomo
ERROR - 2025-11-17 23:16:27 --> 404 Page Not Found: Initphp/index
ERROR - 2025-11-17 23:16:27 --> 404 Page Not Found: Avaphhp/index
ERROR - 2025-11-17 23:16:27 --> 404 Page Not Found: Mysql_apiphp/index
ERROR - 2025-11-17 23:16:27 --> 404 Page Not Found: Psr15php/index
ERROR - 2025-11-17 23:16:27 --> 404 Page Not Found: Tintinphp/index
ERROR - 2025-11-17 23:16:27 --> 404 Page Not Found: Indexxphp/index
ERROR - 2025-11-17 23:16:27 --> 404 Page Not Found: Asaphp/index
ERROR - 2025-11-17 23:16:28 --> 404 Page Not Found: Drphp/index
ERROR - 2025-11-17 23:16:28 --> 404 Page Not Found: Domphp/index
ERROR - 2025-11-17 23:16:28 --> 404 Page Not Found: Kojjphp/index
ERROR - 2025-11-17 23:16:28 --> 404 Page Not Found: New4php/index
ERROR - 2025-11-17 23:16:28 --> 404 Page Not Found: Wlephp/index
ERROR - 2025-11-17 23:16:28 --> 404 Page Not Found: Stsphp/index
ERROR - 2025-11-17 23:16:28 --> 404 Page Not Found: Cflsintdafphp/index
ERROR - 2025-11-17 23:16:29 --> 404 Page Not Found: Wp_signupphp/index
ERROR - 2025-11-17 23:16:29 --> 404 Page Not Found: Wp_includes/css
ERROR - 2025-11-17 23:16:29 --> 404 Page Not Found: Wp_includes/ID3
ERROR - 2025-11-17 23:16:29 --> 404 Page Not Found: Csphp/index
ERROR - 2025-11-17 23:16:29 --> 404 Page Not Found: Alex_Crossphp/index
ERROR - 2025-11-17 23:16:29 --> 404 Page Not Found: Wp_loadphp/index
ERROR - 2025-11-17 23:16:29 --> 404 Page Not Found: Uplozyuphp/index
ERROR - 2025-11-17 23:16:29 --> 404 Page Not Found: Fixphp/index
ERROR - 2025-11-17 23:16:29 --> 404 Page Not Found: Uploxephp/index
ERROR - 2025-11-17 23:16:30 --> 404 Page Not Found: Tphp7/index
ERROR - 2025-11-17 23:16:30 --> 404 Page Not Found: Tphp/index
ERROR - 2025-11-17 23:16:30 --> 404 Page Not Found: Luufphp/index
ERROR - 2025-11-17 23:16:30 --> 404 Page Not Found: Fixphp7/index
ERROR - 2025-11-17 23:16:30 --> 404 Page Not Found: Fixphtml/index
ERROR - 2025-11-17 23:16:30 --> 404 Page Not Found: Aa17php/index
ERROR - 2025-11-17 23:16:30 --> 404 Page Not Found: Mahphp/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: Zt2php/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: 0xchenk01php/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: 0xchenk02php/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: 9xphp/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: 13php/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: Ammkcgqphp/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: Buyphp/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: Whfmbwdmphp/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: Domphp/index
ERROR - 2025-11-17 23:16:31 --> 404 Page Not Found: Dua14php/index
ERROR - 2025-11-17 23:16:32 --> 404 Page Not Found: Faphp/index
ERROR - 2025-11-17 23:16:32 --> 404 Page Not Found: Fffphp/index
ERROR - 2025-11-17 23:16:32 --> 404 Page Not Found: Fofaphp/index
ERROR - 2025-11-17 23:16:32 --> 404 Page Not Found: Fophp/index
ERROR - 2025-11-17 23:16:32 --> 404 Page Not Found: Helpphp/index
ERROR - 2025-11-17 23:16:32 --> 404 Page Not Found: Hottlephp/index
ERROR - 2025-11-17 23:16:32 --> 404 Page Not Found: Illinoisphp/index
ERROR - 2025-11-17 23:16:32 --> 404 Page Not Found: Networksphp/index
ERROR - 2025-11-17 23:16:32 --> 404 Page Not Found: Neurophilicphp/index
ERROR - 2025-11-17 23:16:33 --> 404 Page Not Found: Nondiphthongalphp/index
ERROR - 2025-11-17 23:16:33 --> 404 Page Not Found: Numphp/index
ERROR - 2025-11-17 23:16:33 --> 404 Page Not Found: Ongyxmcphp/index
ERROR - 2025-11-17 23:16:33 --> 404 Page Not Found: Pantacosmphp/index
ERROR - 2025-11-17 23:16:33 --> 404 Page Not Found: Outtalkphp/index
ERROR - 2025-11-17 23:16:33 --> 404 Page Not Found: Porridgesphp/index
ERROR - 2025-11-17 23:16:33 --> 404 Page Not Found: Preutilizationphp/index
ERROR - 2025-11-17 23:16:33 --> 404 Page Not Found: Sendphp/index
ERROR - 2025-11-17 23:16:34 --> 404 Page Not Found: Q1php/index
ERROR - 2025-11-17 23:16:34 --> 404 Page Not Found: Senescencephp/index
ERROR - 2025-11-17 23:16:34 --> 404 Page Not Found: Spectrum_app_5312017601php/index
ERROR - 2025-11-17 23:16:34 --> 404 Page Not Found: Tamanacaphp/index
ERROR - 2025-11-17 23:16:34 --> 404 Page Not Found: Theoremicphp/index
ERROR - 2025-11-17 23:16:34 --> 404 Page Not Found: Update_ss531017902489php/index
ERROR - 2025-11-17 23:16:34 --> 404 Page Not Found: Xmphp/index
ERROR - 2025-11-17 23:16:34 --> 404 Page Not Found: Xphp/index
ERROR - 2025-11-17 23:16:34 --> 404 Page Not Found: Zeoenakpphp/index
ERROR - 2025-11-17 23:16:35 --> 404 Page Not Found: Zphp/index
ERROR - 2025-11-17 23:16:35 --> 404 Page Not Found: Itemphp/index
ERROR - 2025-11-17 23:16:35 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-17 23:16:35 --> 404 Page Not Found: MuPluginphp/index
ERROR - 2025-11-17 23:16:35 --> 404 Page Not Found: Clickphp/index
ERROR - 2025-11-17 23:16:35 --> 404 Page Not Found: Databasephp7/index
ERROR - 2025-11-17 23:16:35 --> 404 Page Not Found: Fixphp7/index
ERROR - 2025-11-17 23:16:35 --> 404 Page Not Found: Mailerphp7/index
ERROR - 2025-11-17 23:16:36 --> 404 Page Not Found: Mailersphp7/index
ERROR - 2025-11-17 23:16:36 --> 404 Page Not Found: Manphp7/index
ERROR - 2025-11-17 23:16:36 --> 404 Page Not Found: Olphp7/index
ERROR - 2025-11-17 23:16:36 --> 404 Page Not Found: Psphp7/index
ERROR - 2025-11-17 23:16:36 --> 404 Page Not Found: Psmphp7/index
ERROR - 2025-11-17 23:16:36 --> 404 Page Not Found: Sellphp7/index
ERROR - 2025-11-17 23:16:36 --> 404 Page Not Found: Sendgridpy/index
ERROR - 2025-11-17 23:16:36 --> 404 Page Not Found: Sqlpy/index
ERROR - 2025-11-17 23:16:36 --> 404 Page Not Found: Tphp7/index
ERROR - 2025-11-17 23:16:37 --> 404 Page Not Found: Unzipperphp7/index
ERROR - 2025-11-17 23:16:37 --> 404 Page Not Found: Envphp/index
ERROR - 2025-11-17 23:16:37 --> 404 Page Not Found: Elfphp/index
ERROR - 2025-11-17 23:16:37 --> 404 Page Not Found: Fileextractorphp/index
ERROR - 2025-11-17 23:16:37 --> 404 Page Not Found: Cyr6lphp/index
ERROR - 2025-11-17 23:16:37 --> 404 Page Not Found: 51whnphp/index
ERROR - 2025-11-17 23:16:37 --> 404 Page Not Found: Alfa_rexphp7/index
ERROR - 2025-11-17 23:16:37 --> 404 Page Not Found: Alfanewphp7/index
ERROR - 2025-11-17 23:16:37 --> 404 Page Not Found: Tanlistephp/index
ERROR - 2025-11-17 23:16:38 --> 404 Page Not Found: Atomlibphpsuspected/index
ERROR - 2025-11-17 23:16:38 --> 404 Page Not Found: Ehszwsabphp/index
ERROR - 2025-11-17 23:16:38 --> 404 Page Not Found: Metaphp/index
ERROR - 2025-11-17 23:16:38 --> 404 Page Not Found: Colleen986php/index
ERROR - 2025-11-17 23:16:38 --> 404 Page Not Found: Szezaxabphp/index
ERROR - 2025-11-17 23:16:38 --> 404 Page Not Found: Cierra632php/index
ERROR - 2025-11-17 23:16:38 --> 404 Page Not Found: Ciera702php/index
ERROR - 2025-11-17 23:16:38 --> 404 Page Not Found: Chaya986php/index
ERROR - 2025-11-17 23:16:38 --> 404 Page Not Found: Charmaine744php/index
ERROR - 2025-11-17 23:16:39 --> 404 Page Not Found: Charity744php/index
ERROR - 2025-11-17 23:16:39 --> 404 Page Not Found: Camryn118php/index
ERROR - 2025-11-17 23:16:39 --> 404 Page Not Found: Byrdie906php/index
ERROR - 2025-11-17 23:16:39 --> 404 Page Not Found: Functionphp/index
ERROR - 2025-11-17 23:16:39 --> 404 Page Not Found: Async_uploadphp/index
ERROR - 2025-11-17 23:16:39 --> 404 Page Not Found: Br5isphp/index
ERROR - 2025-11-17 23:16:39 --> 404 Page Not Found: Bonita76php/index
ERROR - 2025-11-17 23:16:39 --> 404 Page Not Found: Angie712php/index
ERROR - 2025-11-17 23:16:39 --> 404 Page Not Found: Geckophp/index
ERROR - 2025-11-17 23:16:40 --> 404 Page Not Found: Andria828php/index
ERROR - 2025-11-17 23:16:40 --> 404 Page Not Found: Botolphp/index
ERROR - 2025-11-17 23:16:40 --> 404 Page Not Found: Amya985php/index
ERROR - 2025-11-17 23:16:40 --> 404 Page Not Found: Uiphp/index
ERROR - 2025-11-17 23:16:40 --> 404 Page Not Found: Zzphp/index
ERROR - 2025-11-17 23:16:40 --> 404 Page Not Found: Smphp/index
ERROR - 2025-11-17 23:16:40 --> 404 Page Not Found: Digiwollphp/index
ERROR - 2025-11-17 23:16:40 --> 404 Page Not Found: Tinyfilemanagerphp/index
ERROR - 2025-11-17 23:16:41 --> 404 Page Not Found: Contentphp/index
ERROR - 2025-11-17 23:16:41 --> 404 Page Not Found: Lordphp/index
ERROR - 2025-11-17 23:16:41 --> 404 Page Not Found: Cylphp/index
ERROR - 2025-11-17 23:16:41 --> 404 Page Not Found: Alfav41_teslaphp/index
ERROR - 2025-11-17 23:16:41 --> 404 Page Not Found: _php/index
ERROR - 2025-11-17 23:16:41 --> 404 Page Not Found: Fxphp/index
ERROR - 2025-11-17 23:16:48 --> 404 Page Not Found: New/wp_admin
ERROR - 2025-11-17 23:16:50 --> 404 Page Not Found: Backup/wp_admin
ERROR - 2025-11-17 23:16:51 --> 404 Page Not Found: Old/wp_admin
ERROR - 2025-11-17 23:16:51 --> 404 Page Not Found: Test/wp_admin
ERROR - 2025-11-17 23:16:51 --> 404 Page Not Found: Blog/wp_admin
ERROR - 2025-11-17 23:16:51 --> 404 Page Not Found: Wordpress/wp_admin
ERROR - 2025-11-17 23:16:51 --> 404 Page Not Found: Jsphp/index
ERROR - 2025-11-17 23:16:51 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-17 23:16:51 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-17 23:16:51 --> 404 Page Not Found: Jembutphp/index
ERROR - 2025-11-17 23:16:52 --> 404 Page Not Found: Classphp/index
ERROR - 2025-11-17 23:16:52 --> 404 Page Not Found: Seophp/index
ERROR - 2025-11-17 23:16:52 --> 404 Page Not Found: Uiphp/index
ERROR - 2025-11-17 23:16:52 --> 404 Page Not Found: Cannonicalphp/index
ERROR - 2025-11-17 23:16:52 --> 404 Page Not Found: Cannonicalphp/index
ERROR - 2025-11-17 23:16:52 --> 404 Page Not Found: Formatphp/index
ERROR - 2025-11-17 23:16:52 --> 404 Page Not Found: Loaderphp/index
ERROR - 2025-11-17 23:16:52 --> 404 Page Not Found: Functionphp/index
ERROR - 2025-11-17 23:16:52 --> 404 Page Not Found: Functionsphp/index
ERROR - 2025-11-17 23:16:53 --> 404 Page Not Found: Taxonomyphp/index
ERROR - 2025-11-17 23:16:53 --> 404 Page Not Found: Footerphp/index
ERROR - 2025-11-17 23:16:53 --> 404 Page Not Found: Mousephp/index
ERROR - 2025-11-17 23:16:53 --> 404 Page Not Found: Hpphp/index
ERROR - 2025-11-17 23:16:53 --> 404 Page Not Found: Asuphp/index
ERROR - 2025-11-17 23:16:53 --> 404 Page Not Found: Sqlphp/index
ERROR - 2025-11-17 23:16:53 --> 404 Page Not Found: Tolphp/index
ERROR - 2025-11-17 23:16:53 --> 404 Page Not Found: Lolphp/index
ERROR - 2025-11-17 23:16:54 --> 404 Page Not Found: Dorphp/index
ERROR - 2025-11-17 23:16:54 --> 404 Page Not Found: Coyphp/index
ERROR - 2025-11-17 23:16:54 --> 404 Page Not Found: Hehephp/index
ERROR - 2025-11-17 23:16:54 --> 404 Page Not Found: Phpphp/index
ERROR - 2025-11-17 23:16:54 --> 404 Page Not Found: Forphp/index
ERROR - 2025-11-17 23:16:54 --> 404 Page Not Found: Perlphp/index
ERROR - 2025-11-17 23:16:54 --> 404 Page Not Found: Cgiphp/index
ERROR - 2025-11-17 23:16:54 --> 404 Page Not Found: Botolphp/index
ERROR - 2025-11-17 23:16:54 --> 404 Page Not Found: Tmpphp/index
ERROR - 2025-11-17 23:16:55 --> 404 Page Not Found: Loginphp/index
ERROR - 2025-11-17 23:16:55 --> 404 Page Not Found: Logoutphp/index
ERROR - 2025-11-17 23:16:55 --> 404 Page Not Found: Fuckphp/index
ERROR - 2025-11-17 23:16:55 --> 404 Page Not Found: Outsidephp/index
ERROR - 2025-11-17 23:16:55 --> 404 Page Not Found: Existsphp/index
ERROR - 2025-11-17 23:16:55 --> 404 Page Not Found: Exitphp/index
ERROR - 2025-11-17 23:16:55 --> 404 Page Not Found: Logphp/index
ERROR - 2025-11-17 23:16:55 --> 404 Page Not Found: B374kphp/index
ERROR - 2025-11-17 23:16:55 --> 404 Page Not Found: Assetsphp/index
ERROR - 2025-11-17 23:16:56 --> 404 Page Not Found: Assetsphp/index
ERROR - 2025-11-17 23:16:56 --> 404 Page Not Found: Systemphp/index
ERROR - 2025-11-17 23:16:56 --> 404 Page Not Found: Gitphp/index
ERROR - 2025-11-17 23:16:56 --> 404 Page Not Found: Gotphp/index
ERROR - 2025-11-17 23:16:56 --> 404 Page Not Found: Appphp/index
ERROR - 2025-11-17 23:17:00 --> 404 Page Not Found: 62php/index
ERROR - 2025-11-17 23:17:00 --> 404 Page Not Found: 58php/index
ERROR - 2025-11-17 23:17:01 --> 404 Page Not Found: 57php/56.php
ERROR - 2025-11-17 23:17:01 --> 404 Page Not Found: 55php/index
ERROR - 2025-11-17 23:17:01 --> 404 Page Not Found: 49php/index
ERROR - 2025-11-17 23:17:01 --> 404 Page Not Found: 47php/index
ERROR - 2025-11-17 23:17:01 --> 404 Page Not Found: 43php/index
ERROR - 2025-11-17 23:17:02 --> 404 Page Not Found: 40php/index
ERROR - 2025-11-17 23:17:02 --> 404 Page Not Found: 38php/index
ERROR - 2025-11-17 23:17:02 --> 404 Page Not Found: 36php/index
ERROR - 2025-11-17 23:17:02 --> 404 Page Not Found: 34php/index
ERROR - 2025-11-17 23:17:03 --> 404 Page Not Found: 12345php/index
ERROR - 2025-11-17 23:17:03 --> 404 Page Not Found: 7php/index
ERROR - 2025-11-17 23:17:03 --> 404 Page Not Found: 5php/index
ERROR - 2025-11-17 23:17:03 --> 404 Page Not Found: 4php/index
ERROR - 2025-11-17 23:17:04 --> 404 Page Not Found: 2php/index
ERROR - 2025-11-17 23:17:04 --> 404 Page Not Found: 1php/index
ERROR - 2025-11-17 23:17:04 --> 404 Page Not Found: 0php/index
ERROR - 2025-11-17 23:17:04 --> 404 Page Not Found: Zphp/index
ERROR - 2025-11-17 23:17:04 --> 404 Page Not Found: Vphp/index
ERROR - 2025-11-17 23:17:05 --> 404 Page Not Found: Nphp/index
ERROR - 2025-11-17 23:17:05 --> 404 Page Not Found: Lphp/index
ERROR - 2025-11-17 23:17:05 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 23:17:05 --> 404 Page Not Found: Iphp/index
ERROR - 2025-11-17 23:17:05 --> 404 Page Not Found: Hphp/index
ERROR - 2025-11-17 23:17:06 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-17 23:17:06 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-17 23:17:06 --> 404 Page Not Found: Ephp/index
ERROR - 2025-11-17 23:17:06 --> 404 Page Not Found: Dphp/index
ERROR - 2025-11-17 23:17:06 --> 404 Page Not Found: 1LCN4gZoE6lphp/index
ERROR - 2025-11-17 23:17:06 --> 404 Page Not Found: 1KUI7MkGwVjphp/index
ERROR - 2025-11-17 23:17:07 --> 404 Page Not Found: 1kHjBm3in7Gphp/index
ERROR - 2025-11-17 23:17:07 --> 404 Page Not Found: 1kaqhpjVWP4php/index
ERROR - 2025-11-17 23:17:07 --> 404 Page Not Found: 1JUd5mkCxGHphp/index
ERROR - 2025-11-17 23:17:07 --> 404 Page Not Found: 1JH4aoriAdPphp/index
ERROR - 2025-11-17 23:17:07 --> 404 Page Not Found: 1JdYgMqNvW7php/index
ERROR - 2025-11-17 23:17:07 --> 404 Page Not Found: 1jAZbug9rm6php/index
ERROR - 2025-11-17 23:17:08 --> 404 Page Not Found: 1IQbeo9htzfphp/index
ERROR - 2025-11-17 23:17:08 --> 404 Page Not Found: 1iL26USxGdcphp/index
ERROR - 2025-11-17 23:17:08 --> 404 Page Not Found: 1H2VvJYofQEphp/index
ERROR - 2025-11-17 23:17:08 --> 404 Page Not Found: 1GXl7ZLB8wKphp/index
ERROR - 2025-11-17 23:17:08 --> 404 Page Not Found: 1GhPSygOcX8php/index
ERROR - 2025-11-17 23:17:09 --> 404 Page Not Found: 1EHoUINzGe5php/index
ERROR - 2025-11-17 23:17:09 --> 404 Page Not Found: 1Dto4j6HSd9php/index
ERROR - 2025-11-17 23:17:09 --> 404 Page Not Found: 1C6dGUgweBWphp/index
ERROR - 2025-11-17 23:17:09 --> 404 Page Not Found: 1AlCGamIXtWphp/index
ERROR - 2025-11-17 23:17:10 --> 404 Page Not Found: 17TeVXWs5aAphp/index
ERROR - 2025-11-17 23:17:10 --> 404 Page Not Found: 16WP3iTKLbxphp/index
ERROR - 2025-11-17 23:17:10 --> 404 Page Not Found: 15Wy6Uxgl3Pphp/index
ERROR - 2025-11-17 23:17:10 --> 404 Page Not Found: 0PeeTQW2sZphp/index
ERROR - 2025-11-17 23:17:11 --> 404 Page Not Found: Uploadingphp/index
ERROR - 2025-11-17 23:17:11 --> 404 Page Not Found: Jalphp/index
ERROR - 2025-11-17 23:17:11 --> 404 Page Not Found: Astagaaaaaphp/index
ERROR - 2025-11-17 23:17:13 --> 404 Page Not Found: Extremecrwphp/index
ERROR - 2025-11-17 23:17:13 --> 404 Page Not Found: Bv7binaryphp/index
ERROR - 2025-11-17 23:17:14 --> 404 Page Not Found: H4ckerphp/index
ERROR - 2025-11-17 23:17:14 --> 404 Page Not Found: Cyberwarriorphp/index
ERROR - 2025-11-17 23:17:14 --> 404 Page Not Found: Ernebypassphp/index
ERROR - 2025-11-17 23:17:14 --> 404 Page Not Found: Pouyaserverphp/index
ERROR - 2025-11-17 23:17:14 --> 404 Page Not Found: K2ll33dphp/index
ERROR - 2025-11-17 23:17:15 --> 404 Page Not Found: B1n4ryphp/index
ERROR - 2025-11-17 23:17:15 --> 404 Page Not Found: Defaultphp/index
ERROR - 2025-11-17 23:17:15 --> 404 Page Not Found: Blankphp/index
ERROR - 2025-11-17 23:17:15 --> 404 Page Not Found: Admin_demo/index.php
ERROR - 2025-11-17 23:17:15 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-17 23:17:15 --> 404 Page Not Found: Xsphp/index
ERROR - 2025-11-17 23:17:16 --> 404 Page Not Found: Shoopphp/index
ERROR - 2025-11-17 23:17:16 --> 404 Page Not Found: 22625814acb09634e45d67c98c55a6a2f6e2532c_0filepainelhtmlphp/index
ERROR - 2025-11-17 23:17:16 --> 404 Page Not Found: Youphp/index
ERROR - 2025-11-17 23:17:17 --> 404 Page Not Found: Iphp/index
ERROR - 2025-11-17 23:17:17 --> 404 Page Not Found: Kamuphp/index
ERROR - 2025-11-17 23:17:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:17:18 --> 404 Page Not Found: Bekdurphp/index
ERROR - 2025-11-17 23:17:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:17:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:17:18 --> 404 Page Not Found: Kometphp/index
ERROR - 2025-11-17 23:17:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:17:19 --> 404 Page Not Found: Backdoorphp/index
ERROR - 2025-11-17 23:17:19 --> 404 Page Not Found: Idcaphp/index
ERROR - 2025-11-17 23:17:19 --> 404 Page Not Found: Sbhphp/index
ERROR - 2025-11-17 23:17:19 --> 404 Page Not Found: Indonesiaphp/index
ERROR - 2025-11-17 23:17:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:17:20 --> 404 Page Not Found: Rootxphp/index
ERROR - 2025-11-17 23:17:20 --> 404 Page Not Found: Lsphp/index
ERROR - 2025-11-17 23:17:20 --> 404 Page Not Found: Ccphp/index
ERROR - 2025-11-17 23:17:20 --> 404 Page Not Found: 45php/index
ERROR - 2025-11-17 23:17:21 --> 404 Page Not Found: 1945php/index
ERROR - 2025-11-17 23:17:21 --> 404 Page Not Found: Wso_25php/index
ERROR - 2025-11-17 23:17:22 --> 404 Page Not Found: Css/java.php
ERROR - 2025-11-17 23:17:23 --> 404 Page Not Found: Images/java.php
ERROR - 2025-11-17 23:17:23 --> 404 Page Not Found: Wp_content/f0x.php
ERROR - 2025-11-17 23:17:23 --> 404 Page Not Found: Wp_includes/wp_wrong_datlib.php
ERROR - 2025-11-17 23:17:23 --> 404 Page Not Found: Wp_admin/fw.php
ERROR - 2025-11-17 23:17:24 --> 404 Page Not Found: Bypassphp/index
ERROR - 2025-11-17 23:17:24 --> 404 Page Not Found: Wkwkphp/index
ERROR - 2025-11-17 23:17:24 --> 404 Page Not Found: Meiweiphp/index
ERROR - 2025-11-17 23:17:25 --> 404 Page Not Found: Js/priv8.php
ERROR - 2025-11-17 23:17:25 --> 404 Page Not Found: Images/priv8.php
ERROR - 2025-11-17 23:17:25 --> 404 Page Not Found: Wso25php/index
ERROR - 2025-11-17 23:17:26 --> 404 Page Not Found: Wp_modephp/index
ERROR - 2025-11-17 23:17:26 --> 404 Page Not Found: Wp_logophp/index
ERROR - 2025-11-17 23:17:27 --> 404 Page Not Found: Wp_optionssphp/index
ERROR - 2025-11-17 23:17:27 --> 404 Page Not Found: Wp_blogs/index
ERROR - 2025-11-17 23:17:27 --> 404 Page Not Found: Wp_blogphp/index
ERROR - 2025-11-17 23:17:27 --> 404 Page Not Found: Wp_logphp/index
ERROR - 2025-11-17 23:17:28 --> 404 Page Not Found: Venoph/index
ERROR - 2025-11-17 23:17:28 --> 404 Page Not Found: Vulnphp/index
ERROR - 2025-11-17 23:17:28 --> 404 Page Not Found: V5php/index
ERROR - 2025-11-17 23:17:29 --> 404 Page Not Found: Todphp/index
ERROR - 2025-11-17 23:17:29 --> 404 Page Not Found: Thrphp/index
ERROR - 2025-11-17 23:17:29 --> 404 Page Not Found: Style_jsphp/index
ERROR - 2025-11-17 23:17:29 --> 404 Page Not Found: Syadphp/index
ERROR - 2025-11-17 23:17:30 --> 404 Page Not Found: Smtphecphp/index
ERROR - 2025-11-17 23:17:30 --> 404 Page Not Found: S_onphp/index
ERROR - 2025-11-17 23:17:30 --> 404 Page Not Found: Sshphp/index
ERROR - 2025-11-17 23:17:30 --> 404 Page Not Found: Secphp/index
ERROR - 2025-11-17 23:17:31 --> 404 Page Not Found: Printphp/index
ERROR - 2025-11-17 23:17:31 --> 404 Page Not Found: Repairphp/index
ERROR - 2025-11-17 23:17:31 --> 404 Page Not Found: Rawphp/index
ERROR - 2025-11-17 23:17:31 --> 404 Page Not Found: Pyphp/index
ERROR - 2025-11-17 23:17:31 --> 404 Page Not Found: Q2_php/index
ERROR - 2025-11-17 23:17:32 --> 404 Page Not Found: Pythonphp/index
ERROR - 2025-11-17 23:17:32 --> 404 Page Not Found: Wp_popphp/index
ERROR - 2025-11-17 23:17:32 --> 404 Page Not Found: Postphp/index
ERROR - 2025-11-17 23:17:32 --> 404 Page Not Found: Marjanphp/index
ERROR - 2025-11-17 23:17:32 --> 404 Page Not Found: Onphp/index
ERROR - 2025-11-17 23:17:32 --> 404 Page Not Found: Ophp/index
ERROR - 2025-11-17 23:17:32 --> 404 Page Not Found: Mariphp/index
ERROR - 2025-11-17 23:17:32 --> 404 Page Not Found: Old_indexphp/index
ERROR - 2025-11-17 23:17:33 --> 404 Page Not Found: New_licensephp/index
ERROR - 2025-11-17 23:17:33 --> 404 Page Not Found: Managephp/index
ERROR - 2025-11-17 23:17:33 --> 404 Page Not Found: Mphp/index
ERROR - 2025-11-17 23:17:34 --> 404 Page Not Found: Mygagalphp/index
ERROR - 2025-11-17 23:17:34 --> 404 Page Not Found: Pmemekphp/index
ERROR - 2025-11-17 23:17:34 --> 404 Page Not Found: Dataphp/index
ERROR - 2025-11-17 23:17:34 --> 404 Page Not Found: Devillphp/index
ERROR - 2025-11-17 23:17:35 --> 404 Page Not Found: Diknephp/index
ERROR - 2025-11-17 23:17:35 --> 404 Page Not Found: Col1php/index
ERROR - 2025-11-17 23:17:35 --> 404 Page Not Found: Cylulphp/index
ERROR - 2025-11-17 23:17:35 --> 404 Page Not Found: Cgi_alfaphp/index
ERROR - 2025-11-17 23:17:35 --> 404 Page Not Found: Cokphp/index
ERROR - 2025-11-17 23:17:36 --> 404 Page Not Found: Cgiprophp/index
ERROR - 2025-11-17 23:17:36 --> 404 Page Not Found: Localephp/index
ERROR - 2025-11-17 23:17:36 --> 404 Page Not Found: Wp_enterphp/index
ERROR - 2025-11-17 23:17:36 --> 404 Page Not Found: Caktphp/index
ERROR - 2025-11-17 23:17:37 --> 404 Page Not Found: Cccphp/index
ERROR - 2025-11-17 23:17:37 --> 404 Page Not Found: Celengphp/index
ERROR - 2025-11-17 23:17:37 --> 404 Page Not Found: Bypassingphp/index
ERROR - 2025-11-17 23:17:37 --> 404 Page Not Found: Backd00rshitphp/index
ERROR - 2025-11-17 23:17:37 --> 404 Page Not Found: Lock360php/index
ERROR - 2025-11-17 23:17:37 --> 404 Page Not Found: Lolzphp/index
ERROR - 2025-11-17 23:17:38 --> 404 Page Not Found: Loginphp/index
ERROR - 2025-11-17 23:17:38 --> 404 Page Not Found: Kalokataitusayagatauyaphp/index
ERROR - 2025-11-17 23:17:38 --> 404 Page Not Found: Imagephp/index
ERROR - 2025-11-17 23:17:39 --> 404 Page Not Found: Jsphp/index
ERROR - 2025-11-17 23:17:39 --> 404 Page Not Found: Iniphp/index
ERROR - 2025-11-17 23:17:39 --> 404 Page Not Found: Humanphp/index
ERROR - 2025-11-17 23:17:39 --> 404 Page Not Found: Himphp/index
ERROR - 2025-11-17 23:17:40 --> 404 Page Not Found: Hxhphp/index
ERROR - 2025-11-17 23:17:40 --> 404 Page Not Found: Ggphp/index
ERROR - 2025-11-17 23:17:40 --> 404 Page Not Found: Fkphp7/index
ERROR - 2025-11-17 23:17:41 --> 404 Page Not Found: Fphp/index
ERROR - 2025-11-17 23:17:41 --> 404 Page Not Found: _php/index
ERROR - 2025-11-17 23:17:41 --> 404 Page Not Found: Ms_sitessphp/index
ERROR - 2025-11-17 23:17:41 --> 404 Page Not Found: Akuphp/index
ERROR - 2025-11-17 23:17:41 --> 404 Page Not Found: Orangephp/index
ERROR - 2025-11-17 23:17:42 --> 404 Page Not Found: AkuSayangKamu45php/index
ERROR - 2025-11-17 23:17:42 --> 404 Page Not Found: Benphp/index
ERROR - 2025-11-17 23:17:42 --> 404 Page Not Found: Kjtpoadphp/index
ERROR - 2025-11-17 23:17:42 --> 404 Page Not Found: Tntmarphp/index
ERROR - 2025-11-17 23:17:42 --> 404 Page Not Found: RrPHP56/index
ERROR - 2025-11-17 23:17:43 --> 404 Page Not Found: Sayaphp/index
ERROR - 2025-11-17 23:17:43 --> 404 Page Not Found: Xixiphp/index
ERROR - 2025-11-17 23:17:43 --> 404 Page Not Found: Ipphp/index
ERROR - 2025-11-17 23:17:43 --> 404 Page Not Found: Xl33tphp/index
ERROR - 2025-11-17 23:17:44 --> 404 Page Not Found: Xltavratphp/index
ERROR - 2025-11-17 23:17:44 --> 404 Page Not Found: 12jphp/index
ERROR - 2025-11-17 23:17:44 --> 404 Page Not Found: Danonphp/index
ERROR - 2025-11-17 23:17:44 --> 404 Page Not Found: Xdphp/index
ERROR - 2025-11-17 23:17:45 --> 404 Page Not Found: Yaphp/index
ERROR - 2025-11-17 23:17:45 --> 404 Page Not Found: Zer0php/index
ERROR - 2025-11-17 23:17:45 --> 404 Page Not Found: 63dorphp/index
ERROR - 2025-11-17 23:17:45 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-17 23:17:45 --> 404 Page Not Found: Wp_content/%E5%B9%B3%E4%BB%AE%E5%90%8Ds.php
ERROR - 2025-11-17 23:17:46 --> 404 Page Not Found: Wp_content/priv8.php
ERROR - 2025-11-17 23:17:46 --> 404 Page Not Found: Asuphp/index
ERROR - 2025-11-17 23:17:46 --> 404 Page Not Found: 2php/index
ERROR - 2025-11-17 23:17:46 --> 404 Page Not Found: 000php/index
ERROR - 2025-11-17 23:17:46 --> 404 Page Not Found: Yamatephp/index
ERROR - 2025-11-17 23:17:46 --> 404 Page Not Found: Upphp/index
ERROR - 2025-11-17 23:17:47 --> 404 Page Not Found: L3php/index
ERROR - 2025-11-17 23:17:47 --> 404 Page Not Found: 4php/index
ERROR - 2025-11-17 23:17:47 --> 404 Page Not Found: 8php/index
ERROR - 2025-11-17 23:17:48 --> 404 Page Not Found: Chanphp/index
ERROR - 2025-11-17 23:17:48 --> 404 Page Not Found: Sh3llphp/index
ERROR - 2025-11-17 23:17:49 --> 404 Page Not Found: Domphp/index
ERROR - 2025-11-17 23:17:49 --> 404 Page Not Found: S3cphp/index
ERROR - 2025-11-17 23:17:49 --> 404 Page Not Found: Saphp/index
ERROR - 2025-11-17 23:17:49 --> 404 Page Not Found: Bajinganphp/index
ERROR - 2025-11-17 23:17:49 --> 404 Page Not Found: Pasphtml/index
ERROR - 2025-11-17 23:17:49 --> 404 Page Not Found: Abcphp/index
ERROR - 2025-11-17 23:17:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:17:50 --> 404 Page Not Found: Up1php/index
ERROR - 2025-11-17 23:17:50 --> 404 Page Not Found: 1234php/index
ERROR - 2025-11-17 23:17:50 --> 404 Page Not Found: Inc/config.php
ERROR - 2025-11-17 23:17:51 --> 404 Page Not Found: @php/index
ERROR - 2025-11-17 23:17:52 --> 404 Page Not Found: Mahophp/index
ERROR - 2025-11-17 23:17:52 --> 404 Page Not Found: Shell_finderphp/index
ERROR - 2025-11-17 23:17:52 --> 404 Page Not Found: Titlephp/index
ERROR - 2025-11-17 23:17:52 --> 404 Page Not Found: Cpanelphp/index
ERROR - 2025-11-17 23:17:53 --> 404 Page Not Found: B2php/index
ERROR - 2025-11-17 23:17:53 --> 404 Page Not Found: Dhanushphp/index
ERROR - 2025-11-17 23:17:53 --> 404 Page Not Found: Miniphp5/index
ERROR - 2025-11-17 23:17:53 --> 404 Page Not Found: Lerphp/index
ERROR - 2025-11-17 23:17:53 --> 404 Page Not Found: Defphp/index
ERROR - 2025-11-17 23:17:53 --> 404 Page Not Found: Selphp/index
ERROR - 2025-11-17 23:17:54 --> 404 Page Not Found: Angelphp/index
ERROR - 2025-11-17 23:17:54 --> 404 Page Not Found: Webrootphp/index
ERROR - 2025-11-17 23:17:54 --> 404 Page Not Found: H4ckerphp/index
ERROR - 2025-11-17 23:17:54 --> 404 Page Not Found: Injectionphp/index
ERROR - 2025-11-17 23:17:54 --> 404 Page Not Found: Cyberwarriorphp/index
ERROR - 2025-11-17 23:17:55 --> 404 Page Not Found: Ernebypassphp/index
ERROR - 2025-11-17 23:17:55 --> 404 Page Not Found: Pouyaserverphp/index
ERROR - 2025-11-17 23:17:55 --> 404 Page Not Found: Simattackerphp/index
ERROR - 2025-11-17 23:17:56 --> 404 Page Not Found: K2ll33dphp/index
ERROR - 2025-11-17 23:17:56 --> 404 Page Not Found: B1n4ryphp/index
ERROR - 2025-11-17 23:17:56 --> 404 Page Not Found: 12php/index
ERROR - 2025-11-17 23:17:56 --> 404 Page Not Found: Defaultphp/index
ERROR - 2025-11-17 23:17:56 --> 404 Page Not Found: Blankphp/index
ERROR - 2025-11-17 23:17:56 --> 404 Page Not Found: Wikiindexphp/index
ERROR - 2025-11-17 23:17:56 --> 404 Page Not Found: Alexphp/index
ERROR - 2025-11-17 23:17:56 --> 404 Page Not Found: Wp_0php/index
ERROR - 2025-11-17 23:17:57 --> 404 Page Not Found: Wp_1php/index
ERROR - 2025-11-17 23:17:57 --> 404 Page Not Found: Xindexphp/index
ERROR - 2025-11-17 23:17:57 --> 404 Page Not Found: Wiki_indexphp/index
ERROR - 2025-11-17 23:17:57 --> 404 Page Not Found: Bullephp/index
ERROR - 2025-11-17 23:17:57 --> 404 Page Not Found: Srxphp/index
ERROR - 2025-11-17 23:17:57 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:17:57 --> 404 Page Not Found: Tersembunyiphp/index
ERROR - 2025-11-17 23:17:57 --> 404 Page Not Found: Labphp/index
ERROR - 2025-11-17 23:17:58 --> 404 Page Not Found: Pluginsphp/index
ERROR - 2025-11-17 23:17:58 --> 404 Page Not Found: 1aspx/index
ERROR - 2025-11-17 23:17:58 --> 404 Page Not Found: Shellaspx/index
ERROR - 2025-11-17 23:17:58 --> 404 Page Not Found: Aaspx/index
ERROR - 2025-11-17 23:17:58 --> 404 Page Not Found: Wp_razephp/index
ERROR - 2025-11-17 23:17:58 --> 404 Page Not Found: Wp_initphp/index
ERROR - 2025-11-17 23:17:58 --> 404 Page Not Found: Lydaphp/index
ERROR - 2025-11-17 23:17:59 --> 404 Page Not Found: Gelayphp/index
ERROR - 2025-11-17 23:17:59 --> 404 Page Not Found: Gel4yphp/index
ERROR - 2025-11-17 23:17:59 --> 404 Page Not Found: Contactsphp/index
ERROR - 2025-11-17 23:17:59 --> 404 Page Not Found: Wp_content/a.php
ERROR - 2025-11-17 23:18:00 --> 404 Page Not Found: Images/mini.php
ERROR - 2025-11-17 23:18:00 --> 404 Page Not Found: Imageswp_initphp/index
ERROR - 2025-11-17 23:18:00 --> 404 Page Not Found: Images/upload.php
ERROR - 2025-11-17 23:18:00 --> 404 Page Not Found: Images/gelay.php
ERROR - 2025-11-17 23:18:00 --> 404 Page Not Found: Images/byps.php
ERROR - 2025-11-17 23:18:01 --> 404 Page Not Found: Images/leaf.php
ERROR - 2025-11-17 23:18:01 --> 404 Page Not Found: Images/sym403.php
ERROR - 2025-11-17 23:18:01 --> 404 Page Not Found: W3llstorephp/index
ERROR - 2025-11-17 23:18:01 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 23:18:01 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-17 23:18:02 --> 404 Page Not Found: Mailerphp/index
ERROR - 2025-11-17 23:18:02 --> 404 Page Not Found: Fpebrphp/index
ERROR - 2025-11-17 23:18:02 --> 404 Page Not Found: Codeboy1877xphp/index
ERROR - 2025-11-17 23:18:03 --> 404 Page Not Found: Wp_admin/includes
ERROR - 2025-11-17 23:18:03 --> 404 Page Not Found: Wp_admin/mailer.php
ERROR - 2025-11-17 23:18:03 --> 404 Page Not Found: Wp_includes/mailer.php
ERROR - 2025-11-17 23:18:03 --> 404 Page Not Found: Ymphp/index
ERROR - 2025-11-17 23:18:03 --> 404 Page Not Found: Alfa1php/index
ERROR - 2025-11-17 23:18:03 --> 404 Page Not Found: 159php/index
ERROR - 2025-11-17 23:18:04 --> 404 Page Not Found: Hexorphp/index
ERROR - 2025-11-17 23:18:04 --> 404 Page Not Found: 01php/index
ERROR - 2025-11-17 23:18:04 --> 404 Page Not Found: FoxWSOv1php/index
ERROR - 2025-11-17 23:18:04 --> 404 Page Not Found: FoxWSOv2php/index
ERROR - 2025-11-17 23:18:04 --> 404 Page Not Found: 2indexphp/index
ERROR - 2025-11-17 23:18:05 --> 404 Page Not Found: 5indexphp/index
ERROR - 2025-11-17 23:18:05 --> 404 Page Not Found: 8indexphp/index
ERROR - 2025-11-17 23:18:05 --> 404 Page Not Found: Index3php/index
ERROR - 2025-11-17 23:18:05 --> 404 Page Not Found: Index6php/index
ERROR - 2025-11-17 23:18:06 --> 404 Page Not Found: Expphp/index
ERROR - 2025-11-17 23:18:06 --> 404 Page Not Found: PHpINJphp/index
ERROR - 2025-11-17 23:18:06 --> 404 Page Not Found: Robotphp/index
ERROR - 2025-11-17 23:18:07 --> 404 Page Not Found: Bypsphp/index
ERROR - 2025-11-17 23:18:07 --> 404 Page Not Found: 4php/index
ERROR - 2025-11-17 23:18:07 --> 404 Page Not Found: 86php/index
ERROR - 2025-11-17 23:18:07 --> 404 Page Not Found: Wp_backup_sql_302php/index
ERROR - 2025-11-17 23:18:07 --> 404 Page Not Found: 0x0php/index
ERROR - 2025-11-17 23:18:08 --> 404 Page Not Found: 22xcphp/index
ERROR - 2025-11-17 23:18:08 --> 404 Page Not Found: 32php/index
ERROR - 2025-11-17 23:18:09 --> 404 Page Not Found: Alphp/index
ERROR - 2025-11-17 23:18:10 --> 404 Page Not Found: Alfateslav4php/index
ERROR - 2025-11-17 23:18:10 --> 404 Page Not Found: Anjayphp/index
ERROR - 2025-11-17 23:18:10 --> 404 Page Not Found: Blackphp/index
ERROR - 2025-11-17 23:18:10 --> 404 Page Not Found: Byphp/index
ERROR - 2025-11-17 23:18:11 --> 404 Page Not Found: Docphp/index
ERROR - 2025-11-17 23:18:11 --> 404 Page Not Found: Errorphp/index
ERROR - 2025-11-17 23:18:12 --> 404 Page Not Found: Fwphp/index
ERROR - 2025-11-17 23:18:12 --> 404 Page Not Found: GankphpPhP/index
ERROR - 2025-11-17 23:18:12 --> 404 Page Not Found: Iphp/index
ERROR - 2025-11-17 23:18:13 --> 404 Page Not Found: Initphp/index
ERROR - 2025-11-17 23:18:13 --> 404 Page Not Found: Kkphp/index
ERROR - 2025-11-17 23:18:13 --> 404 Page Not Found: Localphp/index
ERROR - 2025-11-17 23:18:13 --> 404 Page Not Found: Mphp/index
ERROR - 2025-11-17 23:18:14 --> 404 Page Not Found: Mrjnphp/index
ERROR - 2025-11-17 23:18:14 --> 404 Page Not Found: Ohayophp/index
ERROR - 2025-11-17 23:18:15 --> 404 Page Not Found: Priv8php/index
ERROR - 2025-11-17 23:18:15 --> 404 Page Not Found: Shell20211028php/index
ERROR - 2025-11-17 23:18:15 --> 404 Page Not Found: Tphp/index
ERROR - 2025-11-17 23:18:16 --> 404 Page Not Found: Teslaphp/index
ERROR - 2025-11-17 23:18:16 --> 404 Page Not Found: Teslavphp/index
ERROR - 2025-11-17 23:18:16 --> 404 Page Not Found: Tshopphp/index
ERROR - 2025-11-17 23:18:16 --> 404 Page Not Found: Twinphp/index
ERROR - 2025-11-17 23:18:16 --> 404 Page Not Found: Uphp/index
ERROR - 2025-11-17 23:18:16 --> 404 Page Not Found: Uploadphp/index
ERROR - 2025-11-17 23:18:16 --> 404 Page Not Found: Uploaderphp/index
ERROR - 2025-11-17 23:18:17 --> 404 Page Not Found: Usrphp/index
ERROR - 2025-11-17 23:18:17 --> 404 Page Not Found: V3php/index
ERROR - 2025-11-17 23:18:17 --> 404 Page Not Found: Wikindexphp/index
ERROR - 2025-11-17 23:18:17 --> 404 Page Not Found: Wp_adminphp/index
ERROR - 2025-11-17 23:18:18 --> 404 Page Not Found: Wp_bitaphp/index
ERROR - 2025-11-17 23:18:18 --> 404 Page Not Found: Wp_ctacphp/index
ERROR - 2025-11-17 23:18:18 --> 404 Page Not Found: Wp_hmdraphp/index
ERROR - 2025-11-17 23:18:18 --> 404 Page Not Found: Wp_infophp/index
ERROR - 2025-11-17 23:18:18 --> 404 Page Not Found: Wp_mailsphp/index
ERROR - 2025-11-17 23:18:19 --> 404 Page Not Found: Wp_rssphp/index
ERROR - 2025-11-17 23:18:19 --> 404 Page Not Found: Wp_sitephp/index
ERROR - 2025-11-17 23:18:19 --> 404 Page Not Found: Wp_titlephp/index
ERROR - 2025-11-17 23:18:19 --> 404 Page Not Found: Wp_wephp/index
ERROR - 2025-11-17 23:18:19 --> 404 Page Not Found: Wpphp/index
ERROR - 2025-11-17 23:18:19 --> 404 Page Not Found: Wpindexphp/index
ERROR - 2025-11-17 23:18:20 --> 404 Page Not Found: Wso1php/index
ERROR - 2025-11-17 23:18:20 --> 404 Page Not Found: Notfoundphp/index
ERROR - 2025-11-17 23:18:20 --> 404 Page Not Found: Xphp/index
ERROR - 2025-11-17 23:18:20 --> 404 Page Not Found: Xlphp/index
ERROR - 2025-11-17 23:18:20 --> 404 Page Not Found: Xmphp/index
ERROR - 2025-11-17 23:18:21 --> 404 Page Not Found: Zonephp/index
ERROR - 2025-11-17 23:18:21 --> 404 Page Not Found: 12jphp/index
ERROR - 2025-11-17 23:18:21 --> 404 Page Not Found: Auto_seophp/index
ERROR - 2025-11-17 23:18:21 --> 404 Page Not Found: Berandal_owlsquadphp/index
ERROR - 2025-11-17 23:18:21 --> 404 Page Not Found: Bypass403php/index
ERROR - 2025-11-17 23:18:22 --> 404 Page Not Found: DC3%20Security%20Crew%20Shell%20PRiVphp/index
ERROR - 2025-11-17 23:18:22 --> 404 Page Not Found: Fatalphp/index
ERROR - 2025-11-17 23:18:22 --> 404 Page Not Found: Ftpsearchphp/index
ERROR - 2025-11-17 23:18:22 --> 404 Page Not Found: H4ntu%20shell%20%5Bpowered%20by%20tsoi%5Dphp/index
ERROR - 2025-11-17 23:18:23 --> 404 Page Not Found: K2ll33dphp/index
ERROR - 2025-11-17 23:18:23 --> 404 Page Not Found: LifkaSphp/index
ERROR - 2025-11-17 23:18:23 --> 404 Page Not Found: Lolipop_encodedphp/index
ERROR - 2025-11-17 23:18:24 --> 404 Page Not Found: Mysql_toolphp/index
ERROR - 2025-11-17 23:18:24 --> 404 Page Not Found: Nshell_encodedphp/index
ERROR - 2025-11-17 23:18:24 --> 404 Page Not Found: PHpINJ_encodedphp/index
ERROR - 2025-11-17 23:18:24 --> 404 Page Not Found: Pwsphp/index
ERROR - 2025-11-17 23:18:24 --> 404 Page Not Found: Update%20pwsphp/index
ERROR - 2025-11-17 23:18:24 --> 404 Page Not Found: Qsd_php_backdoorphp/index
ERROR - 2025-11-17 23:18:25 --> 404 Page Not Found: Ru24_post_shphp/index
ERROR - 2025-11-17 23:18:25 --> 404 Page Not Found: Update%20ru24_post_shphp/index
ERROR - 2025-11-17 23:18:25 --> 404 Page Not Found: Safe0verphp/index
ERROR - 2025-11-17 23:18:25 --> 404 Page Not Found: Update%20and%20rename%20simple_backdoorphp%20to%20simple_php_backdoorphp/index
ERROR - 2025-11-17 23:18:25 --> 404 Page Not Found: Simple_uploadphp/index
ERROR - 2025-11-17 23:18:26 --> 404 Page Not Found: Symphp/index
ERROR - 2025-11-17 23:18:26 --> 404 Page Not Found: Yphp/index
ERROR - 2025-11-17 23:18:26 --> 404 Page Not Found: Lphp/index
ERROR - 2025-11-17 23:18:26 --> 404 Page Not Found: Mphp/index
ERROR - 2025-11-17 23:18:27 --> 404 Page Not Found: Ephp/index
ERROR - 2025-11-17 23:18:27 --> 404 Page Not Found: Tphp/index
ERROR - 2025-11-17 23:18:27 --> 404 Page Not Found: Fphp/index
ERROR - 2025-11-17 23:18:28 --> 404 Page Not Found: 5php/index
ERROR - 2025-11-17 23:18:28 --> 404 Page Not Found: 00php/index
ERROR - 2025-11-17 23:18:28 --> 404 Page Not Found: Codrsphp/index
ERROR - 2025-11-17 23:18:29 --> 404 Page Not Found: Momphp/index
ERROR - 2025-11-17 23:18:29 --> 404 Page Not Found: Shell2php/index
ERROR - 2025-11-17 23:18:29 --> 404 Page Not Found: Cmd4php/index
ERROR - 2025-11-17 23:18:29 --> 404 Page Not Found: C99shell2php/index
ERROR - 2025-11-17 23:18:30 --> 404 Page Not Found: R57shell2php/index
ERROR - 2025-11-17 23:18:30 --> 404 Page Not Found: R57shell5php/index
ERROR - 2025-11-17 23:18:30 --> 404 Page Not Found: Wso3php/index
ERROR - 2025-11-17 23:18:31 --> 404 Page Not Found: Webadminphp/index
ERROR - 2025-11-17 23:18:31 --> 404 Page Not Found: Webadmin4php/index
ERROR - 2025-11-17 23:18:31 --> 404 Page Not Found: Filemanagerphp/index
ERROR - 2025-11-17 23:18:31 --> 404 Page Not Found: Filemanager3php/index
ERROR - 2025-11-17 23:18:32 --> 404 Page Not Found: Exploit2php/index
ERROR - 2025-11-17 23:18:32 --> 404 Page Not Found: Webshell2php/index
ERROR - 2025-11-17 23:18:32 --> 404 Page Not Found: Mini2php/index
ERROR - 2025-11-17 23:18:33 --> 404 Page Not Found: Adminphp/index
ERROR - 2025-11-17 23:18:34 --> 404 Page Not Found: Admin4php/index
ERROR - 2025-11-17 23:18:34 --> 404 Page Not Found: Priv8shell2php/index
ERROR - 2025-11-17 23:18:34 --> 404 Page Not Found: P0wny2php/index
ERROR - 2025-11-17 23:18:34 --> 404 Page Not Found: P0wny5php/index
ERROR - 2025-11-17 23:18:35 --> 404 Page Not Found: Cmd_5php/index
ERROR - 2025-11-17 23:18:35 --> 404 Page Not Found: Manager3php/index
ERROR - 2025-11-17 23:18:35 --> 404 Page Not Found: Backdoor_shell3php/index
ERROR - 2025-11-17 23:18:36 --> 404 Page Not Found: Simple_shell2php/index
ERROR - 2025-11-17 23:18:36 --> 404 Page Not Found: Phpshell2php/index
ERROR - 2025-11-17 23:18:37 --> 404 Page Not Found: Phpshell4php/index
ERROR - 2025-11-17 23:18:37 --> 404 Page Not Found: Asp_shellaspx/index
ERROR - 2025-11-17 23:18:37 --> 404 Page Not Found: Asp_shell4aspx/index
ERROR - 2025-11-17 23:18:37 --> 404 Page Not Found: Aspxshellaspx/index
ERROR - 2025-11-17 23:18:37 --> 404 Page Not Found: Aspxshell2aspx/index
ERROR - 2025-11-17 23:18:37 --> 404 Page Not Found: Aspxshell4aspx/index
ERROR - 2025-11-17 23:18:38 --> 404 Page Not Found: Backdoorjsp/index
ERROR - 2025-11-17 23:18:38 --> 404 Page Not Found: Exploitjsp/index
ERROR - 2025-11-17 23:18:38 --> 404 Page Not Found: Uploadjsp/index
ERROR - 2025-11-17 23:18:38 --> 404 Page Not Found: Adminjsp/index
ERROR - 2025-11-17 23:18:39 --> 404 Page Not Found: Phpmyadminphp/index
ERROR - 2025-11-17 23:18:39 --> 404 Page Not Found: Phpmyadmin2php/index
ERROR - 2025-11-17 23:18:39 --> 404 Page Not Found: Db_admin2php/index
ERROR - 2025-11-17 23:18:40 --> 404 Page Not Found: Myadmin4php/index
ERROR - 2025-11-17 23:18:40 --> 404 Page Not Found: Controlpanel3php/index
ERROR - 2025-11-17 23:18:40 --> 404 Page Not Found: Controlpanel5php/index
ERROR - 2025-11-17 23:18:40 --> 404 Page Not Found: Webadminphp/index
ERROR - 2025-11-17 23:18:40 --> 404 Page Not Found: Webadmin3php/index
ERROR - 2025-11-17 23:18:41 --> 404 Page Not Found: Cpanelphp/index
ERROR - 2025-11-17 23:18:41 --> 404 Page Not Found: Administratorphp/index
ERROR - 2025-11-17 23:18:41 --> 404 Page Not Found: Administrator5php/index
ERROR - 2025-11-17 23:18:42 --> 404 Page Not Found: Logs5php/index
ERROR - 2025-11-17 23:18:42 --> 404 Page Not Found: Dashboard2php/index
ERROR - 2025-11-17 23:18:42 --> 404 Page Not Found: Dashboard4php/index
ERROR - 2025-11-17 23:18:43 --> 404 Page Not Found: Dashboard5php/index
ERROR - 2025-11-17 23:18:43 --> 404 Page Not Found: Serverphp/index
ERROR - 2025-11-17 23:18:43 --> 404 Page Not Found: Server2php/index
ERROR - 2025-11-17 23:18:43 --> 404 Page Not Found: Server4php/index
ERROR - 2025-11-17 23:18:43 --> 404 Page Not Found: Filesphp/index
ERROR - 2025-11-17 23:18:43 --> 404 Page Not Found: Files2php/index
ERROR - 2025-11-17 23:18:44 --> 404 Page Not Found: Files3php/index
ERROR - 2025-11-17 23:18:44 --> 404 Page Not Found: Passphp/index
ERROR - 2025-11-17 23:18:44 --> 404 Page Not Found: Pass4php/index
ERROR - 2025-11-17 23:18:45 --> 404 Page Not Found: Password5php/index
ERROR - 2025-11-17 23:18:45 --> 404 Page Not Found: Webadmin_6php/index
ERROR - 2025-11-17 23:18:46 --> 404 Page Not Found: Php_backdoor_6php/index
ERROR - 2025-11-17 23:18:46 --> 404 Page Not Found: Mini_6php/index
ERROR - 2025-11-17 23:18:46 --> 404 Page Not Found: Db_6php/index
ERROR - 2025-11-17 23:18:46 --> 404 Page Not Found: Access_6php/index
ERROR - 2025-11-17 23:18:47 --> 404 Page Not Found: Phpinfo_7php/index
ERROR - 2025-11-17 23:18:47 --> 404 Page Not Found: Filemanager_7php/index
ERROR - 2025-11-17 23:18:47 --> 404 Page Not Found: Exploit_7php/index
ERROR - 2025-11-17 23:18:47 --> 404 Page Not Found: Php_backdoor_7php/index
ERROR - 2025-11-17 23:18:48 --> 404 Page Not Found: Db_7php/index
ERROR - 2025-11-17 23:18:48 --> 404 Page Not Found: P0wny_7php/index
ERROR - 2025-11-17 23:18:48 --> 404 Page Not Found: Shell_8php/index
ERROR - 2025-11-17 23:18:48 --> 404 Page Not Found: R57_8php/index
ERROR - 2025-11-17 23:18:48 --> 404 Page Not Found: Upload_8php/index
ERROR - 2025-11-17 23:18:49 --> 404 Page Not Found: Config_8php/index
ERROR - 2025-11-17 23:18:49 --> 404 Page Not Found: Backdoor_8php/index
ERROR - 2025-11-17 23:18:49 --> 404 Page Not Found: Webshell_8php/index
ERROR - 2025-11-17 23:18:49 --> 404 Page Not Found: Db_8php/index
ERROR - 2025-11-17 23:18:49 --> 404 Page Not Found: Priv8_8php/index
ERROR - 2025-11-17 23:18:50 --> 404 Page Not Found: Shell_9php/index
ERROR - 2025-11-17 23:18:50 --> 404 Page Not Found: Wso_9php/index
ERROR - 2025-11-17 23:18:51 --> 404 Page Not Found: Db_9php/index
ERROR - 2025-11-17 23:18:51 --> 404 Page Not Found: Priv8_9php/index
ERROR - 2025-11-17 23:18:51 --> 404 Page Not Found: C99_10php/index
ERROR - 2025-11-17 23:18:51 --> 404 Page Not Found: Upload_10php/index
ERROR - 2025-11-17 23:18:52 --> 404 Page Not Found: Mini_10php/index
ERROR - 2025-11-17 23:18:52 --> 404 Page Not Found: Admin_10php/index
ERROR - 2025-11-17 23:18:52 --> 404 Page Not Found: Shell_access_7php/index
ERROR - 2025-11-17 23:18:53 --> 404 Page Not Found: Simple_shell_7php/index
ERROR - 2025-11-17 23:18:53 --> 404 Page Not Found: Simple_shell_8php/index
ERROR - 2025-11-17 23:18:53 --> 404 Page Not Found: Simple_shell_9php/index
ERROR - 2025-11-17 23:18:53 --> 404 Page Not Found: Phpshell_6php/index
ERROR - 2025-11-17 23:18:54 --> 404 Page Not Found: Phpshell_9php/index
ERROR - 2025-11-17 23:18:54 --> 404 Page Not Found: Asp_shell_9aspx/index
ERROR - 2025-11-17 23:18:54 --> 404 Page Not Found: Aspxshell_8aspx/index
ERROR - 2025-11-17 23:18:55 --> 404 Page Not Found: Webshell_6jsp/index
ERROR - 2025-11-17 23:18:55 --> 404 Page Not Found: Upload_6jsp/index
ERROR - 2025-11-17 23:18:55 --> 404 Page Not Found: Access_6jsp/index
ERROR - 2025-11-17 23:18:55 --> 404 Page Not Found: Phpmyadmin_7php/index
ERROR - 2025-11-17 23:18:56 --> 404 Page Not Found: Phpmyadmin_10php/index
ERROR - 2025-11-17 23:18:56 --> 404 Page Not Found: Db_admin_9php/index
ERROR - 2025-11-17 23:18:56 --> 404 Page Not Found: Db_admin_10php/index
ERROR - 2025-11-17 23:18:56 --> 404 Page Not Found: Myadmin_6php/index
ERROR - 2025-11-17 23:18:56 --> 404 Page Not Found: Myadmin_8php/index
ERROR - 2025-11-17 23:18:57 --> 404 Page Not Found: Myadmin_9php/index
ERROR - 2025-11-17 23:18:57 --> 404 Page Not Found: Myadmin_10php/index
ERROR - 2025-11-17 23:18:57 --> 404 Page Not Found: Controlpanel_6php/index
ERROR - 2025-11-17 23:18:57 --> 404 Page Not Found: Controlpanel_7php/index
ERROR - 2025-11-17 23:18:57 --> 404 Page Not Found: Controlpanel_9php/index
ERROR - 2025-11-17 23:18:58 --> 404 Page Not Found: Webadmin_10php/index
ERROR - 2025-11-17 23:18:58 --> 404 Page Not Found: Administrator_7php/index
ERROR - 2025-11-17 23:18:58 --> 404 Page Not Found: Administrator_9php/index
ERROR - 2025-11-17 23:18:59 --> 404 Page Not Found: Logs_8php/index
ERROR - 2025-11-17 23:18:59 --> 404 Page Not Found: Dashboard_7php/index
ERROR - 2025-11-17 23:18:59 --> 404 Page Not Found: Server_7php/index
ERROR - 2025-11-17 23:19:00 --> 404 Page Not Found: Files_9php/index
ERROR - 2025-11-17 23:19:00 --> 404 Page Not Found: File_9php/index
ERROR - 2025-11-17 23:19:01 --> 404 Page Not Found: Password_6php/index
ERROR - 2025-11-17 23:19:01 --> 404 Page Not Found: Password_9php/index
ERROR - 2025-11-17 23:19:02 --> 404 Page Not Found: Shell_access_11php/index
ERROR - 2025-11-17 23:19:02 --> 404 Page Not Found: Simple_shell_11php/index
ERROR - 2025-11-17 23:19:03 --> 404 Page Not Found: Admin_11jsp/index
ERROR - 2025-11-17 23:19:04 --> 404 Page Not Found: Logs_11php/index
ERROR - 2025-11-17 23:19:04 --> 404 Page Not Found: Pass_11php/index
ERROR - 2025-11-17 23:19:04 --> 404 Page Not Found: Shell_12php/index
ERROR - 2025-11-17 23:19:05 --> 404 Page Not Found: Cmd_14php/index
ERROR - 2025-11-17 23:19:05 --> 404 Page Not Found: C99_14php/index
ERROR - 2025-11-17 23:19:05 --> 404 Page Not Found: R57_13php/index
ERROR - 2025-11-17 23:19:06 --> 404 Page Not Found: Upload_12php/index
ERROR - 2025-11-17 23:19:06 --> 404 Page Not Found: Upload_15php/index
ERROR - 2025-11-17 23:19:06 --> 404 Page Not Found: Webadmin_14php/index
ERROR - 2025-11-17 23:19:06 --> 404 Page Not Found: Phpinfo_13php/index
ERROR - 2025-11-17 23:19:07 --> 404 Page Not Found: Backdoor_12php/index
ERROR - 2025-11-17 23:19:08 --> 404 Page Not Found: Webshell_15php/index
ERROR - 2025-11-17 23:19:08 --> 404 Page Not Found: Php_backdoor_15php/index
ERROR - 2025-11-17 23:19:08 --> 404 Page Not Found: Mini_13php/index
ERROR - 2025-11-17 23:19:09 --> 404 Page Not Found: Db_12php/index
ERROR - 2025-11-17 23:19:09 --> 404 Page Not Found: Admin_13php/index
ERROR - 2025-11-17 23:19:10 --> 404 Page Not Found: Priv8_15php/index
ERROR - 2025-11-17 23:19:10 --> 404 Page Not Found: Wsoshell_12php/index
ERROR - 2025-11-17 23:19:10 --> 404 Page Not Found: Logs_12php/index
ERROR - 2025-11-17 23:19:11 --> 404 Page Not Found: Server_12php/index
ERROR - 2025-11-17 23:19:11 --> 404 Page Not Found: File_14php/index
ERROR - 2025-11-17 23:19:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:19:12 --> 404 Page Not Found: Password_15php/index
ERROR - 2025-11-17 23:19:12 --> 404 Page Not Found: Shell_16php/index
ERROR - 2025-11-17 23:19:12 --> 404 Page Not Found: Wso_16php/index
ERROR - 2025-11-17 23:19:13 --> 404 Page Not Found: Mini_16php/index
ERROR - 2025-11-17 23:19:14 --> 404 Page Not Found: Exploit_16jsp/index
ERROR - 2025-11-17 23:19:14 --> 404 Page Not Found: Upload_16jsp/index
ERROR - 2025-11-17 23:19:14 --> 404 Page Not Found: Access_16jsp/index
ERROR - 2025-11-17 23:19:14 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-17 23:19:15 --> 404 Page Not Found: Wp/wp_content
ERROR - 2025-11-17 23:19:15 --> 404 Page Not Found: Blog/wp_content
ERROR - 2025-11-17 23:19:15 --> 404 Page Not Found: Test/wp_content
ERROR - 2025-11-17 23:19:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:19:31 --> 404 Page Not Found: Admin/kcfinder
ERROR - 2025-11-17 23:19:31 --> 404 Page Not Found: Js/kcfinder
ERROR - 2025-11-17 23:19:31 --> 404 Page Not Found: Assets/admin
ERROR - 2025-11-17 23:19:31 --> 404 Page Not Found: Kcfinder/upload.php
ERROR - 2025-11-17 23:19:31 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 23:19:31 --> 404 Page Not Found: Admin/assets
ERROR - 2025-11-17 23:19:31 --> 404 Page Not Found: Ckeditor/plugins
ERROR - 2025-11-17 23:19:32 --> 404 Page Not Found: Filemanager/dialog.php
ERROR - 2025-11-17 23:19:32 --> 404 Page Not Found: Assets/administrator
ERROR - 2025-11-17 23:19:32 --> 404 Page Not Found: Assets/admin
ERROR - 2025-11-17 23:19:32 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-11-17 23:19:32 --> 404 Page Not Found: Assets/filemanager
ERROR - 2025-11-17 23:19:32 --> 404 Page Not Found: Admin/tinymce
ERROR - 2025-11-17 23:19:32 --> 404 Page Not Found: Filemanager/dialog.php
ERROR - 2025-11-17 23:19:32 --> 404 Page Not Found: Admin/filemanager
ERROR - 2025-11-17 23:19:33 --> 404 Page Not Found: Media/upload
ERROR - 2025-11-17 23:19:33 --> 404 Page Not Found: Plugins/filemanager
ERROR - 2025-11-17 23:19:33 --> 404 Page Not Found: Plugins/tinymce
ERROR - 2025-11-17 23:19:33 --> 404 Page Not Found: Media/upload
ERROR - 2025-11-17 23:19:33 --> 404 Page Not Found: Filemanager/filemanager
ERROR - 2025-11-17 23:19:33 --> 404 Page Not Found: Admin/filemanager
ERROR - 2025-11-17 23:19:33 --> 404 Page Not Found: Admin/javascripts
ERROR - 2025-11-17 23:19:33 --> 404 Page Not Found: Admin/javascripts
ERROR - 2025-11-17 23:19:33 --> 404 Page Not Found: Admin/assets
ERROR - 2025-11-17 23:19:34 --> 404 Page Not Found: Admin/assets
ERROR - 2025-11-17 23:19:34 --> 404 Page Not Found: Admin/js
ERROR - 2025-11-17 23:19:34 --> 404 Page Not Found: Admin/js
ERROR - 2025-11-17 23:19:34 --> 404 Page Not Found: Admin/scripts
ERROR - 2025-11-17 23:19:34 --> 404 Page Not Found: Admin/scripts
ERROR - 2025-11-17 23:19:34 --> 404 Page Not Found: Js/tinymce
ERROR - 2025-11-17 23:19:34 --> 404 Page Not Found: Js/tinymce
ERROR - 2025-11-17 23:19:34 --> 404 Page Not Found: Js/tinymce
ERROR - 2025-11-17 23:19:35 --> 404 Page Not Found: Js/tinymce
ERROR - 2025-11-17 23:19:35 --> 404 Page Not Found: Js/filemanager
ERROR - 2025-11-17 23:19:35 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-11-17 23:19:35 --> 404 Page Not Found: Assets/filemanager
ERROR - 2025-11-17 23:19:35 --> 404 Page Not Found: Media/assets
ERROR - 2025-11-17 23:19:35 --> 404 Page Not Found: Assets/filemanager
ERROR - 2025-11-17 23:19:35 --> 404 Page Not Found: Api/vendor
ERROR - 2025-11-17 23:19:35 --> 404 Page Not Found: Vendor/filemanager
ERROR - 2025-11-17 23:19:36 --> 404 Page Not Found: Contents/filemanager
ERROR - 2025-11-17 23:19:36 --> 404 Page Not Found: Js/filemanager
ERROR - 2025-11-17 23:19:36 --> 404 Page Not Found: Tinymce/js
ERROR - 2025-11-17 23:19:36 --> 404 Page Not Found: Tinymce/js
ERROR - 2025-11-17 23:19:36 --> 404 Page Not Found: Tinymce/js
ERROR - 2025-11-17 23:19:36 --> 404 Page Not Found: Tinymce/js
ERROR - 2025-11-17 23:19:36 --> 404 Page Not Found: Tinymce/filemanager
ERROR - 2025-11-17 23:19:37 --> 404 Page Not Found: Tinymce/filemanager
ERROR - 2025-11-17 23:19:37 --> 404 Page Not Found: Assets/filemanager
ERROR - 2025-11-17 23:19:37 --> 404 Page Not Found: Assets/backend
ERROR - 2025-11-17 23:19:37 --> 404 Page Not Found: Assets/backend
ERROR - 2025-11-17 23:19:37 --> 404 Page Not Found: Assets/tinymce
ERROR - 2025-11-17 23:19:37 --> 404 Page Not Found: Assets/tinymce
ERROR - 2025-11-17 23:19:37 --> 404 Page Not Found: Assets/plugins
ERROR - 2025-11-17 23:19:37 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 23:19:37 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 23:19:38 --> 404 Page Not Found: Assets/javascripts
ERROR - 2025-11-17 23:19:38 --> 404 Page Not Found: Assets/javascripts
ERROR - 2025-11-17 23:19:38 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 23:19:38 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 23:19:38 --> 404 Page Not Found: Assets/javascripts
ERROR - 2025-11-17 23:19:38 --> 404 Page Not Found: Assets/javascripts
ERROR - 2025-11-17 23:19:38 --> 404 Page Not Found: Www/filemanager
ERROR - 2025-11-17 23:19:38 --> 404 Page Not Found: Www/filemanager
ERROR - 2025-11-17 23:19:38 --> 404 Page Not Found: Scripts/filemanager
ERROR - 2025-11-17 23:19:39 --> 404 Page Not Found: Scripts/filemanager
ERROR - 2025-11-17 23:19:39 --> 404 Page Not Found: Scripts/tinymce
ERROR - 2025-11-17 23:19:39 --> 404 Page Not Found: Scripts/tinymce
ERROR - 2025-11-17 23:19:39 --> 404 Page Not Found: Scripts/plugins
ERROR - 2025-11-17 23:19:39 --> 404 Page Not Found: Scripts/plugins
ERROR - 2025-11-17 23:19:39 --> 404 Page Not Found: Scripts/plugins
ERROR - 2025-11-17 23:19:39 --> 404 Page Not Found: Scripts/plugins
ERROR - 2025-11-17 23:19:39 --> 404 Page Not Found: Public/scripts
ERROR - 2025-11-17 23:19:39 --> 404 Page Not Found: Public/scripts
ERROR - 2025-11-17 23:19:40 --> 404 Page Not Found: Public/javascripts
ERROR - 2025-11-17 23:19:40 --> 404 Page Not Found: Public/javascripts
ERROR - 2025-11-17 23:19:40 --> 404 Page Not Found: Public/js
ERROR - 2025-11-17 23:19:40 --> 404 Page Not Found: Public/js
ERROR - 2025-11-17 23:19:40 --> 404 Page Not Found: Public/filemanager
ERROR - 2025-11-17 23:19:40 --> 404 Page Not Found: Public/filemanager
ERROR - 2025-11-17 23:19:40 --> 404 Page Not Found: Public/js
ERROR - 2025-11-17 23:19:40 --> 404 Page Not Found: Public/js
ERROR - 2025-11-17 23:19:41 --> 404 Page Not Found: Public/javascripts
ERROR - 2025-11-17 23:19:41 --> 404 Page Not Found: Public/javascripts
ERROR - 2025-11-17 23:19:41 --> 404 Page Not Found: Public/assets
ERROR - 2025-11-17 23:19:41 --> 404 Page Not Found: Public/assets
ERROR - 2025-11-17 23:19:41 --> 404 Page Not Found: Public/tinymce
ERROR - 2025-11-17 23:19:41 --> 404 Page Not Found: Public/tinymce
ERROR - 2025-11-17 23:19:41 --> 404 Page Not Found: Assets/file_manager
ERROR - 2025-11-17 23:19:41 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 23:19:41 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 23:19:42 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 23:19:42 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-17 23:19:42 --> 404 Page Not Found: File_manager/dialog.php
ERROR - 2025-11-17 23:19:42 --> 404 Page Not Found: Assets/file_manager
ERROR - 2025-11-17 23:19:42 --> 404 Page Not Found: Assets/tinymce
ERROR - 2025-11-17 23:19:42 --> 404 Page Not Found: Assets/tinymce
ERROR - 2025-11-17 23:19:42 --> 404 Page Not Found: System/plugin
ERROR - 2025-11-17 23:19:42 --> 404 Page Not Found: System/filemanager
ERROR - 2025-11-17 23:19:42 --> 404 Page Not Found: System/js
ERROR - 2025-11-17 23:19:43 --> 404 Page Not Found: System/js
ERROR - 2025-11-17 23:19:43 --> 404 Page Not Found: System/js
ERROR - 2025-11-17 23:19:43 --> 404 Page Not Found: System/js
ERROR - 2025-11-17 23:19:43 --> 404 Page Not Found: System/js
ERROR - 2025-11-17 23:19:43 --> 404 Page Not Found: System/js
ERROR - 2025-11-17 23:19:43 --> 404 Page Not Found: Fmanager/filemanager
ERROR - 2025-11-17 23:19:43 --> 404 Page Not Found: Fmanager/filemanager
ERROR - 2025-11-17 23:19:43 --> 404 Page Not Found: Storage/scripts
ERROR - 2025-11-17 23:19:43 --> 404 Page Not Found: Storage/scripts
ERROR - 2025-11-17 23:19:44 --> 404 Page Not Found: Storage/javascripts
ERROR - 2025-11-17 23:19:44 --> 404 Page Not Found: Storage/javascripts
ERROR - 2025-11-17 23:19:44 --> 404 Page Not Found: Storage/js
ERROR - 2025-11-17 23:19:44 --> 404 Page Not Found: Storage/js
ERROR - 2025-11-17 23:19:44 --> 404 Page Not Found: Storage/filemanager
ERROR - 2025-11-17 23:19:44 --> 404 Page Not Found: Storage/filemanager
ERROR - 2025-11-17 23:19:44 --> 404 Page Not Found: Storage/js
ERROR - 2025-11-17 23:19:44 --> 404 Page Not Found: Storage/js
ERROR - 2025-11-17 23:19:45 --> 404 Page Not Found: Storage/javascripts
ERROR - 2025-11-17 23:19:46 --> 404 Page Not Found: Storage/javascripts
ERROR - 2025-11-17 23:19:46 --> 404 Page Not Found: Storage/assets
ERROR - 2025-11-17 23:19:46 --> 404 Page Not Found: Storage/assets
ERROR - 2025-11-17 23:19:46 --> 404 Page Not Found: Storage/tinymce
ERROR - 2025-11-17 23:19:46 --> 404 Page Not Found: Storage/tinymce
ERROR - 2025-11-17 23:19:46 --> 404 Page Not Found: Vendor/scripts
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/scripts
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/javascripts
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/javascripts
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/js
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/js
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/filemanager
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/js
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/js
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/javascripts
ERROR - 2025-11-17 23:19:47 --> 404 Page Not Found: Vendor/javascripts
ERROR - 2025-11-17 23:19:48 --> 404 Page Not Found: Vendor/assets
ERROR - 2025-11-17 23:19:48 --> 404 Page Not Found: Vendor/assets
ERROR - 2025-11-17 23:19:48 --> 404 Page Not Found: Vendor/tinymce
ERROR - 2025-11-17 23:19:48 --> 404 Page Not Found: Vendor/tinymce
ERROR - 2025-11-17 23:19:48 --> 404 Page Not Found: Adm/scripts
ERROR - 2025-11-17 23:19:48 --> 404 Page Not Found: Adm/scripts
ERROR - 2025-11-17 23:19:48 --> 404 Page Not Found: Adm/javascripts
ERROR - 2025-11-17 23:19:48 --> 404 Page Not Found: Adm/javascripts
ERROR - 2025-11-17 23:19:48 --> 404 Page Not Found: Adm/js
ERROR - 2025-11-17 23:19:49 --> 404 Page Not Found: Adm/js
ERROR - 2025-11-17 23:19:49 --> 404 Page Not Found: Adm/filemanager
ERROR - 2025-11-17 23:19:49 --> 404 Page Not Found: Adm/filemanager
ERROR - 2025-11-17 23:19:49 --> 404 Page Not Found: Adm/js
ERROR - 2025-11-17 23:19:49 --> 404 Page Not Found: Adm/js
ERROR - 2025-11-17 23:19:49 --> 404 Page Not Found: Adm/javascripts
ERROR - 2025-11-17 23:19:49 --> 404 Page Not Found: Adm/javascripts
ERROR - 2025-11-17 23:19:49 --> 404 Page Not Found: Adm/assets
ERROR - 2025-11-17 23:19:49 --> 404 Page Not Found: Adm/assets
ERROR - 2025-11-17 23:19:50 --> 404 Page Not Found: Adm/tinymce
ERROR - 2025-11-17 23:19:50 --> 404 Page Not Found: Adm/tinymce
ERROR - 2025-11-17 23:19:50 --> 404 Page Not Found: Administrator/scripts
ERROR - 2025-11-17 23:19:50 --> 404 Page Not Found: Administrator/scripts
ERROR - 2025-11-17 23:19:50 --> 404 Page Not Found: Administrator/javascripts
ERROR - 2025-11-17 23:19:50 --> 404 Page Not Found: Administrator/javascripts
ERROR - 2025-11-17 23:19:50 --> 404 Page Not Found: Administrator/js
ERROR - 2025-11-17 23:19:50 --> 404 Page Not Found: Administrator/js
ERROR - 2025-11-17 23:19:50 --> 404 Page Not Found: Administrator/filemanager
ERROR - 2025-11-17 23:19:51 --> 404 Page Not Found: Administrator/filemanager
ERROR - 2025-11-17 23:19:51 --> 404 Page Not Found: Administrator/js
ERROR - 2025-11-17 23:19:51 --> 404 Page Not Found: Administrator/js
ERROR - 2025-11-17 23:19:51 --> 404 Page Not Found: Administrator/javascripts
ERROR - 2025-11-17 23:19:51 --> 404 Page Not Found: Administrator/javascripts
ERROR - 2025-11-17 23:19:51 --> 404 Page Not Found: Administrator/assets
ERROR - 2025-11-17 23:19:51 --> 404 Page Not Found: Administrator/assets
ERROR - 2025-11-17 23:19:51 --> 404 Page Not Found: Administrator/tinymce
ERROR - 2025-11-17 23:19:51 --> 404 Page Not Found: Administrator/tinymce
ERROR - 2025-11-17 23:19:52 --> 404 Page Not Found: Lib/scripts
ERROR - 2025-11-17 23:19:52 --> 404 Page Not Found: Lib/scripts
ERROR - 2025-11-17 23:19:52 --> 404 Page Not Found: Lib/javascripts
ERROR - 2025-11-17 23:19:52 --> 404 Page Not Found: Lib/javascripts
ERROR - 2025-11-17 23:19:52 --> 404 Page Not Found: Lib/js
ERROR - 2025-11-17 23:19:52 --> 404 Page Not Found: Lib/js
ERROR - 2025-11-17 23:19:52 --> 404 Page Not Found: Lib/filemanager
ERROR - 2025-11-17 23:19:52 --> 404 Page Not Found: Lib/filemanager
ERROR - 2025-11-17 23:19:52 --> 404 Page Not Found: Lib/js
ERROR - 2025-11-17 23:19:53 --> 404 Page Not Found: Lib/js
ERROR - 2025-11-17 23:19:53 --> 404 Page Not Found: Lib/javascripts
ERROR - 2025-11-17 23:19:53 --> 404 Page Not Found: Lib/javascripts
ERROR - 2025-11-17 23:19:53 --> 404 Page Not Found: Lib/assets
ERROR - 2025-11-17 23:19:53 --> 404 Page Not Found: Lib/assets
ERROR - 2025-11-17 23:19:53 --> 404 Page Not Found: Lib/tinymce
ERROR - 2025-11-17 23:19:53 --> 404 Page Not Found: Lib/tinymce
ERROR - 2025-11-17 23:19:53 --> 404 Page Not Found: Site/scripts
ERROR - 2025-11-17 23:19:53 --> 404 Page Not Found: Site/scripts
ERROR - 2025-11-17 23:19:54 --> 404 Page Not Found: Site/javascripts
ERROR - 2025-11-17 23:19:54 --> 404 Page Not Found: Site/javascripts
ERROR - 2025-11-17 23:19:54 --> 404 Page Not Found: Site/js
ERROR - 2025-11-17 23:19:54 --> 404 Page Not Found: Site/js
ERROR - 2025-11-17 23:19:54 --> 404 Page Not Found: Site/filemanager
ERROR - 2025-11-17 23:19:54 --> 404 Page Not Found: Site/filemanager
ERROR - 2025-11-17 23:19:54 --> 404 Page Not Found: Site/js
ERROR - 2025-11-17 23:19:54 --> 404 Page Not Found: Site/js
ERROR - 2025-11-17 23:19:54 --> 404 Page Not Found: Site/javascripts
ERROR - 2025-11-17 23:19:55 --> 404 Page Not Found: Site/javascripts
ERROR - 2025-11-17 23:19:55 --> 404 Page Not Found: Site/assets
ERROR - 2025-11-17 23:19:55 --> 404 Page Not Found: Site/assets
ERROR - 2025-11-17 23:19:55 --> 404 Page Not Found: Site/tinymce
ERROR - 2025-11-17 23:19:55 --> 404 Page Not Found: Site/tinymce
ERROR - 2025-11-17 23:19:55 --> 404 Page Not Found: Web/scripts
ERROR - 2025-11-17 23:19:55 --> 404 Page Not Found: Web/scripts
ERROR - 2025-11-17 23:19:55 --> 404 Page Not Found: Web/javascripts
ERROR - 2025-11-17 23:19:55 --> 404 Page Not Found: Web/javascripts
ERROR - 2025-11-17 23:19:56 --> 404 Page Not Found: Web/js
ERROR - 2025-11-17 23:19:56 --> 404 Page Not Found: Web/js
ERROR - 2025-11-17 23:19:56 --> 404 Page Not Found: Web/filemanager
ERROR - 2025-11-17 23:19:56 --> 404 Page Not Found: Web/filemanager
ERROR - 2025-11-17 23:19:56 --> 404 Page Not Found: Web/js
ERROR - 2025-11-17 23:19:56 --> 404 Page Not Found: Web/js
ERROR - 2025-11-17 23:19:56 --> 404 Page Not Found: Web/javascripts
ERROR - 2025-11-17 23:19:56 --> 404 Page Not Found: Web/javascripts
ERROR - 2025-11-17 23:19:57 --> 404 Page Not Found: Web/assets
ERROR - 2025-11-17 23:19:57 --> 404 Page Not Found: Web/assets
ERROR - 2025-11-17 23:19:57 --> 404 Page Not Found: Web/tinymce
ERROR - 2025-11-17 23:19:57 --> 404 Page Not Found: Web/tinymce
ERROR - 2025-11-17 23:19:57 --> 404 Page Not Found: Webroot/scripts
ERROR - 2025-11-17 23:19:57 --> 404 Page Not Found: Webroot/scripts
ERROR - 2025-11-17 23:19:57 --> 404 Page Not Found: Webroot/javascripts
ERROR - 2025-11-17 23:19:58 --> 404 Page Not Found: Webroot/javascripts
ERROR - 2025-11-17 23:19:58 --> 404 Page Not Found: Webroot/js
ERROR - 2025-11-17 23:19:58 --> 404 Page Not Found: Webroot/js
ERROR - 2025-11-17 23:19:58 --> 404 Page Not Found: Webroot/filemanager
ERROR - 2025-11-17 23:19:58 --> 404 Page Not Found: Webroot/filemanager
ERROR - 2025-11-17 23:19:58 --> 404 Page Not Found: Webroot/js
ERROR - 2025-11-17 23:19:58 --> Severity: Warning --> Undefined array key "nama_foto" /var/www/html/application/controllers/Main.php 173
ERROR - 2025-11-17 23:19:58 --> Severity: Warning --> Undefined array key "isi_foto" /var/www/html/application/controllers/Main.php 174
ERROR - 2025-11-17 23:19:58 --> Severity: Warning --> Undefined array key "url_image" /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 23:19:58 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 23:19:59 --> 404 Page Not Found: Webroot/js
ERROR - 2025-11-17 23:19:59 --> Severity: Warning --> Undefined array key "tanggal_posting" /var/www/html/application/views/foto_tunggal.php 123
ERROR - 2025-11-17 23:19:59 --> Severity: Warning --> Undefined array key -1 /var/www/html/application/helpers/tgl_indo_helper.php 18
ERROR - 2025-11-17 23:19:59 --> Severity: Warning --> Undefined array key "hits" /var/www/html/application/views/foto_tunggal.php 140
ERROR - 2025-11-17 23:19:59 --> 404 Page Not Found: Webroot/javascripts
ERROR - 2025-11-17 23:19:59 --> 404 Page Not Found: Webroot/javascripts
ERROR - 2025-11-17 23:19:59 --> 404 Page Not Found: Webroot/assets
ERROR - 2025-11-17 23:19:59 --> 404 Page Not Found: Webroot/assets
ERROR - 2025-11-17 23:19:59 --> 404 Page Not Found: Webroot/tinymce
ERROR - 2025-11-17 23:19:59 --> 404 Page Not Found: Webroot/tinymce
ERROR - 2025-11-17 23:20:00 --> 404 Page Not Found: Www/scripts
ERROR - 2025-11-17 23:20:00 --> 404 Page Not Found: Www/scripts
ERROR - 2025-11-17 23:20:00 --> 404 Page Not Found: Www/javascripts
ERROR - 2025-11-17 23:20:00 --> 404 Page Not Found: Www/javascripts
ERROR - 2025-11-17 23:20:00 --> 404 Page Not Found: Www/js
ERROR - 2025-11-17 23:20:00 --> 404 Page Not Found: Www/js
ERROR - 2025-11-17 23:20:00 --> 404 Page Not Found: Www/js
ERROR - 2025-11-17 23:20:00 --> 404 Page Not Found: Www/js
ERROR - 2025-11-17 23:20:01 --> 404 Page Not Found: Www/javascripts
ERROR - 2025-11-17 23:20:01 --> 404 Page Not Found: Www/javascripts
ERROR - 2025-11-17 23:20:01 --> 404 Page Not Found: Www/assets
ERROR - 2025-11-17 23:20:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:20:01 --> 404 Page Not Found: Www/assets
ERROR - 2025-11-17 23:20:01 --> 404 Page Not Found: Www/tinymce
ERROR - 2025-11-17 23:20:01 --> 404 Page Not Found: Www/tinymce
ERROR - 2025-11-17 23:20:02 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-17 23:20:02 --> 404 Page Not Found: Wp/wp_admin
ERROR - 2025-11-17 23:20:02 --> 404 Page Not Found: Web/wp_admin
ERROR - 2025-11-17 23:20:02 --> 404 Page Not Found: Web/wp
ERROR - 2025-11-17 23:20:03 --> 404 Page Not Found: Web/wordpress
ERROR - 2025-11-17 23:20:03 --> 404 Page Not Found: Public/wp_admin
ERROR - 2025-11-17 23:20:03 --> 404 Page Not Found: Public/wp
ERROR - 2025-11-17 23:20:03 --> 404 Page Not Found: Public/wordpress
ERROR - 2025-11-17 23:20:03 --> 404 Page Not Found: Wp_admin/wp_admin_install.php
ERROR - 2025-11-17 23:20:03 --> 404 Page Not Found: Wp/wp_admin_install.php
ERROR - 2025-11-17 23:20:03 --> 404 Page Not Found: Wordpress/wp_admin_install.php
ERROR - 2025-11-17 23:20:03 --> 404 Page Not Found: Wp_admin_installphp/index
ERROR - 2025-11-17 23:20:03 --> 404 Page Not Found: Users/wp_admin
ERROR - 2025-11-17 23:20:04 --> 404 Page Not Found: Users/wordpress
ERROR - 2025-11-17 23:20:04 --> 404 Page Not Found: Users/wp
ERROR - 2025-11-17 23:20:04 --> 404 Page Not Found: Data/wp_admin
ERROR - 2025-11-17 23:20:04 --> 404 Page Not Found: Data/wp
ERROR - 2025-11-17 23:20:04 --> 404 Page Not Found: Data/wordpress
ERROR - 2025-11-17 23:20:04 --> 404 Page Not Found: Assets/wp_admin
ERROR - 2025-11-17 23:20:04 --> 404 Page Not Found: Assets/wp
ERROR - 2025-11-17 23:20:05 --> 404 Page Not Found: Assets/wordpress
ERROR - 2025-11-17 23:20:05 --> 404 Page Not Found: Asset/wp_admin
ERROR - 2025-11-17 23:20:05 --> 404 Page Not Found: Asset/wp
ERROR - 2025-11-17 23:20:05 --> 404 Page Not Found: Asset/wordpress
ERROR - 2025-11-17 23:20:05 --> 404 Page Not Found: Wp/install.php
ERROR - 2025-11-17 23:20:05 --> 404 Page Not Found: Cms/wp_admin
ERROR - 2025-11-17 23:20:05 --> 404 Page Not Found: Cms/wp
ERROR - 2025-11-17 23:20:05 --> 404 Page Not Found: Cms/wordpress
ERROR - 2025-11-17 23:20:05 --> 404 Page Not Found: Cms/wordpress
ERROR - 2025-11-17 23:20:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:22:17 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 23:22:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:22:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:22:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:22:52 --> 404 Page Not Found: Uploads/2022
ERROR - 2025-11-17 23:22:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:23:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:23:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:24:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:24:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:26:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:27:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:27:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:28:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:28:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:28:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:28:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:28:26 --> 404 Page Not Found: Api/ico
ERROR - 2025-11-17 23:30:12 --> Invalid propinsi data at index: status
ERROR - 2025-11-17 23:30:12 --> Invalid propinsi data at index: message
ERROR - 2025-11-17 23:30:12 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-17 23:30:12 --> Invalid propinsi data at index: data
ERROR - 2025-11-17 23:30:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:31:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:31:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:33:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:34:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:37:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:37:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:38:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:38:03 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-17 23:38:03 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-17 23:39:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 23:39:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:39:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:40:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:41:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:42:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:42:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:42:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:42:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:42:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:42:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:42:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:44:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:45:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:46:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:47:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:48:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:48:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:49:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:49:58 --> 404 Page Not Found: _/index
ERROR - 2025-11-17 23:50:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:50:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:52:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:54:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:55:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:55:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:55:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:55:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:55:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-17 23:56:23 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-17 23:57:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-17 23:57:52 --> 404 Page Not Found: View/index
