<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputunduhan extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {
			$this->load->model('Unduhan_model');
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
		$this->render_page('input_unduhan', $data);
	}

	public function simpan()
	{
		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {

			$this->load->library('form_validation');

			$this->form_validation->set_rules('judulberita', 'Judul Berita', 'required|regex_match[/^[a-zA-Z0-9\s.,\-\/()]+$/]', [
				'required' => 'Nama Unduhan wajib diisi.',
				'regex_match' => 'Nama Unduhan hanya boleh huruf, angka, dan simbol umum.'
			]);

			// Editor (isi berita): wajib (jika kosong diabaikan XSS-nya, tapi minimal isi)
			$this->form_validation->set_rules('editor', 'Isi Berita', 'required', [
				'required' => 'Ringkasan Unduhan tidak boleh kosong.'
			]);

			// Status: hanya boleh 1, 2, atau 3 (misalnya: aktif / nonaktif / draft)
			$this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
				'required' => 'Status wajib dipilih.',
				'in_list' => 'Status tidak valid.'
			]);

			if ($this->form_validation->run() === FALSE) {
				$this->session->set_flashdata('error', validation_errors());
				redirect('Inputunduhan');
				return;
			}
			$nama_file_gambar = null;
			if (!empty($_FILES['gambarberita']['name'])) {
				$tmpFile = $_FILES['gambarberita']['tmp_name'];
				$originalName = $_FILES['gambarberita']['name'];
				$fileError = $_FILES['gambarberita']['error'];

				if ($fileError !== 0) {
					$this->session->set_flashdata('error', 'Terjadi Kesalahan di file gambar');
					redirect('Inputunduhan');
					return;
				}

				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mimeType = finfo_file($finfo, $tmpFile);
				finfo_close($finfo);

				$allowedMimes = ['image/jpeg', 'image/png'];

				if (!in_array($mimeType, $allowedMimes)) {
					$this->session->set_flashdata('error', 'Jenis File tidak di izinkan pada upload gambar');
					redirect('Inputunduhan');
					return;
				}

				// Buat nama file unik
				$ext = pathinfo($originalName, PATHINFO_EXTENSION);
				$acak = rand(100000, 999999);
				$nama_file_gambar = 'gambarberita' . time() . '_' . $acak . '.' . $ext;
				$destination = './img/bg-img/' . $nama_file_gambar;

				if (!move_uploaded_file($tmpFile, $destination)) {
					$data['errormessage'] = ['error' => 'Gagal menyimpan file.'];
					$data['status'] = $this->Status_model->select();
					$this->render_page('input_infografis', $data);
					return;
				}
			}


			// Upload file dengan validasi MIME dan signature file PDF
			$nama_file = null;
			if (!empty($_FILES['fileunduhan']['name'])) {
				$tmpFile = $_FILES['fileunduhan']['tmp_name'];
				$originalName = $_FILES['fileunduhan']['name'];
				$fileError = $_FILES['fileunduhan']['error'];

				if ($fileError !== 0) {
					$this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file.');
					redirect('Inputunduhan');
					return;
				}

				// Validasi MIME type
				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mimeType = finfo_file($finfo, $tmpFile);
				finfo_close($finfo);

				if ($mimeType !== 'application/pdf') {
					$this->session->set_flashdata('error', "Jenis file tidak diizinkan. (MIME: $mimeType)");
					redirect('Inputunduhan');
					return;
				}

				// Cek ekstensi file (case insensitive)
				$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
				if ($ext !== 'pdf') {
					$this->session->set_flashdata('error', 'File harus berformat PDF.');
					redirect('Inputunduhan');
					return;
				}

				// Cek header file (harus mulai dengan %PDF-)
				$fp = fopen($tmpFile, 'rb');
				$header = fread($fp, 5);
				fclose($fp);
				if ($header !== '%PDF-') {
					$this->session->set_flashdata('error', 'File bukan PDF yang valid.');
					redirect('Inputunduhan');
					return;
				}

				// Scan isi file, pastikan tidak ada tag PHP
				$content = file_get_contents($tmpFile);
				if (preg_match('/<\?(php|=)/i', $content)) {
					$this->session->set_flashdata('error', 'File bukan PDF yang valid.');
					redirect('Inputunduhan');
					return;
				}

				// Jika lolos semua, simpan file dengan nama unik
				$acak = rand(100000, 999999);
				$nama_file = 'fileunduhan' . time() . '_' . $acak . '.pdf';
				$destination = './unduhan/' . $nama_file;

				if (!move_uploaded_file($tmpFile, $destination)) {
					$this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file.');
					redirect('Inputunduhan');
					return;
				}
			}

			$this->load->helper('date');
			date_default_timezone_set("Asia/Jakarta");
			$now = mdate('%Y-%m-%d %H:%i:%s', now());
			$array = array(
				'nama_unduhan'		=>	$this->input->post('judulberita', TRUE),
				'isi_unduhan'		=>	$this->html_purifier_lib->purify($this->input->post('editor', TRUE)),
				'url_image'			=>	$nama_file_gambar,
				'url_unduhan'		=>	$nama_file,
				'tanggal_posting'	=>	$now,
				'id_status'			=>	$this->input->post('status', TRUE)
			);
			$this->Unduhan_model->simpan($array);
			$this->session->set_flashdata('success', 'Data Berhasil di simpan');
			redirect('Inputunduhan');


			// if ($this->form_validation->run() != FALSE) {
			// 	$acak = rand(000000, 999999);

			// 	$namaFileAsli = $_FILES['gambarberita']['name'];
			// 	$namaFile = time() . '_' . $_FILES['gambarberita']['name'];
			// 	$ext = end((explode(".", $namaFile)));
			// 	$namaunique = 'gambarberita' . '_' . time() . '_' . $acak . '.' . $ext;

			// 	$config = array();
			// 	$config['upload_path']          = './img/bg-img/';
			// 	$config['allowed_types']        = 'gif|jpg|png|jpeg';
			// 	$config['file_name']	 		= $namaunique;
			// 	$config['max_size']             = 3072;
			// 	$config['min_width']            = 1279;
			// 	$config['min_height']           = 719;
			// 	$config['max_width']            = 1280;
			// 	$config['max_height']           = 720;

			// 	$this->load->library('upload', $config, 'upload1');
			// 	$this->upload1->initialize($config);
			// 	$uploadgambar = $this->upload1->do_upload('gambarberita');


			// 	$acakfileunduhan = rand(000000, 999999);
			// 	$namaFileAsliUnduhan = $_FILES['fileunduhan']['name'];
			// 	$namaFileUnduhan = time() . '_' . $_FILES['fileunduhan']['name'];
			// 	$extfileunduhan = end((explode(".", $namaFileUnduhan)));
			// 	$namauniquefileunduhan = 'fileunduhan' . '_' . time() . '_' . $acakfileunduhan . '.' . $extfileunduhan;

			// 	$config = array();
			// 	$config['upload_path']          = './unduhan';
			// 	$config['max_size']             = 3072;
			// 	$config['allowed_types']        = 'pdf|rar|apk';
			// 	$config['file_name']	 		= $namauniquefileunduhan;

			// 	$this->load->library('upload', $config, 'upload2');
			// 	$this->upload2->initialize($config);
			// 	$uploadpdf = $this->upload2->do_upload('fileunduhan');

			// 	if ($uploadgambar && $uploadpdf) {
			// 	}
			// } else {
			// 	$data['status'] = $this->Status_model->select();
			// 	$this->render_page('input_unduhan', $data);
			// }
		}
	}
}
