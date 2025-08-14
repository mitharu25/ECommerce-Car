<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dash extends CI_Controller {

    public function __construct()
	{
		parent::__construct();
        if(! $this->session->userdata('Username')) redirect(base_url());
        $this->load->model('Dash_model');
        $this->load->model('Car_model');
        $this->load->model('Order_model');
	}

    public function about(){
        $this->load->model('Car_model');
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('about', $data);
    }

    public function profil(){
        $this->load->model('Car_model');
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();

        $data['history'] = $this->Dash_model->get_all_complaints($this->session->userdata('Fullname'));
        $this->load->view('profil', $data);
    }

    public function car($id){
        $this->load->model('Car_model');
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();

        $data['photo']=$this->Dash_model->read_photo($id);
        $data['cars']=$this->Dash_model->read_by($id);
        $this->load->view('buy_car', $data);
    }

    public function cartype($id){
        $this->load->model('Car_model');
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();

        $data['photo']=$this->Dash_model->read_photo2();
        $data['cars']=$this->Dash_model->read_by2($id);
        $this->load->view('buy_car_type', $data);
    }

    public function ordered($id){
        if($this->input->post('submit')) {
			$this->Order_model->create();
            redirect('dash/success');
		}
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();

        $data['databaseData'] = $this->Order_model->getComboBoxData();
        $data['car']=$this->Order_model->read_by($id);
        $this->load->view('order/order_form_member', $data);        
    }

    public function success(){
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('order/success', $data);        
    }
}