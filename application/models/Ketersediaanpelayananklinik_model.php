<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ketersediaanpelayananklinik_model extends CI_Model {
	public function getFilterByKlinikId($klinikId){		
		$url= "http://202.70.136.86:4001/api/ketersediaanpelayanan?klinikid=".$klinikId;

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;
	}

	public function getAll($klinikId) {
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

			// Get Klinik Pelayanan
			$curlKlinik = curl_init();
			curl_setopt_array($curlKlinik, array(
				CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/klinikpelayanan?klinikId='.$klinikId,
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
}