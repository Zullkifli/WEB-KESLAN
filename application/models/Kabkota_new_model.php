<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kabkota_new_model extends CI_Model {

	public function getfilterbypropinsi($kode_propinsi){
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

			// Get KabKota
			$curlProvinsi = curl_init();
			curl_setopt_array($curlProvinsi, array(
				CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/kabkota?provinsiId='.$kode_propinsi,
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
			
			$responseProvinsi = curl_exec($curlProvinsi);
			curl_close($curlProvinsi);

			$response = json_decode($responseProvinsi, true);
			return $response;
		}
	}

	public function find($kode_kabkota){
		$url= "http://202.70.136.86:4001/api/kabkota/".$kode_kabkota;

		// $url= "http://localhost/restfulapi/ws/fo/kabkota/".$kode_kabkota;

		$request_headers = array(
			"X-API-KEY: web-80e313f6-fffd-4c60-bb1d-b0c9573bc2f9"
		);

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $request_headers);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;
	}

}