<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Praktekmandiri_model extends CI_Model {

	public function getFilterByProvinsiIdKabKotaId($provinsiId,$kabKotaId,$page) {
		$url= "http://202.70.136.86:4002/api/praktekmandiri?provinsiid=".$provinsiId."&"."kabkotaid=".$kabKotaId."&"."page=".$page;

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		//var_dump($response);
		return $response;
	}


	public function getFilterByPraktekMandiriId($praktekMandiriId){		
		$url= "http://202.70.136.86:4002/api/praktekmandiri/".$praktekMandiriId;

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		
		$return = curl_exec($curl); 
		curl_close($curl);

		$response = json_decode($return, true);
		return $response;
	}

}