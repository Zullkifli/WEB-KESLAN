<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Foto_model extends CI_Model {

    public function select($limit, $offset){
        $this->db->select('id_foto,nama_foto,isi_foto,tanggal_posting,tanggal_update,hits,id_status');
        $this->db->from('foto');
        $this->db->where_not_in('id_status', [2, 3]);
        $this->db->order_by('tanggal_posting','desc');
        $this->db->limit($limit, $offset);
        $arrayQuery = $this->db->get()->result_array();

        $respon = []; // inisialisasi dulu
        foreach ($arrayQuery as $value) {
            $this->db->select('url_image');
            $this->db->from('foto_detail');
            $this->db->where('id_foto', $value['id_foto']);
            $arrayFotoDetail = $this->db->get()->result_array();

            $urlimage = [];
            foreach ($arrayFotoDetail as $valueFotoDetail) {
                $urlimage[] = $valueFotoDetail['url_image'];
            }

            $respon[] = array(
                'id_foto'           => $value['id_foto'],
                'nama_foto'         => $value['nama_foto'],
                'isi_foto'          => $value['isi_foto'],
                'tanggal_posting'   => $value['tanggal_posting'],
                'tanggal_update'    => $value['tanggal_update'],
                'hits'              => $value['hits'],
                'url_image'         => $urlimage
            );
        }

        return $respon;
    }

    public function select_filter_by_id_foto($id_foto) {
        $this->db->select('id_foto,nama_foto,isi_foto,tanggal_posting,tanggal_update,hits,id_status');
        $this->db->from('foto');
        $this->db->where('id_foto', $id_foto);
        $row = $this->db->get();

        if($row->num_rows() > 0) {
            $rowQuery = $row->row();

            $this->db->select('url_image');
            $this->db->from('foto_detail');
            $this->db->where('id_foto', $id_foto);
            $arrayFotoDetail = $this->db->get()->result_array();

            $urlimage = [];
            foreach ($arrayFotoDetail as $valueFotoDetail) {
                $urlimage[] = $valueFotoDetail['url_image'];
            }

            return array(
                'id_foto'           => $rowQuery->id_foto,
                'nama_foto'         => $rowQuery->nama_foto,
                'isi_foto'          => $rowQuery->isi_foto,
                'tanggal_posting'   => $rowQuery->tanggal_posting,
                'tanggal_update'    => $rowQuery->tanggal_update,
                'hits'              => $rowQuery->hits,
                'id_status'         => $rowQuery->id_status,
                'url_image'         => $urlimage
            );
        }
        return [];
    }

    public function getUserIpAddr(){
        if(!empty($_SERVER['HTTP_CLIENT_IP'])){
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }
    
    public function hits($fotoId) {
        $ipAddress = $this->getUserIpAddr();
        $sql = "SELECT id FROM kunjungan_foto 
                WHERE foto_id = ? AND ip_address = ? 
                AND DATE(created_at) = CURDATE()";
        $query = $this->db->query($sql, [$fotoId, $ipAddress]);
        $results = $query->result_array();

        if ($query->num_rows() == 0) {
            $data = array(
                'foto_id'       => $fotoId,
                'ip_address'    => $ipAddress,
                'jumlah'        => 1,
                'created_at'    => date("Y-m-d H:i:s")
            );
            $this->db->insert('kunjungan_foto', $data);

            $this->db->set('hits', 'hits+1', FALSE);
            $this->db->where('id_foto', $fotoId);
            $this->db->update('foto');
        } else {
            $id = $results[0]['id'];
            $this->db->set('jumlah', 'jumlah+1', FALSE);
            $this->db->where('id', $id);
            $this->db->update('kunjungan_foto');
        }
    }

    public function jumlah_data(){
        $this->db->where('id_status', 1); // hanya yang aktif
        return $this->db->count_all_results('foto');
    }

    public function simpan($data) {
        return $this->db->insert('foto', $data);
    }

    public function update($id_foto, $data) {
        return $this->db->update('foto', $data, ['id_foto' => $id_foto]);
    }

    public function simpanurlfoto($data) {
        return $this->db->insert('foto_detail', $data);
    }

    // public function data_foto(){
    //     $hsl = $this->db->query("
    //         SELECT 
    //             f.id_foto,
    //             LEFT(f.nama_foto, 40) AS nama_foto,
    //             LEFT(f.isi_foto, 50) AS isi_foto,
    //             fd.url_image,
    //             f.tanggal_posting,
    //             f.tanggal_update,
    //             f.hits,
    //             f.id_status
    //         FROM foto f
    //         INNER JOIN foto_detail fd ON f.id_foto = fd.id_foto
    //         WHERE f.id_status = 1
    //         GROUP BY f.id_foto
    //         ORDER BY f.tanggal_posting DESC
    //     ");
    //     return $hsl->result();
    // }
	public function data_foto(){
        // Langkah 1: Ambil semua data foto (tanpa JOIN untuk menghindari masalah GROUP BY)
        $this->db->select('id_foto, LEFT(nama_foto, 40) AS nama_foto, LEFT(isi_foto, 50) AS isi_foto, tanggal_posting, tanggal_update, hits, id_status');
        $this->db->from('foto');
        $this->db->where('id_status', 1);
        $this->db->order_by('tanggal_posting', 'DESC');
        $arrayFoto = $this->db->get()->result_array();

        $respon = [];
        // Langkah 2: Loop dan ambil SATU URL gambar (pertama) untuk setiap foto
        foreach ($arrayFoto as $value) {
            $this->db->select('url_image');
            $this->db->from('foto_detail');
            $this->db->where('id_foto', $value['id_foto']);
            $this->db->limit(1); // Ambil hanya 1 gambar
            $detail = $this->db->get()->row(); // Ambil satu baris saja
            
            // Gabungkan hasil
            $respon[] = (object) array(
                'id_foto'           => $value['id_foto'],
                'nama_foto'         => $value['nama_foto'],
                'isi_foto'          => $value['isi_foto'],
                'url_image'         => ($detail ? $detail->url_image : null), // Tambahkan URL gambar
                'tanggal_posting'   => $value['tanggal_posting'],
                'tanggal_update'    => $value['tanggal_update'],
                'hits'              => $value['hits'],
                'id_status'         => $value['id_status']
            );
        }

        // Kembalikan sebagai object array agar kompatibel dengan view sebelumnya ($value->nama_foto)
        return $respon;
    }

    // public function detail_foto($id){
    //     $sql = "
    //         SELECT 
    //             f.id_foto,
    //             f.nama_foto,
    //             f.isi_foto,
    //             fd.url_image,
    //             f.tanggal_posting,
    //             f.tanggal_update,
    //             f.hits,
    //             f.id_status
    //         FROM foto f
    //         INNER JOIN foto_detail fd ON f.id_foto = fd.id_foto
    //         WHERE f.id_foto = ?
    //     ";
    //     return $this->db->query($sql, [$id])->result();
    // }

    // public function foto_terkini(){
    //     $sql = "
    //         SELECT 
    //             f.id_foto,
    //             LEFT(f.nama_foto, 40) AS nama_foto,
    //             LEFT(f.isi_foto, 50) AS isi_foto,
    //             fd.url_image,
    //             f.tanggal_posting,
    //             f.tanggal_update,
    //             f.hits,
    //             f.id_status
    //         FROM foto f
    //         INNER JOIN foto_detail fd ON f.id_foto = fd.id_foto
    //         WHERE f.id_status = 1
    //         GROUP BY f.id_foto
    //         ORDER BY f.tanggal_posting DESC
    //         LIMIT 3
    //     ";
    //     return $this->db->query($sql)->result();
    // }

	public function detail_foto($id){
        $sql = "
            SELECT 
                f.id_foto,
                f.nama_foto,
                f.isi_foto,
                fd.url_image,
                f.tanggal_posting,
                f.tanggal_update,
                f.hits,
                f.id_status
            FROM foto f
            INNER JOIN foto_detail fd ON f.id_foto = fd.id_foto
            WHERE f.id_foto = ?
        ";
        // Tambahkan pengecekan apakah query berhasil
        $query = $this->db->query($sql, [$id]);
        
        if ($query !== FALSE) {
            return $query->result(); // Lanjutkan jika query berhasil
        }
        return []; // Kembalikan array kosong jika query gagal
    }

	public function get_foto_terkini()
    {
        $query = $this->db->query("
            SELECT
                foto.id_foto,
                LEFT(foto.nama_foto,40) nama_foto,
                LEFT(foto.keterangan,50) keterangan,
                foto.url_image,
                foto.tanggal_posting,
                foto.tanggal_update,
                kategori_foto.nama_kategori
            FROM foto
            JOIN kategori_foto ON foto.id_kategori = kategori_foto.id_kategori
            ORDER BY foto.tanggal_posting DESC
            LIMIT 10
        ");
        return $query->result();
    }

	public function get_all_foto(){
        // Menggunakan method data_foto() yang sudah ada
        return $this->data_foto();
    }

	public function get_all_foto_paginated($limit, $offset)
    {
        // Panggil method data_foto() dengan limit dan offset
        return $this->data_foto_paginated($limit, $offset);
    }

    public function data_foto_paginated($limit, $offset){
        // Menggunakan Active Record untuk limit/offset
        $this->db->select('id_foto, LEFT(nama_foto, 40) AS nama_foto, LEFT(isi_foto, 50) AS isi_foto, tanggal_posting, tanggal_update, hits, id_status');
        $this->db->from('foto');
        $this->db->where('id_status', 1);
        $this->db->order_by('tanggal_posting', 'DESC');
        $this->db->limit($limit, $offset); // Tambahkan LIMIT dan OFFSET
        $arrayFoto = $this->db->get()->result_array();

        $respon = [];
        foreach ($arrayFoto as $value) {
            // Logika untuk mengambil satu URL gambar (tetap dipertahankan)
            $this->db->select('url_image');
            $this->db->from('foto_detail');
            $this->db->where('id_foto', $value['id_foto']);
            $this->db->limit(1); 
            $detail = $this->db->get()->row(); 
            
            $respon[] = (object) array(
                'id_foto'           => $value['id_foto'],
                'nama_foto'         => $value['nama_foto'],
                'isi_foto'          => $value['isi_foto'],
                'url_image'         => ($detail ? $detail->url_image : null),
                'tanggal_posting'   => $value['tanggal_posting'],
                'tanggal_update'    => $value['tanggal_update'],
                'hits'              => $value['hits'],
                'id_status'         => $value['id_status']
            );
        }
        return $respon;
    }
    
    // Pastikan method jumlah_data() sudah benar (digunakan di Controller untuk 'total_rows')
    // public function jumlah_data(){
    //     $this->db->where('id_status', 1); // hanya yang aktif
    //     return $this->db->count_all_results('foto');
    // }
}
