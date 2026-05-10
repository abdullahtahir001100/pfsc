<?php

class Owners extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->isLogged();
        has_access(1);
        $this->load->model('member_model');
    }

    public function index()
    {
        $this->data['enable_datatable'] = TRUE;
        $this->data['pageView'] = ADMIN . '/owners';
        $this->data['rows'] = $this->member_model->get_admin_owners();
        $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
    }

    function manage()
    {
        $this->load->model('package_model');

        $this->data['pageView'] = ADMIN . '/owners';
        $this->data['row'] = $this->member_model->getMember($this->uri->segment('4'));
        if ($this->input->post()) {
            $vals = $this->input->post();
            $vals['mem_type']='owner';
            
            if($vals['mem_pswd']!='')
                $vals['mem_pswd'] = doEncode($vals['mem_pswd']);
            else
                unset($vals['mem_pswd']);

            if (($_FILES["mem_image"]["name"] != "")) {
                $image = upload_vfile('mem_image');
                if (!empty($image['file_name'])) 
                {
                    if(!empty($this->data['row']->mem_image))
                        remove_vfile($this->data['row']->mem_image);
                    $vals['mem_image'] = $image['file_name'];
                }
                else
                    exit(strip_tags($image['error']));
            }
            
            
            $this->member_model->save($vals, $this->uri->segment(4));
            setMsg('success', 'Owner has been saved successfully.');
            redirect(ADMIN . '/owners/manage/' . $this->uri->segment(4), 'refresh');
            exit;
        }

        if ($this->data['row'])
            $this->data['pkg_row'] = $this->package_model->get_membership($this->data['row']->mem_id, 'owner');
        
        $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
    }

    function active()
    {
        $mem_id = $this->uri->segment(4);
        $vals['mem_status'] = '1';
        $this->member_model->save($vals, $mem_id);
        setMsg('success', 'Owner has been activated successfully.');
        redirect(ADMIN . '/owners', 'refresh');
    }

    function inactive()
    {
        $mem_id = $this->uri->segment(4);
        $vals['mem_status'] = '0';
        $this->member_model->save($vals, $mem_id);
        setMsg('success', 'Owner has been deactivated successfully.');
        redirect(ADMIN . '/owners', 'refresh');
    }

    function delete()
    {
        $this->remove_file($this->uri->segment(4));
    // $this->remove_member_data($this->uri->segment(4));
        $this->member_model->delete($this->uri->segment('4'));
        $this->master->delete('ref_signups', 'ref_mem_id', $this->uri->segment('4'));
        setMsg('success', 'Owner has been deleted successfully.');
        redirect(ADMIN . '/owners', 'refresh');
    }

    function status()
    {
        echo $this->member_model->changeStatus($this->uri->segment('4'));
    }

    function remove_file($id, $type = '')
    {
        $arr = $this->member_model->getMember($id);
        $filepath = UPLOAD_PATH . "/owners/" . $arr->image;
        $filepath_thumb = UPLOAD_PATH . "/owners/thumb_" . $arr->image;
        $filepath_ico = UPLOAD_PATH . "/owners/ico_" . $arr->image;
        if (is_file($filepath)) {
            unlink($filepath);
        }
        if (is_file($filepath_thumb)) {
            unlink($filepath_thumb);
        }
        if (is_file($filepath_ico)) {
            unlink($filepath_ico);
        }
        return;
    }

    function chats($id = 0)
    {
        $id = intval($id);
        if($this->data['member_row'] = $this->member_model->getMember($id, array('mem_type' => 'owner')))
        {
            $this->load->model('chat_model');
            $this->data['rows'] = $this->chat_model->get_mem_msgs_list($id);
            $this->data['enable_datatable'] = TRUE;
            $this->data['pageView'] = ADMIN . '/chats';
            $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
        }
        else
            show_404();
    }

    function payment_methods($id = 0)
    {
        $id = intval($id);
        if($this->data['member_row'] = $this->member_model->getMember($id, array('mem_type' => 'owner')))
        {
            $this->load->model('payment_methods_model');
            $this->data['rows'] = $this->payment_methods_model->get_methods($id);
            $this->data['enable_datatable'] = TRUE;
            $this->data['pageView'] = ADMIN . '/payment-methods';
            $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
        }
        else
            show_404();
    }

/*function remove_member_data($id) {
$gigs_rows=$this->comic_model->get_gigs(array('mem_id'=>$id));
foreach ($gigs_rows as $key => $gig) {
$this->db->query("delete from `tbl_favorites` where ref_type='gig' and ref_id=".$gig->id);
$thumbpath = UPLOAD_IMAGES . "/gigs/" . $gig->thumbnail;
if (is_file($thumbpath)) {
unlink($thumbpath);
}
foreach ($gig->images as $key => $gimage) {
$filepath = UPLOAD_PATH . "/gigs/" . $gimage->image;
if (is_file($filepath)) {
unlink($filepath);
}
$this->comic_model->delete_image($image->id);
}
$this->comic_model->delete($gig->id);
}
$rows=$this->product_model->get_products(array('mem_id'=>$id));
foreach ($rows as $key => $product) {
$thumbpath = UPLOAD_IMAGES . "/products/" . $product->thumbnail;
if (is_file($thumbpath)) {
unlink($thumbpath);
}
foreach ($product->images as $key => $image) {
$filepath = UPLOAD_PATH . "/products/" . $image->image;
if (is_file($filepath)) {
unlink($filepath);
}
$this->product_model->delete_image($image->id);
}
$this->db->query("delete from `tbl_favorites` where ref_type='product' and ref_id=".$product->id);
$this->product_model->delete($product->id);
}
}*/


    /*** csv export ***/

    function marketing_csv_export(){
        has_access();
        $rows = $this->member_model->get_rows(array('mem_type' => 'owner', 'mem_verified' => 1, 'mem_phone_verified'=> 1, 'email_marketing' => 1));
        if (count($rows) > 0) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=marketing-owners-'.date('Y-m-d').'-'.toSlugUrl($this->data['adminsite_setting']->site_name).'.csv');

            $output = fopen('php://output', 'w');

            fputcsv($output, array('Sr.', 'Name', 'Phone', 'Email'));


            foreach ($rows as $key => $row) {
                $arr = array($key+1, $row->mem_fname.' '.$row->mem_lname, $row->mem_phone, $row->mem_email);
                fputcsv($output, $arr);
            }
            fclose($output);
            exit;
        }
        setMsg('warning', 'There is no email marketing owner!');
        redirect(ADMIN.'/onwers', 'refresh');
        exit;
    }

    function csv_export(){
        has_access();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=owners-'.date('Y-m-d').'-'.toSlugUrl($this->data['adminsite_setting']->site_name).'.csv');

        $output = fopen('php://output', 'w');

        fputcsv($output, array('Sr.', 'Name', 'Phone', 'Email'));

        $rows = $this->member_model->get_rows(array('mem_type' => 'owner', 'mem_verified' => 1, 'mem_phone_verified'=> 1));

        foreach ($rows as $key => $row) {
            $arr = array($key+1, $row->mem_fname.' '.$row->mem_lname, $row->mem_phone, $row->mem_email);
            fputcsv($output, $arr);
        }
        fclose($output);
        exit;
    }
}
?>