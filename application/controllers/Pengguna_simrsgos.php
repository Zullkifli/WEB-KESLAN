<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengguna_simrsgos extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Informasi_model');
		$this->load->model('Simgos_model');
	}

	public function index()
	{
		$data = array(
			'data_aceh'             => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Aceh')),
			'data_bali'             => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Bali')),
			'data_banten'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Banten')),
			'data_bengkulu'         => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Bengkulu')),
			'data_jakarta'          => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('DKI Jakarta')),
			'data_gorontalo'        => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Gorontalo')),
			'data_jambi'            => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Jambi')),
			'data_jabar'            => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Jawa Barat')),
			'data_jateng'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Jawa Tengah')),
			'data_jatim'            => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Jawa Timur')),
			'data_kalbar'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Kalimantan Barat')),
			'data_kalsel'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Kalimantan Selatan')),
			'data_kalteng'          => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Kalimantan Tengah')),
			'data_kaltim'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Kalimantan Timur')),
			'data_kalut'            => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Kalimantan Utara')),
			'data_bangka'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Kepulauan Bangka Belitung')),
			'data_lampung'          => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Lampung')),
			'data_maluku'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Maluku')),
			'data_malut'            => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Malut')),
			'data_ntb'              => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Nusa Tenggara Barat')),
			'data_ntt'              => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Nusa Tenggara Timur')),
			'data_riau'             => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Riau')),
			'data_kep_riau'         => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Kepulauan Riau')),
			'data_sulbar'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Sulawesi Barat')),
			'data_sulsel'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Sulawesi Selatan')),
			'data_sulteng'          => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Sulawesi Tengah')),
			'data_sultra'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Sulawesi Tenggara')),
			'data_sulut'            => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Sulawesi Utara')),
			'data_sumbar'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Sumatera Barat')),
			'data_sumsel'           => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Sumatera Selatan')),
			'data_sumut'            => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Sumatera Utara')),
			'data_papua'            => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Papua')),
			'data_papua_barat'      => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Papua Barat')),
			'data_papua_barat_daya' => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Papua Barat Daya')),
			'data_papua_tengah'     => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Papua tengah')),
			'data_papua_selatan'    => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Papua Selatan')),
			'data_papua_pegunungan' => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Papua Pegunungan')),
			'data_di_yogyakarta'    => $this->escape_data($this->Informasi_model->getPenggunaSimrsgosByProv('Di Yogyakarta')),
			'total_production'      => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('production' => 1))),
			'total_staging'         => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('staging' => 1))),
			'total_pengajuan'       => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('pengajuan' => 1))),
			'total_registrasi'      => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('registrasi' => 1))),
			'total_klinik'          => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('jenis_faskes' => 'Klinik'))),
			'total_tpmd'            => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('jenis_faskes' => 'tpmd'))),
			'total_tpmdg'           => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('jenis_faskes' => 'tpmdg'))),
			'total_rs'              => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('jenis_faskes' => 'RS'))),
			'total_puskesmas'       => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('jenis_faskes' => 'Puskesmas'))),
			'total_labkes'          => $this->escape_data($this->Informasi_model->getTotalSatuSehat(array('jenis_faskes' => 'Lab Kes'))),
			'dashboard'             => $this->escape_data($this->Simgos_model->get_dashboard_data())
		);

		$this->render_page('pengguna_simrsgos', $data);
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
