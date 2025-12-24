<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lpa extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('text');
        
        $this->load->library('html_purifier_lib');
    }

	public function index() 
	{
        $data['lembaga'] = $this->db->get('lpa')->result();

        // foreach ($data['lembaga'] as $key => $lembaga_item) {
        //     $data['lembaga'][$key] = array_map('htmlspecialchars', (array)$lembaga_item);
        // }

        $data['artikel'] = $this->bersihkan_artikel($this->db->get('lpa')->result_array());
        

        return $this->render_page('lpa', $data);
	}

    public function detail($id)
    {
        $lembaga = $this->db->get_where('lpa', ['id' => $id])->row();
        if(!$lembaga) {
            return redirect('/');
        }

        // $data['lembaga'] = $lembaga;
        $data['lembaga'] = array_map('htmlspecialchars', (array)$lembaga);
        return $this->render_page('lpa_detail', $data);
    }

    private function bersihkan_artikel($artikel_array)
    {
            $artikel_bersih = [];

            foreach ($artikel_array as $a) {
                    $a['deskripsi'] = htmlspecialchars($a['deskripsi'], ENT_QUOTES, 'UTF-8');
                    // $a['deskripsi'] = $this->html_purifier_lib->purify($a['deskripsi']);
                    $artikel_bersih[] = $a;
            }

            return $artikel_bersih;
    }
}