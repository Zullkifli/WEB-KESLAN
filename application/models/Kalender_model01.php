<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kalender_model extends CI_Model {

	public function simpan($data) {
		$this->db->insert('kalender', $data);
	}

	public function select($limit,$offset){
		$this->db->select('id_kegiatan as id,judul_kegiatan as title,isi_kegiatan,url_image, tanggal_mulai as start,tanggal_selesai as end,tanggal_posting,tanggal_update,"#2AB08B" as color,hits');
		$this->db->from('kalender');
		$this->db->order_by('tanggal_mulai','desc');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function select_filter_by_id_kegiatan($id_kegiatan) {
		$this->db->select('id_kegiatan as id,judul_kegiatan as title,isi_kegiatan,url_image, tanggal_mulai as start,tanggal_selesai as end,tanggal_posting,tanggal_update,"#2AB08B" as color,hits,id_status');
		$this->db->from('kalender');
		$this->db->where('id_kegiatan',$id_kegiatan);
		$row = $this->db->get()->row();
		return $row;
	}

	public function jumlah_data(){
		return $this->db->get('kalender')->num_rows();
	}

	public function update($id_kegiatan,$data) {
		$this->db->where('id_kegiatan', $id_kegiatan);
		$this->db->update('kalender', $data);
	}

}