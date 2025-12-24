<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akreditasi extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Propinsi_new_model');
        $this->load->model('Kabkota_new_model');
		$this->load->model('Akreditasi_model');
		$this->load->helper(array('url','download','text'));
        $this->load->library('secure');
	}

	public function index() {
		$data['allPropinsi'] = $this->Propinsi_new_model->get();
        $this->render_page('akreditasi',$data);
	}

	public function cari() {
		$data['allPropinsi'] = $this->Propinsi_new_model->get();
		$provinsiId = $this->input->get('propinsi');
        $kabKotaId = $this->input->get('kabkota');
		$jenisFaskes = $this->input->get('jenisFaskes');
		$namaFaskes = $this->input->get('namaFaskes');
		// var_dump($nama);
		$page = floatval($this->uri->segment(4)) + 1;
		
		$data['akreditasi'] = $this->Akreditasi_model->getAll($jenisFaskes,$namaFaskes,$provinsiId,$kabKotaId,$page);
		
		$config['base_url'] = base_url().'akreditasi/cari/index/';
		$config['total_rows'] = $data['akreditasi']['pagination']['totalNumberOfPages'];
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

        $this->render_page('akreditasi',$data);
	}
}