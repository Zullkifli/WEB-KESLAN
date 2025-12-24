<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produkhukum extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('text'));
        $this->load->model('Produkhukum_model');
    }

    public function index()
    {
        // echo "<pre>";
        // print_r($this->session->userdata());
        // echo "</pre>";
        // exit;
        // Mendapatkan data dari input GET
        $getdata = $this->input->get();
        $id = isset($getdata['id']) ? $getdata['id'] : '';

        // Escape the id from the input
        $id = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');

        if ($id) {
            // Mengambil detail jenis produk hukum
            $jenisProdukHukum = $this->Produkhukum_model->detailJenisProdukHukum($id);

            if (!$jenisProdukHukum) {
                return show_404();
            }

            // Escape output untuk jenisProdukHukum
            $jenisProdukHukum = $this->escape_data($jenisProdukHukum);
        }

          $data['produkHukum'] = $this->Produkhukum_model->get($id);
        // $data['jenisProdukHukum'] = $this->Produkhukum_model->countJenisProdukHukum();
        $data['produkhukum'] = $this->bersihkan_artikel($this->Produkhukum_model->get($id));
        
        // $data['jenisProdukHukum'] = $this->Produkhukum_model->countJenisProdukHukum();
        
        $data['jenisProdukHukum'] = $this->bersihkan_artikel2($this->Produkhukum_model->countJenisProdukHukum());

        // Render halaman dengan data yang sudah di-escape
        $this->render_page('produkhukum', $data);
    }

    // Fungsi untuk escape setiap elemen dalam objek atau array
    private function escape_data($data) {
        // Jika data adalah objek, ubah menjadi array
        if (is_object($data)) {
            $data = (array) $data;
        }

        // Jika data adalah array, lakukan escape untuk setiap elemen
        if (is_array($data)) {
            return array_map(function($item) {
                // Jika elemen array adalah array atau objek, lakukan rekursi
                return is_array($item) || is_object($item) ? $this->escape_data($item) : htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
            }, $data);
        }

        // Jika data bukan array, langsung terapkan htmlspecialchars
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

    private function bersihkan_artikel($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a->nomor_peraturan = htmlspecialchars($a->nomor_peraturan, ENT_QUOTES, 'UTF-8');
            $a->tahun = htmlspecialchars($a->tahun, ENT_QUOTES, 'UTF-8');
            $a->tentang = htmlspecialchars($a->tentang, ENT_QUOTES, 'UTF-8');
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }
    
    private function bersihkan_artikel2($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a->nama = htmlspecialchars($a->nama, ENT_QUOTES, 'UTF-8');
            // $a['isi_artikel'] = $this->html_purifier_lib->purify($a['isi_artikel']);
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }
}
