<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Strukturorganisasi extends MY_Controller {

	public function __construct() {
		parent::__construct();
	}

	public function index() {
		$data = array();
		$this->render_page('strukturorganisasi',$data);
	}

}