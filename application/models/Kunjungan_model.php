<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kunjungan_model extends CI_Model {

	public function getUserIpAddr() {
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

	public function hits() {
		$ipAddress = $this->getUserIpAddr();
		$sql = "SELECT id FROM kunjungan
			WHERE 
				ip_address = ? AND DATE_FORMAT(created_at,'%Y-%m-%d') = DATE_FORMAT(NOW(),'%Y-%m-%d')";
		$filterValue = array($ipAddress);
		$query = $this->db->query($sql, $filterValue);
		$results = $query->result_array();
		if ($query->num_rows() == 0) {
			$data = array(
				'ip_address'	    => $ipAddress,
				'jumlah'			=> 1,
                'created_at'        => date("Y-m-d H:i:s")
			);
			$this->db->insert('kunjungan', $data);
		} else if ($query->num_rows() > 0) {
			$id = $results[0]['id'];
			$this->db->set('jumlah', 'jumlah+1', FALSE);
			$this->db->where('id', $id);
			$this->db->update('kunjungan');
		}
	}

	public function select_filter_by_tanggal($tanggal){
		$this->db->where('tanggal',$tanggal);
		$jumlah = $this->db->get('kunjungan')->num_rows();
		return $jumlah;
	}

	public function select_all(){
		$jumlah = $this->db->get('kunjungan')->num_rows();
		return $jumlah;
	}
	
}
?>