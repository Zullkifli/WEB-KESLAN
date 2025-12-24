<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Praktekmandiri_model extends CI_Model {
	public function getAll($provinsiId,$kabKotaId,$kategori,$nama,$page) {
		$newName = str_replace(' ', '+', $nama);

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

			// Get Praktek Mandiri
			$curlPraktekMandiri = curl_init();
			curl_setopt_array($curlPraktekMandiri, array(
				CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/praktekmandiri?provinsiId='.$provinsiId.'&kabKotaId='.$kabKotaId.
					'&kategoriId='.$kategori.'&nama='.$newName.'&page='.$page.'&limit=6',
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
			
			$responsePraktekMandiri = curl_exec($curlPraktekMandiri);
			curl_close($curlPraktekMandiri);

			$response = json_decode($responsePraktekMandiri, true);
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

			// Get Klinik
			$curlKlinik = curl_init();
			curl_setopt_array($curlKlinik, array(
				CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/praktekmandiri/'.$id,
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
			
			$responseKlinik = curl_exec($curlKlinik);
			curl_close($curlKlinik);

			$response = json_decode($responseKlinik, true);
			return $response;
		}
	}


	public function getFilterByPraktekMandiriId($praktekMandiriId){		
		$url= "http://202.70.136.86:4002/api/praktekmandiri/".$praktekMandiriId;

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;
	}

}