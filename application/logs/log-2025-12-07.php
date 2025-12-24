<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-12-07 00:00:13 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-12-07 00:00:13 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-12-07 00:00:13 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-12-07 00:00:14 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-12-07 00:00:49 --> Invalid propinsi data at index: status
ERROR - 2025-12-07 00:00:49 --> Invalid propinsi data at index: message
ERROR - 2025-12-07 00:00:49 --> Invalid propinsi data at index: pagination
ERROR - 2025-12-07 00:00:49 --> Invalid propinsi data at index: data
ERROR - 2025-12-07 00:01:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:01:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:05:46 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 00:05:46 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 00:10:24 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 00:10:24 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 00:10:24 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 00:10:24 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 00:10:24 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 00:10:24 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 00:10:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:11:16 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 00:11:16 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 00:11:30 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 00:11:31 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 00:11:31 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 00:11:31 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 00:11:31 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 00:11:31 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 00:12:34 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 00:12:34 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 00:12:34 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 00:14:37 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 00:14:37 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 00:14:37 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 00:15:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:16:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:16:52 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 00:16:53 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 00:16:53 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 00:17:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:18:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:18:56 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 00:18:56 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 00:18:56 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 00:19:38 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 00:19:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:19:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 00:20:53 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 00:20:54 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 00:20:54 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 00:25:32 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 00:25:33 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 00:25:33 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 00:27:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:27:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:32:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:35:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:35:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:49:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:49:58 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 00:49:58 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 00:52:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:56:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 00:58:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:00:56 --> 404 Page Not Found: Ip/index
ERROR - 2025-12-07 01:00:56 --> 404 Page Not Found: Ip/index
ERROR - 2025-12-07 01:00:56 --> 404 Page Not Found: Ip/index
ERROR - 2025-12-07 01:00:56 --> 404 Page Not Found: Ip/index
ERROR - 2025-12-07 01:00:57 --> 404 Page Not Found: Ip/index
ERROR - 2025-12-07 01:00:57 --> 404 Page Not Found: Ip/index
ERROR - 2025-12-07 01:01:52 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 01:01:52 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 01:01:52 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 01:02:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:08:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:13:15 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 01:13:16 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 01:18:54 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 01:18:55 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 01:19:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:21:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:21:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:21:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:23:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:24:20 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 01:24:20 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 01:25:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:29:04 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 01:42:59 --> Severity: Warning --> Undefined array key "nama_foto" /var/www/html/application/controllers/Main.php 173
ERROR - 2025-12-07 01:42:59 --> Severity: Warning --> Undefined array key "isi_foto" /var/www/html/application/controllers/Main.php 174
ERROR - 2025-12-07 01:42:59 --> Severity: Warning --> Undefined array key "url_image" /var/www/html/application/controllers/Main.php 175
ERROR - 2025-12-07 01:42:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Main.php 175
ERROR - 2025-12-07 01:42:59 --> Severity: Warning --> Undefined array key "tanggal_posting" /var/www/html/application/views/foto_tunggal.php 123
ERROR - 2025-12-07 01:42:59 --> Severity: Warning --> Undefined array key -1 /var/www/html/application/helpers/tgl_indo_helper.php 18
ERROR - 2025-12-07 01:42:59 --> Severity: Warning --> Undefined array key "hits" /var/www/html/application/views/foto_tunggal.php 140
ERROR - 2025-12-07 01:44:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-12-07 01:47:02 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-12-07 01:48:08 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 01:50:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 01:56:21 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 01:56:22 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 01:57:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 02:04:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 02:05:16 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 02:05:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 02:05:16 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 02:05:47 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 02:14:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 02:14:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 02:14:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 02:15:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 02:15:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 02:16:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 02:18:55 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 02:18:56 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 02:18:56 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 02:18:56 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 02:18:56 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 02:18:56 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 02:22:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 02:22:46 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 02:22:49 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 02:30:07 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 02:31:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 02:31:27 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 02:33:31 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 02:41:42 --> Invalid propinsi data at index: status
ERROR - 2025-12-07 02:41:42 --> Invalid propinsi data at index: message
ERROR - 2025-12-07 02:41:42 --> Invalid propinsi data at index: pagination
ERROR - 2025-12-07 02:41:42 --> Invalid propinsi data at index: data
ERROR - 2025-12-07 02:54:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 03:05:07 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 03:05:08 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 03:05:08 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 03:09:21 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-12-07 03:09:39 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-12-07 03:09:45 --> 404 Page Not Found: Defaultsphp/index
ERROR - 2025-12-07 03:09:57 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-12-07 03:10:04 --> 404 Page Not Found: Wp_admin/user
ERROR - 2025-12-07 03:10:13 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-12-07 03:10:16 --> 404 Page Not Found: Wp_includes/install.php
ERROR - 2025-12-07 03:10:48 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-12-07 03:10:51 --> 404 Page Not Found: Installphp/index
ERROR - 2025-12-07 03:10:54 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 03:11:18 --> 404 Page Not Found: Wp_content/uploads
ERROR - 2025-12-07 03:11:44 --> 404 Page Not Found: Wp_admin/install.php
ERROR - 2025-12-07 03:12:21 --> 404 Page Not Found: Aboutphp/index
ERROR - 2025-12-07 03:12:33 --> 404 Page Not Found: Simplephp/index
ERROR - 2025-12-07 03:12:41 --> 404 Page Not Found: Dropdownphp/index
ERROR - 2025-12-07 03:22:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 03:28:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 03:35:16 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 03:35:16 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 03:37:46 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-12-07 03:41:29 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 03:45:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 03:45:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 03:45:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 03:58:51 --> 404 Page Not Found: 
ERROR - 2025-12-07 03:58:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 03:59:21 --> 404 Page Not Found: 
ERROR - 2025-12-07 04:01:36 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 04:01:48 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 04:01:48 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 04:01:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 04:18:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 04:21:20 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 04:24:02 --> 404 Page Not Found: 
ERROR - 2025-12-07 04:24:16 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 04:24:31 --> 404 Page Not Found: 
ERROR - 2025-12-07 04:24:54 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 04:26:23 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 04:32:22 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 04:32:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 04:34:53 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 04:34:53 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 04:35:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 04:35:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 04:38:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 04:40:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 04:41:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 04:45:46 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 04:46:09 --> 404 Page Not Found: Lakip_files/direktorat_fasilitas_pelayanan_kesehatan_rak_2020.pdf
ERROR - 2025-12-07 04:47:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:07:00 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 05:07:48 --> Invalid propinsi data at index: status
ERROR - 2025-12-07 05:07:48 --> Invalid propinsi data at index: message
ERROR - 2025-12-07 05:07:48 --> Invalid propinsi data at index: pagination
ERROR - 2025-12-07 05:07:48 --> Invalid propinsi data at index: data
ERROR - 2025-12-07 05:07:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:08:04 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 05:11:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:23:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:29:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:31:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:31:11 --> 404 Page Not Found: Lakip_files/direktorat_fasilitas_pelayanan_kesehatan_alokasi_realisasi_2020.pdf
ERROR - 2025-12-07 05:32:53 --> 404 Page Not Found: Lakip_files/Laporan%20realisasi%20anggaran.pdf
ERROR - 2025-12-07 05:33:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:42:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:43:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:48:43 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 05:54:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:56:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 05:59:49 --> 404 Page Not Found: 
ERROR - 2025-12-07 06:02:34 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 06:02:34 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 06:02:34 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 06:02:34 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 06:02:34 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 06:02:34 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 06:02:56 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 06:02:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:06:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:10:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:11:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:14:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:18:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:18:21 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 06:18:22 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 06:24:12 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 06:24:12 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 06:24:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 06:24:12 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 06:25:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:26:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:28:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:28:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:28:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 06:28:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 06:30:17 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 06:47:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:51:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 06:54:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:03:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:04:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:04:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:05:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:05:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:11:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:11:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:13:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:14:09 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 07:14:09 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 07:15:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:16:33 --> 404 Page Not Found: Unduhan/fileunduhan_1660894
ERROR - 2025-12-07 07:17:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:17:55 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 07:17:55 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 07:17:55 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 07:17:55 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 07:21:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:22:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:23:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:24:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 07:24:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 07:24:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:30:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:30:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 07:30:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 07:33:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:33:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 07:33:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:33:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 07:33:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:34:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:43:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:45:27 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 07:45:27 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 07:45:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:53:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:54:06 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 07:54:06 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 07:54:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 07:54:06 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 07:54:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:54:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:56:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:58:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:58:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 07:59:29 --> 404 Page Not Found: Blog/robots.txt
ERROR - 2025-12-07 07:59:29 --> 404 Page Not Found: Blog/index
ERROR - 2025-12-07 07:59:29 --> 404 Page Not Found: Wordpress/index
ERROR - 2025-12-07 07:59:29 --> 404 Page Not Found: Wp/index
ERROR - 2025-12-07 08:01:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:02:10 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-12-07 08:02:10 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-12-07 08:02:10 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-12-07 08:02:10 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-12-07 08:02:10 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-12-07 08:02:10 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-12-07 08:02:10 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-12-07 08:02:10 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-12-07 08:02:11 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-12-07 08:02:11 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-12-07 08:02:11 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-12-07 08:02:11 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-12-07 08:02:11 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-12-07 08:02:11 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-12-07 08:02:11 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-12-07 08:02:11 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-12-07 08:03:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:03:57 --> Invalid propinsi data at index: status
ERROR - 2025-12-07 08:03:57 --> Invalid propinsi data at index: message
ERROR - 2025-12-07 08:03:57 --> Invalid propinsi data at index: pagination
ERROR - 2025-12-07 08:03:57 --> Invalid propinsi data at index: data
ERROR - 2025-12-07 08:05:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:06:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:07:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 08:07:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:07:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 08:12:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:13:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:17:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:18:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:20:50 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 08:21:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:21:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:24:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:24:56 --> 404 Page Not Found: Blog/robots.txt
ERROR - 2025-12-07 08:24:57 --> 404 Page Not Found: Blog/index
ERROR - 2025-12-07 08:24:57 --> 404 Page Not Found: Wordpress/index
ERROR - 2025-12-07 08:24:57 --> 404 Page Not Found: Wp/index
ERROR - 2025-12-07 08:25:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:27:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:28:08 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 08:28:09 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 08:28:09 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 08:28:09 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-12-07 08:28:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-12-07 08:30:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:32:16 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 08:32:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:32:16 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 08:33:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:33:11 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 08:33:11 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 08:33:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:35:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:35:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:37:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:39:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:39:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:41:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:46:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-12-07 08:46:43 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-12-07 08:46:44 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-12-07 08:46:44 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-12-07 08:46:44 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-12-07 08:46:44 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-12-07 08:46:44 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-12-07 08:47:01 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-12-07 08:47:02 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-12-07 08:49:26 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-12-07 08:49:26 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-12-07 08:49:27 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-12-07 08:50:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:50:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:52:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:55:29 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 08:55:30 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 08:55:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 08:55:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 08:56:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:57:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:59:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:59:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:59:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 08:59:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:01:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:03:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 09:03:37 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 09:03:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:04:27 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 09:04:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 09:04:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:05:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:05:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:06:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:07:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:08:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:09:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:09:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:10:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:12:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:12:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:16:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:17:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:17:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:19:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:20:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:21:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:21:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:21:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:22:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:24:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:25:49 --> 404 Page Not Found: Tel:02518324024/index
ERROR - 2025-12-07 09:27:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:27:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:27:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:27:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 09:27:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 09:27:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:27:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:29:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:29:15 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 09:29:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:29:15 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 09:30:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:30:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:31:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:32:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:32:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:32:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:33:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:33:34 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 09:33:35 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 09:36:59 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 09:36:59 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 09:36:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:38:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:38:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:40:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:43:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:44:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:48:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:48:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:49:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:51:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 09:51:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 09:51:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:52:20 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-12-07 09:52:21 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-12-07 09:52:22 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-12-07 09:52:22 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-12-07 09:52:22 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-12-07 09:52:22 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-12-07 09:52:22 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-12-07 09:52:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:53:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:54:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:58:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 09:58:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:00:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:01:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:01:12 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-12-07 10:01:13 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-12-07 10:01:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:02:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:04:34 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:04:35 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:04:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:04:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:04:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:04:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:04:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:04:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:05:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:06:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:08:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:09:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:09:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:09:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:09:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:09:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:09:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:09:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:09:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:11:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:14:52 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:14:52 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:14:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:17:48 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 10:18:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:19:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:19:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:19:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:19:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:21:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:21:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:21:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:21:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:22:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:23:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:24:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:25:33 --> 404 Page Not Found: %E2%80%A6/index
ERROR - 2025-12-07 10:25:33 --> 404 Page Not Found: %E2%80%A6/index
ERROR - 2025-12-07 10:25:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:25:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:25:37 --> 404 Page Not Found: %E2%80%A6/index
ERROR - 2025-12-07 10:25:37 --> 404 Page Not Found: %E2%80%A6/index
ERROR - 2025-12-07 10:25:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:25:42 --> 404 Page Not Found: %E2%80%A6/index
ERROR - 2025-12-07 10:25:42 --> 404 Page Not Found: %E2%80%A6/index
ERROR - 2025-12-07 10:25:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:28:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:28:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:29:25 --> 404 Page Not Found: View_artikel%20/2157
ERROR - 2025-12-07 10:29:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:29:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:29:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:29:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:29:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:29:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:29:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:31:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:32:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:32:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:33:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:33:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:33:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:33:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:33:35 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:33:35 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:33:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:34:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:35:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:35:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:35:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:35:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:35:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:35:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:35:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:35:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:35:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:36:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:36:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:36:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:38:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:39:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:39:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:39:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:39:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:39:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:39:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:40:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:40:45 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:40:45 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:41:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:41:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:42:10 --> Invalid propinsi data at index: status
ERROR - 2025-12-07 10:42:10 --> Invalid propinsi data at index: message
ERROR - 2025-12-07 10:42:10 --> Invalid propinsi data at index: pagination
ERROR - 2025-12-07 10:42:10 --> Invalid propinsi data at index: data
ERROR - 2025-12-07 10:42:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:42:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:43:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:44:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:44:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:44:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:44:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:47:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:48:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:48:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:50:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:50:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:50:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:53:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:53:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:54:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:54:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:54:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:55:55 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-12-07 10:56:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:56:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:57:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:57:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:57:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:58:54 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 10:58:54 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 10:58:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 10:59:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:01:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:02:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:03:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:04:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:07:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:08:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:08:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:09:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:09:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:09:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:09:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:09:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:10:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:10:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:10:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:10:49 --> 404 Page Not Found: Unduhan/logo.png
ERROR - 2025-12-07 11:10:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:10:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:11:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:11:10 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 11:11:10 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 11:11:11 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 11:11:11 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 11:11:11 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 11:11:11 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 11:12:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:12:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:12:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:12:52 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 11:14:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:14:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:16:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:17:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:17:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:18:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:18:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:18:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:19:31 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 11:19:31 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 11:19:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:20:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:20:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:20:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 11:20:55 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 11:21:00 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 11:21:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 11:21:12 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 11:21:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:21:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:21:31 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 11:21:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:21:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:21:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:22:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:22:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:22:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:22:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:22:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:23:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:23:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:23:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:24:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:24:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:24:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:25:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:25:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:26:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:26:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:26:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:26:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:27:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:27:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:27:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:27:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:28:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:28:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:28:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:28:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:29:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:29:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:29:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:29:54 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 11:29:54 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 11:29:54 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 11:29:54 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 11:29:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:29:54 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 11:29:55 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 11:29:55 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 11:29:55 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 11:29:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:30:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:30:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:30:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:31:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:31:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:31:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:31:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:32:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:32:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:32:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:33:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:33:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:34:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:34:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:34:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:35:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:35:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:37:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:41:22 --> 404 Page Not Found: View_artikel/index
ERROR - 2025-12-07 11:42:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 11:42:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 11:42:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:42:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:43:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:43:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:44:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:45:22 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 11:45:22 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 11:45:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:45:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:45:52 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 11:45:53 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 11:48:30 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 11:49:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:50:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:50:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:51:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:53:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:54:39 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 11:54:39 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 11:54:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:54:58 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 11:54:58 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 11:55:43 --> Invalid propinsi data at index: status
ERROR - 2025-12-07 11:55:43 --> Invalid propinsi data at index: message
ERROR - 2025-12-07 11:55:43 --> Invalid propinsi data at index: pagination
ERROR - 2025-12-07 11:55:43 --> Invalid propinsi data at index: data
ERROR - 2025-12-07 11:55:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:56:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 11:59:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:01:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:01:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:03:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:03:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:03:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:06:01 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-12-07 12:08:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:08:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:08:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:09:27 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 12:09:27 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 12:09:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 12:09:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 12:10:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:11:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:12:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:12:15 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-12-07 12:12:16 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-12-07 12:12:17 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-12-07 12:12:17 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-12-07 12:12:17 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-12-07 12:12:17 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-12-07 12:12:17 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-12-07 12:12:17 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-12-07 12:12:17 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-12-07 12:12:17 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-12-07 12:12:18 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-12-07 12:12:18 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-12-07 12:12:18 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-12-07 12:12:18 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-12-07 12:12:18 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-12-07 12:12:18 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-12-07 12:13:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:13:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:13:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:13:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:13:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:14:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:15:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:16:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:17:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:18:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:19:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:19:59 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 12:19:59 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 12:20:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:20:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:20:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:27:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:28:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:28:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:32:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:33:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:34:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:35:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:36:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:36:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:37:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:38:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:39:26 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 12:39:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:39:26 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 12:40:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:40:48 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 12:41:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:42:08 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 12:42:08 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 12:42:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:42:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:42:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:43:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:45:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:47:05 --> 404 Page Not Found: View_artikel/3600
ERROR - 2025-12-07 12:47:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:49:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:50:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:50:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:50:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:51:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:52:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:52:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:52:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:52:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:53:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:54:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:54:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:55:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:55:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:55:41 --> 404 Page Not Found: Unduhan/S01LJTIwTm
ERROR - 2025-12-07 12:55:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:55:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:56:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:56:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:57:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:57:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:57:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:58:21 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 12:58:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:58:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:59:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:59:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 12:59:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:00:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:00:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:00:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:00:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:01:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:01:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:02:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:02:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:02:53 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 13:02:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:02:53 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 13:03:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:03:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:04:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:05:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:05:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:05:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:05:54 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 13:07:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:08:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:09:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:09:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:09:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:11:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:11:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:11:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:11:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:12:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:14:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:17:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:17:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:18:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:18:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:21:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:21:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:22:11 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 13:22:12 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 13:22:12 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 13:22:12 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 13:22:12 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 13:22:12 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 13:22:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:23:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:24:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:24:31 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 13:27:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 13:27:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:27:21 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 13:27:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:28:09 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 13:28:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:29:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:29:26 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 13:29:26 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 13:29:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:30:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:30:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:31:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:31:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:31:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:31:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:31:44 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 13:31:44 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 13:31:44 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 13:31:44 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 13:31:44 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 13:31:44 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 13:31:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:31:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:32:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:33:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:33:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:34:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:34:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:35:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:35:10 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 13:35:10 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 13:35:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:36:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:38:38 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 13:38:38 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 13:38:38 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 13:38:38 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 13:38:38 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 13:38:38 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 13:39:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:41:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:41:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:42:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:42:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 13:42:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 13:43:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:44:49 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 13:44:49 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 13:44:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:47:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:47:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:48:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:48:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:48:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:50:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:51:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:51:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:54:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:54:52 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 13:54:52 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 13:54:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:54:53 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 13:54:53 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 13:54:53 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 13:54:53 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 13:54:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:54:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:55:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:55:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:56:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 13:58:14 --> 404 Page Not Found: Tel:1500056/index
ERROR - 2025-12-07 13:59:00 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 13:59:00 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 13:59:00 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 13:59:00 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 13:59:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:00:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:01:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:01:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:01:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:01:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:01:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:02:50 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 14:02:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:02:54 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:02:54 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:04:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:05:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:06:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:06:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:06:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:06:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:06:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:09:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:12:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:12:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:13:02 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:13:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:13:02 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:13:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:14:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:16:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:16:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:16:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:17:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:19:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:20:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:20:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:20:21 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:20:59 --> Invalid propinsi data at index: status
ERROR - 2025-12-07 14:20:59 --> Invalid propinsi data at index: message
ERROR - 2025-12-07 14:20:59 --> Invalid propinsi data at index: pagination
ERROR - 2025-12-07 14:20:59 --> Invalid propinsi data at index: data
ERROR - 2025-12-07 14:21:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:21:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:21:24 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:21:24 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:21:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:23:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:25:00 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 14:25:00 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 14:25:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:26:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:26:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:26:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:27:46 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:27:46 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:27:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:34:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:35:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:35:10 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 14:35:11 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 14:35:11 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 14:35:11 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 14:35:11 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 14:35:11 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 14:35:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:35:27 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:35:27 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:35:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:35:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:36:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:36:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:36:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:36:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:36:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:37:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:37:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:39:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:39:00 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:39:00 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:39:08 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:39:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:39:08 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:40:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:40:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:40:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:40:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:41:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:41:38 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 14:41:38 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 14:42:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:42:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:46:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:46:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:46:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:47:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:48:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:52:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:53:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:54:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:54:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:57:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 14:58:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:00:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:01:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:01:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:03:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:05:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:05:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:05:37 --> 404 Page Not Found: Unduhan/fileunduhan%201662611251%20882318.pdf
ERROR - 2025-12-07 15:06:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:07:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:08:31 --> 404 Page Not Found: Blog/robots.txt
ERROR - 2025-12-07 15:08:31 --> 404 Page Not Found: Blog/index
ERROR - 2025-12-07 15:08:32 --> 404 Page Not Found: Wordpress/index
ERROR - 2025-12-07 15:08:32 --> 404 Page Not Found: Wp/index
ERROR - 2025-12-07 15:09:27 --> 404 Page Not Found: Blog/robots.txt
ERROR - 2025-12-07 15:09:28 --> 404 Page Not Found: Blog/index
ERROR - 2025-12-07 15:09:29 --> 404 Page Not Found: Wordpress/index
ERROR - 2025-12-07 15:09:30 --> 404 Page Not Found: Wp/index
ERROR - 2025-12-07 15:09:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 15:09:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 15:09:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:09:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:10:00 --> 404 Page Not Found: Blog/robots.txt
ERROR - 2025-12-07 15:10:00 --> 404 Page Not Found: Blog/index
ERROR - 2025-12-07 15:10:00 --> 404 Page Not Found: Wordpress/index
ERROR - 2025-12-07 15:10:01 --> 404 Page Not Found: Wp/index
ERROR - 2025-12-07 15:10:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:10:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:10:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:10:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:11:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:11:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:12:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:13:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:13:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:13:50 --> 404 Page Not Found: Blog/robots.txt
ERROR - 2025-12-07 15:13:51 --> 404 Page Not Found: Blog/index
ERROR - 2025-12-07 15:13:51 --> 404 Page Not Found: Wordpress/index
ERROR - 2025-12-07 15:13:51 --> 404 Page Not Found: Wp/index
ERROR - 2025-12-07 15:14:25 --> 404 Page Not Found: Blog/robots.txt
ERROR - 2025-12-07 15:14:42 --> 404 Page Not Found: Blog/index
ERROR - 2025-12-07 15:14:45 --> 404 Page Not Found: Wordpress/index
ERROR - 2025-12-07 15:14:47 --> 404 Page Not Found: Wp/index
ERROR - 2025-12-07 15:15:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:16:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:18:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:18:13 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 15:18:13 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 15:18:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:18:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:24:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:25:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:25:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:28:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 70
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 74
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 78
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 82
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 86
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 114
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 115
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 119
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 120
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 124
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 125
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 129
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 130
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 134
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 135
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 139
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 140
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 144
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 145
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-12-07 15:29:10 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/praktekmandiri_profil.php 164
ERROR - 2025-12-07 15:29:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:30:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:31:37 --> 404 Page Not Found: Stonybrookedu/research_scan
ERROR - 2025-12-07 15:31:38 --> 404 Page Not Found: For_information_about_this_research_scan_go_to/securitee.org
ERROR - 2025-12-07 15:31:38 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-12-07 15:31:38 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-12-07 15:31:39 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-12-07 15:31:39 --> 404 Page Not Found: Wp_includes/js
ERROR - 2025-12-07 15:31:39 --> 404 Page Not Found: Media/plg_quickicon_joomlaupdate
ERROR - 2025-12-07 15:31:39 --> 404 Page Not Found: Media/system
ERROR - 2025-12-07 15:31:39 --> 404 Page Not Found: Media/vendor
ERROR - 2025-12-07 15:31:40 --> 404 Page Not Found: Media/vendor
ERROR - 2025-12-07 15:31:40 --> 404 Page Not Found: Media/system
ERROR - 2025-12-07 15:31:40 --> 404 Page Not Found: Core/misc
ERROR - 2025-12-07 15:31:40 --> 404 Page Not Found: Misc/tabledrag.js
ERROR - 2025-12-07 15:31:40 --> 404 Page Not Found: Misc/drupal.js
ERROR - 2025-12-07 15:31:40 --> 404 Page Not Found: Core/misc
ERROR - 2025-12-07 15:31:40 --> 404 Page Not Found: Core/misc
ERROR - 2025-12-07 15:31:41 --> 404 Page Not Found: Themes/classic
ERROR - 2025-12-07 15:31:41 --> 404 Page Not Found: Themes/classic
ERROR - 2025-12-07 15:31:41 --> 404 Page Not Found: Modules/productcomments
ERROR - 2025-12-07 15:31:41 --> 404 Page Not Found: Themes/core.js
ERROR - 2025-12-07 15:31:41 --> 404 Page Not Found: Js/tiny_mce
ERROR - 2025-12-07 15:31:42 --> 404 Page Not Found: Catalog/view
ERROR - 2025-12-07 15:31:42 --> 404 Page Not Found: Catalog/view
ERROR - 2025-12-07 15:31:42 --> 404 Page Not Found: Catalog/view
ERROR - 2025-12-07 15:31:42 --> 404 Page Not Found: Catalog/view
ERROR - 2025-12-07 15:31:42 --> 404 Page Not Found: Catalog/view
ERROR - 2025-12-07 15:31:43 --> 404 Page Not Found: Typo3/sysext
ERROR - 2025-12-07 15:31:43 --> 404 Page Not Found: Typo3/sysext
ERROR - 2025-12-07 15:31:43 --> 404 Page Not Found: Typo3/sysext
ERROR - 2025-12-07 15:31:43 --> 404 Page Not Found: Typo3/sysext
ERROR - 2025-12-07 15:31:44 --> 404 Page Not Found: Question/qengine.js
ERROR - 2025-12-07 15:31:44 --> 404 Page Not Found: Theme/classic
ERROR - 2025-12-07 15:31:44 --> 404 Page Not Found: Theme/boost
ERROR - 2025-12-07 15:31:44 --> 404 Page Not Found: Question/flag.js
ERROR - 2025-12-07 15:31:45 --> 404 Page Not Found: Errors/design.xml
ERROR - 2025-12-07 15:31:45 --> 404 Page Not Found: Errors/default
ERROR - 2025-12-07 15:31:45 --> 404 Page Not Found: Stonybrookedu/research_scan
ERROR - 2025-12-07 15:31:45 --> 404 Page Not Found: For_information_about_this_research_scan_go_to/securitee.org
ERROR - 2025-12-07 15:33:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:33:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:34:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:34:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:36:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:37:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:37:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:37:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:39:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:40:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:41:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:42:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:42:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:42:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:42:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:42:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:43:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:44:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:45:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:45:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:46:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 15:46:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:46:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 15:47:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:47:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:48:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:50:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:50:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:50:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:51:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:52:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:53:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:53:13 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 15:53:13 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 15:53:13 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 15:53:13 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 15:53:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:53:13 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 15:53:14 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 15:53:14 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 15:53:14 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 15:53:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:53:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 15:53:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 15:53:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:53:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:55:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:56:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 15:56:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:02:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:02:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:02:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:02:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:03:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:04:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:05:41 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 16:05:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:05:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:06:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:06:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:08:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:08:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:08:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:08:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:11:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:11:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:11:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:11:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:11:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:11:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:11:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:12:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:12:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:13:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:13:57 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 16:13:57 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 16:13:57 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:13:57 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:14:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:14:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:14:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:14:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:16:06 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 16:16:06 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 16:16:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:16:06 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:17:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:18:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:19:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:19:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:19:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:19:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:19:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:21:32 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:21:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:21:32 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:21:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:23:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:25:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:27:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:27:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:27:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:28:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:29:03 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 16:29:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:34:55 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 16:34:55 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 16:34:55 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 16:34:55 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 16:34:55 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 16:34:55 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 16:35:05 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-12-07 16:36:09 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 16:36:10 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 16:36:10 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 16:36:10 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 16:36:10 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 16:36:10 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 16:39:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:39:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:39:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:39:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:39:40 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 16:39:40 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 16:39:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 16:39:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 16:42:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:44:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:45:04 --> 404 Page Not Found: Lakip_files/dit%20ppkr.pdf
ERROR - 2025-12-07 16:45:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:45:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:45:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:45:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:45:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:45:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:45:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:45:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:46:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:47:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:49:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:49:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:53:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:54:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:54:20 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 16:57:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:57:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 16:58:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:00:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:00:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:00:57 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 17:00:57 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 17:02:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:03:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:03:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:03:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:03:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:04:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:04:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:05:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:05:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:06:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:06:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 17:06:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:06:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 17:06:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:06:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:07:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:07:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:07:25 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 17:07:25 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 17:07:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:09:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:10:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:11:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 17:11:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 17:11:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:12:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:13:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:13:55 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 17:13:55 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 17:14:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:16:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:16:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:18:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:19:34 --> 404 Page Not Found: Unduhan/fileunduhan_1610420235_482259
ERROR - 2025-12-07 17:23:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:23:14 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 17:23:14 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 17:24:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:26:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:26:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:27:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:27:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:27:36 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 17:27:36 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 17:28:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:28:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:29:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:30:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:30:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:30:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:31:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:32:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:32:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:35:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:36:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:38:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:38:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 17:38:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 17:38:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:38:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:41:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:46:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:49:44 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 17:49:44 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 17:49:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:50:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:51:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:52:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:53:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:53:52 --> 404 Page Not Found: Unduhan/favicon.ico
ERROR - 2025-12-07 17:54:00 --> 404 Page Not Found: Unduhan/favicon.ico
ERROR - 2025-12-07 17:55:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:55:26 --> 404 Page Not Found: Unduhan/favicon.ico
ERROR - 2025-12-07 17:55:27 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 17:55:27 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 17:56:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 17:57:06 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 17:57:07 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 17:57:07 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 17:58:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:00:51 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:01:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:02:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:03:26 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 18:03:26 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 18:03:26 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 18:03:26 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 18:03:26 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 18:03:26 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 18:03:40 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 18:03:40 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 18:04:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:06:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:06:41 --> Invalid propinsi data at index: status
ERROR - 2025-12-07 18:06:41 --> Invalid propinsi data at index: message
ERROR - 2025-12-07 18:06:41 --> Invalid propinsi data at index: pagination
ERROR - 2025-12-07 18:06:41 --> Invalid propinsi data at index: data
ERROR - 2025-12-07 18:06:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:06:59 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:06:59 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:06:59 --> 404 Page Not Found: Unduhan/lhkpn
ERROR - 2025-12-07 18:07:00 --> 404 Page Not Found: Unduhan/lhkpn
ERROR - 2025-12-07 18:07:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:07:02 --> 404 Page Not Found: 
ERROR - 2025-12-07 18:07:04 --> 404 Page Not Found: Unduhan/fileunduhan_1705911467_91113.pdf
ERROR - 2025-12-07 18:07:04 --> 404 Page Not Found: Unduhan/KMK
ERROR - 2025-12-07 18:07:18 --> 404 Page Not Found: Unduhan/fileunduhan_1681540198_443407.pdf
ERROR - 2025-12-07 18:07:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:08:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:08:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:08:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:08:56 --> 404 Page Not Found: Lakip_files/Revisi
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 34
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 35
ERROR - 2025-12-07 18:08:56 --> 404 Page Not Found: Lakip_files/PK
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 40
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 44
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Undefined array key 0 /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:08:56 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/views/profilPejabatDetail.php 46
ERROR - 2025-12-07 18:08:56 --> 404 Page Not Found: Lakip_files/DG_YAnkes
ERROR - 2025-12-07 18:08:56 --> 404 Page Not Found: Lakip_files/LAKIP
ERROR - 2025-12-07 18:08:56 --> 404 Page Not Found: Lakip_files/LK_Kantor_Pusat_Direktorat_Jenderal_Pelayanan_Kesehata
ERROR - 2025-12-07 18:08:56 --> 404 Page Not Found: Lakip_files/Laporan
ERROR - 2025-12-07 18:09:01 --> 404 Page Not Found: Lakip_files/Renaksi
ERROR - 2025-12-07 18:09:01 --> 404 Page Not Found: Lakip_files/Lkj
ERROR - 2025-12-07 18:09:01 --> 404 Page Not Found: Lakip_files/Renja
ERROR - 2025-12-07 18:09:05 --> 404 Page Not Found: Lakip_files/RAK
ERROR - 2025-12-07 18:09:05 --> 404 Page Not Found: Lakip_files/alokasi
ERROR - 2025-12-07 18:09:11 --> 404 Page Not Found: Lakip_files/signed_RENJA
ERROR - 2025-12-07 18:09:11 --> 404 Page Not Found: Lakip_files/Monitoring
ERROR - 2025-12-07 18:09:11 --> 404 Page Not Found: Lakip_files/2
ERROR - 2025-12-07 18:09:11 --> 404 Page Not Found: Lakip_files/01_11_2023_Kirim_Lakip_IKK_PKP_2022_Dit
ERROR - 2025-12-07 18:09:11 --> 404 Page Not Found: Lakip_files/09_19_2022_RENJA_PKP_2022_001
ERROR - 2025-12-07 18:09:13 --> 404 Page Not Found: Lakip_files/01_2_2025_REVISI
ERROR - 2025-12-07 18:09:14 --> 404 Page Not Found: Lakip_files/Realisasi
ERROR - 2025-12-07 18:09:14 --> 404 Page Not Found: Lakip_files/1
ERROR - 2025-12-07 18:09:26 --> 404 Page Not Found: Lakip_files/5
ERROR - 2025-12-07 18:09:26 --> 404 Page Not Found: Lakip_files/Rencana
ERROR - 2025-12-07 18:09:28 --> 404 Page Not Found: Lakip_files/direktorat_fasilitas_pelayanan_kesehatan_rak_2020.pdf
ERROR - 2025-12-07 18:09:28 --> 404 Page Not Found: Lakip_files/direktorat_fasilitas_pelayanan_kesehatan_alokasi_realisasi_2020.pdf
ERROR - 2025-12-07 18:09:31 --> 404 Page Not Found: Unduhan/dipa
ERROR - 2025-12-07 18:09:31 --> Severity: error --> Exception: Too few arguments to function Informasisertamerta::read(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Informasisertamerta.php 25
ERROR - 2025-12-07 18:09:31 --> 404 Page Not Found: Unduhan/Juknis
ERROR - 2025-12-07 18:09:32 --> 404 Page Not Found: Unduhan/Module
ERROR - 2025-12-07 18:09:32 --> Severity: error --> Exception: Too few arguments to function Profil::satker(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Profil.php 20
ERROR - 2025-12-07 18:09:33 --> 404 Page Not Found: Lakip_files/05
ERROR - 2025-12-07 18:09:33 --> 404 Page Not Found: Lakip_files/Dit
ERROR - 2025-12-07 18:09:42 --> 404 Page Not Found: View_foto/index
ERROR - 2025-12-07 18:09:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:09:50 --> Severity: error --> Exception: Too few arguments to function Lpa::detail(), 0 passed in /var/www/html/system/core/CodeIgniter.php on line 532 and exactly 1 expected /var/www/html/application/controllers/Lpa.php 28
ERROR - 2025-12-07 18:09:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:11:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:12:18 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:13:10 --> 404 Page Not Found: Viewartikel/3903
ERROR - 2025-12-07 18:13:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:13:29 --> 404 Page Not Found: Viewartikel/3903
ERROR - 2025-12-07 18:13:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:13:36 --> 404 Page Not Found: Viewartikel/3903
ERROR - 2025-12-07 18:13:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:15:56 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 18:15:57 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 18:15:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:15:58 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 18:15:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:15:58 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 18:16:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:16:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:17:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:19:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:19:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:21:13 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:21:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:21:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:22:30 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 18:23:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:23:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:23:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:24:17 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:24:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:24:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:25:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:25:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:25:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:26:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:26:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:27:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:27:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:29:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:30:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:30:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:30:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:31:20 --> 404 Page Not Found: Img/bg_img
ERROR - 2025-12-07 18:31:31 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/U7b149t.php 56
ERROR - 2025-12-07 18:32:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:33:18 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:33:18 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 18:33:18 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 18:33:48 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:33:48 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 18:33:48 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 18:34:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:35:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:35:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:35:54 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:35:54 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 18:35:54 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 18:36:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:36:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:37:16 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 18:37:16 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 18:37:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:38:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:38:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:39:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:41:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:41:20 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:42:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:43:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:43:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:43:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:44:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:44:06 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 18:44:06 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 18:44:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:44:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:44:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:45:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:45:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:45:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:46:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:46:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:47:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:47:59 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:48:00 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 18:48:00 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 18:48:31 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 18:48:32 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 18:48:32 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 18:49:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:49:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:49:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:51:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:51:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:53:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:53:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:55:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:56:59 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 18:56:59 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 18:56:59 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 18:57:00 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 18:57:30 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 18:57:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:57:30 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 18:57:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:59:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 18:59:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:00:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:01:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:02:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:02:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:02:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:03:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:03:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:04:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:04:15 --> 404 Page Not Found: Alfacgiapi/index.php
ERROR - 2025-12-07 19:04:15 --> 404 Page Not Found: Alfacgiapi/radio.php
ERROR - 2025-12-07 19:04:15 --> 404 Page Not Found: Alfacgiapi/404.php
ERROR - 2025-12-07 19:04:29 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-12-07 19:04:29 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-12-07 19:04:29 --> 404 Page Not Found: Assets/alfacgiapi
ERROR - 2025-12-07 19:04:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:04:38 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-12-07 19:04:38 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-12-07 19:04:38 --> 404 Page Not Found: Upload/alfacgiapi
ERROR - 2025-12-07 19:04:44 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-12-07 19:04:44 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-12-07 19:04:44 --> 404 Page Not Found: Uploads/alfacgiapi
ERROR - 2025-12-07 19:04:52 --> 404 Page Not Found: Assets/upload
ERROR - 2025-12-07 19:04:52 --> 404 Page Not Found: Assets/upload
ERROR - 2025-12-07 19:04:52 --> 404 Page Not Found: Assets/upload
ERROR - 2025-12-07 19:05:04 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-12-07 19:05:04 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-12-07 19:05:04 --> 404 Page Not Found: Assets/uploads
ERROR - 2025-12-07 19:05:12 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-12-07 19:05:12 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-12-07 19:05:12 --> 404 Page Not Found: Wp_content/alfacgiapi
ERROR - 2025-12-07 19:05:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-12-07 19:05:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-12-07 19:05:21 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-12-07 19:05:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-12-07 19:05:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-12-07 19:05:29 --> 404 Page Not Found: Wp_content/themes
ERROR - 2025-12-07 19:05:34 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-12-07 19:05:34 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-12-07 19:05:34 --> 404 Page Not Found: Wp_content/upgrade
ERROR - 2025-12-07 19:05:40 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-12-07 19:05:40 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-12-07 19:05:40 --> 404 Page Not Found: Wp_content/updraft
ERROR - 2025-12-07 19:05:48 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-12-07 19:05:48 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-12-07 19:05:48 --> 404 Page Not Found: Wp_content/plugins
ERROR - 2025-12-07 19:05:54 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-12-07 19:05:55 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-12-07 19:05:55 --> 404 Page Not Found: Wp_admin/alfacgiapi
ERROR - 2025-12-07 19:06:07 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-12-07 19:06:07 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-12-07 19:06:07 --> 404 Page Not Found: Wp_includes/alfacgiapi
ERROR - 2025-12-07 19:06:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:06:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:07:12 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-12-07 19:07:12 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-12-07 19:07:12 --> 404 Page Not Found: Cgi_bin/alfacgiapi
ERROR - 2025-12-07 19:07:16 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-12-07 19:07:16 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-12-07 19:07:16 --> 404 Page Not Found: Images/alfacgiapi
ERROR - 2025-12-07 19:07:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:07:24 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-12-07 19:07:24 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-12-07 19:07:24 --> 404 Page Not Found: Components/alfacgiapi
ERROR - 2025-12-07 19:07:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:07:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:07:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:07:36 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-12-07 19:07:36 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-12-07 19:07:37 --> 404 Page Not Found: Wordpress/alfacgiapi
ERROR - 2025-12-07 19:07:46 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-12-07 19:07:46 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-12-07 19:07:46 --> 404 Page Not Found: Wp/alfacgiapi
ERROR - 2025-12-07 19:07:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:07:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:08:03 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-12-07 19:08:03 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-12-07 19:08:04 --> 404 Page Not Found: Blog/alfacgiapi
ERROR - 2025-12-07 19:08:08 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-12-07 19:08:09 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-12-07 19:08:09 --> 404 Page Not Found: New/alfacgiapi
ERROR - 2025-12-07 19:08:17 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-12-07 19:08:19 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-12-07 19:08:19 --> 404 Page Not Found: Old/alfacgiapi
ERROR - 2025-12-07 19:08:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:08:26 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-12-07 19:08:26 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-12-07 19:08:26 --> 404 Page Not Found: Backup/alfacgiapi
ERROR - 2025-12-07 19:11:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:11:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:15:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:16:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:16:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:16:33 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:16:33 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:16:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:16:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:17:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:18:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:19:17 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 19:19:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:20:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:22:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:23:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:23:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:23:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:23:49 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:23:49 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:24:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:24:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:24:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:24:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:24:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:24:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:25:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:26:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:26:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:26:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:26:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:26:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:28:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:28:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:28:51 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:28:51 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:28:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:30:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:31:36 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 19:31:37 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 19:32:18 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 19:32:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:32:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:32:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:32:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:32:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:32:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:32:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:32:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:32:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:32:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:08 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:33:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:34:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:36:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:36:27 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:36:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:36:27 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:36:54 --> 404 Page Not Found: Assets/editor
ERROR - 2025-12-07 19:37:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:37:02 --> 404 Page Not Found: Js/fileman
ERROR - 2025-12-07 19:37:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:37:03 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:37:03 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:37:04 --> 404 Page Not Found: Fileman/index.html
ERROR - 2025-12-07 19:37:09 --> 404 Page Not Found: Lib/fileman
ERROR - 2025-12-07 19:37:14 --> 404 Page Not Found: Admin/fileman
ERROR - 2025-12-07 19:37:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:38:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:38:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:39:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:40:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:40:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:40:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:40:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:40:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:40:58 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:40:58 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:40:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:41:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:41:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:41:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:41:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:41:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:41:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:41:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:42:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:42:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:43:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:43:20 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:43:20 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:44:28 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:44:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:44:28 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:45:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:45:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:45:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:45:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:46:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:47:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:47:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:47:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:47:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:47:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:47:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:47:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:47:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:48:18 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 19:48:18 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 19:48:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 19:48:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 19:48:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:49:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:50:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:52:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:52:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:52:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:53:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:54:02 --> 404 Page Not Found: Wp_includes/wlwmanifest.xml
ERROR - 2025-12-07 19:54:03 --> 404 Page Not Found: Blog/wp_includes
ERROR - 2025-12-07 19:54:04 --> 404 Page Not Found: Web/wp_includes
ERROR - 2025-12-07 19:54:04 --> 404 Page Not Found: Wordpress/wp_includes
ERROR - 2025-12-07 19:54:04 --> 404 Page Not Found: Website/wp_includes
ERROR - 2025-12-07 19:54:04 --> 404 Page Not Found: Wp/wp_includes
ERROR - 2025-12-07 19:54:04 --> 404 Page Not Found: News/wp_includes
ERROR - 2025-12-07 19:54:04 --> 404 Page Not Found: 2020/wp_includes
ERROR - 2025-12-07 19:54:05 --> 404 Page Not Found: 2019/wp_includes
ERROR - 2025-12-07 19:54:05 --> 404 Page Not Found: Shop/wp_includes
ERROR - 2025-12-07 19:54:05 --> 404 Page Not Found: Wp1/wp_includes
ERROR - 2025-12-07 19:54:06 --> 404 Page Not Found: Test/wp_includes
ERROR - 2025-12-07 19:54:06 --> 404 Page Not Found: Wp2/wp_includes
ERROR - 2025-12-07 19:54:06 --> 404 Page Not Found: Site/wp_includes
ERROR - 2025-12-07 19:54:07 --> 404 Page Not Found: Cms/wp_includes
ERROR - 2025-12-07 19:54:09 --> 404 Page Not Found: Sito/wp_includes
ERROR - 2025-12-07 19:55:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:56:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:57:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:58:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 19:59:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:00:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:01:55 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 20:02:36 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 20:02:37 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 20:02:37 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 20:02:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:05:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:05:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:05:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:06:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:06:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:07:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:07:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 20:07:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 20:07:42 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 20:07:42 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 20:07:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:07:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:07:47 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 20:07:47 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 20:08:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:09:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:09:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:09:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:10:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:10:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:11:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:12:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:12:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:12:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:12:32 --> Invalid propinsi data at index: status
ERROR - 2025-12-07 20:12:32 --> Invalid propinsi data at index: message
ERROR - 2025-12-07 20:12:32 --> Invalid propinsi data at index: pagination
ERROR - 2025-12-07 20:12:32 --> Invalid propinsi data at index: data
ERROR - 2025-12-07 20:12:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:13:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:13:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:14:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:14:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:14:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:15:34 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 20:15:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 20:15:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 20:15:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:15:40 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 20:15:41 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 20:15:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:15:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 20:15:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 20:16:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:16:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:16:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:17:35 --> Severity: Warning --> Attempt to read property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 20:17:35 --> Severity: error --> Exception: Attempt to assign property "judul_berita" on null /var/www/html/application/controllers/Main.php 118
ERROR - 2025-12-07 20:17:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:20:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:21:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:22:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:22:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:23:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:25:16 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 20:25:16 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 20:25:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:27:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:27:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:28:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:29:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:30:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:31:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:32:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:32:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:34:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:34:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:34:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:34:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:34:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:34:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:35:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:35:13 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 20:35:14 --> 404 Page Not Found: Administrator/index
ERROR - 2025-12-07 20:35:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:36:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:36:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:37:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:37:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:37:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:37:42 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 20:37:42 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 20:37:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:39:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:41:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:42:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:42:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:43:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:43:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:44:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:45:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:46:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:46:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:47:01 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 20:47:03 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 20:47:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:47:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:48:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:50:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:51:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:51:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:51:50 --> 404 Page Not Found: Lakip_files/direktorat_fasilitas_pelayanan_kesehatan_alokasi_realisasi_2020.pdf
ERROR - 2025-12-07 20:51:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:54:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:54:23 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 20:54:23 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 20:54:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:55:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:55:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:56:03 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 20:57:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:58:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:58:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 20:59:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:00:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:01:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:02:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:02:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:03:11 --> 404 Page Not Found: Css/owl.video.play.png
ERROR - 2025-12-07 21:03:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:03:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:04:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:05:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:05:11 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 21:05:11 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 21:05:11 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 21:05:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:05:59 --> 404 Page Not Found: Wwwhsphharvardedu/nutritionsource
ERROR - 2025-12-07 21:06:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:06:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:06:39 --> 404 Page Not Found: Infosertamerta/gambarsertamerta_1762953701_105247.jpg
ERROR - 2025-12-07 21:07:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:08:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:09:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:10:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:11:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:11:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:12:19 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 21:12:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:12:19 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 21:13:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:14:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:14:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:15:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:16:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:16:54 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:16:55 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 21:16:55 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 21:16:55 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 21:16:56 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 21:17:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:17:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:17:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:17:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:18:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:19:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:21:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:23:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:23:04 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 21:23:04 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 21:23:09 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:23:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:23:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 21:23:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:23:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 21:23:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:24:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:24:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:25:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:25:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:26:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:27:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:27:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:27:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:27:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:27:43 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 21:27:43 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 21:28:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:29:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:29:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:29:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:29:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:30:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:30:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:30:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:30:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:31:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:31:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:33:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:33:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:34:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:34:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:34:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:36:13 --> 404 Page Not Found: Wp_admin/index
ERROR - 2025-12-07 21:37:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:37:55 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:38:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:38:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:39:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:42:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:42:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:43:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:43:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:44:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:45:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:45:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:46:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:47:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:48:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:48:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:51:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:51:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:51:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:53:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:53:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:54:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:54:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:55:15 --> 404 Page Not Found: Api/v1
ERROR - 2025-12-07 21:55:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:55:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:55:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:56:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 21:59:14 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 21:59:14 --> Severity: Warning --> Undefined array key "nama_foto" /var/www/html/application/controllers/Main.php 173
ERROR - 2025-12-07 21:59:14 --> Severity: Warning --> Undefined array key "isi_foto" /var/www/html/application/controllers/Main.php 174
ERROR - 2025-12-07 21:59:14 --> Severity: Warning --> Undefined array key "url_image" /var/www/html/application/controllers/Main.php 175
ERROR - 2025-12-07 21:59:14 --> Severity: Warning --> Trying to access array offset on value of type null /var/www/html/application/controllers/Main.php 175
ERROR - 2025-12-07 21:59:14 --> Severity: Warning --> Undefined array key "tanggal_posting" /var/www/html/application/views/foto_tunggal.php 123
ERROR - 2025-12-07 21:59:14 --> Severity: Warning --> Undefined array key -1 /var/www/html/application/helpers/tgl_indo_helper.php 18
ERROR - 2025-12-07 21:59:14 --> Severity: Warning --> Undefined array key "hits" /var/www/html/application/views/foto_tunggal.php 140
ERROR - 2025-12-07 21:59:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:01:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:03:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:03:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:04:53 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:06:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:08:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:09:14 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 22:09:14 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 22:09:14 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 22:09:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:09:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:10:01 --> 404 Page Not Found: Infophp/index
ERROR - 2025-12-07 22:10:01 --> 404 Page Not Found: Phpinfo/index
ERROR - 2025-12-07 22:10:02 --> 404 Page Not Found: Php_infophp/index
ERROR - 2025-12-07 22:10:03 --> 404 Page Not Found: Testphp/index
ERROR - 2025-12-07 22:10:03 --> 404 Page Not Found: _profiler/phpinfo
ERROR - 2025-12-07 22:10:04 --> 404 Page Not Found: Api/shared
ERROR - 2025-12-07 22:10:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:10:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:11:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:11:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:11:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:14:14 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:14:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:14:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:14:55 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 22:14:55 --> 404 Page Not Found: Unduhan/wp_login.php
ERROR - 2025-12-07 22:17:06 --> 404 Page Not Found: Css/classy_nav.css.map
ERROR - 2025-12-07 22:17:07 --> 404 Page Not Found: Css/bootstrap.min.css.map
ERROR - 2025-12-07 22:17:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:17:12 --> 404 Page Not Found: _/index
ERROR - 2025-12-07 22:18:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:18:35 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:19:39 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 22:19:39 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 22:19:44 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 22:19:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:19:44 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 22:20:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:20:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:22:10 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:22:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:23:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:25:07 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 22:25:07 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 22:25:07 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 22:25:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:25:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:26:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:27:40 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:27:40 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 22:27:40 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 22:28:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:28:21 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 22:28:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:28:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 22:29:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:29:45 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:30:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:30:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:32:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:33:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:34:54 --> 404 Page Not Found: Css/bootstrap.min.css.map
ERROR - 2025-12-07 22:34:54 --> 404 Page Not Found: Css/classy_nav.css.map
ERROR - 2025-12-07 22:35:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:36:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:37:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:37:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:38:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:38:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:40:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:40:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:41:12 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 22:41:13 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 22:41:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:41:44 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:44:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:44:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:44:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:45:11 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:45:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:45:58 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 22:45:58 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 22:46:36 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:48:10 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 22:48:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:49:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:53:23 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 22:53:24 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 22:53:24 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 22:54:07 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 22:54:07 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 22:54:07 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 22:54:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:55:22 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 22:55:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:56:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:57:00 --> 404 Page Not Found: Apple_touch_icon_120x120_precomposedpng/index
ERROR - 2025-12-07 22:57:00 --> 404 Page Not Found: Apple_touch_icon_120x120png/index
ERROR - 2025-12-07 22:57:00 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 22:57:01 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 22:57:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 22:57:42 --> 404 Page Not Found: Unduhan/KMK%2520No.%2520HK.01.07_MENKES_509_2025.pdf
ERROR - 2025-12-07 23:00:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:02:33 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:02:46 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:04:18 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 23:04:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:04:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:04:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:05:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:08:30 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 23:08:31 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 23:08:31 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 23:08:32 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:09:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:09:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:09:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:09:44 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 23:09:44 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 23:09:44 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 23:13:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:14:13 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 23:14:13 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:14:13 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 23:14:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:14:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:17:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:17:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:19:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:20:21 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 23:20:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:20:21 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 23:20:39 --> 404 Page Not Found: Assets/index
ERROR - 2025-12-07 23:20:40 --> 404 Page Not Found: Files/index
ERROR - 2025-12-07 23:20:40 --> 404 Page Not Found: Wp_includes/index
ERROR - 2025-12-07 23:20:40 --> 404 Page Not Found: Backup/index
ERROR - 2025-12-07 23:20:40 --> 404 Page Not Found: Images/index
ERROR - 2025-12-07 23:20:40 --> 404 Page Not Found: Uploads/index
ERROR - 2025-12-07 23:21:18 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 23:21:18 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 23:21:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:21:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:23:07 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:23:30 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 23:25:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:25:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:18 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:21 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:24 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:25 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:26 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:28 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:31 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:38 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:39 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:26:43 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 23:26:45 --> 404 Page Not Found: Https:/keslan.kemkes.go.id
ERROR - 2025-12-07 23:28:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:30:41 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 23:30:41 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 23:30:41 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:31:30 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:32:12 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 23:32:12 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 23:32:12 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 23:32:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:32:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:33:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:33:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:35:56 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:35:57 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:37:22 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:37:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:37:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:37:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:38:03 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:27 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:42 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:43 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:47 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:48 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:49 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:50 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:39:51 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:40:04 --> 404 Page Not Found: Wp_loginphp/index
ERROR - 2025-12-07 23:40:04 --> Query error: Unknown column 'wp-login.php' in 'where clause' - Invalid query: SELECT `artikel`.`id_artikel`, `artikel`.`judul_artikel`, `artikel`.`url_image`, `artikel`.`isi_artikel`, `artikel`.`penulis`, `artikel`.`tanggal_posting`, `artikel`.`tanggal_update`, `status`.`nama_status`, `satker`.`nama_satker`
FROM `artikel`
JOIN `satker` ON `satker`.`id_satker` = `artikel`.`id_satker`
JOIN `status` ON `status`.`id_status` = `artikel`.`id_status`
WHERE `artikel`.`id_status` = 1
AND `artikel`.`id_artikel` != `wp-login`.`php`
ORDER BY `artikel`.`tanggal_posting` DESC
 LIMIT 6
ERROR - 2025-12-07 23:40:04 --> Severity: error --> Exception: Call to a member function result_array() on bool /var/www/html/application/models/Artikel_model.php 158
ERROR - 2025-12-07 23:40:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:40:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:40:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:40:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:40:06 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:01 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:02 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:16 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:19 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:20 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:23 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:29 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:41:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:42:34 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:43:12 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:44:17 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:45:04 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 23:45:04 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:45:04 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 23:45:52 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:49:58 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:49:59 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:50:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:50:00 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:50:37 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:56:05 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 23:56:05 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 23:56:05 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:58:15 --> 404 Page Not Found: Faviconico/index
ERROR - 2025-12-07 23:58:15 --> 404 Page Not Found: Apple_touch_iconpng/index
ERROR - 2025-12-07 23:58:15 --> 404 Page Not Found: Apple_touch_icon_precomposedpng/index
ERROR - 2025-12-07 23:59:11 --> 404 Page Not Found: Faviconico/index
