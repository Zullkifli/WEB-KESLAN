<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelayananinformasi extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
        $this->render_page('pelayanan_informasi', "");

    }
}
