<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Listartikel extends MY_Controller
{
        public function __construct()
        {
                parent::__construct();
                if ($this->session->userdata('status') != "login") {
                        redirect(base_url("L09in"));
                } else {
                        $this->load->helper(array('text'));
                        $this->load->model('Artikel_model');
                }
        }

        public function index()
        {
                $jumlah_data = $this->Artikel_model->jumlah_data();
                $config['base_url'] = base_url() . 'Listartikel/index/';
                $config['total_rows'] = $jumlah_data;
                $config['per_page'] = 5;
                $from = $this->uri->segment(3);

                $config['first_link']               = 'First';
                $config['last_link']                = 'Last';
                $config['next_link']                = 'Next';
                $config['prev_link']                = 'Prev';
                $config['full_tag_open']            = '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
                $config['full_tag_close']           = '</ul></nav></div>';
                $config['num_tag_open']             = '<li class="page-item"><span class="page-link">';
                $config['num_tag_close']            = '</span></li>';
                $config['cur_tag_open']             = '<li class="page-item active"><span class="page-link">';
                $config['cur_tag_close']            = '<span class="sr-only">(current)</span></span></li>';
                $config['next_tag_open']            = '<li class="page-item"><span class="page-link">';
                $config['next_tagl_close']          = '<span aria-hidden="true">&raquo;</span></span></li>';
                $config['prev_tag_open']            = '<li class="page-item"><span class="page-link">';
                $config['prev_tagl_close']          = '</span>Next</li>';
                $config['first_tag_open']           = '<li class="page-item"><span class="page-link">';
                $config['first_tagl_close']         = '</span></li>';
                $config['last_tag_open']            = '<li class="page-item"><span class="page-link">';
                $config['last_tagl_close']          = '</span></li>';

                $this->pagination->initialize($config);
                $id_aksess = $this->session->userdata('id_akses');
                // echo $id_aksess;
                if ($id_aksess == 1) {
                        $data['artikel'] = $this->Artikel_model->select($config['per_page'], $from);
                        $data['pagination'] = $this->pagination->create_links();
                        $this->render_page('list_artikel', $data);
                } else {
                        $id_satker = $this->session->userdata('id_satker');
                        $data['artikel'] = $this->Artikel_model->selectsatker($config['per_page'], $from, $id_satker);
                        $data['pagination'] = $this->pagination->create_links();
                        $this->render_page('list_artikel', $data);
                        // echo $id_satker;
                        // var_dump($data);
                }
        }
}
