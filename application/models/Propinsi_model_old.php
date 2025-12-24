<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Propinsi_model extends CI_Model {

	public function tampilkanData(){		
				
		//local url
		// $url= "http://localhost/webservice/forwebsite/rsonline_new/propinsi";

		//server url
		$url= "http://emonev.yankes.kemkes.go.id/ws/rsonline_new/propinsi";

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;

	}

}