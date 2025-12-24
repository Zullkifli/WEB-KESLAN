<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profilppid extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
        $data['header'] = $this->load->view('templates/header', '', TRUE);
        $data['content'] = $this->load->view('profilppid', $data, TRUE);
        $data['footer'] = $this->load->view('templates/footer', '', TRUE);
    
        $this->load->view('templates/index', $data);
    }
    
}
