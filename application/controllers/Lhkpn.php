<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lhkpn extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Lhkpn_model');
    }

    public function index()
    {
        // $data['user_data'] = $this->Lhkpn_model->get_user_data();
        $data['header'] = $this->load->view('templates/header', '', TRUE);
        // $data['content'] = $this->load->view('lhkpn', $data, TRUE);
        $data['content'] = $this->load->view('lhkpn', '', TRUE);
        $data['footer'] = $this->load->view('templates/footer', '', TRUE);

        $this->load->view('templates/index', $data);
    }
}
