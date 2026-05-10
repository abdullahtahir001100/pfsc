<?php

class Sitters extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->isLogged();
        has_access(2);
        $this->load->model('member_model');
    }

    public function index()
    {
        $this->data['enable_datatable'] = TRUE;
        $this->data['pageView'] = ADMIN . '/sitters';
        $this->data['rows'] = $this->member_model->get_admin_sitters();
        // $this->data['rows'] = $this->member_model->get_rows(array('mem_type' => 'sitter', 'mem_sitter_verified' => 1));
        $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
    }

    function sitter_registrations()
    {
        $this->data['enable_datatable'] = TRUE;
        $this->data['pageView'] = ADMIN . '/sitter_registrations';
        $this->data['rows'] = $this->member_model->get_admin_sitter_regs();
        // $this->data['rows'] = $this->member_model->get_rows(array('mem_type' => 'sitter', 'mem_sitter_verified' => 0, 'mem_sitter_application' => 0));
        $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
    }

    function manage()
    {
        $this->load->model('question_model');
        $this->load->model('service_model');
        $this->load->model('package_model');

        $this->data['pageView'] = ADMIN . '/sitters';
        $row = $this->member_model->getMember($this->uri->segment('4'));
        // pr($row);
        if ($this->input->post()) {
            $post = $this->input->post();
            $vals = $post;

            $vals['mem_dob'] = db_format_date($post['mem_dob']);
            $vals['mem_type'] = 'sitter';
            if ($this->session->loged_in['admin_type'] == 'admin') {
                $vals['mem_ssn'] = doEncode($post['mem_ssn']);
                $vals['mem_dln'] = doEncode($post['mem_dln']);
            }
            else
                unset($vals['mem_ssn'], $vals['mem_dln']);

            if ($vals['inspection_video'] == 'delete') {
                remove_vfile($row->mem_video, 'att');
                $vals['mem_video'] = '';
                unset($vals['inspection_video']);
            }

            /*$vals['mem_has_home'] = intval($post['mem_has_home']);
            $vals['mem_has_fenced_yard'] = intval($post['mem_has_fenced_yard']);
            $vals['mem_allow_furniture'] = intval($post['mem_allow_furniture']);
            $vals['mem_allow_bed'] = intval($post['mem_allow_bed']);
            $vals['mem_non_smoke_house'] = intval($post['mem_non_smoke_house']);
            $vals['mem_not_dog'] = intval($post['mem_not_dog']);
            $vals['mem_not_cat'] = intval($post['mem_not_cat']);
            $vals['mem_one_client'] = intval($post['mem_one_client']);
            $vals['mem_caged_pet'] = intval($post['mem_caged_pet']);
            $vals['mem_children'] = $post['mem_children'];
            $vals['mem_puppy_care'] = intval($post['mem_puppy_care']);
            $vals['mem_cat_care'] = intval($post['mem_cat_care']);
            $vals['mem_play_dates'] = intval($post['mem_play_dates']);
            $vals['mem_first_aid_certified'] = intval($post['mem_first_aid_certified']);
            $vals['mem_apse_member'] = intval($post['mem_apse_member']);
            $vals['mem_petsit_member'] = intval($post['mem_petsit_member']);
            $vals['mem_volunteer_member'] = intval($post['mem_volunteer_memberr']);*/
            
            if($vals['mem_pswd']!='')
                $vals['mem_pswd'] = doEncode($vals['mem_pswd']);
            else
                unset($vals['mem_pswd']);

            if (($_FILES["mem_image"]["name"] != "")) {
                $image = upload_vfile('mem_image');
                if (!empty($image['file_name'])) 
                {
                    if(!empty($row->mem_image))
                        remove_vfile($row->mem_image);
                    $vals['mem_image'] = $image['file_name'];
                }
            }
            if (($_FILES["mem_video"]["name"] != "")) {
                $image = upload_vfile('mem_video', 'video');
                if (!empty($image['file_name'])) 
                {
                    if(!empty($row->mem_video))
                        remove_vfile($row->mem_video, 'att');
                    $vals['mem_video'] = $image['file_name'];
                }
            }
            
            unset($vals['dlt_images'], $vals['days'], $vals['start_time'], $vals['end_time'], $vals['services'], $vals['prices'], $vals['service_for1'], $vals['available_spaces1'], $vals['full_time_home1'], $vals['potty_break1'], $vals['flex_availability1'], $vals['cancellation_policy1'],$vals['holiday_rate1'], $vals['additional_dog_rate1'], $vals['extended_stay_rate1'], $vals['extended_stay_days1'], $vals['puppy_rate1'], $vals['bathing_rate1'], $vals['bathing_is_free1'], $vals['pick_drop_rate1'], $vals['cat_care_rate1'], $vals['additional_cat_rate1'], $vals['service_for2'], $vals['travel_radius2'], $vals['full_time_home2'], $vals['potty_break2'], $vals['cancellation_policy2'],$vals['holiday_rate2'],$vals['additional_dog_rate2'],$vals['extended_stay_rate2'],$vals['extended_stay_days2'],$vals['puppy_rate2'],$vals['bathing_rate2'],$vals['bathing_is_free2'],$vals['cat_care_rate2'],$vals['additional_cat_rate2'], $vals['service_for3'], $vals['travel_radius3'], $vals['per_day_visits3'], $vals['per_day_walks3'], $vals['available_times3'], $vals['cancellation_policy3'],$vals['sixty_minute_rate3'],$vals['holiday_rate3'],$vals['additional_dog_rate3'],$vals['extended_stay_rate3'],$vals['extended_stay_days3'],$vals['puppy_rate3'],$vals['bathing_rate3'],$vals['bathing_is_free3'],$vals['cat_care_rate3'],$vals['additional_cat_rate3'], $vals['service_for4'], $vals['available_spaces4'], $vals['full_time_home4'], $vals['potty_break4'], $vals['cancellation_policy4'], $vals['holiday_rate4'],$vals['additional_dog_rate4'],$vals['puppy_rate4'],$vals['bathing_rate4'],$vals['bathing_is_free4'], $vals['travel_radius5'], $vals['available_times5'], $vals['cancellation_policy5'], $vals['holiday_rate5'], $vals['additional_dog_rate5'], $vals['puppy_rate5'], $vals['bathing_rate5'], $vals['bathing_is_free5']);
            // pr($vals);
            $mem_id = $this->member_model->save($vals, $this->uri->segment(4));
            foreach ($_FILES['upload_files']['name'] as $key => $file_name) {
                $_FILES['image_file']['name'] = $file_name;
                $_FILES['image_file']['type'] = $_FILES['upload_files']['type'][$key];
                $_FILES['image_file']['tmp_name'] = $_FILES['upload_files']['tmp_name'][$key];
                $_FILES['image_file']['error'] = $_FILES['upload_files']['error'][$key];
                $_FILES['image_file']['size'] = $_FILES['upload_files']['size'][$key];
                if($_FILES['image_file']['name']!=''){
                    $image = upload_vfile('image_file');
                    if (!empty($image['file_name'])) {
                        $this->master->save('gallery', array('ref_id' => $mem_id,'image' => $image['file_name'], 'ref_type' => 'member', 'admin' => 1, 'date' => date('Y-m-d H:i:s')));
                    }
                }
            }
            foreach ($post['dlt_images'] as $key => $dlt_img) {
                remove_vfile($dlt_img);
                $this->master->delete_where('gallery', array('ref_id' => $mem_id, 'ref_type' => 'member', 'image' => $dlt_img, 'admin' => 1));
            }
            // print_query();

            $this->master->delete('mem_services', 'mem_id', $mem_id);
            foreach ($post['services'] as $key => $service) {
                $data = array('mem_id' => $mem_id, 'service_id' => $service, 'price' => $post['prices'][$key]);
                switch ($service) {
                    case 1:
                        $data['service_for'] = $post['service_for1'];
                        $data['available_spaces'] = intval($post['available_spaces1']);
                        $data['full_time_home'] = intval($post['full_time_home1']);
                        $data['potty_break'] = $post['potty_break1'];
                        $data['flex_availability'] = intval($post['flex_availability1']);
                        $data['cancellation_policy'] = $post['cancellation_policy1'];
                        $data['additional_services'] = 1;

                        $data['holiday_rate'] = $post['holiday_rate1'];
                        $data['additional_dog_rate_plus'] = $post['additional_dog_rate1'];

                        $data['extended_stay_rate'] = $post['extended_stay_rate1'];
                        $data['extended_stay_days'] = $post['extended_stay_days1'];

                        $data['puppy_rate'] = $post['puppy_rate1'];

                        $data['bathing_rate_plus'] = $post['bathing_rate1'];
                        $data['bathing_is_free'] = $post['bathing_is_free1'];

                        $data['pick_drop_rate_plus'] = $post['pick_drop_rate1'];
                        $data['cat_care_rate'] = $post['cat_care_rate1'];
                        $data['additional_cat_rate_plus'] = $post['additional_cat_rate1'];
                        break;
                    case 2:
                        $data['service_for'] = $post['service_for2'];
                        $data['travel_radius'] = floatval($post['travel_radius2']);
                        $data['full_time_home'] = intval($post['full_time_home2']);
                        /*$data['per_day_visits'] = intval($post['per_day_visits2']);
                        $data['per_day_walks'] = intval($post['per_day_walks2']);
                        $data['dog_walk_time'] = $post['dog_walk_time2'];
                        $data['available_times'] = $post['available_times2'];*/
                        $data['potty_break'] = $post['potty_break2'];
                        $data['cancellation_policy'] = $post['cancellation_policy2'];
                        $data['additional_services'] = 1;

                        $data['holiday_rate'] = $post['holiday_rate2'];
                        $data['additional_dog_rate_plus'] = $post['additional_dog_rate2'];
                        $data['extended_stay_rate'] = $post['extended_stay_rate2'];
                        $data['extended_stay_days'] = $post['extended_stay_days2'];
                        $data['puppy_rate'] = $post['puppy_rate2'];
                        $data['bathing_rate_plus'] = $post['bathing_rate2'];
                        $data['bathing_is_free'] = $post['bathing_is_free2'];
                        $data['cat_care_rate'] = $post['cat_care_rate2'];
                        $data['additional_cat_rate_plus'] = $post['additional_cat_rate2'];
                        break;
                    case 3:
                        $data['service_for'] = $post['service_for3'];
                        $data['travel_radius'] = floatval($post['travel_radius3']);
                        $data['per_day_visits'] = intval($post['per_day_visits3']);
                        $data['per_day_walks'] = intval($post['per_day_walks3']);
                        /*$data['staying_at_client'] = intval($post['staying_at_client3']);
                        $data['dog_walk_time'] = $post['dog_walk_time3'];
                        $data['potty_break'] = $post['potty_break3'];*/
                        $data['available_times'] = $post['available_times3'];
                        $data['cancellation_policy'] = $post['cancellation_policy3'];
                        $data['additional_services'] = 1;

                        $data['sixty_minute_rate_plus'] = $post['sixty_minute_rate3'];
                        $data['holiday_rate'] = $post['holiday_rate3'];
                        $data['additional_dog_rate_plus'] = $post['additional_dog_rate3'];
                        $data['extended_stay_rate'] = $post['extended_stay_rate3'];
                        $data['extended_stay_days'] = $post['extended_stay_days3'];
                        $data['puppy_rate'] = $post['puppy_rate3'];
                        $data['bathing_rate_plus'] = $post['bathing_rate3'];
                        $data['bathing_is_free'] = $post['bathing_is_free3'];
                        $data['cat_care_rate'] = $post['cat_care_rate3'];
                        $data['additional_cat_rate_plus'] = $post['additional_cat_rate3'];
                        break;
                    case 4:
                        $data['available_spaces'] = intval($post['available_spaces4']);
                        $data['full_time_home'] = intval($post['full_time_home4']);
                        $data['potty_break'] = $post['potty_break4'];
                        $data['cancellation_policy'] = $post['cancellation_policy4'];
                        $data['additional_services'] = 1;

                       /*
                        $data['service_for'] = $post['service_for4'];
                        $data['dog_size'] = $post['dog_size4'];
                        $data['host_cat'] = intval($post['host_cat4']);
                        $data['host_puppy_under_one'] = intval($post['host_puppy_under_one4']);
                        $data['neutered_dog'] = intval($post['neutered_dog4']);
                        $data['crate_trained'] = intval($post['crate_trained4']);
                        */

                        $data['holiday_rate'] = $post['holiday_rate4'];
                        $data['additional_dog_rate_plus'] = $post['additional_dog_rate4'];
                        $data['puppy_rate'] = $post['puppy_rate4'];
                        $data['bathing_rate_plus'] = $post['bathing_rate4'];
                        $data['bathing_is_free'] = $post['bathing_is_free4'];

                        break;
                    case 5:
                        $data['travel_radius'] = floatval($post['travel_radius5']);
                        $data['available_times'] = $post['available_times5'];
                        $data['cancellation_policy'] = $post['cancellation_policy5'];
                        $data['additional_services'] = 1;

                        /*$data['dog_size'] = $post['dog_size5'];
                        $data['accept_cat'] = intval($post['accept_cat5']);
                        $data['host_puppy_under_one'] = intval($post['host_puppy_under_one5']);*/

                        $data['holiday_rate'] = $post['holiday_rate5'];
                        $data['additional_dog_rate_plus'] = $post['additional_dog_rate5'];
                        $data['puppy_rate'] = $post['puppy_rate5'];
                        $data['bathing_rate_plus'] = $post['bathing_rate5'];
                        $data['bathing_is_free'] = $post['bathing_is_free5'];

                        break;
                }
                $this->master->save('mem_services',$data);
            }

            $this->master->delete('sitter_timings','mem_id',$mem_id);
            $week_days=get_week_days();
            foreach ($week_days as $day_key=> $day) {
                $available = $post['days'][$day_key]!=''?1:0;
                $start_time = $post['start_time'][$day_key]?get_full_time($post['start_time'][$day_key]):'';
                $end_time = $post['end_time'][$day_key]?get_full_time($post['end_time'][$day_key]):'';

                $this->master->save('sitter_timings', array('mem_id' => $mem_id, 'day' => $day, 'start_time' => $start_time, 'end_time' => $end_time, 'available' => $available));
            }

            setMsg('success', 'Sitter has been saved successfully.');
            redirect(ADMIN . '/sitters/manage/' . $this->uri->segment(4), 'refresh');
            exit;
        }
        $this->data['enable_editor'] = TRUE;

        $this->data['policies'] = $this->master->getRows("policies");
        $this->data['why_questions'] = $this->question_model->get_rows(array('type' => 'why'));
        $this->data['income_questions'] = $this->question_model->get_rows(array('type' => 'income'));

        $this->data['services'] = $this->service_model->get_rows();
        $this->data['sitter_timings'] = $this->master->getRows('sitter_timings',array('mem_id' => $this->uri->segment('4')));
        $this->data['row'] = $this->member_model->getMember($this->uri->segment('4'));
        $this->data['row']->images = $this->master->getRows('gallery', array('ref_id' => $this->uri->segment('4'), 'ref_type' => 'member', 'admin' => 1));


        if ($this->data['row'])
            $this->data['pkg_row'] = $this->package_model->get_membership($this->data['row']->mem_id, 'sitter');

        $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
    }

    function active()
    {
        $mem_id = $this->uri->segment(4);
        $vals['mem_status'] = '1';
        $this->member_model->save($vals, $mem_id);
        setMsg('success', 'Sitter has been activated successfully.');
        redirect(ADMIN . '/sitters', 'refresh');
    }

    function inactive()
    {
        $mem_id = $this->uri->segment(4);
        $vals['mem_status'] = '0';
        $this->member_model->save($vals, $mem_id);
        setMsg('success', 'Sitter has been deactivated successfully.');
        redirect(ADMIN . '/sitters', 'refresh');
    }

    function delete()
    {
        $this->remove_file($this->uri->segment(4));
        // $this->remove_member_data($this->uri->segment(4));
        $this->member_model->delete($this->uri->segment('4'));
        setMsg('success', 'Sitter has been deleted successfully.');
        redirect(ADMIN . '/sitters', 'refresh');
    }

    function status() {
        echo $this->member_model->changeStatus($this->uri->segment('4'));
    }

    function remove_file($id, $type = '')
    {
        $arr = $this->member_model->getMember($id);
        $filepath = UPLOAD_PATH . "/sitters/" . $arr->image;
        $filepath_thumb = UPLOAD_PATH . "/sitters/thumb_" . $arr->image;
        $filepath_ico = UPLOAD_PATH . "/sitters/ico_" . $arr->image;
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

    function transactions($id = 0)
    {
        if($this->data['member_row'] = $this->member_model->getMember($id))
        {
            $this->load->model('transaction_model');
            $this->data['rows'] = $this->transaction_model->get_rows(array('mem_id'=>$id),'','','desc');
            $this->data['enable_datatable'] = TRUE;
            $this->data['pageView'] = ADMIN . '/transactions';
            $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
        }
        else
            show_404();

    }
    /*
    function withdraws($id = 0)
    {
        if($this->data['member_row'] = $this->member_model->getMember($id)){
            $this->load->model('transaction_model');
            $this->data['rows'] = $this->transaction_model->get_sitter_withdraws($id);
            $this->data['enable_datatable'] = TRUE;
            $this->data['pageView'] = ADMIN . '/withdraw-requests';
            $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
        }
        else
            show_404();

    }
    */
    function chats($id=0)
    {
        if($this->data['member_row'] = $this->member_model->getMember($id, array('mem_type' => 'sitter')))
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
    
    function bank_accounts($id=0)
    {
        $id = intval($id);
        if($this->data['member_row'] = $this->member_model->getMember($id, array('mem_type' => 'sitter')))
        {
            $this->load->model('payment_methods_model');
            $this->data['rows'] = $this->payment_methods_model->get_methods($id, true);
            $this->data['enable_datatable'] = TRUE;
            $this->data['pageView'] = ADMIN . '/bank-accounts';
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
    /*** reported ***/

    function reported_profiles()
    {
        $this->data['enable_datatable'] = TRUE;
        $this->data['pageView'] = ADMIN . '/reported_profiles';
        $this->data['rows'] = $this->member_model->get_reported_profiles();
        $this->load->view(ADMIN . '/includes/siteMaster', $this->data);
    }


    function delete_report($id)
    {
        $this->master->delete('reports', 'id', intval($id));
        setMsg('success', 'Sitter has been deleted successfully.');
        redirect(ADMIN . '/sitters/reported-profiles', 'refresh');
        exit;
    }

    /*** csv export ***/

    function marketing_csv_export()
    {
        has_access();
        $rows = $this->member_model->get_rows(array('mem_type' => 'sitter', 'mem_verified' => 1, 'mem_phone_verified' => 1, 'email_marketing' => 1));
        if (count($rows) > 0) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=marketing-sitters-'.date('Y-m-d').'-'.toSlugUrl($this->data['adminsite_setting']->site_name).'.csv');

            $output = fopen('php://output', 'w');

            fputcsv($output, array('Sr.', 'Name', 'Phone', 'Email'));


            foreach ($rows as $key => $row) {
                $arr = array($key+1, $row->mem_fname.' '.$row->mem_lname, $row->mem_phone, $row->mem_email);
                fputcsv($output, $arr);
            }
            fclose($output);
            exit;
        }
        setMsg('warning', 'There is no email marketing sitter!');
        redirect(ADMIN.'/onwers', 'refresh');
        exit;
    }

    function csv_export()
    {
        has_access();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=sitters-'.date('Y-m-d').'-'.toSlugUrl($this->data['adminsite_setting']->site_name).'.csv');

        $output = fopen('php://output', 'w');

        fputcsv($output, array('Sr.', 'Name', 'Phone', 'Email'));

        $rows = $this->member_model->get_rows(array('mem_type' => 'sitter', 'mem_verified' => 1, 'mem_phone_verified' => 1));

        foreach ($rows as $key => $row) {
            $arr = array($key+1, $row->mem_fname.' '.$row->mem_lname, $row->mem_phone, $row->mem_email);
            fputcsv($output, $arr);
        }
        fclose($output);
        exit;
    }
}
?>