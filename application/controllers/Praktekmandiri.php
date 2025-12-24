<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Praktekmandiri extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Propinsi_new_model');
        $this->load->model('Kabkota_new_model');
		$this->load->model('Praktekmandiri_model');
		$this->load->model('Kategoripraktekmandiri_model');
		$this->load->helper(array('url','download','text'));
        $this->load->library('secure');
		
        $this->load->library('html_purifier_lib');
	}

	public function index() {
		$data['allPropinsi'] = $this->Propinsi_new_model->get();
		$data['kategori'] = $this->Kategoripraktekmandiri_model->get();

		if (is_array($data['allPropinsi'])) {
			foreach ($data['allPropinsi'] as $key => $item) {
				// Cek apakah $item adalah objek dan memiliki properti yang diinginkan
				if (is_object($item) && isset($item->nama)) {
					// Escape setiap properti yang berisiko
					$data['allPropinsi'][$key]->nama = htmlspecialchars($item->nama, ENT_QUOTES, 'UTF-8');
					// Tambahkan lebih banyak properti jika diperlukan
				}
			}
		}
		if (is_array($data['kategori'])) {
			foreach ($data['kategori'] as $key => $item) {
				// Cek apakah $item adalah objek dan memiliki properti yang diinginkan
				if (is_object($item) && isset($item->nama)) {
					// Escape setiap properti yang berisiko
					$data['kategori'][$key]->nama = htmlspecialchars($item->nama, ENT_QUOTES, 'UTF-8');
					// Tambahkan lebih banyak properti jika diperlukan
				}
			}
		}
        $this->render_page('praktekmandiri',$data);
		$curl = curl_init();
	}

	public function cari() {
		$data['allPropinsi'] = $this->Propinsi_new_model->get();
		$data['kategori'] = $this->Kategoripraktekmandiri_model->get();
		$provinsiId = $this->input->get('propinsi', TRUE);
        $kabKotaId = $this->input->get('kabkota', TRUE);
		$kategoriId = $this->input->get('kategori', TRUE);
		$nama = $this->input->get('nama', TRUE);
		$page = floatval($this->uri->segment(4)) + 1;
		
		$data['praktekMandiri'] = $this->Praktekmandiri_model->getAll($provinsiId,$kabKotaId,$kategoriId,$nama,$page);
		
		$config['base_url'] = base_url().'praktekmandiri/cari/index/';
		$config['total_rows'] = $data['praktekMandiri']['pagination']['totalNumberOfPages'];
		$config['per_page'] = 1;
		$from = $this->uri->segment(4);
		
		
		$config['first_link']       	= 'First';
		$config['last_link']        	= 'Last';
		$config['next_link']        	= 'Next';
		$config['prev_link']        	= 'Prev';
		$config['full_tag_open']    	= '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
		$config['full_tag_close']   	= '</ul></nav></div>';
		$config['num_tag_open']     	= '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']    	= '</span></li>';
		$config['cur_tag_open']     	= '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close']    	= '<span class="sr-only">(current)</span></span></li>';
		$config['next_tag_open']    	= '<li class="page-item"><span class="page-link">';
		$config['next_tagl_close']  	= '<span aria-hidden="true">&raquo;</span></span></li>';
		$config['prev_tag_open']    	= '<li class="page-item"><span class="page-link">';
		$config['prev_tagl_close']  	= '</span>Next</li>';
		$config['first_tag_open']   	= '<li class="page-item"><span class="page-link">';
		$config['first_tagl_close'] 	= '</span></li>';
		$config['last_tag_open']    	= '<li class="page-item"><span class="page-link">';
		$config['last_tagl_close']  	= '</span></li>';
		$config['reuse_query_string']   = true;

		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();

        $this->render_page('praktekmandiri',$data);
	}

	public function profile($id) {
        $praktekMandiriId = $this->secure->decrypt($id);
		$data['praktekMandiri'] = $this->Praktekmandiri_model->show($praktekMandiriId);
		$this->render_page('praktekmandiri_profil',$data);
	}

}