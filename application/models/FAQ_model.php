<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FAQ_model extends CI_Model
{
    public function simpan($data)
    {
        $this->db->insert('faq', $data);
    }

    public function select_filter_by_id_faq($id) {
		$sql = "faq";
		$this->db->select('faq.id,faq.pertanyaan,faq.jawaban,faq.created_at,faq.updated_at');
		$this->db->from("($sql)",false);
		$this->db->where('id',$id_berita);
		$this->db->where("id", "1");
		$row = $this->db->get()->row();
		return $row;
	}

	public function getData($kataKunci,$limit,$offset) {
		$sql = "SELECT faq.id,faq.pertanyaan,faq.jawaban,faq.created_at,faq.updated_at
			FROM faq WHERE pertanyaan LIKE '%".$this->db->escape_like_str($kataKunci)."%' ESCAPE '!' ";
		$this->db->select('derivedtable1.*');
		$this->db->from("($sql) as derivedtable1",false);
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

    public function select_faq($table, $where)
    {
        return $this->db->get_where($table, $where)->result_array();
    }

    public function list_faq()
    {
        $this->db->select('*');
        $this->db->from('faq');
        $this->db->join('status', 'status.id_status = faq.status_id');
        $query = $this->db->get()->result_array();
        return $query;
    }

    public function updatefaq($idfaq, $data)
	{
		$this->db->where('id', $idfaq);
		$this->db->update('faq', $data);
	}

    public function jumlah_data(){
		$this->db->where("id_status", "1");
		$num = $this->db->count_all_results('faq');
		return $num;
	}
}
