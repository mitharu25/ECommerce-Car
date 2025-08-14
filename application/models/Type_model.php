<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Type_model extends CI_Model {
    public function create()
    {
        $data = array (
            'Name_Type' => $this->input->post('Name_Type'),
        );
        $this->db->insert('type',$data);
    }
    
    public function read()
	{
		$query=$this->db->get('type');
        return $query->result();
	}

    public function read_by($id)
	{
        $this->db->where('Type_Id',$id);
		$query=$this->db->get('type');
        return $query->row();
	}
	
	public function update($id)
	{
		$data = array	(
			'Name_Type' => $this->input->post('Name_Type')
		);
		$this->db->where('Type_Id',$id);
		$this->db->update('type',$data);
	}
	
	public function delete($id)
	{
		$this->db->where('Type_Id',$id);
		$this->db->delete('type');
	}
}