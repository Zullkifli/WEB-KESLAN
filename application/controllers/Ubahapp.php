<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubahapp extends MY_Controller {

	public function __construct() {
		parent::__construct();
		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			$this->load->model('App_model');
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
			$config = array(
				array(
					'field'		=>	'namasingkatapp',
					'label'		=>	'nama singkat app',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				),
				array(
					'field'		=>	'urlapp',
					'label'		=>	'url app',
					'rules'		=>	'required',
					'errors'	=>	array(
						'required'	=>'%s tidak boleh kosong'
					)
				)
			);
			
			if (empty($_FILES['gambarapp']['name'])) {
				array_push($config, array(
						'field'		=>	'gambarapp',
						'label'		=>	'gambar app',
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

	public function cari($id_app) {
		$data['detailapp'] = $this->App_model->select_filter_by_id_app($id_app);
		$data['status'] = $this->Status_model->select();
        $this->render_page('ubah_app',$data);
	}

	// public function ubah() {
	// 	if($this->session->userdata('status') != "login"){
	// 		redirect(base_url());
	// 	}else{
	// 		if (empty($_FILES['gambarapp']['name'])) {
	// 			$id_app = $this->input->post('idapp');
	// 			$array = array(
	// 				'nama_singkat_app'	=>	$this->input->post('namasingkatapp'),
	// 				'url_app'			=>	$this->input->post('urlapp'),
	// 				'id_status'			=>	$this->input->post('status')
	// 			);
	// 			$this->App_model->update($id_app, $array);
	// 			$this->session->set_flashdata('pesan', 'Data telah disimpan');
	// 			$redirect = 'ubahapp/cari/'.$id_app;
	// 			redirect($redirect);
	// 		}else{
	// 			$acak = rand(000000, 999999);
	
	// 			$namaFileAsli = $_FILES['gambarapp']['name'];
	// 			$namaFile= time().'_'.$_FILES['gambarapp']['name'];
	// 			$ext = end((explode(".",$namaFile)));
	// 			$namaunique = 'gambarapp'.'_'.time().'_'.$acak.'.'.$ext;			
	
	// 			$config['upload_path']          = './img/bg-img/';
	// 			$config['allowed_types']        = 'gif|jpg|png|jpeg';
	// 			$config['file_name']	 		= $namaunique;
	// 			$config['max_size']             = 1024;
	// 			$config['min_width']            = 499;
	// 			$config['min_height']           = 499;
	// 			$config['max_width']            = 500;
	// 			$config['max_height']           = 500;
		 
	// 			$this->load->library('upload', $config);
	
	// 			if ($this->upload->do_upload('gambarapp')){
	// 				$id_app = $this->input->post('idapp');
	// 				$array = array(
	// 					'nama_singkat_app'	=>	$this->input->post('namasingkatapp'),
	// 					'url_app'			=>	$this->input->post('urlapp'),
	// 					'url_image'			=>	$namaunique,
	// 					'id_status'			=>	$this->input->post('status')
	// 				);
	// 				$url_image = $this->input->post('urlimage');
	// 				$this->App_model->update($id_app, $array);
	// 				unlink('img/bg-img/'.$url_image);
	// 				$this->session->set_flashdata('pesan', 'Data telah disimpan');
	// 				redirect('Inputapp');
	// 			}else{
	// 				$data['errormessage'] = array('error' => $this->upload->display_errors());
	// 				$data['status'] = $this->Status_model->select();
	// 				$this->render_page('input_app', $data);
	// 			}
	// 		}
	// 	}
	// }

	public function ubah() {
    if ($this->session->userdata('status') != "login") {
        redirect(base_url());
    }

    // Load form validation library
    $this->load->library('form_validation');
    
    // Set validation rules
    $this->form_validation->set_rules('namasingkatapp', 'Nama App', 'required|max_length[100]|callback_validate_special_chars');
    $this->form_validation->set_rules('urlapp', 'URL App', 'required|valid_url|callback_validate_url_chars');
    $this->form_validation->set_rules('idapp', 'ID App', 'required|integer');
    $this->form_validation->set_rules('status', 'Status', 'required|integer');
    
    // Custom error messages
    $this->form_validation->set_message('validate_special_chars', '{field} mengandung karakter khusus yang tidak diperbolehkan');
    $this->form_validation->set_message('validate_url_chars', '{field} mengandung karakter khusus yang tidak diperbolehkan');

    if ($this->form_validation->run() == FALSE) {
        // Validation failed
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">'.validation_errors('<div>', '</div>').'</div>');
        redirect('ubahapp/cari/'.$this->input->post('idapp'));
        return;
    }

    // Proceed with update if validation passes
    $id_app = $this->input->post('idapp');
    $update_data = [
        'nama_singkat_app' => $this->input->post('namasingkatapp'),
        'url_app' => $this->input->post('urlapp'),
        'id_status' => $this->input->post('status')
    ];

    // Handle file upload if file exists
    if (!empty($_FILES['gambarapp']['name'])) {
        $config = [
            'upload_path' => './img/bg-img/',
            'allowed_types' => 'gif|jpg|png|jpeg',
            'max_size' => 1024, // 1MB
            'file_name' => 'gambarapp_'.time().'_'.rand(000000, 999999),
            'min_width' => 499,
            'min_height' => 499,
            'max_width' => 500,
            'max_height' => 500
        ];

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambarapp')) {
            $upload_data = $this->upload->data();
            $update_data['url_image'] = $upload_data['file_name'];
            
            // Delete old image if exists
            $old_image = $this->input->post('urlimage');
            if ($old_image && file_exists('img/bg-img/'.$old_image)) {
                unlink('img/bg-img/'.$old_image);
            }
        } else {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">'.$this->upload->display_errors().'</div>');
            redirect('ubahapp/cari/'.$id_app);
            return;
        }
    }

    // Update data
    if ($this->App_model->update($id_app, $update_data)) {
        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Data berhasil disimpan</div>');
    } else {
        $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Gagal menyimpan data</div>');
    }

    redirect(empty($update_data['url_image']) ? 'ubahapp/cari/'.$id_app : 'Inputapp');
}

// Custom validation for special characters
public function validate_special_chars($str) {
    return (preg_match('/^[a-zA-Z0-9\s\-]*$/', $str)) ? true : false;
}

// Custom validation for URL special characters
public function validate_url_chars($str) {
    return (preg_match('/^[a-zA-Z0-9\-._~:\/?#[\]@!\$&\'()*+,;=]*$/', $str)) ? true : false;
}

}