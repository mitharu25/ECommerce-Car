<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order extends CI_Controller {
    public function __construct()
	{
		parent::__construct();
        if(! $this->session->userdata('Username')) redirect(base_url());
        if($this->session->userdata('Usertype')=='Member') redirect(base_url());
        $this->load->model('Car_model');
        $this->load->model('Order_model');
	}

    public function index(){
        $data['complaints'] = $this->Order_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('order/order_list', $data);        
    }

    public function success(){
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('order/success', $data);        
    }

    public function ordered($id){
        if($this->input->post('submit')) {
			$this->Order_model->create();
            redirect('order/success');
		}
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();

        $data['databaseData'] = $this->Order_model->getComboBoxData();
        $data['car']=$this->Order_model->read_by($id);
        $this->load->view('order/order_form', $data);        
    }

    public function get_data_by_name() {
        $selectedOption = $this->input->post('selectedOption');
        $data = $this->Order_model->getDataByName($selectedOption);
        echo json_encode($data);
    }

    public function delete($id)
	{
		$this->Order_model->delete($id);
		if($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Order successfully deleted !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		} else {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Order delete failed !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		}
		redirect('order');
	}

    public function paid($id){
        $this->Order_model->paided($id);
		if($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Paid successfully updated !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		} else {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Paid delete failed !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		}
		redirect('order');
    }

    public function unpaid($id){
        $this->Order_model->unpaided($id);
		if($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Unpaid successfully updated !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		} else {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Unpaid delete failed !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		}
		redirect('order');
    }

    public function verify($id){
        $this->Order_model->verify($id);
		if($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Verify Complete !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		} else {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Verify failed !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		}
		redirect('order');
    }

	public function remove($id)
	{
		$this->Order_model->remove($id);
		if($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Order Successfully Removed !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		} else {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Order Failed Remove !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		}
		redirect('order');
		$data['complaints'] = $this->Order_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('order/order_list', $data);     
	}
}