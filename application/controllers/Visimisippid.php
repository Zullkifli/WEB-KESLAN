<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Visimisippid extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Visimisippid_model');
    }

    public function index() {
        $data['user_data'] = $this->Visimisippid_model->get_user_data();
        $data['header'] = $this->load->view('templates/header', '', TRUE);
        $data['content'] = $this->load->view('visimisippid', $data, TRUE);
        $data['footer'] = $this->load->view('templates/footer', '', TRUE);
        
        $this->load->view('templates/index', $data);
    }
}
