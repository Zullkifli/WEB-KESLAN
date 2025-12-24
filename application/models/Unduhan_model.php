<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unduhan_model extends CI_Model {

	public function select($limit,$offset) {
		$this->db->select('id_unduhan,nama_unduhan,isi_unduhan,url_image,url_unduhan,tanggal_posting,tanggal_update,hits');
		$this->db->from('unduhan');
		$this->db->order_by('tanggal_posting','desc');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function select_filter_by_id_unduhan($id_unduhan) {
		$this->db->select('id_unduhan,nama_unduhan,isi_unduhan,tanggal_posting,tanggal_update,url_image,url_unduhan,hits,unduh,id_status');
		$this->db->from('unduhan');
		$this->db->where('id_unduhan',$id_unduhan);
		$row = $this->db->get();
		if($row->num_rows() > 0) {
			$rowQuery = $row->row();
			return $rowQuery;
		}
	}

	public function hits($id_unduhan) {
		$this->db->set('hits','hits+1',FALSE);
		$this->db->where('id_unduhan', $id_unduhan);
		$this->db->update('unduhan');
	}

	public function unduh($id_unduhan) {
		$this->db->set('unduh','unduh+1',FALSE);
		$this->db->where('id_unduhan', $id_unduhan);
		$this->db->update('unduhan');
	}

	public function jumlah_data(){
		return $this->db->get('unduhan')->num_rows();
	}

	public function simpan($data) {
		$this->db->insert('unduhan', $data);
	}

	public function update($id_unduhan,$data) {
		$this->db->where('id_unduhan', $id_unduhan);
		$this->db->update('unduhan', $data);
	}

	public function selectInformasiSertaMerta() {
		$this->db->select('*');
		$this->db->from('informasi_serta_merta');
		$this->db->order_by('created_at','desc');
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function selectInformasiSertaMertaForHomepage($limit = null) {
		$this->db->select('*');
		$this->db->from('informasi_serta_merta');
		$this->db->where('status_id', 1);
		$this->db->order_by('created_at','desc');
		if ($limit != null) {
			$this->db->limit($limit, 0);
		}
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function selectInformasiSertaMertaLainnya($id) {
		$this->db->select('*');
		$this->db->from('informasi_serta_merta');
		$this->db->where('id !=', $id);
		$this->db->where('status_id', 1);
		$this->db->order_by('created_at','desc');
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function selectInfoSertaMertaById($id) {
		$this->db->select('*');
		$this->db->from('informasi_serta_merta');
		$this->db->where('id', $id);

		return $this->db->get()->row();
	}
	
	public function selectInfoSertaMertaBySlug($slug) {
		$this->db->select('*');
		$this->db->from('informasi_serta_merta');
		$this->db->where('slug', $slug);

		return $this->db->get()->row();
	}

	public function simpanInformasiSertaMerta($data) {
		$this->db->insert('informasi_serta_merta', $data);
	}

	public function updateInformasiSertaMerta($id, $data) {
		$this->db->where('id', $id);
		$this->db->update('informasi_serta_merta', $data);
	}
}