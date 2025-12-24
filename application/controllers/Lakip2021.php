<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lakip2021 extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Lakip_model');
	}

	public function index()
	{
		// $data['lakip2021'] = $this->Lakip_model->get();;
		// $this->render_page('lakip2021', $data);

		redirect('/');
	}
}
