<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
    public function __construct()
	{
		parent::__construct();
		if(! $this->session->userdata('Username')) redirect(base_url());
        if($this->session->userdata('Usertype')=='Member') redirect(base_url());
		$this->load->model('User_model');
		$this->load->model('Car_model');
	}

	public function index()
	{
		$data['users']=$this->User_model->read();
		$data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
		$this->load->view('userapk/user_list',$data);
	}

    public function add()
	{
		if($this->input->post('submit')) {
			$this->User_model->create();
			if($this->db->affected_rows() > 0) {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>User successfully added !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			} else {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>User update failed !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			}
			redirect('user');
		}
		$data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
		$this->load->view('userapk/user_form', $data);
	}

	public function edit($id)
	{
		if($this->input->post('submit')) {
			$this->User_model->update($id);
			if($this->db->affected_rows() > 0) {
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
			redirect('user');
		}
		$this->load->model('Car_model');
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
		$data['user']=$this->User_model->read_by($id);
		$this->load->view('userapk/user_edit',$data);
	}

	public function delete($id)
	{
		$this->User_model->delete($id);
		if($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>User successfully deleted !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		} else {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>User delete failed !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		}
		redirect('user');
	}

	public function resetpass($id)
    {
		$this->User_model->reset($id);
        if($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Reset password successfull !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		} else {
			$this->session->set_flashdata('msg','<div class="alert alert-danger"><strong>Reset password failed !</strong></div>');
		}
		redirect('user');
    }
}