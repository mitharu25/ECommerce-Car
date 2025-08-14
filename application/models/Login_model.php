<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {

    public function getuser($username)
    {
        $this->db->where('Username',$username);
        return $this->db->get('user')->row();
    }

    public function create()
    {
        $data = array (
            'Fullname' => $this->input->post('Fullname'),
            'Phone' => $this->input->post('Phone'),
            'Email' => $this->input->post('Email'),
            'Country' => $this->input->post('Country'),
            'Address' => $this->input->post('Address'),
            'Username' => $this->input->post('Username'),
            'Password' => password_hash($this->input->post('Password'), PASSWORD_DEFAULT),
            'Usertype' => "Member"
        );
        $this->db->insert('user',$data);
    }
}