<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Propinsi_new_model extends CI_Model {

	public function get(){		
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
		
			// Get Provinsi
			$curlProvinsi = curl_init();
			curl_setopt_array($curlProvinsi, array(
				CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/provinsi',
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
		
			// Execute cURL request
			$responseProvinsi = curl_exec($curlProvinsi);
		
			// Check if cURL request was successful
			if (curl_errno($curlProvinsi)) {
				// Log the error message
				$error_msg = curl_error($curlProvinsi);
				// Optionally log this to a file or a logging service
				return ['error' => 'cURL error: ' . $error_msg];
			}
		
			curl_close($curlProvinsi);
		
			// Check if the response is empty
			if (empty($responseProvinsi)) {
				return ['error' => 'Empty response from API'];
			}
		
			// Decode the response
			$response = json_decode($responseProvinsi, true);
		
			// Check if the JSON decoding was successful
			if ($response === null) {
				return ['error' => 'Failed to decode JSON response'];
			}
		
			return $response;
		}
	}

	public function find($kode_propinsi){
		$url= "http://202.70.136.86:4001/api/propinsi/".$kode_propinsi;

		// $url= "http://localhost/restfulapi/ws/fo/propinsi/".$kode_propinsi;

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