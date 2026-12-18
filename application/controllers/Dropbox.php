<?php
class Dropbox extends CI_Controller{


  	public $config_vars;
	public function __construct()
	{
  		parent::__construct();
  	}

  	public function index(){
		$token = 'sl.BqDmSYQb2VjdIggKacUgEeqWyUE1qIPJa7skHfW-kE2tISUhhyqrL4hSOwtjEBcuT437ST-4W6J8eelIWQ3f_Kw25_3cpwEiE8xlpaO7CIavQyG7tWCZROpGk6KwITWziev28T6yQj09DW9RPKrH7eE';

		$curl = curl_init();
  		curl_setopt_array($curl, [
      		CURLOPT_URL => 'https://api.dropboxapi.com/2/files/create_folder_v2',
      		CURLOPT_RETURNTRANSFER => true,
      		CURLOPT_CUSTOMREQUEST => 'POST',
      		CURLOPT_POSTFIELDS => '{"autorename": false,"path": "/bidcrawl/multiplebids"}',
      		CURLOPT_HTTPHEADER => [
          		'Content: application/json',
          		'Authorization: Bearer ' . $token,
          		'Content-Type: application/json'
      		]
  		]);

  		$response = curl_exec($curl);
  		$data = json_decode($response, true);

  		curl_close($curl);

  		echo "<pre>";
	    print_r($data);
	    print_r($response);
	    echo "<pre>";
	}

	public function save_dropbox_access_token(){

        $url = "https://printafill.com/api/dropboxtoken";
        // $url = "http://a2zapp.com/api/customers/token";

        //  Initiate curl
        $ch = curl_init();

        // Disable SSL verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Set the url
        curl_setopt($ch, CURLOPT_URL,$url);

        // Execute
        $result=curl_exec($ch);
        $data = json_decode($result, true);
        // print_r($data);
        // die();

        // Closing
        curl_close($ch);

        if(isset($data['access_token']) && !empty($data['access_token'])){
            // return $data['access_token'];
            // echo $data['access_token'];
            $this->aauth->set_system_var('dropbox_access_token', $data['access_token']);
        }
        else{
            return false;
            // $this->aauth->set_system_var('dropbox_access_token', 'test token1');
        }

      
  }

}