<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Package_model extends CRUD_model
{
    public function __construct()
    {
    	parent::__construct();
        $this->table_name = "packages";
        $this->field = "id";
    }

    function get_membership($mem_id, $type)
    {
    	$this->db->select()
    	->from('memberships mship')
    	->join('packages pkgs', 'pkgs.id = mship.mem_package_id')
    	->where('mem_id', $mem_id)
    	->where('pkg_mem_type', $type);
    	$query = $this->db->get();
    	return $query->row();
    }

    function get_memberships($mem_id)
    {
    	$this->db->select()
    	->from('memberships mship')
    	->join('packages pkgs', 'pkgs.id = mship.mem_package_id')
    	->where('mem_id', $mem_id);
    	$query = $this->db->get();
    	return $query->result();
    }
}
?>

