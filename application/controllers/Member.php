<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member extends CI_Controller {
    public function __construct()
	{
		parent::__construct();
        $this->load->model('Member_model');
        $this->load->model('Car_model');
	}

    public function edit($id)
	{
		if($this->input->post('submit')) {
			$this->Member_model->update($id);
			if($this->db->affected_rows() > 0) {
                $this->session->set_userdata('Fullname',$this->input->post('Fullname'));
                $this->session->set_userdata('Phone',$this->input->post('Phone'));
                $this->session->set_userdata('Email',$this->input->post('Email'));
                $this->session->set_userdata('Username',$this->input->post('Username'));
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>User successfully updated !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			} else {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>User update failed</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			}
			redirect('dash/profil');
		}
		$data['member']=$this->Member_model->read_by($id);
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
		$this->load->view('userapk/member_edit',$data);
	}

    public function changephoto()
    {
        if(! $this->session->userdata('Username')) redirect('login/login'); //filter LOGIN
        $data['error']='';
        if($this->input->post('upload')) {
            if($this->upload()) {
                $this->Member_model->changephoto($this->upload->data('file_name')); // ubah data foto di database
                $this->session->set_userdata('Photo',$this->upload->data('file_name')); // update data session
                $this->session->set_flashdata('msg', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Photo successfull changed !</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>'); // pesan sukses
            } else $data['error'] = $this->upload->display_errors();
        }
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('userapk/member_upload', $data);
    }

    private function upload()
    {
        $config['upload_path']      = './uploads/user';
        $config['allowed_types']    = 'gif|jpg|png';
        $config['max_size']         = '10000';
        $config['max_width']        = '102400';
        $config['max_height']       = '768000';

        $this->load->library('upload', $config);
        return $this->upload->do_upload('photo');
    }

    public function changepass()
    {
        if(! $this->session->userdata('Username')) redirect('login/login'); //filter LOGIN
        if($this->input->post('change')) {
            $change=$this->Member_model->getuser($this->session->userdata('Username'));
            if(password_verify($this->input->post('oldpassword'), $change->Password)) {
                if($this->Member_model->changepass())
                   $this->session->set_flashdata('msg', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                   <strong>Password successfully changed !</strong>
                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                 </div>');
                else
                $this->session->set_flashdata('msg', '<div class="alert alert-danger"><strong>Password change failed !</strong></div>');
            }   else  {
                $this->session->set_flashdata('msg', '<div class="alert alert-danger"><strong>Password change failed !</strong></div>');
            }
        }
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('userapk/member_pass', $data);
    }
}