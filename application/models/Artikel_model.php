<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Artikel_model extends CI_Model
{

	public function simpan($data)
	{
		$this->db->insert('artikel', $data);
	}

	// public function selectArtikel($satker = null, $attributes = [], $limit = null, $offset = null)
	// {
	// 	$startDate = null;
	// 	$endDate = null;
	// 	if (count($attributes) > 0 && ($attributes['startDate'] && $attributes['endDate'])) {
	// 		$startDate = date('Y-m-d 00:00:00', strtotime($attributes['startDate']));
	// 		$endDate = date('Y-m-d  23:59:59', strtotime($attributes['endDate']));
	// 	}

	// 	$subquery = "select count(c.id_satker) from artikel c where c.id_satker=a.id_satker and c.id_status=1";

	// 	if ($startDate && $endDate) {
	// 		$subquery .= " AND tanggal_posting BETWEEN '$startDate' AND '$endDate'";
	// 	}

	// 	$sql = "SELECT a.id_satker, count(a.id_satker) as total_unggah, 
    //     ($subquery) total_artikel_aktif,
    //     b.nama_satker
    //     from artikel a 
    //     join satker b on a.id_satker=b.id_satker";

	// 	$sql .= " WHERE true";

	// 	if ($satker) {
	// 		$sql .= " AND artikel.id_satker = " . $satker;
	// 	}

	// 	if ($startDate && $endDate) {
	// 		$sql .= " AND tanggal_posting BETWEEN '$startDate' AND '$endDate'";
	// 	}

	// 	$sql .= " GROUP BY id_satker";

	// 	if ($attributes['status']) {
	// 		switch ($attributes['status']) {
	// 			case 'uploaded_desc':
	// 				$sql .= " ORDER BY total_unggah DESC";
	// 				break;
	// 			case 'published_desc':
	// 				$sql .= " ORDER BY total_artikel_aktif DESC";
	// 				break;
	// 		}
	// 	}

	// 	if ($limit && $offset) {
	// 		$offset = $offset - 1;
	// 		if ($offset != 0) {
	// 			$offset = $offset * $limit;
	// 		}
	// 		// $sql .= " LIMIT $limit OFFSET $offset";
	// 		$sql .= " LIMIT $offset, $limit";
	// 	}

	// 	return $this->db->query($sql);
	// }

	public function selectArtikel($satker = null, $attributes = [], $limit = null, $offset = null)
	{
		$startDate = null;
		$endDate = null;

		// Cek dan konversi tanggal
		if (!empty($attributes['startDate']) && !empty($attributes['endDate'])) {
			$startDate = date('Y-m-d 00:00:00', strtotime($attributes['startDate']));
			$endDate   = date('Y-m-d 23:59:59', strtotime($attributes['endDate']));
		}

		// 🔄 SUBQUERY: Hitung total artikel aktif
		$this->db->select('COUNT(c.id_satker)');
		$this->db->where('c.id_satker = a.id_satker', null, false); // raw (tidak di-escape)
		$this->db->where('c.id_status', 1);
		if ($startDate && $endDate) {
			$this->db->where('c.tanggal_posting >=', $startDate);
			$this->db->where('c.tanggal_posting <=', $endDate);
		}
		$subQuery = $this->db->get_compiled_select('artikel c', false); // FALSE = jangan reset builder

		// 🔍 MAIN QUERY
		$this->db->select('a.id_satker');
		$this->db->select('COUNT(a.id_satker) AS total_unggah', false);
		$this->db->select("($subQuery) AS total_artikel_aktif", false);
		$this->db->select('b.nama_satker');
		$this->db->from('artikel a');
		$this->db->join('satker b', 'a.id_satker = b.id_satker', 'inner');

		// 🔘 Filter berdasarkan ID Satker
		if (!empty($satker)) {
			$this->db->where('a.id_satker', $satker);
		}

		// 🔘 Filter tanggal posting
		if ($startDate && $endDate) {
			$this->db->where('a.tanggal_posting >=', $startDate);
			$this->db->where('a.tanggal_posting <=', $endDate);
		}

		$this->db->group_by('a.id_satker');

		// 🔘 Sorting berdasarkan status
		if (!empty($attributes['status'])) {
			switch ($attributes['status']) {
				case 'uploaded_desc':
					$this->db->order_by('total_unggah', 'DESC');
					break;
				case 'published_desc':
					$this->db->order_by('total_artikel_aktif', 'DESC');
					break;
			}
		}

		// 🔘 Limit dan Offset
		if (!empty($limit)) {
			$calcOffset = (!empty($offset) && $offset > 0) ? ($offset - 1) * $limit : 0;
			$this->db->limit($limit, $calcOffset);
		}

		// ✅ Eksekusi dan return
		return $this->db->get()->result_array();
	}


	public function select($limit, $offset)
	{
		//$sql = "artikel INNER JOIN kategori on kategori.id_kategori = artikel.id_kategori";
		// $sql = "artikel INNER JOIN satker ON satker.id_satker = artikel.id_satker INNER JOIN status ON satker.id_status = status.id_status";
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel", false);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->join('status', 'status.id_status = artikel.id_status');
		$this->db->where("artikel.id_status", "1");
		$this->db->order_by('artikel.tanggal_posting', 'desc');
		$this->db->limit($limit, $offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}

	public function selecttunggal($limit, $offset, $id_artikel)
	{
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel", false);
		$this->db->join('satker', 'satker.id_satker = artikel.id_satker');
		$this->db->join('status', 'status.id_status = artikel.id_status');
		$this->db->order_by('artikel.tanggal_posting', 'desc');
		$this->db->where('artikel.id_status = 1');
		$this->db->where('artikel.id_artikel !=' . $id_artikel);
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
		// $data = array(
		// 	'id_artikel' => $id_artikel,
		// 	'id_status' => 1
		// );
		$data = array(
			'id_artikel' => $id_artikel,
			'id_status' => 1
		);
		$sql = "artikel INNER JOIN satker ON satker.id_satker = artikel.id_satker";
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.isi_artikel,artikel.penulis,artikel.id_status,DAYNAME(artikel.tanggal_posting) as hari,artikel.tanggal_posting,artikel.tanggal_update,artikel.url_image,artikel.hits,artikel.id_satker,satker.nama_satker');
		$this->db->from("($sql)", false);
		$this->db->where($data);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
		// $row = $this->db->get()->row();
		// return $row;
	}

	public function select_filter_by_id_artikel_all($id_artikel)
	{
		$data = array(
			'id_artikel' => $id_artikel
		);
		$sql = "artikel INNER JOIN satker ON satker.id_satker = artikel.id_satker";
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.isi_artikel,artikel.penulis,artikel.id_status,DAYNAME(artikel.tanggal_posting) as hari,artikel.tanggal_posting,artikel.tanggal_update,artikel.url_image,artikel.hits,artikel.id_satker,satker.nama_satker');
		$this->db->from("($sql)", false);
		$this->db->where($data);
		$row = $this->db->get()->row();
		return $row;
	}

	public function getUserIpAddr()
	{
		if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
			//ip from share internet
			$ip = $_SERVER['HTTP_CLIENT_IP'];
		} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
			//ip pass from proxy
			$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		} else {
			$ip = $_SERVER['REMOTE_ADDR'];
		}
		return $ip;
	}

	public function hits($artikelId)
	{
		$ipAddress = $this->getUserIpAddr();
		$sql = "SELECT id FROM kunjungan_artikel
			WHERE 
				artikel_id = ? AND ip_address = ? AND DATE_FORMAT(created_at,'%Y-%m-%d') = DATE_FORMAT(NOW(),'%Y-%m-%d') ORDER BY id";
		$filterValue = array($artikelId, $ipAddress);
		$query = $this->db->query($sql, $filterValue);
		$results = $query->result_array();
		if ($query->num_rows() == 0) {
			$data = array(
				'artikel_id'        => $artikelId,
				'ip_address'	    => $ipAddress,
				'jumlah'			=> 1,
				'created_at'        => date("Y-m-d H:i:s")
			);
			$this->db->insert('kunjungan_artikel', $data);

			$this->db->set('hits', 'hits+1', FALSE);
			$this->db->where('id_artikel', $artikelId);
			$this->db->update('artikel');
		} else if ($query->num_rows() > 0) {
			$id = $results[0]['id'];
			$this->db->set('jumlah', 'jumlah+1', FALSE);
			$this->db->where('id', $id);
			$this->db->update('kunjungan_artikel');
		}
	}

	public function update($id_artikel, $data)
	{
		$this->db->where('id_artikel', $id_artikel);
		$this->db->update('artikel', $data);
	}

	public function jumlah_data()
	{
		$this->db->where("id_status", "1");
		$num = $this->db->count_all_results('artikel');
		return $num;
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

	public function artikelall()
	{
		$this->db->select('artikel.id_artikel,artikel.judul_artikel,artikel.url_image,artikel.isi_artikel,artikel.penulis, artikel.tanggal_posting,artikel.tanggal_update,status.nama_status, satker.nama_satker');
		$this->db->from("artikel", false);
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
