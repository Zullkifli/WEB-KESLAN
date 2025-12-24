<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ketersediaannakesklinik_model extends CI_Model {
	public function getFilterByKlinikId($klinikId){		
		$url= "http://202.70.136.86:4001/api/ketersediaannakes?klinikid=".$klinikId;

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;
	}
}