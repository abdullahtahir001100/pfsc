<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class MY_Controller extends CI_Controller
{
    public $data = array();

    public function __construct()
    {
        parent::__construct();
        $this->load->library('twilio');
        $this->data['site_settings'] = $this->getSiteSettings();
        $this->data['mem_data'] = $this->getActiveMem();
        $this->data['page'] = $this->uri->segment(1);

		/*$this->master->query("update tbl_members set mem_pkg_status = 2, mem_membership_pref = 0 where mem_membership_auto = 1 and mem_pkg_status = 1 and mem_pkg_expiry_date is not null and TIMESTAMPDIFF(DAY, mem_pkg_expiry_date, CURRENT_TIMESTAMP) > 1");

        $this->master->query("update tbl_bookings set completed = 2 where status = 2 and completed = 1 and canceled = 0 and checkout_time is not null and TIMESTAMPDIFF(HOUR, checkout_time, CURRENT_TIMESTAMP) >= 72");

        $bkings_rows = $this->master->getRows("bookings", "status = 0 and TIMESTAMPDIFF(HOUR, date, CURRENT_TIMESTAMP) >= 72");
        foreach ($bkings_rows as $key => $bk_row) {
            $this->master->query("update tbl_members set mem_vacation_mode = 1 where mem_vacation_mode = 0 and mem_id = ".$bk_row->sitter_id);
        }
        $this->master->query("update tbl_bookings set status = 3 where status = 0 and TIMESTAMPDIFF(HOUR, date, CURRENT_TIMESTAMP) >= 72");

        $msg_rows = $this->master->getRows("chat_msgs", "status='new' and noti=0 and TIMESTAMPDIFF(MINUTE, time, CURRENT_TIMESTAMP) >= 10", '', '', '', 'id', 'chat_id');
        $this->master->query("update tbl_chat_msgs set noti=1 where status='new' and noti=0 and TIMESTAMPDIFF(MINUTE, time, CURRENT_TIMESTAMP) >= 10");
        foreach ($msg_rows as $key => $msg_row) {
            if ($chat_row = $this->master->getRow("chat", ['id' => $msg_row->chat_id])) {
                $mem_id = $chat_row->mem_one == $msg_row->sender_id ? $chat_row->mem_two : $chat_row->mem_one;
                if ($mem_row = $this->master->getRow("members", ['mem_id' => $mem_id])) {
                    $sender_row = $this->master->getRow("members", ['mem_id' => $msg_row->sender_id]);
                    if (!empty($mem_row->email_new_message)) {
                        $mem_data = array('receiver_name' => format_name($mem_row->mem_fname, $mem_row->mem_lname), "email" => $mem_row->mem_email, 'sender_name' => format_name($sender_row->mem_fname, $sender_row->mem_lname), 'sender_fname' => $sender_row->mem_fname, "image" => $sender_row->mem_image, "id" => $sender_row->mem_id, "msg" => (empty($msg_row->msg) ? 'Sent an Attachemnt' : $msg_row->msg));
                        send_site_email($mem_data, 'new_msg_email', 'send-msg');
                    }
                    if (!empty($mem_row->mobile_new_message)) {
                        $name = format_name($sender_row->mem_fname, $sender_row->mem_lname);
                        $msg = getSiteText('email', 'new_msg_email', 'msg');
                        $this->twilio->send_msg($mem_row->mem_phone, $msg, $name);
                    }
                }
            }
        }

        $date = date("d");
        if ($date == '01' || $date == '15') {
            $member_rows = $this->master->getRows("members", "mem_type = 'sitter' and mem_status = 1 and mem_verified = 1 and mem_sitter_verified = 1 and mem_reminder_calendar_email = 0");
            $this->master->query("update tbl_members set mem_reminder_calendar_email = 1 where mem_type = 'sitter' and mem_status = 1 and mem_verified = 1 and mem_sitter_verified = 1");
            foreach ($member_rows as $key => $mem_row) {
                if (!empty($mem_row->email_calendar)) {
                    $name = format_name($mem_row->mem_fname, $mem_row->mem_lname);

                    $mem_data = array('name' => $name, "email" => $mem_row->mem_email, 'to_name' => $mem_row->mem_fname, 'point_link' => site_url('profile-settings#calendar-settings'), 'point_text' => 'Update Calendar');
                    send_site_email($mem_data, 'calendar_update', 'general');
                }
                if (!empty($mem_row->mobile_calendar)) {
                    $name = format_name($mem_row->mem_fname, $mem_row->mem_lname);
                    $msg = getSiteText('email', 'calendar_update', 'msg');
                    $this->twilio->send_msg($mem_row->mem_phone, $msg, $name);
                }
            }
        } elseif ($date == '02' || $date == '16') {
            $this->master->query("update tbl_members set mem_reminder_calendar_email = 0 where mem_type = 'sitter' and mem_status = 1 and mem_verified = 1 and mem_sitter_verified = 1");
        }


        $reminder_rows = $this->master->getRows("members", "mem_status = 1 and mem_verified = 1 and mem_reminder_email = 0 and TIMESTAMPDIFF(HOUR, mem_date, CURRENT_TIMESTAMP) >= 4");
        $this->master->query("update tbl_members set mem_reminder_email = 1 where mem_reminder_email = 0 and TIMESTAMPDIFF(HOUR, mem_date, CURRENT_TIMESTAMP) >= 4");
        foreach ($reminder_rows as $key => $reminder_row) {
            $link = empty($reminder_row->mem_type) ? 'become-a-sitter' : 'become-pet-owner';
            $mem_data = array('name' => format_name($reminder_row->mem_fname, $reminder_row->mem_lname), "email" => $reminder_row->mem_email, 'point_link' => site_url($link), 'point_text' => 'Complete your profile');
            
            send_site_email($mem_data, 'profile-completion-'.$reminder_row->mem_type, 'profile-completion');
        }*/

       
    }

    public function isMemLogged($type, $is_verified = true, $become_check = true, $type_arr = array('owner', 'sitter'), $memberhsip_check = true, $phone_verified = true)
    {

        if (intval($this->session->mem_id)<1 || !$this->session->has_userdata('mem_type') || $this->session->mem_type!=$type) {
            $remember_cookie = $this->input->cookie('pfsc_remember');
            if($remember_cookie && $row = $this->master->getRow('members', array('mem_remember' => $remember_cookie))) {
                $this->session->set_userdata('mem_id', $row->mem_id);
                $this->session->set_userdata('mem_type', $row->mem_type);

                /*
                if(empty($row->mem_verified) || $row->mem_verified==0){
                    redirect('phone-verification', 'refresh');
                    exit;
                }
                */
            } else {
                $this->session->set_userdata('redirect_url', current_url());
                redirect('login', 'refresh');
                exit;
            }
        }
        $this->type_logged_checked($type_arr);
        if($is_verified/* && $this->session->mem_type=='sitter'*/)
            $this->is_verified();
        if($become_check && $this->session->mem_type == 'sitter' && $this->data['mem_data']->mem_sitter_application == 0 && $this->data['mem_data']->mem_sitter_progress < 10) {
            redirect('become-a-sitter', 'refresh');
                exit;
        }
        if($become_check && $this->session->mem_type == 'owner' && $this->data['mem_data']->mem_become_owner == 0) {
            redirect('become-pet-owner', 'refresh');
                exit;
        }
        if($this->data['mem_data']->mem_verified == 1 && $this->data['mem_data']->mem_pkg_status != 1 && $memberhsip_check) {
            redirect('membership', 'refresh');
                exit;
        }
        if($phone_verified)
            $this->is_phone_verified();
    }

    public function type_logged_checked($type_arr)
    {
        if ($this->session->mem_type && !in_array($this->session->mem_type, $type_arr)) {
            redirect('login', 'refresh');
            exit;
        }
    }

    function is_verified()
    {
        if(empty($this->data['mem_data']->mem_verified) || $this->data['mem_data']->mem_verified == 0) {
            redirect('email-verification', 'refresh');
            exit;
        }
    }

    function is_phone_verified()
    {
        if(empty($this->data['mem_data']->mem_phone_verified) || $this->data['mem_data']->mem_phone_verified == 0) {
            redirect('phone-verification', 'refresh');
            exit;
        }
    }

    public function MemLogged()
    {
        $remember_cookie = $this->input->cookie('pfsc_remember');
        if($remember_cookie && $row = $this->master->getRow('members', array('mem_remember' => $remember_cookie))) {
            $this->session->set_userdata('mem_id', $row->mem_id);
            $this->session->set_userdata('mem_type', $row->mem_type);
            redirect('dashboard', 'refresh');
            exit;
        } elseif (($this->session->mem_id > 0) && $this->session->has_userdata('mem_type')) {
            redirect('dashboard', 'refresh');
            exit;
        }
    }

    function getActiveMem()
    {
        $row = $this->master->getRow('members', array('mem_id' => $this->session->mem_id));
        
        if($row) {
            $membership = $this->master->getRow('memberships', ['mem_id' => $this->session->mem_id, 'pkg_mem_type' => $this->session->mem_type]);

            $row = (object) array_merge((array) $row, (array) $membership);
            // pr($row);
        }
        
        return $row;
    }

    function getSiteSettings()
    {
        return $this->master->getRow("siteadmin", array('site_id' => '1'));
    }

    function send_site_email($mem_data, $key)
    {

        // $this->load->model('member_model', 'member');
        $settings = $this->data['site_settings'];
        // $mem_row = $this->member->getMember($mem_id);
        
        $name = $mem_data['name'];
        // $name=$mem_row->mem_fname . ' ' . $mem_row->mem_lname;
        
        $msg_body = getSiteText('email', $key);
        eval("\$msg_body = \"$msg_body\";");
        
        if(!empty($mem_data['link'])){
            // $verify_link = site_url('verification/' .$mem_row->mem_code);
            $msg_body.="<p><a href='{$mem_data['link']}' style='color: #37b36f; text-decoration: none;'>".$mem_data['link']."</a></p>";
        }

        // $emailto = $mem_row->mem_email;
        $emailto = $mem_data['email'];
        $subject = $settings->site_name." - ".getSiteText('email', $key,'subject');
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html;charset=utf-8\r\n";
        $headers .= "From: " . $settings->site_name . " <" . $settings->site_email . ">" . "\r\n";
        $headers .= "Reply-To: " . $settings->site_name . " <" . $settings->site_email . ">" . "\r\n";

        $this->data['email_body'] = $msg_body;
        $this->data['email_subject'] = $subject;
        $ebody = $this->load->view('includes/template-email', $this->data, TRUE);
        if (@mail($emailto, $subject, $ebody, $headers)) {
            return 1;
        } else {
            return 0;
        }
    }

    /*
    function send_signup_email($mem_id)
    {

        $this->load->model('member_model', 'member');
        $settings = $this->data['site_settings'];
        $mem_row = $this->member->getMember($mem_id);
        $verify_link = site_url('verification/' .$mem_row->mem_code);
        $msg_body = "<h4 style='text-align:left;padding:0px 20px;margin-bottom:0px;'>Dear " . $mem_row->mem_fname . ' ' . $mem_row->mem_lname . ",</h4>
        <p style='text-align:left;padding:5px 20px;'>" . getSiteText('email','signup') . "</p>
        <p style='text-align:left;padding:5px 20px;'>Please click on the link below to verify your account.</p>
        <p style='text-align:left;padding:5px 20px;'><a href='$verify_link'>".$verify_link."</a></p>";

        $emailto = $mem_row->mem_email;
        $subject = "Thank you for registering with ".$settings->site_name;
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html;charset=utf-8\r\n";
        $headers .= "From: " . $settings->site_name . " <" . $settings->site_email . ">" . "\r\n";
        $headers .= "Reply-To: " . $settings->site_name . " <" . $settings->site_email . ">" . "\r\n";

        $this->data['email_body'] = $msg_body;
        $this->data['email_subject'] = $subject;
        $ebody = $this->load->view('includes/template-email', $this->data, TRUE);

        if (@mail($emailto, $subject, $ebody, $headers)) {
            return 1;
        } else {
            return 0;
        }
    }
    */
}

class Admin_Controller extends CI_Controller
{

    protected $data = array();

    public function __construct()
    {
        parent::__construct();
        $this->data['adminsite_setting'] = $this->getAdmineSettings();
    }

    public function isLogged()
    {
        if ($this->session->loged_in < 1) {
            $this->session->set_userdata('admin_redirect_url', current_url());
            redirect(ADMIN . '/login', 'refresh');
            exit;
        }
    }

    public function logged()
    {
        if ($this->session->loged_in > 0) {
            redirect(ADMIN , 'refresh');
            exit;
        }
    }

    function getAdmineSettings()
    {
        return $this->master->getRow("siteadmin", array('site_id' => '1'));
    }
}
?>