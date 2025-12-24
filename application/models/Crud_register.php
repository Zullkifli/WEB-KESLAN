<?php
class Crud_register extends CI_Model
{
    function saverecords($input)
    {
        $this->db->insert('admin', $input);
        return true;
    }

    public function getOldPassword($id_user) {
	$this->db->select('password');
	$this->db->from('admin');
	$this->db->where('id_user', $id_user);
	return $this->db->get()->result();
    }

    public function changePassword($newPassword, $id_user) {
    	$this->db->set('password', $newPassword);
	$this->db->where('id_user', $id_user);
	$this->db->update('admin');

	return true;
    }
}
