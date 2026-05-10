<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Account extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('member_model');
        $this->load->model('package_model');
    }

    function set_redirect()
    {
        die('access denied!');
        $response  = curl_call('https://app.fitbark.com/oauth/token', "{\n \"grant_type\": \"client_credentials\",\n \"client_id\": \"8876db89933b5c37aaf90463146e29e64331ce05a6e102909d98a5298a9047b9\",\n \"client_secret\": \"20dc706ba7a19cae66df3516c6640aec72e7c16e7838c8600d5a04a8eb040952\",\n \"scope\" :\"fitbark_open_api_2745H78RVS\"\n}", 1, array('Content-Type: application/json', 'Connection: Close'));
        
        $response = json_decode($response);
        $access_token = $response->access_token;

        /*
        $current_redirect  = curl_call('https://app.fitbark.com/api/v2/redirect_urls', '', 0, array('Connection: Close', "Authorization: Bearer {$access_token}"));
        $current_redirect = json_decode($current_redirect);
        pr($current_redirect->redirect_uri);
        */


        $new_redirect  = curl_call('https://app.fitbark.com/api/v2/redirect_urls', "{\n \"redirect_uri\": \"".site_url('connect-fitbark')."\"\n}", 1, array('Content-Type: application/json', 'Connection: Close', "Authorization: Bearer {$access_token}"));
        $new_redirect = json_decode($new_redirect);
        pr($new_redirect);


        /*$curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://app.fitbark.com/api/v2/redirect_urls",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS =>"{\n \"redirect_uri\": \"".site_url('connect-fitbark')."\"\n}",
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: Bearer {$access_token}"
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);

        var_dump($response);
        exit;*/
    }

    function connect_fitbark()
    {
        $this->isMemLogged('owner');
        if ($this->input->get('code')) {
            $code = $this->input->get('code');
            $this->load->model('pet_model');

            $ch = curl_call('https://app.fitbark.com/oauth/token', "client_id=8876db89933b5c37aaf90463146e29e64331ce05a6e102909d98a5298a9047b9&client_secret=20dc706ba7a19cae66df3516c6640aec72e7c16e7838c8600d5a04a8eb040952&grant_type=authorization_code&redirect_uri=".site_url('connect-fitbark')."&code={$code}");
            $ch = json_decode($ch);
            if ($ch->access_token) {

                $fitbark_token = $ch->access_token;
                $this->member_model->save(array('mem_fitbark_token' => $fitbark_token), $this->session->mem_id);

                $dog_relations = curl_call('https://app.fitbark.com/api/v2/dog_relations', '', 0, array('Connection: Close', "Authorization: Bearer {$fitbark_token}"));
                $dog_relations = json_decode($dog_relations);
                $genders = array('M' => 'male', 'F' => 'female');
                foreach ($dog_relations->dog_relations as $key => $rel) {
                    if (!$this->pet_model->get_row_where(array('mem_id' => $this->session->mem_id, 'pet_slug' => $rel->dog->slug))) {
                        $dob = calc_dob_details($rel->dog->birth);
                                

                        $save_data = array('mem_id' => $this->session->mem_id, 'pet_type' => 'dog', 'pet_slug' => $rel->dog->slug, 'name' => $rel->dog->name, 'weight' => $rel->dog->weight, 'age_year' => $dob['years'], 'age_month' => $dob['months'], 'gender' => $genders[$rel->dog->gender], 'status' => 1, 'date' => date("Y-m-d H:i:s"));
                        $pet_id = $this->pet_model->save($save_data);
                        if ($pet_id > 0) {
                            $encoded_id = doEncode('pt-'.$pet_id);
                            $this->pet_model->save(array('encoded_id' => $encoded_id), $pet_id);

                            $dog_image = curl_call('https://app.fitbark.com/api/v2/picture/dog/'.$rel->dog->slug, '', 0, array('Connection: Close', "Authorization: Bearer {$fitbark_token}"));

                            $dog_image = json_decode($dog_image);
                            if ($dog_image->image->data) {
                                $baseimg = base64_decode($dog_image->image->data);
                                $image_name = $file_name = md5(rand(100, 1000)) . '_' .time() . '_' . rand(1111, 9999).'.png';
                                file_put_contents(UPLOAD_VPATH . "vp/".$image_name, $baseimg);
                                generate_vimage_thumbs($image_name);
                                $image_data = array('ref_id' => $pet_id, 'ref_type' => 'pet', 'image' => $image_name, 'main' => 1);
                                $this->master->save('gallery', $image_data);
                            }
                        }

                    }
                }
            }
            setMsg('success', 'FitBark connected!');
            redirect('my-pets');
            exit;
        }
        else
            show_404();
    }

    function dashboard()
    {
        $this->isMemLogged($this->session->mem_type);
        $this->data['pkg_row'] = $this->package_model->get_row($this->data['mem_data']->mem_package_id);
        $this->load->model('booking_model');
        $this->load->model('transaction_model');
        $this->data['bookings'] = $this->booking_model->get_type_bookings('dashboard', array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id), '', '', 'desc', 'b.id');
        // pr($this->data['bookings']);
        if($this->session->mem_type == 'owner') {
            $this->load->model('pet_model');
            $this->data['pending_requests'] = $this->booking_model->total_type_bookings('pending', array('mem_type<>' => $this->session->mem_type, 'owner_id' => $this->session->mem_id));
            $this->data['completed_bookings'] = $this->booking_model->total_type_bookings('completed', array('mem_type<>' => $this->session->mem_type, 'owner_id' => $this->session->mem_id));
            $this->data['total_pets'] = $this->pet_model->total_mem_pets(array("p.mem_id" => $this->session->mem_id));
            $this->load->view("owner/dashboard", $this->data);
        }else{
            $this->data['avg_mem_rating'] = get_avg_mem_rating($this->session->mem_id);
            $this->data['review_count'] = count_mem_reviews($this->session->mem_id);

            $this->data['pkg_row'] = $this->package_model->get_row_where(array('membership' => 1, 'id' => $this->data['mem_data']->mem_package_id));

            $this->data['total_completed_vacays'] = $this->booking_model->total_type_bookings('completed', array('mem_type<>' => $this->session->mem_type, 'sitter_id' => $this->session->mem_id));
            $this->data['total_earning'] = $this->transaction_model->get_total_earnings($this->session->mem_id, $this->session->mem_type);
            $this->load->view("sitter/dashboard", $this->data);
        }
    }

    function favorites()
    {
        $this->isMemLogged('owner');
        $this->data['rows'] = $this->member_model->get_favorites($this->session->mem_id);
        $this->load->view("owner/favorites", $this->data);
    }

    function become_pet_owner()
    {
        $this->isMemLogged('owner', true, false, array('owner'), false, false);
        if($this->data['mem_data']->mem_become_owner > 0) {
            redirect('dashboard');
            exit;
        }
        // pr($this->data['mem_data']);
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;
            $res['msg'] = '';

            $this->form_validation->set_message('integer', 'Please select a valid {field}');

            $this->form_validation->set_rules('fname', 'First Name', 'required');
            $this->form_validation->set_rules('lname', 'Last Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('address1', 'Address 1', 'required');
            $this->form_validation->set_rules('country', 'Country', 'required');
            $this->form_validation->set_rules('state', 'State', 'required', array('required' => 'Please select a {field}'));
            $this->form_validation->set_rules('city', 'City', 'required');
            $this->form_validation->set_rules('zip', 'Zip Code', 'required');

            $this->form_validation->set_rules('phone', 'Phone', 'required');
            $this->form_validation->set_rules('contact_name', 'Contact Name', 'required');
            $this->form_validation->set_rules('contact_phone', 'Contact Phone', 'required');

            $post = html_escape($this->input->post());
            if($this->form_validation->run() === FALSE)
                $res['msg'] = validation_errors();

            if(empty($this->data['mem_data']->mem_image))
                $res['msg'] .= showMsg('error', 'Please upload profile picture!');

            if(!empty($post['state']) && !$this->master->getRow('states', array('code' => $post['state'])))
                $res['msg'] .= showMsg('error', 'Please select a valid State!');
            if (!empty($post['email']) && $this->member_model->emailExists($post['email'],$this->session->mem_id))
                $res['msg'] .= showMsg('error', 'Email already in use, Please try another!');
            if (!empty($post['phone']) && $this->member_model->phoneExists($post['phone'], $this->session->mem_id))
                $res['msg'] .= showMsg('error', 'Phone already in use, Please try another!');
            if (empty($this->data['mem_data']->mem_phone_verified) || $post['phone'] != $this->data['mem_data']->mem_phone)
                $res['msg'] .= showMsg('error', 'Please verify your Phone!');

            if (!empty($res['msg']))
                exit(json_encode($res));

            $data = array('mem_fname' => ucfirst($post['fname']), 'mem_lname' => ucfirst($post['lname']), 'mem_company' => $post['company'], 'mem_state' => $post['state'], 'mem_city' => ucwords($post['city']), 'mem_zip' => $post['zip'], 'mem_address1' => $post['address1'], 'mem_address2' => $post['address2'], 'mem_contact_name' => ucfirst($post['contact_name']), 'mem_contact_phone' => $post['contact_phone'], 'mem_become_owner' => 1);



            $this->load->library('my_stripe');
            $this->my_stripe->save_customer(array('name' => ucfirst($post['fname']).' '.ucfirst($post['lname']), 'email' => $post['email'], 'phone' => $this->data['mem_data']->mem_phone, 'description' => $this->data['site_settings']->site_name." Customer ".ucfirst($post['fname']).' '.ucfirst($post['lname'])), $this->data['mem_data']->mem_stripe_id);

            if(!empty($post['address1'])) {
                $coordinates = get_location_detail($post['address1'].', '.$post['city'].', '.$post['state'].' '.$post['zip'].',');
                $data['mem_map_lat'] = $coordinates->Latitude;
                $data['mem_map_lng'] = $coordinates->Longitude;
            }
            $this->member_model->save($data, $this->session->mem_id);

            $res['msg'] = showMsg('success', 'Profile saved successfully!');
            $res['redirect_url'] = site_url("membership");
            $res['status'] = 1;
            $res['hide_msg'] = 1;
            exit(json_encode($res));
        }
        else
            $this->load->view("owner/buyer-signup", $this->data);
    }

    function switch_user($type)
    {
        $this->isMemLogged($this->session->mem_type, true, false, array('owner', 'sitter'), false, false);
        $this->session->set_userdata('mem_type', $type);
        redirect('dashboard', 'refresh');
        exit;
    }

    function membership()
    {
        $this->isMemLogged($this->session->mem_type, true, true, array('owner', 'sitter'), false, false);
        $this->data['content_row'] = $this->master->getRow('sitecontent', array('ckey' => 'membership'));
        $this->data['site_content'] = unserialize($this->data['content_row']->code);

        $this->data['packages'] = $this->package_model->get_rows(array('type' => $this->session->mem_type));
        $view = $this->session->mem_type == 'sitter' ? 'sitter/become-sitter' : "owner/membership";
        $this->load->view($view, $this->data);
    }
    
    function account_deactivate()
    {
        $this->isMemLogged($this->session->mem_type);
        if ($this->input->post('deactivate') == 'true') {
            $save_data = array('mem_deactivate' => 1, 'mem_membership_auto' => 0);
            
            
            $this->load->library('my_stripe');
            $this->my_stripe->subscription_cancel($this->data['mem_data']->mem_subscription_id);


            $this->member_model->save($save_data, $this->session->mem_id);

            $this->session->unset_userdata('mem_id');
            $this->session->unset_userdata('mem_type');
            $this->session->unset_userdata('redirect_url');
            $this->load->helper('cookie');
            delete_cookie('remember');
        }
        exit('1');
    }
    
    function vacation_mode()
    {
        $this->isMemLogged('sitter');
        $vacation_mode = $this->input->post('vacationmode') == 'true' ? 1 : 0;
        $this->member_model->save(['mem_vacation_mode' => $vacation_mode], $this->session->mem_id);
        exit('1');
    }

    function cancel_membership()
    {
        $this->isMemLogged($this->session->mem_type);

        $membership = $this->master->getRow('memberships', ['mem_id' => $this->session->mem_id, 'pkg_mem_type' => $this->session->mem_type]);
        if ($membership) {
            // $this->member_model->save(array('mem_membership_auto' => 0), $this->session->mem_id);
            $this->master->save('memberships', ['mem_membership_auto' => 0], 'pkg_id', $membership->pkg_id);

            $this->load->library('my_stripe');
            $this->my_stripe->subscription_cancel($this->data['mem_data']->mem_subscription_id);
            exit('ok');
        }
        exit('access denied!');
    }

    function account_settings()
    {
        $this->isMemLogged($this->session->mem_type);
        if($this->input->post()){
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;

            $this->form_validation->set_message('integer', 'Please select a valid {field}');
            $this->form_validation->set_rules('fname', 'First Name', 'required');
            $this->form_validation->set_rules('lname', 'Last Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

            if ($this->session->mem_type == 'sitter') {
                $this->form_validation->set_rules('profile_heading', 'Profile Header', 'required');
                $this->form_validation->set_rules('dob', 'Date of Birth', 'required');
                $this->form_validation->set_rules('ssn', 'Social Security Number', 'required');
                $this->form_validation->set_rules('dln', 'Driver’s License Number', 'required');
                $this->form_validation->set_rules('travel_radius', 'Maximum travel distance', 'required|numeric');
                $this->form_validation->set_rules('profile_bio', 'Profile Bio', 'required');
            }
            $this->form_validation->set_rules('address1', 'Address 1', 'required');
            $this->form_validation->set_rules('city', 'City', 'required');
            $this->form_validation->set_rules('state', 'State', 'required', array('required' => 'Please select a {field}'));
            $this->form_validation->set_rules('zip', 'Zip Code', 'required');

            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());

                if ($this->member_model->emailExists($post['email'], $this->session->mem_id)) {
                    $res['msg'] = showMsg('error', 'Email already in use, Please try another!');
                    exit(json_encode($res));
                }
                if(!$this->master->getRow('states', array('code' => $post['state']))) {
                    $res['msg'] = showMsg('error', 'Please select a valid State!');
                    exit(json_encode($res));
                }

                $data = array('mem_fname' => ucfirst($post['fname']), 'mem_lname' => ucfirst($post['lname']), 'mem_company' => $post['company'], 'mem_state' => $post['state'], 'mem_city' => ucwords($post['city']), 'mem_zip' => $post['zip'], 'mem_address1' => $post['address1'], 'mem_address2' => $post['address2']);
                

                if ($this->session->mem_type=='sitter') {
                    $data = array('mem_fname' => ucfirst($post['fname']), 'mem_lname' => ucfirst($post['lname']), 'mem_profile_heading' => ucfirst($post['profile_heading']), 'mem_dob' => db_format_date($post['dob']), 'mem_ssn' => doEncode($post['ssn']), 'mem_dln' => doEncode($post['dln']), 'mem_travel_radius' => $post['travel_radius'], 'mem_state' => $post['state'], 'mem_city' => $post['city'], 'mem_zip' => $post['zip'], 'mem_address1' => $post['address1'], 'mem_address2' => $post['address2'], 'mem_about' => ucfirst($this->input->post('profile_bio')), 'mem_map_lat' => $post['map_lat'], 'mem_map_lng' => $post['map_lng'], 'mem_location' => $post['location']);
                } else {
                    $this->load->library('my_stripe');
                    $this->my_stripe->save_customer(array('name' => ucfirst($post['fname']).' '.ucfirst($post['lname']), 'email' => $post['email'], 'phone' => $this->data['mem_data']->mem_phone, 'description' => $this->data['site_settings']->site_name." Customer ".ucfirst($post['fname']).' '.ucfirst($post['lname'])), $this->data['mem_data']->mem_stripe_id);


                    if(!empty($post['address1'])) {
                        $coordinates = get_location_detail($post['address1'].', '.$post['city'].', '.$post['state'].' '.$post['zip'].',');
                        $data['mem_map_lat'] = $coordinates->Latitude;
                        $data['mem_map_lng'] = $coordinates->Longitude;
                    }
                }
                if(!empty($post['email']) && $this->data['mem_data']->mem_email != $post['email']) {
                    $rando = doEncode($this->session->mem_id.'-'.$post['email']);
                    $data['mem_email'] = $post['email'];
                    $data['mem_code'] = $rando;
                    $data['mem_verified'] = 0;

                    $verify_link = site_url('verification/' .$rando);

                    $mem_data = array('name' => ucwords($post['fname'].' '.$post['lname']), "email" => $post['email'],"link" => $verify_link);
                    send_site_email($mem_data, 'change_email');
                    $res['redirect_url'] = ' ';
                    setMsg('info', getSiteText('alert', 'verify_email'));
                }

                $this->member_model->save($data, $this->session->mem_id);

                $res['msg'] = showMsg('success', 'Profile has been updated successfully.');
                $res['status'] = 1;
                $res['hide_msg'] = 1;
            }
            exit(json_encode($res));
        }
        else{
            if($this->session->mem_type=='sitter') {
                $this->data['mem_data']->images = $this->master->getRows('gallery', array('ref_id' => $this->session->mem_id, 'ref_type' => 'member', 'admin' => 0));
                $this->data['sitter_timings'] = $this->master->getRows('sitter_timings', array('mem_id' => $this->session->mem_id));
            }
            $this->load->view($this->session->mem_type."/profile-settings", $this->data);
        }
    }

    function additional_info()
    {
        $this->isMemLogged('sitter');
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;
            $this->form_validation->set_message('integer', 'Please select a valid {field}');
            $this->form_validation->set_rules('has_home', 'Has House', 'integer');
            $this->form_validation->set_rules('has_fenced_yard', 'Has fenced yard', 'integer');
            $this->form_validation->set_rules('allow_furniture', 'Dogs allowed on furniture', 'integer');
            $this->form_validation->set_rules('allow_bed', 'Dogs allowed on bed', 'integer');
            $this->form_validation->set_rules('non_smoke_house', 'Non-smoking home', 'integer');

            $this->form_validation->set_rules('own_dog', "Do you own a dog", 'integer');
            $this->form_validation->set_rules('own_cat', "Do you own a cat", 'integer');
            $this->form_validation->set_rules('one_client', "Accepts only one client at a time", 'integer');
            $this->form_validation->set_rules('caged_pet', "Does not own caged pets", 'integer');
            
            $this->form_validation->set_rules('puppy_care', "Puppy care", 'integer');
            $this->form_validation->set_rules('cat_care', "Cat care", 'integer');
            $this->form_validation->set_rules('play_dates', "Play Dates", 'integer');
            $this->form_validation->set_rules('first_aid_certified', "Dog first-aid certified", 'integer');
            $this->form_validation->set_rules('apse_member', "APSE member", 'integer');
            $this->form_validation->set_rules('petsit_member', "PetsitUSA member", 'integer');
            $this->form_validation->set_rules('volunteer_member', "Volunteer / Donor", 'integer');

            $this->form_validation->set_rules('children', 'Children in the home', 'required');
                
            if($this->form_validation->run() === FALSE)
            {
                $res['msg'] = validation_errors();
            }else{
                $post = html_escape($this->input->post());
                
                $data = array('mem_has_home' => intval($post['has_home']), 'mem_has_fenced_yard' => intval($post['has_fenced_yard']), 'mem_allow_furniture' => intval($post['allow_furniture']), 'mem_allow_bed' => intval($post['allow_bed']), 'mem_non_smoke_house' => intval($post['non_smoke_house']), 'mem_own_dog' => intval($post['own_dog']), 'mem_own_cat' => intval($post['own_cat']), 'mem_one_client' => intval($post['one_client']), 'mem_caged_pet' => intval($post['caged_pet']), 'mem_children' => $post['children'], 'mem_puppy_care' => intval($post['puppy_care']), 'mem_cat_care' => intval($post['cat_care']), 'mem_play_dates' => intval($post['play_dates']), 'mem_first_aid_certified' => intval($post['first_aid_certified']), 'mem_apse_member' => intval($post['apse_member']), 'mem_petsit_member' => intval($post['petsit_member']), 'mem_volunteer_member' => intval($post['volunteer_member']));

                $this->member_model->save($data, $this->session->mem_id);
                $res['msg'] = showMsg('success', 'Additional Info updated successfully!');
                $res['status'] = 1;
                $res['hide_msg'] = 1;
            }
            exit(json_encode($res));
        }
        else
            show_404();
    }

    function gallery()
    {
        $this->isMemLogged('sitter');
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;

            $this->form_validation->set_message('integer', 'Please select a valid {field}');
            $this->form_validation->set_rules('images[]', 'Image', 'required', array('required' => 'Please Select at-least one {field}'));
                
            if($this->form_validation->run() === FALSE)
            {
                $res['msg'] = validation_errors();
            }else{
                $post = html_escape($this->input->post());
                
                $new_images = $this->master->getRows('gallery', array('ref_id' => null, 'ref_type' => 'member'));
                $mem_images = $this->master->getRows('gallery', array('ref_id' => $this->session->mem_id, 'ref_type' => 'member'));
                if (count($post['images']) < 1 || $post['images'][0] == '' || count($mem_images) < 1) {
                    $res['msg'] = showMsg('error', 'Please select images!');
                    exit(json_encode($res));
                }
                foreach ($new_images as $key => $img) {
                    if(in_array($img->image, $post['images']))
                        $this->master->save('gallery', array('ref_id' => $this->session->mem_id), 'id', $img->id);
                }
                foreach ($mem_images as $key => $img) {
                    if(!in_array($img->image, $post['images'])) {
                        $this->master->delete('gallery', 'id' , $img->id);
                        remove_vfile($img->image);
                    }
                }

                $res['msg'] = showMsg('success', 'Gallery images have been saved successfully!');
                $res['status'] = 1;
                $res['hide_msg'] = 1;
            }
            exit(json_encode($res));
        }
        else
            show_404();
    }

    function availability()
    {
        $this->isMemLogged('sitter');
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;
            $post = html_escape($this->input->post());

            if(count($post['days'])!=count($post['start_time']) || count($post['start_time'])!=count($post['end_time']))
            {
                $res['msg'] = showMsg('error', 'Inconsistent data of availability!');
                exit(json_encode($res));
            }
            $this->master->delete('sitter_timings', 'mem_id', $this->session->mem_id);
            $week_days = get_week_days();
            foreach ($week_days as $day_key=> $day) {
                $available = $post['days'][$day_key] != '' ? 1 : 0;
                $start_time = $post['start_time'][$day_key]?get_full_time($post['start_time'][$day_key]):'';
                $end_time = $post['end_time'][$day_key]?get_full_time($post['end_time'][$day_key]):'';
                $this->master->save('sitter_timings', array('mem_id' => $this->session->mem_id, 'day' => $day, 'start_time' => $start_time, 'end_time' => $end_time, 'available' => $available));
            }
            $this->member_model->save(array('mem_calendar_updation_date' => date("Y-m-d H:i:s")), $this->session->mem_id);
            $res['msg'] = showMsg('success', 'Availability updated successfully!');
            $res['status'] = 1;
            $res['hide_msg'] = 1;
            exit(json_encode($res));
        }
        else
            show_404();
    }

    function change_pswd()
    {
        $this->isMemLogged($this->session->mem_type);
        if($this->input->post()) {
            $res=array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['redirect_url'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;

            $this->form_validation->set_rules('pswd', 'Current Password', 'required');
            $this->form_validation->set_rules('npswd', 'New Password', 'required');
            $this->form_validation->set_rules('cpswd', 'Confirm Password', 'required|matches[npswd]');
            if($this->form_validation->run() === FALSE)
            {
                $res['msg'] = validation_errors();
            }else{
                $post = html_escape($this->input->post());
                $row = $this->member_model->oldPswdCheck($this->data['mem_data']->mem_id,$post['pswd']);
                if (count($row) > 0) {
                    $ary = array('mem_pswd' => doEncode($post['npswd']));
                    $this->member_model->save($ary, $this->data['mem_data']->mem_id);
                    $res['msg'] = showMsg('success', 'Password successfully updated!');

                    $res['status'] = 1;
                    $res['frm_reset'] = 1;
                    $res['hide_msg'] = 1;
                } else {
                    $res['msg'] = showMsg('error', 'Old Password Does Not Match!');
                }
            }
            exit(json_encode($res));
        }
    }

    function services()
    {
        $this->isMemLogged('sitter');
        $this->load->model('service_model');
        $this->load->model('question_model');
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;

            $this->form_validation->set_rules('services[]', 'Services', 'required|integer');
            $this->form_validation->set_rules('prices[]', 'Prices', 'required|numeric', array('numeric' => '{field} should be numeric'));

            $this->form_validation->set_rules('host_dog_size', 'What size dogs will you host in your home?', 'required');
            $this->form_validation->set_rules('host_cat', 'Do you want to host cats?', 'required|in_list[0,1]', array('in_list' => 'Please select valid option for Do you want to host cats?'));
            $this->form_validation->set_rules('host_puppy_under_one', 'Do you want to host puppies under 1 year old?', 'required|in_list[0,1]', array('in_list' => 'Please select valid option for Do you want to host puppies under 1 year old?'));
            $this->form_validation->set_rules('different_families_dog', 'Do you plan to host dogs from different families at the same time?', 'required|in_list[0,1]', array('in_list' => 'Please select valid option for Do you plan to host dogs from different families at the same time?'));
            $this->form_validation->set_rules('accept_dog_size', 'What size dogs do you accept?', 'required');
            $this->form_validation->set_rules('accept_cat', 'Do you accept cats?', 'required|in_list[0,1]', array('in_list' => 'Please select valid option for Do you accept cats?'));
            $this->form_validation->set_rules('accept_puppy_under_one', 'Do you accept puppies under 1 year old?', 'required|in_list[0,1]', array('in_list' => 'Please select valid option for Do you accept puppies under 1 year old?'));

            $this->form_validation->set_rules('home_type', 'Home Type', 'required');
            $this->form_validation->set_rules('have_yard', 'Have Yard', 'required');
            $this->form_validation->set_rules('smoke', 'Does anyone smoke?', 'required');
            $this->form_validation->set_rules('children', 'Children in home?', 'required');
            $this->form_validation->set_rules('cat', 'Have any cat?', 'required');
            $this->form_validation->set_rules('caged_pet', 'Caged pets?', 'required');
            $this->form_validation->set_rules('allow_furniture', 'Allowed on furniture?', 'required');
            $this->form_validation->set_rules('allow_bed', 'Allowed on bed?', 'required');

            $this->form_validation->set_rules('stay_activities', 'What sort of activities will a dog enjoy on a stay with you?', 'required');
            $this->form_validation->set_rules('breed_prefrences', 'What would you like to know about a dog before sitting him or her? Do you have any breed preferences?', 'required');
            $this->form_validation->set_rules('dog_first_aid', 'Do you know dog first aid and/or CPR?', 'required|integer');
            $this->form_validation->set_rules('oral_medication', 'Can you administer oral medication to dogs?', 'required|integer');
            $this->form_validation->set_rules('injected_medication', 'Can you administer oral medication to dogs?', 'required|integer');

            $this->form_validation->set_rules('senior_dog_care', "Do you have experience taking care of senior dogs?", 'required|integer');
            $this->form_validation->set_rules('special_need_dog', "Do you have experience taking care of special needs dogs?", 'required|integer');
            $this->form_validation->set_rules('daily_exercise', "Can you provide daily exercise for high-energy dogs?", 'required|integer');
            $this->form_validation->set_rules('week_longer_stay', "Are you willing to accept stays longer than one week?", 'required|integer');

            if($this->form_validation->run() === FALSE)
                $res['msg'] = validation_errors();

            $post = html_escape($this->input->post());

            if(count($post['services'])<1 && count($post['prices'])<1)
                $res['msg'] .= showMsg('error', 'Please select at-least one Service!');

            if(count($post['services'])!=count($post['prices']))
                $res['msg'] .= showMsg('error', 'Inconsistent data of services and prices!');

            foreach ($post['services'] as $key => $service) {
                if (!$this->service_model->get_row($service)) {
                    $res['msg'] .= showMsg('error', 'Please select valid service');
                    break;
                }
            }
            if (!empty($res['msg']))
                exit(json_encode($res));

            $this->master->delete('mem_services', 'mem_id',$this->session->mem_id);
            foreach ($post['services'] as $key => $service) {
                $data = array('mem_id' => $this->session->mem_id, 'service_id' => $service, 'price' => $post['prices'][$key]);
                switch ($service) {
                    case 1:
                        $data['service_for'] = $post['service_for1'];
                        $data['available_spaces'] = intval($post['available_spaces1']);
                        $data['full_time_home'] = intval($post['full_time_home1']);
                        $data['potty_break'] = $post['potty_break1'];
                        $data['flex_availability'] = intval($post['flex_availability1']);
                        $data['cancellation_policy'] = $post['cancellation_policy1'];
                        $data['additional_services'] = !empty($post['adition_svc1'])?1:0;
                        if ($data['additional_services']) {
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
                        }
                        break;
                    case 2:
                        $data['service_for'] = $post['service_for2'];
                        $data['travel_radius'] = floatval($post['travel_radius2']);
                        $data['full_time_home'] = intval($post['full_time_home2']);
                        
                        $data['potty_break'] = $post['potty_break2'];
                        $data['cancellation_policy'] = $post['cancellation_policy2'];
                        $data['additional_services'] = !empty($post['adition_svc2'])?1:0;
                        if ($data['additional_services']) {
                            $data['holiday_rate'] = $post['holiday_rate2'];
                            $data['additional_dog_rate_plus'] = $post['additional_dog_rate2'];
                            $data['extended_stay_rate'] = $post['extended_stay_rate2'];
                            $data['extended_stay_days'] = $post['extended_stay_days2'];
                            $data['puppy_rate'] = $post['puppy_rate2'];
                            $data['bathing_rate_plus'] = $post['bathing_rate2'];
                            $data['bathing_is_free'] = $post['bathing_is_free2'];
                            $data['cat_care_rate'] = $post['cat_care_rate2'];
                            $data['additional_cat_rate_plus'] = $post['additional_cat_rate2'];
                        }
                        
                        break;
                    case 3:
                        $data['service_for'] = $post['service_for3'];
                        $data['travel_radius'] = floatval($post['travel_radius3']);
                        $data['per_day_visits'] = intval($post['per_day_visits3']);
                        $data['per_day_walks'] = intval($post['per_day_walks3']);
                        $data['available_times'] = $post['available_times3'];
                        $data['cancellation_policy'] = $post['cancellation_policy3'];
                        $data['additional_services'] = !empty($post['adition_svc3'])?1:0;
                        if ($data['additional_services']) {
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
                        }
                        break;
                    case 4:

                        $data['available_spaces'] = intval($post['available_spaces4']);
                        $data['full_time_home'] = intval($post['full_time_home4']);
                        $data['potty_break'] = $post['potty_break4'];
                        $data['cancellation_policy'] = $post['cancellation_policy4'];
                        $data['additional_services'] = !empty($post['adition_svc4']) ? 1 : 0;
                        if ($data['additional_services']) {
                            $data['holiday_rate'] = $post['holiday_rate4'];
                            $data['additional_dog_rate_plus'] = $post['additional_dog_rate4'];
                            $data['puppy_rate'] = $post['puppy_rate4'];
                            $data['bathing_rate_plus'] = $post['bathing_rate4'];
                            $data['bathing_is_free'] = $post['bathing_is_free4'];
                        }
                        break;
                    case 5:
                        $data['travel_radius'] = floatval($post['travel_radius5']);
                        $data['available_times'] = $post['available_times5'];
                        $data['cancellation_policy'] = $post['cancellation_policy5'];
                        $data['additional_services'] = !empty($post['adition_svc5'])?1:0;
                        if ($data['additional_services']) {
                            $data['holiday_rate'] = $post['holiday_rate5'];
                            $data['additional_dog_rate_plus'] = $post['additional_dog_rate5'];
                            $data['puppy_rate'] = $post['puppy_rate5'];
                            $data['bathing_rate_plus'] = $post['bathing_rate5'];
                            $data['bathing_is_free'] = $post['bathing_is_free5'];
                        }
                        
                        break;
                }
                $this->master->save('mem_services', $data);
            }

            $data = array('mem_host_dog_size' => $post['host_dog_size'], 'mem_host_cat' => intval($post['host_cat']), 'mem_host_puppy_under_one' => intval($post['host_puppy_under_one']), 'mem_different_families_dog' => intval($post['different_families_dog']), 'mem_accept_dog_size' => $post['accept_dog_size'], 'mem_accept_cat' => intval($post['accept_cat']), 'mem_accept_puppy_under_one' => intval($post['accept_puppy_under_one']),

                'mem_home_type' => $post['home_type'], 'mem_have_yard' => $post['have_yard'], 'mem_non_smoke_house' => intval($post['smoke']), 'mem_children' => $post['children'], 'mem_own_dog' => intval($post['dog']), 'mem_own_cat' => intval($post['cat']), 'mem_caged_pet' => intval($post['caged_pet']), 'mem_allow_furniture' => intval($post['allow_furniture']), 'mem_allow_bed' => intval($post['allow_bed']),

                'mem_stay_activities' => $post['stay_activities'], 'mem_breed_prefrences' => $post['breed_prefrences'], 'mem_dog_first_aid' => intval($post['dog_first_aid']), 'mem_oral_medication' => intval($post['oral_medication']), 'mem_injected_medication' => intval($post['injected_medication']), 'mem_senior_dog_care' => intval($post['senior_dog_care']), 'mem_special_need_dog' => intval($post['special_need_dog']), 'mem_daily_exercise' => intval($post['daily_exercise']), 'mem_week_longer_stay' => intval($post['week_longer_stay']));
            $this->member_model->save($data, $this->session->mem_id);

                $res['msg'] = showMsg('success', 'Services have been saved successfully!');
                $res['status'] = 1;
            exit(json_encode($res));
        }
        else{
            $this->data['why_questions'] = $this->question_model->get_rows(array('type' => 'why'));
            $this->data['income_questions'] = $this->question_model->get_rows(array('type' => 'income'));

            $this->data['services'] = $this->service_model->get_rows();
            $this->data['policies'] = $this->master->getRows("policies");
            $this->load->view('sitter/services',$this->data);
        }
    }

    function calendar()
    {
        $this->isMemLogged('sitter');
        $this->load->model('booking_model');
        $this->data['rows'] = $this->booking_model->calendar_bookings($this->session->mem_id);
        $this->load->view('sitter/calendar',$this->data);
    }

    function invite_friend()
    {
        $this->isMemLogged('owner');
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['redirect_url'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;

            $this->form_validation->set_rules('emails', 'Email', 'required');
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());
                $emails = @explode(', ', $post['emails']);
                // exit(json_encode($emails));
                if (count($emails) > 0) {
                    foreach ($emails as $key => $email) {
                        if(filter_var($email, FILTER_VALIDATE_EMAIL) === FALSE) {
                            $res['msg'] = showMsg('error', 'Please enter valid comma separated emails');
                            exit(json_encode($res));
                        }
                    }
                    $new_count = 0;
                    foreach ($emails as $key => $email) {

                        $ref_code = $this->data['mem_data']->mem_referral_code;
                        $referral_signup_link = site_url('referral-signup/'.$ref_code);

                        $mem_data = array('name' => ucfirst($this->data['mem_data']->mem_fname).' '.ucfirst($this->data['mem_data']->mem_lname), "email" => $email, "link" => $referral_signup_link);

                        if(send_site_email($mem_data, 'invite_friend'))
                            $new_count++;
                    }
                    $s = $new_count > 1 ? 's' : '';
                    $res['msg'] = showMsg('success', "Email has been sent to your friend$s !");
                    

                    $res['frm_reset'] = 1;
                    $res['status'] = 1;
                } else {
                    $res['msg'] = showMsg('error', 'Please enter emails!');
                }
            }
            exit(json_encode($res));
        }
        else
            $this->load->view('account/invite-friend', $this->data);
    }

    function profile()
    {
        if($this->session->mem_type == 'sitter') {

            $this->data['row'] = $this->data['mem_data'];

            $this->data['row']->images = $this->master->getRows('gallery', array('ref_id' => $this->data['row']->mem_id, 'ref_type' => 'member'));
            
            $this->load->model('package_model');
            $this->data['pkg_row'] = $this->package_model->get_row($this->data['row']->mem_package_id);

            $this->load->model('service_model');
            $this->data['services'] = $this->service_model->get_mem_services($this->data['row']->mem_id);

            $this->data['sitter_timings'] = $this->master->getRows('sitter_timings', array('mem_id' => $this->session->mem_id));

            $this->data['review_count'] = count_mem_reviews($this->session->mem_id);
            $this->data['avg_mem_rating'] = get_avg_mem_rating($this->session->mem_id);

            $page = intval($this->input->post('load'));
            $page = $page > 0 ? $page : 1;
            $per_page = 10;

            $this->data['total_pages'] = ceil($this->data['review_count']/$per_page);
            $start = ($page-1) * $per_page;

            $res['reached'] = $this->data['total_pages'] > $page ? false : true;

            $this->data['mem_reviews'] = get_mem_reviews($this->session->mem_id, $start, $per_page);
            if($this->input->post('load') > 0) {
                $res['items'] = "";
                $res['found'] = 1;
                $res['load'] = 1;


                if (count($this->data['mem_reviews']) > 0) {
                    $res['found'] = 1;
                    $res['load'] = $page+1;

                    foreach ($this->data['mem_reviews'] as $key => $review_row){
                        $res['items'] .= 
                        '<div class="review hidden">
                            <div class="icoBlk">
                                <div class="ico"><img src="'.get_image_src($review_row->mem_image, 150, true).'" alt=""></div>
                            </div>
                            <div class="txt">
                                <div class="icoTxt">
                                    <div class="title">
                                        <h4>'.$review_row->mem_name.'</h4>
                                        <div class="date">'.format_date($review_row->date).'</div>
                                    </div>
                                    <div class="rateYo" data-rateyo-rating="'.$review_row->rating.'" data-rateyo-read-only="true"></div>
                                </div>
                                <p>'.$review_row->comment.'</p>';
                                if ($reply= get_reply($review_row->id)) :
                                    $res['items'] .=
                                    '<div class="subReview">
                                        <div class="ico"><img src="'.get_image_src($reply->mem_image, 150, true).'" alt=""></div>
                                        <div class="subBlk">
                                            <h5>'.$reply->mem_name.'</h5>
                                            <p>'.$reply->comment.'</p>
                                        </div>
                                    </div>';
                                endif;
                            $res['items'] .=
                            '</div>
                        </div>';
                    }
                }
                exit(json_encode($res));
            }

            $this->data['encoded_id'] = $encoded_id;
            $this->load->view('account/profile', $this->data);
        }
        else
            show_404();
    }

    function report_profile()
    {

        list($type, $id) = @explode('-', doDecode($this->input->post('store')));
        $id=intval($id);
        if($id<1 || $type!='profile' || !$row=$this->member_model->getMember($id, array('mem_status' => 1, 'mem_verified' => 1)))
            die('access denied!');

        $res = array();
        $res['hide_msg'] = 1;
        $res['scroll_to_msg'] = 1;
        $res['status'] = 0;
        $res['frm_reset'] = 1;
        $res['redirect_url'] = 0;

        $this->form_validation->set_rules('reason', 'Reason', 'required');
        if($this->form_validation->run() === FALSE)
        {
            $res['msg'] = validation_errors();
        }else{
            $post=html_escape($this->input->post());
            $this->master->save('reports', array('mem_id' => $this->session->mem_id, 'profile_id' => $id, 'reason' => $post['reason']));
            $res['msg']=showMsg('success', 'Profile reported successfully!');
            $res['status'] = 1;
        }
        exit(json_encode($res));
    }

    function change_phone()
    {
        $this->isMemLogged($this->session->mem_type, true, false, array('owner', 'sitter'), false, false);
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['redirect_url'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;

            $this->form_validation->set_rules('phone', 'Phone', 'required');
            if($this->form_validation->run() === FALSE)
            {
                $res['msg'] = validation_errors();
            }else{
                $post = html_escape($this->input->post());
                if($this->member_model->phoneExists($post['phone'], $this->session->mem_id)){
                    $res['msg'] = showMsg('error', 'Phone Already In Use!');
                    exit(json_encode($res));
                }
                $ary = array('mem_phone' => trim($post['phone']));
                if($post['phone'] != $this->data['mem_data']->mem_phone) {
                    $ary['mem_phone_verified'] = 0;
                }

                $this->member_model->save($ary, $this->session->mem_id);
                $res['msg'] = showMsg('success', 'Phone number successfully updated!');
                $res['redirect_url'] = ' ';
                $res['status'] = 1;
            }
            exit(json_encode($res));
        }
    }

    function verify_phone()
    {
        $this->isMemLogged($this->session->mem_type, true, false, array('owner', 'sitter'), false, false);
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['redirect_url'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;

            $this->form_validation->set_rules('code[]', 'code', 'required|integer');
            $this->form_validation->set_rules('phone', 'Phone', 'required', array('required' => 'Something went wrong!'));
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());
                $code = implode('', $post['code']);
                if(!$this->member_model->getMember($this->session->mem_id, array('mem_phone_code' => $code))){
                    $res['msg'] = showMsg('error', 'Invalid code!');
                    exit(json_encode($res));
                }

                $mem_data = array('mem_phone_code' => '', 'mem_phone_verified' => 1, 'mem_phone' => $post['phone']);
                $this->member_model->save($mem_data, $this->session->mem_id);
                $res['msg'] = showMsg('success', 'Phone Number verified successfully!');
                $res['status'] = 1;
                $res['frm_reset'] = 1;
            }
            exit(json_encode($res));
        }
        die('access denied!');
    }

    function verify_phone_code($is_inner = FALSE)
    {
        $this->isMemLogged($this->session->mem_type, true, false, array('owner', 'sitter'), false, false);
        
        if($this->input->post()){
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['redirect_url'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $post['phone'] = $this->input->post('phone');
            $mem_row = $this->member_model->get_row($this->session->mem_id);
            if(!empty($mem_row->mem_phone) || !empty($post['phone'])) {
                if (!empty($post['phone']) && $this->member_model->phoneExists($post['phone'], $this->session->mem_id)) {
                    $res['msg'] = 'Phone already in use, Please try another!';
                    exit(json_encode($res));
                }
                $mem_phone = empty($post['phone']) ? $mem_row->mem_phone : $post['phone'];
                $code = rand(111111, 999999);
                $this->load->library('twilio');
                $ok = $this->twilio->send_msg($mem_phone, $code." is your PFSC code. Don't share this code with others");
                if ($ok !== TRUE) {
                    $res['msg'] = showMsg('error', $ok);
                    $res['status'] = 0;
                    exit(json_encode($res));
                }
                $ary = array('mem_phone_code' => $code);

                $this->member_model->save($ary, $this->session->mem_id);
                if ($is_inner)
                    return true;
                $res['status'] = 1;
            }
            exit(json_encode($res));
        }
        die('access denied!');
    }
    
    function phone_verification()
    {
        $this->isMemLogged($this->session->mem_type, true, false, array('owner', 'sitter'), false, false);
        if($this->data['mem_data']->mem_phone_verified == 1) {
            $url = $this->session->mem_type == 'owner' ? 'account-settings' : 'dashboard';
            redirect('dashboard');
            exit;
        }
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['redirect_url'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;

            $this->form_validation->set_rules('code[]', 'code', 'required|integer');
            
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());
                $code = @implode('', $post['code']);
                if(!$this->member_model->getMember($this->session->mem_id, array('mem_phone_code' => $code))) {
                    $res['msg'] = showMsg('error', 'Invalid code!');
                    exit(json_encode($res));
                }

                $mem_data = array('mem_phone_code' => NUll, 'mem_phone_verified' => 1);
                $res['redirect_url'] = 'dashboard';
                $this->member_model->save($mem_data, $this->session->mem_id);
                $res['msg'] = showMsg('success', 'Phone Number verified successfully!');
                $res['status'] = 1;
                $res['frm_reset'] = 1;
            }
            exit(json_encode($res));
        }else{
            $this->data['site_content'] = $this->master->getRow('sitecontent', array('ckey' => 'phone_verify'));
            $this->data['site_content'] = unserialize($this->data['site_content']->code);
            $this->load->view("account/verify-phone", $this->data);
        }
    }

    function email_verification()
    {
        $verification_check = $this->data['mem_data']->mem_verified == 0 ? false : true;
        $this->isMemLogged($this->session->mem_type, $verification_check, false, array('owner', 'sitter'), false, false);
        if($this->data['mem_data']->mem_verified == 1) {
            redirect('dashboard');
            exit;
        }
        if($this->input->post()) {
            $res = array();
            $res['frm_reset'] = 0;
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 0;
            $res['status'] = 0;
            $res['redirect_url'] = 0;
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());

                if (!$this->member_model->emailExists($post['email'],$this->session->mem_id)) {
                    $rando = doEncode($this->session->mem_id.'-'.$post['email']);
                    $rando = strlen($rando) > 225 ? substr($rando, 0, 225) : $rando;

                    $this->member_model->save(array('mem_code' => $rando, 'mem_email' => $post['email'], 'mem_verified' => 0), $this->session->mem_id);
                    $verify_link = site_url('verification/' .$rando);

                    $mem_data = array('name' => $this->data['mem_data']->mem_fname.' '.$this->data['mem_data']->mem_lname, "email" => $post['email'], "link" => $verify_link);
                    send_site_email($mem_data, 'change_email');

                    $res['redirect_url'] = ' ';

                    $res['msg'] = showMsg('success', 'Email has been changed successful! Please wait.');
                    setMsg('info', getSiteText('alert', 'verify_email'));

                    $res['status'] = 1;
                    $res['frm_reset'] = 1;
                    $res['hide_msg'] = 1;
                } else {
                    $res['msg'] = showMsg('error', 'Email already exists!');
                }
            }
            exit(json_encode($res));
        } else {
            $this->data['site_content'] = $this->master->getRow('sitecontent', array('ckey' => 'email_verify'));
            $this->data['site_content'] = unserialize($this->data['site_content']->code);
            $this->load->view("account/verify-email", $this->data);
        }
    }

    function resend_email()
    {
        $verification_check = $this->data['mem_data']->mem_verified == 0 ? false : true;
        $this->isMemLogged($this->session->mem_type, $verification_check, false, array('owner', 'sitter'), false, false);

        $res = array();
        $res['hide_msg'] = 0;
        $res['scroll_to_msg'] = 0;
        $res['status'] = 0;
        $res['frm_reset'] = 0;
        $res['redirect_url'] = 0;

        $rando = doEncode($this->session->mem_id.'-'.$this->data['mem_data']->mem_email);
        $rando = strlen($rando) > 225 ? substr($rando, 0, 225) : $rando;
        
        $this->member_model->save(array('mem_code' => $rando), $this->session->mem_id);

        $verify_link = site_url('verification/'.$rando);

        $mem_data = array('name' => $this->data['mem_data']->mem_fname.' '.$this->data['mem_data']->mem_lname, "email" => $this->data['mem_data']->mem_email, "link" => $verify_link);

        $ok = send_site_email($mem_data, 'verify_email');

        $res['msg'] = $ok ? showMsg('success', 'Email sent successfully!') : showMsg('error', 'There is an error occurred, Please try again later!');
        $res['status'] = 1;
        $res['hide_msg'] = 1;
        exit(json_encode($res));
    }
}
?>