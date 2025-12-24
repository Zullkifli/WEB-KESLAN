<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ubahartikel extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {
			$this->load->model('Artikel_model');
			$this->load->model('Satker_model');
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session');
			$this->load->library('form_validation');
			$this->load->library('html_purifier_lib');
			$config = array(
				array(
					'field'		=>	'judulartikel',
					'label'		=>	'judul artikel',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=> '%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'editor',
					'label'		=>	'isi artikel',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=> '%s tidak boleh kosong'
					)
				)
			);

			$this->form_validation->set_rules($config);
		}
	}

	public function cari($id_artikel)
	{
		// $data['detailartikel'] = $this->Artikel_model->select_filter_by_id_artikel($id_artikel);
		$data['detailartikel'] = $this->Artikel_model->select_filter_by_id_artikel_all($id_artikel);
		$data['satker'] = $this->Satker_model->select();
		$data['status'] = $this->Status_model->select();
		$this->render_page('ubah_artikel', $data);
		// print_r($data);
	}


	public function ubah($id_aksess)
    {
        if ($this->session->userdata('status') != "login") {
            redirect(base_url());
        }

        // Ambil ID artikel dari form
        $id_artikel = $this->input->post('idartikel');

        // Validasi form
        $this->form_validation->set_rules('judulartikel', 'Judul Artikel', 'required|min_length[5]|max_length[255]|alpha_numeric_spaces', [
            'required' => 'Judul Artikel wajib diisi.',
            'min_length' => 'Judul Artikel minimal %s karakter.',
            'max_length' => 'Judul Artikel maksimal %s karakter.',
            'alpha_numeric_spaces' => 'Judul Artikel hanya boleh huruf, angka, dan spasi.'
        ]);

        $this->form_validation->set_rules('editor', 'Isi Artikel', 'required', [
            'required' => 'Isi Artikel wajib diisi.'
        ]);

        $this->form_validation->set_rules('penulisartikel', 'Penulis Artikel', 'required|regex_match[/^[a-zA-Z0-9\s.,]+$/]', [
            'required' => 'Penulis Artikel wajib diisi.',
            'regex_match' => 'Penulis Artikel hanya boleh huruf, angka, spasi, koma, dan titik.'
        ]);

        $this->form_validation->set_rules('satker', 'Satuan Kerja', 'required|numeric', [
            'required' => 'Satuan Kerja wajib dipilih.',
            'numeric' => 'Satuan Kerja tidak valid.'
        ]);

        $this->form_validation->set_rules('status', 'Status', 'required|in_list[1,2,3]', [
            'required' => 'Status wajib dipilih.',
            'in_list' => 'Status tidak valid.'
        ]);

        // Jalankan validasi jika file kosong
        if (empty($_FILES['gambarartikel']['name'])) {

            if (!$this->form_validation->run()) {
                // Ambil semua error
                $judul_err   = form_error('judulartikel');
                $editor_err  = form_error('editor');
                $penulis_err = form_error('penulisartikel');

                $error_message = 'Gagal update artikel:<br>';
                if ($judul_err)   $error_message .= "- Judul: $judul_err<br>";
                // if ($editor_err)  $error_message .= "- Isi: $editor_err<br>";
                if ($penulis_err) $error_message .= "- Penulis: $penulis_err<br>";

                $this->session->set_flashdata('error', $error_message);
                redirect("ubahartikel/cari/$id_artikel");
                return;
            }

            // Sanitasi & purify
            $judul = strip_tags($this->input->post('judulartikel', TRUE));
            $isi   = $this->html_purifier_lib->purify($this->input->post('editor', FALSE));

            // Siapkan array untuk update
            $array = [
                'judul_artikel' => $judul,
                'isi_artikel'   => $isi,
                'penulis'       => $this->input->post('penulisartikel', TRUE)
            ];

            if ($id_aksess == 1) {
                $array['id_satker'] = $this->input->post('satker', TRUE);
                $array['id_status'] = $this->input->post('status', TRUE);
            }

            log_message('debug', 'Array update (tanpa gambar): ' . print_r($array, TRUE));
            $this->Artikel_model->update($id_artikel, $array);

            $this->session->set_flashdata('pesan', 'Data telah disimpan');
            redirect("ubahartikel/cari/$id_artikel");
            return;
        }

        // ELSE: proses upload
        $tmp = $_FILES['gambarartikel']['tmp_name'];
        $err = $_FILES['gambarartikel']['error'];
        log_message('debug', "Upload start, err code: $err");

        if ($err !== 0) {
            log_message('error', 'Upload error code: ' . $err);
            set_error_and_redirect("Upload error (Kode: $err)");
            return;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $tmp);
        finfo_close($finfo);
        $allowed = ['image/jpeg','image/png','image/gif'];
        log_message('debug', "File MIME: $mime");

        if (!in_array($mime, $allowed)) {
            log_message('error', "MIME tidak valid: $mime");
            set_error_and_redirect("File tidak diizinkan (MIME: $mime)");
            return;
        }

        list($w, $h) = getimagesize($tmp);
        $size = $_FILES['gambarartikel']['size'];
        log_message('debug', "Dimensi file: {$w}x{$h}, size: $size");

        if ($size > 1024*1024) {
            set_error_and_redirect('Ukuran file > 1MB');
            return;
        }
        if ($w != 1280 || $h != 720) {
            set_error_and_redirect("Dimensi gambar tidak sesuai: {$w}x{$h}px, harus 1280x720");
            return;
        }

        // Setting CI upload
        $ext = pathinfo($_FILES['gambarartikel']['name'], PATHINFO_EXTENSION);
        $namaunique = "gambarartikel_" . time() . "_" . rand(100000,999999) . ".$ext";
        $config = [
            'upload_path'   => './img/bg-img/',
            'allowed_types' => 'gif|jpg|png|jpeg',
            'file_name'     => $namaunique,
            'max_size'      => 1024,
            'max_width'     => 1280,
            'max_height'    => 720
        ];

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('gambarartikel')) {
            $err_msg = $this->upload->display_errors();
            log_message('error', 'Upload CI failed: ' . $err_msg);
            set_error_and_redirect($err_msg);
            return;
        }

        // Build array update
        $array = [
            'judul_artikel' => $this->input->post('judulartikel', TRUE),
            'isi_artikel'   => $this->input->post('editor'),
            'penulis'       => $this->input->post('penulisartikel', TRUE),
            'url_image'     => $namaunique
        ];
        if ($id_aksess == 1) {
            $array['id_satker'] = $this->input->post('satker', TRUE);
            $array['id_status'] = $this->input->post('status', TRUE);
        }

        log_message('debug', 'Array update (dengan gambar): ' . print_r($array, TRUE));

        // Hapus file lama jika ada
        $old = $this->input->post('urlimage');
        if ($old && file_exists("./img/bg-img/$old")) {
            unlink("./img/bg-img/$old");
            log_message('debug', "File lama dihapus: $old");
        }

        // Jalankan update
        $this->Artikel_model->update($id_artikel, $array);
        $this->session->set_flashdata('pesan', 'Data telah disimpan');
        redirect("ubahartikel/cari/$id_artikel");
    }

	public function title_check($str)
	{
		// Cek minimal karakter (opsional)
		if (strlen(trim($str)) < 5) {
			$this->form_validation->set_message('title_check', 'Judul Artikel minimal 5 karakter.');
			return FALSE;
		}

		// Cek karakter spesial
		if (!preg_match('/^[a-zA-Z0-9\s.,!?()-]+$/', $str)) {
			$this->form_validation->set_message('title_check', 'Judul Artikel tidak boleh mengandung karakter spesial.');
			return FALSE;
		}

		return TRUE;
	}
}
