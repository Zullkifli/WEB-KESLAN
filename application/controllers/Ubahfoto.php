<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubahfoto extends MY_Controller {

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
					'field'		=>	'namafoto',
					'label'		=>	'nama foto',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'editor',
					'label'		=>	'isi berita',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				)
			);
			
			$this->form_validation->set_rules($config);
		}
	}

	public function cari($id_foto) {
		$data['detailfoto'] = $this->Foto_model->select_filter_by_id_foto($id_foto);
		$data['status'] = $this->Status_model->select();
        $this->render_page('ubah_foto',$data);
	}

	public function ubah() {
		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			if($this->form_validation->run() != FALSE) {
				$id_foto = $this->input->post('idfoto');
				$array = array(
					'nama_foto'			=>	$this->input->post('namafoto'),
					'isi_foto'			=>	$this->input->post('editor'),
					'id_status'			=>	$this->input->post('status')
				);
				$this->Foto_model->update($id_foto, $array);
				$this->session->set_flashdata('pesan', 'Data telah disimpan');
				$data['detailfoto'] = $this->Foto_model->select_filter_by_id_foto($id_foto);
				$data['status'] = $this->Status_model->select();
				$this->render_page('ubah_foto',$data);
			} else {
				$id_foto = $this->input->post('idfoto');
				$data['detailfoto'] = $this->Foto_model->select_filter_by_id_foto($id_foto);
				$data['status'] = $this->Status_model->select();
				$this->render_page('ubah_foto',$data);
			}
		}
	}

}