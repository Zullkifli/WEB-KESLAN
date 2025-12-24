<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produkhukum_model extends CI_Model
{
    public function get($id = '', $isAdmin = false)
    {
        $filter = [];

        if ($id) {
            $filter['jenis_produk_hukum_id'] = $id;
        }

        $this->db->order_by('tahun', 'desc');
        $this->db->where($filter);
        if (!$isAdmin) {
            $this->db->where('id_status', 1);
        }
        $produkHukum = $this->db->get('produk_hukum')->result();
        $result = [];
        

        foreach ($produkHukum as $data) {
            $jenisProdukHukum = $this->db->get_where('jenis_produk_hukum', array('id' => $data->jenis_produk_hukum_id))->row();

            $data->jenis_produk_hukum = $jenisProdukHukum;
            $result[] = $data;
        }

        // var_dump($result);
        return $result;

    }

    public function update($id, $data) {
		$this->db->where('id', $id);
		$this->db->update('produk_hukum', $data);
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

    public function getjenisprodukhukum()
    {
        $query = "SELECT * FROM jenis_produk_hukum";
        $sql = $this->db->query($query);
        // foreach ($sql->result_array() as $row) {
        //     return $row;
        // }
        return $sql->result_array();
    }
    public function simpan($data)
    {
        $this->db->insert('produk_hukum', $data);
    }
}
