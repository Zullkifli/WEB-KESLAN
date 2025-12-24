<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Simgos_model extends CI_Model {
	public function select($limit,$offset){
		$this->db->from('simrsgos');
		// $this->db->where("id_status", "1");
		$this->db->order_by('id','asc');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function get_dashboard_data() {
		$this->db->from('dashboard_simgos');
		$this->db->where('id', 1);
		return $this->db->get()->row();
	}

	public function get_provinsi() {
		return $this->db->get('m_provinsi')->result();
	}

	public function get_kabupaten($id_prov) {
		$this->db->from("m_kota");
		$this->db->where("id_provinsi", $id_prov);
		return $this->db->get()->result();
	}

	public function jumlah_data(){
		return $this->db->get('simrsgos')->num_rows();
	}

	public function simpan($table, $data) {
		return $this->db->insert($table, $data);
	}

	public function update($column,$value,$table,$data) {
		$this->db->where($column, $value);
		return $this->db->update($table, $data);
	}

	public function delete($table, $where) {
		return $this->db->delete($table, $where);
	}
}