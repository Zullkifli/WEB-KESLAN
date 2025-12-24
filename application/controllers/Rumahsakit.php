<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rumahsakit extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Propinsi_new_model');
        $this->load->model('Kabkota_new_model');
		$this->load->model('Rumahsakit_model');
		$this->load->model('Rumahsakitpelayanan_model');
		// $this->load->model('Ketersediaanpelayanan_model');
		// $this->load->model('Ketersediaannakes_model');
		// $this->load->model('Ketersediaanalkes_model');
		$this->load->helper(array('url','download','text'));
        $this->load->library('secure');
		$this->load->library('html_purifier_lib'); 
		$this->load->library(['form_validation']);
		$this->load->helper('url');
        $this->load->helper('image_helper');
	}

	public function index() {
		// Fetch the propinsi data
		$data['allPropinsi'] = $this->Propinsi_new_model->get();
		
		// Check if the data is valid and is an array
		if (!empty($data['allPropinsi']) && is_array($data['allPropinsi'])) {
			foreach ($data['allPropinsi'] as $key => $propinsi) {
				// Ensure that $propinsi is an object and contains the 'nama' property before sanitizing
				if (is_object($propinsi) && isset($propinsi->nama)) {
					// Sanitize the 'nama' field using HTMLPurifier
					$data['allPropinsi'][$key]->nama = $this->html_purifier_lib->purify($propinsi->nama);
				} else {
					// Handle the case where $propinsi is not an object or doesn't have the 'nama' property
					if (is_object($propinsi)) {
						// If it's an object, assign a default value to 'nama'
						$data['allPropinsi'][$key]->nama = 'Unknown';
					} else {
						// If $propinsi is not an object, handle accordingly (optional logging or error handling)
						log_message('error', 'Invalid propinsi data at index: ' . $key);
					}
				}
			}
		} else {
			// Handle the case where 'allPropinsi' is empty or not an array
			log_message('error', 'No data found for allPropinsi');
			$data['allPropinsi'] = []; // Set empty array to avoid issues in the view
		}
		
		// Render the page with the sanitized data
		$this->render_page('rumahsakit', $data);
	}

	public function cari() {
		$data['allPropinsi'] = $this->Propinsi_new_model->get();
		$propinsiId = $this->input->get('propinsi');
        $kodeKabkotaId = $this->input->get('kabkota');
		$namaPelayanan = $this->html_purifier_lib->purify($this->input->get('namapelayanan'));
		$namaRumahSakit = $this->html_purifier_lib->purify($this->input->get('namarumahsakit'));
		$page = floatval($this->uri->segment(4)) + 1;

		$data['rumahSakit'] = $this->Rumahsakit_model->getAll($propinsiId,$kodeKabkotaId,$namaPelayanan,$namaRumahSakit,$page);
	
		$config['base_url'] = base_url().'rumahsakit/cari/index/';
		$config['total_rows'] = $data['rumahSakit']['pagination']['totalNumberOfPages'];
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

        $this->render_page('rumahsakit',$data);
	}

	public function profile($id) {
        $rsId = $this->secure->decrypt($id);
		$data['rumahSakit'] = $this->Rumahsakit_model->show($rsId);
		$data['rumahSakitPelayanan'] = $this->Rumahsakitpelayanan_model->getAll($rsId);
		// $data['ketersediaanPelayanan'] = $this->Ketersediaanpelayanan_model->getFilterByKodeRS($kode_rs);
		// $data['ketersediaanNakes'] = $this->Ketersediaannakes_model->getGroupByJenisNakesFilterByKodeRS($kode_rs);
		// $data['ketersediaanAlkes'] = $this->Ketersediaanalkes_model->getFilterByKodeRS($kode_rs);
		$this->render_page('rumahsakit_profile',$data);
	}

    // public function secret($kode_rs) {
    //     echo json_encode([
    //         'data' => sprintf('http://192.168.50.142/webbuk/rumahsakit/profile/%s', $this->secure->encrypt($kode_rs)),
    //     ]);
    // }

	private function bersihkan_rumahsakit($rumahsakit_array) {
        $rumahsakit_bersih = [];

        foreach ($rumahsakit_array['data'] as $a) {
            $a['nama'] = htmlspecialchars($a['nama'], ENT_QUOTES, 'UTF-8');
            $a['alamat'] = htmlspecialchars($a['alamat'], ENT_QUOTES, 'UTF-8');
            $rumahsakit_bersih[] = $a;
        }

        return $rumahsakit_bersih;
    }

}