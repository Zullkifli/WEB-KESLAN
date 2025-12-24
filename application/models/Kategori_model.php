<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {

	public function select(){
		$sql = $this->db->query("SELECT * FROM kategori");
		$arraykatagori = $sql->result_array();
		return $arraykatagori;
	}

}