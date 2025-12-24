<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dipa extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // $this->load->model('Dipa_model'); 
    }

    public function index() {

        // $user_data = $this->Dipa_model->get_user_data();
        // if (empty($user_data)) {

        //     log_message('error', 'Tidak ada data pengguna ditemukan di Dipa_model.');
        //     $this->session->set_flashdata('error_message', 'Maaf, data tidak dapat dimuat saat ini. Silakan coba lagi nanti.');
        // }

        // $data['user_data'] = $user_data;
        $this->render_page('dipa', "");

    }
}
