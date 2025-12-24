<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lakipkeslan extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Lakipkeslan_model');
	}

	public function index()
	{
		$raw_data = $this->Lakipkeslan_model->get();
		$data['lakipkeslan'] = $this->sanitize_array($raw_data);
		$this->render_page('lakipkeslan', $data);
	}


	private function sanitize_array($array)
	{
		foreach ($array as $key => $value) {
			if (is_array($value)) {
				$array[$key] = $this->sanitize_array($value);
			} else {
				$array[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
			}
		}
		return $array;
	}
}
