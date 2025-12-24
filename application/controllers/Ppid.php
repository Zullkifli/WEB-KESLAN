<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ppid extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper(array('text'));
        $this->load->model('Unduhan_model');
        $this->load->library('html_purifier_lib');
    }

	public function index() 
	{
        return $this->render_page('informasi_berkala', '');
	}

    public function informasi_berkala() {
        return $this->render_page('informasi_berkala', '');
    }

    public function informasi_setiap_saat() {
        return $this->render_page('informasi_setiap_saat', '');
    }

    public function informasi_serta_merta() {

        // $data['datas'] = $this->Unduhan_model->selectInformasiSertaMertaForHomepage(5);
        $data['datas'] = $this->bersihkan_artikel($this->Unduhan_model->selectInformasiSertaMertaForHomepage(5));
        
        return $this->render_page('informasi_serta_merta', $data);
    }
    private function bersihkan_artikel($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a['nama'] = htmlspecialchars($a['nama'], ENT_QUOTES, 'UTF-8');
            $a['slug'] = htmlspecialchars($a['slug'], ENT_QUOTES, 'UTF-8');
            $a['isi'] = htmlspecialchars($a['isi'], ENT_QUOTES, 'UTF-8');
            $a['url_image'] = htmlspecialchars($a['url_image'], ENT_QUOTES, 'UTF-8');
            $a['url_unduhan'] = $this->html_purifier_lib->purify($a['url_unduhan']);
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }

}