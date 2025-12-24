<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel_model extends CI_Model {

	public function simpan($data) {
		$this->db->insert('artikel', $data);
	}

	public function select($limit,$offset){
		//$sql = "artikel INNER JOIN kategori on kategori.id_kategori = artikel.id_kategori";
		// $sql = "artikel INNER JOIN satker ON satker.id_satker = artikel.id_satker INNER JOIN status ON satker.id_status = status.id_status";
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel",false);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->join('status', 'status.id_status = artikel.id_status');
		$this->db->order_by('artikel.tanggal_posting','desc');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function selectpublish($limit, $offset){
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,satker.nama_satker');
		$this->db->from("artikel",false);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->where('id_status = 1');
		$this->db->order_by('artikel.tanggal_posting','desc');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function select_filter_by_id_artikel($id_artikel) {
		$sql = "artikel INNER JOIN satker ON satker.id_satker = artikel.id_satker";
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.isi_artikel,artikel.penulis,artikel.id_status,DAYNAME(artikel.tanggal_posting) as hari,artikel.tanggal_posting,artikel.tanggal_update,artikel.url_image,artikel.hits,artikel.id_satker,satker.nama_satker');
		$this->db->from("($sql)",false);
		$this->db->where('id_artikel',$id_artikel);
		$row = $this->db->get()->row();
		return $row;
	}

	public function hits($id_artikel) {
		$this->db->set('hits','hits+1',FALSE);
		$this->db->where('id_artikel', $id_artikel);
		$this->db->update('artikel');
	}

	public function update($id_artikel,$data) {
		$this->db->where('id_artikel', $id_artikel);
		$this->db->update('artikel', $data);
	}

	public function jumlah_data(){
		return $this->db->get('artikel')->num_rows();
	}
}

?>