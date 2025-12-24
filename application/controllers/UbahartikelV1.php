<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubahartikel extends MY_Controller {

	public function __construct() {
		parent::__construct();
		if($this->session->userdata('status') != "login"){
			redirect(base_url("L09in"));
		}else{
			$this->load->model('Artikel_model');	
			$this->load->model('Satker_model');
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
			$config = array(
				array(
					'field'		=>	'judulartikel',
					'label'		=>	'judul artikel',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'editor',
					'label'		=>	'isi artikel',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				)
			);
			
			$this->form_validation->set_rules($config);
		}
	}

	public function cari($id_artikel) {
		$data['detailartikel'] = $this->Artikel_model->select_filter_by_id_artikel($id_artikel);
		$data['satker'] = $this->Satker_model->select();
		$data['status'] = $this->Status_model->select();
        $this->render_page('ubah_artikel',$data);
	}

	public function ubah() {
		if (empty($_FILES['gambarartikel']['name'])) {
			$id_artikel = $this->input->post('idartikel');
			$array = array(
				'judul_artikel'	=>	$this->input->post('judulartikel'),
				'isi_artikel'	=>	$this->input->post('editor'),
				'penulis'		=>	$this->input->post('penulisartikel'),
				'id_satker'		=>	$this->input->post('satker'),
				'id_status'		=>	$this->input->post('status')
			);
			$this->Artikel_model->update($id_artikel, $array);
			$this->session->set_flashdata('pesan', 'Data telah disimpan');
			$redirect = 'ubahartikel/cari/'.$id_artikel;
			redirect($redirect);
		}else{
			$id_artikel = $this->input->post('idartikel');

			$acak = rand(000000, 999999);

	        $namaFileAsli = $_FILES['gambarartikel']['name'];
	        $namaFile= time().'_'.$_FILES['gambarartikel']['name'];
	        $ext = end((explode(".",$namaFile)));
	        $namaunique = 'gambarartikel'.'_'.time().'_'.$acak.'.'.$ext;			

			$config['upload_path']          = './img/bg-img/';
			$config['allowed_types']        = 'gif|jpg|png|jpeg';
			$config['file_name']	 		= $namaunique;
			$config['max_size']             = 1024;
			$config['min_width']            = 1279;
			$config['min_height']           = 719;
			$config['max_width']            = 1280;
			$config['max_height']           = 720;
	 
			$this->load->library('upload', $config);

			if ($this->upload->do_upload('gambarartikel')){
				$id_artikel = $this->input->post('idartikel');
				$array = array(
					'judul_artikel'	=>	$this->input->post('judulartikel'),
					'isi_artikel'	=>	$this->input->post('editor'),
					'penulis'		=>	$this->input->post('penulisartikel'),
					'id_satker'		=>	$this->input->post('satker'),
					'url_image'		=>	$namaunique,
					'id_status'		=>	$this->input->post('status')
				);
				$url_image = $this->input->post('urlimage');
				$this->Artikel_model->update($id_artikel, $array);
				unlink('img/bg-img/'.$url_image);
				$this->session->set_flashdata('pesan', 'Data telah disimpan');
				$data['detailartikel'] = $this->Artikel_model->select_filter_by_id_artikel($id_artikel);
				$data['status'] = $this->Status_model->select();
		        $this->render_page('ubah_artikel',$data);
			}else{
				$data['errormessage'] = array('error' => $this->upload->display_errors());
				$id_artikel = $this->input->post('idartikel');
				$data['detailartikel'] = $this->Artikel_model->select_filter_by_id_artikel($id_artikel);
				$data['status'] = $this->Status_model->select();
		        $this->render_page('ubah_artikel',$data);
			}
		}
	}

}