<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Uptkami_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_wilayah()
    {
        $this->db->select('wilayah');
        $this->db->from('upt_vertikal'); 
        $this->db->group_by('wilayah');
        $this->db->order_by('wilayah', 'ASC');
        $query = $this->db->get();
        return array_column($query->result_array(), 'wilayah'); 
    }

    public function get_filtered_upt($wilayah_filter = null, $keyword = null)
    {
        $this->db->select('id, nama_rs, alamat, no_telfon, foto_rs_url, wilayah');
        $this->db->from('upt_vertikal'); 

        if (!empty($wilayah_filter)) {
            $this->db->where('wilayah', $wilayah_filter);
        }

        if (!empty($keyword)) {
            $this->db->group_start(); 
            $this->db->like('nama_rs', $keyword);
            $this->db->or_like('alamat', $keyword);
            $this->db->group_end(); 
        }
        
        $this->db->order_by('nama_rs', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    public function get_all_upt()
    {
        return $this->get_filtered_upt();
    }

    public function get_upt_detail($id)
    {
        $this->db->select('id, nama_rs, alamat, direktur, email, logo, tentang_rs, no_telfon, no_whatsapp, foto_rs_url, wilayah, web'); 
        $this->db->from('upt_vertikal'); 
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->row(); 
    }
}