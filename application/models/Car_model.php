<?php
class Car_model extends CI_Model {
    public function get_values() {
        $query = $this->db->get('brand'); 
        return $query->result_array();
    }

    public function get_values2() {
        $query = $this->db->get('type'); 
        return $query->result_array();
    }

    public function get_all_complaints() {
        $query=$this->db->get('car');
        return $query->result();
    }

    public function read()
	{
		$query=$this->db->get('car');
        return $query->result();
	}

    public function read_by($id)
	{
        $this->db->where('Id_Car',$id);
		$query=$this->db->get('car');
        return $query->row();
	}

    public function insert($data) {
        $this->db->insert('car', $data);
    }

    public function validation()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_rules('Name_Car', 'Nama Car', 'required');
        $this->form_validation->set_rules('Brand', 'Nama Brand', 'required');
        $this->form_validation->set_rules('Type', 'Nama Type', 'required');
        $this->form_validation->set_rules('Model', 'Nama Model', 'required');
        $this->form_validation->set_rules('Body_Style', 'Nama Body Style', 'required');
        $this->form_validation->set_rules('Engine', 'Nama Engine', 'required');
        $this->form_validation->set_rules('Energy', 'Nama Energy', 'required');
        $this->form_validation->set_rules('Cost', 'Nama Cost', 'required');
        $this->form_validation->set_rules('Photo', 'foto', 'required');

        if($this->form_validation->run())
            return TRUE;
        else
            return FALSE;
    }   

    public function get_data_by_id($id) {
        $query = $this->db->get_where('brand', array('Id_Brand' => $id)); 
        return $query->row_array();
    }

    public function update($id)
    {
        $data = array (
            'Name_Car' => $this->input->post('Name_Car'),
            'Brand' => $this->input->post('Brand'),
            'Type' => $this->input->post('Type'),
            'Model' => $this->input->post('Model'),
            'Body_Style' => $this->input->post('Body_Style'),
            'Engine' => $this->input->post('Engine'),
            'Energy' => $this->input->post('Energy'),
            'Cost' => $this->input->post('Cost'),
            'Stock' => $this->input->post('Stock')
        );
        $this->db->where('Id_Car',$id);
        $this->db->update('car',$data);
    }

    public function delete($id)
    {
        $this->db->where('Id_Car',$id);
        $this->db->delete('Car');
    }

    public function changephoto($photo, $id)
    {
        $this->db->select('Photo');
        $this->db->from('car');
        $this->db->where('Id_Car', $id);
        $query = $this->db->get();
        $Cphoto = $query->row()->Photo;

        if($Cphoto !== 'default.png')
        unlink('./uploads/car/'.$Cphoto);

        $this->db->set('Photo', $photo);
        $this->db->where('Id_Car',$id);
        return $this->db->update('car');
    }

    public function stok($id)
    {
        $data = array (
            'Stock' => $this->input->post('total')
        );
        $this->db->where('Id_Car',$id);
        $this->db->update('car',$data);
    }
}
?>
