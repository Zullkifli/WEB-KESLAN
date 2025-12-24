<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Listunduhan extends MY_Controller {
	public function __construct() {
        parent::__construct();
    	if($this->session->userdata('status') != "login"){
    		redirect(base_url());
    	}else{
            $this->load->helper(array('text'));
    		$this->load->model('Unduhan_model');
            $this->load->library('html_purifier_lib');
                
    	}
	}

	public function index() {
		$jumlah_data = $this->Unduhan_model->jumlah_data();
		$config['base_url'] = base_url().'Listunduhan/index/';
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
        // $data['unduhan'] = $this->Unduhan_model->select($config['per_page'],$from);
        $data['unduhan'] = $this->bersihkan_artikel($this->Unduhan_model->select($config['per_page'],$from));

        $data['pagination'] = $this->pagination->create_links();
        $this->render_page('list_unduhan',$data);
	}

    private function bersihkan_artikel($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a['nama_unduhan'] = htmlspecialchars($a['nama_unduhan'], ENT_QUOTES, 'UTF-8');
            $a['isi_unduhan'] = $this->html_purifier_lib->purify($a['isi_unduhan']);
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }

}