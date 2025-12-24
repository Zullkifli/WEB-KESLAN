<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Propinsi_model extends CI_Model {

	public function get(){		
		//server url
		$url= "http://202.70.136.24/fo/propinsi";

		// $url= "http://localhost/restfulapi/ws/fo/propinsi";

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

	public function find($kode_propinsi){
		$url= "http://202.70.136.24/fo/propinsi/".$kode_propinsi;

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