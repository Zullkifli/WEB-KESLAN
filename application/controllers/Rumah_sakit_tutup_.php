<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rumah_sakit extends MY_Controller {

	public function __construct() {
		parent::__construct();
        $this->load->model('Propinsi_model');
        $this->load->model('Rumah_Sakit_model');
	}

	public function index() {
		$data['propinsi'] = $this->Propinsi_model->tampilkanData();;
		$this->render_page('rumah_sakit',$data);
	}

	public function cari() {
		$kodepropinsi = $this->input->get('propinsi');
		$kodekabkota = $this->input->get('kabkota');
		$data['rumah_sakit'] = $this->Rumah_Sakit_model->filterbykodepropinsikodekabkota($kodepropinsi,$kodekabkota);
		$this->render_page('rumah_sakit_cari',$data);
	}

	public function tempat_tidur($koders) {
		$data['rumahsakit'] = $this->Rumah_Sakit_model->filterbykoders($koders);
		$data['tempat_tidur'] = $this->Rumah_Sakit_model->tempattidurfilterbykoders($koders);
		$this->render_page('tempat_tidur_cari',$data);
	}

	public function peta($koders) {
		$data['rumahsakit'] = $this->Rumah_Sakit_model->filterbykoders($koders);
		$this->render_page('peta_cari',$data);
	}

	public function jsondatars() {
		$koders	= $this->input->get('koders');
		$data['jsondatars'] = $this->Rumah_Sakit_model->filterbykoders($koders);
		$this->load->view('jsondatars',$data);
	}

}