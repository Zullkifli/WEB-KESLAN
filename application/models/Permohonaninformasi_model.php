<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Permohonaninformasi_model extends CI_Model
{
	public function get()
	{
		$this->load->view('permohonaninformasi.php');
	}

	public function test() {}
}
