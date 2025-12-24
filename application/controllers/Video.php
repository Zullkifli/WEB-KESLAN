<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Video extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Video_model');
        $this->load->library('secure');
        $this->load->library('html_purifier_lib');
        $this->load->library('pagination'); 
        $this->load->helper('text');
        $this->load->helper('tgl_indo_helper'); 
    }

    public function index() {
        
        $total_rows = $this->Video_model->count_all_videos(); 
        
        // 1. KONFIGURASI PAGINATION
        $config['base_url'] = base_url('video/index');
        $config['total_rows'] = $total_rows; 
        $config['per_page'] = 9;
        $config['uri_segment'] = 3; 

        // Styling Pagination 
        $config['full_tag_open'] = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';

        $this->pagination->initialize($config);

        // 2. AMBIL DATA DENGAN BATAS DAN OFFSET
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        $data = array(
            'video' => $this->Video_model->get_videos_paginated($config['per_page'], $page),
            'pagination' => $this->pagination->create_links() 
        );

        // 3. SANITASI DATA 
        foreach ($data['video'] as &$video) {
            if(isset($video->nama_video)) {
                 $video->nama_video = $this->html_purifier_lib->purify($video->nama_video);
            }
            if(isset($video->isi_video)) {
                $video->isi_video = $this->html_purifier_lib->purify($video->isi_video);
            }
        }
        
        $this->render_page('Videopromosi', $data);
    }

    public function detail_video() {
        $idv = $this->uri->segment(3);
        $id = $this->secure->decrypt($idv);
        $data = array(
            'video' => $this->Video_model->detail_video($id),
            'terkini' => $this->Video_model->video_terkini()
        );
        $this->render_page('viewvideo',$data);
    }
}