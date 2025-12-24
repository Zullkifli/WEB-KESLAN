<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputpenggunasimgos extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {
			$this->load->model('Simgos_model');

			$this->load->helper('seo');
			$this->load->library('session');
			$this->load->library('form_validation');
			// $config = array(
			// 	array(
			// 		'field'		=>	'kode_rs',
			// 		'label'		=>	'Kode Fasyankes',
			// 		'rules'		=>	'required',
			// 		'errors'	=>	array(
			// 			'required'	=>'%s tidak boleh kosong'
			// 		)
			// 	),
			// 	array(
			// 		'field'		=>	'nama_rs',
			// 		'label'		=>	'Nama Fasyankes',
			// 		'rules'		=>	'required',
			// 		'errors'	=>	array(
			// 			'required'	=>'%s tidak boleh kosong'
			// 		)
			// 	),
			// 	array(
			// 		'field'		=>	'tgl_operasional',
			// 		'label'		=>	'Tanggal Operasional',
			// 		'rules'		=>	'required',
			// 		'errors'	=>	array(
			// 			'required'	=>'%s tidak boleh kosong'
			// 		)
			// 	)
			// );

			// $this->form_validation->set_rules($config);
		}
	}

	public function index()
	{
		$data['provinsi'] = $this->Simgos_model->get_provinsi();

		$this->render_page('input_pengguna_simgos', $data);
	}

	public function get_json_kabupaten($id_prov)
	{

		$kab = $this->Simgos_model->get_kabupaten($id_prov);
		echo json_encode($kab);
	}
	public function simpan()
	{
		$this->load->library('form_validation');

		// Set rules
		$this->form_validation->set_rules('kode_rs', 'Kode RS', 'required|numeric');
		$this->form_validation->set_rules('tgl_operasional', 'Tanggal Operasional', 'required|callback_valid_date_format');
		$this->form_validation->set_rules('nama_rs', 'Nama RS', 'required|alpha_numeric_spaces');
		$this->form_validation->set_rules('prov', 'Provinsi', 'required|regex_match[/^[a-zA-Z0-9\s\.\,\-\/]+$/]', [
			'required' => 'Provinsi wajib diisi.',
			'regex_match' => 'Provinsi hanya boleh huruf, angka, spasi, dan simbol umum (.,-/).'
		]);

		$this->form_validation->set_rules('kab_kota', 'Kabupaten/Kota', 'required|regex_match[/^[a-zA-Z0-9\s\.\,\-\/]+$/]', [
			'required' => 'Kabupaten/Kota wajib diisi.',
			'regex_match' => 'Kabupaten/Kota hanya boleh huruf, angka, spasi, dan simbol umum (.,-/).'
		]);

		$this->form_validation->set_rules('jenis_faskes', 'Jenis Faskes', 'required|in_list[RS,Puskesmas,Klinik]');
		$this->form_validation->set_rules('ikut_pelatihan', 'Ikut Pelatihan', 'required|in_list[Pernah,Tidak Pernah]');
		$this->form_validation->set_rules('implementasi', 'Implementasi', 'required|max_length[255]');

		// Custom validation for date format (dd-mm-yyyy)
		$this->form_validation->set_message('valid_date_format', 'Format {field} harus dd-mm-yyyy.');

		if ($this->form_validation->run() == FALSE) {
			// Validasi gagal
			$this->session->set_flashdata('error', validation_errors());

			redirect('Inputpenggunasimgos');
			return;
		}

		// Jika validasi berhasil, ambil input aman (XSS filter)
		$input = $this->input->post(NULL, TRUE);

		// Simpan data
		$data = [
			'kode_rs' => $input['kode_rs'],
			'tgl_operasional' => date('Y-m-d', strtotime(str_replace('-', '/', $input['tgl_operasional']))),
			'nama_rs' => $input['nama_rs'],
			'prov' => $input['prov'],
			'kab_kota' => $input['kab_kota'],
			'jenis_faskes' => $input['jenis_faskes'],
			'ikut_pelatihan' => $input['ikut_pelatihan'],
			'implementasi' => $input['implementasi'],
		];

		if ($this->Simgos_model->simpan('simrsgos', $data)) {
			$this->session->set_flashdata('success', 'Data berhasil disimpan.');
			redirect('Listsimgos');
		} else {
			$this->session->set_flashdata('error', 'Gagal menyimpan data.');
			redirect('Inputpenggunasimgos');
		}
	}

	// Custom callback untuk validasi tanggal
	public function valid_date_format($date)
	{
		$d = DateTime::createFromFormat('d-m-Y', $date);
		return $d && $d->format('d-m-Y') === $date;
	}


	public function hapus($id)
	{
		if ($this->Simgos_model->delete('simrsgos', array('id' => $id))) {
			return redirect(base_url('Listsimgos'));
		}

		return redirect(base_url('Listsimgos'));
	}

	public function update_dashboard()
	{
		$input = $this->input->post();

		$dashboard = [
			'mendaftar_satusehat' => $input['mendaftar_satusehat'],
			'terintegrasi_satusehat' => $input['terintegrasi_satusehat'],
			'terkoneksi_satusehat' => $input['terkoneksi_satusehat'],
			'instalasi' => $input['instalasi'],
			'ujicoba' => $input['ujicoba'],
			'mastering' => $input['mastering'],
			'implementasidanintegrasi' => $input['implementasidanintegrasi'],
			'tgl_update' => date("Y-m-d H:i:s")
		];

		if ($this->Simgos_model->update('id', 1, 'dashboard_simgos', $dashboard)) {
			return redirect(base_url('Listsimgos'));
		}

		return redirect(base_url('Listsimgos'));
	}
}
