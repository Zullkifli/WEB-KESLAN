<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kabkota extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Kabkota_model');
	}

	public function index()
	{
		// Bersihkan input GET dari XSS dengan filter CI3
		$kode_propinsi = $this->input->get('kode_propinsi', TRUE);

		// Ambil data dari model
		$rawData = $this->Kabkota_model->getfilterbypropinsi($kode_propinsi);

		// Jika ada data dan berbentuk array, lakukan htmlspecialchars untuk semua string di dalamnya
		if (is_array($rawData) && isset($rawData['data']) && is_array($rawData['data'])) {
			foreach ($rawData['data'] as &$item) {
				foreach ($item as $key => $value) {
					if (is_string($value)) {
						$item[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
					}
				}
			}
			unset($item);
		}

		// Set header JSON
		header('Content-Type: application/json; charset=utf-8');

		// Kirim JSON (baik data ada atau tidak, sama)
		echo json_encode($rawData);
	}
}
