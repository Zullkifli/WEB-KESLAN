<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputapp extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
        } else {
            $this->load->model('App_model');
            $this->load->model('Status_model');
            $this->load->library('form_validation');
            // Helper 'seo' tidak diperlukan di sini jika hanya untuk simpan data dasar
            // $this->load->helper('seo'); 
        }
    }

    public function index()
    {
        $data['status'] = $this->Status_model->select();
        $this->render_page('input_app', $data);
    }

    public function simpan()
    {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
        } else {
            $post = $this->input->post(NULL, TRUE); // TRUE = aktifkan xss_clean

            // Aturan validasi
            $this->form_validation->set_rules('namasingkatapp', 'Nama Singkat App', 'required|alpha_numeric_spaces', [
                'required' => 'Nama Singkat App wajib diisi.',
                'alpha_numeric_spaces' => 'Nama Singkat App hanya boleh huruf, angka, dan spasi.'
            ]);

            $this->form_validation->set_rules('urlapp', 'URL App', 'required|valid_url', [
                'required' => 'URL App wajib diisi.',
                'valid_url' => 'Format URL App tidak valid.'
            ]);

            $this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
                'required' => 'Status wajib dipilih.',
                'in_list' => 'Status tidak valid.'
            ]);

            if ($this->form_validation->run() == FALSE) {
                // Kirim kembali ke view dengan error validasi
                $data['status'] = $this->Status_model->select();
                $this->render_page('input_app', $data);
                return;
            }

            $nama_file = null;
            if (!empty($_FILES['gambarapp']['name'])) {
                $tmpFile = $_FILES['gambarapp']['tmp_name'];
                $originalName = $_FILES['gambarapp']['name'];
                $fileError = $_FILES['gambarapp']['error'];
                $fileSize = $_FILES['gambarapp']['size'];

                // Cek error upload
                if ($fileError !== 0) {
                    $data['errormessage'] = ['error' => 'Terjadi kesalahan saat upload file.'];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_app', $data);
                    return;
                }

                // Cek ukuran file max 2MB (optional, bisa sesuaikan)
                if ($fileSize > 2 * 1024 * 1024) {
                    $data['errormessage'] = ['error' => 'Ukuran file maksimal 2MB.'];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_app', $data);
                    return;
                }

                // Validasi MIME type file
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
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_app', $data);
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
                    $this->render_page('input_app', $data);
                    return;
                }

                $img = imagecreatefromstring($fileContent);
                if ($img === false) {
                    $data['errormessage'] = ['error' => "Gagal memproses gambar."];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_app', $data);
                    return;
                }

                // Cek apakah file benar-benar gambar
                if (!getimagesize($tmpFile)) {
                    $data['errormessage'] = ['error' => "File bukan gambar yang valid."];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_app', $data);
                    return;
                }

                // Proses ulang gambar untuk membersihkan konten tersembunyi
                $img = imagecreatefromstring(file_get_contents($tmpFile));
                if ($img === false) {
                    $data['errormessage'] = ['error' => "Gagal memproses gambar."];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_app', $data);
                    return;
                }

                // Buat nama file unik sesuai MIME (bukan asal ekstensi original)
                $acak = rand(100000, 999999);
                $nama_file = 'gambarapp_' . time() . '_' . $acak . '.' . $mimeToExt[$mimeType];
                $destination = './img/bg-img/' . $nama_file;

                // Simpan ulang gambar ke lokasi tujuan
                if ($mimeType === 'image/jpeg') {
                    $saved = imagejpeg($img, $destination, 90);
                } elseif ($mimeType === 'image/png') {
                    $saved = imagepng($img, $destination);
                } else {
                    $saved = false;
                }
                imagedestroy($img);

                if (!$saved) {
                    $data['errormessage'] = ['error' => 'Gagal menyimpan file gambar.'];
                    $data['status'] = $this->Status_model->select();
                    $this->render_page('input_app', $data);
                    return;
                }

                // Jika sampai sini, file berhasil diupload dan diproses
                // Simpan nama file ke DB atau proses berikutnya
            } else {
                $data['errormessage'] = ['error' => 'Gambar App wajib diunggah.'];
                $data['status'] = $this->Status_model->select();
                $this->render_page('input_app', $data);
                return;
            }


            // Simpan data ke database
            $data_simpan = [
                'nama_singkat_app'  => $this->input->post('namasingkatapp', TRUE),
                'url_app'           => $this->input->post('urlapp', TRUE),
                'url_image'         => $nama_file,
                'tanggal_posting'   => date('Y-m-d H:i:s'),
                'id_status'         => $this->input->post('status', TRUE)
            ];

            $this->App_model->simpan($data_simpan);
            $this->session->set_flashdata('success', 'Data telah disimpan.');
            redirect('Inputapp');
        }
    }
}
