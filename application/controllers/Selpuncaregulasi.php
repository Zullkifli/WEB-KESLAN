<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Selpuncaregulasi extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Selpuncaregulasi_model');
    }

    public function index() {
        $data['regulasi'] = $this->bersihkan_artikel( $this->Selpuncaregulasi_model->get_regulasi());

        $data['user_data'] = $this->Selpuncaregulasi_model->get_user_data();
        foreach ( $data['user_data']  as $a) {
            $a['prov'] = htmlspecialchars($a['prov'], ENT_QUOTES, 'UTF-8');
            $a['jumlah'] = htmlspecialchars($a['jumlah'], ENT_QUOTES, 'UTF-8');
        }
        $data['header'] = $this->load->view('templates/header', '', TRUE);
        $data['content'] = $this->load->view('sel_punca_regulasi', $data, TRUE);
        $data['footer'] = $this->load->view('templates/footer', '', TRUE);
        
        $this->load->view('templates/index', $data);
    }
    
    private function bersihkan_artikel($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a['nama_regulasi'] = htmlspecialchars($a['nama_regulasi'], ENT_QUOTES, 'UTF-8');
            $a['tentang_regulasi'] = htmlspecialchars($a['tentang_regulasi'], ENT_QUOTES, 'UTF-8');
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }
}
