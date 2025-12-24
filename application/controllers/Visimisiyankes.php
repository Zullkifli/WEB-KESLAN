<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Visimisiyankes extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Visimisiyankes_model');
    }

    public function index() {
        $data['user_data'] = $this->Visimisiyankes_model->get_user_data();
        $data['header'] = $this->load->view('templates/header', '', TRUE);
        $data['content'] = $this->load->view('visimisiyankes', $data, TRUE);
        $data['footer'] = $this->load->view('templates/footer', '', TRUE);
        
        $this->load->view('templates/index', $data);
    }
}
