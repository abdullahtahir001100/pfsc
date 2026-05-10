<?php

class Bookings extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->isMemLogged($this->session->mem_type);
        $this->load->model('member_model');
        $this->load->model('booking_model');
        $this->load->model('payment_methods_model');
        $this->load->model('service_model');
        $this->load->model('transaction_model');
        $this->load->model('pet_model');
        
        $this->load->library('my_stripe');
        $this->load->library('twilio');
    }

    function index()
    {
        $this->isMemLogged('owner');
        if($this->input->post()) {
            $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id);
            $res['items'] = "";
            $res['reached'] = true;
            $res['found'] = 1;
            $res['load'] = 1;

            $type = strtolower(trim($this->input->post('store')));
            $res['type'] = $type;
            
            if(!in_array($type, array('pending', 'upcoming', 'completed', 'cancelled'))) {
                $res['items'] = '<div class="jobBlk semi color hidden"><ul class="lst"><li>No booking available</li></ul></div>';
                exit(json_encode($res));
            }


            $page = intval($this->input->post('load'));
            $page = $page > 0 ? $page : 1;
            $per_page = 20;
            $total = $this->booking_model->total_type_bookings($type, $condition);

            $total_pages = ceil($total/$per_page);
            $start = ($page-1) * $per_page;

            $res['reached'] = $total_pages > $page ? false : true;


            $bookings = $this->booking_model->get_type_bookings($type, $condition, $start, $per_page, 'desc');
            if (count($bookings) > 0) {
                $res['found'] = 1;
                $res['load'] = $page+1;

                foreach ($bookings as $key => $booking){
                    $res['items'] .= 
                    '<div class="jobBlk hidden">
                        <ul class="lst">
                            <li>
                                <div class="icoBlk">
                                    <div class="ico"><img src="'.get_image_src($booking->mem_image, 300, true).'" alt="'.$booking->mem_name.'"></div>
                                    <div class="name">'.$booking->mem_name.' <em>'.$booking->service.'</em></div>
                                </div>
                            </li>
                            <li class="price_bold">'.format_amount(calc_booking_total($booking, 'owner', true)).'</li>
                            <li class="date">'.format_date($booking->start_date).'</li>
                            <li>'.get_confirmed_status($booking).'</li>
                        </ul>';
                        if ($booking->status != 2 && $booking->completed != 2)
                        // if ($type=='pending')
                            $res['items'] .= '<a href="'. site_url('request-detail/'.$booking->encoded_id).'"></a>';
                        else
                            $res['items'] .= '<a href="'. site_url('booking-detail/'.$booking->encoded_id).'"></a>';
                    $res['items'] .= '</div>';
                }
            }
            else
                $res['items'] = '<div class="jobBlk semi color hidden"><ul class="lst"><li>No booking available</li></ul></div>';
            exit(json_encode($res));
        }
        else
            $this->load->view("owner/bookings", $this->data); 
    }

    function jobs()
    {
        $this->isMemLogged('sitter');
        if($this->input->post()) {
            $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id);
            $res['items'] = "";
            $res['reached'] = true;
            $res['found'] = 1;
            $res['load'] = 1;

            $type = strtolower(trim($this->input->post('store')));
            $res['type'] = $type;
            
            if(!in_array($type, array('pending', 'upcoming', 'completed', 'cancelled'))) {
                $res['items'] = '<div class="jobBlk semi color hidden"><ul class="lst"><li>No Booking available</li></ul></div>';
                exit(json_encode($res));
            }

            /*$count_function_name = 'total_'.$type.'_bookings';
            $function_name = 'get_'.$type.'_bookings';*/

            $page = intval($this->input->post('load'));
            $page = $page >0 ? $page : 1;
            $per_page = 20;
            $total = $this->booking_model->total_type_bookings($type, $condition);

            $total_pages = ceil($total/$per_page);
            $start = ($page-1) * $per_page;

            $res['reached'] = $total_pages > $page ? false : true;

            $bookings = $this->booking_model->get_type_bookings($type, $condition, $start, $per_page, 'desc');
            if (count($bookings) > 0) {
                $res['found'] = 1;
                $res['load']=$page+1;

                foreach ($bookings as $key => $booking){
                    $res['items'] .= 
                    '<div class="jobBlk hidden">
                        <ul class="lst">
                            <li>
                                <div class="icoBlk">
                                    <div class="ico"><img src="'.get_image_src($booking->mem_image, 300, true).'" alt="'.$booking->mem_name.'"></div>
                                    <div class="name">'.$booking->mem_name.' <em>'.$booking->service.'</em></div>
                                </div>
                            </li>
                            <li class="price_bold">'.format_amount(calc_booking_total($booking, 'sitter', true)).'</li>
                            <li class="date">'.format_date($booking->start_date).'</li>
                            <li>'.get_confirmed_status($booking, 1).'</li>
                        </ul>';
                        if ($booking->status!=2 && $booking->completed!=2)
                        // if ($type=='pending')
                            $res['items'] .= '<a href="'. site_url('request-detail/'.$booking->encoded_id).'"></a>';
                        else
                            $res['items'] .= '<a href="'. site_url('job-detail/'.$booking->encoded_id).'"></a>';
                    $res['items'] .= '</div>';
                }
            }
            else
                $res['items'] = '<div class="jobBlk semi color hidden"><ul class="lst"><li>No Booking available</li></ul></div>';
            exit(json_encode($res));
        }
        else
            $this->load->view("sitter/jobs", $this->data); 
    }

    function booking_detail($encoded_id = '')
    {
        $this->data['encoded_id'] = empty($encoded_id) ? $this->input->post('store') : $encoded_id;
        $id = intval(substr(doDecode($this->data['encoded_id']), 4));
        $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 2);
        if($this->data['row'] = $this->booking_model->get_booking($id, $condition)) {
            $this->data['row']->images = $this->master->getRows('gallery', array('ref_id' => $id, 'ref_type' => 'booking'));
            $this->data['row']->cancellation_policy = ucfirst($this->data['row']->cancellation_policy);

            $this->data['policy'] = $this->master->getRow("policies", ['title' => $this->data['row']->cancellation_policy]);

            /*
                if ($this->session->mem_type == 'owner' && $booking->completed == 1)
                    $this->mark_complete_booking($this->data['encoded_id']);
            */
            $this->booking_model->save(array($this->session->mem_type.'_noti' => 0), $id);
            if ($this->session->mem_type == 'owner') {
                $this->data['refund_row'] = $this->transaction_model->get_row_where(array('booking_id' => $id, 'amount <' => 0));
                $this->load->view("owner/booking-detail", $this->data);
            }
            else{
                $this->data['sitter_payment'] = $this->transaction_model->get_row_where(array('booking_id' => $id, 'mem_id' => $this->data['row']->sitter_id, 'mem_type' => 'sitter'));
                $this->load->view("sitter/job-detail", $this->data); 
            }
        }
        else
            show_404();
    }

    function on_location()
    {
        $this->isMemLogged('sitter');
        $encoded_id = $this->input->post('store');
        $id = intval(substr(doDecode($encoded_id), 4));
        $condition = array(/*'mem_type<>' => $this->session->mem_type, */'sitter_id' => $this->session->mem_id, 'b.status' => 2, 'b.canceled' => 0, 'b.completed' => 0, 'b.on_location' => 0, 'b.cancelled_request' => 0);
        $res = array('status' => 0);
        if($booking = $this->booking_model->get_booking($id, $condition)) {
            $this->booking_model->save(array('owner_noti' => 1, 'on_location' => 1, 'location_time' => date('Y-m-d H:i:s')), $id);

            $txt = 'Pet sitter '.format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' has checked in the location for '.$booking->service.' <a href="'.site_url('booking-detail/'.$encoded_id).'">View Booking</a>';
            $link = site_url('booking-detail/'.$encoded_id);
            save_notificaiton($booking->owner_id, 'owner', $this->session->mem_id, $txt, $link);

            if (!empty($booking->email_checkin)) {
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);

                $mem_data = array('name' => $name, "email" => $booking->mem_email, "service" => $booking->service, 'to_name' => $booking->mem_fname, 'point_link' => $link, 'point_text' => 'View Booking');

                send_site_email($mem_data, 'checkin_booking', 'general');
            }
            if (!empty($booking->mobile_checkin)) {
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);
                $msg = getSiteText('email', 'checkin_booking', 'msg');
                $this->twilio->send_msg($booking->mem_phone, $msg, $name);
            }

            $res['status'] = 1;
            exit(json_encode($res));
        }
        die('access denied');
    }

    function review_box()
    {
        $this->data['encoded_id'] = $this->input->post('store');
        $id = intval(substr(doDecode($this->data['encoded_id']), 4));
        $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 2, 'b.canceled' => 0, 'b.completed>' => 0, 'b.on_location' => 1);
        $res = array('status' => 0);
        if($booking = $this->booking_model->get_booking($id, $condition)) {
            if($this->session->mem_type == 'owner') {
                if ($booking->completed == 1)
                    $res['data'] = $this->load->view('owner/leave-review', $this->data, TRUE);
                
                else {
                    $review = get_mem_review($this->session->mem_id, $id);
                    $review_reply = get_reply($review->id);
                    $res['data'] = '<div class="reviewBlk">
                            <div class="review">
                                <div class="icoBlk">
                                    <div class="ico"><img src="'.get_image_src($review->mem_image, 300, true).'" alt="'.$review->mem_name.'"></div>
                                </div>
                                <div class="txt">
                                    <div class="icoTxt">
                                        <div class="title">
                                            <h4>'.$review->mem_name.'</h4>
                                            <div class="date">'. format_date($review->date).'</div>
                                        </div>
                                        <div class="rateYo" data-rateyo-rating="4" data-rateyo-read-only="true"></div>
                                    </div>
                                    <p>'.$review->comment.'</p>';
                                    if ($review_reply)
                                    $res['data'] .= '<div class="btnBlk">
                                        <h5 class="regular">'.$review_reply->comment.'</h5>
                                    </div>';
                                $res['data'] .= '</div>
                            </div>
                        </div>';
                }
            } else {
                $review = get_mem_review($booking->owner_id, $id);
                $review_reply = get_reply($review->id);
                if (!$review_reply)
                    $res['data'] = $this->load->view('owner/leave-review', $this->data, TRUE);
                else {
                    $res['data'] = '<div class="reviewBlk">
                            <div class="review">
                                <div class="icoBlk">
                                    <div class="ico"><img src="'.get_image_src($review->mem_image, 300, true).'" alt="'.$review->mem_name.'"></div>
                                </div>
                                <div class="txt">
                                    <div class="icoTxt">
                                        <div class="title">
                                            <h4>'.$review->mem_name.'</h4>
                                            <div class="date">'. format_date($review->date).'</div>
                                        </div>
                                        <div class="rateYo" data-rateyo-rating="4" data-rateyo-read-only="true"></div>
                                    </div>
                                    <p>'.$review->comment.'</p>
                                    <div class="btnBlk">
                                        <h5 class="regular">'.$review_reply->comment.'</h5>
                                    </div>
                                </div>
                            </div>
                        </div>';
                }
            }
            $res['status'] = 1;
            exit(json_encode($res));
        }
        die('access denied');
    }

    function mark_complete_booking()
    {
        $this->isMemLogged('sitter');
        if ($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_top'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;

            $encoded_id = $this->input->post('store');
            $id = intval(substr(doDecode($encoded_id), 4));
            $condition = array(/*'mem_type<>' => $this->session->mem_type, */'sitter_id' => $this->session->mem_id, 'b.status' => 2, 'completed' => 0, 'canceled' => 0, 'on_location' => 1);
            if(!$booking = $this->booking_model->get_booking($id, $condition)) {
                $res['msg'] = showMsg('error', 'Something went worng!');
                exit(json_encode($res));
            }

            $this->form_validation->set_rules('pee', 'Pee', 'required');
            $this->form_validation->set_rules('poo', 'Poo', 'required');
            $this->form_validation->set_rules('food', 'Food', 'required');
            $this->form_validation->set_rules('water', 'Water', 'required');
            $this->form_validation->set_rules('dog_intraction', 'Dog Intraction', 'required');
            $this->form_validation->set_rules('treat_breaks', 'Treat Breaks', 'required');
            $this->form_validation->set_rules('play_time', 'Play Time', 'required');
            $this->form_validation->set_rules('walk_distance', 'Walk Distance', 'required');
            $this->form_validation->set_rules('walk_time', 'Walk Time', 'required');
            // $this->form_validation->set_rules('pee', 'Pee', 'required|integer', array('integer'=>'Please rate this Booking'));
            $this->form_validation->set_rules('additional_comment', 'Additional Comment', 'required');

            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());
                

                $booking_vals = array('pee' => $post['pee'], 'poo' => $post['poo'], 'food' => $post['food'], 'water' => $post['water'], 'dog_intraction' => $post['dog_intraction'], 'treat_breaks' => $post['treat_breaks'], 'play_time' => $post['play_time'], 'walk_distance' => $post['walk_distance'], 'walk_time' => $post['walk_time'], 'image' => $post['image'], 'additional_comment' => $post['additional_comment'], 'owner_noti' => 1, 'completed' => 1, 'checkout_time' => date('Y-m-d H:i:s'));
                
                $this->booking_model->save($booking_vals, $id);

                $new_images = $this->master->getRows('gallery', array('ref_id' => null, 'ref_type' => 'booking'));
                foreach ($new_images as $key => $img) {
                    if(in_array($img->image, $post['images'])){
                        $image_data = array('ref_id' => $id);
                        $this->master->save('gallery', $image_data, 'id', $img->id);
                    }
                }

                $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).'. has completed the booking for '.$booking->service.'\'. <a href="'.site_url('booking-detail/'.$encoded_id).'">Click here</a> to confirm and write a review.';
                $link = site_url('booking-detail/'.$encoded_id);
                save_notificaiton($booking->owner_id, 'owner', $this->session->mem_id, $txt, $link);


                // $txt='Leave a review for your experience with '.format_name($this->data["mem_data"]->mem_fname,$this->data["mem_data"]->mem_lname).' <a href="javascript:void(0)" class="view-detail" data-store="'.$encoded_id.'" data-link="review-box">click here</a>';
                $txt = 'Leave a review for your experience with '.format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' <a href="'.site_url('booking-detail/'.$encoded_id).'">click here</a>';
                save_notificaiton($booking->owner_id, 'owner', $this->session->mem_id, $txt, $link);

                if (!empty($booking->email_checkin)) {
                    // $txt = 'Pet sitter '.format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' has completed the booking for '.$booking->service.'.';
                    $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);

                    $mem_data = array('name' => $name, "email" => $booking->mem_email, "service" => $booking->service, 'to_name' => $booking->mem_fname, 'point_link' => $link, 'point_text' => 'View Booking');
                    // $mem_data = array('name' => $booking->mem_name, "email" => $booking->mem_email, "msg" => $txt, 'to_name' => $booking->mem_fname, 'point_link' => $link, 'point_text' => 'View Booking');

                    send_site_email($mem_data, 'checkout_booking', 'general');
                }
                if (!empty($booking->mobile_checkin)) {
                    $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);
                    $msg = getSiteText('email', 'checkout_booking', 'msg');
                    $this->twilio->send_msg($booking->mem_phone, $msg, $name);
                }

                $res['msg'] = showMsg('success', "You've marked the service as completed, Please wait!");
                $res['status'] = 1;
                $res['redirect_url'] = ' ';
            }
            exit(json_encode($res));
        }
        die('access denied');
    }

    function complete_booking()
    {
        if ($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_top'] = 0;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;

            $encoded_id = $this->input->post('store');
            $id = intval(substr(doDecode($encoded_id),4));
            $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 2, 'completed>' => 0, 'canceled' => 0, 'on_location' => 1);
            if(!$row = $this->booking_model->get_booking($id,$condition)){
                $res['msg'] = showMsg('error', 'Something went worng!');
                exit(json_encode($res));
            }
            if ($this->session->mem_type == 'owner') {
                if ($row->completed == 2) {
                    $res['msg'] = showMsg('error', 'Something went worng!');
                    exit(json_encode($res));
                }
                $this->form_validation->set_rules('rating', 'Rating', 'required|integer', array('integer' => 'Please rate this Booking'));
            }
            $this->form_validation->set_rules('cmnt', 'Comment', 'required', array('required' => 'Please write comment!'));
            
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {
                $post = html_escape($this->input->post());
                if ($this->session->mem_type == 'owner') {
                    $noti_mem = $this->session->mem_type == 'sitter' ? 'owner' : 'sitter';
                    $booking_vals = array('sitter_noti' => 1, 'owner_noti' => 1);
                    if ($post['rating']>5 || $post['rating']<0.1) {
                        $res['msg'] = '<div class="alert alert-danger alert-sm"><strong>Error!</strong> Please rate this booking!</div>';
                        exit(json_encode($res));
                    }

                    $save_data = array('from_id' => $this->session->mem_id, 'ref_id' => $id, 'ref_type' => 'booking');

                    if(!$this->master->getRow('reviews', $save_data)){
                        $save_data['mem_id'] = $row->sitter_id;
                        $save_data['rating'] = $post['rating'];
                        $save_data['comment'] = $post['cmnt'];


                        $this->master->save('reviews', $save_data);

                        $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' has reviewed you '.$post['rating'].' stars, <a href="'.site_url('job-detail/'.$encoded_id).'">click here</a> to respond to the review of the client.';
                        // $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).'. reviewed you '.$post['rating'].' stars. <a href="javascript:void(0)" class="view-detail" data-store="'.$encoded_id.'" data-link="review-box">click here</a> to respond to review of client.';
                        $link = site_url('job-detail/'.$encoded_id);
                        save_notificaiton($row->sitter_id, 'sitter', $this->session->mem_id, $txt, $link);


                        $txt = 'You\'ve reviewed '.$row->mem_name.'. '.$post['rating'].' stars. <a href="'.site_url('booking-detail/'.$encoded_id).'" >Click here</a> to view booking.';
                        $link = site_url('booking-detail/'.$encoded_id);
                        save_notificaiton($this->session->mem_id, 'owner', $row->sitter_id, $txt, $link);

                        $amount = calc_booking_total($row, 'sitter', true);
                        $trx_id = $this->transaction_model->save(array('mem_id' => $row->sitter_id, 'mem_type' => 'sitter', 'booking_id' => $row->id, 'amount' => $amount, 'status' => 0));

                        $booking_vals['completed'] = 2;

                        $res['status'] = 1;
                        $res['msg'] = showMsg('success', 'Review has been saved successfully!');
                        $res['frm_reset'] = 1;
                        $res['redirect_url'] = ' ';
                    }
                } elseif($review = get_mem_review($row->owner_id, $id)) {
                    $booking_vals = array('owner_noti' => 1);
                    
                    $save_data = array('from_id' => $this->session->mem_id, 'mem_id' => $this->session->mem_id, 'parent_id' => $review->id, 'ref_id' => $id, 'ref_type' => 'booking');

                    if(!$this->master->getRow('reviews', $save_data)){;
                        $save_data['comment'] = $post['cmnt'];

                        $this->master->save('reviews', $save_data);

                        $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' respond to your reviewed <a href="'.site_url('booking-detail/'.$encoded_id).'">click here</a> to view.';
                        // $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' respond to your reviewed <a href="javascript:void(0)" class="view-detail" data-store="'.$encoded_id.'" data-link="review-box">click here</a> to view.';
                        $link = site_url('booking-detail/'.$encoded_id);
                        save_notificaiton($row->owner_id, 'owner', $this->session->mem_id, $txt, $link);

                        $res['status'] = 1;
                        $res['msg'] = showMsg('success', 'Review has been saved successfully!');
                        $res['frm_reset'] = 1;
                        $res['redirect_url'] = ' ';
                    }
                }
                if (!empty($booking_vals))
                    $this->booking_model->save($booking_vals, $id);
            }
            exit(json_encode($res));
        }
        die('access denied');
    }

    function my_sitters($page = 1)
    {
        $this->isMemLogged('owner');
        $page = intval($page);
        $per_page = 40;

        $total = $this->lesson_model->total_owner_sitters();
        $total_pages = ceil($total/$per_page);

        $this->load->library('pagination');
        $this->config->load('pagination');

        $config = $this->config->item('pagination');        
        $config['base_url'] = site_url('my-sitters');
        $config['total_rows'] = $total;
        $config['per_page'] = $per_page;
        $this->pagination->initialize($config); 
        $this->data['links'] = $this->pagination->create_links();

        $start = ($page-1) * $per_page;

        $this->data['rows'] = $this->lesson_model->get_owner_sitters('', $start, $per_page, 'desc');
        $this->load->view('account/my-sitters', $this->data);
    }

    function redeem_code()
    {
        $res['status'] = 0;
        if($this->input->post()){
            $post = html_escape($this->input->post());
            $this->load->model('promocode_model');
            if(!$promocode_row = $this->promocode_model->is_valid_promocode($post['code']))
                exit(json_encode($res));
            $res['status'] = 1;
            $res['amount'] = $promocode_row->amount;
            $res['code_type'] = $promocode_row->code_type;
            $res['code'] = $promocode_row->code;
        }
        exit(json_encode($res));
    }

    function booking_request($encoded_id)
    {
        $this->data['encoded_id'] = $encoded_id;
        $id = intval(substr(doDecode($encoded_id), 4));
        $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id);
        if($this->data['row'] = $this->booking_model->get_booking($id, $condition)) {
            // pr($this->data['row']);
            if ($this->session->mem_type == 'sitter')
                $this->load->view('sitter/request-detail',$this->data);
            else{
                $this->data['cards'] = $this->payment_methods_model->get_credit_cards($this->sesison->mem_id);;
                $this->load->view('owner/booking-request', $this->data);
            }
        }
        else
            show_404();
    }

    function accept_booking_request()
    {
        $this->isMemLogged('sitter');
        $encoded_id = $this->input->post('store');
        $id = intval(substr(doDecode($encoded_id), 4));
        $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 0);
        if($row = $this->booking_model->get_booking($id, $condition)) {

            $this->booking_model->save(array('owner_noti' => 1, 'status'=>1), $id);
            $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).'. has accepted your '.$row->service.' booking request. <a href="'.site_url('request-detail/'.$encoded_id).'">Click here</a> to confirm the booking.';
            $link = site_url('request-detail/'.$encoded_id);
            save_notificaiton($row->owner_id, 'owner', $this->session->mem_id, $txt, $link);

            if (!empty($row->email_accept_booking)) {
                // $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).'. has accepted your '.$row->service.' booking request.';
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);

                $mem_data = array('name' => $name, "email" => $row->mem_email, "service" => $row->service, 'to_name' => $row->mem_fname, 'point_link' => $link, 'point_text' => 'Confirm Booking');
                // $mem_data = array('name' => $row->mem_name, "email" => $row->mem_email, "msg" => $txt, 'to_name' => $row->mem_fname, 'point_link' => $link, 'point_text' => 'Confirm Booking');

                send_site_email($mem_data, 'accept_new_booking', 'general');
            }
            if (!empty($row->mobile_accept_booking)) {
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);
                $msg = getSiteText('email', 'accept_new_booking', 'msg');
                $this->twilio->send_msg($row->mem_phone, $msg, $name);
            }

            $res['data'] .= '<div class="alertDiv accept">Request has been Accepted.</div>';
            $res['status'] = 1;
            $res['reload'] = 0;
            exit(json_encode($res));
        }
        die('access denied');
    }

    function reject_booking_request()
    {
        $this->isMemLogged('sitter');
        $encoded_id = $this->input->post('store');
        $id = intval(substr(doDecode($encoded_id), 4));
        $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 0);
        if($row = $this->booking_model->get_booking($id, $condition)) {

            $this->booking_model->save(array('owner_noti' => 1, 'status' => 3), $id);

            $txt = 'Your '.$row->service.' booking request with '.format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).'. has been declined. <a href="'.site_url('request-detail/'.$encoded_id).'">click here</a> for detail.';
            $link = site_url('request-detail/'.$encoded_id);
            save_notificaiton($row->owner_id, 'owner', $this->session->mem_id, $txt, $link);

            if (!empty($row->email_declined_booking)) {
                // $txt = 'Your '.$row->service.' booking request with '.format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).'. has been declined.';
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);

                $mem_data = array('name' => $name, "email" => $row->mem_email, "service" => $row->service, 'to_name' => $row->mem_fname, 'point_link' => $link, 'point_text' => 'View Booking');

                // $mem_data = array('name' => $row->mem_name, "email" => $row->mem_email, "msg" => $txt, 'to_name' => $row->mem_fname, 'point_link' => $link, 'point_text' => 'View Booking');

                send_site_email($mem_data, 'declined_new_booking', 'general');
            }
            if (!empty($row->mobile_declined_booking)) {
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);
                $msg = getSiteText('email', 'declined_new_booking', 'msg');
                $this->twilio->send_msg($row->mem_phone, $msg, $name);
            }

            $res['data'] .= '<div class="alertDiv reject">Request has been Declined.</div>';
            $res['status'] = 1;
            $res['reload'] = 1;
            exit(json_encode($res));
        }
        die('access denied');
    }

    function book_now($sitter_id = '')
    {
        $this->isMemLogged('owner');
        $this->data['encoded_id'] = $sitter_id;
        if ($this->data['mem_data']->mem_pkg_status == 2) {
            steMsg('warning', 'Please select membership to proceed!');
            redirect('membership', 'refresh');
            exit();
        }
        $sitter_id = intval(doDecode($sitter_id));
        if($sitter_row = $this->member_model->get_sitter($sitter_id)) {
            $this->data['services'] = $this->service_model->get_mem_services($sitter_row->mem_id);
            if($this->input->post()) {
                $post = html_escape($this->input->post());
                $res = array();
                $res['hide_msg'] = 0;
                $res['scroll_to_msg'] = 1;
                $res['status'] = 0;
                $res['frm_reset'] = 0;
                $res['redirect_url'] = 0;

                $this->form_validation->set_message('integer', 'Please select a valid {field}');
                $this->form_validation->set_rules('service', 'service', 'required|integer', array('required' => 'Something went wrong please try again later', 'integer' => 'Something went wrong please try again later'));
                // $this->form_validation->set_rules('zip', 'Zip Code', 'required');
                switch ($post['service']) {
                    case 1:
                        $this->form_validation->set_rules('dropoff_date', 'Drop off Date', 'required|is_min_valid_date|compare_dates['.$post['pickup_date'].']');
                        $this->form_validation->set_rules('dropoff_from_time1', 'Drop off From Time', 'required');
                        $this->form_validation->set_rules('dropoff_to_time1', 'Drop off To Time', 'required');
                        $this->form_validation->set_rules('pickup_date', 'Pick Up Date', 'required|is_min_valid_date');
                        $this->form_validation->set_rules('pickup_from_time1', 'Pick Up From Time', 'required');
                        $this->form_validation->set_rules('pickup_to_time1', 'Pick Up To Time', 'required');
                        break;
                    case 2:
                        $this->form_validation->set_rules('start_date', 'Start Date', 'required|is_min_valid_date|compare_dates['.$post['end_date'].']');
                        $this->form_validation->set_rules('dropoff_from_time2', 'Drop off From Time', 'required');
                        $this->form_validation->set_rules('dropoff_to_time2', 'Drop off To Time', 'required');

                        $this->form_validation->set_rules('end_date', 'End Date', 'required|is_min_valid_date');
                        $this->form_validation->set_rules('pickup_from_time2', 'Pick Up From Time', 'required');
                        $this->form_validation->set_rules('pickup_to_time2', 'Pick Up To Time', 'required');
                        break;
                    case 3:
                        $this->form_validation->set_rules('days_type', 'Day Type', 'required|in_list[one-time,repeat]' ,array('required' => 'Something went wrong!', 'in_list' => 'Something went wrong!'));
                        
                        if ($post['days_type']=='one-time') {
                            $this->form_validation->set_rules('dates', 'Dates', 'required', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('times[]', 'Vists', 'required', array('required' => 'Please select {field}!'));

                            $dates = @explode(', ', $post['dates']);
                            if (count($post['times'])!=count($dates)) {
                                $res['msg'] .= showMsg('error', 'Please select at-least one visit for each date');
                            }
                        } else {
                            $this->form_validation->set_rules('days', 'days', 'required|is_in_string', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('times[]', 'Vists', 'required', array('required' => 'Please select {field}!'));
                            $days = @explode(',', $post['days']);

                            if (count($post['times'])!=count($days)) {
                                $res['msg'] .= showMsg('error', 'Please select at-least one visit for each day');
                            }
                        }
                        break;
                    case 4:
                        $this->form_validation->set_rules('days_type', 'Day Type', 'required|in_list[one-time,repeat]' ,array('required' => 'Something went wrong!', 'in_list' => 'Something went wrong!'));
                        if ($post['days_type']=='one-time') {
                            $this->form_validation->set_rules('dates', 'Dates', 'required', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('dropoff_times[]', 'Drop off Time', 'required', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('pickup_times[]', 'Pick Up Time', 'required', array('required' => 'Please select {field}!'));

                            $dates = @explode(', ', $post['dates']);
                            if (count($post['pickup_times'])!=count($post['dropoff_times']) || count($post['pickup_times'])!=count($dates)) {
                                $res['msg'] .= showMsg('error', 'Please select Drop Off Time and Pickup Time for each date');
                            }
                        } else {
                            $this->form_validation->set_rules('days', 'days', 'required|is_in_string', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('dropoff_times[]', 'Drop off Time', 'required', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('pickup_times[]', 'Pick Up Time', 'required', array('required' => 'Please select {field}!'));
                            $days = @explode(',', $post['days']);

                            if (count($post['pickup_times'])!=count($post['dropoff_times']) || count($post['pickup_times'])!=count($days)) {
                                $res['msg'] .= showMsg('error', 'Please select Drop Off Time and Pickup Time for each day');
                            }
                        }
                        break;
                    case 5:
                        $this->form_validation->set_rules('days_type', 'Day Type', 'required|in_list[one-time,repeat]' ,array('required' => 'Something went wrong!', 'in_list' => 'Something went wrong!'));
                        if ($post['days_type']=='one-time') {
                            $this->form_validation->set_rules('dates', 'Dates', 'required', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('dropoff_times[]', 'Drop off Time', 'required', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('pickup_times[]', 'Pick Up Time', 'required', array('required' => 'Please select {field}!'));

                            $dates = @explode(', ', $post['dates']);
                            if (count($post['pickup_times'])!=count($post['dropoff_times']) || count($post['pickup_times'])!=count($dates)) {
                                $res['msg'] .= showMsg('error', 'Please select Drop Off Time and Pickup Time for each date');
                            }
                        } else {
                            $this->form_validation->set_rules('days', 'days', 'required|is_in_string', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('dropoff_times[]', 'Drop off Time', 'required', array('required' => 'Please select {field}!'));
                            $this->form_validation->set_rules('pickup_times[]', 'Pick Up Time', 'required', array('required' => 'Please select {field}!'));
                            $days = @explode(',', $post['days']);

                            if (count($post['pickup_times'])!=count($post['dropoff_times']) || count($post['pickup_times'])!=count($days)) {
                                $res['msg'] .= showMsg('error', 'Please select Drop Off Time and Pickup Time for each day');
                            }
                        }
                        break;
                }

                $this->form_validation->set_rules('pets', 'Pets', 'required', array('required' => 'Please select a {field}'));
                $this->form_validation->set_rules('detail', 'little info', 'required');

                if($this->form_validation->run() === FALSE)
                    $res['msg'] .= validation_errors();
                    
                if(!$service_row = $this->service_model->get_mem_service($sitter_id, $post['service']))
                    $res['msg'] .= showMsg('error', 'Please select a valid service');

                $pets = @explode(',', $post['pets']);
                $puppies = $cats = $cats = 0;
                if (count($pets) > 0) {
                    foreach ($pets as $key => $pet) {
                        if(!$pet_row = $this->pet_model->get_row_where(array('mem_id' => $this->session->mem_id, 'id' => $pet))) {
                            $res['msg'] .= showMsg('error', 'Invalid pets, Please select valid pets');
                            break;
                        }

                        if($pet_row->pet_type=='dog' && empty($pet_row->age_year) && !empty($pet_row->age_month))
                            $puppies++;
                        else if($pet_row->pet_type=='cat')
                            $cats++;
                        else
                            $dogs++;
                    }
                }

                if (!empty($res['msg']))
                    exit(json_encode($res));
                $dates_row = $this->master->fetch_row("SELECT GROUP_CONCAT(CONCAT(month, '/', date, '/', YEAR(CURDATE()))) as dates FROM `tbl_holidays` where month >= MONTH(CURDATE())");
                $holiday_dates = $dates_row->dates!='' ? @explode(',', $dates_row->dates) : array();

                $save_data = array('sitter_id' => $sitter_id, 'owner_id' => $this->session->mem_id, 'service_id' => $post['service'], 'pets' => $post['pets'], 'puppies' => $puppies, 'dogs' => $dogs, 'cats' => $cats, 'detail' => $post['detail'], 'sitter_noti' => 1, 'date' => date("Y-m-d H:i:s"));

                $save_data['site_percentage'] = $this->data['site_settings']->site_percentage;
                $save_data['site_commission'] = $this->data['site_settings']->site_commission;
                $save_data['rate'] = $service_row->price;
                $save_data['cat_care_rate'] = $service_row->cat_care_rate;
                $save_data['additional_dog_rate'] = $service_row->additional_dog_rate_plus;
                $save_data['puppy_rate'] = $service_row->puppy_rate;
                $save_data['cat_rate'] = $service_row->cat_care_rate;
                $save_data['additional_cat_rate'] = $service_row->additional_cat_rate_plus;
                $save_data['holiday_rate'] = $service_row->holiday_rate;
                $save_data['extended_stay_rate'] = $service_row->extended_stay_rate;

                if (!empty($post['pickdrop_extra']))
                    $save_data['pickup_extra'] = $service_row->pick_drop_rate_plus;
                if (!empty($post['bathgroom_extra']) && empty($service_row->bathing_is_free)) {
                    $save_data['bathing_extra'] = $service_row->bathing_rate_plus;
                }
                if (!empty($post['playdate_extra']) && $this->data['services'][count($this->data['services'])-1]->id == 5) {
                    $save_data['play_dates_exta'] = $this->data['services'][count($this->data['services'])-1]->price;
                }
                if (!empty($post['sixty_minut_extra']))
                    $save_data['sixty_minuts_extra'] = $service_row->sixty_minute_rate_plus;
                $save_data['receive_photos'] = $post['photos'];

                $save_data['holidays'] = '';
                $save_data['num_holidays'] = $save_data['num_stays'] = 0;
                switch ($post['service']) {
                    case 1:
                        $save_data['start_date'] = $post['dropoff_date'];
                        $save_data['dropoff_from_time'] = $post['dropoff_from_time1'];
                        $save_data['dropoff_to_time'] = $post['dropoff_to_time1'];

                        $save_data['end_date'] = $post['pickup_date'];
                        $save_data['pickup_from_time'] = $post['pickup_from_time1'];
                        $save_data['pickup_to_time'] = $post['pickup_to_time1'];

                        $save_data['num_stays'] = get_dates_days($post['dropoff_date'], $post['pickup_date']);

                        $between_dates = get_between_dates($save_data['start_date'], $save_data['end_date']);
                        foreach ($between_dates as $key => $date) {
                            if (in_array($date, $holiday_dates)) {
                                $save_data['num_holidays']++;
                                $save_data['holidays'] .= $date.',';
                            }
                        }
                        $save_data['holidays'] = rtrim($save_data['holidays'], ',');

                        $total_stays = $save_data['num_stays']-$save_data['num_holidays'];
                        if ($total_stays>$service_row->extended_stay_days) {
                            $save_data['extended_stays'] = $total_stays-$service_row->extended_stay_days;
                        }

                        break;
                    case 2:
                        $save_data['start_date'] = $post['start_date'];
                        $save_data['dropoff_from_time'] = $post['dropoff_from_time2'];
                        $save_data['dropoff_to_time'] = $post['dropoff_to_time2'];

                        $save_data['end_date'] = $post['end_date'];
                        $save_data['pickup_from_time'] = $post['pickup_from_time2'];
                        $save_data['pickup_to_time'] = $post['pickup_to_time2'];

                        $save_data['num_stays'] = get_dates_days($post['start_date'], $post['end_date']);

                        $between_dates = get_between_dates($save_data['start_date'], $save_data['end_date']);
                        foreach ($between_dates as $key => $date) {
                            if (in_array($date, $holiday_dates)) {
                                $save_data['num_holidays']++;
                                $save_data['holidays'] .= $date.',';
                            }
                        }
                        $save_data['holidays'] = rtrim($save_data['holidays'], ',');

                        $total_stays = $save_data['num_stays']-$save_data['num_holidays'];
                        if ($total_stays>$service_row->extended_stay_days) {
                            $save_data['extended_stays'] = $total_stays-$service_row->extended_stay_days;
                        }

                        break;
                    case 3:
                        $save_data['days_type'] = $post['days_type'];
                        $save_data['visits'] = json_encode($post['times']);

                        if ($post['days_type']=='one-time') {
                            $save_data['start_date'] = $dates[0];
                            $save_data['end_date'] = $dates[count($dates)-1];
                            $save_data['dates'] = $post['dates'];
                            foreach ($dates as $key => $date) {
                                foreach ($post['times'][$key] as $tkey => $time) {
                                    $save_data['num_stays'] += count($time[$tkey]);
                                }
                                if (in_array($date, $holiday_dates)) {
                                    foreach ($post['times'][$key] as $tkey => $time) {
                                        $save_data['num_holidays'] += count($time[$tkey]);
                                    }
                                    $save_data['holidays'] .= $date.',';
                                }
                            }
                        } else {
                            $save_data['days'] = $post['days'];
                            $days = @explode(',', $post['days']);
                            $date_ = '';
                            foreach ($days as $key => $day) {
                                $date = date('m/d/Y', strtotime("next ".$day));
                                if ($key==0)
                                    $save_data['start_date'] = $date;
                                if ($key == count($days)-1)
                                    $save_data['end_date'] = $date;
                                foreach ($post['times'][$key] as $tkey => $time) {
                                    $save_data['num_stays'] += count($time[$tkey]);
                                }
                                if (in_array($date, $holiday_dates)) {
                                    foreach ($post['times'][$key] as $tkey => $time) {
                                        $save_data['num_holidays'] += count($time[$tkey]);
                                    }
                                    $save_data['holidays'] .= $date.',';
                                }
                                $date_ .= $date.',';
                            }
                            $save_data['dates'] = rtrim($date_, ',');
                        }
                        $save_data['holidays'] = rtrim($save_data['holidays'], ',');
                        $total_stays = $save_data['num_stays']-$save_data['num_holidays'];
                        if ($total_stays>$service_row->extended_stay_days) {
                            $save_data['extended_stays'] = $total_stays-$service_row->extended_stay_days;
                        }
                        break;
                    case 4:
                        $save_data['days_type'] = $post['days_type'];
                        $save_data['dropoff_times'] = json_encode($post['dropoff_times']);
                        $save_data['pickup_times'] = json_encode($post['pickup_times']);

                        if ($post['days_type']=='one-time') {
                            $save_data['start_date'] = $dates[0];
                            $save_data['end_date'] = $dates[count($dates)-1];
                            $save_data['dates'] = $post['dates'];
                            foreach ($dates as $key => $date) {
                                $save_data['num_stays'] ++;
                                if (in_array($date, $holiday_dates)) {
                                    $save_data['num_holidays']++;
                                    $save_data['holidays'] .= $date.',';
                                }
                            }
                        } else {
                            $save_data['days'] = $post['days'];
                            $days = @explode(',', $post['days']);
                            $date_ = '';
                            foreach ($days as $key => $day) {
                                $date = date('m/d/Y', strtotime("next ".$day));
                                if ($key==0)
                                    $save_data['start_date'] = $date;
                                if ($key == count($days)-1)
                                    $save_data['end_date'] = $date;
                                $save_data['num_stays'] ++;
                                if (in_array($date, $holiday_dates)) {
                                    $save_data['num_holidays']++;
                                    $save_data['holidays'] .= $date.',';
                                }
                                $date_ .= $date.',';
                            }
                            $save_data['dates'] = rtrim($date_, ',');
                        }
                        $save_data['holidays'] = rtrim($save_data['holidays'], ',');
                        break;
                    case 5:
                        $save_data['days_type'] = $post['days_type'];
                        $save_data['dropoff_times'] = json_encode($post['dropoff_times']);
                        $save_data['pickup_times'] = json_encode($post['pickup_times']);

                        if ($post['days_type']=='one-time') {
                            $save_data['start_date'] = $dates[0];
                            $save_data['end_date'] = $dates[count($dates)-1];
                            $save_data['dates'] = $post['dates'];
                            foreach ($dates as $key => $date) {
                                $save_data['num_stays'] ++;
                                if (in_array($date, $holiday_dates)) {
                                    $save_data['num_holidays']++;
                                    $save_data['holidays'] .= $date.',';
                                }
                            }
                        } else {
                            $save_data['days'] = $post['days'];
                            $days = @explode(',', $post['days']);
                            $date_ = '';
                            foreach ($days as $key => $day) {
                                $date = date('m/d/Y', strtotime("next ".$day));
                                if ($key==0)
                                    $save_data['start_date'] = $date;
                                if ($key == count($days)-1)
                                    $save_data['end_date'] = $date;
                                $save_data['num_stays'] ++;
                                if (in_array($date, $holiday_dates)) {
                                    $save_data['num_holidays']++;
                                    $save_data['holidays'] .= $date.',';
                                }
                                $date_ .= $date.',';
                            }
                            $save_data['dates'] = rtrim($date_, ',');
                        }
                        $save_data['holidays'] = rtrim($save_data['holidays'], ',');
                        break;
                }

                if($this->member_model->isnt_sitter_available($sitter_id, intval($post['service']), $save_data['start_date'], $save_data['end_date'])) {
                    $res['msg'] .= showMsg('error', 'Sitter is not available in these days.');
                    exit(json_encode($res));
                }
                    
                $booking_id = $this->booking_model->save($save_data);
                $encoded_id = doEncode('bkg-'.$booking_id);
                $this->booking_model->save(array('encoded_id' => $encoded_id), $booking_id);

                $txt = 'You have a new '.$service_row->title.' booking request from '.format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).', <a href="'.site_url('request-detail/'.$encoded_id).'">click here</a> to view the details.';

                $link = site_url('request-detail/'.$encoded_id);
                save_notificaiton($sitter_id, 'sitter', $this->session->mem_id, $txt, $link);

                if (!empty($sitter_row->email_new_booking)) {
                    $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);
                    
                    $mem_data = array('name' => $name, "email" => $sitter_row->mem_email, "service" => $service_row->title, 'to_name' => $sitter_row->mem_fname, 'point_link' => $link, 'point_text' => 'View Request');

                    send_site_email($mem_data, 'new_booking_request', 'general');
                }
                if (!empty($sitter_row->mobile_new_booking)) {
                    $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);
                    $msg = getSiteText('email', 'new_booking_request', 'msg');
                    $this->twilio->send_msg($sitter_row->mem_phone, $msg, $name);
                }

                $res['msg'] = showMsg('success', 'Booking request has been sent successfully!');
                $res['redirect_url'] = site_url('dashboard');
                $res['status'] = 1;
                $res['frm_reset'] = 1;
                exit(json_encode($res));
            } else {
                $this->data['row'] = $sitter_row;
                $this->data['help_questions'] = $this->master->getRows("tbl_help", array("is_book_now" => 1), 0, 10);

                $this->data['policies'] = array();
                $policies = $this->master->getRows("policies");
                foreach ($policies as $key => $policy) {
                    $this->data['policies'][$policy->title] = $policy->detail;
                }
                
                $sitter_days = $this->master->fetch_row("select group_concat(day) as days from tbl_sitter_timings where mem_id = $sitter_id and available = 0");

                $dates_row = $this->master->fetch_row("SELECT GROUP_CONCAT(CONCAT(YEAR(CURDATE()),'-',month,'-', date)) as dates FROM `tbl_holidays` where month >= MONTH(CURDATE())");
                $this->data['dates'] = $dates_row->dates != '' ? explode(',', $dates_row->dates) : array();
                if(!empty($sitter_days->days)) {
                    $sitter_days->days = @explode(',', $sitter_days->days);
                    $not_avail_days = '';
                    foreach ($sitter_days->days as $key => $day) {
                        $not_avail_days .= date('w', strtotime($day)).',';
                    }
                    $this->data['not_avail_days'] = $not_avail_days;
                    // $this->data['not_avail_days']=trim($not_avail_days,',');
                }
                
                $this->load->model('package_model');
                $this->data['pkg_row'] = $this->package_model->get_row_where(array('membership' => 1, 'id' => $this->data['row']->mem_package_id));

                $this->data['pets'] = $this->pet_model->get_mem_pets(array("p.mem_id" => $this->session->mem_id), '', '', 'asc', 'p.name');
                $this->load->model('breed_model');
                $this->data['pet_breeds'] = $this->breed_model->get_rows();

                $this->data['mem_reviews'] = get_mem_reviews($sitter_id);
                $this->data['avg_mem_rating'] = get_avg_mem_rating($sitter_id);
                $this->data['review_count'] = count($this->data['mem_reviews']);
                $this->load->view("owner/book-now", $this->data);
            }
        }
        else
            show_404();
    }

    function repeat_request($encoded_id = '')
    {
        $id = intval(substr(doDecode($encoded_id), 4));
        $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 2, 'b.completed' => 2, 'b.days_type' => 'repeat');
        if($row = $this->booking_model->get_booking($id, $condition)) {

            $service_row = $this->service_model->get_mem_service($row->sitter_id, $row->service_id);


            $save_data = array('sitter_id' => $row->sitter_id, 'owner_id' => $row->owner_id, 'service_id' => $row->service_id, 'pets' => $row->pets, 'puppies' => $row->puppies, 'dogs' => $row->dogs, 'cats' => $row->cats, 'detail' => $row->detail, 'sitter_noti' => 1, 'site_percentage' => $row->site_percentage, 'site_commission' => $row->site_commission, 'rate' => $row->rate, 'cat_care_rate' => $row->cat_care_rate, 'additional_dog_rate' => $row->additional_dog_rate, 'puppy_rate' => $row->puppy_rate, 'cat_rate' => $row->cat_rate, 'additional_cat_rate' => $row->additional_cat_rate, 'holiday_rate' => $row->holiday_rate, 'extended_stay_rate' => $row->extended_stay_rate, 'pickup_extra' => $row->pickup_extra, 'bathing_extra' => $row->bathing_extra, 'play_dates_exta' => $row->play_dates_exta, 'sixty_minuts_extra' => $row->sixty_minuts_extra, 'receive_photos' => $row->receive_photos, 'dropoff_from_time' => $row->dropoff_from_time, 'dropoff_to_time' => $row->dropoff_to_time, 'pickup_from_time' => $row->pickup_from_time, 'pickup_to_time' => $row->pickup_to_time, 'num_stays' => 0, 'num_holidays' => 0, 'days_type' => $row->days_type, 'visits' => $row->visits, 'days' => $row->days, 'date' => date("Y-m-d H:i:s"));

            $days = @explode(',', $row->days);
            $date_ = '';

            if (in_array($row->service_id, array(4, 5))) {
                foreach ($days as $key => $day) {
                    $date = date('m/d/Y', strtotime("next ".$day));
                    if ($key==0)
                        $save_data['start_date'] = $date;
                    if ($key == count($days)-1)
                        $save_data['end_date'] = $date;
                    $save_data['num_stays'] ++;
                    if (in_array($date, $holiday_dates)) {
                        $save_data['num_holidays']++;
                        $save_data['holidays'] .= $date.',';
                    }
                    $date_ .= $date.',';
                }
            }
            if ($row->service_id == 3) {

                $times = json_decode($row->visits);

                foreach ($days as $key => $day) {
                    $date = date('m/d/Y', strtotime("next ".$day));
                    if ($key==0)
                        $save_data['start_date'] = $date;
                    if ($key == count($days)-1)
                        $save_data['end_date'] = $date;
                    foreach ($times[$key] as $tkey => $time) {
                        $save_data['num_stays'] += count($time[$tkey]);
                    }
                    if (in_array($date, $holiday_dates)) {
                        foreach ($times[$key] as $tkey => $time) {
                            $save_data['num_holidays'] += count($time[$tkey]);
                        }
                        $save_data['holidays'] .= $date.',';
                    }
                    $date_ .= $date.',';
                }
            }
            $save_data['dates'] = rtrim($date_, ',');
            $save_data['holidays'] = rtrim($save_data['holidays'], ',');

            $total_stays = $save_data['num_stays']-$save_data['num_holidays'];
            if ($total_stays > $service_row->extended_stay_days && $row->service_id == 3) {
                $save_data['extended_stays'] = $total_stays-$service_row->extended_stay_days;
            }

            if($this->member_model->isnt_sitter_available($row->sitter_id, $row->service_id, $save_data['start_date'], $save_data['end_date'])) {
                $res['msg'] .= showMsg('error', 'Sitter is not available in these days.');
                exit(json_encode($res));
            }
            
            $booking_id = $this->booking_model->save($save_data);
            $encoded_id = doEncode('bkg-'.$booking_id);
            $this->booking_model->save(array('encoded_id' => $encoded_id), $booking_id);

            $txt = 'You have a new '.$service_row->title.' booking request from '.format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).'. <a href="'.site_url('request-detail/'.$encoded_id).'">click here</a> to view detail.';
            $link = site_url('request-detail/'.$encoded_id);
            save_notificaiton($row->sitter_id, 'sitter', $this->session->mem_id, $txt, $link);

            setMsg('success', 'Booking request has been sent successfully!');
            redirect('dashboard', 'refresh');
            exit;
        }
        else
            show_404();
    }

    function confirm_booking()
    {
        $this->isMemLogged('owner');
        if ($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;
            $post = html_escape($this->input->post());

            $this->form_validation->set_rules('store', 'Store', 'required', array('required' => 'Something went wrong!'));
            if (empty($post['card'])) {
                $this->form_validation->set_rules('nonce', 'Nonce', 'required', array('required' => "Something went wrong!"));
            }
            else
                $this->form_validation->set_rules('card', 'Card', 'required', array('required' => 'Please Select Save Card!'));
            $this->form_validation->set_rules('country', 'Country', 'required');
            $this->form_validation->set_rules('address', 'Address', 'required');
            $this->form_validation->set_rules('city', 'State', 'required');
            $this->form_validation->set_rules('state', 'State', 'required');
            $this->form_validation->set_rules('zip', 'Zip Code', 'required');
            $this->form_validation->set_rules('confirm', 'Confirm', 'required|in_list[true]', array('in_list' => 'Please accept our terms of conditions and privacy policy'));
            if($this->form_validation->run() === FALSE) {
                $res['msg'] = validation_errors();
            } else {

                $encoded_id = $post['store'];
                $id = intval(substr(doDecode($encoded_id), 4));
                $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 1);
                if(!$row = $this->booking_model->get_booking($id, $condition)){
                    $res['msg'] = showMsg('error', 'Something went worng!');
                    exit(json_encode($res));
                }
                $this->load->model('payment_methods_model');
                if (empty($post['card'])){
                    if(!$payment_method = $this->my_stripe->create_payment_method($this->data['mem_data']->mem_stripe_id, $post['nonce'])) {
                        $res['msg'] = showMsg("error", "Something went wrong, Please try again latter!");
                        exit(json_encode($res));
                    }

                    $last_digits = $payment_method->last4;
                    $method_token = $payment_method->id;
                    $expiry = get_month_name($payment_method->exp_month).', '.$payment_method->exp_year;
                    $image = str_replace(' ', '-', strtolower($payment_method->brand)).'.png';

                    $save_data = array('mem_id' => $this->session->mem_id, 'last_digits' => $last_digits, 'expiry' => $expiry, 'method_token' => $method_token, 'image' => $image);
                
                    $method_id = $this->payment_methods_model->save($save_data);
                    $this->payment_methods_model->save(array('encoded_id' => doEncode('pm-'.$method_id)), $method_id);
                }
                else
                    $method_id = intval(substr(doDecode($post['card']), 3));


                if(!$method_row = $this->payment_methods_model->get_mem_method($method_id)) {
                    $res['msg']= showMsg('error', 'Please select valid saved card!');
                    exit(json_encode($res));
                }

                $save_data = array('sitter_noti' => 1, 'status' => 2, 'bill_country' => $post['country'], 'bill_address' => $post['address'], 'bill_apt' => $post['apt'], 'bill_city' => $post['city'], 'bill_state' => $post['state'], 'bill_zip' => $post['zip']);
                $amount = calc_booking_total($row, 'owner', true);
                $this->load->model('promocode_model');
                if(!empty($post['promocode'])){
                    if(!$promocode_row=$this->promocode_model->is_valid_promocode($post['promocode'])) {
                        $res['msg'] = showMsg('error', 'Invalid promo code!');
                        exit(json_encode($res));
                    }
                    $discount = $promocode_row->code_type == 'fixed' ? floatval($promocode_row->amount) : floatval(round(($amount*$promocode_row->amount)/100, 2));
                    $amount -= $discount;

                    $save_data['discount_amount'] = $discount;
                    $save_data['discount_code'] = $promocode_row->code;
                }

                $charge = $this->my_stripe->charge($this->data['mem_data']->mem_stripe_id, $method_row->method_token, $amount, "Charge for booking id ".$row->id);
                if(empty($charge)){
                    $res['msg']= showMsg('error', 'Something went worng please try again later!');
                    exit(json_encode($res));
                }

                $trx_id = $this->transaction_model->save(array('mem_id' => $this->session->mem_id, 'mem_type' => $this->session->mem_type, 'booking_id' => $id, 'amount' => $amount, 'status' => 1, 'note' => "{$row->service} with {$row->mem_name}", 'charge_id' => $charge));
                if(!empty($post['promocode']) && $promocode_row)
                    $this->promocode_model->update_code_used($promocode_row->id);

                $this->booking_model->save($save_data, $id);
                $txt = 'Your '.$row->service.' with '.format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' has been confirmed! You can view your upcoming bookings in <a href="'.site_url('jobs#Upcoming').'">My Bookings</a>.';
                $link = site_url('jobs#Upcoming');
                save_notificaiton($row->sitter_id, 'sitter', $this->session->mem_id, $txt, $link);
                $txt = 'Booking has been confirmed with '.$row->mem_name.' <a href="'.site_url('booking-detail/'.$encoded_id).'">View Booking</a>';
                // $link = site_url('bookings#Upcoming');
                $link = site_url('booking-detail/'.$encoded_id);
                save_notificaiton($row->owner_id, 'owner', $row->sitter_id, $txt, $link);


                $this->data['email_subject'] = $this->data['site_settings']->site_name." - Booking Confirmation";
                $headers = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type: text/html;charset=utf-8\r\n";
                $headers .= "From: " . $this->data['site_settings']->site_name . " <" . $this->data['site_settings']->site_email . ">" . "\r\n";
                $headers .= "Reply-To: " . $this->data['site_settings']->site_name . " <" . $this->data['site_settings']->site_email . ">" . "\r\n";
                $this->data['row'] = $row;

                $ebody = $this->load->view('owner/booking-request-email', $this->data, TRUE);
                @mail($this->data["mem_data"]->mem_email, $this->data['email_subject'], $ebody, $headers);


                
                if (!empty($row->email_confirm_booking)) {
                    $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);

                    $mem_data = array('name' => $name, "email" => $row->mem_email, "service" => $row->service, 'to_name' => $row->mem_fname, 'point_link' => site_url('job-detail/'.$encoded_id), 'point_text' => 'View Job');

                    send_site_email($mem_data, 'confirm_booking', 'general');
                }
                if (!empty($row->mobile_confirm_booking)) {
                    $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);
                    $msg = getSiteText('email', 'confirm_booking', 'msg');
                    $this->twilio->send_msg($row->mem_phone, $msg, $name);
                }

                $res['msg'] = showMsg('success', "Booking has been Confirmed!");
                $res['status'] = 1;
                $res['redirect_url'] = site_url('bookings#Upcoming');
            }
            exit(json_encode($res));
        }
        die('access denied!');
    }

    function cancel_request()
    {
        if ($this->input->post()) {
            $res = array();
            $res['hide_msg'] = 0;
            $res['scroll_to_msg'] = 1;
            $res['status'] = 0;
            $res['frm_reset'] = 0;
            $res['redirect_url'] = 0;
            $post = html_escape($this->input->post());

            $this->form_validation->set_rules('store', 'Store', 'required', array('required' => 'Something went wrong!'));
            $this->form_validation->set_rules('reason', 'Reason', 'required');
            if($this->form_validation->run() === FALSE)
                $res['msg'] .= validation_errors();

            $encoded_id = $post['store'];

            $id = intval(substr(doDecode($encoded_id), 4));
            $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 2, 'b.canceled' => 0, 'b.completed' => 0, 'b.cancelled_request' => 0);
            if(!$booking = $this->booking_model->get_booking($id, $condition))
                $res['msg'] .= "Something went wrong, please try agian later";
            if (!empty($res['msg']))
                exit(json_encode($res));

            $this->booking_model->save(array($this->session->mem_type.'_noti' => 1, 'reason_cancellation' => $post['reason'], 'cancelled_request' => 1, 'canceled_by' => $this->session->mem_id, 'cancel_date' => date('Y-m-d H:i:s')), $id);

            if ($this->session->mem_type == 'sitter') {
                $booking_link = 'job';
                $noti_user = 'owner_id';
                $mem_type = 'owner';
            } else {
                $booking_link = 'booking';
                $noti_user = 'sitter_id';
                $mem_type = 'sitter';
            }

            $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' has requested to cancel '.$booking->service.' booking. <a href="'.site_url($booking_link.'-detail/'.$encoded_id).'">Click here</a> to view booking';
            $link = site_url($booking_link.'-detail/'.$encoded_id);
            save_notificaiton($booking->{$noti_user}, $mem_type, $this->session->mem_id, $txt, $link);

            if (!empty($booking->email_cancel_booking)) {
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);

                $mem_data = array('name' => $name, "email" => $booking->mem_email, "service" => $booking->service, 'to_name' => $booking->mem_fname, 'point_link' => $link, 'point_text' => 'View Booking');

                send_site_email($mem_data, 'new_cancel_booking', 'general');
            }
            if (!empty($booking->mobile_cancel_booking)) {
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);
                $msg = getSiteText('email', 'new_cancel_booking', 'msg');
                $this->twilio->send_msg($booking->mem_phone, $msg, $name);
            }

            $res['msg'] = showMsg('success', "We have notified the pet {$mem_type} of your cancellation request, you will be notified once it has been accepted!");
            $res['status'] = 1;
            $res['redirect_url'] = site_url($booking_link.'-detail/'.$encoded_id);
            exit(json_encode($res));
        }
        die('access denied!');
    }

    function accept_cancel($encoded_id)
    {
        $id = intval(substr(doDecode($encoded_id), 4));
        $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 2, 'b.canceled' => 0, 'b.completed' => 0, 'b.cancelled_request' => 1);
        if($booking = $this->booking_model->get_booking($id, $condition)) {
            $this->booking_model->save(array($this->session->mem_type.'_noti' => 1, 'cancelled_request' => 2), $id);

            if ($this->session->mem_type == 'sitter') {
                $booking_link = 'job';
                $noti_user = 'owner_id';
                $mem_type = 'owner';
            } else {
                $booking_link = 'booking';
                $noti_user = 'sitter_id';
                $mem_type = 'sitter';
            }

            $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' has accepted your '.$booking->service.' cancel booking request. <a href="'.site_url($booking_link.'-detail/'.$encoded_id).'">Click here</a> to view booking';
            $link = site_url($booking_link.'-detail/'.$encoded_id);
            save_notificaiton($booking->{$noti_user}, $mem_type, $this->session->mem_id, $txt, $link);

            if (!empty($booking->email_cancel_booking)) {
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);

                $mem_data = array('name' => $name, "email" => $booking->mem_email, "service" => $booking->service, 'to_name' => $booking->mem_fname, 'point_link' => $link, 'point_text' => 'View Booking');

                send_site_email($mem_data, 'cancel_booking', 'general');
            }
            if (!empty($booking->mobile_cancel_booking)) {
                $name = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname);
                $msg = getSiteText('email', 'cancel_booking', 'msg');
                $this->twilio->send_msg($booking->mem_phone, $msg, $name);
            }
            if ($this->session->mem_type == 'owner')
                setMsg('success', "Booking has been canceled, our team will review the request, and issue a refund accordingly!");
            else
                setMsg('success', "Cancel Booking Request has been accepted!");
            redirect($booking_link.'-detail/'.$encoded_id, 'refresh');
            exit;
        }
        else
            show_404();
    }

    function reject_cancel($encoded_id)
    {
        $id = intval(substr(doDecode($encoded_id), 4));
        $condition = array(/*'mem_type<>' => $this->session->mem_type, */$this->session->mem_type.'_id' => $this->session->mem_id, 'b.status' => 2, 'b.canceled' => 0, 'b.completed' => 0, 'b.cancelled_request' => 1);
        if($booking = $this->booking_model->get_booking($id, $condition)) {
            $this->booking_model->save(array($this->session->mem_type.'_noti' => 1, 'reason_cancellation' => '', 'cancelled_request' => 0, 'canceled_by' => NULL, 'cancel_date' => NULL), $id);

            if ($this->session->mem_type == 'sitter') {
                $booking_link = 'job';
                $noti_user = 'owner_id';
                $mem_type = 'owner';
            } else {
                $booking_link = 'booking';
                $noti_user = 'sitter_id';
                $mem_type = 'sitter';
            }

            $txt = format_name($this->data["mem_data"]->mem_fname, $this->data["mem_data"]->mem_lname).' rejected your '.$booking->service.' cancel booking request. <a href="'.site_url($booking_link.'-detail/'.$encoded_id).'">Click here</a> to view booking';
            $link = site_url($booking_link.'-detail/'.$encoded_id);
            save_notificaiton($booking->{$noti_user}, $mem_type, $this->session->mem_id, $txt, $link);

            setMsg('success', "Cancel Booking Request has been rejected!");
            redirect($booking_link.'-detail/'.$encoded_id, 'refresh');
            exit;
        }
        else
            show_404();
    }
}
?>