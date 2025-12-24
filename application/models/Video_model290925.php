<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Video_model extends CI_Model {

	public function select($limit,$offset){
		$this->db->select('id_video,nama_video,isi_video,url_image,url_video,tanggal_posting,tanggal_update,hits');
		$this->db->from('video');
		$this->db->where_not_in('id_status', [2, 3]);
		$this->db->order_by('tanggal_posting','desc');
		$this->db->limit($limit,$offset);
		$arrayQuery = $this->db->get()->result_array();
		return $arrayQuery;
	}
  
	public function select_filter_by_id_video($id_video) {
		$this->db->select('id_video,nama_video,isi_video,tanggal_posting,tanggal_update,url_image,url_video,hits,id_status');
		$this->db->from('video');
		$this->db->where('id_video',$id_video);
		$row = $this->db->get();
		if($row->num_rows() > 0) {
			$rowQuery = $row->row();
			$url = $rowQuery->url_video;
			parse_str( parse_url( $url, PHP_URL_QUERY ), $my_array_of_vars );
			$urlVideo = "https://www.youtube.com/embed/".$my_array_of_vars['v'];

			$object = new stdClass();
	   		$object->id_video = $rowQuery->id_video;
	   		$object->nama_video = $rowQuery->nama_video;
	   		$object->isi_video = $rowQuery->isi_video;
	   		$object->tanggal_posting = $rowQuery->tanggal_posting;
	   		$object->tanggal_update = $rowQuery->tanggal_update;
	   		$object->url_image = $rowQuery->url_image;
	   		$object->url_video = $urlVideo;
	   		$object->url_video_real = $url;	
	   		$object->hits = $rowQuery->hits;
	   		$object->id_status = $rowQuery->id_status;
			return $object;
		} 
	}

	public function hits($id_video) {
		$this->db->set('hits','hits+1',FALSE);
		$this->db->where('id_video', $id_video);
		$this->db->update('video');
	}

	public function jumlah_data(){
		return $this->db->get('unduhan')->num_rows();
	}

	public function simpan($data) {
		$this->db->insert('video', $data);
	}

	public function update($id_video,$data) {
		$this->db->where('id_video', $id_video);
		$this->db->update('video', $data);
	}

	function data_video(){

        $hsl=$this->db->query("SELECT
        	video.id_video, 
        	LEFT(video.nama_video,40) nama_video, 
        	LEFT(video.isi_video,50) isi_video,
        	video.url_image, 
        	RIGHT(video.url_video,11) url_video, 
        	video.tanggal_posting, 
        	video.tanggal_update, 
        	video.hits, 
        	video.id_status
        	FROM
        	video");
        return $hsl->result();
    }

    function detail_video($id){

        $hsl=$this->db->query("SELECT
        	video.id_video, 
        	video.nama_video, 
        	video.isi_video,
        	video.url_image, 
        	RIGHT(video.url_video,11) url_video, 
        	video.tanggal_posting, 
        	video.tanggal_update, 
        	video.hits, 
        	video.id_status
        	FROM
        	video
        	WHERE
        	video.id_video = '$id'");
        return $hsl->result();
    }

    function video_terkini(){

        $hsl=$this->db->query("SELECT
        	video.id_video, 
        	LEFT(video.nama_video,40) nama_video, 
        	LEFT(video.isi_video,50) isi_video,
        	video.url_image, 
        	RIGHT(video.url_video,11) url_video, 
        	video.tanggal_posting, 
        	video.tanggal_update, 
        	video.hits, 
        	video.id_status
        	FROM
        	video
        	limit 3");
        return $hsl->result();
    }

}