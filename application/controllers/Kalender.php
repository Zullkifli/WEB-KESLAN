<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kalender extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kalender_model');
    }

    public function index($limit = 100, $offset = 0)
    {
        $rawData = $this->Kalender_model->select($limit, $offset);

        // Lakukan htmlspecialchars untuk setiap string di $rawData (misal array of arrays)
        if (is_array($rawData)) {
            foreach ($rawData as &$item) {
                if (is_array($item)) {
                    foreach ($item as $key => $value) {
                        if (is_string($value)) {
                            $item[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                        }
                    }
                } elseif (is_string($item)) {
                    $item = htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
                }
            }
            unset($item);
        }

        $data['datakalender'] = $rawData;

        $data['header'] = $this->load->view('templates/header', '', TRUE);
        $data['content'] = $this->load->view('kalender', $data, TRUE);
        $data['footer'] = $this->load->view('templates/footer', '', TRUE);
        $this->load->view('templates/index', $data);
    }
}
