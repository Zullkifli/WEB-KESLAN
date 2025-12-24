<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Listsimgos extends MY_Controller {
	public function __construct() {
        parent::__construct();
    	if($this->session->userdata('status') != "login"){
    		redirect(base_url());
    	}else{
    		$this->load->model('Simgos_model');
            $this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
    	}
	}

	public function index() {
		$jumlah_data = $this->Simgos_model->jumlah_data();
		$config['base_url'] = base_url().'Listsimgos/index/';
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
        // $data['apps'] = $this->Simgos_model->select($config['per_page'],$from);
        $data['apps'] = $this->bersihkan_artikel($this->Simgos_model->select($config['per_page'],$from));
        
        $data['pagination'] = $this->pagination->create_links();
        $data['dashboard'] = $this->Simgos_model->get_dashboard_data();
       
       
        $this->render_page('list_simgos',$data);
	}

    private function bersihkan_artikel($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a['kode_rs'] = htmlspecialchars($a['kode_rs'], ENT_QUOTES, 'UTF-8');
            $a['nama_rs'] = htmlspecialchars($a['nama_rs'], ENT_QUOTES, 'UTF-8');
            $a['kab_kota'] = htmlspecialchars($a['kab_kota'], ENT_QUOTES, 'UTF-8');
            $a['tgl_operasional'] = htmlspecialchars($a['tgl_operasional'], ENT_QUOTES, 'UTF-8');
           
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }
    
    private function bersihkan_artikel2($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a['mendaftar_satusehat'] = htmlspecialchars($a['mendaftar_satusehat'], ENT_QUOTES, 'UTF-8');
            $a['terintegrasi_satusehat'] = htmlspecialchars($a['terintegrasi_satusehat'], ENT_QUOTES, 'UTF-8');
            $a['terkoneksi_satusehat'] = htmlspecialchars($a['terkoneksi_satusehat'], ENT_QUOTES, 'UTF-8');
            $a['instalasi'] = htmlspecialchars($a['instalasi'], ENT_QUOTES, 'UTF-8');
            $a['mastering'] = htmlspecialchars($a['mastering'], ENT_QUOTES, 'UTF-8');
            $a['ujicoba'] = htmlspecialchars($a['ujicoba'], ENT_QUOTES, 'UTF-8');
            $a['implementasidanintegrasi'] = htmlspecialchars($a['implementasidanintegrasi'], ENT_QUOTES, 'UTF-8');
            $a['tgl_update'] = htmlspecialchars($a['tgl_update'], ENT_QUOTES, 'UTF-8');
           
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }
}