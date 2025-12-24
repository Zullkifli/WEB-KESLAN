<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sinar extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('text');
    }

    public function index()
    {
        $data['lembaga'] = $this->db->get('sinar')->result();
        return $this->render_page('sinar', $data);
    }

    public function detail($id)
    {
        $lembaga = $this->db->get_where('sinar', ['id' => $id])->row();
        if (!$lembaga) {
            return redirect('/');
        }

        $data['lembaga'] = $lembaga;
        return $this->render_page('sinar_detail', $data);
    }
}
