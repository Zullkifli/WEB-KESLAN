<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Listinfografis extends MY_Controller {
	public function __construct() {
        parent::__construct();
    	if($this->session->userdata('status') != "login"){
    		redirect(base_url());
    	}else{
    		$this->load->model('Infografis_model');
    	}
	}

	public function index() {
		$jumlah_data = $this->Infografis_model->jumlah_data();
		$config['base_url'] = base_url().'Listinfografis/index/';
        $config['total_rows'] = $jumlah_data;
        $config['per_page'] = 5;
        $from = $this->uri->segment(3);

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

        $this->pagination->initialize($config);
        $data['infografis'] = $this->Infografis_model->select($config['per_page'],$from);

        foreach ($data['infografis'] as $key => $infografis_item) {
            $data['infografis'][$key] = array_map('htmlspecialchars', $infografis_item);
        }

        $data['pagination'] = $this->pagination->create_links();
        $this->render_page('list_infografis',$data);
	}


    
}