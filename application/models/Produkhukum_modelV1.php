<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produkhukum_model extends CI_Model
{
    public function get($id = '')
    {
        $filter = [];
        
        if($id) {
            $filter['jenis_produk_hukum_id'] = $id;
        }

        $produkHukum = $this->db->get_where('produk_hukum', $filter)->result();
        $result = [];

        foreach($produkHukum as $data) {
            $jenisProdukHukum = $this->db->get_where('jenis_produk_hukum', array('id' => $data->jenis_produk_hukum_id))->row();

            $data->jenis_produk_hukum = $jenisProdukHukum;
            $result[] = $data;
        }

        return $result;
    }

    public function detailJenisProdukHukum($id)
    {
        return $this->db->get_where('jenis_produk_hukum', array('id' => $id))->row();
    }

    public function countJenisProdukHukum()
    {
        $query = "SELECT jph.id, jph.nama as nama, count(ph.jenis_produk_hukum_id) as total
        FROM produk_hukum ph
        LEFT JOIN jenis_produk_hukum jph ON jph.id = ph.jenis_produk_hukum_id
        GROUP BY ph.jenis_produk_hukum_id";

        return $this->db->query($query)->result();
    }
}
