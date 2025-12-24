<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Selpuncaregulasi_model extends CI_Model {
    public function get_user_data() {
        $this->db->select('prov, jumlah');
        $query = $this->db->get('pengguna_asri');
        return $query->result_array();
    }
    public function get_regulasi(){
        $this->db->select('nama_regulasi, tentang_regulasi, file_regulasi');
        $query = $this->db->get('nama_regulasi');
        return $query->result_array();
    }
}
