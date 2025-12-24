<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputinfografis extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {
			$this->load->model('Infografis_model');
			$this->load->model('Status_model');
			$this->load->library('form_validation');
		}
	}

	public function index()
	{
		$data['status'] = $this->Status_model->select();
		$this->render_page('input_infografis', $data);
	}

	public function simpan()
	{
		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {

			$post = $this->input->post(NULL, TRUE); // TRUE = aktifkan xss_clean
			// Aturan validasi
			$this->form_validation->set_rules('nama', 'Nama', 'required|alpha_numeric_spaces', [
				'required' => 'Nama wajib diisi.',
				'alpha_numeric_spaces' => 'Nama hanya boleh huruf, angka, dan spasi.'
			]);

			$this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
				'required' => 'Status wajib dipilih.',
				'in_list' => 'Status tidak valid.'
			]);

			if ($this->form_validation->run() == FALSE) {
				// Kirim kembali ke view dengan error validasi
				$data['status'] = $this->Status_model->select();
				$this->render_page('input_infografis', $data);
				// $this->session->set_flashdata('error', 'Terjadi kesalahan Gagal Simpan.');
				return;
			}

			// Upload file dengan validasi MIME manual
			$nama_file = null;
			if (!empty($_FILES['gambarinfografis']['name'])) {
				$tmpFile = $_FILES['gambarinfografis']['tmp_name'];
				$originalName = $_FILES['gambarinfografis']['name'];
				$fileError = $_FILES['gambarinfografis']['error'];

				if ($fileError !== 0) {
					$data['errormessage'] = ['error' => 'Terjadi kesalahan saat upload file.'];
					$data['status'] = $this->Status_model->select();
					// $this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file.');
					$this->render_page('input_infografis', $data);
					return;
				}

				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mimeType = finfo_file($finfo, $tmpFile);
				finfo_close($finfo);

				$allowedMimes = ['image/jpeg', 'image/png'];

				if (!in_array($mimeType, $allowedMimes)) {
					$data['errormessage'] = ['error' => "Jenis file tidak diizinkan. (MIME: $mimeType)"];
					$data['status'] = $this->Status_model->select();
					// $this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file.');
					$this->render_page('input_infografis', $data);
					return;
				}

				// Buat nama file unik
				$ext = pathinfo($originalName, PATHINFO_EXTENSION);
				$acak = rand(100000, 999999);
				$nama_file = 'gambarinfografis_' . time() . '_' . $acak . '.' . $ext;
				$destination = './img/bg-img/' . $nama_file;

				if (!move_uploaded_file($tmpFile, $destination)) {
					$data['errormessage'] = ['error' => 'Gagal menyimpan file.'];
					$data['status'] = $this->Status_model->select();
					$this->render_page('input_infografis', $data);
					return;
				}
			}

			// Simpan data ke database
			$data_simpan = [
				'nama' => $this->input->post('nama', TRUE),
				'url_infografis' => $nama_file,
				'id_status' => $this->input->post('status', TRUE)
			];

			$this->Infografis_model->simpan($data_simpan);
			$this->session->set_flashdata('success', 'Data telah disimpan.');
			redirect('Inputinfografis');
		}
	}
}
