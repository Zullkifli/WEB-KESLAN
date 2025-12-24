<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cari extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Informasi_model');
                $this->load->helper(array('text'));
                $this->load->helper('tgl_indo_helper');
                $this->load->library('html_purifier_lib');
	}

	// public function index() {
	// 	$katakunci = $this->input->get('q');
	// 	$jumlah_data = $this->Informasi_model->jumlah_data($katakunci);

        //         $config['base_url'] = base_url().'Cari/index/';
        //         $config['total_rows'] = $jumlah_data;
        //         $config['per_page'] = 5;
        //         $from = $this->uri->segment(3);
                
        //         $config['first_link']       	= 'First';
        //         $config['last_link']        	= 'Last';
        //         $config['next_link']        	= 'Next';
        //         $config['prev_link']        	= 'Prev';
        //         $config['full_tag_open']    	= '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
        //         $config['full_tag_close']   	= '</ul></nav></div>';
        //         $config['num_tag_open']     	= '<li class="page-item"><span class="page-link">';
        //         $config['num_tag_close']    	= '</span></li>';
        //         $config['cur_tag_open']     	= '<li class="page-item active"><span class="page-link">';
        //         $config['cur_tag_close']    	= '<span class="sr-only">(current)</span></span></li>';
        //         $config['next_tag_open']    	= '<li class="page-item"><span class="page-link">';
        //         $config['next_tagl_close']  	= '<span aria-hidden="true">&raquo;</span></span></li>';
        //         $config['prev_tag_open']    	= '<li class="page-item"><span class="page-link">';
        //         $config['prev_tagl_close']  	= '</span>Next</li>';
        //         $config['first_tag_open']   	= '<li class="page-item"><span class="page-link">';
        //         $config['first_tagl_close'] 	= '</span></li>';
        //         $config['last_tag_open']    	= '<li class="page-item"><span class="page-link">';
        //         $config['last_tagl_close']  	= '</span></li>';
        //         $config['reuse_query_string']   = true;

        //         $this->pagination->initialize($config);
        //         $data['informasi'] = $this->bersihkan_informasi($this->Informasi_model->getData($katakunci,$config['per_page'],$from));
        //         $data['pagination'] = $this->pagination->create_links();
        //         $this->render_page('cari',$data);
	// }

        public function index()
{

    $raw = $this->input->get('q', TRUE);        
    if ($raw !== NULL) {
        $raw = mb_substr(trim($raw), 0, 255);

        if (!preg_match('/^[\pL\pN\s._,-]*$/u', $raw)) {

            show_error('Parameter tidak valid', 400);
        }
    } else {
        $raw = '';  
    }

    $jumlah_data = $this->Informasi_model->jumlah_data($raw);
    $config['base_url']           = base_url('Cari/index/');
    $config['total_rows']         = $jumlah_data;
    $config['per_page']           = 5;
    $from                         = $this->uri->segment(3);

    $config['first_link']         = 'First';
    $config['last_link']          = 'Last';
    $config['next_link']          = 'Next';
    $config['prev_link']          = 'Prev';
    $config['full_tag_open']      = '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
    $config['full_tag_close']     = '</ul></nav></div>';
    $config['num_tag_open']       = '<li class="page-item"><span class="page-link">';
    $config['num_tag_close']      = '</span></li>';
    $config['cur_tag_open']       = '<li class="page-item active"><span class="page-link">';
    $config['cur_tag_close']      = '<span class="sr-only">(current)</span></span></li>';
    $config['next_tag_open']      = '<li class="page-item"><span class="page-link">';
    $config['next_tagl_close']    = '<span aria-hidden="true">&raquo;</span></span></li>';
    $config['prev_tag_open']      = '<li class="page-item"><span class="page-link">';
    $config['prev_tagl_close']    = '</span>Next</li>';
    $config['first_tag_open']     = '<li class="page-item"><span class="page-link">';
    $config['first_tagl_close']   = '</span></li>';
    $config['last_tag_open']      = '<li class="page-item"><span class="page-link">';
    $config['last_tagl_close']    = '</span></li>';
    $config['reuse_query_string'] = TRUE;

    $this->pagination->initialize($config);

    $raw_data            = $this->Informasi_model->getData($raw, $config['per_page'], $from);
    $data['informasi']   = $this->bersihkan_informasi($raw_data);   
    $data['pagination']  = $this->pagination->create_links();
    $data['kata_kunci']  = html_escape($raw);                        
    $this->render_page('cari', $data);
}


        private function bersihkan_informasi($informasi_array) {
                $informasi_bersih = [];

                foreach ($informasi_array as $a) {
                        $a['judul_informasi'] = htmlspecialchars($a['judul_informasi'], ENT_QUOTES, 'UTF-8');
                        $a['isi_informasi'] = $this->html_purifier_lib->purify($a['isi_informasi']);
                        $informasi_bersih[] = $a;
                }

                return $informasi_bersih;
        }

}