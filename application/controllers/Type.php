<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Type extends CI_Controller {
    public function __construct()
	{
		parent::__construct();
		if(! $this->session->userdata('Username')) redirect(base_url());
        if($this->session->userdata('Usertype')=='Member') redirect(base_url());
		$this->load->model('Type_model');
		$this->load->model('Car_model');
	}

	public function index()
	{
		$data['types']=$this->Type_model->read();
		$data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
		$this->load->view('type/type_list',$data);
	}

    public function add()
	{
		if($this->input->post('submit')) {
			$this->Type_model->create();
			if($this->db->affected_rows() > 0) {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Type successfully added !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			} else {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Type add failed !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			}
			redirect('type');
		}
		$data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
		$this->load->view('type/type_form',$data);
	}
	
	public function edit($id)
	{
		
		if($this->input->post('submit')){
			$this->Type_model->update($id);
			if($this->db->affected_rows() > 0) {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Type successfully updated !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			} else {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Type update failed</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			}
			redirect('type');
		}
		$data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
		$data['types']=$this->Type_model->read_by($id);
		$this->load->view('type/type_form',$data);
	}
	
	public function delete($id)
	{
		$this->Type_model->delete($id);
		if($this->db->affected_rows() > 0){
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Type successfully deleted !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			} else {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Type delete failed !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			}
		redirect('type');
	}
}