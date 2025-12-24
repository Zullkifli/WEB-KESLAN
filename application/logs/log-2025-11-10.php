<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-11-10 00:00:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 00:00:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 00:00:26 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 00:00:26 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 00:00:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 00:00:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 00:00:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:01:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:01:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:02:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:03:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:03:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:05:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:05:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:06:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:07:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:07:22 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 00:07:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:08:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:09:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:10:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:10:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:10:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:10:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:10:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:10:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:11:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:11:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:12:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:12:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:12:55 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 00:12:56 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 00:12:56 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 00:13:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:14:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:14:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:15:52 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 00:15:53 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 00:15:53 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 00:16:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:16:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:16:51 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 00:17:02 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 00:17:03 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 00:17:03 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 00:17:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:17:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:18:02 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 00:18:02 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 00:18:02 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 00:18:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:19:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:19:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 00:19:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 00:19:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:20:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:20:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:20:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:22:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:23:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:23:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:24:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:24:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:26:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:26:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:27:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:28:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:28:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:30:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:31:27 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 00:31:27 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 00:31:27 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 00:31:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:33:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:34:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:34:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:34:51 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 00:35:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 00:35:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:35:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 00:35:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:35:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:35:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:36:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:37:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:37:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:38:13 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 00:38:14 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 00:38:14 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 00:38:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:39:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:39:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:40:21 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 00:40:21 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 00:40:21 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 00:40:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:40:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:41:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:41:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:41:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:43:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:43:10 --> 404 Page Not Found: _/index
ERROR - 2025-11-10 00:44:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:44:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:44:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:45:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:46:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:46:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:47:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:47:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:47:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:48:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:49:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:50:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:50:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:51:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:51:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:51:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:51:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:52:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:52:14 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 00:52:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:52:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 00:53:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:54:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:56:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:57:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:58:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 00:59:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:00:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:00:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:02:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:03:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:03:41 --> 404 Page Not Found: Css/classy_nav.css.map
ERROR - 2025-11-10 01:03:42 --> 404 Page Not Found: Css/bootstrap.min.css.map
ERROR - 2025-11-10 01:04:06 --> 404 Page Not Found: View_artikel/3600
ERROR - 2025-11-10 01:04:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:05:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:06:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:06:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:07:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:08:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:08:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:09:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:10:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:10:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:10:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:11:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:12:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:12:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:13:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:14:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:15:08 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 01:15:09 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 01:15:09 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 01:15:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:16:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:16:57 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 01:16:57 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 01:16:57 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 01:16:57 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 01:17:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:17:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:17:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:17:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:17:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:18:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:19:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:19:21 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 01:19:21 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 01:19:21 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 01:19:27 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 01:19:27 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 01:19:28 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 01:19:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:20:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:21:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:21:11 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 01:21:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:22:19 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 01:22:20 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 01:22:20 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 01:23:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:23:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:23:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:24:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:24:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:24:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:25:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:25:53 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 01:25:54 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 01:25:54 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 01:26:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:27:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:29:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:29:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:30:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:31:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:31:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:31:43 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 01:31:44 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 01:31:44 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 01:32:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:32:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:33:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:33:36 --> 404 Page Not Found: View_artikel/3511
ERROR - 2025-11-10 01:34:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:35:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:36:20 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 01:36:21 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 01:36:21 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 01:36:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 01:36:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:37:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:38:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:40:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:40:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:40:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:40:57 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 01:41:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:41:51 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 01:41:52 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 01:41:52 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 01:42:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:43:13 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 01:43:13 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 01:43:13 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 01:43:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:44:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:44:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:45:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:46:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:47:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:48:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:49:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:50:15 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 01:50:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:52:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:52:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 01:52:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:53:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:53:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:54:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:55:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:55:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:56:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:57:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:58:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 01:59:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:00:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:01:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:02:12 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 02:02:13 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 02:02:13 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 02:02:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:04:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:05:02 --> 404 Page Not Found: Lakip_files/Revisi%2520RAP%2520Yankes%25202022_2024.pdf
ERROR - 2025-11-10 02:05:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:05:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:06:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:06:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:06:13 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 02:06:13 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 02:06:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:07:17 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 02:07:17 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 02:07:17 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 02:07:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:08:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 02:08:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:08:55 --> 404 Page Not Found: Lakip_files/Revisi%2520RAP%2520Yankes%25202022_2024.pdf
ERROR - 2025-11-10 02:09:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:10:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:10:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:11:36 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 02:11:37 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 02:11:37 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 02:11:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:12:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:13:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 02:14:25 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 02:14:37 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 02:14:37 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 02:14:37 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 02:14:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:15:42 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 02:15:42 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 02:15:42 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 02:16:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:17:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:17:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:18:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:18:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:18:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:18:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:19:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:20:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:21:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:22:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:23:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:24:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:24:13 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 02:24:38 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 02:24:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 02:24:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 02:24:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 02:24:49 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 02:24:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:24:51 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 02:24:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:24:52 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 02:24:56 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 02:25:04 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 02:25:25 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 02:25:29 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 02:25:34 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 02:25:45 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 02:25:52 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 02:25:56 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 02:25:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:26:00 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 02:26:02 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 02:26:02 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 02:26:07 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 02:26:09 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 02:26:13 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 02:26:16 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 02:26:17 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 02:26:19 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 02:26:21 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 02:26:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 02:26:24 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 02:26:27 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 02:26:33 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 02:26:35 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 02:26:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:26:37 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 02:26:39 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 02:26:41 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 02:26:51 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 02:26:51 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 02:26:51 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 02:26:51 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 02:27:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:28:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:29:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:29:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 02:30:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:31:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:32:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:33:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:34:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:35:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:36:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:36:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:37:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:39:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:40:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 02:40:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:41:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:42:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:43:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:43:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:44:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 02:44:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:44:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:45:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:46:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:47:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:47:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:48:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:49:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:50:07 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 02:50:08 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 02:50:08 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 02:51:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:52:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:52:37 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 02:52:38 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 02:52:38 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 02:53:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:53:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:54:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:55:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:56:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:57:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:57:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:58:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:59:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:59:24 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 02:59:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 02:59:37 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 02:59:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:00:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:00:00 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 03:00:00 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 03:00:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:00:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:01:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:02:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:03:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:04:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:04:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:05:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:06:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:06:58 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 03:07:06 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 03:07:09 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 03:07:11 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 03:07:19 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 03:07:22 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 03:07:25 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 03:07:25 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 03:07:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:07:26 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 03:07:26 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 03:07:28 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 03:07:32 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 03:07:35 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 03:07:39 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 03:07:51 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 03:07:56 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 03:07:59 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 03:08:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:09:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:09:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:10:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:10:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:10:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:11:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:11:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:12:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:12:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:13:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:14:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:15:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:16:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:17:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:17:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:17:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:18:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:19:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:19:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:19:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:19:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:20:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:20:42 --> 404 Page Not Found: _/index
ERROR - 2025-11-10 03:20:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 03:20:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:21:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:22:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:23:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:24:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:26:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:27:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:27:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:28:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:28:28 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 03:28:28 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 03:28:28 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 03:29:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:30:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:31:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:31:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:32:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:33:40 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 03:33:40 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 03:33:40 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 03:33:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:34:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:35:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:36:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:38:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:38:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:39:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:39:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:40:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:41:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:41:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:42:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:43:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:44:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:45:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 03:45:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 03:45:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 03:45:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:46:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:47:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:47:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:48:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:49:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:49:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:50:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:51:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:52:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:53:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:54:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:55:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:56:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:57:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:58:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 03:59:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:00:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:02:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:02:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:03:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:04:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:04:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:05:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:06:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:07:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:07:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:08:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:08:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:09:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:10:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:11:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:12:05 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 04:12:15 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 04:12:58 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 04:12:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:13:38 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 04:13:54 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 04:14:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:14:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:14:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:14:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:14:12 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 04:14:21 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 04:14:49 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 04:14:53 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 04:15:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 04:15:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:15:25 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 04:15:59 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 04:16:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:16:53 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 04:17:03 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 04:17:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:17:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:17:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:18:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:19:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:20:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:20:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:21:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:21:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:21:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:22:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:23:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:23:11 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 04:23:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:23:31 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 04:23:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:24:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:24:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:26:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:27:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:28:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:28:38 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 04:28:39 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 04:28:39 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 04:29:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:30:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:31:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:32:25 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 04:32:25 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 04:32:25 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 04:32:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:33:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:34:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:34:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:35:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:36:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:36:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:38:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:39:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:40:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:41:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:42:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:43:21 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 04:43:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:43:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 04:43:21 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 04:43:22 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 04:43:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 04:43:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 04:43:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:44:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:44:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:45:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:45:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:46:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:47:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:48:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:49:28 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 04:49:28 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 04:49:28 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 04:50:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:50:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:51:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:52:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:53:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:54:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:55:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:56:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 04:56:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 04:56:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 04:56:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:57:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:57:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:58:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 04:59:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:00:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:02:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:02:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:02:46 --> 404 Page Not Found: Api/ico
ERROR - 2025-11-10 05:03:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:03:07 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 05:03:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:03:11 --> 404 Page Not Found: Api/ico
ERROR - 2025-11-10 05:04:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:05:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:05:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:05:47 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 05:05:48 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 05:05:48 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 05:06:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:06:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:06:39 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 05:06:40 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 05:06:40 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 05:06:52 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 05:06:52 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 05:06:52 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 05:07:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:08:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:09:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:10:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:10:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:10:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:11:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:11:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:11:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:12:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:12:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:12:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:12:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:13:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:14:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:15:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:16:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:17:21 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 05:17:22 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 05:17:22 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 05:17:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:18:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:18:41 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 05:18:41 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 05:18:41 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 05:19:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:19:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:20:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:20:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:21:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:21:47 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-10 05:21:48 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-10 05:21:49 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-10 05:21:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:22:24 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 05:22:25 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 05:22:25 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 05:22:29 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 05:22:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:22:36 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 05:22:36 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 05:22:37 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 05:22:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:23:04 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 05:23:05 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 05:23:06 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 05:23:15 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 05:23:15 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 05:23:16 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 05:23:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:23:38 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 05:23:38 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 05:23:39 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 05:24:00 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 05:24:00 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 05:24:01 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 05:24:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:24:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 05:24:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 05:24:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 05:24:31 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 05:24:32 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 05:24:33 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 05:24:49 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 05:24:50 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 05:24:50 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 05:24:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:25:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:25:10 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 05:25:11 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 05:25:11 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 05:25:24 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 05:25:24 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 05:25:25 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 05:25:37 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 05:25:38 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 05:25:38 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 05:25:53 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 05:25:54 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 05:25:55 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 05:26:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:27:02 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 05:27:02 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 05:27:03 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 05:27:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:27:40 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 05:27:40 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 05:27:41 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 05:27:55 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 05:27:55 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 05:27:56 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 05:28:11 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 05:28:11 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 05:28:12 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 05:28:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:28:26 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 05:28:27 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 05:28:28 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 05:28:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:28:57 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 05:28:57 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 05:28:58 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 05:29:25 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 05:29:26 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 05:29:27 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 05:29:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:29:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:29:38 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 05:29:38 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 05:29:39 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 05:29:53 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 05:29:54 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 05:29:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:29:54 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 05:30:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:31:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:32:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:33:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:34:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:34:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:35:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:36:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:37:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:38:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:38:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 05:38:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:38:38 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 05:39:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:39:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:40:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:41:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:41:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:42:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:43:31 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 05:43:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:44:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:44:59 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 05:44:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:44:59 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 05:45:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:46:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:48:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:48:33 --> 404 Page Not Found: Lakip_files/Revisi%2520RAP%2520Yankes%25202022_2024.pdf
ERROR - 2025-11-10 05:49:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:50:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:50:22 --> 404 Page Not Found: Apple_app_site_association/index
ERROR - 2025-11-10 05:51:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:51:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:52:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 05:52:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:52:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 05:52:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:52:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:53:03 --> 404 Page Not Found: Gula%20garam/index
ERROR - 2025-11-10 05:53:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:53:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:54:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:54:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:54:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:54:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:54:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:55:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:56:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:56:57 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-10 05:57:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 05:58:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 05:59:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:00:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:00:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:01:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:01:23 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-10 06:01:23 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-10 06:01:23 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-10 06:01:25 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 06:01:26 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 06:01:26 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 06:01:31 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 06:01:32 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 06:01:32 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 06:01:35 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 06:01:35 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 06:01:35 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 06:01:40 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 06:01:40 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 06:01:40 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 06:01:45 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 06:01:45 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 06:01:45 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 06:01:51 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 06:01:51 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 06:01:51 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 06:01:58 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:01:58 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:01:59 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:02:04 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 06:02:04 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 06:02:04 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 06:02:07 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 06:02:09 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 06:02:09 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 06:02:11 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 06:02:11 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 06:02:11 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 06:02:16 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:02:16 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:02:16 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:02:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:02:21 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 06:02:21 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 06:02:21 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 06:02:30 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 06:02:30 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 06:02:31 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 06:02:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:02:46 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 06:02:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:02:57 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 06:03:04 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 06:03:04 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 06:03:04 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 06:03:10 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 06:03:11 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 06:03:11 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 06:03:13 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 06:03:13 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 06:03:13 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 06:03:14 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 06:03:14 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 06:03:14 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 06:03:16 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 06:03:16 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 06:03:16 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 06:03:23 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 06:03:23 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 06:03:23 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 06:03:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:03:27 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 06:03:27 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 06:03:27 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 06:03:33 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 06:03:33 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 06:03:34 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 06:03:39 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 06:03:39 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 06:03:39 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 06:04:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:04:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:04:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:05:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:05:32 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 06:05:32 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 06:05:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 06:05:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 06:05:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:05:41 --> 404 Page Not Found: DeskPPRANovember2025/index
ERROR - 2025-11-10 06:05:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:05:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:06:36 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 06:06:36 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 06:06:36 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 06:06:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:06:59 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 06:06:59 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 06:06:59 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 06:06:59 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 06:07:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:07:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:07:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:07:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:08:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:08:42 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-10 06:08:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:08:58 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-10 06:09:01 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-10 06:09:20 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-10 06:09:34 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-10 06:09:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:10:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:11:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:12:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:13:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:13:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:13:10 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 06:13:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:14:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:14:30 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 06:14:30 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 06:14:30 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 06:15:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:15:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:16:08 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-10 06:16:11 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-10 06:16:13 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-10 06:16:18 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-10 06:16:19 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-10 06:16:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:17:21 --> 404 Page Not Found: Berita/647
ERROR - 2025-11-10 06:17:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:17:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:17:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:17:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:17:49 --> 404 Page Not Found: Berita/647
ERROR - 2025-11-10 06:17:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:18:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:18:52 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 06:18:53 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 06:18:53 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 06:19:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:19:47 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-10 06:19:48 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-10 06:19:48 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-10 06:19:57 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 06:19:58 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 06:19:58 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 06:20:07 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 06:20:07 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 06:20:08 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 06:20:16 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 06:20:17 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 06:20:18 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 06:20:24 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 06:20:25 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 06:20:26 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 06:20:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:20:31 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 06:20:32 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 06:20:33 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 06:20:36 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 06:20:37 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 06:20:37 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 06:20:41 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:20:42 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:20:42 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:20:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:20:53 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 06:20:53 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 06:20:54 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 06:21:00 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 06:21:00 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 06:21:01 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 06:21:12 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 06:21:13 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 06:21:13 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 06:21:17 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:21:18 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:21:18 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 06:21:24 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 06:21:25 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 06:21:26 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 06:21:33 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 06:21:34 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 06:21:34 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 06:21:47 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 06:21:47 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 06:21:47 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 06:21:47 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 06:21:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:22:24 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 06:22:25 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 06:22:25 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 06:22:33 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 06:22:34 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 06:22:34 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 06:22:41 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 06:22:41 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 06:22:42 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 06:22:49 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 06:22:50 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 06:22:51 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 06:22:58 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 06:22:58 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 06:22:59 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 06:23:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:23:11 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 06:23:12 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 06:23:13 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 06:23:21 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 06:23:22 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 06:23:22 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 06:23:33 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 06:23:34 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 06:23:34 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 06:23:42 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 06:23:43 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 06:23:44 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 06:24:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:25:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:26:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:27:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:27:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:28:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:29:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:29:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:29:48 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 06:30:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 06:30:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 06:30:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:30:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:30:22 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 06:30:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 06:30:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:30:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 06:30:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:30:23 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 06:30:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 06:30:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 06:30:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:30:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:30:23 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 06:30:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:31:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:32:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:32:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:33:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:33:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:34:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:35:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:36:04 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 06:36:04 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 06:36:04 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 06:36:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:37:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:38:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:38:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:38:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:38:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:39:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:39:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:39:20 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 06:39:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:40:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:41:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:42:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:43:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:43:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:44:18 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-10 06:44:21 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-10 06:44:25 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-10 06:44:31 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-10 06:44:37 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-10 06:44:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:44:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:45:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:45:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:46:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:47:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:48:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:49:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:50:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:50:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 06:50:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:50:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 06:51:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:52:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:52:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 06:53:24 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 06:53:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:54:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:54:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:54:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:54:41 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 06:54:42 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 06:54:42 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 06:54:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:55:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:55:57 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 06:55:57 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 06:55:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:56:30 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 06:56:30 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 06:56:30 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 06:56:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:56:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:57:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:57:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:57:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:58:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 06:58:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 06:59:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:00:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:00:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:00:16 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:00:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:01:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:01:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:02:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:02:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:02:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:03:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:03:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:03:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:03:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:04:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:04:27 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 07:04:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:04:27 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 07:04:27 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 07:04:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:04:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:04:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:04:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:04:53 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:04:53 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:05:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:05:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:06:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:06:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:07:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:07:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:07:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:07:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:07:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:07:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:08:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:08:38 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:08:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:09:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:09:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:09:37 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:09:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:09:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:09:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:09:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:09:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:10:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:10:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:10:22 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:10:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:11:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:12:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:12:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:12:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:12:13 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:12:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:12:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:12:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:13:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:13:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:14:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:15:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:16:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:16:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:17:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:17:06 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:17:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:17:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:17:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:18:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:18:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:18:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:18:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:18:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:19:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:19:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:20:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:20:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:20:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:21:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:21:39 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:21:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:22:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:23:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:24:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:24:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:25:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:25:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:26:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:26:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:26:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:27:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:27:13 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:27:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:27:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:28:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:29:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:29:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:29:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:29:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:29:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:29:27 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:29:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:30:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:30:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:31:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:31:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:31:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:31:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:32:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:33:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:33:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:33:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:34:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:34:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:34:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:35:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:35:29 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:35:29 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:35:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:35:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:35:49 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:36:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:36:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:36:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:37:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:38:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:38:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:38:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:38:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:38:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:39:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:39:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:40:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:40:26 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:40:26 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:40:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:40:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:40:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:40:50 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 07:40:52 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/U7b149t.php 56
ERROR - 2025-11-10 07:41:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:41:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:41:48 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:42:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:42:10 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:42:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:42:28 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:42:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:42:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:43:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:43:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:43:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:43:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:44:02 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:44:37 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 07:44:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:44:46 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:44:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:44:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:44:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:45:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:45:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:45:16 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:45:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:45:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:45:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:45:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:45:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:45:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:46:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:46:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:46:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:47:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:47:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:48:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:48:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:49:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:49:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:49:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:50:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:50:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:51:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:51:08 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:51:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:51:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:52:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:53:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 07:53:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 07:53:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:53:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:54:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:54:44 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:54:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:54:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:54:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:54:50 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:54:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:54:51 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:55:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:55:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:55:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:56:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:57:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:57:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:58:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:58:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:59:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:59:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 07:59:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 07:59:42 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 07:59:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:00:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:00:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:00:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:01:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:01:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:02:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:02:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:03:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:03:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:04:26 --> 404 Page Not Found: Unduhan/fileunduhan
ERROR - 2025-11-10 08:04:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:04:32 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-11-10 08:04:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:04:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:05:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:05:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:05:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:05:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:05:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:06:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:06:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:06:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:06:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:06:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:07:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 08:07:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 08:07:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:07:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:07:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:07:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:08:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:08:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:08:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:09:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:09:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:10:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:10:04 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 08:10:06 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 08:10:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:10:12 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:10:17 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 08:10:31 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 08:10:41 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 08:10:50 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 08:11:04 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 08:11:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:11:08 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 08:11:25 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 08:11:32 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 08:11:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:11:56 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 08:11:59 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 08:12:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:12:11 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 08:12:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:12:16 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 08:12:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:12:20 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:12:26 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 08:13:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:13:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:13:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:14:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:14:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:14:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:14:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:15:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:15:10 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:15:11 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:15:12 --> 404 Page Not Found: Wp_admin/index
ERROR - 2025-11-10 08:15:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:15:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:16:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:16:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:16:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:16:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:17:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:17:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:17:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:17:42 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:18:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:18:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:19:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:19:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:19:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:19:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:19:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:19:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:19:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:19:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:20:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:20:07 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:20:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:20:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:21:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:21:03 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 08:21:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:21:40 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:21:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:22:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:22:00 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:22:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:22:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:23:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:23:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:23:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:23:27 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 08:23:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:23:28 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 08:23:28 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 08:23:28 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 08:23:28 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 08:23:28 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 08:23:28 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 08:23:28 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 08:23:28 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 08:23:28 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 08:23:29 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 08:23:29 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 08:23:29 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 08:23:29 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 08:23:29 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 08:23:29 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 08:23:51 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 08:24:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:24:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:24:35 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:24:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:24:47 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:24:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 08:24:55 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 08:24:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 08:24:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 08:24:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 08:24:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 08:24:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 08:24:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 08:24:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 08:24:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 08:25:10 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 08:25:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/U7b149t.php 56
ERROR - 2025-11-10 08:25:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:25:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:25:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:26:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:26:07 --> 404 Page Not Found: Lakip_files/Revisi%2520RAP%2520Yankes%25202022_2024.pdf
ERROR - 2025-11-10 08:26:21 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:26:21 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 08:26:21 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 08:26:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:26:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:26:31 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 08:26:31 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 08:26:31 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 08:26:31 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 08:26:45 --> 404 Page Not Found: Lakip_files/Revisi%2520RAP%2520Yankes%25202022_2024.pdf
ERROR - 2025-11-10 08:27:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:27:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:27:16 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:27:16 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 08:27:16 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 08:27:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:27:18 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:27:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:27:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:28:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:28:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:28:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:29:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:29:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:29:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 08:29:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 08:29:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:29:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:29:34 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:29:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:29:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:30:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:30:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:30:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:31:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:31:08 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:31:31 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 08:31:37 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:31:38 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 08:31:38 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 08:31:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:31:40 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:31:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:32:00 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:32:01 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 08:32:01 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 08:32:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:32:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:33:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:33:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:33:41 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:33:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:33:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:35:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:35:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:35:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:36:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:36:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:36:48 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 08:36:48 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 08:36:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:36:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:37:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:37:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:37:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:37:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:37:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:38:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:38:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:38:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:38:36 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:39:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:39:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:39:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:39:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:39:39 --> 404 Page Not Found: _/index
ERROR - 2025-11-10 08:39:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:39:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:39:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:40:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:40:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:41:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:41:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:41:32 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:41:32 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 08:41:32 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 08:41:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:41:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:41:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:41:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:42:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:42:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:42:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:43:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:43:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:43:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:43:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:43:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:43:59 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:44:06 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:44:07 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 08:44:07 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 08:44:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:44:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:44:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:44:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:44:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:44:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:44:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:45:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:45:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:45:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:45:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:45:46 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 08:45:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:45:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 08:45:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:46:00 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 08:46:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:46:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:46:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:47:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:47:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:47:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:47:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:47:14 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:47:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:48:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:48:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:48:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:48:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:49:16 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:49:17 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 08:49:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:49:17 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 08:49:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:49:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:49:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:49:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:49:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:49:52 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:50:13 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:50:14 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:50:14 --> 404 Page Not Found: Wp_admin/index
ERROR - 2025-11-10 08:50:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:50:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:50:45 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 08:51:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:51:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:51:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:52:03 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:52:04 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 08:52:04 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 08:52:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 08:52:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 08:52:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:52:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:52:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:53:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:53:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:53:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:54:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:55:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:55:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:55:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:55:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:56:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:56:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:56:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:57:03 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 08:57:03 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 08:57:03 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 08:57:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:57:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:57:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 08:57:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 08:57:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:58:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:58:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:58:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:58:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:58:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:58:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 08:59:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:59:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 08:59:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:00:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:00:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:00:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:00:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:01:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:01:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:01:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:01:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:01:46 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:01:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:02:00 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:02:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:02:13 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:02:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:02:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:02:31 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:02:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:02:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:02:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:02:54 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:02:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:02:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:03:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:03:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:03:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:03:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:03:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:03:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:03:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:04:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:04:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:04:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:04:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:04:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:04:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:05:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:05:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:05:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:06:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:06:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:06:28 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:06:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:06:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:06:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:07:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:07:08 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:07:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:07:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:08:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:08:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:08:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:08:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:08:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:08:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:08:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:09:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:09:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:10:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:10:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:10:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:10:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:10:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:10:50 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:11:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:11:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:11:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:11:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:12:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:12:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:12:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:12:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:13:04 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:13:05 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:13:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:13:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:13:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:14:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:14:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:14:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:14:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:15:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:15:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:15:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:15:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:15:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:15:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:16:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:16:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:16:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:16:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:16:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:17:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:17:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:17:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:17:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:17:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:17:49 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:17:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:18:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:18:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:18:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:18:19 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:18:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:18:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:18:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:19:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:19:07 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:19:07 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:19:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:19:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:19:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:19:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:19:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:19:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:19:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:19:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:19:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:20:16 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:20:16 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:20:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:20:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:20:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:20:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:20:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:20:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:21:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:21:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:21:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:21:37 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:21:37 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:21:40 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:22:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:22:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:22:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:23:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:23:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:24:00 --> 404 Page Not Found: Css/bootstrap.min.css.map
ERROR - 2025-11-10 09:24:00 --> 404 Page Not Found: Css/classy_nav.css.map
ERROR - 2025-11-10 09:24:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:24:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:24:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:24:19 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 09:24:20 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 09:24:20 --> 404 Page Not Found: Wp_admin/index
ERROR - 2025-11-10 09:24:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:24:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:24:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:25:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:25:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:25:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:25:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:25:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:25:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:25:35 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:25:35 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:25:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:25:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:25:37 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 09:25:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:25:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:25:38 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 09:25:38 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 09:25:39 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 09:25:39 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 09:25:40 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 09:25:41 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 09:25:42 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 09:25:42 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 09:25:42 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 09:25:42 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 09:25:43 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 09:25:43 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 09:25:43 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 09:25:44 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 09:25:45 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 09:26:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:26:17 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 09:26:17 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 09:26:17 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:26:17 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:26:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:26:18 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 09:26:18 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 09:26:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:26:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:26:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:26:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:26:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:26:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:26:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:27:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:27:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:27:18 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:27:18 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:27:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:27:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:27:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:27:29 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:27:29 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:27:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:27:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:27:30 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:27:30 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:27:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:27:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:28:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:28:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:28:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:28:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:28:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:29:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:29:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:29:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:29:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:29:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:29:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:30:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:30:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:30:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:30:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:30:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:30:32 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:30:32 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:30:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:30:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:30:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:31:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:31:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:31:15 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 09:31:16 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 09:31:16 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 09:31:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:31:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:31:32 --> 404 Page Not Found: Blog/robots.txt
ERROR - 2025-11-10 09:31:33 --> 404 Page Not Found: Blog/index
ERROR - 2025-11-10 09:31:33 --> 404 Page Not Found: Wordpress/index
ERROR - 2025-11-10 09:31:33 --> 404 Page Not Found: Wp/index
ERROR - 2025-11-10 09:31:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:31:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:31:49 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:31:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 09:31:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:31:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:32:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:32:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:32:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:32:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:32:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:32:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:32:39 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:32:39 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:32:39 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:33:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:33:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:33:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:33:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:33:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:33:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:33:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:33:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:33:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:33:36 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 09:33:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:33:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:33:36 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 09:33:36 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 09:33:36 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 09:33:36 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 09:33:36 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 09:33:36 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 09:33:37 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 09:33:37 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 09:33:37 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 09:33:37 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 09:33:37 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 09:33:37 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 09:33:37 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 09:33:37 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 09:33:37 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 09:33:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:33:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:33:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:34:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:34:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:34:05 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:34:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:34:06 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:34:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:34:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:34:37 --> 404 Page Not Found: Wp_includes/ID3
ERROR - 2025-11-10 09:34:37 --> 404 Page Not Found: Feed/index
ERROR - 2025-11-10 09:34:38 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 09:34:38 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 09:34:38 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 09:34:38 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 09:34:38 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 09:34:39 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 09:34:39 --> 404 Page Not Found: 2021/wp_includes
ERROR - 2025-11-10 09:34:39 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 09:34:39 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 09:34:39 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 09:34:39 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 09:34:39 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 09:35:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:35:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:35:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:35:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:35:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:36:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:36:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:36:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:36:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:36:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:36:16 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 09:36:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:36:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:36:17 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 09:36:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:36:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:36:17 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 09:36:17 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 09:36:17 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 09:36:17 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 09:36:17 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 09:36:17 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 09:36:18 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 09:36:18 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 09:36:18 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 09:36:18 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 09:36:18 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 09:36:18 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 09:36:18 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 09:36:18 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 09:36:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:36:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:36:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:37:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:37:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:37:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:37:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:37:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:37:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:38:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:38:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:38:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:38:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:38:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:38:42 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:38:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:38:42 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:39:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:39:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:39:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:39:05 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:39:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:39:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:39:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:39:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:39:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:39:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:39:39 --> 404 Page Not Found: 0php/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: Wtsphp/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: 01php/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: 02php/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: 99php/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: S1php/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: S2php/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: S3php/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: S99php/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: Alphp/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: Djphp/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: 1xphp/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: Joxphp/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: Aaphp/index
ERROR - 2025-11-10 09:39:40 --> 404 Page Not Found: Acphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: A1php/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Alfphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Alfaphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Alfaphp7/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Alfacphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Alfxxphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Alfaxphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Alfaxxphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Alpaphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Mydbphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Exphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Zuphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: 281php/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Wp_aaphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Opetphp/index
ERROR - 2025-11-10 09:39:41 --> 404 Page Not Found: Godsendphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Sitephp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Uploads/Plugins.php
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Moderatorphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Shintaphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Rawraasphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Fvnkyphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Funkyphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Fuckphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Cobaphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Pngphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Casperphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Numberv2php/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Wp_loadsphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Wp_trackbackphp/index
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Database/index.php
ERROR - 2025-11-10 09:39:42 --> 404 Page Not Found: Database/sql.php
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Database/priv.php
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Privphp/index
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Antivirusphp/index
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Sanphp/index
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Alfasetanphp/index
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Wp_admin/wp.php
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Wp_includes/wp.php
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Wp_content/wp.php
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Wp_admin/js
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Cong/index
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Alpphp/index
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Readmephp/index
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Paranoidhaxphp/index
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Assets/js
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: System/libraries
ERROR - 2025-11-10 09:39:43 --> 404 Page Not Found: Classes/file
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Files/leaf.php
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Wp_admin/leaf.php
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Wp_content/leaf.php
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Wp_includes/leaf.php
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Searcherphp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Wp_content/antivirus.php
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Accdocphp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Class_vendorphp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Wp_navigatephp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Sitemaps_xmlphp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Links_opmlphp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Languagephp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Defaultphp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Fierzaphp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Headerphp/index
ERROR - 2025-11-10 09:39:44 --> 404 Page Not Found: Makeasmtpphp/index
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Wp_content/xcc.php
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Wp_content/xcc.php
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Assets/css
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Captcha/priv.php
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Captcha/about.php
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Captcha/captcha.php
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Wrpoliksaphp/index
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Zonephp/index
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Silaphp/index
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Madphp/index
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Geckophp/index
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Fofiphp/index
ERROR - 2025-11-10 09:39:45 --> 404 Page Not Found: Swacyphp/index
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Repository/1x.php
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Repository/shinta.php
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Repository/jox.php
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Repository/css.php
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Nc4r3p1php/index
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Scanphp/index
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Shellterphp/index
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Editphp/index
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Editphp/index
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: 4ism3php/index
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Wp_content/cache
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:39:46 --> 404 Page Not Found: Class_wp_block_supportsphp/index
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Blog_headerphp/index
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Ciauphp/index
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Themes/frontend
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Plugins/splide
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Plugins/splide
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:39:47 --> 404 Page Not Found: Wp_admin/images
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_admin/includes
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_admin/js
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_admin/maint
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_admin/network
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_content/wp_navigate.php
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_content/sitemaps_xml.php
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_content/links_opml.php
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_content/language.php
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_content/default.php
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_content/class_wp_block_supports.php
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_content/blog_header.php
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Assets/images
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Geckophp/index
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Geckophtml/index
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Wp_admin/maint
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Marijuanaphp/index
ERROR - 2025-11-10 09:39:48 --> 404 Page Not Found: Pentesphp/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Pentesterphp/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Anonsecphp/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Anonsecphp7/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Anonsecphtml/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Abbypphtml/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Abypphtml/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Miniphp/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Gel4yphp/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Gel4yphtml/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Skeinedphp/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Pwnphp/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Bakphp/index
ERROR - 2025-11-10 09:39:49 --> 404 Page Not Found: Adminnnphp/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: Wp_admin/includes
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: 0byt3m1n1php/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: Wsophp/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: LazyShellphp/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: Sadrazamphp/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: Indosecphp/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: Alfasdonatphp/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: Dwqdonatphp/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: Wp_blog_headerphp/index
ERROR - 2025-11-10 09:39:50 --> 404 Page Not Found: Wp_cronsphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Alfasphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Itephp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Wp_includes/stats
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Lite_MARphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Wolphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Adminphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Logphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Configphtml/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Brovasphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Glockphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Sbpassphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Outlinephp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Fgggphp/index
ERROR - 2025-11-10 09:39:51 --> 404 Page Not Found: Scdcphp/index
ERROR - 2025-11-10 09:39:52 --> 404 Page Not Found: Wp_the1mephp/index
ERROR - 2025-11-10 09:39:52 --> 404 Page Not Found: Mahphp/index
ERROR - 2025-11-10 09:39:52 --> 404 Page Not Found: Extphp/index
ERROR - 2025-11-10 09:39:52 --> 404 Page Not Found: Jpphp/index
ERROR - 2025-11-10 09:39:52 --> 404 Page Not Found: Contentphp/index
ERROR - 2025-11-10 09:39:52 --> 404 Page Not Found: Wp_scriptsphp/index
ERROR - 2025-11-10 09:39:52 --> 404 Page Not Found: Wp_l0ginphp/index
ERROR - 2025-11-10 09:39:52 --> 404 Page Not Found: Scannerphp/index
ERROR - 2025-11-10 09:39:52 --> 404 Page Not Found: Lestphp/index
ERROR - 2025-11-10 09:39:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:39:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Index1php/index
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Index2php/index
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Index4php/index
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Terminal_rootphp/index
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Lanciaophp/index
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Diarephp/index
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Crotphp/index
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Php19php/index
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Sqlphp/index
ERROR - 2025-11-10 09:39:53 --> 404 Page Not Found: Images/run.php
ERROR - 2025-11-10 09:39:54 --> 404 Page Not Found: Easytoolsphp/index
ERROR - 2025-11-10 09:39:54 --> 404 Page Not Found: Dddphp/index
ERROR - 2025-11-10 09:39:54 --> 404 Page Not Found: Wp_includes/css
ERROR - 2025-11-10 09:39:54 --> 404 Page Not Found: Wp_content/settings.php
ERROR - 2025-11-10 09:39:54 --> 404 Page Not Found: Wp_content/info.php
ERROR - 2025-11-10 09:39:54 --> 404 Page Not Found: Wp_admin/widgets_log.php
ERROR - 2025-11-10 09:39:54 --> 404 Page Not Found: Wp_includes/pomo
ERROR - 2025-11-10 09:39:54 --> 404 Page Not Found: Wp_includes/pomo
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Assets/images
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Wp_admin/.templates.php
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Wp_content/.templates.php
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Wp_includes/.templates.php
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Creditsphp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Customizephp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Configphp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Wp_blog_opmlphp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Edit_commentsphp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Editphp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Linkphp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Albphp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Nav_menusphp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Networkphp/index
ERROR - 2025-11-10 09:39:55 --> 404 Page Not Found: Options_discussionphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Usersphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Wp_signupphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Options_generalphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Checkboxphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: User_newphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Asphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: DB_configshtml/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Kiannnphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: PluginsHandlingincphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Options_Metaphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Wolv2php/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: 303_Nothingxphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: NothingXphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Configphp/index
ERROR - 2025-11-10 09:39:56 --> 404 Page Not Found: Programphp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Scphp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Boyphp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Viewsphp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Hokiphp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Hidphp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Samplephp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Indexxphp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Generalphp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Javaphp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Litephp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Javanesephp/index
ERROR - 2025-11-10 09:39:57 --> 404 Page Not Found: Seobarbarphp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Php_functionphp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Saphp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Indexphtml/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Seokphp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Perkosaphp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Postfsphp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Votesphp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Wpphp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Kasphp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Infophp/index
ERROR - 2025-11-10 09:39:58 --> 404 Page Not Found: Alfa403php/index
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Lolalfphp/index
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Jembutphp/index
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Fileadminphp/index
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: FileHandlerphp/index
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: File/idx.php
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: File/alfa.php
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Filemanager/byps.php
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Filemanagerphp/index
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Filemanager/up.php
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Filemanphp/index
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Filephp/index
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Files/indexx.php
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Files/mmk.php
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Filesphp/index
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Files/uploader.php
ERROR - 2025-11-10 09:39:59 --> 404 Page Not Found: Fileuploaderphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: File/uplod.php
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: File/up.php
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Fbiphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Fshphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Bssnphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Kominfophp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Fsocietyphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Fsoxhlphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Fuckphp5/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Fupphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Fvck_php/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Fx_miniphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Assets/r1.php
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Fypephp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Gelay_encphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Gmphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Htphp/index
ERROR - 2025-11-10 09:40:00 --> 404 Page Not Found: Mkphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Xmphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Lvphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Ipphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Rbsphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Sasaphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Nullphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Almphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Lolphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Tetephp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: U5mkrphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Footer_templatesphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Nahpehphp/index
ERROR - 2025-11-10 09:40:01 --> 404 Page Not Found: Xxxxphp/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Httpsphp/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Econfigphp/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Elementor_prophp/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Encodedphp/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Encryptedphp/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Erorphp/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Erorrphp/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Error303php/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Get_moneyphp/index
ERROR - 2025-11-10 09:40:02 --> 404 Page Not Found: Latespeada1php/index
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Outlinephp/index
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Jumpingphp/index
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Alfabusuqphp/index
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Alfabusukphp/index
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Kronis224php/index
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Nvrphp/index
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Aknahsdfsdphp/index
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Autentificationphp/index
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Wp_includes/block_patterns
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Assets/autentification.php
ERROR - 2025-11-10 09:40:03 --> 404 Page Not Found: Upload/autentification.php
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Captcha/autentification.php
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Uploads/autentification.php
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Fonts/montserrat
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Components/get_started
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Components/button
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Components/button
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Assets/readme.php
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Get_moneyphp/index
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Latespeada1php/index
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Alfapassphp/index
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Wp_admin/alfapass.php
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Wp_content/alfapass.php
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Wp_includes/alfapass.php
ERROR - 2025-11-10 09:40:04 --> 404 Page Not Found: Upload/alfapass.php
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Uploads/alfapass.php
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Templates/alfapass.php
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Photo/alfapass.php
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Photos/alfapass.php
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: K0nt0ll4nc1a0c1b41php/index
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Wp_includes/Text
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Wp_samplephp/index
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Wp_commentsphp/index
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Uploads/js.php
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Wp_includes/ID3
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Wp_includes/ID3
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-10 09:40:05 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_includes/IXR
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_includes/IXR
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_includes/Cache.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_admin/lolalf.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_includes/lolalf.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_content/lolalf.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_admin/info.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_admin/.info.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_admin/.wpadmin.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_admin/.wp_admin.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_content/.wpcontent.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_content/.about.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_includes/.about.php
ERROR - 2025-11-10 09:40:06 --> 404 Page Not Found: Wp_admin/.admin.php
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Wp_content/.admin.php
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Wp_includes/.admin.php
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Wp_content/maintenance.php
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Assets/alfa403.php
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Wp_admin/alfa403.php
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Wp_content/alfa403.php
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Wp_includes/css
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Lock666php/index
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Font_editorphp/index
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Ms_functionsphp/index
ERROR - 2025-11-10 09:40:07 --> 404 Page Not Found: Wp_admin/wp_login.php
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Wp_includes/wp_login.php
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Wp_content/wp_login.php
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Contentsphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Loadphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: _/MQyC.php
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Themesphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Settingsphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Bottomphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Yearsphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Sysphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Simplebackupphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Goodsphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Buyerphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Buyphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Specialphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Clickphp/index
ERROR - 2025-11-10 09:40:08 --> 404 Page Not Found: Pagesphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Itemphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Searchphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Brandphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Wp_configsphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Pluginphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Functionphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Mahphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Asuphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Mmkphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Fckphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Aduhphp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Alophp/index
ERROR - 2025-11-10 09:40:09 --> 404 Page Not Found: Wp_enginephp/index
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Wp_includes/class_wp_link.php
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Wp_includes/wpbuff.php
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Wp_admin/includes
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Containerphp/index
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Entityphp/index
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Stylephp/index
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Constantphp/index
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Accessphp/index
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Localephp/index
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Uninstallphp/index
ERROR - 2025-11-10 09:40:10 --> 404 Page Not Found: Arphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Knphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Wp_admin/kn.php
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Wp_content/kn.php
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Wp_includes/kn.php
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Templatesphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Geek_404php/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Iniphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Parameterphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Database_logphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Languagephp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Userphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Operator_langphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Hiddenhaxorphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Backlinkphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Diagram_langphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Tablecssphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Mumphp/index
ERROR - 2025-11-10 09:40:11 --> 404 Page Not Found: Blackmambaphp/index
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: Alfabypassphp/index
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: Styling_cssphp/index
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: Sizephp/index
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: Wp_libphp/index
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: App/app.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: App/info.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: App/alfa.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: App/system.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: App/alfa403.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: App/gecko.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: App/marijuana.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: App/media.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: App/readme.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: Wp_admin/wp_lib.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: Wp_content/wp_lib.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: Wp_includes/wp_lib.php
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:40:12 --> 404 Page Not Found: Wp_admin/fm.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_content/fm.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_includes/fm.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Uploads/default.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Upload/default.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Assets/size.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Upload/size.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_admin/size.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_content/size.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_includes/size.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Cache/styling_css.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_content/uc.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_includes/assets
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_includes/radio.php
ERROR - 2025-11-10 09:40:13 --> 404 Page Not Found: Wp_admin/radio.php
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Wp_content/radio.php
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Assets/radio.php
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Phpinfphp/index
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Kenapaphp/index
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Mau_ngapainphp/index
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Mau_ngapain/index
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Assets/phpinf.php
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Butani/config
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Config/internet.php
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Wp_admin/includes
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Wp_admin/network
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Wp_includes/PHPMailer
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Wp_includes/sitemaps
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:40:14 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Newfilephp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Alfa_asliphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Alfahphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Marphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Abyypphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Blankphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Nopassphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Ghostphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Lncphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Koplakphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: No2php/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Other_decodephp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Otherphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Tkphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Ucenphp/index
ERROR - 2025-11-10 09:40:15 --> 404 Page Not Found: Wp_backupphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Xiaomphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Alpassphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Asuphtml/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Bcphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Bytephp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Digiphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Hiddenuploaderphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Dxxphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Laypasphtml/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Orbphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Phpfmphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Scan2php/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Lauphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Wp_trackphp/index
ERROR - 2025-11-10 09:40:16 --> 404 Page Not Found: Functionphp/index
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_includes/template.php
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_includes/ID3
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_includes/Text
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Surveipelanggan/indexx.php
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Indoxploitphp/index
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_admin/ts.php
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_includes/ts.php
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_content/ts.php
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_admin/network
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_admin/admins_ajax.php
ERROR - 2025-11-10 09:40:17 --> 404 Page Not Found: Wp_includes/theme_compat
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Wp_admin/images
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Wp_admin/images
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Wp_admin/maint
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Wp_admin/abyyp.php
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Wp_admin/blank.php
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Backend/views
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Assets/run.php
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Upload/run.php
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Vendor/run.php
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Plugin/run.php
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Uploads/run.php
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Cgi_bin/run.php
ERROR - 2025-11-10 09:40:18 --> 404 Page Not Found: Wp_admin/run.php
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Wp_content/run.php
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Wp_includes/run.php
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Fox2php/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Errorphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Startphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Xmlrsphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Hellophp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Mediaphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Chosenphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Customphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Servicephp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Xmlrpcsphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Wpadminphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Wp_meilphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Wp_lginphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Digitalphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Wp_errorphp/index
ERROR - 2025-11-10 09:40:19 --> 404 Page Not Found: Includesphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Wpadminssphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Xmlrpcsssphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Lib_parsephp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Managementphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Epinyinsssphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Trash236735php/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Wp_configssphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Xmlsadminzzphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Wp_configsssphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Wp_configbakphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Class_managementphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Sample_config_optionsphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Wp_admin/color.php
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Wp_admin_backupsphp/index
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Wp_content/color.php
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Wp_admin/wp_json.php
ERROR - 2025-11-10 09:40:20 --> 404 Page Not Found: Wp_admin/content_wp.php
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Wp_includes/block_patterns
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Wp_includes/php_compat
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Wp_admin/content_config.php
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Wp_admin/js
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Wp_includes/Text
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Public/assets
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Wp_includes/images
ERROR - 2025-11-10 09:40:21 --> 404 Page Not Found: Cgi_bin/class_api.php
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Cgi_bin/wp_blog.php
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Cgi_bin/admin.php
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Wp_admin/css
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Wp_admin/js
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Wp_admin/network
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Resources/index.php
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Database/seeds
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Database/factories
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Database/migrations
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Bootstrap/cache
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Public/index.php
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Public/css
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Public/images
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Public/js
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Public/fonts
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Public/scss
ERROR - 2025-11-10 09:40:22 --> 404 Page Not Found: Public/plugins
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Public/data_lampiran
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Js/index.php
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Js/js.php
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Js/chartjs
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Js/chosen
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Js/ckeditor
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Js/jquery
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: App/index.php
ERROR - 2025-11-10 09:40:23 --> 404 Page Not Found: Source/index.php
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Help/index.php
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Help/assets
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Help/css
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Help/js
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/boostrap
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/bootstrap_modal
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/css
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/datetimepicker
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/files
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/html5shim
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/icons
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/images
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/jquery
ERROR - 2025-11-10 09:40:24 --> 404 Page Not Found: Media/js
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Media/select2
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Media/tinymce
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: App/Console
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: App/Exceptions
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: App/Libraries
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: App/Providers
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Tests/Unit
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Tests/Feature
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Upgrade/index.php
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Upgrade/old_sql
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Template/index.php
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Template/default
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Template/default
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Wp_admin/alfa.php
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Wp_admin/gecko.php
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Wp_admin/marijuana.php
ERROR - 2025-11-10 09:40:25 --> 404 Page Not Found: Wp_admin/anonsec.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/mini.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/Gel4y.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/skeined.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/pwn.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/config.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/program.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/kem.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/default.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/views.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/hoki.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/hid.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/sample.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/indexx.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/general.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/lite.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/sa.php
ERROR - 2025-11-10 09:40:26 --> 404 Page Not Found: Wp_admin/wol.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/pra.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/admin.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/wolv2.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/woldigi.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/lite_MAR.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/dwqdonat.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/woldigi_OTH.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/woldigi_MAR.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/alfas.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/load88.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/myass.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/Sequence.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/.09x2.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/postfs.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/votes.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/wjsindex.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/lock666.php
ERROR - 2025-11-10 09:40:27 --> 404 Page Not Found: Wp_admin/font_editor.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/ms_functions.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/auth.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/form.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/abby.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/root.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/main.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/p37k.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/priv.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/hlya.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/lock.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/nive.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/news.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/cyber.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/mains.php
ERROR - 2025-11-10 09:40:28 --> 404 Page Not Found: Wp_admin/input.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/.alfa.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/b374k.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/cylul.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/fonts.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/about.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/anon7.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/colors.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/sym403.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/.cache.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/havk0r.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/index1.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/readme.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/images.php
ERROR - 2025-11-10 09:40:29 --> 404 Page Not Found: Wp_admin/server.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/bypass.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/system.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/plugin.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/mariju.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/wp_add.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/wp_ajax.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/anons79.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/uploads.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/session.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/options.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/plugins.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/.xixixi.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/content.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/wp_user.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/shellpw.php
ERROR - 2025-11-10 09:40:30 --> 404 Page Not Found: Wp_admin/wp_mails.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/htaccess.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/.uploads.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/sessions.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/function.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/includes.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/wp_admin.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/uploader.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/wp_cache.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/wp_links.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/user_old.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/wp_caches.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/MARIJUANA.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/gecko_new.php
ERROR - 2025-11-10 09:40:31 --> 404 Page Not Found: Wp_admin/gecko_old.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_admin/wp_assets.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_admin/litespeed.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_admin/core_admin.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_admin/uploadfile.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_admin/pluginsnew.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_admin/filemanager.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_admin/wp_security.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_content/0.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_content/alfa.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_content/gecko.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_content/marijuana.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_content/anonsec.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_content/mini.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_content/Gel4y.php
ERROR - 2025-11-10 09:40:32 --> 404 Page Not Found: Wp_content/skeined.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/pwn.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/bak.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/0byt3m1n1.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/Wso.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/Indosec.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/Josea.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/303_Nothingx.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/nothingX.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/config.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/program.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/sc.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/go.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/kem.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/.config.php
ERROR - 2025-11-10 09:40:33 --> 404 Page Not Found: Wp_content/boy.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/views.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/hoki.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/hid.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/sample.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/lite.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/seobarbar.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/alfasdonat.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/php_function.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/filemandonat.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/sa.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/wol.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/admin.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/alfas.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/load88.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/benteke.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/nani.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/perkosa.php
ERROR - 2025-11-10 09:40:34 --> 404 Page Not Found: Wp_content/autoload.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/votes.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/lock666.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/font_editor.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/ms_functions.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/auth.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/form.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/abby.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/root.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/main.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/p37k.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/priv.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/lock.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/cyber.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/.alfa.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/b374k.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/maria.php
ERROR - 2025-11-10 09:40:35 --> 404 Page Not Found: Wp_content/cache.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/fonts.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/about.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/colors.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/sym403.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/.cache.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/readme.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/images.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/server.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/bypass.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/system.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/inputs.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/plugin.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/teslas.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/mariju.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/wp_add.php
ERROR - 2025-11-10 09:40:36 --> 404 Page Not Found: Wp_content/anons79.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/wp_ucen.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/wp_mail.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/wp_cron.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/uploads.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/session.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/options.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/plugins.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/.xixixi.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/content.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/secure.php7
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/modules.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/wp_user.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/shellpw.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/wp_mails.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/htaccess.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/.uploads.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/sessions.php
ERROR - 2025-11-10 09:40:37 --> 404 Page Not Found: Wp_content/function.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/includes.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/wp_admin.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/wp_class.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/uploader.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/database.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/defaults.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/wp_cache.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/anonymus.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/document.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/wp_links.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/user_old.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/settingan.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/wp_caches.php
ERROR - 2025-11-10 09:40:38 --> 404 Page Not Found: Wp_content/MARIJUANA.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/gecko_new.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/gecko_old.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/wp_assets.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/wp_themes.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/litespeed.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/core_admin.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/uploadfile.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/pluginsnew.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/filemanager.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/file_upload.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/upload_file.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_content/wp_security.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_includes/0.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_includes/alfa.php
ERROR - 2025-11-10 09:40:39 --> 404 Page Not Found: Wp_includes/gecko.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/marijuana.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/anonsec.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/mini.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/Gel4y.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/pwn.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/bak.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/0byt3m1n1.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/Wso.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/LazyShell.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/Sadrazam.php
ERROR - 2025-11-10 09:40:40 --> 404 Page Not Found: Wp_includes/simple.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/Indosec.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/config.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/program.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/default.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/.config.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/sample.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/indexx.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/java.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/lite.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/sa.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/wol.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/pra.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/admin.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/wolv2.php
ERROR - 2025-11-10 09:40:41 --> 404 Page Not Found: Wp_includes/dwqdonat.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/alfas.php
ERROR - 2025-11-10 09:40:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:40:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/votes.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/lock666.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/font_editor.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/ms_functions.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/form.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/abby.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/root.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/main.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/p37k.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/priv.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/hlya.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/lock.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/nive.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/mains.php
ERROR - 2025-11-10 09:40:42 --> 404 Page Not Found: Wp_includes/input.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/.alfa.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/b374k.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/cylul.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/fonts.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/about.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/anon7.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/.index.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/colors.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/images.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/server.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/bypass.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/mariju.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/wp_add.php
ERROR - 2025-11-10 09:40:43 --> 404 Page Not Found: Wp_includes/senpai.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/wp_ajax.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/wp_cron.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/uploads.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/session.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/options.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/plugins.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/.xixixi.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/content.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/wp_user.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/.uploads.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/function.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/includes.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/wp_admin.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/wp_class.php
ERROR - 2025-11-10 09:40:44 --> 404 Page Not Found: Wp_includes/uploader.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/database.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/defaults.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/wp_cache.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/wp_links.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/user_old.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/wp_caches.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/wordpress.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/MARIJUANA.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/gecko_new.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/file_upload.php
ERROR - 2025-11-10 09:40:45 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-10 09:40:46 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-10 09:40:46 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-10 09:40:46 --> 404 Page Not Found: Wp_includes/Text
ERROR - 2025-11-10 09:40:46 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:46 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:47 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:47 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:47 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:47 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:47 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:48 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:48 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:48 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:48 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:48 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:40:49 --> 404 Page Not Found: Wp_includes/theme_compat
ERROR - 2025-11-10 09:40:49 --> 404 Page Not Found: Wp_includes/customize
ERROR - 2025-11-10 09:40:49 --> 404 Page Not Found: Wp_includes/css
ERROR - 2025-11-10 09:40:49 --> 404 Page Not Found: Premiumsphp/index
ERROR - 2025-11-10 09:40:49 --> 404 Page Not Found: Assets/anonsec.php
ERROR - 2025-11-10 09:40:49 --> 404 Page Not Found: Assets/0byt3m1n1.php
ERROR - 2025-11-10 09:40:50 --> 404 Page Not Found: Assets/Indosec.php
ERROR - 2025-11-10 09:40:50 --> 404 Page Not Found: Assets/sc.php
ERROR - 2025-11-10 09:40:50 --> 404 Page Not Found: Assets/indexx.php
ERROR - 2025-11-10 09:40:50 --> 404 Page Not Found: Assets/php_function.php
ERROR - 2025-11-10 09:40:50 --> 404 Page Not Found: Assets/nani.php
ERROR - 2025-11-10 09:40:51 --> 404 Page Not Found: Assets/abby.php
ERROR - 2025-11-10 09:40:51 --> 404 Page Not Found: Assets/lock.php
ERROR - 2025-11-10 09:40:51 --> 404 Page Not Found: Assets/cylul.php
ERROR - 2025-11-10 09:40:51 --> 404 Page Not Found: Assets/bypass.php
ERROR - 2025-11-10 09:40:51 --> 404 Page Not Found: Assets/session.php
ERROR - 2025-11-10 09:40:52 --> 404 Page Not Found: Assets/upload_file.php
ERROR - 2025-11-10 09:40:52 --> 404 Page Not Found: Vendor/phpunit
ERROR - 2025-11-10 09:40:52 --> 404 Page Not Found: System/index.php
ERROR - 2025-11-10 09:40:52 --> 404 Page Not Found: System/helpers
ERROR - 2025-11-10 09:40:52 --> 404 Page Not Found: Local/mini.php
ERROR - 2025-11-10 09:40:53 --> 404 Page Not Found: Files/mini.php
ERROR - 2025-11-10 09:40:53 --> 404 Page Not Found: Program/js
ERROR - 2025-11-10 09:40:53 --> 404 Page Not Found: Images/index.php
ERROR - 2025-11-10 09:40:53 --> 404 Page Not Found: Sistem/js
ERROR - 2025-11-10 09:40:53 --> 404 Page Not Found: Bypasphp/index
ERROR - 2025-11-10 09:40:54 --> 404 Page Not Found: Embed_corephp/index
ERROR - 2025-11-10 09:40:54 --> 404 Page Not Found: Includephp/index
ERROR - 2025-11-10 09:40:54 --> 404 Page Not Found: Alfa4php/index
ERROR - 2025-11-10 09:40:54 --> 404 Page Not Found: Csvphp/index
ERROR - 2025-11-10 09:40:54 --> 404 Page Not Found: Vendor/install.phtml
ERROR - 2025-11-10 09:40:55 --> 404 Page Not Found: Phpqrcode/temp
ERROR - 2025-11-10 09:40:55 --> 404 Page Not Found: Aphp/index
ERROR - 2025-11-10 09:40:55 --> 404 Page Not Found: Iphp/index
ERROR - 2025-11-10 09:40:55 --> 404 Page Not Found: Qphp/index
ERROR - 2025-11-10 09:40:55 --> 404 Page Not Found: Yphp/index
ERROR - 2025-11-10 09:40:55 --> 404 Page Not Found: Upphp/index
ERROR - 2025-11-10 09:40:56 --> 404 Page Not Found: Mxphp/index
ERROR - 2025-11-10 09:40:56 --> 404 Page Not Found: Enphp/index
ERROR - 2025-11-10 09:40:56 --> 404 Page Not Found: Ahphp/index
ERROR - 2025-11-10 09:40:56 --> 404 Page Not Found: Mcephp/index
ERROR - 2025-11-10 09:40:56 --> 404 Page Not Found: Uplphp/index
ERROR - 2025-11-10 09:40:57 --> 404 Page Not Found: Cgiphp/index
ERROR - 2025-11-10 09:40:57 --> 404 Page Not Found: Formphp/index
ERROR - 2025-11-10 09:40:57 --> 404 Page Not Found: Lockphp/index
ERROR - 2025-11-10 09:40:57 --> 404 Page Not Found: Leafphp/index
ERROR - 2025-11-10 09:40:58 --> 404 Page Not Found: Mainsphp/index
ERROR - 2025-11-10 09:40:58 --> 404 Page Not Found: Cachephp/index
ERROR - 2025-11-10 09:40:58 --> 404 Page Not Found: Radiophp/index
ERROR - 2025-11-10 09:40:58 --> 404 Page Not Found: Azdarephp/index
ERROR - 2025-11-10 09:40:59 --> 404 Page Not Found: Wp_onephp/index
ERROR - 2025-11-10 09:40:59 --> 404 Page Not Found: Konsletphp/index
ERROR - 2025-11-10 09:40:59 --> 404 Page Not Found: Sessionphp/index
ERROR - 2025-11-10 09:40:59 --> 404 Page Not Found: Symlinkphp/index
ERROR - 2025-11-10 09:40:59 --> 404 Page Not Found: Wp_mainsphp/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Wp_cachephp/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Documentphp/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Wp_linksphp/index
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: User_oldphp/index
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 09:41:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Index404php/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Wp_filesphp/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Alfaanehphp/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Wp_usersphp/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Class_wpphp/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Style_jsphp/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Documentsphp/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:41:00 --> 404 Page Not Found: Fushigorephp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Wp_adminsphp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Wp_cachesphp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Wordpressphp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Jandamudaphp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Uploads/s.php
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Wp_themesphp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Not_Foundphp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Assets/xs.php
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Wp_samplephp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Plugin_wpphp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Wp_updatephp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Data_userphp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Wp_systemphp/index
ERROR - 2025-11-10 09:41:01 --> 404 Page Not Found: Db_configphp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Wp_editorphp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Wp_editorsphp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Wp_defaultphp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Bypass404php/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Wp_myluvphp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Bypass403php/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: User_editphp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Wp_pluginsphp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Wp_contactphp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Uploadfilephp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Fileuploadphp/index
ERROR - 2025-11-10 09:41:02 --> 404 Page Not Found: Wp_contentphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Backgroundphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Wp_includsphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Wp_uploadsphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Wp_settingsphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Wp_includesphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: File_uploadphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Upload_filephp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Maintenancephp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Wp_securityphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Shell_bypassphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Wp_functionsphp/index
ERROR - 2025-11-10 09:41:03 --> 404 Page Not Found: Assets/fonts.php
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Wp_admin/simp.php
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Administratorphp/index
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Core_adminphp/index
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Degesaciihaxorphp/index
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Upload/konslet.php
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Upload/inspect.php
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Class_ftp_puresphp/index
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Class_IXR_datephp/index
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Class_wp_term_confphp/index
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Deploy_git_app/senpai.php
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Api/config
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Wp_admin_intphp/index
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Wp_admin/alfa_bashful.php
ERROR - 2025-11-10 09:41:04 --> 404 Page Not Found: Wp_content/alfa_bashful.php
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/alfa_bashful.php
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Alfa_bashfulphp/index
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Autodexphp/index
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/pomo
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/Requests
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/rest_api
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/SimplePie
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/style_engine
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/style_engine
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/Text
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/theme_compat
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/widgets
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/sitemaps
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/sodium_compat
ERROR - 2025-11-10 09:41:05 --> 404 Page Not Found: Wp_includes/php_compat
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_includes/blocks
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_includes/images
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_includes/assets
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_includes/html_api
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_includes/block_patterns
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_includes/block_patterns
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_includes/block_supports
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_content/.content.php
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:41:06 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:07 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:08 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:08 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:08 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:08 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:08 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:08 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:08 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:08 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 09:41:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:41:47 --> 404 Page Not Found: Lakip_files/Revisi%2520RAP%2520Yankes%25202022_2024.pdf
ERROR - 2025-11-10 09:41:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:41:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:41:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:41:56 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-11-10 09:42:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:42:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:42:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:42:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:42:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:42:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:32 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:43:32 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:43:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:40 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:43:40 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:43:41 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:43:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:43:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:43:56 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:43:56 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:44:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:44:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:44:03 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 09:44:03 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 09:44:03 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:44:03 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:44:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:44:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:44:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:45:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:45:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:45:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:45:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:45:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:45:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:45:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:46:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:46:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:46:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:46:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:46:30 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:46:30 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:46:30 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:46:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:47:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:47:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:47:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:47:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:47:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:47:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:47:41 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:47:41 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:47:43 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:48:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:48:03 --> 404 Page Not Found: Lakip_files/LAKIP%2520Ditjen%2520Keslan%2520Semester%25201%2520Tahun%25202025_1.pdf
ERROR - 2025-11-10 09:48:07 --> 404 Page Not Found: Lakip_files/LAKIP%2520Ditjen%2520Keslan%2520Semester%25201%2520Tahun%25202025_1.pdf
ERROR - 2025-11-10 09:48:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:48:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:48:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:48:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:48:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:48:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:48:42 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 09:48:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:48:42 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 09:49:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:49:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:49:19 --> 404 Page Not Found: Lakip_files/LAKIP%2520Ditjen%2520Keslan%2520Semester%25201%2520Tahun%25202025_1.pdf
ERROR - 2025-11-10 09:49:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:49:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:49:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:49:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:49:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:49:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:50:00 --> 404 Page Not Found: Wp_includes/ID3
ERROR - 2025-11-10 09:50:00 --> 404 Page Not Found: Feed/index
ERROR - 2025-11-10 09:50:00 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 09:50:01 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 09:50:01 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 09:50:01 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 09:50:02 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 09:50:02 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 09:50:03 --> 404 Page Not Found: 2021/wp_includes
ERROR - 2025-11-10 09:50:03 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 09:50:03 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 09:50:04 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 09:50:04 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 09:50:04 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 09:50:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:50:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:51:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:51:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:51:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:51:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 09:51:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:51:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:51:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:51:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:52:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:52:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:52:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:52:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:52:45 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 09:53:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:53:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:53:08 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:53:09 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:53:13 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:53:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:53:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:53:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:53:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:53:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:53:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:54:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:54:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:54:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:55:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:55:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:55:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:55:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:55:05 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 09:55:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 09:56:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:56:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:56:57 --> 404 Page Not Found: DeskPPRANovember2025/index
ERROR - 2025-11-10 09:56:58 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 09:56:58 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 09:56:58 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 09:56:58 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 09:57:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:57:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:57:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:57:23 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-10 09:57:24 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-10 09:57:24 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-10 09:57:24 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 09:57:25 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 09:57:25 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 09:57:28 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 09:57:28 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 09:57:28 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 09:57:29 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 09:57:30 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 09:57:30 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 09:57:31 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 09:57:31 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 09:57:31 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 09:57:33 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 09:57:33 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 09:57:33 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 09:57:34 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 09:57:34 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 09:57:35 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 09:57:37 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:57:37 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:57:37 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:57:39 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:57:39 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:57:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:57:40 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 09:57:41 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 09:57:41 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 09:57:41 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 09:57:42 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 09:57:42 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 09:57:42 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 09:57:44 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:57:44 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:57:44 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 09:57:46 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 09:57:47 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 09:57:47 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 09:57:48 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 09:57:49 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 09:57:49 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 09:57:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:57:59 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 09:57:59 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 09:57:59 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 09:58:00 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 09:58:00 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 09:58:00 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 09:58:01 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 09:58:02 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 09:58:02 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 09:58:04 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 09:58:04 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 09:58:04 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 09:58:05 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 09:58:05 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 09:58:05 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 09:58:06 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 09:58:06 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 09:58:07 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 09:58:07 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 09:58:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:58:07 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 09:58:07 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 09:58:08 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 09:58:10 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 09:58:11 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 09:58:11 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 09:58:11 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 09:58:12 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 09:58:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:58:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:58:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:58:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:59:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:59:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:59:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:59:11 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-10 09:59:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 09:59:12 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-10 09:59:12 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-10 09:59:13 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-10 09:59:13 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-10 09:59:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 09:59:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:00:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:00:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:00:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:00:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:00:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:00:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:01:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:01:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:02:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:02:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:02:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:02:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:02:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:02:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:03:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:03:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:03:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:03:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:03:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:04:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:04:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:04:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:05:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:05:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:05:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:05:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:06:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:06:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:06:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:07:03 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 10:07:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:08:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:08:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:08:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:08:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:08:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:09:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:09:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:09:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:09:28 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 10:09:29 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 10:09:29 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 10:09:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:10:08 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 10:10:08 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 10:10:08 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 10:10:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:10:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:10:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:10:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:10:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:10:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:10:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 10:10:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 10:10:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:11:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:11:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:11:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:11:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:11:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 10:11:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:11:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 10:11:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:12:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:12:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:12:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:12:17 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:12:17 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:12:18 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:12:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:12:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:12:32 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:12:35 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/U7b149t.php 56
ERROR - 2025-11-10 10:13:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:13:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:13:13 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:13:13 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:13:14 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:13:14 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:13:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:13:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:13:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:13:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:14:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:14:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:14:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:14:19 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:14:19 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:14:20 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:14:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:14:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:14:25 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 10:14:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:14:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:14:28 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 10:14:29 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 10:14:29 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 10:14:29 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 10:14:29 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 10:14:30 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 10:14:30 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 10:14:30 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 10:14:30 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 10:14:30 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 10:14:30 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 10:14:30 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 10:14:30 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 10:14:31 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 10:14:31 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 10:14:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:14:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:15:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:15:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:15:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:15:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:15:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:15:18 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-11-10 10:15:21 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 10:15:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:15:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:15:24 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 10:15:24 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 10:15:24 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 10:15:24 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 10:15:24 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 10:15:24 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 10:15:24 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 10:15:25 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 10:15:25 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 10:15:25 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 10:15:25 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 10:15:25 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 10:15:25 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 10:15:26 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 10:15:26 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 10:15:37 --> 404 Page Not Found: %20dan%20https:/kemkes.go.id
ERROR - 2025-11-10 10:15:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:15:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:15:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:15:42 --> 404 Page Not Found: %20dan%20https:/kemkes.go.id
ERROR - 2025-11-10 10:15:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:16:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:16:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:16:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:16:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:16:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:16:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:16:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:16:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:16:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:16:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:16:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:16:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:16:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:17:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:17:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:17:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:17:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:17:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:17:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:17:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:18:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:18:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:18:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:18:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:18:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:18:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:18:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:18:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:19:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:19:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:19:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:19:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:19:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:19:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:19:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:19:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:19:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:19:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:20:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:20:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:20:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:20:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:20:13 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:20:13 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:20:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:21:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:21:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:21:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:21:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:22:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:22:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:23:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:23:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:24:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:24:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:24:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:24:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:24:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:24:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:25:09 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 10:25:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:25:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 10:25:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:25:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:25:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:26:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:26:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:26:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:26:12 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:26:12 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:26:14 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:26:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:26:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:26:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:26:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:26:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:27:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:27:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:27:05 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:27:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:27:08 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:27:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:27:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 10:27:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 10:27:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:27:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:27:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:27:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:28:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:28:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:28:38 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:28:38 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:28:39 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:28:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:28:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:29:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:29:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:29:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:29:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:29:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:30:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:30:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:30:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:30:39 --> 404 Page Not Found: _/index
ERROR - 2025-11-10 10:30:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:30:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:30:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:30:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:31:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:32:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:32:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:32:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:32:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:32:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:32:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:32:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:32:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:32:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:33:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:33:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:33:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:33:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:33:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:33:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:33:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:33:36 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:33:36 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:33:36 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:33:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:33:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:33:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:33:49 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:33:49 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:33:50 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:33:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:34:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:34:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:34:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:34:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:34:26 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:34:26 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:34:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 10:34:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 10:34:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:34:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:34:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:34:44 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:34:44 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:34:45 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:35:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:35:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:35:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:35:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:35:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:35:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:35:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:35:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:35:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:36:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:36:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:36:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:36:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:36:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:36:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:36:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:36:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:36:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:36:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:36:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:36:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:36:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:37:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:37:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:37:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:37:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:37:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:37:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:37:53 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:37:53 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:37:54 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:37:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:38:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:38:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:38:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:38:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:38:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:38:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:39:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:39:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:39:03 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:39:05 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:39:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:39:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:39:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:39:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:39:58 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 10:39:58 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 10:40:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:40:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:40:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:40:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:41:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:41:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 10:41:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 10:41:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:41:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:41:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:41:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:42:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:42:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:42:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:43:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:43:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:43:27 --> 404 Page Not Found: _/index
ERROR - 2025-11-10 10:43:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:43:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:43:37 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:43:37 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:44:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:44:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:44:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:44:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:45:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:45:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:45:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:46:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:46:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:46:21 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 10:46:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:46:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:46:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:47:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:47:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:47:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:47:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:47:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:47:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:47:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:47:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:48:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:48:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:48:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:48:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:48:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:48:43 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 10:48:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:49:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:49:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:49:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:50:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:50:23 --> 404 Page Not Found: Vie/index
ERROR - 2025-11-10 10:50:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:50:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:50:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:50:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:51:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:51:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:51:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:52:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:52:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:52:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:52:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:53:17 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 10:53:18 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 10:53:18 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 10:53:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:53:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:53:57 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:53:57 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:53:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:53:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:54:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:54:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:54:03 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:54:03 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:54:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:54:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:54:23 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:54:23 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:54:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:55:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:55:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:55:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:55:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:55:16 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:55:16 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:55:17 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:55:24 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 10:55:25 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 10:55:25 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 10:55:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:55:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:55:27 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:55:27 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:55:27 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:55:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:56:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:56:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:56:11 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 10:56:11 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 10:56:11 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 10:56:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:56:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:57:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:57:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:57:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:57:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:58:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:58:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:59:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:59:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:59:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:59:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:59:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:59:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 10:59:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:59:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 10:59:54 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 10:59:54 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 10:59:54 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:00:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:00:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:00:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:00:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:00:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:00:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:00:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:01:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:01:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:01:11 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:01:11 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:01:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:01:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:01:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:02:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:02:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:03:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:03:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:03:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:03:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:03:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:03:45 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:03:45 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:03:45 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:03:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:03:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:03:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:04:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:04:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:04:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:04:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:04:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:04:21 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:04:21 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:04:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:04:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:04:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:05:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:05:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:05:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:05:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:05:16 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:05:16 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:05:16 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:05:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:05:29 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 11:05:29 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 11:05:29 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 11:05:29 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 11:05:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:05:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:05:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:05:46 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:05:46 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:05:46 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:05:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:05:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:06:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:06:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:06:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:07:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:07:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:07:03 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:07:03 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:07:03 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:07:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:07:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:08:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:08:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:08:01 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:08:01 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:08:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:08:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:08:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:08:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:08:51 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:08:51 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:08:51 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:09:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:09:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:09:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:09:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:09:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:09:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:09:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:09:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:09:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:09:37 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:09:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:09:53 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 11:10:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:10:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:10:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:10:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:10:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:10:59 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:10:59 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:10:59 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:11:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:11:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:11:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:11:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:11:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:11:40 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 11:11:40 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 11:11:40 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 11:11:40 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 11:11:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:11:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:11:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:11:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:11:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:11:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:11:55 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:11:55 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:12:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:12:01 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 11:12:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:12:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 11:12:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:12:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:12:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:13:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:13:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:13:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:13:11 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:13:11 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:13:12 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:13:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:13:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:13:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:14:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:14:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:14:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:14:16 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 11:14:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:14:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:14:17 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 11:14:17 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 11:14:17 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 11:14:18 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 11:14:18 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 11:14:18 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 11:14:18 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 11:14:18 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 11:14:18 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 11:14:18 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 11:14:18 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 11:14:19 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 11:14:19 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 11:14:19 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 11:14:20 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 11:14:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:14:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:14:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:14:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:14:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:15:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:15:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:15:30 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:15:30 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 11:15:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 11:15:33 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:15:37 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:15:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:15:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:15:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:15:37 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:15:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:15:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:15:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:15:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:16:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:16:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:16:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:16:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:16:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:16:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:16:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:17:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:17:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:18:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:18:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:18:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:18:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:18:24 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:18:24 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:18:25 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:18:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:19:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:19:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:19:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:19:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:19:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:19:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:19:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:19:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:20:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:20:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:20:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:21:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:21:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:21:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:21:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:21:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:21:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:22:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:22:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:22:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:23:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:23:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:24:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:24:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:24:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:24:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:24:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:24:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:24:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:24:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:24:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:24:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:25:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:25:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:25:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 11:25:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:25:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:25:52 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:25:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:25:53 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:26:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:26:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:26:17 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:26:17 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:26:17 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:26:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:26:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:27:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:27:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:27:19 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:27:19 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:27:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:27:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:27:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:27:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:28:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:28:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:28:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:28:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:29:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:29:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:29:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:29:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:29:15 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:29:15 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:29:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:29:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:29:20 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:29:20 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:29:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:30:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:30:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:31:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:31:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:31:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:31:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:31:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:32:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:32:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:32:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:32:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:33:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:33:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:33:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:33:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:33:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:33:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:34:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:34:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:34:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:34:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:34:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:34:41 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 11:34:41 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 11:34:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:34:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:35:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:35:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:35:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:35:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:35:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:36:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:36:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:36:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:36:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:37:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:37:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:37:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:37:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:37:55 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:37:55 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:37:56 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:38:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:38:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:38:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:39:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:39:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:39:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:39:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:39:57 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:39:57 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:40:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:40:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:40:00 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:40:00 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:40:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:40:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:40:02 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:40:22 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 11:40:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:40:23 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 11:40:23 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 11:40:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:40:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:40:41 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:40:41 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:40:41 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:41:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:41:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:42:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:35 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 11:42:35 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 11:42:35 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 11:42:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:42:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:42:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:42:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:42:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:42:57 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:42:57 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:42:57 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:43:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:43:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:43:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:43:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:43:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:43:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:43:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:43:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:43:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:44:07 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 11:44:07 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 11:44:07 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 11:44:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:44:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:44:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:44:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:44:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:44:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:45:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:45:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:46:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:46:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:46:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:46:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:46:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:46:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:47:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:47:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:47:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:47:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:48:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:48:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:48:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:48:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:48:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:48:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:48:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:49:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:49:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:49:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:49:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:49:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:49:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:49:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:49:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:50:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:50:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:50:16 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:50:16 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:50:16 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:50:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:51:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:51:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:51:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:51:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:51:06 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:51:06 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:51:06 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:51:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:51:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:51:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:51:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:51:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:51:54 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:51:54 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:51:55 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:52:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:52:03 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:52:03 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:52:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:52:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:52:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:53:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:53:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:53:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:53:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:54:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:54:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:54:08 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:54:08 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:54:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:54:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:54:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:54:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:54:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:55:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:55:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:55:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:56:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:56:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:56:11 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:56:11 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:56:11 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:56:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:56:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:56:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:56:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:56:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:56:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:56:42 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 11:56:42 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:56:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:56:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:57:10 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 11:57:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:57:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:57:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:57:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:57:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:58:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:58:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 11:58:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 11:58:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:58:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:59:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 11:59:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 11:59:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:00:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:00:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:00:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:00:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:00:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:01:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:01:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:01:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 12:01:48 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 12:01:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:01:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:01:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:02:18 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 12:02:19 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 12:02:19 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 12:02:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:02:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:03:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:03:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:03:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:03:55 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 12:03:55 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 12:03:55 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 12:03:55 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 12:04:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:04:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:05:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:05:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:05:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:05:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:05:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:05:11 --> 404 Page Not Found: Blog/robots.txt
ERROR - 2025-11-10 12:05:12 --> 404 Page Not Found: Blog/index
ERROR - 2025-11-10 12:05:12 --> 404 Page Not Found: Wordpress/index
ERROR - 2025-11-10 12:05:12 --> 404 Page Not Found: Wp/index
ERROR - 2025-11-10 12:05:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:05:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:05:32 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:05:33 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:05:33 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:05:51 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 12:05:52 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 12:05:52 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 12:06:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:06:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:06:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:06:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:06:22 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 12:06:22 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 12:06:22 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 12:06:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:06:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:06:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:06:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:07:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:07:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:07:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:07:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:07:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:08:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:08:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:08:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:09:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 12:09:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 12:09:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:09:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:09:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:10:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:10:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:10:52 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 12:10:52 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 12:11:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:11:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:12:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:12:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:12:31 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:12:31 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:12:32 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:12:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:12:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:13:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:13:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:14:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:14:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:14:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:14:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:14:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:14:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:14:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:15:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:15:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:15:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:15:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:15:55 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 12:15:55 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 12:16:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:16:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:16:04 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 12:16:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:16:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:16:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:16:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 12:16:05 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 12:16:06 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 12:16:06 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 12:16:06 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 12:16:06 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 12:16:06 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 12:16:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:16:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 12:16:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:16:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 12:16:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:17:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:17:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:18:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 12:18:11 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 12:18:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:18:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:18:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:18:33 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 12:18:34 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 12:18:34 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 12:19:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:19:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:19:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:19:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:19:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:20:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:20:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:20:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:20:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:20:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:20:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 12:20:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:21:01 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 12:21:02 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 12:21:02 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 12:21:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:21:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:21:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:21:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:21:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:22:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:22:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:22:14 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 12:22:14 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 12:22:14 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 12:22:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:22:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:23:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:23:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:23:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:23:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:24:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:24:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:24:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:24:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:25:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:25:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:25:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 12:25:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:25:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 12:25:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:25:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:26:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:26:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:26:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:28:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:28:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:28:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:28:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 12:28:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 12:28:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:28:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:29:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:29:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:29:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:29:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:29:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:29:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:29:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:29:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:29:54 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:29:54 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:30:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:30:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:30:01 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:30:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:30:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:30:09 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:30:09 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:30:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:30:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:30:30 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-10 12:30:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:30:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:30:46 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:30:46 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:31:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:31:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:31:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:31:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:32:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:32:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:32:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:32:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:32:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:33:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:33:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:33:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:33:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:34:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:34:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:34:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:35:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:35:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:35:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:35:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:36:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:36:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:36:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:36:53 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 12:36:53 --> Severity: Warning --> Undefined array key "nama_foto" /var/www/html/application/controllers/Main.php 173
ERROR - 2025-11-10 12:36:53 --> Severity: Warning --> Undefined array key "isi_foto" /var/www/html/application/controllers/Main.php 174
ERROR - 2025-11-10 12:36:53 --> Severity: Warning --> Undefined array key "url_image" /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 12:36:53 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 12:36:53 --> Severity: Warning --> Undefined array key "tanggal_posting" /var/www/html/application/views/foto_tunggal.php 123
ERROR - 2025-11-10 12:36:53 --> Severity: Warning --> Undefined array key -1 /var/www/html/application/helpers/tgl_indo_helper.php 18
ERROR - 2025-11-10 12:36:53 --> Severity: Warning --> Undefined array key "hits" /var/www/html/application/views/foto_tunggal.php 140
ERROR - 2025-11-10 12:37:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:37:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:37:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:37:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:37:30 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:37:30 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:37:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:37:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:37:30 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 12:37:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:37:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:37:31 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 12:37:31 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 12:37:31 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 12:37:31 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 12:37:31 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 12:37:31 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 12:37:32 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 12:37:32 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 12:37:32 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 12:37:32 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 12:37:32 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 12:37:32 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 12:37:32 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 12:37:32 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 12:37:32 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 12:37:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:37:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:37:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:37:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:38:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:38:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:39:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:39:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:39:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:40:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:40:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:40:02 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:40:02 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:40:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:40:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:40:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:40:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:40:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:40:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:40:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:40:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:40:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:41:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:41:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:41:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:41:35 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 12:41:35 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 12:41:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:42:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:42:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:42:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:42:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:42:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:42:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:42:48 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:42:48 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:42:50 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:43:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:43:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:43:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:43:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:43:33 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:43:33 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:43:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:43:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:43:38 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 12:43:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:43:45 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 12:43:56 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 12:44:10 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 12:44:17 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 12:44:27 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 12:44:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:44:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:44:31 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 12:44:42 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 12:44:45 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 12:45:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:45:00 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 12:45:11 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 12:45:18 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 12:45:30 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 12:45:32 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 12:45:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:45:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:46:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:46:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:46:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:46:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:46:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:46:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:46:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:47:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:47:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:47:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:47:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:47:46 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 12:47:46 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 12:48:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:48:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:48:41 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 12:48:41 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 12:48:41 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 12:48:44 --> 404 Page Not Found: DeskPPRANovember2025/index
ERROR - 2025-11-10 12:48:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:48:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:49:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:49:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:49:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:49:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:50:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:50:35 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 12:50:35 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 12:50:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:51:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:51:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:52:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:52:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:52:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:53:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:53:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:53:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:53:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:53:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:54:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:54:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:55:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:55:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:55:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:55:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:56:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:56:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:56:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:56:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:56:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:56:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:56:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:56:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:57:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:57:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:57:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:58:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:58:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:58:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 12:58:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:58:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:59:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:59:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:59:26 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 12:59:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:59:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:59:27 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 12:59:27 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 12:59:27 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 12:59:27 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 12:59:27 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 12:59:27 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 12:59:27 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 12:59:27 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 12:59:27 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 12:59:28 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 12:59:28 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 12:59:28 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 12:59:28 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 12:59:28 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 12:59:28 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 12:59:32 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 12:59:33 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 12:59:33 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 12:59:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 12:59:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:00:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:00:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:00:08 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:00:08 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:00:10 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:00:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:00:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:00:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:01:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:01:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:01:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:01:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:01:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:01:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:01:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:01:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:02:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:02:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:02:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:02:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:03:03 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 13:03:04 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 13:03:04 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 13:03:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:03:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:03:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:03:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:03:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:03:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:04:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:04:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:04:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:04:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:04:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:05:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:05:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:05:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:05:39 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 13:05:40 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 13:05:40 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 13:05:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:06:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:06:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:06:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:06:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:06:46 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 13:06:46 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 13:06:46 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 13:07:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:07:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:07:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:07:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:07:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:07:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:07:49 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 13:07:49 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 13:08:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:08:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:08:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:08:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:08:15 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:08:15 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:08:17 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:08:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:08:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:09:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:09:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:09:08 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:09:08 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:09:09 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:09:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:09:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:09:15 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:09:15 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:09:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:09:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:09:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:09:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:10:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:10:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 13:10:46 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 13:11:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:11:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:11:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:11:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:11:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:12:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:12:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:13:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 13:13:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 13:13:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:13:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 13:13:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 13:13:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:13:43 --> 404 Page Not Found: DeskPPRANovember2025/index
ERROR - 2025-11-10 13:14:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:14:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:14:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:14:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:14:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:14:45 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 13:14:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:14:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 13:14:46 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 13:14:47 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 13:15:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:15:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:15:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:15:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:15:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:16:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:16:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:16:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:17:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:17:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:17:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:17:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:17:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:17:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:17:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:17:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:17:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:18:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:18:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:18:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:18:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:18:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:18:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:18:56 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 13:18:57 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 13:18:57 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 13:19:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:19:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:19:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:19:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:20:00 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 13:20:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:20:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:20:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:20:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:21:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:21:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:21:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:21:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:21:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:21:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:21:44 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:21:44 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:22:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:22:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:22:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:22:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:22:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:23:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:23:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:23:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:24:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:24:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:24:13 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:24:13 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:24:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:24:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:24:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:24:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:24:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:24:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:25:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:25:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:25:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:26:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:26:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:26:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:26:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:26:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:26:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:26:41 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 13:26:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:26:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 13:26:42 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 13:26:43 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 13:26:43 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 13:26:43 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 13:26:43 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 13:27:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:27:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:27:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:27:40 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 13:27:40 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 13:27:40 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 13:27:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:28:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:28:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:28:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:28:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:28:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:29:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:29:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:29:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:29:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:29:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:29:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:19 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 13:30:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 13:30:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:24 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 13:30:25 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 13:30:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:30:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:30:34 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 13:30:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:40 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 13:30:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:30:58 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 13:31:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:31:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:31:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:31:08 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 13:31:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:31:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:31:20 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 13:31:28 --> 404 Page Not Found: DeskPPRANovember2025/index
ERROR - 2025-11-10 13:31:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:31:32 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 13:31:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:31:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:31:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:31:36 --> 404 Page Not Found: DeskPPRANovember2025/index
ERROR - 2025-11-10 13:31:39 --> 404 Page Not Found: DeskPPRANovember2025/index
ERROR - 2025-11-10 13:31:40 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 13:31:45 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 13:31:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:31:49 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 13:31:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:32:00 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 13:32:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:32:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:32:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:32:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:32:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:32:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:32:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:32:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:32:58 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:32:58 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:32:58 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:33:21 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:33:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:33:25 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:33:26 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:33:28 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:33:29 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:33:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:33:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:33:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:33:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:33:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:34:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:34:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:34:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:34:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:35:15 --> 404 Page Not Found: _/index
ERROR - 2025-11-10 13:35:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:35:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:35:20 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:35:20 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:35:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:35:20 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:35:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:35:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:35:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:35:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:36:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:36:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:36:05 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:36:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:36:06 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:36:12 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 13:36:12 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 13:36:12 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 13:36:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:36:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:36:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:37:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:37:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:37:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:37:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:37:14 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:37:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:37:14 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:37:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:37:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:38:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:38:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:38:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 13:38:29 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 13:39:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:39:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:39:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:39:18 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 13:39:18 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 13:39:18 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 13:39:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:39:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:39:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:39:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:39:43 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:39:43 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:40:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:40:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:40:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:40:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:41:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 13:41:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 13:41:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:41:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:41:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:41:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:41:40 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 13:41:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:42:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:42:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:42:04 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:42:04 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:42:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:42:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:42:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:42:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:42:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:42:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:42:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:42:48 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:42:48 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:43:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:43:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:43:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:43:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:43:53 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:43:53 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:43:54 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:43:54 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:43:54 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:43:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:44:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:44:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:44:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:44:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:44:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:44:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:44:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:44:53 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 13:44:53 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 13:44:53 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 13:44:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:45:16 --> 404 Page Not Found: DeskPPRANovember2025/index
ERROR - 2025-11-10 13:45:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:45:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:45:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:45:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:46:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:46:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:46:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:46:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:46:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:46:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:46:53 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:46:53 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:46:53 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:46:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:46:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:47:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:47:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:47:13 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:47:13 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:47:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:47:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:47:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:47:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:47:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:47:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:47:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:48:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:48:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:48:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:48:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:48:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:48:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:48:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:49:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:49:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:49:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:49:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:49:29 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 13:49:29 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 13:49:29 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 13:49:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:49:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:49:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:49:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:50:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:50:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:50:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:50:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:50:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:51:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:51:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:51:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 13:51:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:51:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:52:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:52:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:52:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:52:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 13:52:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 13:52:44 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 13:52:50 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 13:52:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:52:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:52:53 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:52:53 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:53:00 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 13:53:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:53:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:53:04 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:53:04 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:53:05 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 13:53:09 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 13:53:12 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 13:53:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:53:13 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 13:53:20 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 13:53:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:53:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:53:31 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 13:53:34 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 13:53:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:53:45 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 13:53:51 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 13:53:53 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 13:53:58 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 13:54:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:54:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:54:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:54:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:55:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:55:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:55:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:55:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:55:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:55:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:55:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:56:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:56:09 --> 404 Page Not Found: DeskPPRANovember2025/index
ERROR - 2025-11-10 13:56:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:56:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:57:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:57:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:57:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:58:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:58:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:58:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 13:58:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:58:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:58:49 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 13:58:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:58:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 13:58:50 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 13:58:51 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 13:58:51 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 13:58:51 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 13:58:51 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 13:58:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:58:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:59:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:59:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:59:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:59:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 13:59:44 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 13:59:44 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 13:59:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:00:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:00:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:01:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:01:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:01:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:02:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:02:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:02:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:02:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:02:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:02:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:03:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:03:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:03:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:03:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:03:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:03:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:03:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:03:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:03:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:03:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:03:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:03:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:03:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:04:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:04:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:04:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:04:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:04:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:04:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:04:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:04:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:04:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:04:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:04:52 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:04:52 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:04:53 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:04:58 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 14:05:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:05:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:05:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:05:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:06:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:06:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:07:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:07:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:07:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:07:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:07:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:07:17 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:07:17 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:07:18 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:07:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:07:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:07:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:07:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:07:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:07:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:07:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:07:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:08:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:08:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:08:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:08:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:09:12 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 14:09:12 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 14:09:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:09:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:09:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:09:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:09:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:09:25 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:09:25 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:09:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:09:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:09:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:09:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:09:56 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:09:56 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:09:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:09:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:10:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:10:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:10:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:10:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:11:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:11:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:11:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:11:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:11:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:11:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:11:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:11:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:11:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:11:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:12:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:12:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:12:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:12:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:12:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:12:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:12:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:12:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:12:51 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 14:12:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:12:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 14:12:52 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 14:12:53 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 14:12:53 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 14:12:53 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 14:13:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:13:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:13:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:14:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:14:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:14:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:14:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:15:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:15:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:15:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:15:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:16:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:16:17 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:16:17 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:16:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:16:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:16:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:16:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:17:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:17:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:17:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:17:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:17:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:18:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:18:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:18:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:18:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:19:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 14:19:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 14:19:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 14:19:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 14:19:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 14:19:16 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 14:19:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 14:19:16 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 14:19:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 14:19:16 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 14:19:30 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 14:19:30 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 14:19:30 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 14:19:30 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 14:19:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:19:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:19:45 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:19:45 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:19:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:19:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:19:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:20:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:20:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:20:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:21:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:22:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:22:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:23:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:23:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:23:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:23:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:23:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:23:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:23:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:23:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:23:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:23:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:23:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:23:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:23:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:23:59 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:23:59 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:24:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:24:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:24:41 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 14:24:42 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 14:24:48 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 14:24:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:24:58 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 14:25:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:25:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:25:14 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:25:14 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:25:15 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:25:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:25:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:25:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:25:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:25:31 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:25:31 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:25:31 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:25:35 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 14:25:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:25:51 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 14:26:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:26:20 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 14:26:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:26:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:26:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:26:55 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 14:26:59 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 14:26:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:27:21 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 14:27:23 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 14:27:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:27:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:27:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:27:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:28:00 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 14:28:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:28:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:28:02 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 14:28:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:28:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:28:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:28:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:28:02 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 14:28:03 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 14:28:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:28:27 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 14:28:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:28:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:28:36 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 14:28:53 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 14:29:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:29:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:29:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:29:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:29:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:29:43 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 14:29:57 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 14:30:03 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 14:30:06 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 14:30:07 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 14:30:10 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 14:30:12 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 14:30:14 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 14:30:17 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 14:30:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:30:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:30:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:30:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:30:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:30:37 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 14:30:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:30:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:30:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:31:03 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:31:03 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:31:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:31:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:31:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:31:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:31:20 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 14:31:21 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 14:31:29 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 14:31:31 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 14:31:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:31:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:32:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:32:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:32:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:32:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:32:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:32:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:33:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:33:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:33:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:33:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:34:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:34:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:34:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:34:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:34:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:34:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:34:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:34:34 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:34:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 14:34:51 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 14:35:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:35:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:35:28 --> 404 Page Not Found: Api/ico
ERROR - 2025-11-10 14:35:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:35:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:35:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:10 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:36:10 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:36:11 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:36:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:36:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:23 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:36:23 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:36:26 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 14:36:26 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 14:36:26 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 14:36:26 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 14:36:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:36:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:36:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:36:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:37:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:37:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:38:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:38:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:38:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:38:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:38:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:38:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:38:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:39:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:39:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:39:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:39:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:39:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:39:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:39:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:39:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:39:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:40:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:40:27 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:40:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:40:27 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:40:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:40:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:40:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:41:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:41:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:41:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:41:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:41:31 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:41:31 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:41:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:41:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:41:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:41:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:41:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:42:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:42:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:42:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:42:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:42:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:42:35 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:42:35 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:42:35 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:42:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:42:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:42:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:02 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:43:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:05 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:43:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:43:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:43:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:09 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:43:09 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:43:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:43:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:43:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:43:39 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-11-10 14:43:40 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-11-10 14:43:41 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-11-10 14:43:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:43:57 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 14:43:58 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 14:43:58 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-11-10 14:43:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:44:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:44:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:44:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:44:18 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:44:18 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:44:19 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:44:21 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 14:44:22 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 14:44:23 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-11-10 14:44:27 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 14:44:27 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 14:44:28 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-11-10 14:44:37 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 14:44:38 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 14:44:38 --> 404 Page Not Found: Assets/upload
ERROR - 2025-11-10 14:44:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:44:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:44:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:44:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:44:53 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 14:44:53 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 14:44:54 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-11-10 14:44:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:44:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:45:06 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 14:45:06 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 14:45:07 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-11-10 14:45:27 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 14:45:28 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 14:45:29 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 14:45:46 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 14:45:46 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 14:45:47 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 14:46:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:46:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:46:07 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 14:46:08 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 14:46:09 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-11-10 14:46:17 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 14:46:18 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 14:46:19 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-11-10 14:46:35 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 14:46:35 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 14:46:36 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 14:46:43 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 14:46:44 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 14:46:44 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-11-10 14:47:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:47:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:47:15 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 14:47:16 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 14:47:16 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-11-10 14:47:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:47:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:47:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:47:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:47:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:48:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:48:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:48:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:48:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:48:34 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 14:48:35 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 14:48:35 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-11-10 14:48:41 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 14:48:42 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 14:48:43 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-11-10 14:48:56 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 14:48:57 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 14:48:58 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-11-10 14:49:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 14:49:15 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 14:49:16 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 14:49:17 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-11-10 14:49:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:49:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:49:30 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 14:49:30 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 14:49:31 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-11-10 14:49:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:49:42 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 14:49:43 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 14:49:44 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-11-10 14:49:54 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 14:49:55 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 14:49:56 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-11-10 14:50:11 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 14:50:12 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 14:50:13 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-11-10 14:50:23 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 14:50:23 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 14:50:24 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-11-10 14:50:26 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:50:26 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:50:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:50:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:50:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:50:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:51:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:51:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:51:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:51:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:51:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:51:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:51:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:51:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:51:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:52:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:52:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:52:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:52:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 14:52:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:52:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 14:52:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:52:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:53:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:53:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:53:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:53:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:54:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:54:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:54:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:54:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:54:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:54:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:55:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:55:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:55:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:55:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:55:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:55:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:55:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:55:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:56:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:56:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:56:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:57:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:57:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:57:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:57:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:57:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:57:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:57:51 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:57:55 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:58:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:58:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:59:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:59:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:59:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:59:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:59:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 14:59:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:59:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:59:50 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:59:50 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:59:50 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:59:50 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 14:59:50 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 14:59:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:59:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 14:59:59 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 15:00:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:00:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:00:00 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 15:00:00 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 15:00:00 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 15:00:00 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 15:00:00 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 15:00:01 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 15:00:01 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 15:00:01 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 15:00:01 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 15:00:01 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 15:00:02 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 15:00:02 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 15:00:02 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 15:00:02 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 15:00:02 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 15:00:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:00:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:00:06 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:00:06 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:00:06 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:00:06 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:00:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:00:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:00:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:00:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:01:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:01:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:01:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:01:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:01:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:01:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:01:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:01:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:02:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:02:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:02:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:03:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:03:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:03:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:03:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:03:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:03:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:04:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:04:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:04:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:04:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:04:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:04:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:04:51 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:04:51 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:04:52 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:05:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:05:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:05:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:05:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:05:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:06:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:06:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:08:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:08:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:08:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:09:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:09:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:09:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:09:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:09:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:09:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:10:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:10:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:10:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:10:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:11:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:11:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:11:06 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:11:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:11:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:11:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:11:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:11:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:11:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:12:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:12:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:12:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:13:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:13:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:13:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:14:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:14:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:14:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:15:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:15:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:15:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:15:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:15:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:15:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:16:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:16:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:16:35 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:16:35 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:16:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:16:40 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:16:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:16:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:17:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:17:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:17:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:17:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:17:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:18:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:18:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:19:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:19:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:19:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:19:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:19:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:19:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:20:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:20:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:21:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:21:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:21:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:21:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:21:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:21:43 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 15:21:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:21:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:21:45 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 15:21:46 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 15:21:46 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 15:21:46 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 15:21:47 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 15:21:47 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 15:21:47 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 15:21:48 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 15:21:48 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 15:21:49 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 15:21:49 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 15:21:49 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 15:21:49 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 15:21:50 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 15:21:50 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 15:21:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:21:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:21:59 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:21:59 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:22:00 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:22:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:22:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:22:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:22:12 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:22:12 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:22:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:22:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:22:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:23:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:23:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:23:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:24:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:24:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:24:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:24:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:24:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:24:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:25:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:25:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:25:05 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:25:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:25:17 --> 404 Page Not Found: Assets/editor
ERROR - 2025-11-10 15:25:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:25:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:25:37 --> 404 Page Not Found: Js/fileman
ERROR - 2025-11-10 15:25:47 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-11-10 15:25:51 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-11-10 15:25:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:26:03 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-11-10 15:26:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:26:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:26:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:26:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:26:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:26:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:26:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:26:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:26:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:27:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:27:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:27:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:28:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:28:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:28:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:28:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:28:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:29:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:29:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:30:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:30:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:30:04 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:30:04 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:30:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:30:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:30:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:30:26 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:30:29 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:30:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:30:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:30:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:30:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:30:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:31:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:31:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:31:55 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:31:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:31:55 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:31:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:31:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:32:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:32:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:32:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:32:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:33:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:33:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:33:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:33:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:33:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:33:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:34:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:34:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:34:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:35:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:35:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:35:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:35:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:35:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:35:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:35:27 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:35:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:35:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:35:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:35:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:35:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:36:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:36:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:36:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:37:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:37:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:37:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:37:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:37:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:38:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:38:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:38:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:38:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:38:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:38:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:38:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:38:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:38:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:39:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:39:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:39:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:40:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:40:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:41:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:41:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:41:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:41:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:42:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:42:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:42:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:43:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:43:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:43:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:43:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:44:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:44:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:44:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:44:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:44:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:44:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:44:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:44:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:44:43 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:44:43 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:44:44 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:44:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:45:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:45:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:45:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:45:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:45:58 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:45:58 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:46:11 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:46:11 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:46:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 15:46:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:46:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:46:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:46:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:46:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:46:34 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:46:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:46:39 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-10 15:46:39 --> 404 Page Not Found: Administrator/index.php
ERROR - 2025-11-10 15:47:19 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 15:47:25 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 15:47:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:47:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:47:32 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 15:47:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:47:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:47:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:47:40 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:47:40 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:47:42 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 15:47:48 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 15:47:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:47:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:47:57 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 15:48:00 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 15:48:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:48:18 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 15:48:24 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 15:48:32 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 15:48:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:48:41 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 15:48:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:48:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:51 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 15:48:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:48:52 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 15:48:52 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 15:48:52 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 15:48:52 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 15:48:52 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 15:48:52 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 15:48:52 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 15:48:52 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 15:48:53 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 15:48:53 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 15:48:53 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 15:48:53 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 15:48:53 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 15:48:53 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 15:48:53 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 15:49:00 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 15:49:01 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:49:07 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:49:13 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 15:49:25 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 15:49:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:49:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:50:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:50:13 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:50:13 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:50:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:50:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:50:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:50:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:50:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:50:34 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:50:37 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 15:50:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:50:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:51:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:51:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:51:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:52:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:52:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:53:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:53:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:53:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:53:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:54:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:54:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:54:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:54:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:54:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:54:57 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:54:58 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 15:55:00 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 15:55:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:55:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:55:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:55:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:55:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:55:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:55:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:55:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:56:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:56:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:57:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:57:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:57:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:57:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:57:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:57:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:58:00 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 15:58:00 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 15:58:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 15:58:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:58:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:59:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 15:59:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:00:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 16:00:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:00:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:00:17 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 16:00:17 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:00:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:00:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 16:00:42 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 16:01:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:01:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:01:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:01:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:01:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:01:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:01:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:02:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:02:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:02:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:02:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:02:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:03:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:03:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:03:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:03:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:03:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:03:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:03:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:03:58 --> Severity: Warning --> Undefined array key "nama_foto" /var/www/html/application/controllers/Main.php 173
ERROR - 2025-11-10 16:03:58 --> Severity: Warning --> Undefined array key "isi_foto" /var/www/html/application/controllers/Main.php 174
ERROR - 2025-11-10 16:03:58 --> Severity: Warning --> Undefined array key "url_image" /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 16:03:58 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 16:03:58 --> Severity: Warning --> Undefined array key "tanggal_posting" /var/www/html/application/views/foto_tunggal.php 123
ERROR - 2025-11-10 16:03:58 --> Severity: Warning --> Undefined array key -1 /var/www/html/application/helpers/tgl_indo_helper.php 18
ERROR - 2025-11-10 16:03:58 --> Severity: Warning --> Undefined array key "hits" /var/www/html/application/views/foto_tunggal.php 140
ERROR - 2025-11-10 16:04:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:04:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:04:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:04:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:04:56 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 16:04:56 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:04:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:04:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:05:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:05:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:06:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:06:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:06:14 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 16:07:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:07:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:07:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:07:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:08:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:08:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:08:22 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 16:08:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:09:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:09:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:09:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:09:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:09:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:09:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 16:09:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 16:10:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:10:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:11:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:11:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:12:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:12:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:12:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 16:12:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 16:12:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:12:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:12:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:13:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:13:08 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 16:13:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:13:08 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 16:13:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:13:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:13:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:13:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:14:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:14:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:14:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:14:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:14:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:15:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:15:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:16:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:16:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:16:17 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 16:16:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 16:16:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:16:23 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 16:16:32 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 16:16:34 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 16:16:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:16:38 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 16:16:40 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 16:16:44 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 16:16:47 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 16:16:50 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 16:16:53 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 16:16:58 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 16:16:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:16:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:17:00 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 16:17:01 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 16:17:04 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 16:17:06 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 16:17:06 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 16:17:11 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 16:17:11 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 16:17:15 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 16:17:16 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 16:17:18 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 16:17:24 --> 404 Page Not Found: Css/classy_nav.css.map
ERROR - 2025-11-10 16:17:24 --> 404 Page Not Found: Css/bootstrap.min.css.map
ERROR - 2025-11-10 16:17:31 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 16:17:33 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 16:17:35 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 16:17:35 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 16:17:36 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 16:17:41 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 16:17:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:17:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:17:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:18:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:18:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:18:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:18:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:18:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:18:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:18:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:18:24 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:18:24 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 16:18:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:18:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:18:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:19:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:19:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:19:36 --> 404 Page Not Found: Css/classy_nav.css.map
ERROR - 2025-11-10 16:19:36 --> 404 Page Not Found: Css/bootstrap.min.css.map
ERROR - 2025-11-10 16:19:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 16:19:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 16:19:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:20:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:20:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:20:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:20:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:20:17 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 16:20:26 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 16:20:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:20:40 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 16:20:42 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 16:20:44 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 16:20:52 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 16:21:08 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 16:21:10 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 16:21:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:21:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:21:23 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 16:21:27 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 16:21:36 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 16:21:38 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 16:21:46 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 16:21:57 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 16:22:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:22:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:23:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:23:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:23:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:23:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:24:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:24:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:24:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:24:31 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:24:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:24:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:24:38 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 16:24:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:24:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:24:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:25:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:25:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:25:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:26:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:26:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 16:26:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:26:37 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 16:26:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:26:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:27:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:27:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:27:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:27:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:28:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:29:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:29:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:30:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:30:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:30:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:30:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:30:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:30:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:30:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:31:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:31:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:31:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:31:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 16:31:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 16:31:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:31:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:31:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:31:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:31:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:31:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:32:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:32:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:33:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:33:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:33:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:33:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:33:33 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 16:33:33 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 16:33:33 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 16:33:33 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 16:34:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:34:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:34:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:34:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:34:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:34:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:34:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:34:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:35:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:35:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:35:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:35:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:36:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:36:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:36:00 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 16:36:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:36:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 16:36:01 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 16:36:02 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 16:36:02 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 16:36:02 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 16:36:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:36:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:36:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:37:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:37:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:37:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:38:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:38:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:38:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:38:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:38:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:38:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:38:33 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:38:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:38:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:39:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:39:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:39:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:39:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:39:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:40:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:40:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:40:40 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:40:40 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 16:41:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:41:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:41:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:41:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:42:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:42:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:42:22 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 16:42:22 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 16:42:22 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 16:42:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:42:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:42:28 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 16:42:28 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:42:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:43:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:43:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:43:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:44:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:44:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:44:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:44:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:45:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:45:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:45:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:46:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:46:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:46:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:46:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:46:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:46:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:46:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:46:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:46:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:47:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:47:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:48:21 --> 404 Page Not Found: _/index
ERROR - 2025-11-10 16:48:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:48:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:32 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 16:49:32 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:49:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:34 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 16:49:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:49:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:49:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:49:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:50:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:50:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:51:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:52:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:52:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:52:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:52:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:53:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:53:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:54:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:54:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:54:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:54:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:54:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:55:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:55:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:56:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:56:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:56:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:56:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:56:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:56:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:56:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:56:55 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 16:56:56 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 16:57:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:57:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:58:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:58:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 16:59:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:59:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 16:59:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 16:59:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:00:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:00:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:00:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:00:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:00:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:00:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:00:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:01:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:01:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:02:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:02:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:02:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:02:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:02:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:03:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:03:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 17:03:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:03:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 17:03:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:03:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:03:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:04:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:04:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:04:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:04:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:05:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:05:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:05:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:05:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:06:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:06:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:06:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:06:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:06:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:06:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:07:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:07:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:08:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:08:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:08:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:08:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:08:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:08:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:08:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:09:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:09:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:10:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:10:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:10:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:10:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:11:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:11:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:11:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:11:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:11:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:11:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:12:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:12:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:12:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 17:12:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 17:12:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:12:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:13:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:13:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:13:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:13:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:13:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:14:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:14:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:15:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:15:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:15:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:15:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:16:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:16:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:16:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:17:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 17:17:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 17:17:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:17:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:17:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:17:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:18:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:18:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:18:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:19:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:19:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:20:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:20:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:21:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:21:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:21:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:22:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:22:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:23:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:23:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:24:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:24:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:24:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:25:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:25:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:25:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:26:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:26:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:26:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:27:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:27:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:28:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:28:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:28:07 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 17:28:07 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 17:28:08 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 17:28:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:28:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:28:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:28:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:28:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:29:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:29:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:29:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:29:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:29:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:29:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:29:18 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 17:29:18 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 17:29:19 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 17:29:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:29:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:30:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:30:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:31:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:31:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:31:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:31:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:32:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:32:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:34:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:34:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:34:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:34:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:34:11 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 17:34:11 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 17:35:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:35:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:35:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 17:35:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:35:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 17:35:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:36:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:36:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:37:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:37:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:37:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:38:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:38:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:39:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:39:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:39:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:39:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:39:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:39:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:39:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:39:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:40:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:40:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:40:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:40:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:40:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:41:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:41:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:41:04 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 17:41:04 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 17:41:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:41:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:42:21 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 17:42:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:42:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 17:42:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:42:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:42:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:42:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:42:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:43:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 17:43:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:43:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:43:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:43:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:44:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:45:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:45:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:45:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 17:45:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:45:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 17:45:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:45:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:46:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:46:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:46:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:46:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:47:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:47:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:47:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:47:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:48:17 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 17:48:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:48:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:48:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 17:48:28 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 17:48:34 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 17:48:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:48:35 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 17:48:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:48:35 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 17:48:42 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 17:48:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:49:05 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 17:49:14 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 17:49:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:49:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:49:26 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 17:49:38 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 17:50:11 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 17:50:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:50:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:50:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:50:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:50:52 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 17:51:07 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 17:51:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:51:07 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 17:51:15 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 17:51:17 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 17:51:25 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 17:51:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:51:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:51:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:52:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:52:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:53:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:53:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:53:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:53:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:53:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:54:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:54:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:54:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:54:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:55:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:55:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:55:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:55:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:57:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:57:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:57:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:58:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:58:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:58:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:58:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:58:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:58:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:58:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:58:24 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 17:58:24 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 17:58:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:59:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:59:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 17:59:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 17:59:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 18:00:13 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 18:00:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:00:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:00:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:00:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:00:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:00:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:01:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:01:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:01:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:02:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:02:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:03:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:03:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:03:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:03:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:03:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:03:44 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 18:03:44 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:03:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:04:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:04:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 18:04:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:04:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:04:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:05:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:05:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:05:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:06:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:06:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:07:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:07:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:07:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:08:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:08:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:08:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:09:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:09:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:09:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:09:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:10:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:10:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:10:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:10:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:11:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:11:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:11:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:12:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:12:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:12:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:12:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:13:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:13:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:13:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:13:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:13:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:14:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:14:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:14:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:14:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:14:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:14:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:15:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:15:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:15:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:16:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:16:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:16:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:16:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:17:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:17:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:17:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:17:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:17:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:17:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:17:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:17:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:17:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:17:41 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 18:17:41 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:17:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:17:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:18:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:18:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 18:18:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 18:18:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:18:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 18:18:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 18:18:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:19:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:19:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:19:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:19:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:19:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:19:21 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:19:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:20:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:20:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:20:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:20:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:20:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:20:52 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 18:20:52 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 18:20:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:20:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 18:20:53 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 18:20:54 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 18:20:54 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 18:20:54 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 18:20:54 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 18:20:54 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 18:20:55 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 18:21:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 18:21:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:21:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:22:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:22:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:22:31 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 18:22:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:22:31 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 18:22:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:22:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:23:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:23:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:23:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:24:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:24:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:25:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:25:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:25:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:26:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:26:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:26:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:26:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:27:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:27:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:28:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:28:11 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 18:28:11 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 18:28:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:29:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:29:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:29:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:29:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:30:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:30:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:30:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:30:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:30:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:30:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:30:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:31:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:31:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:31:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:31:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:31:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:31:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:32:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:32:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:33:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:33:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 18:33:21 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 18:33:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:33:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:33:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:33:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:34:22 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 18:34:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:34:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:34:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:34:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:35:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:35:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:35:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:35:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:36:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:36:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:36:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:36:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:36:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:37:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:37:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:38:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:38:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:39:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:39:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:39:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:40:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:41:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:41:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:41:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:41:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:41:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:42:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:42:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:42:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:42:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:42:29 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:42:30 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 18:42:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:42:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:42:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:42:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:42:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:42:57 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:43:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:43:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:43:21 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 18:43:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:43:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:43:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:43:50 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 18:43:50 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 18:44:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:44:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:44:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:45:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:45:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:45:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:45:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:45:33 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 18:45:33 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:45:34 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:46:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:46:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:46:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:46:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:46:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:46:46 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-11-10 18:46:49 --> 404 Page Not Found: View_a/index
ERROR - 2025-11-10 18:46:50 --> 404 Page Not Found: Vie/index
ERROR - 2025-11-10 18:46:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:46:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:47:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:47:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:47:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:47:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:48:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:48:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:48:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:49:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:49:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:49:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:49:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:50:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:50:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:51:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:51:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:51:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:51:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:51:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:51:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:51:25 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:51:25 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 18:51:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:51:32 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:51:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:51:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:52:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:52:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:52:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:52:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:52:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:52:26 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 18:52:26 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 18:53:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:53:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:54:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:54:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:55:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:55:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-11-10 18:55:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-11-10 18:55:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-11-10 18:55:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-11-10 18:55:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 18:55:15 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-11-10 18:55:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:55:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:55:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:56:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:56:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:56:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:57:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:57:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:57:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:58:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:58:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 18:58:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:58:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:59:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:59:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:59:27 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 18:59:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:59:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:59:38 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 18:59:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:59:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:59:48 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 18:59:51 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 18:59:52 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 18:59:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 18:59:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:00:05 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 19:00:06 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 19:00:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:00:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:00:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:00:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 19:00:30 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 19:00:38 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 19:00:46 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 19:00:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:00:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:00:53 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 19:00:55 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 19:00:58 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 19:01:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:01:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:02:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:02:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:02:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:02:43 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 19:02:43 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 19:03:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:03:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:04:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:04:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:04:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:04:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:05:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:05:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:05:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:05:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:05:54 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 19:05:54 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 19:06:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:06:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:07:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:07:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:07:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:07:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:08:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:08:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:08:00 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 19:08:00 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 19:08:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:08:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:09:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:09:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:10:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:10:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:10:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:11:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:11:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:11:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:12:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:12:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:13:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:14:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:14:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:14:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:15:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:15:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:15:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:15:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:15:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:16:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:16:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:16:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:16:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:16:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:16:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:16:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:16:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:17:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:17:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:17:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:17:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:17:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:17:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:18:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:18:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:19:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:19:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:19:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:19:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:20:12 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 19:20:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:20:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:20:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:20:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:20:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:20:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:20:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:21:04 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 19:21:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:21:04 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 19:21:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:21:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:21:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:21:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:21:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:21:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:21:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:21:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:22:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:22:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:22:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:23:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:23:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:24:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:24:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:24:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:24:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:24:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:25:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 19:25:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:25:35 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 19:25:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:25:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 19:25:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 19:25:40 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 19:25:40 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 19:25:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 19:25:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 19:25:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:26:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:26:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:26:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:26:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:27:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:27:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:27:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:28:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:28:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:28:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:28:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:28:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:28:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:29:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:29:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:29:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:29:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:29:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:29:40 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 19:29:40 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 19:29:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:29:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:29:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:30:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:30:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:31:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:31:11 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 19:31:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:31:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:31:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:31:41 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 19:31:56 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 19:31:59 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 19:32:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 19:32:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 19:32:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:32:03 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 19:32:08 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 19:32:10 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 19:32:27 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 19:32:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:32:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:32:55 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 19:32:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:32:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:33:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:33:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:33:25 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 19:33:35 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 19:33:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:33:47 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 19:33:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:33:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:33:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:33:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:33:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:33:55 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 19:33:55 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 19:33:58 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 19:34:05 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 19:34:07 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 19:34:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:34:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:35:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:35:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:35:53 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 19:36:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:36:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:36:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:36:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:36:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:36:27 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-10 19:36:27 --> 404 Page Not Found: Administrator/index.php
ERROR - 2025-11-10 19:37:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:37:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:37:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 19:37:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:37:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 19:37:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:38:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:38:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:39:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:39:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:39:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:39:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:40:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:40:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:40:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:41:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:41:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:41:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:41:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:41:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:42:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:42:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:42:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:42:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:42:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:42:52 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 19:43:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:43:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:43:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:43:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:44:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 19:44:42 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 19:44:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:44:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:44:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:44:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:44:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:45:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:45:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:45:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:45:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:45:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:46:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:46:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:46:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:46:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:46:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:47:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:47:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:47:11 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 19:47:21 --> 404 Page Not Found: Wp_json/index
ERROR - 2025-11-10 19:48:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:48:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:48:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:48:17 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 19:48:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:49:09 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 19:49:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:49:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:50:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:50:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:50:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:50:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:51:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:51:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:51:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:52:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:52:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:52:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:52:52 --> 404 Page Not Found: 15/index.php
ERROR - 2025-11-10 19:53:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:53:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:54:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:54:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:54:45 --> 404 Page Not Found: 15/wp_login.php
ERROR - 2025-11-10 19:55:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:55:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:55:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:55:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:55:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:56:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:56:30 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 19:56:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:56:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:57:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 19:58:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:58:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:58:50 --> 404 Page Not Found: 16/index.php
ERROR - 2025-11-10 19:59:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:59:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 19:59:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:00:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:00:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:00:44 --> 404 Page Not Found: 16/wp_login.php
ERROR - 2025-11-10 20:01:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:01:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:01:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:02:13 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 20:02:13 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 20:02:13 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 20:02:13 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 20:02:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:02:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:02:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:02:26 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 20:02:26 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:02:27 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:02:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:02:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:02:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:02:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:02:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:02:37 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 20:02:37 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 20:02:37 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:02:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:02:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:02:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:03:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:03:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:03:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:03:25 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 20:03:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:03:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:04:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:04:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:04:32 --> 404 Page Not Found: 17/index.php
ERROR - 2025-11-10 20:04:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:04:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:04:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:05:37 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 20:05:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:05:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:05:48 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 20:06:09 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 20:06:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:06:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:06:14 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:06:14 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 20:06:18 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 20:06:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:06:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:06:24 --> 404 Page Not Found: 17/wp_login.php
ERROR - 2025-11-10 20:06:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:06:33 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 20:06:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:06:48 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 20:06:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:06:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:07:12 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 20:07:23 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 20:07:27 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 20:07:32 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 20:07:49 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 20:08:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:08:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:08:08 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 20:08:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:08:11 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:08:12 --> Severity: Warning --> Undefined array key "nama_foto" /var/www/html/application/controllers/Main.php 173
ERROR - 2025-11-10 20:08:12 --> Severity: Warning --> Undefined array key "isi_foto" /var/www/html/application/controllers/Main.php 174
ERROR - 2025-11-10 20:08:12 --> Severity: Warning --> Undefined array key "url_image" /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 20:08:12 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 20:08:12 --> Severity: Warning --> Undefined array key "tanggal_posting" /var/www/html/application/views/foto_tunggal.php 123
ERROR - 2025-11-10 20:08:12 --> Severity: Warning --> Undefined array key -1 /var/www/html/application/helpers/tgl_indo_helper.php 18
ERROR - 2025-11-10 20:08:12 --> Severity: Warning --> Undefined array key "hits" /var/www/html/application/views/foto_tunggal.php 140
ERROR - 2025-11-10 20:08:17 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 20:08:41 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 20:09:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:09:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:09:24 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:09:26 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:10:09 --> 404 Page Not Found: 18/index.php
ERROR - 2025-11-10 20:10:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:10:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:10:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:11:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:11:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:11:20 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:12:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:12:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:12:07 --> 404 Page Not Found: 18/wp_login.php
ERROR - 2025-11-10 20:12:24 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:12:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:12:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:12:25 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-10 20:12:26 --> 404 Page Not Found: Administrator/index.php
ERROR - 2025-11-10 20:12:28 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:12:30 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:12:31 --> 404 Page Not Found: Wp_admin/index
ERROR - 2025-11-10 20:13:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:13:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:13:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:14:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:14:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:14:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:14:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:14:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:15:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:15:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:15:52 --> 404 Page Not Found: 19/index.php
ERROR - 2025-11-10 20:16:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:16:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:16:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:16:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:16:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:17:07 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:17:46 --> 404 Page Not Found: 19/wp_login.php
ERROR - 2025-11-10 20:17:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:17:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:18:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:18:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:18:48 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:19:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:19:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:19:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:20:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:20:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:20:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:20:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:21:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:21:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:21:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:21:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:21:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:21:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:21:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:21:58 --> 404 Page Not Found: 20/index.php
ERROR - 2025-11-10 20:22:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:22:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:22:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:23:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:23:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:23:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:23:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:23:50 --> 404 Page Not Found: 20/wp_login.php
ERROR - 2025-11-10 20:24:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:24:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:24:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:24:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:24:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:24:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:25:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:25:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:25:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:25:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:25:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:25:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:25:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:26:00 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:26:00 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 20:26:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:26:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:26:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:26:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:26:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:26:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:26:41 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 20:26:41 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:26:42 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:26:42 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:26:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:26:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:26:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:27:11 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 20:27:11 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-11-10 20:27:31 --> 404 Page Not Found: 2015/index.php
ERROR - 2025-11-10 20:27:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:27:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:28:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:28:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:28:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:29:21 --> 404 Page Not Found: 2015/wp_login.php
ERROR - 2025-11-10 20:29:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:29:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:31:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:31:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:31:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:32:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:32:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:32:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:33:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:33:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:33:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:33:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:33:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:33:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:34:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:34:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:34:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:34:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:35:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:35:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:35:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:36:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:36:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:36:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:37:29 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:37:29 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:37:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:37:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:38:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:38:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:38:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:39:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:39:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:39:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:39:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:39:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:39:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:39:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:39:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:39:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:39:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:39:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:39:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:40:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:40:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:40:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:41:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:41:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:41:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:41:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:41:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:41:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:41:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:42:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:29 --> 404 Page Not Found: Img/background
ERROR - 2025-11-10 20:42:34 --> 404 Page Not Found: Img/logo
ERROR - 2025-11-10 20:42:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:42:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:42:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:43:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:43:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:43:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:44:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:44:06 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:44:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:44:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:44:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:44:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:44:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:44:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:44:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:44:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:44:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:44:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:45:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:45:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:45:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:45:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:45:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:46:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:46:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:46:02 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 20:46:02 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:46:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:46:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:46:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:46:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:46:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:46:44 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 20:46:44 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:47:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:47:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:47:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:47:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:48:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:48:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:49:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:49:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:49:11 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:49:11 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 20:49:14 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:49:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:49:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:49:15 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 20:49:15 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 20:49:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 20:49:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 20:49:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:49:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:50:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:50:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:50:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:50:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:51:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:51:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:51:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:51:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:51:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:52:08 --> Severity: error --> Exception: Too few arguments to function Profil::satker(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Profil.php 20
ERROR - 2025-11-10 20:52:27 --> Severity: error --> Exception: Too few arguments to function Profil::satker(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Profil.php 20
ERROR - 2025-11-10 20:52:40 --> Severity: error --> Exception: Too few arguments to function Profil::satker(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Profil.php 20
ERROR - 2025-11-10 20:52:52 --> Severity: error --> Exception: Too few arguments to function Profil::satker(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Profil.php 20
ERROR - 2025-11-10 20:52:58 --> Severity: error --> Exception: Too few arguments to function Profil::satker(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Profil.php 20
ERROR - 2025-11-10 20:53:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:53:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:53:01 --> Severity: error --> Exception: Too few arguments to function Profil::satker(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Profil.php 20
ERROR - 2025-11-10 20:53:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:53:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:53:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:53:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:53:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:54:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:54:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 20:54:17 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-11-10 20:54:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:55:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:55:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:55:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:55:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:55:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:55:44 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 20:56:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:56:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:56:25 --> 404 Page Not Found: Read/index
ERROR - 2025-11-10 20:56:36 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 20:56:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:56:47 --> 404 Page Not Found: Read/index
ERROR - 2025-11-10 20:56:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:57:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:57:10 --> 404 Page Not Found: Read/index
ERROR - 2025-11-10 20:57:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:57:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:57:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:57:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:57:32 --> 404 Page Not Found: Read/index
ERROR - 2025-11-10 20:58:00 --> 404 Page Not Found: Read/index
ERROR - 2025-11-10 20:58:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 20:58:26 --> 404 Page Not Found: Read/index
ERROR - 2025-11-10 20:58:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:58:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:59:06 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-11-10 20:59:23 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-11-10 20:59:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:59:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:59:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:59:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:59:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:59:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 20:59:59 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-11-10 21:00:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:00:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:00:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:00:37 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-11-10 21:00:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:00:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:00:52 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 21:01:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:01:38 --> Severity: error --> Exception: Too few arguments to function Informasisertamerta::read(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Informasisertamerta.php 25
ERROR - 2025-11-10 21:01:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:01:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:02:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 21:02:03 --> 404 Page Not Found: View_foto/index
ERROR - 2025-11-10 21:02:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:02:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:02:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:02:29 --> 404 Page Not Found: View_foto/index
ERROR - 2025-11-10 21:02:49 --> 404 Page Not Found: View_video/index
ERROR - 2025-11-10 21:02:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:02:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:02:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:02:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:02:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:03:03 --> 404 Page Not Found: View_video/index
ERROR - 2025-11-10 21:03:15 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:03:21 --> 404 Page Not Found: View_video/index
ERROR - 2025-11-10 21:03:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:03:36 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:03:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:03:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:03:42 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 21:03:42 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 21:03:43 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 21:04:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:04:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:04:01 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:04:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 21:04:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:04:17 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:04:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:04:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:04:38 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:04:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:04:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:04:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:04:46 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-10 21:04:47 --> 404 Page Not Found: Administrator/index.php
ERROR - 2025-11-10 21:05:06 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:05:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:05:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:05:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:05:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:05:43 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:06:03 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:06:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:06:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:06:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:06:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:06:22 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:06:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:06:48 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:06:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:06:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:06:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:06:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:07:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:07:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:07:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:07:32 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:07:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:07:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:07:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:07:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:08:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:08:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:08:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:08:17 --> 404 Page Not Found: Seminar/laporan
ERROR - 2025-11-10 21:08:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:08:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:08:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:08:22 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 21:08:22 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 21:08:23 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 21:08:25 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:08:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:08:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:08:31 --> 404 Page Not Found: Seminar/laporan
ERROR - 2025-11-10 21:08:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:08:49 --> 404 Page Not Found: Seminar/laporan
ERROR - 2025-11-10 21:08:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:09:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:09:02 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:09:12 --> 404 Page Not Found: Seminar/laporan
ERROR - 2025-11-10 21:09:22 --> 404 Page Not Found: Seminar/laporan
ERROR - 2025-11-10 21:09:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:09:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:09:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:09:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:09:34 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:09:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:09:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:09:56 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:10:10 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:10:31 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:10:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:10:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:11:00 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:11:28 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:11:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:11:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:11:56 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:12:45 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:12:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:12:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:13:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:13:21 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:13:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:13:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:13:47 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:13:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:13:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:14:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:14:14 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:14:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:14:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:14:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:14:34 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 21:14:34 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 21:14:34 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 21:14:34 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 21:14:34 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 21:14:34 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 21:14:34 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 21:14:34 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 21:14:35 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 21:14:35 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 21:14:35 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 21:14:35 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 21:14:35 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 21:14:35 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 21:14:35 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 21:14:35 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 21:14:42 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:14:57 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 21:14:57 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 21:14:57 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 21:14:57 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 21:15:03 --> Severity: Warning --> Undefined array key "pagination" /var/www/html/application/controllers/Rumahsakit.php 66
ERROR - 2025-11-10 21:15:03 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Rumahsakit.php 66
ERROR - 2025-11-10 21:15:03 --> Severity: Warning --> Undefined array key "data" /var/www/html/application/views/rumahsakit.php 119
ERROR - 2025-11-10 21:15:03 --> Severity: Warning --> foreach() argument must be of type array|object, null given /var/www/html/application/views/rumahsakit.php 119
ERROR - 2025-11-10 21:15:05 --> Severity: Warning --> Undefined array key "pagination" /var/www/html/application/controllers/Rumahsakit.php 66
ERROR - 2025-11-10 21:15:05 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Rumahsakit.php 66
ERROR - 2025-11-10 21:15:05 --> Severity: Warning --> Undefined array key "data" /var/www/html/application/views/rumahsakit.php 119
ERROR - 2025-11-10 21:15:05 --> Severity: Warning --> foreach() argument must be of type array|object, null given /var/www/html/application/views/rumahsakit.php 119
ERROR - 2025-11-10 21:15:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:15:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:15:06 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Rumahsakit.php 66
ERROR - 2025-11-10 21:15:06 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Rumahsakit.php 66
ERROR - 2025-11-10 21:15:12 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:15:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:15:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:15:40 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 21:15:41 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 21:15:42 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:15:42 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:15:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:15:43 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 21:15:43 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 21:15:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:15:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:15:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:15:49 --> 404 Page Not Found: Sites/default
ERROR - 2025-11-10 21:15:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:16:04 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:16:04 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:16:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:16:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:16:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:16:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:17:08 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:17:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:17:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:18:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:18:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:18:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:18:13 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:18:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:18:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:19:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:19:25 --> 404 Page Not Found: 
ERROR - 2025-11-10 21:19:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:19:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:19:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:19:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:19:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:20:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:20:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:21:29 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 21:21:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:21:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:22:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:23:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:23:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:23:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:23:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:23:06 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 21:23:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:23:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:24:02 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 21:24:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:24:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:24:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:24:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:24:49 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:24:49 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 21:24:49 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 21:24:51 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 21:24:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:24:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:25:19 --> 404 Page Not Found: Sites/default
ERROR - 2025-11-10 21:25:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:25:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:25:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:26:04 --> 404 Page Not Found: Sites/default
ERROR - 2025-11-10 21:26:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:26:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:27:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:27:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:27:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:27:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:27:52 --> 404 Page Not Found: Sites/default
ERROR - 2025-11-10 21:27:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:27:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:28:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:28:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:28:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:28:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:28:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:28:39 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 21:28:39 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 21:29:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:29:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:29:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:29:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:30:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:30:19 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:30:20 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 21:30:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:30:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:30:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:30:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:30:38 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 21:30:39 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 21:30:41 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:30:43 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 21:30:53 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:30:54 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 21:30:59 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 21:31:08 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 21:31:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:31:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:31:15 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:31:18 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 21:31:20 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 21:31:21 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 21:31:25 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:31:27 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:31:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:31:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:31:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:31:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:32:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:32:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:32:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:32:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:32:51 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:33:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:33:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:33:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:33:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:33:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:33:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:33:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:33:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:33:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:33:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:34:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:34:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:34:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:34:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:34:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:34:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:35:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:35:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:35:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:35:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:35:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:35:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:36:20 --> 404 Page Not Found: _/index
ERROR - 2025-11-10 21:36:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:36:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:37:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:38:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:38:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:38:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:38:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:38:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:39:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:39:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:40:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:40:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:40:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:41:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:41:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:41:28 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 21:41:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:41:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:41:46 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 21:42:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:42:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:43:13 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 21:43:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:43:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:43:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:43:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:43:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:43:53 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:43:54 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 21:43:55 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 21:43:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:43:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:44:02 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:44:03 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 21:44:09 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:44:11 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 21:44:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:44:22 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 21:44:27 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 21:44:28 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:44:30 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 21:44:36 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 21:44:38 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:44:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:44:50 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:44:54 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:45:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:45:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:45:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:45:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:46:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:46:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:46:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:46:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:46:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:46:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:47:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:47:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:48:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:48:38 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 21:48:38 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 21:48:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:48:38 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:49:02 --> 404 Page Not Found: Unduhan/fileunduhan_16626
ERROR - 2025-11-10 21:49:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:49:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:49:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:49:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:49:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:49:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:49:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:50:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:50:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:50:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:50:21 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:50:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:50:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:50:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:50:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:50:25 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 21:50:26 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 21:50:29 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:50:29 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 21:50:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:50:53 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:50:57 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 21:50:58 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 21:50:59 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:51:05 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 21:51:08 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:51:08 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 21:51:13 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 21:51:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:51:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:51:18 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 21:51:20 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:51:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:51:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:51:28 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 21:51:30 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 21:51:30 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:51:31 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:51:35 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:51:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:51:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:51:59 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 21:52:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:52:09 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 21:52:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:52:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:52:33 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:52:39 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 21:52:47 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:52:51 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 21:53:02 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 21:53:06 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 21:53:09 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:53:15 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 21:53:21 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 21:53:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:53:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:53:31 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:53:36 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:54:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:54:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:54:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:55:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:55:35 --> 404 Page Not Found: Jenis_dan_fungsi_enzim_pencernaan/index
ERROR - 2025-11-10 21:55:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:55:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:55:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:56:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:56:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:57:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:57:38 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:57:47 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 21:57:50 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 21:57:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:57:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:57:52 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:57:54 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 21:57:59 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:58:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:58:02 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 21:58:04 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 21:58:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:58:28 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 21:58:34 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 21:58:37 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 21:58:40 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 21:58:42 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 21:58:51 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 21:58:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:58:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 21:59:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 21:59:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 21:59:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 22:00:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:00:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:01:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:01:04 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:02:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:02:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:02:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 22:02:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:02:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 22:02:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/controllers/Main.php 175
ERROR - 2025-11-10 22:03:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:03:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:03:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:03:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:04:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:04:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:04:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:04:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:04:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:04:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:04:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:05:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:05:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:06:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:06:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:06:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:06:49 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 22:06:59 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 22:07:38 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 22:07:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:07:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:07:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:07:46 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 22:07:49 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 22:08:04 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 22:08:12 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:08:14 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 22:08:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 22:08:38 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 22:08:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:08:45 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:08:47 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 22:09:14 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 22:09:18 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 22:09:26 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 22:09:40 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 22:09:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:09:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:10:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:10:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:10:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:10:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:11:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:11:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 22:11:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 22:11:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:12:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:12:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:12:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:12:27 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:12:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:13:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:13:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:13:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:14:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:14:11 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 22:14:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:14:11 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 22:14:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:14:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:14:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:14:55 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 22:14:55 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 22:15:09 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:15:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:15:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:15:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:15:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:15:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:15:30 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:15:30 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 22:15:30 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:16:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:16:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:16:24 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 22:16:24 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:16:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:16:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:16:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:16:33 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:16:33 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:16:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:16:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:16:45 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:16:45 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 22:17:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:17:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:17:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:17:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:17:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:17:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:18:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:18:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:18:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:19:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:19:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:19:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:19:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:20:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:20:01 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 22:20:11 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 22:20:29 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 22:20:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:20:44 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 22:20:47 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 22:20:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:20:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:20:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:20:54 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 22:21:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:21:14 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 22:21:25 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 22:21:45 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 22:21:52 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 22:21:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:21:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:22:00 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 22:22:11 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 22:22:15 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 22:22:23 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 22:22:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:22:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:22:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:22:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:22:27 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:22:36 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 22:22:51 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:23:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:23:01 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:23:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:23:15 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:24:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:24:07 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:25:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:25:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:25:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:25:21 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:26:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:26:18 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:26:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:26:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:26:37 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 22:26:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:26:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:26:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:27:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:27:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:28:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:28:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:28:57 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:29:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:29:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:30:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:30:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:30:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:31:36 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-10 22:31:37 --> 404 Page Not Found: Administrator/index.php
ERROR - 2025-11-10 22:31:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:31:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:32:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:32:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:32:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:32:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:33:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:33:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:34:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:34:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:34:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:34:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:35:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:16 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:35:16 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 22:35:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:25 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 22:35:25 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:35:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:35:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:36:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:36:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:36:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:36:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:37:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:37:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 22:37:09 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 22:37:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:37:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:37:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:37:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:37:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:38:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:38:04 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:38:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:38:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:39:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:39:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:39:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:40:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:40:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:40:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:41:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:41:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:41:42 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:41:51 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:41:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:41:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:41:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:41:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:42:42 --> 404 Page Not Found: Viewartikel/179
ERROR - 2025-11-10 22:42:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:42:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:43:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:43:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:44:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:44:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:44:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:44:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:44:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:46:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:46:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:46:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:47:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:47:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:47:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:48:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:48:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:49:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:49:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:49:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:49:44 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:49:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:50:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:50:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:51:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:51:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:52:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:52:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 22:52:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:52:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:52:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:52:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:52:54 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 22:52:54 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:53:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:53:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:53:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:53:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:53:59 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 22:53:59 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 22:54:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:54:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:55:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:55:58 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:56:23 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 22:57:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:57:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:58:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:58:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:58:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:58:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:59:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 22:59:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:00:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:00:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:00:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:01:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:01:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:02:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:02:32 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:03:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:03:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:03:12 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:03:13 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:03:26 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:03:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:03:37 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:04:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:04:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:04:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:05:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:05:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:05:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:05:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:05:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:05:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:05:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:05:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:05:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:06:03 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-10 23:06:04 --> 404 Page Not Found: Administrator/index.php
ERROR - 2025-11-10 23:06:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:06:41 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:06:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:06:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:06:55 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:07:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:07:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:08:21 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 23:08:26 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 23:08:31 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 23:08:34 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 23:08:44 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 23:08:46 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 23:08:47 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 23:08:52 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:08:54 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 23:08:57 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 23:09:00 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 23:09:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:09:05 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 23:09:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:09:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:09:11 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:09:15 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 23:09:19 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 23:09:22 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 23:09:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:09:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:09:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:09:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:09:54 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:09:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:09:54 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:10:10 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 23:10:11 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-11-10 23:10:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:10:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:10:14 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-11-10 23:10:15 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 23:10:19 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-11-10 23:10:21 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 23:10:29 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-11-10 23:10:33 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-11-10 23:10:34 --> 404 Page Not Found: Installphp/index
ERROR - 2025-11-10 23:10:36 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-11-10 23:10:40 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-11-10 23:10:42 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-11-10 23:10:43 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-11-10 23:10:46 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-11-10 23:11:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:11:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:11:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:11:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:11:37 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:12:01 --> Invalid propinsi data at index: status
ERROR - 2025-11-10 23:12:01 --> Invalid propinsi data at index: message
ERROR - 2025-11-10 23:12:01 --> Invalid propinsi data at index: pagination
ERROR - 2025-11-10 23:12:01 --> Invalid propinsi data at index: data
ERROR - 2025-11-10 23:12:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:12:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:12:40 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:12:41 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-11-10 23:12:41 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-11-10 23:12:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:13:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:13:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:13:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:13:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:13:50 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:13:52 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:13:55 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:14:09 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:14:15 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:14:29 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:14:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:14:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:14:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:15:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:15:11 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:15:11 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:15:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:15:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:15:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:15:48 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-11-10 23:16:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:16:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:16:46 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:17:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:17:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:17:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:17:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:17:44 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:17:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:17:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:17:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:17:52 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:18:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:18:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:19:07 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:19:54 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:20:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:20:03 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:21:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:21:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:21:05 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:21:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:21:07 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:21:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:21:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:21:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:21:24 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:21:25 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:21:25 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:21:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:21:54 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:21:57 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:21:57 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:22:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:22:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:22:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:22:19 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:22:20 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:22:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:22:25 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:22:25 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-11-10 23:22:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:22:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:22:26 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-11-10 23:22:27 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-11-10 23:22:27 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-11-10 23:22:27 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-11-10 23:22:28 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-11-10 23:22:28 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-11-10 23:22:28 --> 404 Page Not Found: 2018/wp_includes
ERROR - 2025-11-10 23:22:29 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-11-10 23:22:29 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-11-10 23:22:29 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-11-10 23:22:30 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-11-10 23:22:30 --> 404 Page Not Found: Media/wp_includes
ERROR - 2025-11-10 23:22:30 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-11-10 23:22:31 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-11-10 23:22:31 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-11-10 23:22:31 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-11-10 23:23:14 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-11-10 23:23:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:23:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:24:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:24:27 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:25:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:25:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:25:23 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:25:23 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:25:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:25:31 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:25:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:25:48 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:26:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:26:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:26:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:26:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:27:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:27:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:27:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:28:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:28:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:28:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:28:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:29:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:29:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:30:26 --> 404 Page Not Found: Administrator/index
ERROR - 2025-11-10 23:30:27 --> 404 Page Not Found: Administrator/index.php
ERROR - 2025-11-10 23:30:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:30:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:30:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:32:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:32:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:32:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:33:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:33:10 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:33:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:34:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:34:15 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:34:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:35:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:35:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:36:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:36:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:36:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:36:23 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:36:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:36:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:37:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:37:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:38:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:38:42 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:39:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:39:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:39:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:39:29 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:39:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:39:47 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:40:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:09 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:40:53 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:41:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:41:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:41:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:41:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:42:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:43:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:43:05 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:43:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:43:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:43:43 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:44:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:44:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:44:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:44:11 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:45:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:45:06 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:45:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:45:16 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:45:50 --> 404 Page Not Found: Apple_touch_icon_152x152_precomposedpng/index
ERROR - 2025-11-10 23:45:51 --> 404 Page Not Found: Apple_touch_icon_152x152png/index
ERROR - 2025-11-10 23:45:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:45:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:46:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:46:22 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:47:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:47:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:48:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:48:34 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:48:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:48:39 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:48:41 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:48:41 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:49:03 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:49:03 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:49:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:49:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:49:40 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:49:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:49:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:49:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:50:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:50:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:50:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:50:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:50:34 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:50:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:50:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:50:44 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:51:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:51:50 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:51:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:51:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:52:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:52:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:52:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:53:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:53:17 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:53:18 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:53:18 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:53:20 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:53:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:54:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:54:02 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:54:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:54:17 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:54:17 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:54:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:54:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:55:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:55:08 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:56:13 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:56:14 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:56:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:56:28 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:56:57 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-11-10 23:56:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:56:57 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:56:58 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:56:58 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:57:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:57:16 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:57:16 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:57:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:57:20 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:57:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-11-10 23:57:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:57:35 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:58:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:58:26 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:58:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:58:36 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:58:36 --> 404 Page Not Found: Img/imgbelumupload.jpg
ERROR - 2025-11-10 23:58:36 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:58:37 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:58:38 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-11-10 23:58:38 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-11-10 23:58:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-11-10 23:58:38 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-11-10 23:59:17 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-11-10 23:59:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
ERROR - 2025-11-10 23:59:30 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/beranda.php 699
