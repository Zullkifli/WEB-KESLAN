<?php
class select_satker extends CI_Model
{
    function __construct()
    {
        // Call the Model constructor  
        parent::__construct();
    }
    //we will use the select function  
    public function select_satker()
    {
        //data is retrive from this query  
        $query = $this->db->get('satker');
        return $query;
    }
}
