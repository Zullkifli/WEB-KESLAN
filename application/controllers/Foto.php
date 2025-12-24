<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Foto extends MY_Controller {

   public function __construct()
    {
        parent::__construct();
        $this->load->model('Foto_model');
        $this->load->library('secure');
		$this->load->library('html_purifier_lib');
        $this->load->helper('text');
        $this->load->library('pagination'); 
    }

    public function index()
    {
        // 1. Konfigurasi Pagination
        $config['base_url'] = base_url('foto/index'); // URL dasar
        $config['total_rows'] = $this->Foto_model->jumlah_data(); // Total data dari model
        $config['per_page'] = 12; // Batas data per halaman (12 foto)
        $config['uri_segment'] = 3; // Segment URI untuk offset (biasanya 3)

        // Konfigurasi style Bootstrap (Opsional, tapi penting untuk tampilan yang bagus)
        // Sesuaikan dengan CSS pagination Anda
        $config['full_tag_open']    = '<div class="pagination-area my-5"><ul class="pagination justify-content-center">';
        $config['full_tag_close']   = '</ul></div>';
        $config['num_tag_open']     = '<li class="page-item">';
        $config['num_tag_close']    = '</li>';
        $config['cur_tag_open']     = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close']    = '</a></li>';
        $config['next_tag_open']    = '<li class="page-item">';
        $config['next_tagl_close']  = '</li>';
        $config['prev_tag_open']    = '<li class="page-item">';
        $config['prev_tagl_close']  = '</li>';
        $config['first_tag_open']   = '<li class="page-item">';
        $config['first_tagl_close'] = '</li>';
        $config['last_tag_open']    = '<li class="page-item">';
        $config['last_tagl_close']  = '</li>';
        $config['attributes']       = array('class' => 'page-link'); // Tambahkan class page-link

        $this->pagination->initialize($config);
        
        // 2. Ambil offset dari URI (segmen 3)
        $offset = ($this->uri->segment($config['uri_segment'])) ? $this->uri->segment($config['uri_segment']) : 0;

        // 3. Ambil data foto dengan limit dan offset
        $data = array(
            'foto' => $this->Foto_model->get_all_foto_paginated($config['per_page'], $offset),
            'pagination' => $this->pagination->create_links() // Buat link pagination
        );
        
        // 4. Lakukan sanitasi data
        foreach ($data['foto'] as &$item) {
            $item->nama_foto = $this->html_purifier_lib->purify($item->nama_foto);
            $item->isi_foto = $this->html_purifier_lib->purify($item->isi_foto);
        }

        // 5. Panggil method render_page()
        $this->render_page('viewfoto', $data);
    }
}

// ==============================================
// Agar bisa dipanggil langsung di view (global)
// ==============================================
if (!function_exists('format_indo')) {
    function format_indo($date) {
        $BulanIndo = array(
            "01" => "Januari",
            "02" => "Februari",
            "03" => "Maret",
            "04" => "April",
            "05" => "Mei",
            "06" => "Juni",
            "07" => "Juli",
            "08" => "Agustus",
            "09" => "September",
            "10" => "Oktober",
            "11" => "November",
            "12" => "Desember"
        );

        if (empty($date) || strlen($date) < 10) {
            return $date; // biar aman kalau formatnya salah
        }

        $tgl   = substr($date, 8, 2);
        $bulan = substr($date, 5, 2);
        $tahun = substr($date, 0, 4);

        return $tgl . " " . $BulanIndo[$bulan] . " " . $tahun;
    }
}