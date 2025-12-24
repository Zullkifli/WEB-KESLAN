<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class L09in extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Login_model');
	}

	public function index() {
		$data = "";
		$this->session->unset_userdata('nama');
        $this->session->unset_userdata('status');
        $this->render_page('login',$data);
	}

	public function cek_login() {
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$where = array(
			'username' => $username,
			'password' => md5($password)
		);
		$cek = $this->Login_model->cek_login("admin",$where)->num_rows();
		if($cek > 0){
			$data_session = array(
				'nama' => $username,
				'status' => "login"
			);
			$this->session->set_userdata($data_session);
			redirect(base_url("Inputberita"));
		}else{
			$this->session->set_flashdata('pesan', 'unauthorized');
			redirect(base_url("L09in"));
		}
	}

	public function logout(){
		$this->session->unset_userdata('nama');
        $this->session->unset_userdata('status');
        redirect(base_url());
	}

}