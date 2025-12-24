<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inputartikel extends MY_Controller {

    public function __construct() {
        parent::__construct();

        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
        } else {
            $this->load->model('Artikel_model');
            $this->load->model('Satker_model');
            $this->load->model('Status_model');
            $this->load->library('form_validation');
            $this->load->library('html_purifier_lib'); // Load the HTML Purifier library
            // Helper 'seo' tidak diperlukan di constructor, bisa dipanggil di method jika perlu
            // $this->load->helper('seo'); 
        }
    }

    public function index() {
        $data['satker'] = $this->Satker_model->select();
        $data['status'] = $this->Status_model->select();
        $this->render_page('input_artikel', $data);
    }

    public function simpan() { // Menghapus parameter $id_aksess dari signature method
        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
        } else {
            $post = $this->input->post(NULL, TRUE); // TRUE = aktifkan xss_clean

            // Aturan validasi
            $this->form_validation->set_rules('judulartikel', 'Judul Artikel', 'required|min_length[5]|max_length[255]|alpha_numeric_spaces', [
                'required' => 'Judul Artikel wajib diisi.',
                'min_length' => 'Judul Artikel minimal %s karakter.',
                'max_length' => 'Judul Artikel maksimal %s karakter.',
                'alpha_numeric_spaces' => 'Judul Artikel hanya boleh huruf, angka, dan spasi.'
            ]);

            $this->form_validation->set_rules('editor', 'Isi Artikel', 'required', [
                'required' => 'Isi Artikel wajib diisi.'
            ]);

            $this->form_validation->set_rules('penulisartikel', 'Penulis Artikel', 'required|alpha_numeric_spaces', [
                'required' => 'Penulis Artikel wajib diisi.',
                'alpha_numeric_spaces' => 'Penulis Artikel hanya boleh huruf, angka, dan spasi.'
            ]);

            $this->form_validation->set_rules('satker', 'Satuan Kerja', 'required|numeric', [ // Asumsi id_satker adalah angka
                'required' => 'Satuan Kerja wajib dipilih.',
                'numeric' => 'Satuan Kerja tidak valid.'
            ]);

            $this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
                'required' => 'Status wajib dipilih.',
                'in_list' => 'Status tidak valid.'
            ]);

            if ($this->form_validation->run() == FALSE) {
                // Kirim kembali ke view dengan error validasi
                $data['satker'] = $this->Satker_model->select();
                $data['status'] = $this->Status_model->select();
                $this->render_page('input_artikel', $data);
                return;
            }

            // Upload file dengan validasi MIME manual
            $nama_file = null;
            if (!empty($_FILES['gambarartikel']['name'])) {
                $tmpFile = $_FILES['gambarartikel']['tmp_name'];
                $originalName = $_FILES['gambarartikel']['name'];
                $fileError = $_FILES['gambarartikel']['error'];

                if ($fileError !== 0) {
                    $data['errormessage'] = ['error' => 'Terjadi kesalahan saat upload file (Kode: ' . $fileError . ').'];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_artikel', $data);
                    return;
                }

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $tmpFile);
                finfo_close($finfo);

                $allowedMimes = ['image/jpeg', 'image/png'];

                if (!in_array($mimeType, $allowedMimes)) {
                    $data['errormessage'] = ['error' => "Jenis file tidak diizinkan. (MIME: $mimeType)"];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_artikel', $data);
                    return;
                }

                // Validasi ukuran dan dimensi gambar sebelum diunggah
                list($width, $height) = getimagesize($tmpFile);
                $fileSize = $_FILES['gambarartikel']['size']; // in bytes

                $maxSizeKB = 1024; // 1 MB
                $minWidth = 1279;
                $minHeight = 719;
                $maxWidth = 1280;
                $maxHeight = 720;

                if ($fileSize > ($maxSizeKB * 1024)) {
                    $data['errormessage'] = ['error' => 'Ukuran file terlalu besar. Maksimal ' . $maxSizeKB . ' KB.'];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_artikel', $data);
                    return;
                }

                if ($width < $minWidth || $height < $minHeight || $width > $maxWidth || $height > $maxHeight) {
                    $data['errormessage'] = ['error' => "Dimensi gambar tidak sesuai. Min: {$minWidth}x{$minHeight} px, Max: {$maxWidth}x{$maxHeight} px. Saat ini: {$width}x{$height} px."];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_artikel', $data);
                    return;
                }

                // Buat nama file unik
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                $acak = rand(100000, 999999);
                $nama_file = 'gambarartikel_' . time() . '_' . $acak . '.' . $ext;
                $destination = './img/bg-img/' . $nama_file;

                if (!move_uploaded_file($tmpFile, $destination)) {
                    $data['errormessage'] = ['error' => 'Gagal menyimpan file gambar.'];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_artikel', $data);
                    return;
                }
            } else {
                $data['errormessage'] = ['error' => 'Gambar Artikel wajib diunggah.'];
                $data['satker'] = $this->Satker_model->select();
                $data['status'] = $this->Status_model->select();
                $this->render_page('input_artikel', $data);
                return;
            }

            // Bersihkan isi artikel menggunakan HTML Purifier
            $isi_artikel_raw = $this->input->post('editor', FALSE); // FALSE agar tidak di-xss_clean oleh CI sebelum dipurifikasi
            $isi_artikel_cleaned = $this->html_purifier_lib->purify($isi_artikel_raw);

            // Bersihkan judul artikel (strip_tags untuk menghilangkan HTML, kemudian xss_clean by CI)
            $judul_artikel_cleaned = $this->input->post('judulartikel', TRUE); // TRUE untuk xss_clean
            $judul_artikel_cleaned = strip_tags($judul_artikel_cleaned);

            // Tentukan id_status dan id_satker berdasarkan session pengguna atau input form
            // Jika Anda memiliki logika akses khusus, pertimbangkan untuk menanganinya di sini
            // Berdasarkan controller Inputartikel yang lama, ada logika $id_aksess == 1 atau lainnya
            // Saya mengasumsikan id_akses ini mungkin dari session atau input tersembunyi.
            // Untuk konsistensi dengan Inputberita, kita akan mengambil status dari form.
            // Jika ada logika berdasarkan role pengguna (misal admin bisa publish, user biasa draft),
            // maka logika tersebut perlu ditambahkan di sini.
            
            $id_status_to_save = $this->input->post('status', TRUE);
            $id_satker_to_save = $this->input->post('satker', TRUE);

            // Jika ada logika khusus berdasarkan $this->session->userdata('id_level_akses')
            // Anda bisa menambahkan if/else di sini. Contoh:
            // if ($this->session->userdata('id_level_akses') == '2') { // Contoh: Jika level aksesnya 'user biasa'
            //     $id_status_to_save = '2'; // Langsung set status ke 'Draft' atau 'Pending'
            //     $id_satker_to_save = $this->session->userdata('id_satker'); // Ambil id_satker dari session user
            // }

            // Simpan data ke database
            $data_simpan = [
                'judul_artikel'     => $judul_artikel_cleaned,
                'isi_artikel'       => $isi_artikel_cleaned,
                'penulis'           => $this->input->post('penulisartikel', TRUE),
                'id_satker'         => $id_satker_to_save,
                'url_image'         => $nama_file,
                'tanggal_posting'   => date('Y-m-d H:i:s'), // Menggunakan date() native PHP
                'id_status'         => $id_status_to_save
            ];

            $this->Artikel_model->simpan($data_simpan);
            $this->session->set_flashdata('success', 'Data telah disimpan.'); // Mengubah 'pesan' menjadi 'success'
            redirect('Inputartikel');
        }
    }
}