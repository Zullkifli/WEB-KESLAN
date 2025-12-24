<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class App_model extends CI_Model {

	public function select($limit,$offset){
		$this->db->select('id_app,nama_singkat_app,narasi_singkat,url_app,tanggal_posting,tanggal_update,url_image');
		$this->db->from('apps');
		$this->db->where("id_status", "1");
		$this->db->order_by('no_urut','asc');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function select_filter_by_id_app($id_app) {
		$this->db->select('id_app,nama_singkat_app,url_app,tanggal_posting,tanggal_update,url_image,id_status');
		$this->db->from('apps');
		$this->db->where('id_app',$id_app);
		$row = $this->db->get()->row();
		// $this->db->set('hits','hits+1',FALSE);
		// $this->db->where('id_berita', $id_berita);
		// $this->db->update('berita');
		return $row;
	}

	public function jumlah_data(){
		return $this->db->get('apps')->num_rows();
	}

	public function simpan($data) {
		$this->db->insert('apps', $data);
	}

	public function update($id_app,$data) {
		$this->db->where('id_app', $id_app);
		$this->db->update('apps', $data);
	}

}