<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Informasisertamerta extends MY_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->model('Unduhan_model');
        $this->load->model('Status_model');
        $this->load->library('form_validation');
        $this->load->library('html_purifier_lib'); 
        $this->load->helper(array('text', 'download', 'seo', 'tgl_indo_helper', 'form')); 
    }

    public function index() {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url("L09in"));
        } else {
            $data['informasi'] = $this->Unduhan_model->selectInformasiSertaMerta();
            $this->render_page('list_informasisertamerta', $data);
        }
    }

    public function read($slug) {
        $slug = $this->security->xss_clean($slug); 
        
        $datas = $this->Unduhan_model->selectInfoSertaMertaBySlug($slug);
        
        if (!$datas) {
            show_404(); 
            return;
        }

        $data['data'] = $datas;
        $data['infolainnya'] = $this->Unduhan_model->selectInformasiSertaMertaLainnya($datas->id);
        $this->render_page('read_informasisertamerta', $data);
    }

    public function unduh($file) {
        $file = $this->security->xss_clean($file);

        $filePath = './img/infosertamerta/' . $file;

        if (file_exists($filePath)) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $filePath);
            finfo_close($finfo);

            $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png']; 

            if (in_array($mimeType, $allowedMimes)) {
                force_download($filePath, NULL);
            } else {
                log_message('error', 'Attempt to download forbidden file type: ' . $mimeType . ' for file: ' . $file);
                show_error('Tipe file tidak diizinkan untuk diunduh.', 403);
            }
        } else {
            show_404(); 
        }
    }

    public function tambah() {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url("L09in"));
        } else {
            $data['status'] = $this->Status_model->select();
            $this->render_page('input_informasisertamerta', $data);
        }
    }

    public function simpan() {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url("L09in"));
        } else {
            $post = $this->input->post(NULL, TRUE); 

            $this->form_validation->set_rules('nama', 'Nama Informasi Serta Merta', 'required|min_length[5]|max_length[255]|regex_match[/^[a-zA-Z0-9\s.,?!-]+$/]', [
                'required'      => '%s tidak boleh kosong.',
                'min_length'    => '%s minimal %s karakter.',
                'max_length'    => '%s maksimal %s karakter.',
                'regex_match'   => '%s hanya boleh mengandung huruf, angka, spasi, titik, koma, tanda tanya, tanda seru, dan tanda hubung.'
            ]);
            $this->form_validation->set_rules('isi', 'Isi Informasi', 'required', [
                'required' => '%s tidak boleh kosong.'
            ]);
            $this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
                'required' => '%s wajib dipilih.',
                'in_list' => '%s tidak valid.'
            ]);

            $file_unduhan_uploaded = !empty($_FILES['fileunduhan']['name']);
            $gambar_sertamerta_uploaded = !empty($_FILES['gambarsertamerta']['name']);

            if (!$file_unduhan_uploaded) {
                $this->form_validation->set_rules('fileunduhan_required', 'File Unduhan', 'required', [
                    'required' => 'File unduhan wajib diunggah.'
                ]);
            }

            if (!$gambar_sertamerta_uploaded) {
                $this->form_validation->set_rules('gambarsertamerta_required', 'Gambar Informasi', 'required', [
                    'required' => 'Gambar informasi wajib diunggah.'
                ]);
            }

            if ($this->form_validation->run() == FALSE) {
                $data['status'] = $this->Status_model->select();
                $this->render_page('input_informasisertamerta', $data);
                return;
            }

            $nama_file_unduhan = null;
            $nama_file_gambar = null;
            $error_upload = false;

            if ($file_unduhan_uploaded) {
                $tmpFileUnduhan = $_FILES['fileunduhan']['tmp_name'];
                $originalNameUnduhan = $_FILES['fileunduhan']['name'];
                $fileErrorUnduhan = $_FILES['fileunduhan']['error'];
                $fileSizeUnduhan = $_FILES['fileunduhan']['size'];

                if ($fileErrorUnduhan !== 0) {
                    $this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file unduhan (Kode: ' . $fileErrorUnduhan . ').');
                    $error_upload = true;
                } else {
                    $finfoUnduhan = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeTypeUnduhan = finfo_file($finfoUnduhan, $tmpFileUnduhan);
                    finfo_close($finfoUnduhan);

                    $allowedMimesUnduhan = ['application/pdf'];
                    $maxSizeKBUnduhan = 3072; 

                    if (!in_array($mimeTypeUnduhan, $allowedMimesUnduhan)) {
                        $this->session->set_flashdata('error', "Jenis file unduhan tidak diizinkan. (MIME: $mimeTypeUnduhan)");
                        $error_upload = true;
                    } elseif ($fileSizeUnduhan > ($maxSizeKBUnduhan * 1024)) {
                        $this->session->set_flashdata('error', 'Ukuran file unduhan terlalu besar. Maksimal ' . $maxSizeKBUnduhan . ' KB.');
                        $error_upload = true;
                    } else {
                        $extUnduhan = pathinfo($originalNameUnduhan, PATHINFO_EXTENSION);
                        $acakUnduhan = rand(100000, 999999);
                        $nama_file_unduhan = 'filesertamerta_' . time() . '_' . $acakUnduhan . '.' . $extUnduhan;
                        $destinationUnduhan = './img/infosertamerta/' . $nama_file_unduhan;

                        if (!move_uploaded_file($tmpFileUnduhan, $destinationUnduhan)) {
                            $this->session->set_flashdata('error', 'Gagal menyimpan file unduhan.');
                            $error_upload = true;
                        }
                    }
                }
            }

            if (!$error_upload && $gambar_sertamerta_uploaded) {
                $tmpFileGambar = $_FILES['gambarsertamerta']['tmp_name'];
                $originalNameGambar = $_FILES['gambarsertamerta']['name'];
                $fileErrorGambar = $_FILES['gambarsertamerta']['error'];
                $fileSizeGambar = $_FILES['gambarsertamerta']['size'];

                if ($fileErrorGambar !== 0) {
                    $this->session->set_flashdata('error', 'Terjadi kesalahan saat upload gambar informasi (Kode: ' . $fileErrorGambar . ').');
                    $error_upload = true;
                } else {
                    $finfoGambar = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeTypeGambar = finfo_file($finfoGambar, $tmpFileGambar);
                    finfo_close($finfoGambar);

                    $allowedMimesGambar = ['image/jpeg', 'image/png'];
                    $maxSizeKBGambar = 3072; // 3MB

                    list($width, $height) = getimagesize($tmpFileGambar);
                    // Sesuaikan min/max width/height jika ada standar dimensi
                    $minWidth = 1; // Contoh minimal
                    $minHeight = 1; // Contoh minimal
                    $maxWidth = 2000; // Contoh maksimal
                    $maxHeight = 2000; // Contoh maksimal

                    if (!in_array($mimeTypeGambar, $allowedMimesGambar)) {
                        $this->session->set_flashdata('error', "Jenis file gambar tidak diizinkan. (MIME: $mimeTypeGambar)");
                        $error_upload = true;
                    } elseif ($fileSizeGambar > ($maxSizeKBGambar * 1024)) {
                        $this->session->set_flashdata('error', 'Ukuran file gambar terlalu besar. Maksimal ' . $maxSizeKBGambar . ' KB.');
                        $error_upload = true;
                    } elseif ($width < $minWidth || $height < $minHeight || $width > $maxWidth || $height > $maxHeight) {
                        $this->session->set_flashdata('error', "Dimensi gambar tidak sesuai. Min: {$minWidth}x{$minHeight} px, Max: {$maxWidth}x{$maxHeight} px. Saat ini: {$width}x{$height} px.");
                        $error_upload = true;
                    } else {
                        $extGambar = pathinfo($originalNameGambar, PATHINFO_EXTENSION);
                        $acakGambar = rand(100000, 999999);
                        $nama_file_gambar = 'gambarsertamerta_' . time() . '_' . $acakGambar . '.' . $extGambar;
                        $destinationGambar = './img/infosertamerta/' . $nama_file_gambar;

                        if (!move_uploaded_file($tmpFileGambar, $destinationGambar)) {
                            $this->session->set_flashdata('error', 'Gagal menyimpan file gambar.');
                            $error_upload = true;
                        }
                    }
                }
            }

            if ($error_upload) {
                $data['status'] = $this->Status_model->select();
                $this->render_page('input_informasisertamerta', $data);
                return;
            }

            $isi_raw = $this->input->post('isi', FALSE); 
            $isi_cleaned = $this->html_purifier_lib->purify($isi_raw);

            $nama_cleaned = $this->input->post('nama', TRUE); 
            $nama_cleaned = strip_tags($nama_cleaned);


            $data_simpan = [
                'nama'          => $nama_cleaned,
                'slug'          => $this->slugify($nama_cleaned), 
                'isi'           => $isi_cleaned,
                'url_image'     => $nama_file_gambar,
                'url_unduhan'   => $nama_file_unduhan,
                'created_at'    => date('Y-m-d H:i:s'),
                'status_id'     => $this->input->post('status', TRUE)
            ];

            $this->Unduhan_model->simpanInformasiSertaMerta($data_simpan);
            $this->session->set_flashdata('success', 'Informasi Serta Merta berhasil disimpan.');
            redirect('Informasisertamerta/tambah');
        }
    }

    public function edit($id) {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url("L09in"));
        } else {
            $id = (int)$id; 
            if ($id <= 0) { 
                 show_404();
                 return;
            }

            $data['status'] = $this->Status_model->select();
            $data['data'] = $this->Unduhan_model->selectInfoSertaMertaById($id);

            if (!$data['data']) { 
                show_404();
                return;
            }
            $this->render_page('ubah_informasisertamerta', $data);
        }
    }

    public function update() {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url("L09in"));
        } else {
            // Mengambil semua POST data dengan xss_clean diaktifkan secara default
            $post = $this->input->post(NULL, TRUE); 
            $id = $this->input->post('id', TRUE); // Ambil ID dengan xss_clean
            $old_file = $this->input->post('old_file', TRUE);
            $old_gambar = $this->input->post('old_gambar', TRUE);

            // Sanitasi ID untuk mencegah SQL Injection (meskipun CodeIgniter sudah cukup aman dengan Active Record)
            $id = (int)$id; 
            if ($id <= 0) {
                 $this->session->set_flashdata('error', 'ID tidak valid.');
                 redirect('Informasisertamerta'); // Redirect ke halaman daftar
                 return;
            }

            // Dapatkan data lama untuk validasi file dan penghapusan
            $oldData = $this->Unduhan_model->selectInfoSertaMertaById($id);
            if (!$oldData) {
                $this->session->set_flashdata('error', 'Data tidak ditemukan.');
                redirect('Informasisertamerta');
                return;
            }

            // Aturan validasi
            $this->form_validation->set_rules('nama', 'Nama Informasi Serta Merta', 'required|min_length[5]|max_length[255]|regex_match[/^[a-zA-Z0-9\s.,?!-]+$/]', [
                'required'      => '%s tidak boleh kosong.',
                'min_length'    => '%s minimal %s karakter.',
                'max_length'    => '%s maksimal %s karakter.',
                'regex_match'   => '%s hanya boleh mengandung huruf, angka, spasi, titik, koma, tanda tanya, tanda seru, dan tanda hubung.'
            ]);
            $this->form_validation->set_rules('isi', 'Isi Informasi', 'required', [
                'required' => '%s tidak boleh kosong.'
            ]);
            $this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
                'required' => '%s wajib dipilih.',
                'in_list' => '%s tidak valid.'
            ]);

            if ($this->form_validation->run() == FALSE) {
                // Jika validasi form gagal, kirim kembali ke view dengan error
                $data['status'] = $this->Status_model->select();
                $data['data'] = $oldData; // Penting untuk mengisi kembali data lama
                $this->render_page('ubah_informasisertamerta', $data);
                return;
            }

            $nama_file_unduhan = $oldData->url_unduhan; // Default menggunakan file lama
            $nama_file_gambar = $oldData->url_image;     // Default menggunakan gambar lama
            $error_upload = false;

            // --- Proses Upload File Unduhan Baru (jika ada) ---
            if (!empty($_FILES['fileunduhan']['name'])) {
                // Hapus file lama jika ada
                if (!empty($oldData->url_unduhan) && file_exists('./img/infosertamerta/' . $oldData->url_unduhan)) {
                    unlink('./img/infosertamerta/' . $oldData->url_unduhan);
                }

                $tmpFileUnduhan = $_FILES['fileunduhan']['tmp_name'];
                $originalNameUnduhan = $_FILES['fileunduhan']['name'];
                $fileErrorUnduhan = $_FILES['fileunduhan']['error'];
                $fileSizeUnduhan = $_FILES['fileunduhan']['size'];

                if ($fileErrorUnduhan !== 0) {
                    $this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file unduhan (Kode: ' . $fileErrorUnduhan . ').');
                    $error_upload = true;
                } else {
                    $finfoUnduhan = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeTypeUnduhan = finfo_file($finfoUnduhan, $tmpFileUnduhan);
                    finfo_close($finfoUnduhan);

                    $allowedMimesUnduhan = ['application/pdf'];
                    $maxSizeKBUnduhan = 3072; // 3MB

                    if (!in_array($mimeTypeUnduhan, $allowedMimesUnduhan)) {
                        $this->session->set_flashdata('error', "Jenis file unduhan tidak diizinkan. (MIME: $mimeTypeUnduhan)");
                        $error_upload = true;
                    } elseif ($fileSizeUnduhan > ($maxSizeKBUnduhan * 1024)) {
                        $this->session->set_flashdata('error', 'Ukuran file unduhan terlalu besar. Maksimal ' . $maxSizeKBUnduhan . ' KB.');
                        $error_upload = true;
                    } else {
                        $extUnduhan = pathinfo($originalNameUnduhan, PATHINFO_EXTENSION);
                        $acakUnduhan = rand(100000, 999999);
                        $nama_file_unduhan = 'filesertamerta_' . time() . '_' . $acakUnduhan . '.' . $extUnduhan;
                        $destinationUnduhan = './img/infosertamerta/' . $nama_file_unduhan;

                        if (!move_uploaded_file($tmpFileUnduhan, $destinationUnduhan)) {
                            $this->session->set_flashdata('error', 'Gagal menyimpan file unduhan baru.');
                            $error_upload = true;
                        }
                    }
                }
            }

            // --- Proses Upload Gambar Sertamerta Baru (jika ada) ---
            if (!$error_upload && !empty($_FILES['gambarsertamerta']['name'])) {
                // Hapus gambar lama jika ada
                if (!empty($oldData->url_image) && file_exists('./img/infosertamerta/' . $oldData->url_image)) {
                    unlink('./img/infosertamerta/' . $oldData->url_image);
                }

                $tmpFileGambar = $_FILES['gambarsertamerta']['tmp_name'];
                $originalNameGambar = $_FILES['gambarsertamerta']['name'];
                $fileErrorGambar = $_FILES['gambarsertamerta']['error'];
                $fileSizeGambar = $_FILES['gambarsertamerta']['size'];

                if ($fileErrorGambar !== 0) {
                    $this->session->set_flashdata('error', 'Terjadi kesalahan saat upload gambar informasi (Kode: ' . $fileErrorGambar . ').');
                    $error_upload = true;
                } else {
                    $finfoGambar = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeTypeGambar = finfo_file($finfoGambar, $tmpFileGambar);
                    finfo_close($finfoGambar);

                    $allowedMimesGambar = ['image/jpeg', 'image/png'];
                    $maxSizeKBGambar = 3072; // 3MB
                    
                    // Validasi dimensi gambar (contoh, sesuaikan jika ada kebutuhan spesifik)
                    list($width, $height) = getimagesize($tmpFileGambar);
                    $minWidth = 1; // Contoh minimal
                    $minHeight = 1; // Contoh minimal
                    $maxWidth = 2000; // Contoh maksimal
                    $maxHeight = 2000; // Contoh maksimal

                    if (!in_array($mimeTypeGambar, $allowedMimesGambar)) {
                        $this->session->set_flashdata('error', "Jenis file gambar tidak diizinkan. (MIME: $mimeTypeGambar)");
                        $error_upload = true;
                    } elseif ($fileSizeGambar > ($maxSizeKBGambar * 1024)) {
                        $this->session->set_flashdata('error', 'Ukuran file gambar terlalu besar. Maksimal ' . $maxSizeKBGambar . ' KB.');
                        $error_upload = true;
                    } elseif ($width < $minWidth || $height < $minHeight || $width > $maxWidth || $height > $maxHeight) {
                        $this->session->set_flashdata('error', "Dimensi gambar tidak sesuai. Min: {$minWidth}x{$minHeight} px, Max: {$maxWidth}x{$maxHeight} px. Saat ini: {$width}x{$height} px.");
                        $error_upload = true;
                    } else {
                        $extGambar = pathinfo($originalNameGambar, PATHINFO_EXTENSION);
                        $acakGambar = rand(100000, 999999);
                        $nama_file_gambar = 'gambarsertamerta_' . time() . '_' . $acakGambar . '.' . $extGambar;
                        $destinationGambar = './img/infosertamerta/' . $nama_file_gambar;

                        if (!move_uploaded_file($tmpFileGambar, $destinationGambar)) {
                            $this->session->set_flashdata('error', 'Gagal menyimpan file gambar baru.');
                            $error_upload = true;
                        }
                    }
                }
            }

            if ($error_upload) {
                $data['status'] = $this->Status_model->select();
                $data['data'] = $oldData; // Penting untuk mengisi kembali data lama
                // Jika ada error upload, tampilkan kembali form dengan pesan error
                $this->render_page('ubah_informasisertamerta', $data);
                return;
            }

            // Bersihkan isi informasi menggunakan HTML Purifier
            $isi_raw = $this->input->post('isi', FALSE); // FALSE agar tidak di-xss_clean oleh CI sebelum dipurifikasi
            $isi_cleaned = $this->html_purifier_lib->purify($isi_raw);

            // Bersihkan nama informasi (strip_tags untuk menghilangkan HTML, kemudian xss_clean by CI)
            $nama_cleaned = $this->input->post('nama', TRUE); // TRUE untuk xss_clean
            $nama_cleaned = strip_tags($nama_cleaned);

            // Siapkan data untuk update
            $data_update = [
                'nama'          => $nama_cleaned,
                'slug'          => $this->slugify($nama_cleaned), // Menggunakan slug dari nama yang sudah bersih
                'isi'           => $isi_cleaned,
                'url_unduhan'   => $nama_file_unduhan,
                'url_image'     => $nama_file_gambar,
                'modified_at'   => date('Y-m-d H:i:s'),
                'status_id'     => $this->input->post('status', TRUE)
            ];

            $this->Unduhan_model->updateInformasiSertaMerta($id, $data_update);
            $this->session->set_flashdata('success', 'Informasi Serta Merta berhasil diperbarui.');
            redirect('Informasisertamerta/edit/' . $id);
        }
    }

    public function delete($id) {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url("L09in"));
        } else {
            // Sanitasi ID
            $id = (int)$id;
            if ($id <= 0) {
                 $this->session->set_flashdata('error', 'ID tidak valid untuk dihapus.');
                 redirect('Informasisertamerta');
                 return;
            }

            $data_to_delete = $this->Unduhan_model->selectInfoSertaMertaById($id);
            if (!$data_to_delete) {
                $this->session->set_flashdata('error', 'Data yang akan dihapus tidak ditemukan.');
                redirect('Informasisertamerta');
                return;
            }

            // Hapus file unduhan dan gambar terkait
            if (!empty($data_to_delete->url_unduhan) && file_exists('./img/infosertamerta/' . $data_to_delete->url_unduhan)) {
                unlink('./img/infosertamerta/' . $data_to_delete->url_unduhan);
            }
            if (!empty($data_to_delete->url_image) && file_exists('./img/infosertamerta/' . $data_to_delete->url_image)) {
                unlink('./img/infosertamerta/' . $data_to_delete->url_image);
            }

            $this->Unduhan_model->deleteInformasiSertaMerta($id);
            $this->session->set_flashdata('success', 'Informasi Serta Merta berhasil dihapus.');
            redirect('Informasisertamerta');
        }
    }


    public static function slugify($text) {
        // Menggunakan library string CodeIgniter jika tersedia, atau fungsi bawaan PHP
        if (function_exists('url_title')) {
            return url_title(convert_accented_characters($text), '-', TRUE);
        } else {
            // Jika url_title tidak tersedia, gunakan implementasi manual yang lebih baik
            // replace non letter or digits by divider
            $text = preg_replace('~[^\pL\d]+~u', '-', $text);

            // transliterate
            // Memastikan transliterasi aman dan tidak menghasilkan karakter aneh
            $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

            // remove unwanted characters
            $text = preg_replace('~[^-\w]+~', '', $text);

            // trim
            $text = trim($text, '-');

            // remove duplicate divider
            $text = preg_replace('~-+~', '-', $text);

            // lowercase
            $text = strtolower($text);

            if (empty($text)) {
                return 'n-a';
            }
            return $text;
        }
    }
}