<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengajaunkeberatan_model extends CI_Model
{
	public function get()
	{
		$this->load->view('pengajuankeberatan.php');
	}

	public function test() {}
}
