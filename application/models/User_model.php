<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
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
            'Usertype' => $this->input->post('Usertype')
        );
        $this->db->insert('user',$data);
    }
    
    public function read()
	{
		$query=$this->db->get('user');
        return $query->result();
	}

    public function read_by($userid)
	{
        $this->db->where('Id_User',$userid);
		$query=$this->db->get('user');
        return $query->row();
	}

    public function update($id)
    {
        $data = array (
            'Fullname' => $this->input->post('Fullname'),
            'Phone' => $this->input->post('Phone'),
            'Email' => $this->input->post('Email'),
            'Country' => $this->input->post('Country'),
            'Address' => $this->input->post('Address'),
            'Username' => $this->input->post('Username'),
            'Password' => password_hash($this->input->post('Password'), PASSWORD_DEFAULT),
            'Usertype' => $this->input->post('Usertype')
        );
        $this->db->where('Id_User',$id);
        $this->db->update('user',$data);
    }

    public function delete($id)
    {
        $this->db->where('Id_User',$id);
        $this->db->delete('user');
    }

    public function reset($id)
    {
        $this->db->set('Password', password_hash($this->db->where('Id_User',$id)->get('user')->row('Usertype'), PASSWORD_DEFAULT));
        $this->db->where('Id_User', $id);
        return $this->db->update('user');
    }
}