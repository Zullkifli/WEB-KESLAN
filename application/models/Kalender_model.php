<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kalender_model extends CI_Model {

    public function simpan($data) {
        return $this->db->insert('kalender', $data);
    }

    public function select($limit = null, $offset = 0) {
        $this->db->select('id_kegiatan as id, judul_kegiatan as title, isi_kegiatan, url_image, tanggal_mulai as start, tanggal_selesai as end, tanggal_posting, tanggal_update, "#2AB08B" as color, hits');
        $this->db->from('kalender');
        $this->db->order_by('tanggal_mulai', 'desc');
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        return $this->db->get()->result_array();
    }

    public function select_filter_by_id_kegiatan($id_kegiatan) {
        $this->db->select('id_kegiatan as id, judul_kegiatan as title, isi_kegiatan, url_image, tanggal_mulai as start, tanggal_selesai as end, tanggal_posting, tanggal_update, "#2AB08B" as color, hits, id_status');
        $this->db->from('kalender');
        $this->db->where('id_kegiatan', $id_kegiatan);
        return $this->db->get()->row();
    }

    public function jumlah_data() {
        return $this->db->count_all('kalender');
    }

    public function update($id_kegiatan, $data) {
        $this->db->where('id_kegiatan', $id_kegiatan);
        return $this->db->update('kalender', $data);
    }
}
