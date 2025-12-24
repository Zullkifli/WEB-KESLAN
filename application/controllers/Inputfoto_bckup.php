<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Inputfoto extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();

		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {
			$this->load->model('Foto_model');
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session');
			$this->load->library('form_validation');
			$config = array(
				array(
					'field'		=>	'namafoto',
					'label'		=>	'nama foto',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=> '%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'editor',
					'label'		=>	'isi foto',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=> '%s tidak boleh kosong'
					)
				)
			);

			$this->form_validation->set_rules($config);
		}
	}

	public function index()
	{
		$data['status'] = $this->Status_model->select();
		$this->render_page('input_foto', $data);
		// $this->session->set_flashdata('pesan', 'Menu Input Foto Saat ini Tidak bisa di Akses');
		// redirect('Inputberita');
	}

	public function simpan()
	{
		if ($this->session->userdata('status') != "login") {
			redirect(base_url());
		} else {
			$post = $this->input->post();
			print_r($post);
			if($this->form_validation->run() != FALSE) {
				$this->load->helper('date');
				date_default_timezone_set("Asia/Jakarta");
				$now = mdate('%Y-%m-%d %H:%i:%s', now());

				$array = array(
					'nama_foto'			=>	$this->input->post('namafoto'),
					'isi_foto'			=>	$this->input->post('editor'),
					'tanggal_posting'	=>	$now,
					'id_status'			=>	$this->input->post('status')
				);
				$this->Foto_model->simpan($array);
				$this->session->set_flashdata('pesan', 'Data telah disimpan');
				redirect('Inputfoto');

				$acak = rand(000000, 999999);

			    $namaFileAsli = $_FILES['gambarfoto']['name'];
			    $namaFile= time().'_'.$_FILES['gambarfoto']['name'];
			    $ext = end((explode(".",$namaFile)));
			    $namaunique = 'gambarfoto'.'_'.time().'_'.$acak.'.'.$ext;			

				$config['upload_path']          = './img/bg-img/';
				$config['allowed_types']        = 'gif|jpg|png|jpeg';
				$config['file_name']	 		= $namaunique;
				$config['max_size']             = 1024;
				$config['min_width']            = 559;
				$config['min_height']           = 559;
				$config['max_width']            = 600;
				$config['max_height']           = 600;

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('gambarfoto')){
					$now = date('Y-m-d H:i:s');
					$array = array(
						'nama_foto'			=>	$this->input->post('namafoto'),
						'isi_foto'			=>	$this->input->post('editor'),
						'url_image'			=>	$namaunique,
						'tanggal_posting'	=>	$now,
						'id_status'			=>	$this->input->post('status')
					);
					$this->Foto_model->simpan($array);
					$this->session->set_flashdata('pesan', 'Data telah disimpan');
					redirect('Inputfoto');
				}else{
					$data['errormessage'] = array('error' => $this->upload->display_errors());
					$data['status'] = $this->Status_model->select();
					$this->render_page('input_foto', $data);
				}
			}else{
				$data['status'] = $this->Status_model->select();
				$this->render_page('input_foto',$data);
			}
		}
	}
}
