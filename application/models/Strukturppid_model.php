<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Strukturppid_model extends CI_Model
{
	public function get()
	{
		$this->load->view('strukturppid.php');
	}

	public function test() {}
}
