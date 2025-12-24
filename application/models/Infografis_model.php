<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Infografis_model extends CI_Model {

	public function select($limit,$offset){
		$this->db->select('no_infografis, nama, url_infografis, tanggal_posting');
		$this->db->from('infografis');
		$this->db->where("id_status", "1");
		$this->db->order_by('tanggal_posting','DESC');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function select_filter_by_id_infografis($id_infografis) {
		$sql = "infografis";
		$this->db->select('no_infografis,nama,url_infografis,id_status,tanggal_posting');
		$this->db->from("($sql)",false);
		$this->db->where('no_infografis',$id_infografis);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function simpan($data) {
		$this->db->insert('infografis', $data);
	}

	public function update($id_infografis,$data) {
		$this->db->where('no_infografis', $id_infografis);
		$this->db->update('infografis', $data);
	}

	public function jumlah_data(){
		$this->db->where("id_status", "1");
		$num = $this->db->count_all_results('infografis');
		return $num;
	}

}
