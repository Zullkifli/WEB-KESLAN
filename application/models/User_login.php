<?php
class user_login extends CI_Model
{
    function __construct()
    {
        // Call the Model constructor  
        parent::__construct();
    }
    //we will use the select function  
    public function user_login($username)
    {
        //data is retrive from this query  
        $sql = "SELECT * FROM admin WHERE username = '$username'";
        $query = $this->db->query($sql);
        foreach($query->result_array() as $row){
            return $row;
        }
    }

    public function satker($idsatker)
    {
        $sql = "SELECT * FROM satker WHERE id_satker = '$idsatker'";
        $query = $this->db->query($sql);
        foreach($query->result_array() as $row){
            return $row;
        }
    }
}
