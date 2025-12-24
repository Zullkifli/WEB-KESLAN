<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lihatartikel extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
        } else {
            $this->load->helper(array('text'));
            $this->load->library('html_purifier_lib');
            $this->load->model('Artikel_model');
        }
    }

    public function satker($id_satker)
    {
        $jumlah_data = $this->Artikel_model->jumlah_data_persatker($id_satker);
        $data['artikel'] =  $this->bersihkan_artikel($this->Artikel_model->artikelsatker($id_satker));

        // $artikel = $this->Artikel_model->artikelsatker($id_satker);
        // foreach ($artikel as &$a) {
        //     $a['isi_artikel'] = $this->html_purifier_lib->purify($a['isi_artikel']);
        // }
        // $data['artikel'] = $this->escape_array_strings($artikel, ['isi_artikel']);

        $this->render_page('Lihatartikel', $data);
    }

    public function filter($id_satker, $startDate, $endDate)
    {
        // echo $id_satker;
        $startDate = date('Y-m-d 00:00:00', strtotime($startDate));
        $endDate = date('Y-m-d  23:59:59', strtotime($endDate));
        $data['artikel'] = $this->bersihkan_artikel($this->Artikel_model->artikelsatkerfilter($id_satker, $startDate, $endDate));

        // $artikel = $this->escape_array_strings($this->Artikel_model->artikelsatkerfilter($id_satker, $startDate, $endDate));
        // foreach ($artikel as &$a) {
        //     $a['isi_artikel'] = $this->html_purifier_lib->purify($a['isi_artikel']);
        // }
        // $data['artikel'] = $this->escape_array_strings($artikel, ['isi_artikel']);

        // print_r($data['artikel']);
        $this->render_page('Lihatartikel', $data);
    }

    private function escape_array_strings($arr, $exclude_keys = [])
    {
        foreach ($arr as $key => $val) {
            if (is_string($val)) {
                if (!in_array($key, $exclude_keys)) {
                    $arr[$key] = htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
                }
            } elseif (is_array($val)) {
                $arr[$key] = $this->escape_array_strings($val, $exclude_keys); // rekursif
            }
        }
        return $arr;
    }


    private function bersihkan_artikel($artikel_array)
    {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a['judul_artikel'] = htmlspecialchars($a['judul_artikel'], ENT_QUOTES, 'UTF-8');
            $a['isi_artikel'] = $this->html_purifier_lib->purify($a['isi_artikel']);
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }
}
