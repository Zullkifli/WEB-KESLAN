<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ketersediaannakes_model extends CI_Model {
	public function getGroupByJenisNakesFilterByKodeRS($koders){		
		$url= "http://202.70.136.24:4000/api/ketersediaannakes/groupbyjenisnakes?kode_rs=".$koders;

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;
	}
}