<?php

class Notifications extends MY_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->isMemLogged($this->session->mem_type);
		$this->load->model('notification_model');
	}

	function settings()
	{
        if($this->input->post()) {
        	$this->load->model('member_model');
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;
            $res['msg'] = '';

            $post = html_escape($this->input->post());

            $save_data = array(
            	'email_new_message' => intval($post['email_new_message']),
            	'email_new_booking' => intval($post['email_new_booking']),
            	'email_declined_booking' => intval($post['email_declined_booking']),
            	'email_accept_booking' => intval($post['email_accept_booking']),
            	'email_confirm_booking' => intval($post['email_confirm_booking']),
            	'email_checkin' => intval($post['email_checkin']),
            	'email_cancel_booking' => intval($post['email_cancel_booking']),
            	'email_calendar' => intval($post['email_calendar']),
            	'email_marketing' => intval($post['email_marketing']),

            	'mobile_new_message' => intval($post['mobile_new_message']),
            	'mobile_new_booking' => intval($post['mobile_new_booking']),
            	'mobile_declined_booking' => intval($post['mobile_declined_booking']),
            	'mobile_accept_booking' => intval($post['mobile_accept_booking']),
            	'mobile_confirm_booking' => intval($post['mobile_confirm_booking']),
            	'mobile_checkin' => intval($post['mobile_checkin']),
            	'mobile_cancel_booking' => intval($post['mobile_cancel_booking']),
            	'mobile_calendar' => intval($post['mobile_calendar']),
            	'mobile_marketing' => intval($post['mobile_marketing']),

            );

            $this->member_model->save($save_data, $this->session->mem_id);

            $res['msg'] = showMsg('success', 'Notifications settings has been saved!');
            $res['status'] = 1;
            $res['hide_msg'] = 1;
            exit(json_encode($res));
        }
        else
        	$this->load->view($this->session->mem_type."/notification-settings", $this->data);
    }
	
	function index($page = 1, $noti = NULL)
	{
		$page = intval($page);
		if ($page > 0 && $page <= 5) {

			$this->data['noti'] = $noti;

			$per_page = 10;
			$total = $this->notification_model->count_rows_where(array('mem_id' => $this->session->mem_id, 'mem_type' => $this->session->mem_type));
			$total = $total > 50 ? 50 : $total;
			$total_pages = ceil($total/$per_page);

			$this->load->library('pagination');
			$this->config->load('pagination');

			$config = $this->config->item('pagination');        
			$config['base_url'] = base_url('notifications');
			$config['total_rows'] = $total;
			$config['per_page'] = $per_page;
			$this->pagination->initialize($config); 
			$this->data['links'] = $this->pagination->create_links();

			$start = ($page-1)*$per_page;

			mark_seen_notifications();
			$this->data['rows'] = $this->notification_model->get_notifications(array('n.mem_id' => $this->session->mem_id, 'n.mem_type' => $this->session->mem_type), $start, $per_page, 'desc');
			$this->load->view("account/notifications", $this->data);	
		}
		else
			show_404();
		
	}

	function mark_seen_noti()
	{
		mark_seen_notifications();
		echo 'ok';
	}
}
?>