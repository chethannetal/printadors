<?php

defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class Invoices extends \Restserver\Libraries\REST_Controller {

  function __construct(){
      // Construct the parent class
      parent::__construct();

      // Configure limits on our controller methods
      // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
      $this->methods['invoices_get']['limit'] = 500; // 500 requests per hour per user/key
      $this->methods['invoices_post']['limit'] = 100; // 100 requests per hour per user/key
      $this->methods['invoices_delete']['limit'] = 50; // 50 requests per hour per user/key
      $this->load->model('CustomerapiModel');
  }
  public function index_get(){

    $id = $this->get('id');
    // If the id parameter doesn't exist return all the job
    if ($id === NULL)
    {
      $filter = array();
      if($this->get('keywords') != NULL){
        $keyword_array = array();
        $keywords = explode(',', $this->input->get('keywords'));
        foreach($keywords as $keyword){
          $keyword_array = array_merge($keyword_array, explode(' ', $keyword));
        }
        $keyword_array = array_unique($keyword_array);
        $filter["keywords"] = $keyword_array;
      }

      if($this->get('status') != NULL){
        $filter["status"] = $this->get('status');
      }

      if($this->get('stage_status') != NULL){
        $filter["stage_status"] = $this->get('stage_status');
      }

      if($this->get('invoice_direction') != NULL){
        $filter["invoice_direction"] = $this->get('invoice_direction');
      }
      
      $total_count = $this->CustomerapiModel->invoices_count($filter);
      $filter["page_limit"] = empty($this->get('page_limit')) ? 10 : $this->get('page_limit');
      $filter["page_number"] = empty($this->get('page_number')) ? 1 : $this->get('page_number');
      $invoices = $this->CustomerapiModel->invoices_list($filter);
      // Check if the users data store contains users (in case the database result returns NULL)
      if ($invoices){
        $result['invoices'] = $invoices;
        $result['filters'] = $filter;
        $result['total_count'] = $total_count;
        $result['status'] = "success";
        $this->response($result, \Restserver\Libraries\REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
      }
      else {
          // Set the response and exit
          $this->response([
              'status' => "failure",
              'message' => 'No invoices were found'
          ], \Restserver\Libraries\REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
      }
    }
    // Find and return a single record for a particular user.
    else {
        $id = (int) $id;
        // Validate the id.
        if ($id <= 0){
            // Invalid id, set the response and exit.
            $this->response(NULL, \Restserver\Libraries\REST_Controller::HTTP_OK); // BAD_REQUEST (400) being the HTTP response code
        }
        // Get the user from the array, using the id as key for retrieval.
        // Usually a model is to be used for this.
        $customer_details = $this->CustomerapiModel->api_invoice_get($id);

        if (!empty($customer_details))
        {
          $result = array();
          $result['customer'] = $customer_details;
          $result['status'] = "success";
          $this->response($result, \Restserver\Libraries\REST_Controller::HTTP_OK); // OK (200) being the HTTP response code
        }
        else
        {
            $this->set_response([
                'status' => "failure",
                'message' => 'Invalid request.'
            ], \Restserver\Libraries\REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
        }
    }
  }
}