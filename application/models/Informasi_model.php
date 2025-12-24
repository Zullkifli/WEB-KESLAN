<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Informasi_model extends CI_Model {

	public function select_filter_judul_informasi($judul_informasi,$limit,$offset){
		$val1 = $this->db->escape($judul_informasi);
		$sql = "SELECT id_berita as id_informasi, judul_berita as judul_informasi,isi_berita as isi_informasi,url_image,tanggal_posting,hits,1 as jenis_informasi FROM berita WHERE judul_berita LIKE '%".$judul_informasi."%' 
		UNION SELECT id_unduhan,nama_unduhan,isi_unduhan,url_image,tanggal_posting,hits,2 FROM unduhan WHERE nama_unduhan LIKE '%".$judul_informasi."%' 
		UNION SELECT id_video, nama_video,isi_video,url_image,tanggal_posting,hits,3 FROM video WHERE nama_video LIKE '%".$judul_informasi."%' 
		UNION SELECT id_artikel, judul_artikel, isi_artikel, url_image, tanggal_posting, hits, 5 WHERE id_status = 1 AND judul_artikel LIKE '%".$judul_informasi."%' 
		UNION SELECT foto_detail.id_foto,foto.nama_foto,foto.isi_foto,foto_detail.url_image,foto.tanggal_posting,foto.hits,4 FROM foto INNER JOIN foto_detail ON foto_detail.id_foto = foto.id_foto WHERE nama_foto LIKE '%".$judul_informasi."%'GROUP BY foto_detail.id_foto";
		$this->db->select('derivedtable1.*');
		$this->db->from("($sql) as derivedtable1",false);
		$this->db->order_by('derivedtable1.jenis_informasi,derivedtable1.tanggal_posting');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function getData($judul_informasi,$limit,$offset) {
		if ($judul_informasi == "") {
			$data = [];
			return $data;
		} else {
			// $sql = "SELECT id_berita as id_informasi, judul_berita as judul_informasi,isi_berita as isi_informasi,url_image,tanggal_posting,hits,1 as jenis_informasi FROM berita WHERE judul_berita LIKE '%".$this->db->escape_like_str($judul_informasi)."%' ESCAPE '!' 
			// UNION SELECT id_unduhan,nama_unduhan,isi_unduhan,url_image,tanggal_posting,hits,2 FROM unduhan WHERE nama_unduhan LIKE '%".$this->db->escape_like_str($judul_informasi)."%' ESCAPE '!' 
			// UNION SELECT id_video, nama_video,isi_video,url_image,tanggal_posting,hits,3 FROM video WHERE nama_video LIKE '%".$this->db->escape_like_str($judul_informasi)."%' ESCAPE '!'  
			// UNION SELECT id_artikel, judul_artikel, isi_artikel, url_image, tanggal_posting, hits, 5 FROM artikel WHERE id_status = 1 AND judul_artikel LIKE '%".$this->db->escape_like_str($judul_informasi)."%' ESCAPE '!' 
			// UNION SELECT foto_detail.id_foto,foto.nama_foto,foto.isi_foto,foto_detail.url_image,foto.tanggal_posting,foto.hits,4 FROM foto INNER JOIN foto_detail ON foto_detail.id_foto = foto.id_foto WHERE nama_foto LIKE '%".$this->db->escape_like_str($judul_informasi)."%' ESCAPE '!' GROUP BY foto_detail.id_foto";

			$sql = "SELECT id_berita as id_informasi, judul_berita as judul_informasi,isi_berita as isi_informasi,url_image,tanggal_posting,hits,1 as jenis_informasi FROM berita WHERE judul_berita LIKE '%".$this->db->escape_like_str($judul_informasi)."%' ESCAPE '!' 
			UNION SELECT id_unduhan,nama_unduhan,isi_unduhan,url_image,tanggal_posting,hits,2 FROM unduhan WHERE nama_unduhan LIKE '%".$this->db->escape_like_str($judul_informasi)."%' ESCAPE '!' 
			UNION SELECT id_video, nama_video,isi_video,url_image,tanggal_posting,hits,3 FROM video WHERE nama_video LIKE '%".$this->db->escape_like_str($judul_informasi)."%' ESCAPE '!'  
			UNION SELECT id_artikel, judul_artikel, isi_artikel, url_image, tanggal_posting, hits, 5 FROM artikel WHERE id_status = 1 AND judul_artikel LIKE '%".$this->db->escape_like_str($judul_informasi)."%' ESCAPE '!' ";
			

			$this->db->select('derivedtable1.*');
			$this->db->from("($sql) as derivedtable1",false);
			$this->db->order_by('derivedtable1.jenis_informasi,derivedtable1.tanggal_posting');
			$this->db->limit($limit,$offset);
			$arrayQuery = $this->db->get()->result_array();
			return $arrayQuery;
		}
	}

	public function jumlah_data($judul_informasi){
		if ($judul_informasi == "") {
			$total = 0;
			return $total;
		} else {
			$this->db->like('judul_berita',$judul_informasi);
			$query1 = $this->db->get('berita')->num_rows();

			$this->db->like('nama_unduhan',$judul_informasi);
			$query2 = $this->db->get('unduhan')->num_rows();

			$this->db->like('nama_video',$judul_informasi);
			$query3 = $this->db->get('video')->num_rows();

			$this->db->like('judul_artikel',$judul_informasi);
			$query4 = $this->db->get('artikel')->num_rows();

			$total = intval($query1) + intval($query2) + intval($query3) + intval($query4);
			return $total;
		} 
	}

	public function getPenggunaSimrsgosByProv($prov) {
		$this->db->from('simrsgos');
		$this->db->where('prov', $prov);
		return $this->db->get()->result();
	}

	public function getTotalSatuSehat ($where) {
		$this->db->select('COUNT(id) as total_data');
		$this->db->from('simrsgos');
		$this->db->where($where);
		$data = $this->db->get()->row();
		
		return $data->total_data;
	}
}