<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Satker_model extends CI_Model {
	
	public function select(){
		$this->db->select('id_satker,nama_satker');
		$this->db->from('satker');
		$this->db->order_by('nama_satker','asc');
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

}

?>