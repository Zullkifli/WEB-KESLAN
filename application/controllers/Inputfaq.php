<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputfaq extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('status') != "login" || $this->session->userdata('id_akses') != '1') {
            redirect(base_url());
        } else {
            $this->load->model('App_model'); 
            $this->load->model('Status_model');
            $this->load->model('FAQ_model');
            $this->load->library('form_validation');
            $this->load->library('html_purifier_lib'); 
            $this->load->helper(array('text', 'date', 'form', 'seo')); 
            date_default_timezone_set("Asia/Jakarta"); 
        }
    }

    public function index() {
        $data['status'] = $this->Status_model->select();
        $this->render_page('inputfaq', $data);
    }

    public function ListFAQ()
    {
        $data['faq'] = $this->FAQ_model->list_faq();

        foreach ($data['faq'] as &$item) {
            $item['pertanyaan'] = $this->html_purifier_lib->purify($item['pertanyaan']);
            $item['jawaban'] = $this->html_purifier_lib->purify($item['jawaban']);
        }
        unset($item); 

        $this->render_page('listFAQ', $data);
    }

    public function simpanfaq()
    {
        if ($this->session->userdata('status') != "login" || $this->session->userdata('id_akses') != '1') {
            redirect(base_url());
            return; 
        }

        $post_data = $this->input->post(NULL, FALSE); 

        $this->form_validation->set_rules('pertanyaan', 'Pertanyaan', 'required|trim|min_length[5]', [
            'required'   => 'Pertanyaan wajib diisi.',
            'min_length' => 'Pertanyaan minimal %s karakter.'
        ]);

        $this->form_validation->set_rules('jawaban', 'Jawaban', 'required|trim|min_length[5]', [
            'required'   => 'Jawaban wajib diisi.',
            'min_length' => 'Jawaban minimal %s karakter.'
        ]);

        $this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]', [
            'required'  => 'Status wajib dipilih.',
            'in_list'   => 'Status tidak valid.'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $data['status'] = $this->Status_model->select(); 
            $this->session->set_flashdata('error', validation_errors()); 
            $this->render_page('inputfaq', $data); 
            return;
        }

        $pertanyaan_raw = $post_data['pertanyaan'];
        $jawaban_raw    = $post_data['jawaban'];
        $status_id      = $post_data['status'];
        $now            = mdate('%Y-%m-%d %H:%i:%s', now());

        $pertanyaan_cleaned = $this->html_purifier_lib->purify($pertanyaan_raw);
        $jawaban_cleaned    = $this->html_purifier_lib->purify($jawaban_raw);

        $save = array(
            'pertanyaan' => $pertanyaan_cleaned,
            'jawaban'    => $jawaban_cleaned,
            'status_id'  => $status_id,
            'created_at' => $now
        );

        $this->FAQ_model->simpan($save);
        $this->session->set_flashdata('success', 'Data FAQ berhasil disimpan!'); 
        redirect('Inputfaq/ListFAQ'); 
    }


    public function ubahfaq($id_faq)
    {
        if ($this->session->userdata('status') != "login" || $this->session->userdata('id_akses') != '1') {
            redirect(base_url());
            return;
        }

        $table = 'faq'; 
        $where = array('id' => $id_faq);
        $faq_data_raw = $this->FAQ_model->select_faq($table, $where)->row_array(); 

        if (!$faq_data_raw) {
            $this->session->set_flashdata('error', 'Data FAQ tidak ditemukan.');
            redirect('Inputfaq/ListFAQ');
            return;
        }
        
        $faq_data_raw['pertanyaan'] = $this->html_purifier_lib->purify($faq_data_raw['pertanyaan']);
        $faq_data_raw['jawaban']    = $this->html_purifier_lib->purify($faq_data_raw['jawaban']);

        $data['faq'] = $faq_data_raw;
        $data['status'] = $this->Status_model->select();
        $this->render_page('ubahfaq', $data);
    }

    public function updatefaq($id)
    {
        if ($this->session->userdata('status') != "login" || $this->session->userdata('id_akses') != '1') {
            redirect(base_url());
            return;
        }

        $post_data = $this->input->post(NULL, FALSE); 

        $this->form_validation->set_rules('pertanyaan', 'Pertanyaan', 'required|trim|min_length[5]', [
            'required'   => 'Pertanyaan wajib diisi.',
            'min_length' => 'Pertanyaan minimal %s karakter.'
        ]);

        $this->form_validation->set_rules('jawaban', 'Jawaban', 'required|trim|min_length[5]', [
            'required'   => 'Jawaban wajib diisi.',
            'min_length' => 'Jawaban minimal %s karakter.'
        ]);

        $this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]', [
            'required'  => 'Status wajib dipilih.',
            'in_list'   => 'Status tidak valid.'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $data['faq'] = $this->FAQ_model->select_faq('faq', ['id' => $id])->row_array();
            $data['status'] = $this->Status_model->select();
            $this->session->set_flashdata('error', validation_errors());
            $this->render_page('ubahfaq', $data);
            return;
        } else {
            $pertanyaan_raw = $post_data['pertanyaan'];
            $jawaban_raw    = $post_data['jawaban'];
            $status_id      = $post_data['status'];

            $pertanyaan_cleaned = $this->html_purifier_lib->purify($pertanyaan_raw);
            $jawaban_cleaned    = $this->html_purifier_lib->purify($jawaban_raw);

            $data_update = array(
                'pertanyaan' => $pertanyaan_cleaned,
                'jawaban'    => $jawaban_cleaned,
                'status_id'  => $status_id,
                'updated_at' => mdate('%Y-%m-%d %H:%i:%s', now()) 
            );

            $this->FAQ_model->updatefaq($id, $data_update);
            $this->session->set_flashdata('success', 'Data FAQ berhasil diperbarui!'); 
            redirect('Inputfaq/ListFAQ'); 
        }
    }

}