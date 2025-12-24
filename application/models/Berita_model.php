<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita_model extends CI_Model {

	public function simpan($data) {
		$this->db->insert('berita', $data);
	}

	public function select($limit,$offset){
		//$sql = "berita INNER JOIN kategori on kategori.id_kategori = berita.id_kategori";
		$sql = "berita";
		$this->db->select('berita.id_berita,berita.judul_berita,berita.url_image,berita.isi_berita,berita.tanggal_posting,berita.tanggal_update');
		$this->db->from("($sql)",false);
		$this->db->where("id_status", "1");
		$this->db->order_by('berita.tanggal_posting','desc');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function select_filter_by_id_berita($id_berita) {
		$sql = "berita INNER JOIN satker ON satker.id_satker = berita.id_satker";
		$this->db->select('berita.id_berita,berita.judul_berita,berita.isi_berita,berita.penulis,berita.id_status,DAYNAME(berita.tanggal_posting) as hari,berita.tanggal_posting,berita.tanggal_update,berita.url_image,berita.hits,berita.id_satker,satker.nama_satker');
		$this->db->from("($sql)",false);
		$this->db->where('id_berita',$id_berita);
		$this->db->where("id_status", "1");
		$row = $this->db->get()->row();
		return $row;
	}

	public function getUserIpAddr(){
		if(!empty($_SERVER['HTTP_CLIENT_IP'])){
			//ip from share internet
			$ip = $_SERVER['HTTP_CLIENT_IP'];
		}elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
			//ip pass from proxy
			$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		}else{
			$ip = $_SERVER['REMOTE_ADDR'];
		}
		return $ip;
	}

	public function hits($beritaId) {
		$ipAddress = $this->getUserIpAddr();
		$sql = "SELECT id FROM kunjungan_berita
			WHERE 
				berita_id = ? AND ip_address = ? AND DATE_FORMAT(created_at,'%Y-%m-%d') = DATE_FORMAT(NOW(),'%Y-%m-%d') ORDER BY id";
		$filterValue = array($beritaId, $ipAddress);
		$query = $this->db->query($sql, $filterValue);
		$results = $query->result_array();
		if ($query->num_rows() == 0) {
			$data = array(
                'berita_id'         => $beritaId,
				'ip_address'	    => $ipAddress,
				'jumlah'			=> 1,
                'created_at'        => date("Y-m-d H:i:s")
			);
			$this->db->insert('kunjungan_berita', $data);

			$this->db->set('hits', 'hits+1', FALSE);
			$this->db->where('id_berita', $beritaId);
			$this->db->update('berita');

		} else if ($query->num_rows() > 0) {
			$id = $results[0]['id'];
			$this->db->set('jumlah', 'jumlah+1', FALSE);
			$this->db->where('id', $id);
			$this->db->update('kunjungan_berita');
		}
	}

	public function update($id_Berita,$data) {
		$this->db->where('id_berita', $id_Berita);
		$this->db->update('berita', $data);
	}

	public function jumlah_data(){
		$this->db->where("id_status", "1");
		$num = $this->db->count_all_results('berita');
		return $num;
	}
}

?>