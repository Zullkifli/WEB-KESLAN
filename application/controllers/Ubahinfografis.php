<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubahinfografis extends MY_Controller {

	public function __construct() {
		parent::__construct();
		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			$this->load->model('Infografis_model');	
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
			$this->load->library('html_purifier_lib');

			$config = array(
				array(
					'field'		=>	'nama',
					'label'		=>	'nama',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				)
			);
			
			$this->form_validation->set_rules($config);
		}
	}

	public function cari($id_infografis) {
		$data['detailinfografis'] = $this->bersihkan_infografis($this->Infografis_model->select_filter_by_id_infografis($id_infografis));
		$data['status'] = $this->Status_model->select();
        $this->render_page('ubah_infografis',$data);
	}

	private function set_error_and_redirect($message) {
		$this->session->set_flashdata('errormessage', $message);
		$id_infografis = $this->input->post('idinfografis');
		redirect('ubahinfografis/cari/' . $id_infografis);
	}

	public function ubah() {
		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			if (empty($_FILES['gambarinfografis']['name'])) {
				$id_infografis = $this->input->post('idinfografis');
				$array = array(
					'nama'			=>	$this->input->post('nama'),
					'id_status'		=>	$this->input->post('status')
				);
				$this->Infografis_model->update($id_infografis, $array);
				$this->session->set_flashdata('pesan', 'Data telah disimpan');
				$redirect = 'ubahinfografis/cari/'.$id_infografis;
				redirect($redirect);
			}else{
				$id_infografis = $this->input->post('idinfografis');
	
				$acak = rand(000000, 999999);
	
				$namaFileAsli = $_FILES['gambarinfografis']['name'];
				// Gunakan pathinfo untuk ambil ekstensi file
				$ext = pathinfo($namaFileAsli, PATHINFO_EXTENSION);

				// Sanitasi nama file agar tidak aneh-aneh
				$ext = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $ext));

				// Buat nama file unik
				$namaunique = 'gambarinfografis_' . time() . '_' . $acak . '.' . $ext;		
	
				$config['upload_path']          = './img/bg-img/';
				$config['allowed_types']        = 'gif|jpg|png|jpeg';
				$config['file_name']	 		= $namaunique;
				$config['max_size']             = 1024;
				$config['min_width']            = 1279;
				$config['min_height']           = 719;
				$config['max_width']            = 1280;
				$config['max_height']           = 720;
		 
				$this->load->library('upload', $config);
				
				$tmp = $_FILES['gambarinfografis']['tmp_name'];
				$err = $_FILES['gambarinfografis']['error'];
				log_message('debug', "Upload start, err code: $err");

				if ($err !== 0) {
					log_message('error', 'Upload error code: ' . $err);
					$this->set_error_and_redirect("Upload error (Kode: $err)");
					return;
				}

				$finfo = finfo_open(FILEINFO_MIME_TYPE);
				$mime = finfo_file($finfo, $tmp);
				finfo_close($finfo);
				$allowed = ['image/jpeg','image/png','image/gif'];
				log_message('debug', "File MIME: $mime");

				if (!in_array($mime, $allowed)) {
					log_message('error', "MIME tidak valid: $mime");
					$this->set_error_and_redirect("File tidak diizinkan (MIME: $mime)");
					return;
				}

				list($w, $h) = getimagesize($tmp);
				$size = $_FILES['gambarinfografis']['size'];
				log_message('debug', "Dimensi file: {$w}x{$h}, size: $size");

				if ($size > 1024*1024) {
					$this->set_error_and_redirect('Ukuran file > 1MB');
					return;
				}
				if ($w != 1280 || $h != 720) {
					$this->set_error_and_redirect("Dimensi gambar tidak sesuai: {$w}x{$h}px, harus 1280x720");
					return;
				}

				if ($this->upload->do_upload('gambarinfografis')){
					$id_infografis = $this->input->post('idinfografis');
					$array = array(
						'nama'				=>	$this->input->post('nama'),
						'url_infografis'	=>	$namaunique,
						'id_status'			=>	$this->input->post('status')
					);
					$url_infografis = $this->input->post('urlinfografis');
					$this->Infografis_model->update($id_infografis, $array);
					unlink('img/bg-img/'.$url_infografis);
					$this->session->set_flashdata('pesan', 'Data telah disimpan');
					$data['detailinfografis'] = $this->Infografis_model->select_filter_by_id_infografis($id_infografis);
					$data['status'] = $this->Status_model->select();
					$this->render_page('ubah_infografis',$data);
				}else{
					$data['errormessage'] = array('error' => $this->upload->display_errors());
					$id_infografis = $this->input->post('idinfografis');
					$data['detailinfografis'] = $this->Infografis_model->select_filter_by_id_infografis($id_infografis);
					$data['status'] = $this->Status_model->select();
					$this->render_page('ubah_infografis',$data);
				}
			}
		}
	}

	 private function bersihkan_infografis($infografis_array) {
        $infografis_bersih = [];

        foreach ($infografis_array as $a) {
            // $a['nama'] = htmlspecialchars($a['nama'], ENT_QUOTES, 'UTF-8');
            $infografis_bersih[] = $a;
        }

        return $infografis_bersih;
    }

}