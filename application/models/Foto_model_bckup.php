<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Foto_model extends CI_Model {

	public function select($limit,$offset){
		$this->db->select('id_foto,nama_foto,isi_foto,tanggal_posting,tanggal_update,hits');
		$this->db->from('foto');
		$this->db->order_by('tanggal_posting','desc');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		$urlimage = [];
		foreach ($arrayQuery as $key => $value) {
			$this->db->select('url_image');
			$this->db->from('foto_detail');
			$this->db->where('id_foto',$value['id_foto']);
			$arrayFotoDetail = $this->db->get()->result_array();
			$urlimage = array();
			foreach ($arrayFotoDetail as $keyFotoDetail => $valueFotoDetail) {
				$urlimage[] = $valueFotoDetail['url_image'];
			}

			$respon[] = array(
				'id_foto'			=> $value['id_foto'],
				'nama_foto'			=> $value['nama_foto'],
				'isi_foto'			=> $value['isi_foto'],
				'tanggal_posting'	=> $value['tanggal_posting'],
				'tanggal_update'	=> $value['tanggal_update'],
				'hits'				=> $value['hits'],
				'url_image'			=> $urlimage
			);
		}

		return $respon;
	}

	public function select_filter_by_id_foto($id_foto) {
		$this->db->select('id_foto,nama_foto,isi_foto,tanggal_posting,tanggal_update,hits,id_status');
		$this->db->from('foto');
		$this->db->where('id_foto',$id_foto);
		$row = $this->db->get();
		if($row->num_rows() > 0) {
			$rowQuery = $row->row();
			$this->db->select('url_image');
			$this->db->from('foto_detail');
			$this->db->where('id_foto',$id_foto);
			$arrayFotoDetail = $this->db->get()->result_array();
			$urlimage = array();
			foreach ($arrayFotoDetail as $keyFotoDetail => $valueFotoDetail) {
				$urlimage[] = $valueFotoDetail['url_image'];
			}
			$respon = array(
				'id_foto'			=> $rowQuery->id_foto,
				'nama_foto'			=> $rowQuery->nama_foto,
				'isi_foto'			=> $rowQuery->isi_foto,
				'tanggal_posting'	=> $rowQuery->tanggal_posting,
				'tanggal_update'	=> $rowQuery->tanggal_update,
				'hits'				=> $rowQuery->hits,
				'id_status'			=> $rowQuery->id_status,
				'url_image'			=> $urlimage
			);
			return $respon;
		} else {
			$respon = [];
			return $respon;
		}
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
	
	public function hits($fotoId) {
		$ipAddress = $this->getUserIpAddr();
		$sql = "SELECT id FROM kunjungan_foto 
			WHERE 
				foto_id = ? AND ip_address = ? AND DATE_FORMAT(created_at,'%Y-%m-%d') = DATE_FORMAT(NOW(),'%Y-%m-%d')";
		$filterValue = array($fotoId, $ipAddress);
		$query = $this->db->query($sql, $filterValue);
		$results = $query->result_array();
		if ($query->num_rows() == 0) {
			$data = array(
                'foto_id'           => $fotoId,
				'ip_address'	    => $ipAddress,
				'jumlah'			=> 1,
                'created_at'        => date("Y-m-d H:i:s")
			);
			$this->db->insert('kunjungan_foto', $data);

			$this->db->set('hits', 'hits+1', FALSE);
			$this->db->where('id_foto', $fotoId);
			$this->db->update('foto');

		} else if ($query->num_rows() > 0) {
			$id = $results[0]['id'];
			$this->db->set('jumlah', 'jumlah+1', FALSE);
			$this->db->where('id', $id);
			$this->db->update('kunjungan_foto');
		}
	}

	public function jumlah_data(){
		return $this->db->get('foto')->num_rows();
	}

	public function simpan($data) {
		$this->db->insert('foto', $data);
	}

	public function update($id_foto,$data) {
		$this->db->where('id_foto', $id_foto);
		$this->db->update('foto', $data);
	}

	public function simpanurlfoto($data) {
		$this->db->insert('foto_detail', $data);
	}

}