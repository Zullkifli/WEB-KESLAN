<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kalender extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Kalender_model');
	}

	public function index() {
		$data['datakalender'] = $this->Kalender_model->select();
		$this->load->view('kalender', $data);
	}

}