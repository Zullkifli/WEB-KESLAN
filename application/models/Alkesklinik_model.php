<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alkesklinik_model extends CI_Model {

	
	public function getFilterByKodeRS($kode_rs){		
		$url= "https://registrasifasyankes.kemkes.go.id/api/alkes/".$kode_rs;

		$request_headers = array(
			"X-API-KEY: web-80e313f6-fffd-4c60-bb1d-b0c9573bc2f9"
		);

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $request_headers);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		//  var_dump(curl_exec($curl));
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		//var_dump($koders);
		// var_dump($return);
		var_dump($response);
		return $response;
		
	}

}