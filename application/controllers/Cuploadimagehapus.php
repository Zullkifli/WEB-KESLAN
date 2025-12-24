<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cuploadimage extends MY_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('status') != "login") {
            redirect(base_url("L09in"));
        } else {
            $this->load->library('form_validation');
        }    
    }

    public function index() {
        $data['errormessage'] = $this->session->flashdata('errormessage');
        $data['pesan'] = $this->session->flashdata('pesan');
        $this->render_page('upload_image', $data);
    }

    public function simpan() {
        $this->form_validation->set_rules(
            'judulberita', 
            'Judul Berita', 
            'required|trim|alpha_numeric_spaces|max_length[255]',
            [
                'required' => 'Kolom {field} wajib diisi.',
                'alpha_numeric_spaces' => 'Kolom {field} hanya boleh berisi huruf, angka, dan spasi.',
                'max_length' => 'Kolom {field} tidak boleh lebih dari {param} karakter.'
            ]
        );

        // Jalankan validasi
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('errormessage', validation_errors());
            redirect('Cuploadimage');
            return; 
        }

        $safe_filename_part = url_title($this->input->post('judulberita'), 'dash', TRUE);


        $config['upload_path']   = './img/bg-img/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp'; 
        $config['max_size']      = 2048; 
        $config['max_width']     = 2000; 
        $config['max_height']    = 1500; 
        $config['encrypt_name']  = TRUE; 

        $this->load->library('upload', $config);
        $this->upload->initialize($config); 
        if ($this->upload->do_upload('gambarberita')) {
            $upload_data = $this->upload->data();

            $this->session->set_flashdata('pesan', 'Gambar dan data berhasil disimpan!');
            redirect('Cuploadimage');
        } else {
            $error_message = $this->upload->display_errors();
            $this->session->set_flashdata('errormessage', $error_message);
            redirect('Cuploadimage');
        }
    }

}