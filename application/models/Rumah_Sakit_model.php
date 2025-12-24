<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rumah_sakit_model extends CI_Model {

	public function getFilterByProvinsiIdKabKotaId($provinsiId,$kabKotaId){		
				
		//server url
		$url= "http://202.70.136.24:4000/api/rumahsakit?provinsiid=".$provinsiId."&"."kodekotaid=".$kabKotaId;


		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;

	}


	public function filterbykoders($koders){		
				
		//local url
		// $url = "http://localhost/webservice/forwebsite/rsonline_new/rumah_sakit/filterbykoders?koders=".$koders;

		//server url
		$url= "http://emonev.yankes.kemkes.go.id/ws/rsonline_new/rumah_sakit/filterbykoders?koders=".$koders;
		
		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;

	}

	public function tempattidurfilterbykoders($koders){		
				
		//local url
		// $url = "http://localhost/webservice/forwebsite/rsonline_new/tempat_tidur?kode_rs=".$koders;

		//server url
		$url= "http://emonev.yankes.kemkes.go.id/ws/rsonline_new/tempat_tidur?kode_rs=".$koders;

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_HEADER, false);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;

	}

}