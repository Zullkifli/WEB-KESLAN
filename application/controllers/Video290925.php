<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class video extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model('Video_model');
		$this->load->library('secure');
		$this->load->library('html_purifier_lib');
	}

    public function index() {
        $data = array(
            'video' => $this->Video_model->data_video()
        );
        // Optionally, you can sanitize the video data here
        foreach ($data['video'] as &$video) {
            $video->nama_video = $this->html_purifier_lib->purify($video->nama_video);
            $video->isi_video = $this->html_purifier_lib->purify($video->isi_video);
        }
        $this->render_page('Videopromosi', $data);
    }

	public function detail_video() {
		$idv = $this->uri->segment(3);
		$id = $this->secure->decrypt($idv);
		$data = array('video' => $this->Video_model->detail_video($id),
					  'terkini' => $this->Video_model->video_terkini()
						);
		//var_dump($data['video']);
		$this->render_page('viewvideo',$data);
	}
}