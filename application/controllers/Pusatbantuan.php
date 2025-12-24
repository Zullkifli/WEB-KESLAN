<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pusatbantuan extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('FAQ_model');
        $this->load->helper(array('text'));
        $this->load->helper('tgl_indo_helper');
		$this->load->helper('security');
		$this->load->helper(['security','form','url']);
		$this->load->library(['form_validation','session']);
		$this->load->library('html_purifier_lib');
	}

	public function index() {
		$kataKunci = $this->input->get('katakunci');
		$cleanData = $this->security->xss_clean($kataKunci);
        $data['faq'] =  $this->bersihkan_faq($this->FAQ_model->getData($cleanData, 5, 0));
		$this->render_page('pusat_bantuan', $data);
	}

	private function bersihkan_faq($faq_array) {
        $faq_bersih = [];

        foreach ($faq_array as $a) {
            $a['pertanyaan'] = htmlspecialchars($a['pertanyaan'], ENT_QUOTES, 'UTF-8');
            $a['jawaban'] = $this->html_purifier_lib->purify($a['jawaban']);
            $faq_bersih[] = $a;
        }

        return $faq_bersih;
    }

}