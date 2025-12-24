<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Profil extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('ProfilSatker_model');
        $this->load->helper(array('text'));
		$this->load->library('html_purifier_lib');
	}

	public function index()
	{
		$this->render_page('profil', '');
	}

	public function satker($satker)
	{
		// Decode the satker name from the URL
		$namasatker = urldecode($satker);
		
		// Fetch the satker id
		$idsatker = $this->ProfilSatker_model->getidsatker($namasatker);
	
		// Check if the satker data exists
		if (isset($idsatker['id_satker'])) {
			$id = $idsatker['id_satker'];
			
			// Fetch the profil data based on the satker id
			$profil = $this->ProfilSatker_model->getprofil($id);
	
			// Check if profil data is valid and sanitize it using HTML Purifier
			if (is_array($profil)) {
				foreach ($profil as $key => $item) {
					// Sanitize content using the html_purifier_lib
					if (is_object($item)) {
						// Purify object properties if they are HTML
						$profil[$key]->nama = $this->html_purifier_lib->purify($item->nama);
						// Sanitize other fields as needed
						if (isset($item->deskripsi)) {
							$profil[$key]->deskripsi = $this->html_purifier_lib->purify($item->deskripsi);
						}
						// Add more properties to sanitize as needed
					} else {
						// If the item is not an object, sanitize it as a string
						$profil[$key] = $this->html_purifier_lib->purify($item);
					}
				}
			}
	
			// Store the sanitized data into the array to be passed to the view
			$data['satker'] = $idsatker;
			$data['profil'] = $profil;
	
			// Render the page with sanitized data
			$this->render_page('profilSatker', $data);
		} else {
			// If the satker ID is not found, show an error
			show_error('Profil Satker tidak ditemukan.', 404);
		}
	}
	

	public function pejabat($jabatanSatker = null)
	{
		// Initialize the $data array to pass to the view
		$data = array();
		// Decode the jabatanSatker parameter from the URL
		$jabatan = urldecode($jabatanSatker);
	
		if ($jabatan != null) {
			// Handle specific case for 'Direktur Jenderal Pelayanan Kesehatan'
			if ($jabatan == 'Direktur Jenderal Pelayanan Kesehatan') {
	
				// Create the eselon1 data array (direct input as array, no object)
				$eselon1 = array(
					'nama_eselon'    => $this->html_purifier_lib->purify('dr. Azhar Jaya, S.H., SKM, MARS'),
					'jabatan'        => $this->html_purifier_lib->purify('Direktur Jenderal Pelayanan Kesehatan'),
					'file_foto'      => 'aco.jpg',
					'profil_pejabat' => $this->html_purifier_lib->purify('Pria kelahiran Jakarta ini dilantik sebagai Direktur Jenderal Pelayanan Kesehatan pada tanggal 8 Desember 2022. Peraih gelar Dokter Umum dari Universitas Trisakti dan Magister Administrasi Rumah Sakit dari Universitas Indonesia ini sebelumnya menjabat sebagai Sekretaris Direktorat Jenderal Pelayanan Kesehatan sejak 19 Agustus 2020 hingga 8 Desember 2022. Selama berkarir sebagai ASN di lingkungan Kementerian Kesehatan, beliau telah menerima berbagai penghargaan, diantaranya Satya Lancana Karya Satya XX Tahun (2020) dan Karyawan Teladan Kementerian Kesehatan Tahun 2021 dari Menteri Kesehatan RI.'),
					'lhkpn'          => $this->html_purifier_lib->purify('LHKPN_Azhar Jaya.pdf')
				);
	
				// Add the eselon1 data to the $data['profil']
				$data['profil'] = array($eselon1);
			} else {
				// Otherwise, get the profil data for the specific jabatan
				$profilData = $this->ProfilSatker_model->getProfilPejabat($jabatan);
	
				// Normalize the data: Convert to an array if it's an object
				if ($profilData && is_array($profilData)) {
					foreach ($profilData as $key => $profilItem) {
						// Sanitize each field before rendering
						if (is_object($profilItem)) {
							$profilData[$key]->nama_eselon = $this->html_purifier_lib->purify($profilItem->nama_eselon);
							$profilData[$key]->jabatan = $this->html_purifier_lib->purify($profilItem->jabatan);
							$profilData[$key]->profil_pejabat = $this->html_purifier_lib->purify($profilItem->profil_pejabat);
							$profilData[$key]->lhkpn = $this->html_purifier_lib->purify($profilItem->lhkpn);
						} elseif (is_array($profilItem)) {
							$profilData[$key]['nama_eselon'] = $this->html_purifier_lib->purify($profilItem['nama_eselon']);
							$profilData[$key]['jabatan'] = $this->html_purifier_lib->purify($profilItem['jabatan']);
							$profilData[$key]['profil_pejabat'] = $this->html_purifier_lib->purify($profilItem['profil_pejabat']);
							$profilData[$key]['lhkpn'] = $this->html_purifier_lib->purify($profilItem['lhkpn']);
						}
					}
				}
	
				// Assign the sanitized profil data
				$data['profil'] = $profilData;
			}
	
			// Render the page with the sanitized data
			$this->render_page('profilPejabatDetail', $data);
		} else {
			// If no jabatanSatker is provided, get all pejabat profiles
			$data['profil'] = $this->ProfilSatker_model->getProfilPejabat();
	
			// Sanitize all retrieved profiles before rendering
			if ($data['profil'] && is_array($data['profil'])) {
				foreach ($data['profil'] as $key => $profilItem) {
					// Sanitize each field before rendering
					if (is_object($profilItem)) {
						$data['profil'][$key]->nama_eselon = $this->html_purifier_lib->purify($profilItem->nama_eselon);
						$data['profil'][$key]->jabatan = $this->html_purifier_lib->purify($profilItem->jabatan);
						$data['profil'][$key]->profil_pejabat = $this->html_purifier_lib->purify($profilItem->profil_pejabat);
						$data['profil'][$key]->lhkpn = $this->html_purifier_lib->purify($profilItem->lhkpn);
					} elseif (is_array($profilItem)) {
						$data['profil'][$key]['nama_eselon'] = $this->html_purifier_lib->purify($profilItem['nama_eselon']);
						$data['profil'][$key]['jabatan'] = $this->html_purifier_lib->purify($profilItem['jabatan']);
						$data['profil'][$key]['profil_pejabat'] = $this->html_purifier_lib->purify($profilItem['profil_pejabat']);
						$data['profil'][$key]['lhkpn'] = $this->html_purifier_lib->purify($profilItem['lhkpn']);
					}
				}
			}
	
			// Render the page with the sanitized data
			$this->render_page('profilPejabat', $data);
		}
	}
	
}
