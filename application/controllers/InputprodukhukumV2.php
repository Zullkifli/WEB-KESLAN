<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputprodukhukum extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('status') != "login") {
            redirect(base_url("L09in"));
        } else {
            $this->load->model('Satker_model');
            $this->load->model('Produkhukum_model');
            $this->load->model('Status_model');
            $this->load->helper('seo');
            $this->load->library('session');
            $this->load->library('form_validation');
            $config = array(
                array(
                    'field'        =>    'nperaturan',
                    'label'        =>    'Nomor Peraturan',
                    'rules'        =>    'required',
                    'errors'    =>    array(
                        'required'    => '%s tidak boleh kosong'
                    )
                ),
                array(
                    'field'        =>    'tentangperaturan',
                    'label'        =>    'Tentang',
                    'rules'        =>    'required',
                    'errors'    =>    array(
                        'required'    => '%s tidak boleh kosong'
                    )
                ),
		array(
                    'field'        =>    'tahun',
                    'label'        =>    'Tahun',
                    'rules'        =>    'required',
                    'errors'    =>    array(
                        'required'    => '%s tidak boleh kosong'
                    )
                )
                // array(
                //     'field'        =>    'penulisartikel',
                //     'label'        =>    'penulis artikel',
                //     'rules'        =>    'required',
                //     'errors'    =>    array(
                //         'required'    => '%s tidak boleh kosong'
                //     )
                // ),
            );

            if (empty($_FILES['fileunduhan']['name'])) {
                array_push(
                    $config,
                    array(
                        'field'        =>    'fileunduhan',
                        'label'        =>    'File',
                        'rules'        =>    'required',
                        'errors'    =>    array(
                            'required'    => '%s tidak boleh kosong'
                        )
                    )
                );
            }

            $this->form_validation->set_rules($config);
        }
    }

    public function index()
    {
        $data['satker'] = $this->Satker_model->select();
        $data['jenisprodukhukum'] = $this->Produkhukum_model->getjenisprodukhukum();
        $data['status'] = $this->Status_model->select();
        // var_dump($data['jenisprodukhukum']);
        $this->render_page('Inputprodukhukumview', $data);
    }

    public function listprodukhukum()
    {
    }

    public function simpanprodukhukum()
    {
        if ($this->form_validation->run() != FALSE) {
            // echo "HELLO";
            $acak = rand(000000, 999999);
            $namaFileAsli = $_FILES['fileunduhan']['name'];
            $namaFile = time() . '_' . $_FILES['fileunduhan']['name'];
            $ext = end((explode(".", $namaFile)));
            $namaUnique = 'fileunduhan' . '_' . time() . '_' . $acak . '.' . $ext;
            $config['upload_path']          = './unduhan/';
            $config['allowed_types']        = 'pdf';
            $config['file_name']             = $namaUnique;
            $config['max_size']             = 10240; //10MB
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('fileunduhan')) {
                $this->load->helper('date');
                date_default_timezone_set("Asia/Jakarta");
                $now = mdate('%Y-%m-%d %H:%i:%s', now());

                $array = array(
                    'jenis_produk_hukum_id'        =>    $this->input->post('jenisprodukhukum'),
                    'nomor_peraturan'        =>    $this->input->post('nperaturan'),
                    'tahun'        =>    $this->input->post('tahun'),
                    'tentang'            =>    $this->input->post('tentangperaturan'),
                    'url_unduhan'            =>    $namaUnique,
                    'tanggal_posting'    =>    $now,
                    'id_status'            =>    $this->input->post('status')
                );

                $this->Produkhukum_model->simpan($array);
                $this->session->set_flashdata('pesan', 'Data telah disimpan');
                redirect('Inputprodukhukum');
            } else {
                $data['errormessage'] = array('error' => $this->upload->display_errors());
                $data['status'] = $this->Status_model->select();
                $$this->render_page('Inputprodukhukumview', $data);
            }
            // echo $namaUnique;

        } else {
            $data['satker'] = $this->Satker_model->select();
            $data['jenisprodukhukum'] = $this->Produkhukum_model->getjenisprodukhukum();
            $data['status'] = $this->Status_model->select();
            // var_dump($data['jenisprodukhukum']);
            $this->render_page('Inputprodukhukumview', $data);
        }
    }

    public function updateprodukhukum()
    {
    }
}
