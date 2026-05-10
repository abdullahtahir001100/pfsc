<?php

class Dashboard extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->isLogged();
        $this->load->model('member_model');
    }
    
    public function index()
    {
        $this->data['pageView'] = ADMIN."/dashboard";
        $this->data['dashboard'] = "1";
        $this->data['total_owners'] = count($this->member_model->get_admin_owners());
        // $this->data['total_owners'] = intval($this->master->num_rows('memberships', array('pkg_mem_type' => 'owner')));
        $this->data['total_sitters'] = count($this->member_model->get_admin_sitters());
        $this->data['total_applications'] = intval($this->member_model->num_rows(array('mem_sitter_application' => 1, 'mem_sitter_verified<>' => 1)));
        $this->data['total_sitter_regs'] = count($this->member_model->get_admin_sitter_regs());
        // $this->data['total_sitters'] = intval($this->master->num_rows('memberships', array('pkg_mem_type' => 'sitter')));

        $this->load->view(ADMIN.'/includes/siteMaster', $this->data);
    }
    
}

?>  