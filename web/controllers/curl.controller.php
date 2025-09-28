<?php 

class CurlController{

	/*=============================================
	Peticiones a la API
	=============================================*/	

	static public function request($url,$method,$fields){

		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => 'http://api.builder.com/'.$url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 10,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => $method,
			CURLOPT_POSTFIELDS => $fields,
			CURLOPT_HTTPHEADER => array(
				'Authorization: sfsagwshsGRgsXFJDF46234SDGSrtery'
			),
		));

		$response = curl_exec($curl);
		$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$error = curl_error($curl);

		curl_close($curl);
		
		// Si hay error de conexión o respuesta vacía, retornar objeto con status de error
		if($response === false || $error || $httpCode >= 400){
			return (object) array(
				'status' => 500,
				'results' => array(),
				'error' => $error ?: 'API connection failed'
			);
		}
		
		$response = json_decode($response);

		// Si el JSON no se puede decodificar, retornar objeto con status de error
		if($response === null){
			return (object) array(
				'status' => 500,
				'results' => array(),
				'error' => 'Invalid JSON response'
			);
		}

		return $response;
	}



}


