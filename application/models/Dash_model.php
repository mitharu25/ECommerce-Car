<?php
class Dash_model extends CI_Model {
    public function get_all_complaints($id) {
        $this->db->where('Name_Order', $id);
		$query=$this->db->get('order');
        return $query->result();
    }

    public function read_by($id)
	{
        $this->db->where('Brand',$id);
		$query=$this->db->get('car');
        return $query->result();
	}

    public function read_by2($id)
	{
        $this->db->where('Type',$id);
		$query=$this->db->get('car');
        return $query->result();
	}

    public function read_photo($id)
	{
        $this->db->where('Name_Brand',$id);
		$query=$this->db->get('brand');
        return $query->result();
	}

    public function read_photo2()
	{
        // $this->db->select('car.Brand, brand.Photo');
        // $this->db->from('car');
        // $this->db->join('brand', 'car.Brand = brand.Name_Brand', 'inner');
        // $query = $this->db->get();

        // if ($query->num_rows() > 0) {
        //     foreach ($query->result() as $row) {
        //         echo 'Brand: ' . $row->Brand;
        //         echo ', Photo: ' . $row->Photo;
        //         echo '<br>';
        //     }
        // }

        return $this->db->select('car.Name_Car, brand.Photo')
        ->from('car')
        ->join('brand', 'car.Brand = brand.Name_Brand', 'inner')
        ->get()
        ->result();
    }
}