<?php
class Home extends CI_Controller{

  public $config_vars;
	public function __construct()
	{
  		parent::__construct();
	  	$this->load->model('CommonModel');
	  	$this->load->model('CustomerModel');
      // $this->load->helper('captcha');
      $this->load->helper('recaptchalib');
      $this->load->helper('googleauthenticator_helper');
  	}

  public function index(){
		$this->load->view('frontend/home');
  	// $this->load->view('frontend/coming');
	}

	public function homepage(){
		$this->load->view('frontend/home');
	}

	public function about()
	{
		$this->load->view('frontend/about');
	}

	public function why_printadors()
	{
		$this->load->view('frontend/why_printadors');
	}

	public function how_it_works()
	{
		$this->load->view('frontend/how_it_works');
	}

	public function our_works()
	{
		$this->load->view('frontend/our_works');
	}

	public function faq()
	{
		$this->load->view('frontend/faq');
	}

	public function policy()
	{
		$this->load->view('frontend/policy');
	}
	
	public function terms_conditions()
	{
		$this->load->view('frontend/terms_conditions');
	}

	public function price(){

		// $this->load->view('frontend/price');
		$this->load->view('frontend/pricenew');
	}
	public function price1(){

		$this->load->view('frontend/price1');
	}
	public function other_products(){

		$this->load->view('frontend/other_products');
	}
	public function contact()
	{
		if ($_SERVER['REQUEST_METHOD'] == 'POST') {
			$reCaptcha = new ReCaptcha('6LfrkZ0pAAAAAAgz_VrobdKoPU9JsT5IXyzJH3EI'); //secret key
      $recaptcha_response = $reCaptcha->verifyResponse($this->input->server('REMOTE_ADDR'), $this->input->post('g-recaptcha-response'));
      if (!$recaptcha_response->success) {
          // $this->aauth->error($this->lang->line('aauth_error_recaptcha_not_correct'));
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  $this->lang->line('aauth_error_recaptcha_not_correct'));
          redirect("contact");
      }else{
      	$hide_value = $this->input->post('hide_value');
      	$requested_code = $this->input->post('requested_code');
				if(empty($hide_value)){
					if($requested_code == "ABC123XYZ"){
						// $input = $this->input->post();
			      // echo '<pre>';
			      // print_r($input);
			      // echo '</pre>';
			      // die;
						$name = $this->input->post('name');
						$email = $this->input->post('email');
						$phone = $this->input->post('country_phone');
						$subject = $this->input->post('subject');
						$message = $this->input->post('message');

						$to_mail = 'contact@printadors.com';//$this->aauth->get_system_var('admin_email_id');//'chethan.netkal@gmail.com';
						$to = ($to_mail) ? $to_mail : 'manju@a2zapp.com';
						$template_id = $this->aauth->get_system_var('contact_us_mail');
				      	$attr = array(
				          	"NAME"=> $name,
				          	"CONTACTMAIL"=> $email,
				          	"PHONE"=> $phone,
				          	"SUBJECT"=> $subject,
				          	"MESSAGE"=> $message,
				          	"YEAR" => date('Y')
				      	);
		    		$this->aauth->send_transactional_mail($template_id, $to, $attr);
		    		$this->aauth->send_transactional_mail($template_id, 'manju@a2zapp.com', $attr);

		    		$template_reply_id = $this->aauth->get_system_var('contact_us_reply_mail');
		      	
		    		$this->aauth->send_transactional_mail($template_reply_id, $email, $attr);
					

						$this->session->set_flashdata('info', 1);
						$this->session->set_flashdata('message',  'Successfully Submitted!');
						redirect('contact');
					}
				}
      }
			
		}
		$this->load->view('frontend/contact');
	}

	public function portfolio(){
		$this->load->view('frontend/portfolio');
	}

	public function dtg_dtf_portfolio(){
		$this->load->view('frontend/portfolio/dtg_dtf_portfolio');
	}

	public function logo_portfolio(){
		$this->load->view('frontend/portfolio/logo_portfolio');
	}

	public function business_portfolio(){
		$this->load->view('frontend/portfolio/business_portfolio');
	}

	public function screen_portfolio(){
		$this->load->view('frontend/portfolio/screen_portfolio');
	}

	public function embroidery_portfolio(){
		$this->load->view('frontend/portfolio/embroidery_portfolio');
	}
	
	public function caricature_portfolio(){
		$this->load->view('frontend/portfolio/caricature_portfolio');
	}

	public function banner_portfolio(){
		$this->load->view('frontend/portfolio/banner_portfolio');
	}


}