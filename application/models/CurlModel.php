<?php

class CurlModel extends CI_Model
{
	public $curl_headers;
    public function __construct()
    {
        parent::__construct();
    }

    public function get_transactional_mail_templates(){

        $url = "https://api.sendinblue.com/v3/smtp/templates?limit=150&offset=0&sort=desc";
        $sendinblue_api_key = $this->aauth->get_system_var('sendinblue_api_key');
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        // $headers = array(
        //    "accept: application/json",
        //    "api-key: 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",
        // );
        $headers = array(
           "accept: application/json",
           "api-key: $sendinblue_api_key",
        );
           
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        //for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($resp, true);

        if(isset($result['templates']) && !empty($result['templates'])){
            return $result['templates'];
        }else{
            return false;
        }
        // die();

        
    }
}