<?php

class Breeds extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->isLogged();
        has_access(7);
        $this->load->model('breed_model');
    }

    public function index() {
        $this->data['enable_datatable'] = TRUE;
        $this->data['pageView'] = ADMIN . '/breeds';
        
        $this->data['rows'] = $this->breed_model->get_rows();
        $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
    }

    function manage() {
        $this->data['enable_editor'] = TRUE;
        $this->data['pageView'] = ADMIN . '/breeds';
        if ($this->input->post()) {
            $vals = $this->input->post();

            $this->breed_model->save($vals, $this->uri->segment(4));
            setMsg('success', 'Breed has been saved successfully.');
            redirect(ADMIN . '/breeds', 'refresh');
            exit;
        }

        $this->data['row'] = $this->breed_model->get_row($this->uri->segment('4'));
        $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
    }

    function delete($id) {
        $id = intval($id);
        has_access(10);
        $this->load->model('pet_model');
        if ($this->pet_model->get_row_where(array('breed_id' => $id))) {
            setMsg('error',"This breed has related pets, It can't be deleted");
            redirect(ADMIN . '/breeds', 'refresh');
            exit;
        }
        $this->breed_model->delete($id);
        setMsg('success', 'Breed has been deleted successfully.');
        redirect(ADMIN . '/breeds', 'refresh');
        exit;
    }
}

?>