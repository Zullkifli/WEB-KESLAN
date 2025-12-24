<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Asri extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Asri_model');
    }

    public function index() {
        $data['user_data'] = $this->Asri_model->get_user_data();
        $data['header'] = $this->load->view('templates/header', '', TRUE);
        $data['content'] = $this->load->view('asri', $data, TRUE);
        $data['footer'] = $this->load->view('templates/footer', '', TRUE);
        
        $this->load->view('templates/index', $data);
    }
}
