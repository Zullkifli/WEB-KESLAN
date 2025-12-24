<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends MY_Controller {

	public function __construct() {
		parent::__construct();
		// $this->load->model('Berita_model');
	}

	public function index() {
        // $data['berita'] = $this->Berita_model->select(6,0);
		$this->render_page('contact',"");
	}

}