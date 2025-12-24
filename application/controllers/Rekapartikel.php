<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekapartikel extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('status') != "login") {
            redirect(base_url("L09in"));
        } else {
            $this->load->helper(array('text'));
            $this->load->model('Artikel_model');
            $this->load->library('html_purifier_lib');
        }
    }

    public function index()
    {
        $data['startdate'] = $this->input->get('startDate', TRUE);
        $data['enddate'] = $this->input->get('endDate', TRUE);
        $attributes = [
            'startDate' => $this->input->get('startDate', TRUE),
            'endDate' => $this->input->get('endDate', TRUE),
            'status' => $this->input->get('status', TRUE)
        ];
        $id_aksess = $this->session->userdata('id_akses', TRUE);

        $id_satker = null;
        if ($id_aksess == 1) {
            $id_satker = $this->session->userdata('id_satker', TRUE);
        }

        $jumlah_data = count($this->Artikel_model->selectArtikel($id_satker, $attributes));
        $config['base_url'] = base_url() . 'Rekapartikel/index/';
        $config['total_rows'] = $jumlah_data;
        $config['per_page'] = 10;
        $page = $this->input->get('page') ? $this->input->get('page') : 1;

        $config['first_link']               = 'First';
        $config['last_link']                = 'Last';
        $config['next_link']                = 'Next';
        $config['prev_link']                = 'Prev';
        $config['full_tag_open']            = '<div class="pagging text-center"><nav><ul class="pagination justify-content-center">';
        $config['full_tag_close']           = '</ul></nav></div>';
        $config['num_tag_open']             = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']            = '</span></li>';
        $config['cur_tag_open']             = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']            = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']            = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']          = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']            = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']          = '</span>Next</li>';
        $config['first_tag_open']           = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close']         = '</span></li>';
        $config['last_tag_open']            = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']          = '</span></li>';
        $config['enable_query_strings'] = TRUE;
        $config['page_query_string'] = TRUE;
        $config['use_page_numbers'] = TRUE;
        $config['reuse_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        $config['base_url'] = base_url('Rekapartikel');

        $this->pagination->initialize($config);

        $data['artikel'] = $this->bersihkan_artikel($this->Artikel_model->selectArtikel($id_satker, $attributes, $config['per_page'], $page));
        
        $data['pagination'] = $this->pagination->create_links();
        $data['startNumber'] = ($page == 1) ? 1 : ($config['per_page'] * ($page - 1)) + 1;

        $this->render_page('rekap_artikel', $data);
    }

    public function export()
    {
        $attributes = [
            'startDate' => $this->input->get('startDate'),
            'endDate' => $this->input->get('endDate'),
            'status' => $this->input->get('status')
        ];
        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel/PHPExcel.php';

        // Panggil class PHPExcel nya
        $excel = new PHPExcel();
        // Buat sebuah variabel untuk menampung pengaturan style dari header tabel
        $style_col = array(
            'font' => array('bold' => true), // Set font nya jadi bold
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
            ),
            'borders' => array(
                'top' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), // Set border top dengan garis tipis
                'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),  // Set border right dengan garis tipis
                'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), // Set border bottom dengan garis tipis
                'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN) // Set border left dengan garis tipis
            )
        );
        // Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
        $style_row = array(
            'alignment' => array(
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
            ),
            'borders' => array(
                'top' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), // Set border top dengan garis tipis
                'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),  // Set border right dengan garis tipis
                'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), // Set border bottom dengan garis tipis
                'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN) // Set border left dengan garis tipis
            )
        );
        $excel->setActiveSheetIndex(0)->setCellValue('A1', "DATA REKAP ARTIKEL"); // Set kolom A1 dengan tulisan "DATA REKAP ARTIKEL"
        $excel->getActiveSheet()->mergeCells('A1:E1'); // Set Merge Cell pada kolom A1 sampai E1
        $excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(TRUE); // Set bold kolom A1
        $excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15); // Set font size 15 untuk kolom A1
        $excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER); // Set text center untuk kolom A1
        // Buat header tabel nya pada baris ke 3
        $excel->setActiveSheetIndex(0)->setCellValue('A3', "NO");
        $excel->setActiveSheetIndex(0)->setCellValue('B3', "NAMA SATKER");
        $excel->setActiveSheetIndex(0)->setCellValue('C3', "JUMLAH ARTIKEL TERPUBLISH");
        $excel->setActiveSheetIndex(0)->setCellValue('D3', "JUMLAH ARTIKEL TERUNGGAH");

        // Apply style header yang telah kita buat tadi ke masing-masing kolom header
        $excel->getActiveSheet()->getStyle('A3')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('B3')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('C3')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('D3')->applyFromArray($style_col);

        $id_aksess = $this->session->userdata('id_akses');
        $id_satker = null;
        if ($id_aksess == 1) {
            $id_satker = $this->session->userdata('id_satker');
        }
        $artikel = $this->Artikel_model->selectArtikel($id_satker, $attributes)->result();
        $no = 1; // Untuk penomoran tabel, di awal set dengan 1
        $numrow = 4; // Set baris pertama untuk isi tabel adalah baris ke 4
        foreach ($artikel as $data) { // Lakukan looping pada variabel
            $excel->setActiveSheetIndex(0)->setCellValue('A' . $numrow, $no);
            $excel->setActiveSheetIndex(0)->setCellValue('B' . $numrow, $data->nama_satker);
            $excel->setActiveSheetIndex(0)->setCellValue('C' . $numrow, $data->total_artikel_aktif);
            $excel->setActiveSheetIndex(0)->setCellValue('D' . $numrow, $data->total_unggah);

            // Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
            $excel->getActiveSheet()->getStyle('A' . $numrow)->applyFromArray($style_row);
            $excel->getActiveSheet()->getStyle('B' . $numrow)->applyFromArray($style_row);
            $excel->getActiveSheet()->getStyle('C' . $numrow)->applyFromArray($style_row);
            $excel->getActiveSheet()->getStyle('D' . $numrow)->applyFromArray($style_row);

            $no++; // Tambah 1 setiap kali looping
            $numrow++; // Tambah 1 setiap kali looping
        }
        // Set width kolom
        $excel->getActiveSheet()->getColumnDimension('A')->setWidth(5); // Set width kolom A
        $excel->getActiveSheet()->getColumnDimension('B')->setWidth(20); // Set width kolom B
        $excel->getActiveSheet()->getColumnDimension('C')->setWidth(30); // Set width kolom C
        $excel->getActiveSheet()->getColumnDimension('D')->setWidth(25); // Set width kolom D

        // Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
        $excel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);
        // Set orientasi kertas jadi LANDSCAPE
        $excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        // Set judul file excel nya
        $excel->getActiveSheet(0)->setTitle("Rekap Artikel");
        $excel->setActiveSheetIndex(0);
        // Proses file excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Data Rekap Artikel.xlsx"'); // Set nama file excel nya
        header('Cache-Control: max-age=0');
        $write = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $write->save('php://output');
    }

    private function bersihkan_artikel($artikel_array) {
        $artikel_bersih = [];

        foreach ($artikel_array as $a) {
            $a['nama_satker'] = htmlspecialchars($a['nama_satker'], ENT_QUOTES, 'UTF-8');
            $artikel_bersih[] = $a;
        }

        return $artikel_bersih;
    }
}