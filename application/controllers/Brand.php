<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand extends CI_Controller {
    public function __construct()
	{
		parent::__construct();
        if(! $this->session->userdata('Username')) redirect(base_url());
        if($this->session->userdata('Usertype')=='Member') redirect(base_url());
		$this->load->model('Brand_model');
        $this->load->model('Car_model');
        $this->load->library('form_validation');
	}

	public function index()
	{
		$data['complaints'] = $this->Brand_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('brand/brand_list', $data);
	}

    public function add()
	{
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
		$this->load->view('brand/brand_form', $data);
	}

	private function upload()
    {
        $config['upload_path']      = './uploads/brand';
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
                    'Name_Brand' => $this->input->post('Name_Brand'),
                    'Photo' => $nama
                );
                $this->Brand_model->insert($data);
                $this->session->set_flashdata('msg', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Brand successfully added !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			    </div>');
            } else {
                $data = array(
                    'Name_Brand' => $this->input->post('Name_Brand'),
                    'Photo' => 'default.png'
                );
                $this->Brand_model->insert($data);
            }    
            redirect('brand');
        }
        $data['complaints'] = $this->Brand_model->get_all_complaints();
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('brand/brand_list', $data);
	}

    public function edit($id){
        if($this->input->post('submit')) {
			$this->Brand_model->update($id);
			if($this->db->affected_rows() > 0) {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Brand successfully updated !</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			} else {
				$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
				<strong>Brand update failed</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			  </div>');
			}
			redirect('brand');
		}

        $data['brand']=$this->Brand_model->read_by($id);
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
		$this->load->view('brand/brand_edit',$data);
    }

    public function delete($id)
	{
		$this->Brand_model->delete($id);
		if($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Brand successfully deleted !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		} else {
			$this->session->set_flashdata('msg','<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>Brand delete failed !</strong>
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		  </div>');
		}
		redirect('brand');
	}

    public function changephoto($id)
    {
        $data['error']='';
        if($this->input->post('upload')) {
            if($this->upload()) {
                $this->Brand_model->changephoto($this->upload->data('file_name'), $id); 
                $this->session->set_flashdata('msg', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Photo successfully updated !</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>');
              redirect('brand');
            } else $data['error'] = $this->upload->display_errors();
        }
		$data['brand']=$this->Brand_model->read_by($id);
        $data['complaints'] = $this->Car_model->get_all_complaints();
        $data['values'] = $this->Car_model->get_values();
		$data['values2'] = $this->Car_model->get_values2();
        $this->load->view('brand/brand_upload', $data);
    }
}