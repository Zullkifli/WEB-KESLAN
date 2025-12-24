<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Klinik extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Propinsi_new_model');
		$this->load->model('Kabkota_new_model');
		$this->load->model('Klinik_model');
		// $this->load->model('Ketersediaanalkesklinik_model');
		// $this->load->model('Ketersediaannakesklinik_model');
		$this->load->model('Ketersediaanpelayananklinik_model');
		$this->load->helper(array('url', 'download', 'text'));
		$this->load->library('form_validation');
		$this->load->library('secure');
	}

	public function index()
	{
		$data['allPropinsi'] = $this->Propinsi_new_model->get();

		// Pastikan data ada dan ada key 'data' yang isinya array
		if (isset($data['allPropinsi']['data']) && is_array($data['allPropinsi']['data'])) {
			foreach ($data['allPropinsi']['data'] as &$item) {
				if (isset($item['nama'])) {
					// Bersihkan XSS dengan htmlspecialchars
					$item['nama'] = htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8');
				}
			}
			unset($item); // good practice setelah foreach by reference
		}

		$this->render_page('klinik', $data);
	}


	public function cari()
	{
		$data['allPropinsi'] = $this->Propinsi_new_model->get();
		// Pastikan data ada dan ada key 'data' yang isinya array
		if (isset($data['allPropinsi']['data']) && is_array($data['allPropinsi']['data'])) {
			foreach ($data['allPropinsi']['data'] as &$item) {
				if (isset($item['nama'])) {
					// Bersihkan XSS dengan htmlspecialchars
					$item['nama'] = htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8');
				}
			}
			unset($item); // good practice setelah foreach by reference
		}
		$provinsiId = $this->input->get('propinsi', TRUE);     // TRUE = apply XSS filtering
		$kabKotaId  = $this->input->get('kabkota', TRUE);
		$jenis      = $this->input->get('jenis', TRUE);
		$nama       = $this->input->get('nama', TRUE);

		// var_dump($nama);
		$page = floatval($this->uri->segment(4)) + 1;

		$data['klinik'] = $this->Klinik_model->getAll($provinsiId, $kabKotaId, $jenis, $nama, $page);
		$data['klinik'] = $this->escape_array_strings($data['klinik']);


		$config['base_url'] = base_url() . 'klinik/cari/index/';
		$config['total_rows'] = $data['klinik']['pagination']['totalNumberOfPages'];
		$config['per_page'] = 1;
		$from = $this->uri->segment(4);


		$config['first_link']       	= 'First';
		$config['last_link']        	= 'Last';
		$config['next_link']        	= 'Next';
		$config['prev_link']        	= 'Prev';
		$config['full_tag_open']    	= '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
		$config['full_tag_close']   	= '</ul></nav></div>';
		$config['num_tag_open']     	= '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']    	= '</span></li>';
		$config['cur_tag_open']     	= '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close']    	= '<span class="sr-only">(current)</span></span></li>';
		$config['next_tag_open']    	= '<li class="page-item"><span class="page-link">';
		$config['next_tagl_close']  	= '<span aria-hidden="true">&raquo;</span></span></li>';
		$config['prev_tag_open']    	= '<li class="page-item"><span class="page-link">';
		$config['prev_tagl_close']  	= '</span>Next</li>';
		$config['first_tag_open']   	= '<li class="page-item"><span class="page-link">';
		$config['first_tagl_close'] 	= '</span></li>';
		$config['last_tag_open']    	= '<li class="page-item"><span class="page-link">';
		$config['last_tagl_close']  	= '</span></li>';
		$config['reuse_query_string']   = true;

		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();

		$this->render_page('klinik', $data);
	}


	private function escape_array_strings($arr)
	{
		foreach ($arr as $key => $val) {
			if (is_string($val)) {
				$arr[$key] = htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
			} elseif (is_array($val)) {
				$arr[$key] = $this->escape_array_strings($val); // rekursif
			}
		}
		return $arr;
	}




	public function profile($id)
	{
		$klinikId = $this->secure->decrypt($id);
		$data['klinik'] = $this->Klinik_model->show($klinikId);
		$data['klinik'] = $this->escape_array_strings($data['klinik']);

		// $data['ketersediaanAlkes'] = $this->Ketersediaanalkesklinik_model->getFilterByKlinikId($klinikId);
		// $data['ketersediaanNakes'] = $this->Ketersediaannakesklinik_model->getFilterByKlinikId($klinikId);
		$data['ketersediaanPelayanan'] = $this->Ketersediaanpelayananklinik_model->getAll($klinikId);
		$data['ketersediaanPelayanan'] = $this->escape_array_strings($data['ketersediaanPelayanan']);

		$this->render_page('klinik_profil', $data);
	}
}
