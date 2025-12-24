<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statistikpegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
	}

	public function index() {
		$data = array();
		$this->render_page('statistikpegawai',$data);
	}

}