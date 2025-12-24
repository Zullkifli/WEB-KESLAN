<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Simgos extends MY_Controller {

	public function __construct() {
		parent::__construct();
	}

	public function index() {
        // $data = array();
		// $this->render_page('simgos',$data);
        $data['header']		= $this->load->view('templates/header', '', TRUE);
        $data['content']	= $this->load->view('simgosinfrastruktur', array(), TRUE);
        $data['footer'] 	= $this->load->view('templates/footer', '', TRUE);
        $this->load->view('templates/index', $data);
	}

}