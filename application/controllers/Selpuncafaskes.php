<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Selpuncafaskes extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Selpuncafaskes_model');
    }

    public function index() {
        $data['rsData'] = $this->Selpuncafaskes_model->getrs();
        foreach ( $data['rsData']  as $a) {
            $a['nama_rs'] = htmlspecialchars($a['nama_rs'], ENT_QUOTES, 'UTF-8');
            $a['kab_kota'] = htmlspecialchars($a['kab_kota'], ENT_QUOTES, 'UTF-8');
        }

        $data['labData'] = $this->Selpuncafaskes_model->getlab();
        foreach ( $data['labData']  as $a) {
            $a['nama_lab'] = htmlspecialchars($a['nama_lab'], ENT_QUOTES, 'UTF-8');
            $a['kab_kota'] = htmlspecialchars($a['kab_kota'], ENT_QUOTES, 'UTF-8');
        }
        
        $data['bankData'] = $this->Selpuncafaskes_model->getbank();
        foreach ( $data['bankData']  as $a) {
            $a['nama_banksel'] = htmlspecialchars($a['nama_banksel'], ENT_QUOTES, 'UTF-8');
            $a['kota_kab'] = htmlspecialchars($a['kota_kab'], ENT_QUOTES, 'UTF-8');
        }
        $data['user_data'] = $this->Selpuncafaskes_model->get_user_data();
        foreach ( $data['user_data']  as $a) {
            $a['prov'] = htmlspecialchars($a['prov'], ENT_QUOTES, 'UTF-8');
            $a['jumlah'] = htmlspecialchars($a['jumlah'], ENT_QUOTES, 'UTF-8');
        }
// var_dump($data['user_data']);

        // $data['rsData'] = $this->escape_array($data['rsData']);
        // $data['labData'] = $this->escape_array($data['labData']);
        // $data['bankData'] = $this->escape_array($data['bankData']);
        // $data['user_data'] = $this->escape_array($data['user_data']);

        $data['header'] = $this->load->view('templates/header', '', TRUE);
        $data['content'] = $this->load->view('sel_punca_faskes', $data, TRUE);
        $data['footer'] = $this->load->view('templates/footer', '', TRUE);
        
        $this->load->view('templates/index', $data);
    }
    private function escape_array($array) {
        if (is_array($array)) {
            return array_map(function($item) {
                // Jika elemen adalah array, lakukan rekursi
                return is_array($item) ? $this->escape_array($item) : htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
            }, $array);
        }
        return htmlspecialchars($array, ENT_QUOTES, 'UTF-8');
    }
}
