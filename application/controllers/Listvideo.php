<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Listvideo extends MY_Controller {
	public function __construct() {
        parent::__construct();
    	if($this->session->userdata('status') != "login"){
    		redirect(base_url());
    	}else{
            $this->load->helper(array('text'));
    		$this->load->model('Video_model');
            
        $this->load->library('html_purifier_lib');
    	}
	}

	public function index() {
		$jumlah_data = $this->Video_model->jumlah_data();
		$config['base_url'] = base_url().'Listvideo/index/';
        $config['total_rows'] = $jumlah_data;
        $config['per_page'] = 5;
        $from = $this->uri->segment(3);

        $config['first_link']       	= 'First';
        $config['last_link']        	= 'Last';
        $config['next_link']        	= 'Next';
        $config['prev_link']        	= 'Prev';
        $config['full_tag_open']    	= '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
        $config['full_tag_close']   	= '</ul></nav></div>';
        $config['num_tag_open']     	= '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    	= '</span></li>';
        $config['cur_tag_open']     	= '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    	= '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    	= '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  	= '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    	= '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  	= '</span>Next</li>';
        $config['first_tag_open']   	= '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] 	= '</span></li>';
        $config['last_tag_open']    	= '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']  	= '</span></li>';

        $this->pagination->initialize($config);
        
        // if (!empty($data['video']) && is_array($data['video'])) {
            //     foreach ($data['video'] as $key => $video_item) {
                //         // Apply htmlspecialchars for 'nama_video' and 'url_video'
                //         if (isset($video_item->nama_video)) {
                    //             $data['video'][$key]->nama_video = htmlspecialchars($video_item->nama_video, ENT_QUOTES, 'UTF-8');
                    //         }
                    //         if (isset($video_item->url_video)) {
                        //             $data['video'][$key]->url_video = htmlspecialchars($video_item->url_video, ENT_QUOTES, 'UTF-8');
                        //         }
                        
                        //         // Apply HTMLPurifier for 'isi_video'
        //         if (isset($video_item->isi_video)) {
        //             $data['video'][$key]->isi_video = $this->html_purifier_lib->purify($video_item->isi_video);
        //         }
        //     }
        // }
        
        $data['video'] = $this->Video_model->select($config['per_page'],$from);
        $data['video'] = $this->bersihkan_artikel($this->Video_model->select($config['per_page'],$from));
        
        $data['pagination'] = $this->pagination->create_links();
        $this->render_page('list_video',$data);
	}

    private function bersihkan_artikel($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            // $a['nama_video'] = $this->html_purifier_lib->purify($a['nama_video']);
            
            // $a['nama_video'] = $this->html_purifier_lib->purify($a['nama_video']);
            $a['nama_video'] = htmlspecialchars($a['nama_video'], ENT_QUOTES, 'UTF-8');
            $a['isi_video'] = $this->html_purifier_lib->purify($a['isi_video']);
            $a['url_video'] = htmlspecialchars($a['url_video'], ENT_QUOTES, 'UTF-8');
           
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }

    private function escape_data($data) {
        // Jika data adalah objek, ubah menjadi array
        if (is_object($data)) {
            $data = (array) $data;
        }

        // Jika data adalah array, lakukan escape untuk setiap elemen
        if (is_array($data)) {
            return array_map(function($item) {
                // Jika elemen array adalah array atau objek, lakukan rekursi
                return is_array($item) || is_object($item) ? $this->escape_data($item) : htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
            }, $data);
        }

        // Jika data bukan array, langsung terapkan htmlspecialchars
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}