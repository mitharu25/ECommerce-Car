<?php
class Brand_model extends CI_Model {

    public function get_all_complaints() {
        $query=$this->db->get('brand');
        return $query->result();
    }

    public function changephoto($photo, $id)
    {
        $this->db->select('Photo');
        $this->db->from('brand');
        $this->db->where('Id_Brand', $id);
        $query = $this->db->get();
        $Bphoto = $query->row()->Photo;

        if($Bphoto !== 'default.png')
        unlink('./uploads/brand/'.$Bphoto);

        $this->db->set('Photo', $photo);
        $this->db->where('Id_Brand',$id);
        return $this->db->update('brand');
    }

    public function insert($data) {
        $this->db->insert('brand', $data);
    }

    public function read()
	{
		$query=$this->db->get('brand');
        return $query->result();
	}

    public function read_by($id)
	{
        $this->db->where('Id_Brand',$id);
		$query=$this->db->get('brand');
        return $query->row();
	}

    public function validation()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_rules('Name_Brand', 'Nama Brand', 'required');
        $this->form_validation->set_rules('Photo', 'foto', 'required');

        if($this->form_validation->run())
            return TRUE;
        else
            return FALSE;
    }   

    public function update($id)
    {
        $data = array (
            'Name_Brand' => $this->input->post('Name_Brand')
        );
        $this->db->where('Id_Brand',$id);
        $this->db->update('brand',$data);
    }

    public function delete($id)
    {
        $this->db->where('Id_Brand',$id);
        $this->db->delete('brand');
    }
}