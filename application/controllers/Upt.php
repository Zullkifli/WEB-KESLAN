<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Upt extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('text');
    }

	public function index() 
	{
        // $data['rumahsakit'] = $this->db->get('upt')->result();
        $data['upt_sumatera'] = $this->db->get_where('upt', ['wilayah' => 'Sumatera'])->result();
        $data['upt_jawa'] = $this->db->get_where('upt', ['wilayah' => 'Jawa'])->result();
        $data['upt_balidannusatenggara'] = $this->db->get_where('upt', ['wilayah' => 'Bali dan Nusa Tenggara'])->result();
        $data['upt_kalimantan'] = $this->db->get_where('upt', ['wilayah' => 'kalimantan'])->result();
        $data['upt_sulawesi'] = $this->db->get_where('upt', ['wilayah' => 'sulawesi'])->result();
        $data['upt_malukudanpapua'] = $this->db->get_where('upt', ['wilayah' => 'Maluku dan Papua'])->result();
        return $this->render_page('upt', $data);
	}

    public function detail($id)
    {
        $lembaga = $this->db->get_where('upt', ['id' => $id])->row();
        if(!$lembaga) {
            return redirect('/');
        }

        $data['rumahsakit'] = $lembaga;
        return $this->render_page('lpa_detail', $data);
    }
}