<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{

    function render_page($content, $mydata)
    {
        $data['header']        = $this->load->view('templates/header', '', TRUE);
        $data['content']    = $this->load->view($content, $mydata, TRUE);
        $data['footer']     = $this->load->view('templates/footer', '', TRUE);
        $this->load->view('templates/index', $data);
    }


    function render_page_congress($content, $mydata)
    {
        $data['header']        = $this->load->view('templates/headercongress', '', TRUE);
        $data['content']    = $this->load->view($content, $mydata, TRUE);
        $data['footer']     = $this->load->view('templates/footercongress', '', TRUE);
        $this->load->view('templates/indexcongress', $data);
    }
}
