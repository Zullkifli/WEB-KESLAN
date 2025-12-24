<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelayananinformasi_model extends CI_Model {
    public function get_user_data() {
        $this->db->select('prov, jumlah');
        // $query = $this->db->get('pengguna_asri');
        // return $query->result_array();
    }
}
