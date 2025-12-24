<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputkalender extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {
			$this->load->model('Kalender_model');
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session');
			$this->load->library('form_validation');
			$this->load->library('html_purifier_lib');
		}
	}

	public function index()
	{
		$data['status'] = $this->Status_model->select();
		$this->render_page('input_kalender', $data);
	}

	public function simpan()
	{
		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		}

		$this->load->library('form_validation');

		// Aturan validasi
		$this->form_validation->set_rules('judulkalender', 'Judul Kalender', 'required|alpha_numeric_spaces', [
			'required' => 'Judul wajib diisi.',
			'alpha_numeric_spaces' => 'Judul hanya boleh huruf, angka, dan spasi.'
		]);

		$this->form_validation->set_rules('editor', 'Keterangan Kalender', 'required', [
			'required' => 'Isi berita wajib diisi.',
			// 'alpha_numeric_spaces' => 'Keterangan Kalender hanya boleh huruf, angka, dan spasi.'
		]);

		$this->form_validation->set_rules('tanggalkalender', 'Tanggal Kalender', 'required|callback_valid_date_format', [
			'required' => 'Tanggal wajib diisi.'
		]);

		$this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
			'required' => 'Status wajib dipilih.',
			'in_list' => 'Status tidak valid.'
		]);


		if ($this->form_validation->run() === FALSE) {
			$data['status'] = $this->Status_model->select();
			// $this->session->set_flashdata('error', 'Terjadi kesalahan Gagal Simpan.');
			$this->render_page('input_kalender', $data);
			return;
		}

		// Konversi tanggal kalender dari dd-mm-yyyy ke Y-m-d
		$tanggal = DateTime::createFromFormat('d-m-Y', $this->input->post('tanggalkalender'));
		if (!$tanggal) {
			$this->session->set_flashdata('error', 'Format tanggal tidak valid.');
			redirect('Inputkalender');
			return;
		}

		$tanggalmulai = $tanggal->format('Y-m-d') . ' 00:00:00';
		$tanggalselesai = $tanggal->format('Y-m-d') . ' 23:59:59';

		date_default_timezone_set("Asia/Jakarta");
		$now = date('Y-m-d H:i:s');

		$array = [
			'judul_kegiatan'   => $this->input->post('judulkalender', TRUE),
			'isi_kegiatan'     => $this->html_purifier_lib->purify($this->input->post('editor', TRUE)),
			'url_image'        => 'calendar.jpg',
			'tanggal_posting'  => $now,
			'tanggal_mulai'    => $tanggalmulai,
			'tanggal_selesai'  => $tanggalselesai,
			'id_status'        => $this->input->post('status', TRUE)
		];

		$this->Kalender_model->simpan($array);
		$this->session->set_flashdata('success', 'Data telah disimpan.');
		redirect('Inputkalender');
	}

	public function valid_date_format($date)
	{
		$d = DateTime::createFromFormat('d-m-Y', $date);
		return $d && $d->format('d-m-Y') === $date;
	}
}
