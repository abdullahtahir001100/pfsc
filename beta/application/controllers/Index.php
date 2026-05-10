<?php

class Index extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('member_model');
        $this->load->model('package_model');
    }

    function index()
    {
        $this->data['site_content'] = $this->master->getRow('sitecontent', array('ckey' => 'home'));
        $this->data['site_content'] = unserialize($this->data['site_content']->code);
        $this->data['services'] = $this->master->getRows('services');

        $this->data['sitters'] = $this->member_model->get_rows(array('mem_type' => 'sitter', 'mem_featured' => 1, 'mem_verified' => 1, 'mem_status' => 1, 'mem_sitter_verified' => 1), '', 4);
        if ($this->session->mem_type == 'sitter') {
            $this->load->model('package_model');
            $this->data['pkg_row'] = $this->package_model->get_row($this->data['mem_data']->mem_package_id);
        }

        $this->data['testimonials'] = $this->master->getRows('testimonials', array('type' => 'owner'));
        $this->data['cities'] = $this->master->getRows('cities');
        $this->load->view("pages/index", $this->data);
    }

    function login()
    {
        $this->MemLogged();
        if($this->input->post()) {
            $res = array();
            $res['frm_reset'] = 0;
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 0;
            $res['status'] = 0;
            $res['redirect_url'] = 0;
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $data = $this->input->post();

                $row = $this->member_model->authenticate($data['email'], $data['password']);
                if (count($row) > 0) {
                    if($row->mem_status== 0){
                        
                        $res['msg'] = showMsg('error', "This account has been suspended, if you have any questions, contact support at ".$this->data['site_settings']->site_email);
                        exit(json_encode($res));
                    }
                    $remember_token = '';
                    if(isset($data['remeberMe'])){
                        $remember_token = doEncode('member-'.$row->mem_id);
                        $cookie = array('name'   => 'remember', 'value'  => $remember_token, 'expire' => (86400*7));
                        $this->input->set_cookie($cookie);
                    }



                    $this->member_model->update(array('mem_deactivate' => 0), array('mem_id' => $row->mem_id, 'mem_deactivate' => 1));
                    $this->member_model->update_last_login($row->mem_id, $remember_token);
                    $this->session->set_userdata('mem_id', $row->mem_id);
                    $this->session->set_userdata('mem_type', $row->mem_type);
                    
                    if ($row->mem_verified == 0)
                        $url = site_url('email-verification');
                    elseif ($row->mem_phone_verified == 0)
                        $url = site_url('phone-verification');
                    elseif (!empty($this->session->redirect_url)){
                        $url = $this->session->redirect_url;
                        $this->session->unset_userdata('redirect_url');
                    }
                    else
                        $url = site_url('dashboard');

                    $res['redirect_url'] = $url;

                    $res['msg'] = showMsg('success', 'Login successful! Please wait.');

                    $res['status'] = 1;
                    $res['frm_reset'] = 1;
                    $res['hide_msg'] = 1;
                } else {
                    $res['msg'] = showMsg('error', 'Invalid email or password');
                }
            }
            exit(json_encode($res));
        } else {
            $this->data['site_content'] = $this->master->getRow('sitecontent', array('ckey' => 'login'));
            $this->data['site_content'] = unserialize($this->data['site_content']->code);
            $this->load->view("account/login", $this->data);
        }
    }

    function register($ref_code = '')
    {
        $this->MemLogged();
        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 0;
            $res['frm_reset'] = 0;
            $res['status'] = 0;

            $this->form_validation->set_rules('fname', 'First Name', 'required');
            $this->form_validation->set_rules('lname', 'Last Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('zip', 'Zip Code', 'required');
            $this->form_validation->set_rules('hear_about', 'How did you hear about us?', 'required');
            if ($this->input->post('hear_about') == 'Other')
                $this->form_validation->set_rules('other_reason', 'Specify other reason', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');
            $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]');
            $this->form_validation->set_rules('confirm', 'Confirm', 'required', array('required' => 'Please accept our terms and conditions'));
            $this->form_validation->set_rules('g-recaptcha-response','Robot','required',array('required'=>'Please verify that you are not robot!'));
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());
                $secret = RECAPTCHA_SECRET_KEY;
                $response=json_decode(file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$this->input->post('g-recaptcha-response')."&remoteip=".$_SERVER['REMOTE_ADDR']), true);
                if($response['success'] == false){
                    $res['msg'] = showMsg('error','Please verify that you are not robot!');
                    exit(json_encode($res));
                }
                $mem_row = $this->member_model->emailExists($post['email']);
                if (count($mem_row) == '0') {

                    $rando = doEncode(rand(99,999).'-'.$post['email']);
                    $rando = strlen($rando) > 225 ? substr($rando, 0, 225) : $rando;

                    $mem_referral_code = randCode(6);
                    while ( true) {
                        if (!$this->member_model->get_row($mem_referral_code, 'mem_referral_code'))
                            break;
                        $mem_referral_code = randCode(6);
                    }
                    $hear_about = $post['hear_about'] == 'Other' ? $post['other_reason'] : $post['hear_about'];
                    $save_data = array('mem_fname' => ucfirst($post['fname']), 'mem_lname' => ucfirst($post['lname']), 'mem_email' => $post['email'], 'mem_pswd' => doEncode($post['password']), 'mem_code' => $rando, 'mem_type' => 'owner', 'mem_hear_about' => $hear_about, 'mem_zip' => $post['zip'], 'mem_status' => 1, 'mem_last_login' => date('Y-m-d H:i:s'), 'mem_referral_code' => $mem_referral_code);

                    if(!empty($post['zip'])) {
                        $coordinates = get_location_detail($post['zip']);
                        $save_data['mem_map_lat'] = $coordinates->Latitude;
                        $save_data['mem_map_lng'] = $coordinates->Longitude;
                    }

                    $this->load->library('my_stripe');
                    $save_data['mem_stripe_id'] = $this->my_stripe->save_customer(array('name' => ucfirst($post['fname']).' '.ucfirst($post['lname']), 'email' => $post['email'], 'phone' => $post['phone'], "description" => $this->data['site_settings']->site_name." Customer ".ucfirst($post['fname']).' '.ucfirst($post['lname'])));

                    $mem_id = $this->member_model->save($save_data);
                    $this->session->set_userdata('mem_id', $mem_id);
                    $this->session->set_userdata('mem_type', 'owner');

                    if($ref_row = $this->member_model->get_row($ref_code, 'mem_referral_code')) {

                        $ref_signup_data = array('mem_id' => $ref_row->mem_id, 'ref_mem_id' => $this->session->mem_id, 'reward' => 0);
                        $this->master->save("ref_signups", $ref_signup_data);

                        $txt = "Your friend ".ucfirst($post['fname'])." ".ucfirst($post['lname'])." signed up with your referral link. You will be rewarded after he/she completes his/her profile!";
                        save_notificaiton($ref_row->mem_id, 'owner', $this->session->mem_id, $txt);
                    }

                    $res['msg'] = showMsg('success', getSiteText('alert', 'registration'));

                    $verify_link = site_url('verification/' .$rando);
                    $mem_data = array('name' => ucfirst($post['fname']).' '.ucfirst($post['lname']), "email" => $post['email'], "link" => $verify_link);
                    send_site_email($mem_data, 'signup');

                    $res['redirect_url'] = site_url('email-verification');
                    $res['status'] = 1;
                    $res['frm_reset'] = 1;
                } else {
                    $res['msg'] = showMsg('error', 'E-mail Address Already In Use!');
                }
            }
            exit(json_encode($res));
        } else {
            $this->data['site_content'] = $this->master->getRow('sitecontent', array('ckey' => 'signup'));
            $this->data['site_content'] = unserialize($this->data['site_content']->code);
            $this->load->view("account/register", $this->data);
        }
    }

    public function facebook_login()
    {
        $res = array();
        $res['hide_msg'] = 0;
        $res['scroll_top'] = 0;
        $res['frm_reset'] = 0;
        $res['status'] = 0;
        $post = $this->input->post();
        if (!empty($post['name']) && !empty($post['id'])) {
            if ($row = $this->member_model->socialIdExists('facebook', $post['id'])) {
                if($row->mem_status == 0) {
                    $res['msg'] = showMsg('error', 'Your account has been blocked!');
                    exit(json_encode($res));
                }
                $this->session->set_userdata('mem_id', $row->mem_id);
                $this->session->set_userdata('mem_type', $row->mem_type);
            } else { 

                if($post['email'] != '') {
                    $mem_row = $this->member_model->emailExists($post['email']);
                    if (count($mem_row) > 0)
                        $post['email'] = '';
                }

                if (!empty($post['picture']['data']['url'])) {
                    $image = save_mem_social_image($post['picture']['data']['url']);
                    /*$image = @file_get_contents($post['picture']['data']['url']);
                    $image = @file_get_contents('https://graph.facebook.com/' . $post['id'] . '/picture?type=large');
                    $dir = UPLOAD_PATH . "/members/image_" . $post['id'] . '.jpg';
                    @file_put_contents($dir, $image);*/
                    /*$image_name = "image_" . $post['id'] . '.jpg';
                    $dir = UPLOAD_PATH . "/members/" . $image_name;
                    create_file_copy($post['picture']['data']['url'], $dir);
                    generate_thumb(UPLOAD_PATH . "/members/", UPLOAD_PATH . "/members/", $image_name, 40, 'ico_');
                    generate_thumb(UPLOAD_PATH . "/members/", UPLOAD_PATH . "/members/", $image_name, 150);*/
                    
                }
                $arr = @explode(" ", $post['name']);
                $new_vals = array(
                    'mem_type' => 'owner',
                    'mem_social_type' => 'facebook',
                    'mem_social_id' => $post['id'],
                    'mem_fname' => $arr[0],
                    'mem_lname' => $arr[1],
                    'mem_email' => $post['email'],
                    'mem_image' => $image,
                    'mem_status' => 1,
                    'mem_verified' => 1
                );

                $this->load->library('my_stripe');
                $new_vals['mem_stripe_id'] = $this->my_stripe->save_customer(array('name' => ucfirst($new_vals['mem_fname']).' '.ucfirst($new_vals['mem_lname']), 'email' => $new_vals['mem_email'], "description" => $this->data['site_settings']->site_name." Customer ".ucfirst($new_vals['mem_fname']).' '.ucfirst($new_vals['mem_lname'])));

                $mem_id = $this->member_model->save($new_vals);

                $this->member_model->update_last_login($mem_id);
                $this->session->set_userdata('mem_type', 'owner');
                $this->session->set_userdata('mem_id', $mem_id);
            }
            $res['redirect_url'] = site_url('become-pet-owner');
            $res['status'] = 1;
        }
        exit(json_encode($res));
    }

    function sitter_register($ref_code = '')
    {
        $this->MemLogged();
        if($this->input->post()){
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 0;
            $res['frm_reset'] = 0;
            $res['status'] = 0;

            $this->form_validation->set_rules('fname', 'First Name', 'required');
            $this->form_validation->set_rules('lname', 'Last Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('zip', 'Zip Code', 'required');
            $this->form_validation->set_rules('hear_about', 'How did you hear about us?', 'required');
            if ($this->input->post('hear_about') == 'Other')
                $this->form_validation->set_rules('other_reason', 'Specify other reason', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');
            $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]');
            $this->form_validation->set_rules('confirm', 'Confirm', 'required', array('required' => 'Please accept our terms and conditions'));
            $this->form_validation->set_rules('g-recaptcha-response','Robot','required',array('required'=>'Please verify that you are not robot!'));
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());
                $secret = RECAPTCHA_SECRET_KEY;
                $response=json_decode(file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secret."&response=".$this->input->post('g-recaptcha-response')."&remoteip=".$_SERVER['REMOTE_ADDR']), true);
                if($response['success'] == false){
                    $res['msg'] = showMsg('error','Please verify that you are not robot!');
                    exit(json_encode($res));
                }
                
                $mem_row = $this->member_model->emailExists($post['email']);
                if (count($mem_row) == '0') {
                    $rando = doEncode(rand(99,999).'-'.$post['email']);
                    $rando = strlen($rando)>225?substr($rando, 0, 225):$rando;

                    $mem_referral_code = randCode(6);
                    while ( true) {
                        if (!$this->member_model->get_row($mem_referral_code, 'mem_referral_code'))
                            break;
                        $mem_referral_code = randCode(6);
                    }
                    
                    $hear_about = $post['hear_about'] == 'Other' ? $post['other_reason'] : $post['hear_about'];
                    $arr = array('mem_fname' => ucfirst($post['fname']), 'mem_lname' => ucfirst($post['lname']), 'mem_email' => $post['email'], 'mem_pswd' => doEncode($post['password']), 'mem_code' => $rando, 'mem_type' => 'sitter', 'mem_hear_about' => $hear_about, 'mem_zip' => $post['zip'], 'mem_status' => 1, 'mem_last_login' => date('Y-m-d H:i:s'), 'mem_referral_code' => $mem_referral_code);
                    if(!empty($post['zip'])) {
                        $coordinates = get_location_detail($post['zip']);
                        $arr['mem_map_lat'] = $coordinates->Latitude;
                        $arr['mem_map_lng'] = $coordinates->Longitude;
                    }

                    $this->load->library('my_stripe');
                    $arr['mem_stripe_id'] = $this->my_stripe->save_customer(array('name' => ucfirst($post['fname']).' '.ucfirst($post['lname']), 'email' => $post['email'], 'phone' => $post['phone'], "description" => $this->data['site_settings']->site_name." Customer ".ucfirst($post['fname']).' '.ucfirst($post['lname'])));

                    $mem_id = $this->member_model->save($arr);
                    $this->session->set_userdata('mem_id', $mem_id);
                    $this->session->set_userdata('mem_type', 'sitter');

                    if($ref_row = $this->member_model->get_row($ref_code, 'mem_referral_code')){

                        $ref_signup_data = array('mem_id' => $ref_row->mem_id, 'ref_mem_id' => $this->session->mem_id, 'reward' => 0);
                        $this->master->save("ref_signups", $ref_signup_data);

                        $txt="Your friend ".ucfirst($post['fname'])." ".ucfirst($post['lname'])." signed up with your referral link. You will be rewarded after they complete their first lesson";
                        save_notificaiton($ref_row->mem_id, 'sitter', $this->session->mem_id, $txt);
                    }

                    $res['msg'] = showMsg('success', getSiteText('alert', 'registration'));

                    $verify_link = site_url('verification/' .$rando);
                    $mem_data=array('name' => ucfirst($post['fname']).' '.ucfirst($post['lname']), "email" => $post['email'], "link" => $verify_link);
                    send_site_email($mem_data, 'signup');

                    $res['redirect_url'] = site_url('email-verification');
                    $res['status'] = 1;
                    $res['frm_reset'] = 1;
                } else {
                    $res['msg'] = showMsg('error', 'E-mail Address Already In Use!');
                }
            }
            exit(json_encode($res));
        } else {
            $this->data['site_content'] = $this->master->getRow('sitecontent', array('ckey' => 'sitter_signup'));
            $this->data['site_content'] = unserialize($this->data['site_content']->code);
            $this->load->view("account/register-sitter", $this->data);
        }
    }

    function pay_package($id = 0)
    {
        $this->isMemLogged($this->session->mem_type, true, true, array('owner', 'sitter'), false, false);
        $id = intval($id);
        $this->load->model('package_model');
        $this->load->model('payment_methods_model');
        if ($this->data['pkg_row'] = $this->package_model->get_row_where(array('id' => $id, 'type' => $this->session->mem_type))) {
            $this->load->library('my_stripe');
            if ($this->input->post()) {
                $res = array();
                $res['hide_msg'] = 0;
                $res['scroll_to_msg'] = 1;
                $res['status'] = 0;
                $res['frm_reset'] = 0;
                $res['redirect_url'] = 0;
                $post = html_escape($this->input->post());
                if (empty($this->data['pkg_row']->one_time))
                    $this->form_validation->set_rules('pkg_type', 'Type', 'required|in_list[monthly,yearly]', array('required' => "Something went wrong!", 'in_list' => "Something went wrong!"));
                $this->form_validation->set_rules('nonce', 'Nonce', 'required', array('required' => "Something went worng, Please try again later!"));
                $this->form_validation->set_rules('confirm', 'Confirm', 'required', array('required' => 'Please accept our terms and conditions'));

                if($this->form_validation->run() === FALSE) {
                    $res['msg'] = validation_errors();
                } else {

                    $price = 0;
                    if ($this->data['pkg_row']->price > 0/* && $this->data['mem_data']->mem_pkg_status == 0*/ || $this->data['pkg_row']->one_time == 1)
                        $price = $this->data['pkg_row']->price;
                    /*
                    if (empty($pkg_row->one_time))
                        $price += $this->data['pkg_row']->{$post['pkg_type'].'_price'};
                    */
                    if ($this->data['pkg_row']->device_price > 0/* && $this->data['mem_data']->mem_pkg_status == 0*/)
                        $price += $this->data['pkg_row']->device_price;

                    $data = array('pkg_mem_type' => $this->session->mem_type, 'mem_id' => $this->session->mem_id, 'mem_package_id' => $id, 'mem_pkg_type' => NULL, 'mem_pkg_start_date' => NULL, 'mem_pkg_expiry_date' => NULL, 'mem_pkg_status' => 1, 'mem_membership_pref' => 0, 'mem_membership_auto' => 0, 'mem_subscription_id' => NULL, 'mem_pkg_price_id' => NULL);
                    
                    if ($this->data['pkg_row']->type == 'sitter' && !empty($this->data['pkg_row']->membership))
                        $data['mem_membership_pref'] = 1;

                    // $mem_data['mem_stripe_id'] = $this->my_stripe->save_customer(array('name' => ucfirst($this->data['mem_data']->mem_fname).' '.ucfirst($this->data['mem_data']->mem_lname), 'email' => $this->data['mem_data']->mem_email, 'phone' => $this->data['mem_data']->mem_phone, "description" => $this->data['site_settings']->site_name." Customer ".ucfirst($this->data['mem_data']->mem_fname).' '.ucfirst($this->data['mem_data']->mem_lname)));

                    if(!$payment_method = $this->my_stripe->create_payment_method($this->data['mem_data']->mem_stripe_id, $this->input->post('nonce'))) {
                        $res['msg'] = showMsg("error", "Something went wrong, Please try again later!");
                        exit(json_encode($res));
                    }

                    $last_digits = $payment_method->last4;
                    $method_token = $payment_method->id;
                    $expiry = get_month_name($payment_method->exp_month).', '.$payment_method->exp_year;
                    $image = str_replace(' ', '-', strtolower($payment_method->brand)).'.png';

                    $save_data = array('mem_id' => $this->session->mem_id, 'last_digits' => $last_digits, 'expiry' => $expiry, 'method_token' => $method_token, 'image' => $image, 'default_method' => 1);

                    if($this->payment_methods_model->get_default_method()) {
                        $this->my_stripe->make_defualt_payment_method($this->data['mem_data']->mem_stripe_id, $method_token);
                        $this->payment_methods_model->save(array('default_method' => 0), $this->session->mem_id, 'mem_id');
                    }
                    $id = $this->payment_methods_model->save($save_data);
                    $this->payment_methods_model->save(array('encoded_id' => doEncode('pm-'.$id)), $id);

                    if (empty($this->data['pkg_row']->one_time)) {
                        $subscription = $this->my_stripe->subscrib_customer($this->data['mem_data']->mem_stripe_id, $this->data['pkg_row']->{$post['pkg_type'].'_subscription_id'});
                        if($subscription->status != 'active') {
                            $res['msg'] = showMsg('error', 'Something went worng, Please try again later!');
                            exit(json_encode($res));
                        }
                        $data['mem_pkg_price_id'] = $this->data['pkg_row']->{$post['pkg_type'].'_subscription_id'};
                        $data['mem_subscription_id'] = $subscription->id;

                        $data['mem_membership_auto'] = 1;
                        $data['mem_pkg_type'] = $post['pkg_type'];
                        $data['mem_pkg_start_date'] = date('Y-m-d H:i:s', $subscription->current_period_start);
                        $data['mem_pkg_expiry_date'] = date('Y-m-d H:i:s', $subscription->current_period_end);

                        $mem_data = array('name' => ucfirst($this->data['mem_data']->mem_fname).' '.ucfirst($this->data['mem_data']->mem_lname), "email" => $this->data['mem_data']->mem_email, "pkg_name" => $this->data['pkg_row']->title, "pkg_type" => ucfirst($post['pkg_type']), 'start_date' => format_date($subscription->current_period_start), 'end_date' => format_date($subscription->current_period_end), 'total' => format_amount($price+$this->data['pkg_row']->{$post['pkg_type'].'_price'}), 'pkg_type_price' => format_amount($this->data['pkg_row']->{$post['pkg_type'].'_price'}), 'device_cost' => format_amount($this->data['pkg_row']->device_price));
                        send_site_email($mem_data, 'new_membreship_'.$this->session->mem_type);
                    } else {
                        $mem_data = array('name' => ucfirst($this->data['mem_data']->mem_fname).' '.ucfirst($this->data['mem_data']->mem_lname), "email" => $this->data['mem_data']->mem_email, "pkg_name" => $this->data['pkg_row']->title, 'total' => format_amount($price));
                        send_site_email($mem_data, 'new_membreship_one_time');
                    }

                    if ($price > 0) {
                        $charge_id = $this->my_stripe->charge($this->data['mem_data']->mem_stripe_id, $method_token, $price, "Stripe Charge for ".$this->data['mem_data']->mem_email);
                        if(empty($charge_id)){
                            $res['msg'] = showMsg('error', 'Something went worng, Please try again later!');
                            exit(json_encode($res));
                        }
                    }

                    if ($this->data['mem_data']->mem_membership_auto == 1)
                        $this->my_stripe->subscription_cancel($this->data['mem_data']->mem_subscription_id);

                    $this->load->model('transaction_model');
                    $trx_id = $this->transaction_model->save_trx($this->session->mem_id, $this->session->mem_type, ($price+$this->data['pkg_row']->{$post['pkg_type'].'_price'}), $charge_id, null, $this->data['pkg_row']->title.' membership package', 1);
                    

                    $membership = $this->master->getRow('memberships', ['mem_id' => $this->session->mem_id, 'pkg_mem_type' => $this->session->mem_type]);
                    
                    $this->master->save('memberships', $data, 'pkg_id', $membership->pkg_id);

                    $save_mem_data = ['mem_reminder_email' => 1];

                    if ($this->session->mem_type == 'sitter' && $this->data['mem_data']->mem_pkg_status == 0 && $this->data['mem_data']->mem_sitter_application == 0) {
                        $res['msg'] = showMsg('success' , 'Your application has been saved successfully!');
                        $save_mem_data['mem_sitter_application'] = 1;


                        $email_data['site_name'] = $this->data['site_settings']->site_name;
                        $email_data['site_email'] = $this->data['site_settings']->site_email;
                        $email_data['site_noreply_email'] = $this->data['site_settings']->site_noreply_email;
                        $email_data['subject'] = "New Sitter Application Alert - ".$this->data['site_settings']->site_name;

                        $email_data['to_email'] = $this->data['site_settings']->site_email;

                        $email_data['msg'] = '<h3>New Sitter Application Alert</h3>';
                        $email_data['msg'] .= '<table ><tbody>
                        <tr><th align="left">Name:</th><td>'. $this->data['mem_row']->mem_fname.' '.$this->data['mem_row']->mem_lname .'</td></tr>
                        <tr><th align="left">Date:</th><td>'. date('m/d/Y h:i a') .'</td></tr>
                        </tbody></table>';
                        $email_data['msg'] .= '<p style="text-align: center"><a href="'.site_url(ADMIN.'/sitter-applications/view/'.$this->session->mem_id).'">View Application</a></p>';


                        send_custom_email($email_data);
                    }
                    else
                        $res['msg'] = showMsg('success' , 'You purchased membership successfully!');

                    $this->member_model->save($save_mem_data, $this->session->mem_id);

                    if ($this->session->mem_type == 'owner') {
                        $mem_data = array('name' => format_name($this->data['mem_data']->mem_fname, $this->data['mem_data']->mem_lname), "email" => $this->data['mem_data']->mem_email);
                        send_site_email($mem_data, 'book-sitter', 'book-sitter');
                    

                        $ref_row = $this->master->getRow('ref_signups', array('ref_mem_id' => $this->session->mem_id, 'reward' => 0));
                        if ($ref_row) {
                        
                            $ref_mem = $this->master->getRow('members', array('mem_id' => $ref_row->mem_id));
                            $this->load->model('promocode_model');
                            $counpon_data = array('code_type' => 'fixed', 'amount' => 20, 'codes' => 1, 'code_used' => 0, 'expiry_date' => date('Y-m-d', strtotime("+20 days")), 'status' => 1);
                            $counpon_data['code'] = randCode(6);
                            while(true){
                                if(!$this->promocode_model->get_row_where(array('code' => $counpon_data['code'])))
                                    break;
                                $counpon_data['code'] = randCode(6);
                            }
                            $this->promocode_model->save($counpon_data);

                            $this->master->save("ref_signups", ['reward' => 1], 'id', $ref_row->id);

                            $mem_data = array('name' => ucfirst($this->data['mem_data']->mem_fname).' '.ucfirst($this->data['mem_data']->mem_lname), "email" => $ref_mem->mem_email, "coupon_code" => $counpon_data['code']);
                            send_site_email($mem_data, 'referral_signedup');
                        }
                    }

                    $res['redirect_url'] = site_url('dashboard');
                    $res['status'] = 1;
                    $res['hide_msg'] = 1;
                }
                exit(json_encode($res));
            } else {
                $this->load->view("account/credit-card", $this->data);
            }
        }
        else
            show_404();
    }

    function become_sitter()
    {
        $this->isMemLogged('sitter', true, false, array('sitter'), false, false);
        $this->load->model('question_model');
        $this->load->model('service_model');
        $this->load->model('package_model');
        if($this->data['mem_data']->mem_sitter_application > 0) {
            redirect('dashboard');
            exit;
        }

        if($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;

            $this->form_validation->set_message('integer', 'Please select a valid {field}');
            $this->form_validation->set_rules('progress', 'Progress', 'required|integer', array('required' => 'Something went wrong!', 'integer' => 'Something went wrong!'));
            /*if ($this->data['mem_data']->mem_sitter_progress+1 != $this->input->post('progress') && !in_array($this->input->post('progress'), array(5, 6))) {
                $res['msg'] = showMsg('error', 'Something went wront, Please try agin later!');
                exit(json_encode($res));
            }*/
            switch ($this->input->post('progress')) {
                case 1:
                    $this->form_validation->set_rules('sitter_reason', 'Why are you becoming a PFSC sitter?', 'required');
                    $this->form_validation->set_rules('monthly_income', 'Expected average income each month?', 'required');
                    $this->form_validation->set_rules('inspection', 'Home Inspection', 'required');
                    break;
                case 2:
                    $this->form_validation->set_rules('fname', 'First Name', 'required');
                    $this->form_validation->set_rules('lname', 'Last Name', 'required');
                    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
                    $this->form_validation->set_rules('profile_heading', 'Profile Header', 'required');
                    $this->form_validation->set_rules('dob', 'Date of Birth', 'required');
                    
                    $this->form_validation->set_rules('ssn', 'Social Security Number', 'required');
                    $this->form_validation->set_rules('dln', 'Driver’s License Number', 'required');
                    
                    $this->form_validation->set_rules('travel_radius', 'Maximum travel distance', 'required|numeric');
                    $this->form_validation->set_rules('state', 'State', 'required', array('required' => 'Please select a {field}'));
                    $this->form_validation->set_rules('address1', 'Address 1', 'required');
                    $this->form_validation->set_rules('city', 'City or State', 'required');
                    $this->form_validation->set_rules('zip', 'Zip Code', 'required');
                    $this->form_validation->set_rules('profile_bio', 'Profile Bio', 'required');
                    break;
                case 3:
                    $this->form_validation->set_rules('phone', 'Phone', 'required');
                    $this->form_validation->set_rules('contact_name', 'Contact Name', 'required');
                    $this->form_validation->set_rules('contact_phone', 'Contact Phone', 'required');
                    break;
                case 4:
                    $this->form_validation->set_rules('services[]', 'Service', 'required|integer', array('required' => 'Please select at-least one {field}', 'integer' => 'Please select valid {field}'));
                    break;
                case 5:
                    $this->form_validation->set_rules('services[]', 'Services', 'required|integer');
                    $this->form_validation->set_rules('prices[]', 'Prices', 'required|numeric',array('numeric'=>'{field} should be numeric'));
                    break;
                case 6:
                    $this->form_validation->set_rules('services[]', 'Services', 'required|integer');
                    $this->form_validation->set_rules('prices[]', 'Prices', 'required|numeric',array('numeric'=>'{field} should be numeric'));
                    break;
                case 7:
                    $this->form_validation->set_rules('host_dog_size', 'What size dogs will you host in your home?', 'required');
                    // $this->form_validation->set_rules('host_dog_size', 'What size dogs will you host in your home?', 'required|is_in_string[small,medium,large,giant])');
                    $this->form_validation->set_rules('host_cat', 'Do you want to host cats?', 'required');
                    $this->form_validation->set_rules('host_puppy_under_one', 'Do you want to host puppies under 1 year old?', 'required');
                    $this->form_validation->set_rules('different_families_dog', 'Do you plan to host dogs from different families at the same time?', 'required');
                    $this->form_validation->set_rules('accept_dog_size', 'What size dogs do you accept?', 'required');;
                    // $this->form_validation->set_rules('accept_dog_size', 'What size dogs do you accept?', 'required|is_in_string[small,medium,large,giant])');;
                    $this->form_validation->set_rules('accept_cat', 'Do you accept cats?', 'required');
                    $this->form_validation->set_rules('accept_puppy_under_one', 'Do you accept puppies under 1 year old?', 'required');
                    break;
                case 8:
                    $this->form_validation->set_rules('home_type', 'Home Type', 'required');
                    $this->form_validation->set_rules('have_yard', 'Have Yard', 'required');
                    $this->form_validation->set_rules('smoke', 'Does anyone smoke?', 'required');
                    $this->form_validation->set_rules('children', 'Children in home?', 'required');
                    $this->form_validation->set_rules('cat', 'Have any cat?', 'required');
                    $this->form_validation->set_rules('caged_pet', 'Caged pets?', 'required');
                    $this->form_validation->set_rules('allow_furniture', 'Allowed on furniture?', 'required');
                    $this->form_validation->set_rules('allow_bed', 'Allowed on bed?', 'required');
                    break;
                case 9:
                    $this->form_validation->set_rules('images[]', 'Image', 'required', array('required' => 'Please Select at-least one {field}'));
                    break;
                case 10:
                    $this->form_validation->set_rules('stay_activities', 'What sort of activities will a dog enjoy on a stay with you?', 'required');
                    $this->form_validation->set_rules('breed_prefrences', 'What would you like to know about a dog before sitting him or her? Do you have any breed preferences?', 'required');
                    $this->form_validation->set_rules('dog_first_aid', 'Do you know dog first aid and/or CPR?', 'integer');
                    $this->form_validation->set_rules('oral_medication', 'Can you administer oral medication to dogs?', 'integer');
                    $this->form_validation->set_rules('injected_medication', 'Can you administer oral medication to dogs?', 'integer');

                    $this->form_validation->set_rules('senior_dog_care', "Do you have experience taking care of senior dogs?", 'integer');
                    $this->form_validation->set_rules('special_need_dog', "Do you have experience taking care of special needs dogs?", 'integer');
                    $this->form_validation->set_rules('daily_exercise', "Can you provide daily exercise for high-energy dogs?", 'integer');
                    $this->form_validation->set_rules('week_longer_stay', "Are you willing to accept stays longer than one week?", 'integer');
                    break;
            }

            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());
                switch ($post['progress']) {
                    case 1:
                        $data = array('mem_sitter_reason' => $post['sitter_reason'], 'mem_monthly_income' => $post['monthly_income'], 'mem_inspection' => $post['inspection'], 'mem_sitter_progress' => $post['progress']);
                        break;
                    case 2:
                        if(empty($this->data['mem_data']->mem_image))  {
                            $res['msg'] = showMsg('error', 'Please upload profile picture!');
                            exit(json_encode($res));
                        }
                        if(!$this->master->getRow('states',array('code' => $post['state']))) {
                            $res['msg'] = showMsg('error', 'Please select a valid State!');
                            exit(json_encode($res));
                        }
                        if ($this->member_model->emailExists($post['email'],$this->session->mem_id)) {
                            $res['msg'] = showMsg('error', 'Email already in use, Please try another!');
                            exit(json_encode($res));
                        }
                        
                        $data = array('mem_fname' => ucfirst($post['fname']), 'mem_lname' => ucfirst($post['lname']), 'mem_profile_heading' => ucfirst($post['profile_heading']), 'mem_dob' => db_format_date($post['dob']), 'mem_ssn' => doEncode($post['ssn']), 'mem_dln' => doEncode($post['dln']), 'mem_travel_radius' => floatval($post['travel_radius']), 'mem_state' => $post['state'], 'mem_city' => $post['city'], 'mem_zip' => $post['zip'], 'mem_address1' => $post['address1'], 'mem_address2' => $post['address2'], 'mem_about' => $this->input->post('profile_bio'), 'mem_sitter_progress'=>$post['progress']);
                        if(!empty($post['zip']) && $this->data['mem_data']->mem_zip != $post['zip']) {
                            $coordinates = get_location_detail($post['zip']);
                            $data['mem_map_lat'] = $coordinates->Latitude;
                            $data['mem_map_lng'] = $coordinates->Longitude;
                        }
                        break;
                    case 3:
                        if ($this->member_model->phoneExists($post['phone'], $this->session->mem_id)) {
                            $res['msg'] = showMsg('error', 'Phone already in use, Please try another!');
                            exit(json_encode($res));
                        }
                        if (empty($this->data['mem_data']->mem_phone_verified) || $post['phone']!= $this->data['mem_data']->mem_phone){
                            $res['msg'] = showMsg('error', 'Please verify your Phone!');
                            exit(json_encode($res));
                        }
                        $data = array('mem_contact_name' => ucfirst($post['contact_name']), 'mem_contact_phone' => $post['contact_phone'], 'mem_sitter_progress'=>$post['progress']);
                        break;
                    case 4:
                        foreach ($post['services'] as $key => $service) {
                            if (!$this->service_model->get_row($service)) {
                                $res['msg'] = showMsg('error', 'Please select valid service');
                                exit(json_encode($res));
                            }
                        }
                        break;
                    case 5:
                        if(count($post['services'])<1 && count($post['prices'])<1) {
                            $res['msg'] = showMsg('error', 'Please select at-least one Service!');
                            exit(json_encode($res));
                        }

                        if(count($post['services']) != count($post['prices'])) {
                            $res['msg'] = showMsg('error', 'Inconsistent data of services and prices!');
                            exit(json_encode($res));
                        }

                        foreach ($post['services'] as $service) {
                            if (!$this->service_model->get_row($service)) {
                                $res['msg'] = showMsg('error', 'Please select valid service');
                                exit(json_encode($res));
                            }
                        }

                        $this->master->delete('mem_services', 'mem_id',$this->session->mem_id);
                        foreach ($post['services'] as $key => $service) {
                            $this->master->save('mem_services', array('mem_id'=>$this->session->mem_id, 'service_id'=>$service, 'price'=>$post['prices'][$key]));
                        }
                        break;
                    case 6:
                        foreach ($post['services'] as $key => $service) {
                            $service_data = array();
                            switch ($service) {
                                case 1:
                                    $service_data['service_for'] = $post['service_for1'];
                                    $service_data['available_spaces'] = intval($post['available_spaces1']);
                                    $service_data['full_time_home'] = intval($post['full_time_home1']);
                                    $service_data['potty_break'] = $post['potty_break1'];
                                    $service_data['flex_availability'] = intval($post['flex_availability1']);
                                    $service_data['cancellation_policy'] = $post['cancellation_policy1'];
                                    $service_data['additional_services'] = !empty($post['adition_svc1'])?1:0;
                                    if ($service_data['additional_services']) {
                                        $service_data['holiday_rate'] = $post['holiday_rate1'];
                                        $service_data['additional_dog_rate_plus'] = $post['additional_dog_rate1'];

                                        $service_data['extended_stay_rate'] = $post['extended_stay_rate1'];
                                        $service_data['extended_stay_days'] = $post['extended_stay_days1'];

                                        $service_data['puppy_rate'] = $post['puppy_rate1'];

                                        $service_data['bathing_rate_plus'] = $post['bathing_rate1'];
                                        $service_data['bathing_is_free'] = $post['bathing_is_free1'];

                                        $service_data['pick_drop_rate_plus'] = $post['pick_drop_rate1'];
                                        $service_data['cat_care_rate'] = $post['cat_care_rate1'];
                                        $service_data['additional_cat_rate_plus'] = $post['additional_cat_rate1'];
                                    }
                                    break;
                                case 2:
                                    $service_data['service_for'] = $post['service_for2'];
                                    $service_data['travel_radius'] = floatval($post['travel_radius2']);
                                    $service_data['full_time_home'] = intval($post['full_time_home2']);
                                    $service_data['potty_break'] = $post['potty_break2'];
                                    $service_data['cancellation_policy'] = $post['cancellation_policy2'];
                                    $service_data['additional_services'] = !empty($post['adition_svc2'])?1:0;
                                    if ($service_data['additional_services']) {
                                        $service_data['holiday_rate'] = $post['holiday_rate2'];
                                        $service_data['additional_dog_rate_plus'] = $post['additional_dog_rate2'];
                                        $service_data['extended_stay_rate'] = $post['extended_stay_rate2'];
                                        $service_data['extended_stay_days'] = $post['extended_stay_days2'];
                                        $service_data['puppy_rate'] = $post['puppy_rate2'];
                                        $service_data['bathing_rate_plus'] = $post['bathing_rate2'];
                                        $service_data['bathing_is_free'] = $post['bathing_is_free2'];
                                        $service_data['cat_care_rate'] = $post['cat_care_rate2'];
                                        $service_data['additional_cat_rate_plus'] = $post['additional_cat_rate2'];
                                    }

                                    break;
                                case 3:
                                    $service_data['service_for'] = $post['service_for3'];
                                    $service_data['travel_radius'] = floatval($post['travel_radius3']);
                                    $service_data['per_day_visits'] = intval($post['per_day_visits3']);
                                    $service_data['per_day_walks'] = intval($post['per_day_walks3']);
                                    $service_data['available_times'] = $post['available_times3'];
                                    $service_data['cancellation_policy'] = $post['cancellation_policy3'];
                                    $service_data['additional_services'] = !empty($post['adition_svc3'])?1:0;
                                    if ($service_data['additional_services']) {
                                        $service_data['sixty_minute_rate_plus'] = $post['sixty_minute_rate3'];
                                        $service_data['holiday_rate'] = $post['holiday_rate3'];
                                        $service_data['additional_dog_rate_plus'] = $post['additional_dog_rate3'];
                                        $service_data['extended_stay_rate'] = $post['extended_stay_rate3'];
                                        $service_data['extended_stay_days'] = $post['extended_stay_days3'];
                                        $service_data['puppy_rate'] = $post['puppy_rate3'];
                                        $service_data['bathing_rate_plus'] = $post['bathing_rate3'];
                                        $service_data['bathing_is_free'] = $post['bathing_is_free3'];
                                        $service_data['cat_care_rate'] = $post['cat_care_rate3'];
                                        $service_data['additional_cat_rate_plus'] = $post['additional_cat_rate3'];
                                    }

                                    break;
                                case 4:
                                    $service_data['available_spaces'] = intval($post['available_spaces4']);
                                    $service_data['full_time_home'] = intval($post['full_time_home4']);
                                    $service_data['potty_break'] = $post['potty_break4'];
                                    $service_data['cancellation_policy'] = $post['cancellation_policy4'];
                                    $service_data['additional_services'] = !empty($post['adition_svc4'])?1:0;
                                    if ($service_data['additional_services']) {
                                        $service_data['holiday_rate'] = $post['holiday_rate4'];
                                        $service_data['additional_dog_rate_plus'] = $post['additional_dog_rate4'];
                                        $service_data['puppy_rate'] = $post['puppy_rate4'];
                                        $service_data['bathing_rate_plus'] = $post['bathing_rate4'];
                                        $service_data['bathing_is_free'] = $post['bathing_is_free4'];
                                    }

                                    break;
                                case 5:
                                    $service_data['travel_radius'] = floatval($post['travel_radius5']);
                                    $service_data['available_times'] = $post['available_times5'];
                                    $service_data['cancellation_policy'] = $post['cancellation_policy5'];
                                    $service_data['additional_services'] = !empty($post['adition_svc5'])?1:0;
                                    if ($service_data['additional_services']) {
                                        $service_data['holiday_rate'] = $post['holiday_rate5'];
                                        $service_data['additional_dog_rate_plus'] = $post['additional_dog_rate5'];
                                        $service_data['puppy_rate'] = $post['puppy_rate5'];
                                        $service_data['bathing_rate_plus'] = $post['bathing_rate5'];
                                        $service_data['bathing_is_free'] = $post['bathing_is_free5'];
                                        // $service_data['pick_drop_rate_plus'] = $post['pick_drop_rate5'];
                                    }

                                    break;
                            }
                            if (!empty($service_data))
                                $this->master->update('mem_services', $service_data, array('mem_id' => $this->session->mem_id, 'service_id' =>$service));
                        }
                        $data = array('mem_sitter_progress' => $post['progress']);
                        break;
                    case 7:
                        if(!in_array($post['host_cat'], array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option for Do you want to host cats?');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['host_puppy_under_one'], array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option for Do you want to host puppies under 1 year old?');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['different_families_dog'], array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option for Do you plan to host dogs from different families at the same time?');
                            exit(json_encode($res));
                        }

                        if(!in_array($post['accept_cat'],array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option for Do you accept cats?');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['accept_puppy_under_one'],array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option for Do you accept puppies under 1 year old?');
                            exit(json_encode($res));
                        }

                        $data = array('mem_host_dog_size' => $post['host_dog_size'], 'mem_host_cat' => intval($post['host_cat']), 'mem_host_puppy_under_one' => intval($post['host_puppy_under_one']), 'mem_different_families_dog' => intval($post['different_families_dog']), 'mem_accept_dog_size' => $post['accept_dog_size'], 'mem_accept_cat' => intval($post['accept_cat']), 'mem_accept_puppy_under_one' => intval($post['accept_puppy_under_one']), 'mem_sitter_progress' => $post['progress']);
                        break;
                    case 8:
                        if(!in_array($post['home_type'],array('House', 'Apartment', 'Farm'))) {
                            $res['msg'] = showMsg('error', 'Please select valid home type!');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['have_yard'],array('Fenced', 'Unfenced', 'No'))) {
                            $res['msg'] = showMsg('error', 'Please select valid home type!');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['smoke'],array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option from Does anyone smoke?');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['children'],array('0-5', '6-12', 'No'))) {
                            $res['msg'] = showMsg('error', 'Please select valid home type!');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['cat'],array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option from Have any cat?');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['caged_pet'],array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option from Caged pets?');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['allow_furniture'],array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option from Allowed on furniture?');
                            exit(json_encode($res));
                        }
                        if(!in_array($post['allow_bed'],array(0, 1))) {
                            $res['msg'] = showMsg('error', 'Please select valid option from Allowed on bed?');
                            exit(json_encode($res));
                        }

                        $data = array('mem_home_type' => $post['home_type'], 'mem_have_yard' => $post['have_yard'], 'mem_non_smoke_house' => intval($post['smoke']), 'mem_children' => $post['children'], 'mem_own_dog' => intval($post['dog']), 'mem_own_cat' => intval($post['cat']), 'mem_caged_pet' => intval($post['caged_pet']), 'mem_allow_furniture' => intval($post['allow_furniture']), 'mem_allow_bed' => intval($post['allow_bed']), 'mem_sitter_progress' => $post['progress']);
                        break;
                    case 9:
                        $new_images = $this->master->getRows('gallery', array('ref_id' => null, 'ref_type' => 'member'));
                        $mem_images = $this->master->getRows('gallery', array('ref_id' => $this->session->mem_id, 'ref_type' => 'member'));
                        if (count($post['images'])<1 || $post['images'][0]==''/* || count($mem_images)<1*/) {
                            $res['msg'] = showMsg('error', 'Please select images!');
                            exit(json_encode($res));
                        }
                        foreach ($new_images as $key => $img) {
                            if(in_array($img->image, $post['images']))
                                $this->master->save('gallery',array('ref_id' => $this->session->mem_id), 'id', $img->id);
                        }
                        $data = array('mem_sitter_progress' => $post['progress']);
                        break;
                    case 10:
                        $data = array('mem_stay_activities' => $post['stay_activities'], 'mem_breed_prefrences' => $post['breed_prefrences'], 'mem_dog_first_aid' => intval($post['dog_first_aid']), 'mem_oral_medication' => intval($post['oral_medication']), 'mem_injected_medication' => intval($post['injected_medication']), 'mem_senior_dog_care' => intval($post['senior_dog_care']), 'mem_special_need_dog' => intval($post['special_need_dog']), 'mem_daily_exercise' => intval($post['daily_exercise']), 'mem_week_longer_stay' => intval($post['week_longer_stay']), 'mem_sitter_progress' => $post['progress']);
                        break;
                }

                if (!empty($data)) {
                    $data['mem_calendar_updation_date'] = date("Y-m-d H:i:s");
                    $this->member_model->save($data, $this->session->mem_id);
                }
                $res['status'] = 1;
                $res['hide_msg'] = 0;
            }
            exit(json_encode($res));
        } else {
            $this->data['why_questions'] = $this->question_model->get_rows(array('type' => 'why'));
            $this->data['income_questions'] = $this->question_model->get_rows(array('type' => 'income'));
            $this->data['policies'] = $this->master->getRows("policies");
            $this->data['services'] = $this->service_model->get_rows();
            $this->data['packages'] = $this->package_model->get_rows(array('type' => 'sitter'));
            $this->data['mem_data']->images = $this->master->getRows('gallery', array('ref_id' => $this->session->mem_id, 'ref_type' => 'member'));
            $this->load->view("sitter/become-sitter", $this->data);
        }
    }

    function become_pet_sitter()
    {
        $this->MemLogged();
        $this->data['site_content'] = $this->master->getRow('sitecontent', array('ckey' => 'become_pet_sitter'));
        $this->data['site_content'] = unserialize($this->data['site_content']->code);

        $this->data['testimonials'] = $this->master->getRows('testimonials', array('type' => 'sitter'));
        $this->load->view("sitter/become-pet-sitter", $this->data);
    }

    function logout()
    {
        $this->session->unset_userdata('mem_id');
        $this->session->unset_userdata('mem_type');
        $this->session->unset_userdata('redirect_url');
        $this->load->helper('cookie');
        delete_cookie('remember');
        redirect('login', 'refresh');
        exit;
    }

    function forgot()
    {
        $this->MemLogged();
        if ($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;

            $this->form_validation->set_rules('email' , 'Email' , 'required|valid_email');
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
                $res['status'] = 0;
            } else {
                $post = $this->input->post();
                if ($mem = $this->member_model->forgotEmailExists($post['email'])) {
                    // $settings = $this->data['site_settings'];
                    $rando = doEncode(randCode(rand(15, 20)));
                    $this->master->save('members', array('mem_code' => $rando), 'mem_id', $mem->mem_id);

                    $reset_link = site_url('reset/' . $rando);
                    $mem_data = array('name' => $mem->mem_fname.' '.$mem->mem_lname, "email" => $mem->mem_email, "link" => $reset_link);
                    send_site_email($mem_data, 'forgot_password');

                    $res['msg'] = showMsg('success','We’ve sent a reset password link to the email address you entered to reset your password. If you don’t see the email, check your spam folder or email!');


                    $res['status'] = 1;
                    $res['frm_reset'] = 1;
                } else {
                    $res['msg'] = showMsg('error', 'No such email address exists. Please try again!');
                    $res['status'] = 0;
                }
            }
            exit(json_encode($res));
        }else{
            $this->data['site_content'] = $this->master->getRow('sitecontent', array('ckey' => 'forgot'));
            $this->data['site_content'] = unserialize($this->data['site_content']->code);
            $this->load->view("account/forgot-password", $this->data);
        }
    }

    function reset_password()
    {
        $reset_id = intval($this->session->userdata('reset_id'));
        if ($row = $this->member_model->getMember($reset_id)) {
            if ($this->input->post()) {
                $res = array();
                $res['hide_msg'] = 0;
                $res['scroll_to_msg'] = 0;
                $res['status'] = 0;
                $res['frm_reset'] = 0;
                $res['redirect_url'] = 0;

                $reset_id = intval($this->session->userdata('reset_id'));
                if ($row = $this->member_model->getMember($reset_id)) {
                    $this->form_validation->set_rules('pswd', 'New Password', 'required');
                    $this->form_validation->set_rules('cpswd', 'Confirm Password', 'required|matches[pswd]');
                    if($this->form_validation->run() === FALSE) {
                        $res['msg'] = validation_errors();
                    } else {

                        $post = html_escape($this->input->post());

                        $this->member_model->save(array('mem_pswd' => doEncode($post['pswd'])), $reset_id);
                        $this->session->unset_userdata('reset_id');
                        $res['msg'] = showMsg('success', 'You have successfully reset your password!');

                        $res['redirect_url'] = site_url('login');
                        $res['status'] = 1;
                        $res['frm_reset'] = 1;
                        $res['hide_msg'] = 1;
                    }
                } else {
                    $res['msg'] = showMsg('error', 'Something is wrong, try again later!');
                }
                exit(json_encode($res));

            } else {
                $this->data['site_content'] = $this->master->getRow('sitecontent', array('ckey' => 'reset'));
                $this->data['site_content'] = unserialize($this->data['site_content']->code);
                $this->load->view("account/reset-password", $this->data);
            }
        } else {
            redirect('', 'refresh');
            exit;
        }
    }

    function reset($vcode)
    {
        if ($row = $this->member_model->getMemCode($vcode)) {
            $this->member_model->save(array('mem_code' => ''), $row->mem_id);
            $this->session->set_userdata('reset_id', $row->mem_id);
            redirect('reset-password', 'refresh');
            exit;
        } else {
            redirect('', 'refresh');
            exit;
        }
    }

    function verification($vcode = '')
    {
        // $this->MemLogged();
        if ($row = $this->member_model->getMemCode($vcode, intval($this->session->mem_id))) {
            if ($this->session->has_userdata('mem_id') && $this->session->mem_id != $row->mem_id) {
                setMsg('info', 'You are already logged in with different email!');
                redirect('dashboard', 'refresh');
                exit;
            }
            $this->member_model->save(array('mem_verified' => 1, 'mem_code' => ''), $row->mem_id);

            $mem_data = array('name' => format_name($row->mem_fname, $row->mem_lname), "to_name" => $row->mem_fname, "email" => $row->mem_email);
            send_site_email($mem_data, 'welcome-'.$row->mem_type, 'welcome-'.$row->mem_type);
            
            // $redirect_url = $this->session->mem_type == 'owner' ? 'account-settings' : 'dashboard';
            setMsg('success', 'Your account has been successfully verified!');
            redirect('dashboard', 'refresh');
            exit;
        } else {
            redirect('', 'refresh');
            exit;
        }
    }
    
    function search()
    {
        $this->load->model('breed_model');
        $this->load->model('service_model');
        if ($this->input->post('cmd') != '' && $post = $this->input->post()) {
            // exit(json_encode($post));
            header('Content-Type: application/json');
            $output = array();

            if (!empty($post['zip'])) {
                $coordinates = get_location_detail($post['zip']);
                $output['lat'] = $post['lat'] = $coordinates->Latitude;
                $output['lng'] = $post['lng'] = $coordinates->Longitude;
            }
            $rows = $this->member_model->search_members($post);
            
            $output['test'] = $this->db->last_query();
            $output['rows'] = $rows;
            $output['post'] = $post;
            
            if (count($rows) > 0) {
                
                foreach ($rows as $key => $row) {
                    $this->load->model('package_model');
                    $pkg_row = $this->package_model->get_row($row->mem_package_id);
                    $sitter_timings = $this->master->getRows('sitter_timings', array('mem_id' => $row->mem_id));
                    $days = get_week_days();
                    $not_available_days = '';
                    foreach ($days as $day_key => $day) {
                        $not_available_days .= (empty($sitter_timings[$day_key]->day) || $sitter_timings[$day_key]->day == $day) && empty($sitter_timings[$day_key]->available) ? "'".$day_key."'," : '';
                    }
                    $srNo = $key+1;
                    $output['sitter'][$key] = '
                    <div class="srchItm">
                        <div class="icoBlk">
                            <div class="ico"><img src="'.get_image_src($row->mem_image, '150', true).'" alt=""></div>
                            <div class="rateBlk">
                                <div class="rating"><div class="rateYo" data-rateyo-rating="'.round($row->mem_avg_rating, 1).'" data-rateyo-read-only="true"></div> <small>('.count_mem_reviews($row->mem_id).')</small></div>
                            </div>
                        </div>
                        <div class="txt">
                            <h2><i>'.($srNo).'.&nbsp;</i> '.format_name($row->mem_fname, $row->mem_lname).(!empty($row->mem_bg_check)?'<span class="bg_check">
                                    <em><strong>'.$this->data['site_settings']->site_background_check_heading.'</strong>'.$this->data['site_settings']->site_background_check_txt.'</em>
                                </span>':'').(!empty($pkg_row->membership)?'<span class="mem_check">
                                    <em><strong>'.$this->data['site_settings']->site_membership_approved_heading.'</strong>'.$this->data['site_settings']->site_membership_approved_txt.'</em>
                                </span>':'').(!empty($row->mem_inspected)?'<span class="home_inspect">
                                    <em><strong>'.$this->data['site_settings']->site_home_inspected_heading.'</strong>'.$this->data['site_settings']->site_home_inspected_txt.'</em>
                                </span>':'').'
                            </h2>
                            <div class="slogan">'.$row->mem_profile_heading.'</div>
                            <div class="locate">'.$row->mem_city.', '.$row->mem_state.', '.$row->mem_zip.'</div>
                            '.(($this->session->mem_type!='sitter')?favorite_btn($row->mem_id, 'sitter'):'').'
                            <!-- <div class="calendar popBtn" data-popup="calendar"></div> -->
                            <div class="calendar"><div data-date-start-date="0d" data-date-days-of-week-disabled="'. trim($not_available_days, ',').'" class="datepicker datepicker-dropdown dropdown-menu datepicker-orient-right datepicker-orient-bottom calendarDate"></div></div>
                            <p>'.short_text($row->mem_about).'</p>
                            <div class="price"><em>'.$row->price.'<small>/'.$row->price_label.'</small></em></div>
                        </div>
                        <a href="'.profile_url($row->mem_id,$row->mem_fname.' '.$row->mem_lname).'" target="_blank"></a>
                    </div>
                    ';
                    $output['locations'][$key] = (array(format_name($row->mem_fname,$row->mem_lname), $row->mem_map_lat, $row->mem_map_lng, $row->mem_id, '', strval($srNo)));
                }
            } else {
                $output['no_result'] = '<div class="srchItm"><div class="txt"><p>No result found.</p></div></div>';
            }
            exit(json_encode($output));

            
        } else {
            $this->data['services'] = $this->service_model->get_rows();
        
            $this->data['post'] = $this->input->post();
            $this->data['city'] = $this->input->get('city');
            if (!empty($this->data['city'])) {
                $coordinates = get_location_detail($this->data['city']);
                $this->data['city_lat'] = $coordinates->Latitude;
                $this->data['city_lng'] = $coordinates->Longitude;
            }
            $this->data['max_price'] = $this->member_model->get_max_rate();
            $this->data['pet_breeds']= $this->breed_model->get_rows();
            $this->load->view('pages/search', $this->data);
        }
    }

    function profile($encoded_id, $slug)
    {
        $id = intval(doDecode($encoded_id));
        if($this->data['row'] = $this->member_model->get_sitter($id)) {
            $this->data['row']->images = $this->master->getRows('gallery', array('ref_id' => $this->data['row']->mem_id, 'ref_type' => 'member'));
            $this->load->model('package_model');
            $this->data['pkg_row'] = $this->package_model->get_row_where(array('membership' => 1, 'id' => $this->data['row']->mem_package_id));

            $this->load->model('service_model');
            $this->data['services'] = $this->service_model->get_mem_services($this->data['row']->mem_id);

            $this->data['sitter_timings'] = $this->master->getRows('sitter_timings', array('mem_id' => $id));

            $this->data['review_count'] = count_mem_reviews($id);
            $this->data['avg_mem_rating'] = get_avg_mem_rating($id);

            $page = intval($this->input->post('load'));
            $page = $page > 0 ? $page : 1;
            $per_page = 10;

            $this->data['total_pages'] = ceil($this->data['review_count']/$per_page);
            $start = ($page-1) * $per_page;

            $res['reached'] = $this->data['total_pages'] > $page ? false : true;

            $this->data['mem_reviews'] = get_mem_reviews($id, $start, $per_page);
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
            // print_query();
            show_404();
    }

    /*
    public function facebook_login()
    {
        include_once APPPATH . "libraries/Facebook/autoload.php";

        $fb = new Facebook\Facebook(array(
        'app_id' => '457436055279682', // Replace {app-id} with your app id
        'app_secret' => '0bc6080a44cbf339860a5a970c40ae03',
        'default_graph_version' => 'v2.9'
        ));

        $helper = $fb->getRedirectLoginHelper();
        $permissions = array('email'); // Optional permissions
        $loginUrl = $helper->getLoginUrl(base_url('ajax/fb_callback'), $permissions);
        $fb_login_url = ($loginUrl);
        redirect($fb_login_url, 'refresh');
        exit;
    }
    */

    public function google_login()
    {
        include_once APPPATH . "libraries/Google/autoload.php";

        $client_id = '299122313852-if8fpgfmi0hs61afjls7ef6nvkm867ij.apps.googleusercontent.com';
        $client_secret = '4WpFYC6PutSLqSmAEe0BZ05X';
        $redirect_uri = base_url('google-callback');

        $client = new Google_Client();
        $client->setClientId($client_id);
        $client->setClientSecret($client_secret);
        $client->setRedirectUri($redirect_uri);
        $client->addScope("email");
        $client->addScope("profile");
        $authUrl = $client->createAuthUrl();

        redirect(urldecode($authUrl), 'refresh');
    }

    public function twitter_login()
    {

       /*include_once APPPATH . "libraries/Twitter/OAuth.php";
       include_once APPPATH . "libraries/Twitter/twitteroauth.php";

       $client_id = '  ihs0ekv7iq91XlLbvACwod4jA';
       $client_secret = 'N0JnOSSL8BYH8a5ISPHp0YMSHatZFLa3TZfLcBfySTjetG6a0r';
       $redirect_uri = site_url('ajax/twitter_callback');

       $connection = new TwitterOAuth($client_id, $client_secret);

       $request_token = $connection->getRequestToken($redirect_uri); 
       pr($request_token);

       
       $this->session->set_userdata('oauth_token',$request_token['oauth_token']);
       $this->session->set_userdata('oauth_token_secret',$request_token['oauth_token_secret']);

       $authUrl = $connection->getAuthorizeURL($request_token['oauth_token']);
       redirect(urldecode($authUrl), 'refresh');
       exit;*/

       include_once APPPATH . "libraries/Twitter/autoload.php";
        // use Abraham\TwitterOAuth\TwitterOAuth;
       $client_id = '  ihs0ekv7iq91XlLbvACwod4jA';
       $client_secret = 'N0JnOSSL8BYH8a5ISPHp0YMSHatZFLa3TZfLcBfySTjetG6a0r';
       $redirect_uri = site_url('ajax/twitter_callback');

       $connection = new Abraham\TwitterOAuth\TwitterOAuth($client_id, $client_secret);
       $request_token = $connection->oauth('oauth/request_token', array('oauth_callback' => $redirect_uri));
       $this->session->set_userdata('oauth_token',$request_token['oauth_token']);
       $this->session->set_userdata('oauth_token_secret',$request_token['oauth_token_secret']);
       $authUrl = $connection->url('oauth/authorize', array('oauth_token' => $request_token['oauth_token']));
       redirect(urldecode($authUrl), 'refresh');
       exit;
    }
}

?>