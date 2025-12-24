<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubahberita extends MY_Controller {

	public function __construct() {
		parent::__construct();
		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			$this->load->model('Berita_model');	
			$this->load->model('Satker_model');
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
			$this->load->library('html_purifier_lib');
			$config = array(
				array(
					'field'		=>	'judulberita',
					'label'		=>	'judul berita',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'editor',
					'label'		=>	'isi berita',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				)
			);
			
			$this->form_validation->set_rules($config);
		}
	}

	public function cari($id_berita) {
    $id_aksess = $this->session->userdata('id_akses');
    if ($id_aksess == 1) { 
        $data['detailberita'] = $this->Berita_model->select_filter_by_id_berita($id_berita);
        $data['satker'] = $this->Satker_model->select();
        $data['status'] = $this->Status_model->select();
        $this->render_page('ubah_berita', $data);
    } else {
        $this->session->unset_userdata('nama');
        $this->session->unset_userdata('status');
        redirect(base_url());
    }
}

public function ubah() {
    if ($this->session->userdata('status') != "login") {
        redirect(base_url());
    }

    $post = $this->input->post(NULL, TRUE);
    $id_berita = $post['idberita'];

    // 1. Validasi form
    $this->form_validation->set_rules('judulberita', 'Judul Berita',
        'required|min_length[5]|max_length[255]|regex_match[/^[a-zA-Z0-9\s\.,]+$/]',
        [
            'required' => 'Judul wajib diisi.',
            'min_length' => 'Judul minimal %s karakter.',
            'max_length' => 'Judul maksimal %s karakter.',
            'regex_match' => 'Judul hanya boleh huruf, angka, spasi, titik, dan koma.'
        ]
    );
    $this->form_validation->set_rules('editor', 'Isi Berita',
        'required',
        [
            'required' => 'Isi wajib diisi.',
        ]
    );
    $this->form_validation->set_rules('penulisberita', 'Penulis Berita',
        'required|regex_match[/^[a-zA-Z0-9\s\.,\/]+$/]',
        [
            'required' => 'Penulis wajib diisi.',
            'regex_match' => 'Penulis hanya boleh huruf, angka, spasi, titik, dan koma.'
        ]
    );
    $this->form_validation->set_rules('satker', 'Satuan Kerja',
        'required|numeric',
        ['required' => 'Satker wajib dipilih.', 'numeric' => 'Satker tidak valid.']
    );
    $this->form_validation->set_rules('status', 'Status',
        'required|in_list[1,2,3]',
        ['required' => 'Status wajib dipilih.', 'in_list' => 'Status tidak valid.']
    );

    if ($this->form_validation->run() === FALSE) {
        // Simpan pesan error ke flashdata
        $errors = validation_errors();
        $this->session->set_flashdata('error', $errors);
        // Redirect kembali ke halaman form
        redirect('ubahberita/cari/' . $id_berita);
        return;
    }

    // Sanitasi input
    $judul = strip_tags($post['judulberita']);
    $isi = $this->html_purifier_lib->purify($post['editor'], FALSE);
    $penulis = strip_tags($post['penulisberita']);

    // 2. Jika tanpa gambar → langsung update
    if (empty($_FILES['gambarberita']['name'])) {
        $this->Berita_model->update($id_berita, [
            'judul_berita' => $judul,
            'isi_berita' => $isi,
            'penulis' => $penulis,
            'id_satker' => $post['satker'],
            'id_status' => $post['status']
        ]);
        $this->session->set_flashdata('pesan', 'Berita berhasil diperbarui.');
        redirect('ubahberita/cari/' . $id_berita);
        return;
    }

    // 3. Debug upload file
    if ($_FILES['gambarberita']['error'] !== 0) {
        show_error('Upload error kode: ' . $_FILES['gambarberita']['error'], 500);
    }

    $tmp = $_FILES['gambarberita']['tmp_name'];
    $mime = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $tmp);
    if (!in_array($mime, ['image/jpeg','image/png','image/gif'])) {
        show_error('MIME tidak valid: ' . $mime, 415);
    }

    $info = getimagesize($tmp);
    if (!$info) show_error('Bukan file gambar yang valid.', 422);
    list($w, $h) = $info;
    if ($_FILES['gambarberita']['size'] > 1024*1024) show_error('Ukuran gambar lebih dari 1MB.', 413);
    if ($w < 1279 || $h < 719 || $w > 1280 || $h > 720) {
        show_error("Dimensi gambar salah: {$w}×{$h}px", 422);
    }

    // 4. Setup konfigurasi upload CI
    $uploadPath = realpath(FCPATH.'img/bg-img');
    if (!$uploadPath || !is_writable($uploadPath)) {
        show_error('Upload path tidak valid atau tidak writable: ' . print_r($uploadPath, TRUE), 500);
    }

    $acak = rand(100000, 999999);
    $ext = pathinfo($_FILES['gambarberita']['name'], PATHINFO_EXTENSION);
    $namaunique = 'gambarberita_' . time() . '_' . $acak . '.' . $ext;

    $config = [
        'upload_path'   => $uploadPath,
        'allowed_types' => 'gif|jpg|jpeg|png',
        'file_name'     => $namaunique,
        'max_size'      => 1024,
        'max_width'     => 1280,
        'max_height'    => 720,
        'detect_mime'   => TRUE,
        'mod_mime_fix'  => TRUE
    ];

    $this->load->library('upload', $config);
    $this->upload->initialize($config);

    if (!$this->upload->do_upload('gambarberita')) {
        show_error('Upload CI gagal: ' . $this->upload->display_errors('', ''), 500);
    }

    // 5. Proses jika upload sukses
    $this->Berita_model->update($id_berita, [
        'judul_berita' => $judul,
        'isi_berita' => $isi,
        'penulis' => $penulis,
        'id_satker' => $post['satker'],
        'id_status' => $post['status'],
        'url_image' => $namaunique
    ]);

    // Hapus gambar lama
    $old = $post['urlimage'];
    $oldPath = realpath(FCPATH.'img/bg-img/'.$old);
    if ($old && file_exists($oldPath)) {
        unlink($oldPath);
    }

    $this->session->set_flashdata('pesan', 'Berita & gambar berhasil diperbarui.');
    redirect('ubahberita/cari/' . $id_berita);
}


}