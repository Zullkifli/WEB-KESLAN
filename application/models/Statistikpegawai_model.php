<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Statistikpegawai_model extends CI_Model
{
	public function get()
	{
		$this->load->view('statistikpegawai.php');
	}

	public function test() {}
}
