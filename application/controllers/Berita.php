<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Berita_model');
        $this->load->helper(array('text'));
        $this->load->helper('tgl_indo_helper');
        $this->load->library('html_purifier_lib'); 
    }

    public function index() {
        $jumlah_data = $this->Berita_model->jumlah_data();

        $config['base_url'] = base_url().'Berita/index/';
        $config['total_rows'] = $jumlah_data;
        $config['per_page'] = 6;
        $from = $this->uri->segment(3);
        
        $config['first_link']           = 'First';
        $config['last_link']            = 'Last';
        $config['next_link']            = 'Next';
        $config['prev_link']            = 'Prev';
        $config['full_tag_open']        = '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
        $config['full_tag_close']       = '</ul></nav></div>';
        $config['num_tag_open']         = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']        = '</span></li>';
        $config['cur_tag_open']         = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']        = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']        = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']      = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']        = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']      = '</span>Next</li>';
        $config['first_tag_open']       = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close']     = '</span></li>';
        $config['last_tag_open']        = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']      = '</span></li>';
        $config['reuse_query_string']   = true;

        $this->pagination->initialize($config);
        $data['berita'] = $this->bersihkan_berita($this->Berita_model->select($config['per_page'],$from));

        $data['pagination'] = $this->pagination->create_links();
        $this->render_page('berita',$data);
    }

    private function bersihkan_berita($berita_array) {
        $berita_bersih = [];

        foreach ($berita_array as $a) {
            $a['judul_berita'] = htmlspecialchars($a['judul_berita'], ENT_QUOTES, 'UTF-8');
            $a['isi_berita'] = $this->html_purifier_lib->purify($a['isi_berita']);
            $berita_bersih[] = $a;
        }

        return $berita_bersih;
    }

}