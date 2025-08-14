<?php
class Order_model extends CI_Model {
    public function get_all_complaints() {
        $query=$this->db->get('order');
        return $query->result();
    }

    public function read_by($id)
	{
        $this->db->where('Id_Car',$id);
		$query=$this->db->get('car');
        return $query->row();
	}

    public function getComboBoxData() {
        $query = $this->db->get('user');
        return $query->result_array();
    }

    public function getDataByName($name) {
        $query = $this->db->get_where('user', array('Fullname' => $name));
        return $query->row();
    }

    public function create()
    {
        $data = array (
            'Car' => $this->input->post('Car'),
            'Color' => $this->input->post('Color'),
            'Name_Order' => $this->input->post('Name_Order'),
            'Phone' => $this->input->post('Phone'),
            'Email' => $this->input->post('Email'),
            'Country' => $this->input->post('Country'),
            'Address' => $this->input->post('Address'),
            'Payment' => $this->input->post('payment'),
            'unpaid' => $this->input->post('unpaid'),
            'Bank' => $this->input->post('bank'),
            'Total_Cost' => $this->input->post('total')
        );
        $this->db->insert('order',$data);
    }

    public function delete($id)
    {
        $this->db->where('Id_Order',$id);
        $this->db->delete('order');
    }

    public function paided($id)
    {
        $data = array (
            'Paid' => 1
        );
        $this->db->where('Id_Order',$id);
        $this->db->update('order',$data);
    }

    public function unpaided($id)
    {
        $data = array (
            'unpaid' => 1
        );
        $this->db->where('Id_Order',$id);
        $this->db->update('order',$data);
    }

    public function verify($id)
    {
        $data = array (
            'Status' => "Verified"
        );
        $this->db->where('Id_Order',$id);
        $this->db->update('order',$data);
    }

    public function remove($id)
	{
		$data = array	(
			'View' => 'unTampil'
		);
		$this->db->where('Id_Order',$id);
		$this->db->update('order',$data);
	}
}