<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public $admin_theme;
    public function __construct()
    {
        parent::__construct();
        $this->admin_theme = $this->aauth->get_system_var('admin_theme');
        $this->lang->load('aauth_lang', 'english');
        $this->load->model('CommonModel');

    }
    public function check_login()
    {
        if (!$this->aauth->is_loggedin()) {
            redirect('login');
        }
    }
    public function register()
    {
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $input = $this->input->post();
        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // echo "coming here";
        // die();
          $error = false;
          $user_email = $this->input->post('email');
          $password = $this->input->post('password');
          // $contact_person = $this->input->post('contact_person');
          $contact_phone = $this->input->post('contact_phone');
          $country_phone = $this->input->post('country_phone');

          $first_name = $this->input->post('first_name');
          $last_name = $this->input->post('last_name');
          $from_url = $this->input->post('from_url');
          $tproject_id = $this->input->post('tproject_id');
          $usession_id = $this->input->post('usession_id');
          $user_id_value = '';
          if($user_email){
            $get_user = $this->UserModel->get_aauth_user_data_by_mail($user_email);
            if(!empty($get_user)){
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message',  'Failed to Add!. User already exist');
              redirect('register');
            }else{
                $business_name='';
                $ein_number='';
                $user_id_value = $this->aauth->create_user($user_email, $password, $country_phone,$business_name,$ein_number);
                $this->aauth->add_member($user_id_value, $group=3);
                // $this->aauth->set_user_var('name',$fname,$user_id_value);
                $this->aauth->set_user_var('fname',$first_name,$user_id_value);
                $this->aauth->set_user_var('lname',$last_name,$user_id_value);

                $fldata = array(
                  'fname' => $first_name,
                  'lname' => $last_name
                );
                $this->UserModel->update_data($user_id_value,'aauth_users',$fldata);
            }
          }
          if($user_id_value){
            $data = array(
              'user_id' => $user_id_value,
              'first_name' => $first_name,
              'last_name' => $last_name,
              'phone_no' => $country_phone,
              'email_id' => $user_email,
              'date_added' => date('Y-m-d H:i:s'),
              'status' => 1,
            );
            $register = $this->UserModel->add_data($data,'customers');

            
            $data_notification = array(
              'entity_id' => 1,   //$this->aauth->get_user_id(),
              'entity_type' => 'admin',
              'description' => "Customer $first_name has been Registed",
              'date_added' => date('Y-m-d H:i:s'),
              'status' => 1
            );
            $this->UserModel->add_data($data_notification,'notification');

            if($register){
              $this->aauth->send_verification($user_id_value,false,$first_name);
              // $this->session->set_userdata('user_id', $user_id_value);
              $this->session->set_flashdata('info', 1);
              $this->session->set_flashdata('message',  'Successfully Added!. The account verification mail sent to your email id.');
              redirect('login');
            }else{
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message',  'Failed to Add!');
              redirect('register');
            }
          }
          
          
      }
      $this->load->view('register');
    }
    public function index()
    {
      if ($this->aauth->is_loggedin()) {
        $admin = $this->aauth->is_admin();
        $designermanager = $this->aauth->is_designermanager();
        $designer = $this->aauth->is_designer();
        $customer = $this->aauth->is_customer();
        if($admin){
           redirect('admin/dashboard');
        }elseif ($designermanager) {
           redirect('designermanager/dashboard');
        }elseif ($designer) {
           redirect('designer/dashboard');
        }elseif ($customer) {
           redirect('customer/dashboard');
        }else{
          $this->logout();
          redirect('login');

        }
      }
      $data['admin_theme'] = $this->admin_theme;
      $this->load->view('login', $data);
    }
    public function login()
    {
        if ($this->aauth->is_loggedin()) {
            $admin = $this->aauth->is_admin();
            $designermanager = $this->aauth->is_designermanager();
            $designer = $this->aauth->is_designer();
            $customer = $this->aauth->is_customer();
            if($redirect_url){
              redirect($redirect_url);
            }
            if($admin){
              redirect('admin/dashboard');
            }elseif ($designer) {
              redirect('designer/dashboard');
            }elseif ($designermanager) {
              redirect('designermanager/dashboard');
            }elseif ($customer) {
              redirect('customer/dashboard');
            }else{
              $this->logout();
              redirect('login');

            }
        }
        // Login code
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $error = false;
            $redirect_url = $this->input->post('redirect_url');
            $username = $this->input->post('username');
            $password = $this->input->post('password');
             
             $remember = false;
             if ($this->input->post('remember')) {
                 $remember = true;
             }
             if (empty($username)) {
                 $this->session->set_flashdata('error', 1);
                 $this->session->set_flashdata('message', $this->CI->lang->line('aauth_error_email_invalid'));
                 redirect('login');
             }
             if (empty($password)) {
                 $this->session->set_flashdata('error', 1);
                 $this->session->set_flashdata('message', $this->CI->lang->line('aauth_error_password_invalid'));
                 redirect('login');
             }
             $uuser = $this->session->userdata('uuser_id');
             if ($this->aauth->login($username, $password, $remember)) {
               $admin = $this->aauth->is_admin();
               $designer = $this->aauth->is_designer();
               $designermanager = $this->aauth->is_designermanager();
               $customer = $this->aauth->is_customer();
               $login_user_id = $this->aauth->get_user_id();
               if($redirect_url){
                redirect($redirect_url);
              }
               if($admin){
                 redirect('admin/dashboard');
               }elseif ($designer) {
                 redirect('designer/dashboard');
               }elseif ($designermanager) {
                 redirect('designermanager/dashboard');
               }elseif ($customer) {
                  if($from_url && $tproject_id){
                    $update_tproject_data = array(
                      'user_id' => $login_user_id
                    );
                    $this->UserModel->update_data_by_column_and_id('session_id', $usession_id,'tprojects',$update_tproject_data);
                  }
                  redirect("customer/dashboard");
                }else{
                $this->logout();
                redirect('login');

               }
             }
             $this->session->set_flashdata('error', 1);
             $this->session->set_flashdata('message', implode(' ', $this->aauth->get_errors_array()));
             redirect('login');
         }

        $this->load->view('login');
    }

    public function check_valid_email()
    {
      $email = $_POST['email'];

      $query = $this->db->select('*');
      $query = $this->db->where('email', $email);
      $query = $this->db->from('aauth_users');

      $query = $this->db->get();

      if($query->num_rows() > 0){
          echo json_encode(array('status'=>'1'));
      } else {
          echo json_encode(array('status'=>'0'));
      }
    }

    public function generate_user_username_from_email(){
      $email = $this->input->post('email');
      if($email){
        $username = strstr($email, '@', true);
        $get_user = $this->aauth->user_exist_by_username($username);
        $update_username = '';
        $extrachar = random_string('alnum', 5);
        if($get_user){
          $update_username = $username.$extrachar;
        }else{
          $update_username = $username;
        }
        
        if($update_username){
          $username_length = strlen($update_username);
          if($username_length < 6){
            $extrachar = random_string('alnum', 5);
            $update_username = $update_username.$extrachar;
          }
        }

        if($update_username){
            echo json_encode(array('username'=>$update_username));
        } else {
            echo json_encode(array('username'=>'none'));
        }
          
      }else{
        echo json_encode(array('username'=>'none'));
      }
      
    }

    public function users_list(){
      $this->check_login();
      $type = (isset($_GET['type'])) ? $_GET['type'] : '';
      $title = (isset($_GET['title'])) ? $_GET['title'] : '';
      $data['admin_theme'] = $this->admin_theme;
      $data['type'] = $type;
      $data['title'] = $title;
      // $this->load->view('admin/'.$this->admin_theme.'/'.$type.'_list', $data);
      $this->load->view('admin/'.$this->admin_theme.'/application_users', $data);
    }

    public function manage_user(){
      // echo "string";die();
      $this->check_login();
      $data_type = $this->input->get('type');
      $data_id = $this->input->get('id');
      if($data_id){
        $data['data_id'] = base64_decode($data_id);
        $data['data_type'] = $data_type;
        $data_details = $this->aauth->get_user(base64_decode($data_id));
        $data['data_details'] = $data_details;
      }
      $data['type'] = $data_type;
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $this->input->post('email');
        $username = $this->input->post('name');
        $user_phone = $this->input->post('user_phone');
        $password = $this->input->post('password');
        $user_group = $this->input->post('usergroup');
        $edit_data_id = $this->input->post('data_id');
        if($edit_data_id){
          if (!empty($email && $password)) {
            $update = $this->aauth->update_user($edit_data_id, $email, $password, $username,$user_phone);
            $updatepassword_data['password'] = $password;
            // echo $edit_data_id;
            // echo "<br>";
            // print_r($updatepassword_data);
            // echo "<br> update: $update <br> usergroup: $user_group";
            // die();
            $this->UserModel->update_data($edit_data_id, 'aauth_users', $updatepassword_data);
            if($update && $user_group){
              $this->aauth->remove_member($edit_data_id,$user_group);
              $add_member = $this->aauth->add_member($edit_data_id,$user_group);
              $this->aauth->set_user_var('name',$username,$edit_data_id);
              if($user_group == 'designer'){
                $this->aauth->set_user_var('designer_type','in_house',$edit_data_id);
              }
              $this->session->set_flashdata('info', 1);
              $this->session->set_flashdata('message',  'User Updated Successfully!');
              redirect('admin/app_users_list?type='.$user_group);
            }else{
              // echo "coming here";die();
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message', 'Failed to Update.');
              redirect('admin/app_users_list?type='.$user_group);
            }
          }else{
             // echo "coming here2";die();
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/app_users_list?type='.$user_group);
          }
        }
        if (!empty($email && $password)) {
          $user_id = $this->aauth->create_user($email, $password, $user_phone, 0,0,$username);
          // echo "<pre>";
          // $err = $this->aauth->print_errors();
          // print_r($err);
          // echo "</pre>";
          // die();
          $password_data['password'] = $password;
          $this->UserModel->update_data($user_id, 'aauth_users', $password_data);
          if($user_id && $user_group){
            $add_member = $this->aauth->add_member($user_id,$user_group);
            $this->aauth->set_user_var('name',$username,$user_id);
            if($user_group == 'designer'){
              $this->aauth->set_user_var('designer_type','in_house',$user_id);
            }
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'User Added Successfully!');
            redirect('admin/app_users_list?type='.$user_group);
          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', 'User Already exsist');
            redirect('admin/app_users_list?type='.$user_group);
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Add!');
          redirect('admin/app_users_list?type='.$user_group);
        }
      }
      $data['admin_theme'] = $this->admin_theme;
      $this->load->view('admin/'.$this->admin_theme.'/manage_user', $data);
    }

    public function ajax_ban() {
      $user_id = $this->input->post('data_id');
      $status = $this->aauth->ban_user($user_id);
      echo json_encode(array('data_id'=>$user_id,'status'=>($status)?'1':'0'));
    }

    public function ajax_unban() {
      $user_id = $this->input->post('data_id');
      $status = $this->aauth->unban_user($user_id);
      echo json_encode(array('data_id'=>$user_id,'status'=>($status)?'1':'0'));
    }

    public function adduser(){
      $data['site_theme'] = $this->site_theme;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $this->input->post('email');
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            if (!empty($email && $password)) {
                $user_id = $this->aauth->create_user($email, $password);
                $this->db->insert('user', array('id' => $user_id));
                $this->aauth->info('Registration successful. Please check inbox for verification email.');
            } else {
                $this->aauth->error('Registartion Unsuccessfull', 'TRUE');
            }
            $data['admin_theme'] = $this->admin_theme;
            $this->load->view('admin/'.$this->admin_theme.'/login', $data);
        } else {
            redirect('');
        }
    }
    public function addsubscriber()
    {
        $data['site_theme'] = $this->site_theme;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $this->input->post('email');
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            if (!empty($email && $password)) {
                $user_id = $this->aauth->create_user($email, $password);
                $this->db->insert('user', array('id' => $user_id));
                $this->aauth->info('Registration successful. Please check inbox for verification email.');
            } else {
                $this->aauth->error('Registartion Unsuccessfull', 'TRUE');
            }
            $data['admin_theme'] = $this->admin_theme;
            $this->load->view('admin/'.$this->admin_theme.'/login', $data);
        } else {
            redirect('');
        }
    }

    public function forgotPassword()
    {
        // $data['site_theme'] = $this->site_theme;
     if ($_SERVER['REQUEST_METHOD'] == 'POST') {
         $email = $this->input->post('email');
         $user_id = $this->aauth->get_user_id($email);
         if($user_id){
          $this->aauth->remind_password($email,$user_id,$subdomain);
          // echo "sent = $sent";
          // die();
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message','A link to reset your password was sent to your email.');
          redirect('forgotPassword');
         }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message','The email you have entered is not registered with us.');
          redirect('forgotPassword');
         }
         // $this->aauth->remind_password($email);
         // $this->aauth->info('If your email is registered. A link to reset will be sent to your email.', 'TRUE');
         redirect('admin/forgotPassword');
     }
        $data['admin_theme'] = $this->admin_theme;

        $this->load->view('forgot_password', $data);
    }

    public function verifyEmail($user_id, $verification_code)
    {
        if ($this->aauth->verify_user($user_id, $verification_code)) {
            // echo "Email ID verified. Continue to login. continue to <a href='".base_url()."login'>login</a>";
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'You have activated your account successfully.');
            redirect('login');
        } else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to activate your account.');
          redirect('login');
            // echo 'Failed to verify Email ID. Verification code not valid. ';
        }
    }

    public function resetPassword($user_id, $verification_code)
    {
      $query = $this->db->select('*');
      $query = $this->db->where('verification_code', $verification_code);
      $query = $this->db->where('id', $user_id);
      $query = $this->db->from('aauth_users');

      $query = $this->db->get();
      $data['user_id'] = $user_id;
      if($query->num_rows() > 0){
          $this->load->view('admin/reset_password', $data);
      } else {
        $data['verify_error'] = 1;
        $this->load->view('admin/reset_password', $data);
      }
      // echo "coming here";die();
        // if ($this->aauth->reset_password($verification_code)) {
        //     echo 'Your password has been successfully reset and sent to your email ID. Please check your inbox.';
        // } else {
        //     echo 'Failed to reset password. Verification code not valid. ';
        // }
    }

    public function updatePassword()
    {
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $password = $this->input->post('password');
        $repassword = $this->input->post('confirm_password');
        $user_id = $this->input->post('user_id');

        // echo "string";
        $changed = $this->aauth->update_user($user_id, false, $password);
        if($changed){
          $user_data = $this->aauth->get_user($user_id);
          $to = $user_data->email;
          $user_first_name = $user_data->fname;
          $template_id = $this->aauth->get_system_var('successfull_password_reset_mail');
          $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));
          $login =  preg_replace('#^https?://#', '', rtrim(base_url().'login','/'));
          $attr = array(
                        "NAME"=>$user_first_name,
                        "EMAIL"=> $to,
                        "READMOREHOME" => $home_page,
                        "LOGIN" => $login
            );
          $this->aauth->send_sendinblue_mail($template_id, $to, $attr);

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Password Successfully Updated!');
          redirect('login');
        } else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Password Failed to Update!');
          redirect('login');
        }
      }
      // $this->load->view('user_sreset_password', $data);
    }

    public function home()
    {

        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/dashboard', $data);
    }
    public function password_recover()
    {
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/login_password_recover', $data);
    }
    public function user_list()
    {
        $this->check_login();
        $data['h'] = $this->aauth->list_users();
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/user_list', $data);
    }

    public function user_groups()
    {
        $this->check_login();
        $name = $this->input->post('groupname');
        $id = $this->input->post('user_hidden_id');
        $definition = $this->input->post('description');

          if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $query = $this->db->query("select * from aauth_groups where name='".$name."'");
              if($query->num_rows() >0)
                 {
                    $this->session->set_flashdata('error','1');
                    $this->session->set_flashdata('message', 'Duplicate Group name.');
                 }
               else{
                   $name = $this->input->post('groupname');
                   $definition = $this->input->post('description');
                   if (!empty($name && $definition)) {
                       $this->aauth->create_group($name,  $definition);
                       $this->session->set_flashdata('info','1');
                       $this->session->set_flashdata('message', 'User group added successfully');
                   }
                   redirect('admin/user_groups');
                }
             }
         $data['u'] = $this->db->get('aauth_groups');
         $data['admin_theme'] = $this->admin_theme;
         $this->load->view('admin/'.$this->admin_theme.'/user_groups', $data);
    }

    public function get_user_group()
    {
          if($_SERVER['REQUEST_METHOD'] == 'POST'){
              $name = $this->input->post('groupname');
              $id = $this->input->post('user_hidden_id');
              $definition = $this->input->post('description');
                $this->aauth->update_group($id,$name,$definition);
                $this->session->set_flashdata('info','1');
                $this->session->set_flashdata('message', 'User group updated successfully');
                redirect('admin/user_groups');
                 }
                  $data['u'] = $this->db->get('aauth_groups');
                  $id =$_GET['id'];
                  $this->db->select('*');
                  $this->db->where('id',$id);
                  $this->db->from('aauth_groups');
                  $data['get_users'] = $this->db->get();
                  $data['get_users']->result();
      $data['admin_theme'] = $this->admin_theme;
      $this->load->view('admin/'.$this->admin_theme.'/user_groups', $data);
  }

    public function delete_user_group()
    {
        $id = $_GET['id'];
      if($this->aauth->delete_group($id))
      {
        $this->session->set_flashdata('info','1');
        $this->session->set_flashdata('message', 'User group deleted successfully');
      }
      else {
        return false;
      }
      redirect('admin/user_groups');
    }

    public function permission()
    {
        $this->check_login();
        $name = $this->input->post('groupname');
        $id = $this->input->post('permission_hidden_id');
        $definition = $this->input->post('description');
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
          $query = $this->db->query("select * from aauth_perms where name='".$name."'");
            if($query->num_rows() >0)
               {
                  $this->session->set_flashdata('error','1');
                  $this->session->set_flashdata('message', 'Duplicate Permission.');
               }
               else {
            $name = $this->input->post('groupname');
            $definition = $this->input->post('description');
            if (!empty($name && $definition)) {
                $this->aauth->create_perm($name, $definition);
                $this->session->set_flashdata('info','1');
                $this->session->set_flashdata('message', 'Permission added successfully');
            }
            redirect('admin/permission');
        }
      }
        $data['h'] = $this->aauth->list_perms();
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/permission', $data);
    }


    public function get_permission()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $name = $this->input->post('groupname');
            $id = $this->input->post('permission_hidden_id');
            $definition = $this->input->post('description');
            $this->aauth->update_perm($id,$name,$definition);
            $this->session->set_flashdata('info','1');
            $this->session->set_flashdata('message', 'Permission updated successfully');
            redirect('admin/permission');
        }
        $data['h'] = $this->aauth->list_perms();
        $id =$_GET['id'];
        $this->db->select('*');
        $this->db->where('id',$id);
        $this->db->from('aauth_perms');
        $data['get_perm'] = $this->db->get();
        $data['get_perm']->result();
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/permission', $data);
    }

    public function delete_permission()
    {
        $id = $_GET['id'];
      if($this->aauth->delete_perm($id))
      {
        $this->session->set_flashdata('info','1');
        $this->session->set_flashdata('message', 'Permission deleted successfully');
      }
      else {
        return false;
      }
      redirect('admin/permission');
    }

    public function assign_permission()
    {
        $this->check_login();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $perm_par = $this->input->post('permission[]');
            $group_id = $this->input->post('id');
            $query = $this->db->query("select perm_id from aauth_perm_to_group where group_id='".$group_id."'");
            $permission=$query->result();
              if($query->num_rows() >0)
              {
                  foreach ($permission as $item) {
                    $this->aauth->deny_group($group_id, $item->perm_id);
               }
              }
            foreach ($perm_par as $item) {
                $this->aauth->allow_group($group_id, $item);
               }
               $this->session->set_flashdata('info','1');
               $this->session->set_flashdata('message', 'Permission assigned successfully');
            redirect('admin/user_groups');
        }
        $id = $_GET['id'];
        $data['group_name'] = $this->aauth->get_group_name($id);
        $this->db->select('perm_id');
        $this->db->from('aauth_perm_to_group');
        $this->db->where('group_id', $id);
        $query = $this->db->get();
        $data['permission_to_group'] = $query->result();
        $data['permission_list'] = $this->aauth->list_perms();
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/assign_user_permission', $data);
    }
    public function reset()
    {
        $this->check_login();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $repassword = $this->input->post('repassword');
            if (!empty($password && $repassword)) {
                $id = $this->aauth->get_user_id();
                $this->aauth->update_user($id, false, $password, false);
            }
            redirect('admin/home/user_profile');
        }
        $this->user_profile();
    }
    //This fun
    public function assigned_permission()
    {
        $this->check_login();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $permission = $this->input->post('permission[]');
            $arr = $permission;
            foreach ($permission as $item) {
            $this->aauth->allow_group();
        }
            if (!empty($password && $repassword)) {
                $id = $this->aauth->get_user_id();
                $this->aauth->update_user($id, false, $password, false);
            }
            redirect('admin/home/user_profile');
        }
        $this->user_profile();
    }
    public function logout()
    {
        $this->aauth->logout();
        redirect('login');
    }
}
