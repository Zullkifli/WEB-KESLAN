<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubahprodukhukum extends MY_Controller {

	public function __construct() {
		parent::__construct();

		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {
			$this->load->model('Produkhukum_model');
			$this->load->model('Status_model');
			$this->load->model('Produkhukum_model');

			$this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
		}
	}

	public function cari($id) {
		$data['detailprodukhukum'] = $this->db->get_where('produk_hukum', ['id' => $id])->row();
		$data['status'] = $this->Status_model->select();
        $data['jenisprodukhukum'] = $this->Produkhukum_model->countJenisProdukHukum();

        $this->render_page('ubah_produkhukum', $data);
	}

	public function ubah() {
    if ($this->session->userdata('status') != "login") {
        redirect(base_url());
    }

    // 1. Setting rule validasi inline termasuk pola regex
    $config = [
        [
            'field' => 'nperaturan',
            'label' => 'Nomor Peraturan',
            'rules' => 'required|regex_match[/^[a-zA-Z0-9\s\.,\/]+$/]',
            'errors' => [
                'required' => '%s tidak boleh kosong.',
                'regex_match' => '%s hanya boleh huruf, angka, spasi, titik, koma, dan garis miring.'
            ]
        ],
        [
            'field' => 'tentangperaturan',
            'label' => 'Tentang',
            'rules' => 'required|regex_match[/^[a-zA-Z0-9\s\.,\/]+$/]',
            'errors' => [
                'required' => '%s tidak boleh kosong.',
                'regex_match' => '%s hanya boleh huruf, angka, spasi, titik, koma, dan garis miring.'
            ]
        ],
        [
            'field' => 'tahun',
            'label' => 'Tahun',
            'rules' => 'required|numeric',
            'errors' => [
                'required' => '%s tidak boleh kosong.',
                'numeric' => '%s harus berupa angka.'
            ]
        ]
    ];

    // Tambahkan rule jika ada file yang diupload
    if (!empty($_FILES['fileunduhan']['name'])) {
        $config[] = [
            'field' => 'fileunduhan',
            'label' => 'File Unduhan',
            'rules' => 'required',
            'errors' => [
                'required' => '%s tidak boleh kosong.'
            ]
        ];
    }

    $this->form_validation->set_rules($config);

    // 2. Jalankan validasi
    if ($this->form_validation->run() === FALSE) {
        $data['detailprodukhukum'] = $this->db->get_where('produk_hukum', ['id' => $this->input->post('id')])->row();
        $data['status'] = $this->Status_model->select();
        $data['jenisprodukhukum'] = $this->Produkhukum_model->countJenisProdukHukum();
        $this->session->set_flashdata('error', validation_errors());
        $this->render_page('ubah_produkhukum', $data);
        return;
    }

    // 3. Proses penyimpanan
    $dataRow = $this->db->get_where('produk_hukum', ['id' => $this->input->post('id')])->row();
    date_default_timezone_set("Asia/Jakarta");
    $now = date('Y-m-d H:i:s');

    // 3a. Jika ada file diupload, lakukan validasi manual
    $namaUnique = $dataRow->url_unduhan;
    if (!empty($_FILES['fileunduhan']['name'])) {
        $tmp = $_FILES['fileunduhan']['tmp_name'];
        $mime = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $tmp);
        $size = $_FILES['fileunduhan']['size'];
        if ($mime !== 'application/pdf' || $size > 10 * 1024 * 1024) {
            $data['detailprodukhukum'] = $dataRow;
            $data['status'] = $this->Status_model->select();
            $data['jenisprodukhukum'] = $this->Produkhukum_model->countJenisProdukHukum();
            $this->session->set_flashdata('error', 'File harus PDF dan ≤ 10MB.');
            return $this->render_page('ubah_produkhukum', $data);
        }

        // Proses upload
        $acak = rand(0, 999999);
        $ext = pathinfo($_FILES['fileunduhan']['name'], PATHINFO_EXTENSION);
        $namaUnique = "fileunduhan_" . time() . "_{$acak}.{$ext}";
        $uploadCfg = [
            'upload_path' => './unduhan/',
            'allowed_types' => 'pdf',
            'file_name' => $namaUnique,
            'max_size' => 10240
        ];
        $this->load->library('upload', $uploadCfg);
        if (!$this->upload->do_upload('fileunduhan')) {
            $data['detailprodukhukum'] = $dataRow;
            $data['status'] = $this->Status_model->select();
            $data['jenisprodukhukum'] = $this->Produkhukum_model->countJenisProdukHukum();
            $this->session->set_flashdata('error', $this->upload->display_errors());
            return $this->render_page('ubah_produkhukum', $data);
        }
        // Hapus file lama jika ada
        if (file_exists('./unduhan/' . $dataRow->url_unduhan)) {
            unlink('./unduhan/' . $dataRow->url_unduhan);
        }
    }

    // 3b. Bersihkan teks input
    $updated = [
        'jenis_produk_hukum_id' => $this->input->post('jenisprodukhukum', TRUE),
        'nomor_peraturan' => strip_tags($this->input->post('nperaturan', TRUE)),
        'tahun' => strip_tags($this->input->post('tahun', TRUE)),
        'tentang' => strip_tags($this->input->post('tentangperaturan', TRUE)),
        'url_unduhan' => $namaUnique,
        'id_status' => $this->input->post('status', TRUE),
        'tanggal_update' => $now
    ];

    $this->Produkhukum_model->update($dataRow->id, $updated);
    $this->session->set_flashdata('pesan', 'Data berhasil diperbaharui');
    redirect('ubahprodukhukum/cari/' . $dataRow->id);
}
}