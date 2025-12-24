<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rumahsakit_model extends CI_Model {
	public function getAll($provinsiId,$kabKotaId,$namaPelayanan,$namaRumahSakit,$page) {
		$newName = str_replace(' ', '+', $namaRumahSakit);

		$curlToken = curl_init();

		// Create Token
		curl_setopt_array($curlToken, array(
			CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/login',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS =>'{
				"userName": "kotakelektronik@gmail.com",
				"password": "p5fuNGds"
			}',
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json'
			),
		));

		$responseToken = curl_exec($curlToken);
		curl_close($curlToken);

		$jsonDecodeToken = json_decode($responseToken, true);
		if ($jsonDecodeToken['status'] === true) {
			$token = $jsonDecodeToken['data']['access_token'];

			// Get Rumah Sakit
			$curlRumahSakit = curl_init();
			curl_setopt_array($curlRumahSakit, array(
				CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/rumahsakit?provinsiId='.$provinsiId.'&kabKotaId='.$kabKotaId.
					'&pelayanan='.$namaPelayanan.'&nama='.$newName.'&page='.$page.'&limit=6',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'GET',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Authorization: Bearer '. $token
				),
			));
			
			$responseRumahSakit = curl_exec($curlRumahSakit);
			curl_close($curlRumahSakit);

			$response = json_decode($responseRumahSakit, true);
			return $response;
		}
	}

	public function show($id) {
		$curlToken = curl_init();

		// Create Token
		curl_setopt_array($curlToken, array(
			CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/login',
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS =>'{
				"userName": "kotakelektronik@gmail.com",
				"password": "p5fuNGds"
			}',
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json'
			),
		));

		$responseToken = curl_exec($curlToken);
		curl_close($curlToken);

		$jsonDecodeToken = json_decode($responseToken, true);
		if ($jsonDecodeToken['status'] === true) {
			$token = $jsonDecodeToken['data']['access_token'];

			// Get Rumah Sakit
			$curlRumahSakit = curl_init();
			curl_setopt_array($curlRumahSakit, array(
				CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/rumahsakit/'.$id,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'GET',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Authorization: Bearer '. $token
				),
			));
			
			$responseRumahSakit = curl_exec($curlRumahSakit);
			curl_close($curlRumahSakit);

			$response = json_decode($responseRumahSakit, true);
			return $response;
		}
	}


	public function getFilterByKodeRS($koders){		
		$url= "http://202.70.136.24:4000/api/rumahsakit/".$koders;

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;
	}

}