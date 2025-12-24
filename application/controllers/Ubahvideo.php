<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubahvideo extends MY_Controller {

	public function __construct() {
		parent::__construct();
		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			$this->load->model('Video_model');
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
			$config = array(
				array(
					'field'		=>	'judulvideo',
					'label'		=>	'judul video',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'editor',
					'label'		=>	'isi video',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'urlyoutube',
					'label'		=>	'url youtube',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				)
			);
			
			if (empty($_FILES['gambarvideo']['name'])) {
				array_push($config, array(
						'field'		=>	'gambarvideo',
						'label'		=>	'gambar video',
						'rules'		=>	'required',
						'errors'	=>	array(
							'required'	=>'%s tidak boleh kosong'
						)
					)
				);
			}
			
			$this->form_validation->set_rules($config);
		}
	}

	public function cari($id_video) {
		$data['detailvideo'] = $this->Video_model->select_filter_by_id_video($id_video);
		$data['status'] = $this->Status_model->select();
        $this->render_page('ubah_video',$data);
	}

	public function ubah()
	{
		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {
			$this->load->library('form_validation');

			// Judul Berita: wajib, huruf/angka/spasi/simbol ringan
			$this->form_validation->set_rules('judulberita', 'Judul Berita', 'required|regex_match[/^[a-zA-Z0-9\s.,\-\/()]+$/]', [
				'required' => 'Judul Video wajib diisi.',
				'regex_match' => 'Judul Video hanya boleh berisi huruf, angka, dan simbol umum.'
			]);

			// Editor: wajib diisi (boleh karakter bebas karena isi berita bisa format bebas/HTML)
			$this->form_validation->set_rules('editor', 'Isi Berita', 'required', [
				'required' => 'Isi Video tidak boleh kosong.'
			]);

			// URL YouTube: opsional tapi jika diisi harus URL valid
			$this->form_validation->set_rules('urlyoutube', 'URL YouTube', 'callback_valid_youtube_url', [
				'valid_url' => 'URL YouTube tidak valid.'
			]);

			// Status: wajib dan hanya 1, 2, atau 3 (misalnya aktif/nonaktif/draft)
			$this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
				'required' => 'Status wajib dipilih.',
				'in_list' => 'Status tidak valid.'
			]);
			$id_video = $this->input->post('idvideo');

			if ($this->form_validation->run() === FALSE) {
				$this->session->set_flashdata('error', validation_errors());
				redirect('ubahvideo/cari/' . $id_video); // ganti dengan nama controller kamu
				return;
			}


			$nama_file = null;
			if (!empty($_FILES['gambarberita']['name'])) {
				$tmpFile = $_FILES['gambarberita']['tmp_name'];
				$originalName = $_FILES['gambarberita']['name'];
				$fileError = $_FILES['gambarberita']['error'];

				if ($fileError !== 0) {
					// $data['errormessage'] = ['error' => 'Terjadi kesalahan saat upload file.'];
					// $data['status'] = $this->Status_model->select();
					$this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file.');
					// $this->render_page('input_infografis', $data);
					redirect('ubahvideo/cari/' . $id_video); // ganti dengan nama controller kamu
					return;
				}

				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mimeType = finfo_file($finfo, $tmpFile);
				finfo_close($finfo);

				$allowedMimes = ['image/jpeg', 'image/png'];

				if (!in_array($mimeType, $allowedMimes)) {
					// $data['errormessage'] = ['error' => "Jenis file tidak diizinkan. (MIME: $mimeType)"];
					// $data['status'] = $this->Status_model->select();
					$this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file.');
					// $this->render_page('input_infografis', $data);
					redirect('ubahvideo/cari/' . $id_video); // ganti dengan nama controller kamu
					return;
				}

				// Buat nama file unik
				$ext = pathinfo($originalName, PATHINFO_EXTENSION);
				$acak = rand(100000, 999999);
				$nama_file = 'gambarberita_' . time() . '_' . $acak . '.' . $ext;
				$destination = './img/bg-img/' . $nama_file;

				if (!move_uploaded_file($tmpFile, $destination)) {
					// $data['errormessage'] = ['error' => 'Gagal menyimpan file.'];
					// $data['status'] = $this->Status_model->select();
					// $this->render_page('input_infografis', $data);
					$this->session->set_flashdata('error', 'Terjadi kesalahan saat upload file.');
					redirect('ubahvideo/cari/' . $id_video); // ganti dengan nama controller kamu
					return;
				}
			}

			$this->load->helper('date');
			date_default_timezone_set("Asia/Jakarta");
			$now = mdate('%Y-%m-%d %H:%i:%s', now());
			
			$array = array(
				'nama_video'		=>	$this->input->post('judulberita', TRUE),
				'isi_video'			=>	$this->html_purifier_lib->purify($this->input->post('editor', TRUE)),
				'url_image'			=>	$nama_file,
				'url_video'			=>	$this->input->post('urlyoutube',  TRUE),
				'tanggal_posting'	=>	$now,
				'id_status'			=>	$this->input->post('status',  TRUE)
			);
			$this->Video_model->update($id_video, $array);
			$this->session->set_flashdata('success', 'Sukses menyimpan data.');
			redirect('ubahvideo/cari/' . $id_video); // ganti dengan nama controller kamu

			// if ($this->form_validation->run() != FALSE) {
			// 	$acak = rand(000000, 999999);

			// 	$namaFileAsli = $_FILES['gambarberita']['name'];
			// 	$namaFile = time() . '_' . $_FILES['gambarberita']['name'];
			// 	$ext = end((explode(".", $namaFile)));
			// 	$namaunique = 'gambarberita' . '_' . time() . '_' . $acak . '.' . $ext;

			// 	$config['upload_path']          = './img/bg-img/';
			// 	$config['allowed_types']        = 'gif|jpg|png|jpeg';
			// 	$config['file_name']	 		= $namaunique;
			// 	$config['max_size']             = 1024;
			// 	$config['min_width']            = 1279;
			// 	$config['min_height']           = 719;
			// 	$config['max_width']            = 1280;
			// 	$config['max_height']           = 720;

			// 	$this->load->library('upload', $config);

			// 	if ($this->upload->do_upload('gambarberita')) {
			// 	} else {
			// 		$data['errormessage'] = array('error' => $this->upload->display_errors());
			// 		$data['status'] = $this->Status_model->select();
			// 		$this->render_page('input_video', $data);
			// 	}
			// } else {
			// 	$data['status'] = $this->Status_model->select();
			// 	$this->render_page('input_video', $data);
			// }
		}
	}

	public function valid_youtube_url($url)
	{
		if (empty($url)) return TRUE; // biarkan kosong jika optional

		// Validasi pola YouTube
		$pattern = '/^(https?\:\/\/)?(www\.youtube\.com|youtu\.?be)\/.+$/';

		if (preg_match($pattern, $url)) {
			return TRUE;
		}

		$this->form_validation->set_message('valid_youtube_url', 'URL YouTube tidak valid. Harus URL dari youtube.com atau youtu.be');
		return FALSE;
	}

}