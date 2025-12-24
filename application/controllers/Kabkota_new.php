<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kabkota_new extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Kabkota_new_model');
		// Cegah akses langsung non-AJAX
		if (!$this->input->is_ajax_request()) {
			show_error('No direct script access allowed', 403);
		}
	}

	public function index()
	{
		// Ambil input GET dan bersihkan dari XSS
		$kode_propinsi = $this->input->get('propinsiId', TRUE);
		// parameter TRUE akan membersihkan input dari XSS (CI3 built-in XSS filtering)

		// Ambil data dari model
		$rawData = $this->Kabkota_new_model->getfilterbypropinsi($kode_propinsi);

		// Kalau data ada di key 'data', lakukan htmlspecialchars untuk tiap string
		if (isset($rawData['data']) && is_array($rawData['data'])) {
			foreach ($rawData['data'] as &$item) {
				// escape setiap nilai string di item, contoh id dan nama
				foreach ($item as $key => $value) {
					if (is_string($value)) {
						$item[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
					}
				}
			}
			unset($item);
		}

		// Output json
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($rawData);
	}
}
