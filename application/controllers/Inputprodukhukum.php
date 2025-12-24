<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputprodukhukum extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
        } else {
            $this->load->model('Satker_model');
            $this->load->model('Produkhukum_model');
            $this->load->model('Status_model');
            $this->load->helper('seo');
            $this->load->library('session');
            $this->load->library('form_validation');
        }
    }

    public function index()
    {
        $data['satker'] = $this->Satker_model->select();
        $data['jenisprodukhukum'] = $this->Produkhukum_model->getjenisprodukhukum();
        $data['status'] = $this->Status_model->select();
        $this->render_page('Inputprodukhukumview', $data);
    }

    public function listprodukhukum() {}

    public function simpanprodukhukum()
    {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
            return;
        }

        $this->load->library('form_validation');

        // Validasi form input
        $this->form_validation->set_rules('jenisprodukhukum', 'Jenis Produk Hukum', 'required|in_list[1,2,3,4]', [
            'required' => 'Jenis Produk Hukum wajib dipilih.',
            'in_list' => 'Jenis Produk Hukum tidak valid.'
        ]);

        $this->form_validation->set_rules('nperaturan', 'Nomor Peraturan', 'required|regex_match[/^[a-zA-Z0-9\s.\-\/]+$/]', [
            'required' => 'Nomor Peraturan wajib diisi.',
            'regex_match' => 'Nomor Peraturan hanya boleh berisi huruf, angka, titik, garis miring, dan spasi.'
        ]);

        $this->form_validation->set_rules('tahun', 'Tahun', 'required|numeric|exact_length[4]|greater_than[1900]', [
            'required' => 'Tahun wajib diisi.',
            'numeric' => 'Tahun harus berupa angka.',
            'exact_length' => 'Tahun harus terdiri dari 4 digit.',
            'greater_than' => 'Tahun harus lebih besar dari 1900.'
        ]);

        $this->form_validation->set_rules('tentangperaturan', 'Tentang Peraturan', 'required|regex_match[/^[a-zA-Z0-9\s.,\-\/()]+$/]', [
            'required' => 'Tentang Peraturan wajib diisi.',
            'regex_match' => 'Tentang Peraturan hanya boleh huruf, angka, dan simbol umum.'
        ]);

        $this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
            'required' => 'Status wajib dipilih.',
            'in_list' => 'Status tidak valid.'
        ]);

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('Inputprodukhukum');
            return;
        }

        // Upload file dengan validasi MIME dan signature file PDF
        $nama_file = null;
        if (!empty($_FILES['fileunduhan']['name'])) {
            $tmpFile = $_FILES['fileunduhan']['tmp_name'];
            $originalName = $_FILES['fileunduhan']['name'];
            $fileError = $_FILES['fileunduhan']['error'];

            if ($fileError !== 0) {
                $this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file.');
                redirect('Inputprodukhukum');
                return;
            }

            // Validasi MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $tmpFile);
            finfo_close($finfo);

            if ($mimeType !== 'application/pdf') {
                $this->session->set_flashdata('error', "Jenis file tidak diizinkan. (MIME: $mimeType)");
                redirect('Inputprodukhukum');
                return;
            }

            // Cek ekstensi file (case insensitive)
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            if ($ext !== 'pdf') {
                $this->session->set_flashdata('error', 'File harus berformat PDF.');
                redirect('Inputprodukhukum');
                return;
            }

            // Cek header file (harus mulai dengan %PDF-)
            $fp = fopen($tmpFile, 'rb');
            $header = fread($fp, 5);
            fclose($fp);
            if ($header !== '%PDF-') {
                $this->session->set_flashdata('error', 'File bukan PDF yang valid.');
                redirect('Inputprodukhukum');
                return;
            }

            // Scan isi file, pastikan tidak ada tag PHP
            $content = file_get_contents($tmpFile);
            if (preg_match('/<\?(php|=)/i', $content)) {
                $this->session->set_flashdata('error', 'File bukan PDF yang valid.');
                redirect('Inputprodukhukum');
                return;
            }

            // Jika lolos semua, simpan file dengan nama unik
            $acak = rand(100000, 999999);
            $nama_file = 'fileunduhan' . time() . '_' . $acak . '.pdf';
            $destination = './unduhan/' . $nama_file;

            if (!move_uploaded_file($tmpFile, $destination)) {
                $this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file.');
                redirect('Inputprodukhukum');
                return;
            }
        }


        // Load helper date & set timezone
        $this->load->helper('date');
        date_default_timezone_set("Asia/Jakarta");
        $now = mdate('%Y-%m-%d %H:%i:%s', now());

        // Siapkan data untuk simpan
        $data = [
            'jenis_produk_hukum_id' => $this->input->post('jenisprodukhukum', TRUE),
            'nomor_peraturan'       => $this->input->post('nperaturan', TRUE),
            'tahun'                 => $this->input->post('tahun', TRUE),
            'tentang'               => $this->input->post('tentangperaturan', TRUE),
            'url_unduhan'           => $nama_file,
            'tanggal_posting'       => $now,
            'id_status'             => $this->input->post('status', TRUE)
        ];

        // Simpan data ke model
        $this->Produkhukum_model->simpan($data);

        $this->session->set_flashdata('success', 'Data telah disimpan');
        redirect('Inputprodukhukum');
    }


    public function updateprodukhukum() {}
}
