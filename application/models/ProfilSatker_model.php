<?php
defined('BASEPATH') or exit('No direct script access allowed');
class ProfilSatker_model extends CI_Model
{
    public function getProfilPejabat($jabatan = null) {
        $this->db->from('profil_satker');
        if ($jabatan != null) {
            $this->db->where('jabatan', $jabatan);
        }

        return $this->db->get()->result_array();
    }

    public function getidsatker($namasatker)
    {
        $sql = "SELECT * FROM satker WHERE nama_satker = '$namasatker'";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            return $row;
        }
    }

    public function getprofil($idsatker)
    {
        $sql = "SELECT * FROM profil_satker WHERE id_satker = '$idsatker'";
        $query = $this->db->query($sql);
        foreach ($query->result_array() as $row) {
            return $row;
        }
    }
}
