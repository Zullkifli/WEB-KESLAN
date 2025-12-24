<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Selpuncafaskes_model extends CI_Model {
    public function get_user_data() {
        $this->db->select('prov, jumlah');
        $query = $this->db->get('pengguna_asri');
        return $query->result_array();
    }
    public function getrs() {
        $this->db->select('nama_rs, kab_kota');
        $query = $this->db->get('daftarrs_selpunca');
        return $query->result_array();
    }
    public function getlab() {
        $this->db->select('nama_lab, kab_kota');
        $query = $this->db->get('daftarklinik_selpunca');
        return $query->result_array(); 
    }
    public function getbank () {
        $this->db->select('nama_banksel, kota_kab');
        $query = $this->db->get('daftarbanksel_selpunca');
        return $query->result_array();
    }
}
