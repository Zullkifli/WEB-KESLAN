<?php
defined('BASEPATH') or exit('No direct script access allowed');

class L09in extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Login_model');
	}

	public function index()
	{
		$data = "";
		$this->session->unset_userdata('nama');
		$this->session->unset_userdata('status');
		$this->render_page('login', $data);
	}

	public function cek_login()
	{
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$where = array(
			'username' => $username,
			'password' => md5($password)
		);
		$this->load->model('user_login');
		$cek = $this->Login_model->cek_login("admin", $where)->num_rows();
		if ($cek > 0) {
			$datauser = $this->user_login->user_login($username);
			$satker = $this->user_login->satker($datauser['id_satker']);
			$data_session = array(
				'id_user' => $datauser["id_user"],
				'username' => $username,
				'namalengkap' => $datauser['nm_lngkp'],
				'id_satker' => $datauser['id_satker'],
				'satker' => $satker['nama_satker'],
				'status' => "login"
			);
			$this->session->set_userdata($data_session);
			// echo $datauser['id_satker'];
			redirect(base_url("Inputberita"));
			// $this->render_page(base_url('Inputberita'), $data);
		} else {
			$this->session->set_flashdata('pesan', 'unauthorized');
			redirect(base_url("L09in"));
		}
	}

	public function logout()
	{
		$this->session->unset_userdata('nama');
		$this->session->unset_userdata('status');
		redirect(base_url());
	}

	public function register()
	{
		// echo "Hello";
		$this->load->database();
		$this->load->model('select_satker');
		$data['satker'] = $this->select_satker->select_satker();
		$this->render_page('register', $data);
		/*load Model*/
		$this->load->model('Crud_register');
		

		if ($this->input->post('register')) {
			$input['username'] = $this->input->post('emailAddress');
			// $input['password'] = md5($this->input->post('password'));
			$input['password'] = md5('faskes1234!');
			$input['nama_lengkap'] = $this->input->post('namalengkap');
			$input['email'] = $this->input->post('emailAddress');
			$input['nik'] = $this->input->post('nik');
			$input['no_telp'] = $this->input->post('telp');
			$input['id_satker'] = $this->input->post('satker');
			$input['id_akses'] = '2';

			if($input['id_satker'] == NULL){
				echo "
				<script type='text/javascript'>
					alert('Pilih Satker');
				</script>
				";
			}else {
				$response = $this->Crud_register->saverecords($input);
				if ($response == true) {
					// echo "Records Saved Successfully";
					echo "
					<script type='text/javascript'>
						alert('Your Registration was Successful');
						window.location = '../L09in';
					</script>
					";
				} else {
					// echo "Insert Error !";
					echo "
					<script type='text/javascript'>
						alert('Your Registration was Failed!');
						window.location = '/';
					</script>
					";
				}
			}
		}
	}

	// public function saveuser()
	// {
	// 	$data['username'] = $this->input->post('username');
	// 	echo $data['username'];
	// }
}
