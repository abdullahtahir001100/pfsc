<?php

class Stripe_subscriptions extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('member_model');
        $this->load->model('package_model');
    }

    public function subscription()
    {
        \Stripe\Stripe::setApiKey(API_SECRET_KEY);
        $payload = @file_get_contents('php://input');
        $event = null;
        try {
          $event = \Stripe\Event::constructFrom(
            json_decode($payload, true)
          );
        } catch(\UnexpectedValueException $e) {
          // Invalid payload
          echo '⚠️  Webhook error while parsing basic request.';
          http_response_code(200);
          exit();
        }
        // Handle the event
        switch ($event->type) {
            case 'invoice.payment_succeeded':
                $invoice = $event->data->object;
                /*pr($invoice);
                $invoice->lines->data[0]->price->id*/
                if ($invoice->billing_reason == "subscription_cycle" && !empty($invoice->paid)) {

                    // $row = $this->member_model->get_row($invoice->customer_email, 'mem_email');
                    $row = $this->member_model->get_row($invoice->customer, 'mem_stripe_id');

                    $membership = $this->master->getRow('memberships', ['mem_id' => $row->mem_id, 'mem_pkg_price_id' => $invoice->lines->data[0]->price->id]);
                    $pkg_row = $this->package_model->get_row($membership->mem_package_id);

                    $save_data = array('mem_pkg_status' => 1, 'mem_membership_pref' => 0, 'mem_membership_auto' => 1);
                    
                    if ($pkg_row->type == 'sitter' && !empty($pkg_row->membership))
                        $data['mem_membership_pref'] = 1;

                    
                    $save_data['mem_pkg_start_date'] = date('Y-m-d H:i:s', $invoice->period_start);
                    $save_data['mem_pkg_expiry_date'] = date('Y-m-d H:i:s', $invoice->period_end);

                    $save_data['mem_subscription_id'] = $invoice->subscription;


                    $mem_data = array('name' => ucfirst($row->mem_fname).' '.ucfirst($row->mem_lname), "email" => $row->mem_email, "pkg_name" => $pkg_row->title, "pkg_type" => $membership->mem_pkg_type, 'start_date' => format_date($invoice->period_start), 'end_date' => format_date($invoice->period_end), 'total' => format_amount($pkg_row->{$membership->mem_pkg_type.'_price'}));

                    send_site_email($mem_data, 'renew_membreship');

                    // $this->member_model->save($save_data, $row->mem_id);
                    $this->master->save('memberships', $save_data, 'pkg_id', $membership->pkg_id);

                    $this->load->model('transaction_model');
                    $trx_id = $this->transaction_model->save_trx($row->mem_id, $membership->pkg_mem_type, ($pkg_row->{$membership->mem_pkg_type.'_price'}), $invoice->charge, null, $pkg_row->title.' membership package', 1);
                }
                break;
            case 'invoice.payment_failed':
                $invoice = $event->data->object;

                if ($invoice->billing_reason == "subscription_cycle" && empty($invoice->paid)) {

                    /*$row = $this->member_model->get_row($invoice->customer_email, 'mem_email');
                    // $this->member_model->get_row($invoice->customer, 'mem_stripe_id');
                    $save_data = array('mem_pkg_status' => 2, 'mem_membership_pref' => 0, 'mem_membership_auto' => 0);
                    $this->member_model->save($save_data, $row->mem_id);*/


                    // $row = $this->member_model->get_row($invoice->customer_email, 'mem_email');
                    $row = $this->member_model->get_row($invoice->customer, 'mem_stripe_id');
                    $membership = $this->master->getRow('memberships', ['mem_id' => $row->mem_id, 'mem_pkg_price_id' => $invoice->lines->data[0]->price->id]);
                    
                    $save_data = array('mem_pkg_status' => 2, 'mem_membership_pref' => 0, 'mem_membership_auto' => 0);
                    // $this->member_model->save($save_data, $row->mem_id);
                    $this->master->save('memberships', $save_data, 'pkg_id', $membership->pkg_id);
                }
                break;
            case 'subscription_schedule.canceled':
                $subscription = $event->data->object;

                if ($subscription->status == "canceled") {

                    $row = $this->member_model->get_row($subscription->customer, 'mem_stripe_id');
                    $membership = $this->master->getRow('memberships', ['mem_id' => $row->mem_id, 'mem_pkg_price_id' => $subscription->phases[0]->items[0]->price]);
                    
                    $save_data = array('mem_pkg_status' => 2, 'mem_membership_pref' => 0, 'mem_membership_auto' => 0);
                    // $this->member_model->save($save_data, $row->mem_id);
                    $this->master->save('memberships', $save_data, 'pkg_id', $membership->pkg_id);
                }
                break;
            default:
                $filename = 'Invalid-invoice-('.date('Y-m-d-His').')';
                $filecontent = 'Invalid invoice status';
                $fp = fopen('./assets/stripe/'.$filename.".txt", "w");
                fwrite($fp, $filecontent);
                fclose($fp);
                break;
        }
        http_response_code(200);
    }

}

?>