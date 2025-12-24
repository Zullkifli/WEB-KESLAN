<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputberita extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
        } else {
            $this->load->model('Berita_model');
            $this->load->model('Satker_model');
            $this->load->model('Status_model');
            $this->load->library('form_validation');
            $this->load->library('html_purifier_lib'); // Load the HTML Purifier library
            // $this->load->helper('seo'); 
            // $this->load->helper('form'); 
        }
    }

    public function index()
    {
        $data['satker'] = $this->Satker_model->select();
        $data['status'] = $this->Status_model->select();
        $this->render_page('input_berita', $data);
    }

    public function simpan()
    {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
        } else {
            $post = $this->input->post(NULL, TRUE); // TRUE = aktifkan xss_clean

            // Aturan validasi
            $this->form_validation->set_rules('judulberita', 'Judul Berita', 'required|min_length[5]|max_length[255]|alpha_numeric_spaces', [
                'required' => 'Judul Berita wajib diisi.',
                'min_length' => 'Judul Berita minimal %s karakter.',
                'max_length' => 'Judul Berita maksimal %s karakter.',
                'alpha_numeric_spaces' => 'Judul Berita hanya boleh huruf, angka, dan spasi.'
            ]);

            $this->form_validation->set_rules('editor', 'Isi Berita', 'required', [
                'required' => 'Isi Berita wajib diisi.'
            ]);

            $this->form_validation->set_rules('penulisberita', 'Penulis Berita', 'required|alpha_numeric_spaces', [
                'required' => 'Penulis Berita wajib diisi.',
                'alpha_numeric_spaces' => 'Penulis Berita hanya boleh huruf, angka, dan spasi.'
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
                $this->render_page('input_berita', $data);
                return;
            }

            // Upload file dengan validasi MIME manual
            $nama_file = null;
            if (!empty($_FILES['gambarberita']['name'])) {
                $tmpFile = $_FILES['gambarberita']['tmp_name'];
                $originalName = $_FILES['gambarberita']['name'];
                $fileError = $_FILES['gambarberita']['error'];

                if ($fileError !== 0) {
                    $data['errormessage'] = ['error' => 'Terjadi kesalahan saat upload file (Kode: ' . $fileError . ').'];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_berita', $data);
                    return;
                }

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $tmpFile);
                finfo_close($finfo);

                $allowedMimes = ['image/jpeg', 'image/png'];
                $mimeToExt = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png'
                ];

                if (!in_array($mimeType, $allowedMimes)) {
                    $data['errormessage'] = ['error' => "Jenis file tidak diizinkan. (MIME: $mimeType)"];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_berita', $data);
                    return;
                }

                // Cek ekstensi sesuai MIME
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                if ($ext !== $mimeToExt[$mimeType]) {
                    $data['errormessage'] = ['error' => "Ekstensi file tidak sesuai dengan tipe MIME."];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_app', $data);
                    return;
                }

                // Proses ulang gambar untuk membersihkan konten tersembunyi
                $fileContent = file_get_contents($tmpFile);

                // Cek apakah file mengandung tag PHP
                if (strpos($fileContent, '<?php') !== false) {
                    $data['errormessage'] = ['error' => "Gagal Jenis file tidak di izinkan."];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_berita', $data);
                    return;
                }

                $img = imagecreatefromstring($fileContent);
                if ($img === false) {
                    $data['errormessage'] = ['error' => "Gagal memproses gambar."];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_berita', $data);
                    return;
                }

                // Cek apakah file benar-benar gambar
                if (!getimagesize($tmpFile)) {
                    $data['errormessage'] = ['error' => "File bukan gambar yang valid."];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_berita', $data);
                    return;
                }

                // Proses ulang gambar untuk membersihkan konten tersembunyi
                $img = imagecreatefromstring(file_get_contents($tmpFile));
                if ($img === false) {
                    $data['errormessage'] = ['error' => "Gagal memproses gambar."];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_berita', $data);
                    return;
                }

                // Validasi ukuran dan dimensi gambar sebelum diunggah
                list($width, $height) = getimagesize($tmpFile);
                $fileSize = $_FILES['gambarberita']['size']; // in bytes

                $maxSizeKB = 1024; // 1 MB
                $minWidth = 1279;
                $minHeight = 719;
                $maxWidth = 1280;
                $maxHeight = 720;

                if ($fileSize > ($maxSizeKB * 1024)) {
                    $data['errormessage'] = ['error' => 'Ukuran file terlalu besar. Maksimal ' . $maxSizeKB . ' KB.'];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_berita', $data);
                    return;
                }

                if ($width < $minWidth || $height < $minHeight || $width > $maxWidth || $height > $maxHeight) {
                    $data['errormessage'] = ['error' => "Dimensi gambar tidak sesuai. Min: {$minWidth}x{$minHeight} px, Max: {$maxWidth}x{$maxHeight} px. Saat ini: {$width}x{$height} px."];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_berita', $data);
                    return;
                }

                // Buat nama file unik
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                $acak = rand(100000, 999999);
                $nama_file = 'gambarberita_' . time() . '_' . $acak . '.' . $ext;
                $destination = './img/bg-img/' . $nama_file;

                if (!move_uploaded_file($tmpFile, $destination)) {
                    $data['errormessage'] = ['error' => 'Gagal menyimpan file gambar.'];
                    $data['satker'] = $this->Satker_model->select();
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_berita', $data);
                    return;
                }
            } else {
                $data['errormessage'] = ['error' => 'Gambar Berita wajib diunggah.'];
                $data['satker'] = $this->Satker_model->select();
                $data['status'] = $this->Status_model->select();
                $this->render_page('input_berita', $data);
                return;
            }

            // Bersihkan isi berita menggunakan HTML Purifier
            $isi_berita_raw = $this->input->post('editor', FALSE); // FALSE agar tidak di-xss_clean oleh CI sebelum dipurifikasi
            $isi_berita_cleaned = $this->html_purifier_lib->purify($isi_berita_raw);

            // Bersihkan judul berita (strip_tags untuk menghilangkan HTML, kemudian xss_clean by CI)
            $judul_berita_cleaned = $this->input->post('judulberita', TRUE); // TRUE untuk xss_clean
            $judul_berita_cleaned = strip_tags($judul_berita_cleaned);

            // Simpan data ke database
            $data_simpan = [
                'judul_berita'      => $judul_berita_cleaned,
                'isi_berita'        => $isi_berita_cleaned,
                'penulis'           => $this->input->post('penulisberita', TRUE),
                'id_satker'         => $this->input->post('satker', TRUE),
                'url_image'         => $nama_file,
                'tanggal_posting'   => date('Y-m-d H:i:s'), // Menggunakan date() native PHP
                'id_status'         => $this->input->post('status', TRUE)
            ];

            $this->Berita_model->simpan($data_simpan);
            $this->session->set_flashdata('success', 'Data telah disimpan.');
            redirect('Inputberita');
        }
    }
}
