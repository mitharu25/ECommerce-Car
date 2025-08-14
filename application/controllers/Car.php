<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Car extends CI_Controller {
    public function __construct()
	{
		parent::__construct();
        if(! $this->session->userdata('Username')) redirect(base_url());
        if($this->session->userdata('Usertype')=='Member') redirect(base_url());
        $this->load->model('Car_model');
        $this->load->model('Brand_model');
        $this->load->model('Type_model');
        $this->load->library('form_validation');
	}

    public function index()
    {
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('car/car_list', $data);
    }

    public function add(){
        $this->load->model('Car_model');
        $data['values'] = $this->Car_model->get_values();
        $data['values2'] = $this->Car_model->get_values2();

        $this->load->view('car/car_form', $data);
    }

    private function upload()
    {
        $config['upload_path']      = './uploads/car';
        $config['allowed_types']    = 'gif|jpg|png';
        $config['max_size']         = '10000';
        $config['max_width']        = '102400';
        $config['max_height']       = '768000';

        $this->load->library('upload', $config);
        return $this->upload->do_upload('Photo');
    }

    public function submit()
    {
        $foto = $this->session->userdata('Photo');
        if($this->input->post('kirim')){
            if($this->upload()){    
                $nama =  $this->upload->data('file_name');
                $data = array(
                    'Name_Car' => $this->input->post('Name_Car'),
                    'Brand' => $this->input->post('Brand'),
                    'Type' => $this->input->post('Type'),
                    'Model' => $this->input->post('Model'),
                    'Body_Style' => $this->input->post('Body_Style'),
                    'Engine' => $this->input->post('Engine'),
                    'Energy' => $this->input->post('Energy'),
                    'Cost' => $this->input->post('Cost'),
                    'Photo' => $nama
                );
                $this->Car_model->insert($data);
                $this->session->set_flashdata('msg', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Car successfully added !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			    </div>');
            } else {
                $data = array(
                    'Name_Car' => $this->input->post('Name_Car'),
                    'Brand' => $this->input->post('Brand'),
                    'Type' => $this->input->post('Type'),
                    'Model' => $this->input->post('Model'),
                    'Body_Style' => $this->input->post('Body_Style'),
                    'Engine' => $this->input->post('Engine'),
                    'Energy' => $this->input->post('Energy'),
                    'Cost' => $this->input->post('Cost'),
                    'Photo' => 'default.png'
                );
                $this->Car_model->insert($data);
            }    
        }
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2(); 
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $this->load->view('car/car_list', $data);
	}

    public function edit($id){
        if($this->input->post('submit')) {
			$this->Car_model->update($id);
			if($this->db->affected_rows() > 0) {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Car successfully updated !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			} else {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Car update failed</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			}
			redirect('car');
		}

        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['brand']=$this->Brand_model->read(); 
        $data['types']=$this->Type_model->read(); 
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2(); 
        $data['car']=$this->Car_model->read_by($id);
		$this->load->view('car/car_edit',$data);
    }

    public function delete($id)
	{
		$this->Car_model->delete($id);
		if($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Car successfully deleted !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		} else {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Car delete failed !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		}
		redirect('car');
	}

    public function changephoto($id)
    {
        $data['error']='';
        if($this->input->post('upload')) {
            if($this->upload()) {
                $this->Car_model->changephoto($this->upload->data('file_name'), $id); 
                $this->session->set_flashdata('msg', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Photo successfully updated !</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
              redirect('car');
            } else $data['error'] = $this->upload->display_errors();
        }
		$data['car']=$this->Car_model->read_by($id);
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();        
        $this->load->view('car/car_upload', $data);
    }

    public function stok($id)
    {
        if($this->input->post('submit')) {
			$this->Car_model->stok($id);
			if($this->db->affected_rows() > 0) {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Stock successfully added !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			} else {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Stock add failed</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			}
			redirect('car');
		}
        $data['car']=$this->Car_model->read_by($id);
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2(); 
        $this->load->view('car/car_stock', $data);
    }
}