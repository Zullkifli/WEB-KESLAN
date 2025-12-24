<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class NakesKlinik_model extends CI_Model {
	public function getGroupByJenisNakesFilterByKodeRS($koders){		
		$url= "https://registrasifasyankes.kemkes.go.id/api/nakes/".$koders;

		$dt = new DateTime(null, new DateTimeZone("UTC"));
		$timestamp = $dt->getTimestamp();

		$id = "webyankes";
		$pass = "web0nline";

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_HTTPHEADER, array('X-Id:'.$id.'','X-Pass:'.$pass.'','X-Timestamp:'.$timestamp.''));
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); 
		curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'GET'); 
		$return = curl_exec($curl); 
		curl_close($curl);
		$response = json_decode($return, true);
		return $response;
	}
}