<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Artikel_model extends CI_Model
{

	public function simpan($data)
	{
		$this->db->insert('artikel', $data);
	}

	public function selectArtikel($satker = null, $attributes = [], $limit = null, $offset = null)
	{
		$startDate = null;
		$endDate = null;
		if (count($attributes) > 0 && ($attributes['startDate'] && $attributes['endDate'])) {
			$startDate = date('Y-m-d 00:00:00', strtotime($attributes['startDate']));
			$endDate = date('Y-m-d  23:59:59', strtotime($attributes['endDate']));
		}

		$subquery = "select count(c.id_satker) from artikel c where c.id_satker=a.id_satker and c.id_status=1";

		if ($startDate && $endDate) {
			$subquery .= " AND tanggal_posting BETWEEN '$startDate' AND '$endDate'";
		}

		$sql = "SELECT a.id_satker, count(a.id_satker) as total_unggah, 
        ($subquery) total_artikel_aktif,
        b.nama_satker
        from artikel a 
        join satker b on a.id_satker=b.id_satker";

		$sql .= " WHERE true";

		if ($satker) {
			$sql .= " AND artikel.id_satker = " . $satker;
		}

		if ($startDate && $endDate) {
			$sql .= " AND tanggal_posting BETWEEN '$startDate' AND '$endDate'";
		}

		$sql .= " GROUP BY id_satker";
		$sql .= " ORDER BY total_unggah DESC";

		if ($limit && $offset) {
			$offset = $offset - 1;
			$sql .= " LIMIT $limit OFFSET $offset";
		}

		return $this->db->query($sql);
	}

	public function select($limit, $offset)
	{
		//$sql = "artikel INNER JOIN kategori on kategori.id_kategori = artikel.id_kategori";
		// $sql = "artikel INNER JOIN satker ON satker.id_satker = artikel.id_satker INNER JOIN status ON satker.id_status = status.id_status";
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel", false);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->join('status', 'status.id_status = artikel.id_status');
		$this->db->order_by('artikel.tanggal_posting', 'desc');
		$this->db->limit($limit, $offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function selecttunggal($limit, $offset, $id_artikel)
	{
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel", false);
		$this->db->where('artikel.id_status = 1');
		$this->db->where('artikel.id_artikel !=' . $id_artikel);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->join('status', 'status.id_status = artikel.id_status');
		$this->db->order_by('artikel.tanggal_posting', 'desc');
		$this->db->limit($limit, $offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function selectsatker($limit, $offset, $id_satker)
	{
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel", false);
		$this->db->where('artikel.id_satker =', $id_satker);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->join('status', 'status.id_status = artikel.id_status');
		$this->db->order_by('artikel.tanggal_posting', 'desc');
		$this->db->limit($limit, $offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function selectpublish($limit, $offset)
	{
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,satker.nama_satker');
		$this->db->from("artikel", false);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->where('id_status = 1');
		$this->db->order_by('artikel.tanggal_posting', 'desc');
		$this->db->limit($limit, $offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function select_filter_by_id_artikel($id_artikel)
	{
		$sql = "artikel INNER JOIN satker ON satker.id_satker = artikel.id_satker";
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.isi_artikel,artikel.penulis,artikel.id_status,DAYNAME(artikel.tanggal_posting) as hari,artikel.tanggal_posting,artikel.tanggal_update,artikel.url_image,artikel.hits,artikel.id_satker,satker.nama_satker');
		$this->db->from("($sql)", false);
		$this->db->where('id_artikel', $id_artikel);
		$row = $this->db->get()->row();
		return $row;
	}

	public function hits($id_artikel)
	{
		$this->db->set('hits', 'hits+1', FALSE);
		$this->db->where('id_artikel', $id_artikel);
		$this->db->update('artikel');
	}

	public function update($id_artikel, $data)
	{
		$this->db->where('id_artikel', $id_artikel);
		$this->db->update('artikel', $data);
	}

	public function jumlah_data()
	{
		return $this->db->get('artikel')->num_rows();
	}

	public function jumlah_data_persatker($id_satker)
	{
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel", false);
		$this->db->where('artikel.id_satker =', $id_satker);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->join('status', 'status.id_status = artikel.id_status');
		$this->db->order_by('artikel.tanggal_posting', 'desc');
		return $this->db->get()->num_rows();
	}

	public function artikelsatker($id_satker)
	{
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel", false);
		$this->db->where('artikel.id_satker =', $id_satker);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->join('status', 'status.id_status = artikel.id_status');
		$this->db->order_by('artikel.tanggal_posting', 'desc');
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function artikelsatkerfilter($id_satker, $startDate, $endDate)
	{
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel", false);
		$this->db->where('artikel.id_satker =', $id_satker);
		$this->db->where('tanggal_posting >=', $startDate);
		$this->db->where('tanggal_posting <=', $endDate);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->join('status', 'status.id_status = artikel.id_status');
		$this->db->order_by('artikel.tanggal_posting', 'desc');
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}
}
