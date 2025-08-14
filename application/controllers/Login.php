<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
	{
		parent::__construct();
        $this->load->model('Login_model');
	}

    public function login()
    {
        if($this->input->post('login') && $this->validation('login')) {
            $login=$this->Login_model->getuser($this->input->post('username'));
            if($login != NULL) {
                if(password_verify($this->input->post('password'), $login->Password)) {
                    $data = array (
                        'Id' => $login->Id_User,
                        'Fullname' => $login->Fullname,
                        'Phone' => $login->Phone,
                        'Email' => $login->Email,
                        'Country' => $login->Country,
                        'Address' => $login->Address,
                        'Username' => $login->Username,
                        'Usertype' => $login->Usertype,
                        'Photo' => $login->Photo
                    );
                    $this->session->set_userdata($data);
                    redirect(base_url());
                }
            }
            $this->session->set_flashdata('msg','<div class="alert alert-danger"><strong>Invalid username or password !</strong></div>');
        } 
        $this->load->view('login/login');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login/login');
    }

    public function validation($type)
    {
        $this->load->library('form_validation');

        if($type=='login') {
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');
        } else {
            $this->form_validation->set_rules('oldpassword', 'oldpassword', 'required');
            $this->form_validation->set_rules('newpassword', 'newpassword', 'required');
        }

        if($this->form_validation->run())
            return TRUE;
        else
            return FALSE;
    }

    public function register()
    {
            if($this->input->post('submit')) {
                $this->Login_model->create();
                if($this->db->affected_rows() > 0) {
                    $this->session->set_flashdata('msg','<div style="color: yellow;"><strong>Register successfully !</strong></div>');
                } else {
                    $this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Register failed !</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>');
                }
                redirect('login/login');
            }
        $this->load->view('login/member');
    }
}