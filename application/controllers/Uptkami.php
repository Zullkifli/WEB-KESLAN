<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Uptkami extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Uptkami_model');
        $this->load->helper('url');

        $this->load->library('secure'); 
        $this->load->library('html_purifier_lib'); 
    }

    public function index()
    {
        $lokasi_filter = $this->input->get('lokasi', TRUE); 
        $keyword_search = $this->input->get('keyword', TRUE);
        if (!empty($lokasi_filter)) {
            // Bersihkan lokasi_filter jika itu string biasa (misalnya menggunakan xss_clean)
            $lokasi_filter = $this->security->xss_clean($lokasi_filter); 
        }
        if (!empty($keyword_search)) {
            // Bersihkan keyword_search (misalnya menggunakan xss_clean)
            $keyword_search = $this->security->xss_clean($keyword_search); 
        }

        $list_wilayah = $this->Uptkami_model->get_all_wilayah();
        $list_upt = $this->Uptkami_model->get_filtered_upt($lokasi_filter, $keyword_search);

        $data = array(
            'list_upt'      => $list_upt,
            'list_wilayah'  => $list_wilayah,
            'selected_lokasi' => $lokasi_filter,
            'selected_keyword' => $keyword_search,
            'title'         => 'Daftar UPT Vertikal', 
            'total_hasil'   => count($list_upt)
        );

        $this->render_page('upt_kami', $data);
    }

    public function detail($id = null)
    {
        if ($id === null || !is_numeric($id)) {
            show_404();
            return;
        }

        $upt_detail = $this->Uptkami_model->get_upt_detail($id);

        if (!$upt_detail) {
            show_404(); 
            return;
        }

        $data = array(
            'upt'   => $upt_detail,
            'title' => 'Detail ' . htmlspecialchars($upt_detail->nama_rs), 
        );

        $this->render_page('upt_detail', $data); 
    }
}