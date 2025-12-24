<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Listprodukhukum extends MY_Controller {
	public function __construct() {
        parent::__construct();
    	if($this->session->userdata('status') != "login"){
    		redirect(base_url());
    	}else{
            $this->load->helper(array('text'));
    		$this->load->model('Produkhukum_model');
    	}
	}

	public function index() {
		$getdata = $this->input->get();
        $id = isset($getdata['id']) ? $getdata['id'] : '';

        if($id) {
            $jenisProdukHukum = $this->Produkhukum_model->detailJenisProdukHukum($id);
            if(!$jenisProdukHukum) {
                return show_404();
            }
        }

        // $data['produkhukum'] = $this->Produkhukum_model->get($id);  
        $data['produkhukum'] = $this->bersihkan_artikel($this->Produkhukum_model->get($id, true));
        
        // $data['jenisProdukHukum'] = $this->Produkhukum_model->countJenisProdukHukum();
        
        $data['jenisProdukHukum'] = $this->bersihkan_artikel2($this->Produkhukum_model->countJenisProdukHukum());

        $this->render_page('list_produkhukum', $data);
	}

    
    private function bersihkan_artikel($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a->nomor_peraturan = htmlspecialchars($a->nomor_peraturan, ENT_QUOTES, 'UTF-8');
            $a->tahun = htmlspecialchars($a->tahun, ENT_QUOTES, 'UTF-8');
            $a->tentang = htmlspecialchars($a->tentang, ENT_QUOTES, 'UTF-8');
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }
    
    private function bersihkan_artikel2($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a->nama = htmlspecialchars($a->nama, ENT_QUOTES, 'UTF-8');
            // $a['isi_artikel'] = $this->html_purifier_lib->purify($a['isi_artikel']);
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }
    
}