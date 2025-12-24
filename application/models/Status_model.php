<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Status_model extends CI_Model {

	public function select(){
		$sql = $this->db->query("SELECT * FROM status");
		$arraystatus = $sql->result_array();
		return $arraystatus;
	}

}