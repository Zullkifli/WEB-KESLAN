<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sengketa_model extends CI_Model
{
	public function get()
	{
		$this->load->view('sengketa.php');
	}

	public function test() {}
}
