<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ubahunduhan extends MY_Controller {

	public function __construct() {
		parent::__construct();
		if($this->session->userdata('status') != "login"){
			redirect(base_url());
		}else{
			$this->load->model('Unduhan_model');
			$this->load->model('Status_model');

			$this->load->helper('seo');
			$this->load->library('session')	;
			$this->load->library('form_validation');
            $this->load->library('html_purifier_lib');
			
			if (!empty($_FILES['gambarunduhan']['name'])) {
                    $config[] = [
                        'field' => 'gambarunduhan',
                        'label' => 'Gambar Unduhan',
                        'rules' => 'callback_file_selected',
                        'errors' => ['file_selected' => '%s gagal diunggah atau format salah.']
                    ];
                }
                if (!empty($_FILES['fileunduhan']['name'])) {
                    $config[] = [
                        'field' => 'fileunduhan',
                        'label' => 'File Unduhan',
                        'rules' => 'callback_file_selected',
                        'errors' => ['file_selected' => '%s gagal diunggah atau format salah.']
                    ];
                }
		}
	}

	public function cari($id_unduhan) {
		$data['detailunduhan'] = $this->Unduhan_model->select_filter_by_id_unduhan($id_unduhan);
		$data['status'] = $this->Status_model->select();
        $this->render_page('ubah_unduhan',$data);
	}

	public function ubah() {
    if ($this->session->userdata('status') != "login") {
        redirect(base_url());
    }

    // 1. Validasi teks input
    $this->load->library('form_validation');
    $this->form_validation->set_rules('namaunduhan', 'nama unduhan',
        'required|min_length[5]|max_length[255]|regex_match[/^[a-zA-Z0-9\s\.,]+$/]',
        [
            'required' => 'Judul wajib diisi.',
            'min_length' => 'Judul minimal %s karakter.',
            'max_length' => 'Judul maksimal %s karakter.',
            'regex_match' => 'Judul hanya boleh huruf, angka, spasi, titik, dan koma.'
        ]
    );
    $this->form_validation->set_rules('editor', 'Isi Berita',
        'required',
        [
            'required' => 'Isi wajib diisi.',
        ]
    );

    if ($this->form_validation->run() === FALSE) {
		$id = $this->input->post('idunduhan');
        $this->session->set_flashdata('error', validation_errors());
        redirect('ubahunduhan/cari/'.$id);
    }

    // 2. Proses update
    $id = $this->input->post('idunduhan');
    date_default_timezone_set("Asia/Jakarta");
    $now = date('Y-m-d H:i:s');
	$isi = $this->html_purifier_lib->purify($post['editor'], FALSE);

    $updateData = [
        'nama_unduhan' => strip_tags($this->input->post('namaunduhan', TRUE)),
        'isi_unduhan'  => $isi,
        'id_status'    => $this->input->post('status', TRUE),
        'tanggal_update' => $now
    ];

    // 3. Upload gambar jika ada
    if (!empty($_FILES['gambarunduhan']['name'])) {
        $tmp  = $_FILES['gambarunduhan']['tmp_name'];
        $mime = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $tmp);
        $size = $_FILES['gambarunduhan']['size'];
        if (!in_array($mime, ['image/png','image/jpeg','image/gif']) || $size > 1024*1024) {
            $this->session->set_flashdata('error', 'Gambar harus PNG/JPG/GIF dan ≤ 1 MB.');
            return redirect(current_url());
        }
        $namaG = 'gambarunduhan_' . time() . '_' . rand(0,999999) . '.' . pathinfo($_FILES['gambarunduhan']['name'], PATHINFO_EXTENSION);
        $cfgG = ['upload_path'=>'./img/bg-img/','allowed_types'=>'gif|jpg|jpeg|png','file_name'=>$namaG,'max_size'=>1024];
        $this->load->library('upload', $cfgG, 'upload1');
        $this->upload1->initialize($cfgG);
        if (!$this->upload1->do_upload('gambarunduhan')) {
            $this->session->set_flashdata('error', $this->upload1->display_errors('', ''));
            return redirect(current_url());
        }
        // Hapus gambar lama
        if (!empty($row->url_image) && file_exists('./img/bg-img/'.$row->url_image)) {
            unlink('./img/bg-img/'.$row->url_image);
        }
        $updateData['url_image'] = $namaG;
    }

    // 4. Upload PDF jika ada
    if (!empty($_FILES['fileunduhan']['name'])) {
        $tmp  = $_FILES['fileunduhan']['tmp_name'];
        $mime = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $tmp);
        $size = $_FILES['fileunduhan']['size'];
        if ($mime !== 'application/pdf' || $size > 10*1024*1024) {
            $this->session->set_flashdata('error', 'File hanya PDF dan ≤ 10 MB.');
            return redirect(current_url());
        }
        $namaF = 'fileunduhan_' . time() . '_' . rand(0,999999) . '.' . pathinfo($_FILES['fileunduhan']['name'], PATHINFO_EXTENSION);
        $cfgF = ['upload_path'=>'./unduhan/','allowed_types'=>'pdf','file_name'=>$namaF,'max_size'=>10240];
        $this->load->library('upload', $cfgF, 'upload2');
        $this->upload2->initialize($cfgF);
        if (!$this->upload2->do_upload('fileunduhan')) {
            $this->session->set_flashdata('error', $this->upload2->display_errors('', ''));
            return redirect(current_url());
        }
        // Hapus file lama
        if (!empty($row->url_unduhan) && file_exists('./unduhan/'.$row->url_unduhan)) {
            unlink('./unduhan/'.$row->url_unduhan);
        }
        $updateData['url_unduhan'] = $namaF;
    }

    // 5. Simpan perubahan
    $this->Unduhan_model->update($id, $updateData);
    $this->session->set_flashdata('pesan', 'Data berhasil diperbaharui.');
    redirect('ubahunduhan/cari/'.$id);
}

}