<?php
defined('BASEPATH') or exit('No direct script access allowed');

class U7b149t extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('form');
		$this->load->library(['form_validation','session']);
        $this->load->helper(['security','form','url']);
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
    // Load form validation library
    $this->load->library('form_validation');

    // Set validation rules
    $this->form_validation->set_rules('username', 'Username', 'required');
    $this->form_validation->set_rules('password', 'Password', 'required');

    // Run validation
    if ($this->form_validation->run() == FALSE) {
        // Validation failed, load the login view with errors
        $this->session->set_flashdata('pesan', validation_errors());
        redirect(base_url("U7b149t"));
    } else {
        // Validation passed, proceed with login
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
                'namalengkap' => $datauser['nama_lengkap'],
                'id_akses' => $datauser['id_akses'],
                'id_satker' => $datauser['id_satker'],
                'satker' => $satker['nama_satker'],
                'status' => "login"
            );
            $this->session->set_userdata($data_session);
            if ($datauser['id_akses'] == 1) {
                redirect(base_url("Inputberita"));
            } else {
                redirect(base_url("listartikel"));
            }
        } else {
            $this->session->set_flashdata('pesan', 'Unauthorized access');
            redirect(base_url("U7b149t"));
        }
    }
}


    public function no_special_chars($str) {
        if (preg_match('/[^a-zA-Z0-9]/', $str)) {
            $this->form_validation->set_message(
                'no_special_chars',
                'Username hanya boleh huruf dan angka.'
            );
            return FALSE;
        }
        return TRUE;
    }


	public function logout()
	{
		$this->session->unset_userdata('nama');
		$this->session->unset_userdata('status');
		redirect(base_url());
	}

	public function ubah_password()
	{
		$this->load->database();
		$data = array();
		$this->render_page('ubah_password', $data);
		/*load Model*/
		$this->load->model('Crud_register');

		if ($this->input->post('ubah_password')) {
			$id_user = $this->session->userdata('id_user');
			$oldPw = $this->Crud_register->getOldPassword($id_user);
			$newPw = md5($this->input->post('new'));

			if ($oldPw[0]->password != md5($this->input->post('old'))) {
				echo "
				<script type='text/javascript'>
					alert('Password Lama yang Anda masukkan salah');
				</script>
				";
			} else {
				if ($this->input->post('new') == $this->input->post('old')) {
					echo "
					<script type='text/javascript'>
						alert('Password Baru tidak boleh sama dengan Password Lama');
					</script>
					";
				} else {
					if ($this->input->post('new') != $this->input->post('konfirm')) {
						echo "
						<script type='text/javascript'>
							alert('Password Baru harus sama dengan Konfirmasi Password Baru');
						</script>
						";
					} else {
						$response = $this->Crud_register->changePassword($newPw, $id_user);
						if ($response == true) {
							// echo "Records Saved Successfully";
							echo "
							<script type='text/javascript'>
								alert('Password berhasil diganti menjadi: " . $this->input->post('new') . "');
								window.location = '../inputartikel';
							</script>
							";
						} else {
							// echo "Insert Error !";
							echo "
							<script type='text/javascript'>
								alert('Password Gagal Diganti.');
								window.location = '../L09in/ubah_password';
							</script>
							";
						}
					}
				}
			}
		}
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

			if ($input['id_satker'] == NULL) {
				echo "
				<script type='text/javascript'>
					alert('Pilih Satker');
				</script>
				";
			} else {
				$response = $this->Crud_register->saverecords($input);
				if ($response == true) {
					// echo "Records Saved Successfully";
					echo "
					<script type='text/javascript'>
						alert('Your Registration was Successful');
						window.location = '../L09in/register';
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
