<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubahkalender extends MY_Controller {

	public function __construct() {
		parent::__construct();
		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			$this->load->model('Kalender_model');
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
			$this->load->library('html_purifier_lib');
			$config = array(
				array(
					'field'		=>	'judulkalender',
					'label'		=>	'judul kalender',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'editor',
					'label'		=>	'isi kalender',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'tanggalkalender',
					'label'		=>	'tanggal kalender',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				)
			);
			
			$this->form_validation->set_rules($config);
		}
	}

	public function cari($id_kegiatan) {
		$data['detailkalender'] = $this->Kalender_model->select_filter_by_id_kegiatan($id_kegiatan);
		$data['status'] = $this->Status_model->select();
        $this->render_page('ubah_kalender',$data);
	}

	public function ubah() {
    $post = $this->input->post(NULL, TRUE);
    $id_kegiatan = $post['idkegiatan'] ?? null;

    // 1. Aturan validasi
    $this->form_validation->set_rules('judulkalender', 'Judul', 'required|min_length[5]|max_length[255]|regex_match[/^[a-zA-Z0-9\s\.,]+$/]', ['required'=>'Isi wajib diisi.']);
    $this->form_validation->set_rules('editor', 'Isi', 'required', ['required'=>'Isi wajib diisi.']);

    // 2. Jalankan validasi sekali saja
    if ($this->form_validation->run() === FALSE) {

		$errors = validation_errors();
        $this->session->set_flashdata('error', $errors);
        // Debug: tampilkan error validasi
		$this->session->set_flashdata('pesan', 'Data telah disimpan');
    	redirect('ubahkalender/cari/' . $id_kegiatan);
        
    }

    // 3. Bersihkan input
    $judul = strip_tags($post['judulkalender']);
    $isi    = $this->html_purifier_lib->purify($post['editor'], FALSE);
    $tanggal = $this->input->post('tanggalkalender');
    $tanggalmulai = date('Y-m-d', strtotime($tanggal)) . ' 00:00:00';
    $tanggalselesai = date('Y-m-d', strtotime($tanggal)) . ' 23:59:59';

    // 4. Update tanpa validasi tambahan
    $array = [
        'judul_kegiatan'    => $judul,
        'isi_kegiatan'      => $isi,
        'tanggal_mulai'     => $tanggalmulai,
        'tanggal_selesai'   => $tanggalselesai,
        'id_status'         => $post['status']
    ];
    $ok = $this->Kalender_model->update($id_kegiatan, $array);

    if (!$ok) {
        show_error("Gagal update database untuk id_kegiatan: $id_kegiatan", 500);
    }

    // 5. Sukses
    $this->session->set_flashdata('pesan', 'Data telah disimpan');
    redirect('ubahkalender/cari/' . $id_kegiatan);
}


}