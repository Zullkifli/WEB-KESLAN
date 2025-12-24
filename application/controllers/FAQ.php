<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FAQ extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('status') != "login" || $this->session->userdata('id_akses') != '1') {
            redirect(base_url("L09in"));
        } else {
            $this->load->helper(array('text', 'form', 'url')); 
            $this->load->library('html_purifier_lib');
            $this->load->model('App_model');
            $this->load->model('Status_model');
            $this->load->model('FAQ_model');

            $this->load->helper('seo'); 
            $this->load->library('session');
            $this->load->library('form_validation');

            $config['csrf_protection'] = TRUE;
            $config['csrf_token_name'] = 'csrf_5_4231';
            $config['csrf_expire'] = 7200;
            
        }
    }

    public function InputFAQ()
    {
        $data['status'] = $this->bersihkan_status($this->Status_model->select());      
        $this->render_page('inputfaq', $data);
    }

    public function ListFAQ()
    {
        $data['faq'] = $this->bersihkan_faq($this->FAQ_model->list_faq());
        $this->render_page('listFAQ', $data);
    }

    private function bersihkan_status($status_array) {
        $status_bersih = [];

        foreach ($status_array as $a) {
            $a['nama_status'] = htmlspecialchars($a['nama_status'], ENT_QUOTES, 'UTF-8');
            $status_bersih[] = $a;
        }

        return $status_bersih;
    }

    private function bersihkan_faq($faq_array) {
        $faq_bersih = [];

        foreach ($faq_array as $a) {
            $a['pertanyaan'] = htmlspecialchars($a['pertanyaan'], ENT_QUOTES, 'UTF-8');
            $a['jawaban'] = $this->html_purifier_lib->purify($a['jawaban']);
            $faq_bersih[] = $a;
        }

        return $faq_bersih;
    }

    public function simpanfaq()
    {
        $this->form_validation->set_rules('pertanyaan', 'Pertanyaan', 'trim|required|min_length[5]|max_length[500]|xss_clean');
        $this->form_validation->set_rules('jawaban', 'Jawaban', 'trim|required|min_length[10]|xss_clean'); // xss_clean penting untuk konten yang akan ditampilkan
        $this->form_validation->set_rules('status', 'Status', 'trim|required|numeric|xss_clean');

        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('min_length', '{field} minimal {param} karakter.');
        $this->form_validation->set_message('max_length', '{field} maksimal {param} karakter.');
        $this->form_validation->set_message('numeric', '{field} harus berupa angka.');

        if ($this->form_validation->run() == FALSE) {
            $data['status'] = $this->bersihkan_status($this->Status_model->select());
            $this->render_page('inputfaq', $data);
        } else {
            $this->load->helper('date');
            date_default_timezone_set("Asia/Jakarta");
            $now = mdate('%Y-%m-%d %H:%i:%s', now());

            $pertanyaan = $this->input->post('pertanyaan', TRUE);
            $jawaban = $this->input->post('jawaban', TRUE);
            $status_id = $this->input->post('status', TRUE);

            $save_data = array(
                'pertanyaan' => $pertanyaan,
                'jawaban'    => $jawaban,
                'status_id'  => $status_id,
                'created_at' => $now
            );

            // Simpan data ke model
            $insert_id = $this->FAQ_model->simpan($save_data);

            if ($insert_id) {
                $this->session->set_flashdata('success', 'Data FAQ berhasil disimpan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan data FAQ.');
            }
            
            // Redirect ke daftar FAQ
            redirect('FAQ/ListFAQ');
        }
    }

    public function ubahfaq($id_faq = NULL)
    {
        if (empty($id_faq) || !is_numeric($id_faq)) {
            $this->session->set_flashdata('error', 'ID FAQ tidak valid.');
            redirect('FAQ/ListFAQ');
        }

        $id_faq = $this->security->xss_clean($id_faq); 

        $where = array(
            'id' => $id_faq
        );
        
        $data_faq =  $this->FAQ_model->select_faq('faq', $where); 

        if (empty($data_faq)) {
            $this->session->set_flashdata('error', 'Data FAQ tidak ditemukan.');
            redirect('FAQ/ListFAQ');
        }

        $data['faq'] = $data_faq; 
        $data['status'] = $this->bersihkan_status($this->Status_model->select());
        
        $this->render_page('ubahfaq', $data);
    }

    public function updatefaq()
    {
        $this->form_validation->set_rules('id', 'ID FAQ', 'trim|required|numeric|xss_clean');
        $this->form_validation->set_rules('pertanyaan', 'Pertanyaan', 'trim|required|min_length[5]|max_length[500]|xss_clean');
        $this->form_validation->set_rules('jawaban', 'Jawaban', 'trim|required|min_length[10]|xss_clean');
        $this->form_validation->set_rules('status', 'Status', 'trim|required|numeric|xss_clean');

        // Set pesan error kustom
        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('min_length', '{field} minimal {param} karakter.');
        $this->form_validation->set_message('max_length', '{field} maksimal {param} karakter.');
        $this->form_validation->set_message('numeric', '{field} harus berupa angka.');

        // Jalankan validasi
        if ($this->form_validation->run() == FALSE) {
            $id = $this->input->post('id', TRUE); 
            $data['data'] = (object) [ 
                'id' => $id,
                'pertanyaan' => $this->input->post('pertanyaan', TRUE),
                'jawaban' => $this->input->post('jawaban', TRUE),
                'status_id' => $this->input->post('status', TRUE)
            ];
            $data['status'] = $this->bersihkan_status($this->Status_model->select());
            $this->session->set_flashdata('error', validation_errors()); 
            $this->render_page('ubahfaq', $data);
        } else {
            // Jika validasi berhasil
            $id = $this->input->post('id', TRUE); // Bersihkan ID
            $pertanyaan = $this->input->post('pertanyaan', TRUE);
            $jawaban = $this->input->post('jawaban', TRUE);
            $status_id = $this->input->post('status', TRUE);

            $update_data = array(
                'pertanyaan' => $pertanyaan,
                'jawaban'    => $jawaban,
                'status_id'  => $status_id
            );

            // Lakukan update data
            $affected_rows = $this->FAQ_model->updatefaq($id, $update_data);

            if ($affected_rows > 0) {
                $this->session->set_flashdata('success', 'Data FAQ berhasil diperbarui.');
            } else {
                // Ini bisa berarti data tidak berubah atau ID tidak ditemukan
                $this->session->set_flashdata('info', 'Tidak ada perubahan pada data FAQ atau ID tidak ditemukan.');
            }
            
            // Redirect kembali ke halaman ubah FAQ
            redirect('FAQ/ubahfaq/' . $id);
        }
    }
}