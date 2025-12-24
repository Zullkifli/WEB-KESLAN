<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kabkota_model extends CI_Model {

	public function getfilterbypropinsi($kode_propinsi){		
        //server url
		$url= "http://202.70.136.24/fo/kabkota?kode_propinsi=".$kode_propinsi;

		// $url= "http://localhost/restfulapi/ws/fo/kabkota?kode_propinsi=".$kode_propinsi;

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

	public function find($kode_kabkota){
		$url= "http://202.70.136.24/fo/kabkota/".$kode_kabkota;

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