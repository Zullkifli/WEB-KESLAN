<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Strukturorganisasi_model extends CI_Model
{
	public function get()
	{
		$this->load->view('strukturorganisasi.php');
	}

	public function test() {}
}
