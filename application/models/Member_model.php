<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member_model extends CI_Model {
    public function create()
    {
        $data = array (
            'Fullname' => $this->input->post('Fullname'),
            'Phone' => $this->input->post('Phone'),
            'Email' => $this->input->post('Email'),
            'Username' => $this->input->post('Username'),
            'Password' => password_hash($this->input->post('Password'), PASSWORD_DEFAULT),
            'Usertype' => $this->input->post('Usertype')
        );
        $this->db->insert('user',$data);
    }

    public function getuser($username)
    {
        $this->db->where('Username',$username);
        return $this->db->get('user')->row();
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
            'Username' => $this->input->post('Username')
        );
        $this->db->where('Id_User',$id);
        $this->db->update('user',$data);
    }

    public function changephoto($photo)
    {
        if($this->session->userdata('Photo') !== 'default.png')
            unlink('./uploads/user/'.$this->session->userdata('Photo')); // menghapus foto lama
        
        $this->db->set('Photo', $photo);
        $this->db->where('Username', $this->session->userdata('Username'));
        return $this->db->update('user');
    }

    public function changepass()
    {
        $this->db->set('Password', password_hash($this->input->post('newpassword'), PASSWORD_DEFAULT));
        $this->db->where('Username', $this->session->userdata('Username'));
        return $this->db->update('user');
    }
}