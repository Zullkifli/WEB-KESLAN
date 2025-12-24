<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inputurlfoto extends MY_Controller {

	public function __construct() {
		parent::__construct();

		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			$this->load->model('Foto_model');
			$this->load->model('Status_model');
			$this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
			
			$config = array(
				array(
					'field'		=>	'idfoto',
					'label'		=>	'id foto',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				)
			);

			if (empty($_FILES['gambarfoto']['name'])) {
				$config = array(
					array(
						'field'		=>	'gambarfoto',
							'label'		=>	'gambar foto',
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

	public function cari($id_foto) {
		$data['detailfoto'] = $this->Foto_model->select_filter_by_id_foto($id_foto);
        $this->render_page('input_urlfoto',$data);
	}

	public function simpan() {
		// echo 'test';
		// exit; 
		
		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			if($this->form_validation->run() != FALSE) {
				$acak = rand(000000, 999999);
	
				$namaFileAsli = $_FILES['gambarfoto']['name'];
				$namaFile= time().'_'.$_FILES['gambarfoto']['name'];
				// $ext = end((explode(".",$namaFile)));
				$ext = pathinfo($namaFile, PATHINFO_EXTENSION);
				$namaunique = 'gambarfoto'.'_'.time().'_'.$acak.'.'.$ext;

	
				$config['upload_path']          = './img/bg-img/';
				$config['allowed_types']        = 'gif|jpg|png|jpeg';
				$config['file_name']	 		= $namaunique;
				$config['max_size']             = 1024;
				$config['min_width']            = 1279;
				$config['min_height']           = 719;
				$config['max_width']            = 1280;
				$config['max_height']           = 720;
		 
				$this->load->library('upload', $config);
	
				if ($this->upload->do_upload('gambarfoto')){
					$id_foto = $this->input->post('idfoto');
					$array = array(
						'id_foto'			=>	$this->input->post('idfoto'),
						'url_image'			=>	$namaunique
					);
					$this->Foto_model->simpanurlfoto($array);
					$this->session->set_flashdata('pesan', 'Data telah disimpan');
					$id_foto = $this->input->post('idfoto');
					$data['detailfoto'] = $this->Foto_model->select_filter_by_id_foto($id_foto);
					$this->render_page('input_urlfoto',$data);
				}else{
					$data['errormessage'] = array('error' => $this->upload->display_errors());
					$id_foto = $this->input->post('idfoto');
					$data['detailfoto'] = $this->Foto_model->select_filter_by_id_foto($id_foto);
					$this->render_page('input_urlfoto',$data);
				}
			}else{
				$id_foto = $this->input->post('idfoto');
				$data['detailfoto'] = $this->Foto_model->select_filter_by_id_foto($id_foto);
				$this->render_page('input_urlfoto',$data);
			}
		}
	}
}