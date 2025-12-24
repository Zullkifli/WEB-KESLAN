<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akreditasi_model extends CI_Model {
	public function getAll($jenisFaskes,$namaFaskes,$provinsiId,$kabKotaId,$page) {
		$newName = str_replace(' ', '+', $namaFaskes);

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

			// Get Akreditasi
			if ($jenisFaskes == 'klinik') {
				$curlAkreditasi = curl_init();
				curl_setopt_array($curlAkreditasi, array(
					CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/klinikakreditasi?provinsiId='.$provinsiId.'&kabKotaId='.$kabKotaId.
						'&namaFaskes='.$newName.'&page='.$page.'&limit=5',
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
				
				$responseAkreditasi = curl_exec($curlAkreditasi);
				curl_close($curlAkreditasi);

				$response = json_decode($responseAkreditasi, true);
				return $response;
			} else if ($jenisFaskes == 'puskesmas') {
				$curlAkreditasi = curl_init();
				curl_setopt_array($curlAkreditasi, array(
					CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/puskesmasakreditasi?provinsiId='.$provinsiId.'&kabKotaId='.$kabKotaId.
						'&namaFaskes='.$newName.'&page='.$page.'&limit=5',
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
				
				$responseAkreditasi = curl_exec($curlAkreditasi);
				curl_close($curlAkreditasi);

				$response = json_decode($responseAkreditasi, true);
				return $response;
			} else if ($jenisFaskes == 'labkes') {
				$curlAkreditasi = curl_init();
				curl_setopt_array($curlAkreditasi, array(
					CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/labkesakreditasi?provinsiId='.$provinsiId.'&kabKotaId='.$kabKotaId.
						'&namaFaskes='.$newName.'&page='.$page.'&limit=5',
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
				
				$responseAkreditasi = curl_exec($curlAkreditasi);
				curl_close($curlAkreditasi);

				$response = json_decode($responseAkreditasi, true);
				return $response;
			} else if ($jenisFaskes == 'rumahsakit') {
				$curlAkreditasi = curl_init();
				curl_setopt_array($curlAkreditasi, array(
					CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/rumahsakitakreditasi?provinsiId='.$provinsiId.'&kabKotaId='.$kabKotaId.
						'&namaFaskes='.$newName.'&page='.$page.'&limit=5',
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
				
				$responseAkreditasi = curl_exec($curlAkreditasi);
				curl_close($curlAkreditasi);

				$response = json_decode($responseAkreditasi, true);
				return $response;
			} else {
				$response = "link is broken";
				return $response;
			}
		}
	}
}