<!doctype html>
<html>

    <head>
        <title>Dashboard - <?=$site_settings->site_name?></title>
        <?php $this->load->view('includes/site-master'); ?>
    </head>

    <body id="home-page">
        <?php get_header(); ?>
        <main>


            <section id="dash" class="dash_new">
                <div id="dashboard">
                    <div class="contain">
                        <?= showMsg()?>
                        <!-- <div class="head">
                            <h1 class="secHeading">Dashboard</h1>
                        </div> -->

                        <div class="blk topBlk top_new_dash">
                            <div class="col col1">
                                <div class="icoBlk">
                                    <div class="ico"><img src="<?= get_image_src($mem_data->mem_image,'150',true)?>"
                                            alt="<?= format_name($mem_data->mem_fname,$mem_data->mem_lname)?>"></div>
                                    <h3 class="bold">Welcome back, <?= $mem_data->mem_fname?>! <span
                                            class="regular">Nice to
                                            see you again.</span></h3>
                                </div>
                                <ul class="blkLst text-center">
                                    <li>
                                        <div class="price_bold"><?= $total_completed_vacays?></div>
                                        <strong>Completed Vacays</strong>
                                    </li>
                                    <li>
                                        <div class="price_bold"><?= format_amount($total_earning)?></div>
                                        <strong>Total Earned</strong>
                                    </li>
                                    <li>
                                        <div class="price_bold"><?= $avg_mem_rating?>/5</div>
                                        <strong>Reviews <em>(<?= $review_count?>)</em></strong>
                                    </li>
                                </ul>
                            </div>
                            <div class="col col2">
                                <div id="logScreen">

                                    <ul class="list dropLst blk">

                                        <li><a href="<?= site_url('profile-settings')?>"><i
                                                    class="fi-user-alt"></i><span>Profile Settings</span></a></li>
                                        <li><a href="<?= site_url('membership')?>"><i
                                                    class="fi-license"></i><span>Membership</span></a></li>
                                        <li><a href="<?= site_url('earnings')?>"><i
                                                    class="fi-dollar"></i><span>Earnings</span></a></li>
                                        <li><a href="<?= site_url('notification-settings') ?>"><i
                                                    class="fi-bell"></i><span>Notification Settings</span></a></li>


                                        <li><a href="<?= site_url('logout')?>"><i
                                                    class="fi-power-switch"></i><span>Logout</span></a></li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                        <ul class="tileLst flex">
                            <li>
                                <?php
                                    $booking_rate = booking_rate($this->session->mem_id);
                                    $review_rate = get_review_rate($this->session->mem_id);
                                    $response_time = get_response_time($this->session->mem_id);

                                    $booking_score = calc_booking_score($booking_rate, $review_rate, $response_time[0]);
                                ?>
                                <div class="inner blk">
                                    <div class="price_bold"><?= $booking_score?> <a
                                            href="<?= $site_settings->site_booking_score_link;?>" target="_blank"
                                            class="fi-question-circle"></a></div><span>Booking Score</span>
                                </div>
                            </li>
                            <li>
                                <div class="inner blk">
                                    <div class="price_bold"><?= $booking_rate?>% <a
                                            href="<?= $site_settings->site_booking_rate_link;?>" target="_blank"
                                            class="fi-question-circle"></a></div><span>Booking Rate</span>
                                </div>
                            </li>
                            <li>
                                <div class="inner blk">
                                    <div class="price_bold"><?= $review_rate?> <a
                                            href="<?= $site_settings->site_review_rate_link;?>" target="_blank"
                                            class="fi-question-circle"></a></div><span>Review Rate</span>
                                </div>
                            </li>
                            <li>
                                <div class="inner blk">
                                    <div class="price_bold"><?= is_null($response_time[1]) ? 0 : $response_time[1];?> <a
                                            href="<?= $site_settings->site_response_time_link;?>" target="_blank"
                                            class="fi-question-circle"></a></div><span>Response Time</span>
                                </div>
                            </li>
                        </ul>
                        <ul class="tileLst flex">
                            <?php
                                $total_clients = count_sitter_clients($this->session->mem_id, FALSE);
                                $repeat_clients = count_sitter_clients($this->session->mem_id, TRUE);
                                $repeat_score = intval(($repeat_clients/$total_clients)*100);
                                if ($repeat_score>0)
                                $repeat_score = $repeat_score >= 50 ? 100 : $repeat_score+50;
                            ?>
                            <li>
                                <div class="inner blk">
                                    <div class="price_bold"><?= $repeat_score?> <a
                                            href="<?= $site_settings->site_repeat_score_link;?>" target="_blank"
                                            class="fi-question-circle"></a></div><span>Repeat Score</span>
                                </div>
                            </li>
                            <li>
                                <div class="inner blk">
                                    <div class="price_bold"><?= $total_clients?> <a
                                            href="<?= $site_settings->site_total_clients_link;?>" target="_blank"
                                            class="fi-question-circle"></a></div><span>Total Clients</span>
                                </div>
                            </li>
                            <li>
                                <div class="inner blk">
                                    <div class="price_bold"><?= $repeat_clients?> <a
                                            href="<?= $site_settings->site_repeat_clients_link;?>" target="_blank"
                                            class="fi-question-circle"></a></div><span>Repeat Clients</span>
                                </div>
                            </li>
                            <li>
                                <div class="inner blk">
                                    <div class="price_bold"><?= count_repeat_stays($this->session->mem_id);?> <a
                                            href="<?= $site_settings->site_repeat_stays_link;?>" target="_blank"
                                            class="fi-question-circle"></a></div><span>Repeat Stays</span>
                                </div>
                            </li>
                        </ul>
                        <?php if (!empty($pkg_row) && empty($pkg_row->one_time)): ?>
                        <div class="blk mshipBlk" style="display: none !important;">
                            <div class="txt">
                                <h4 class="color">Membership</h4>
                                <!-- <p>Note: If you cancel membership, your profile will not appear in search results.</p> -->
                            </div>
                            <div class="switchBtn">
                                <input type="checkbox" name="membership" id="membership"
                                    <?= !empty($mem_data->mem_membership_auto)?' checked=""':''?>>
                            </div>
                        </div>
                        <?php endif ?>
                        <div class="head">
                            <h1 class="secHeading">My Bookings</h1>
                        </div>
                        <div class="inside">
                            <?php if (count($bookings)<1): ?>
                            <div class="semi color">No booking available</div>
                            <?php endif?>
                            <?php foreach ($bookings as $key => $booking): ?>
                            <div class="jobBlk">
                                <ul class="lst">
                                    <li>
                                        <div class="icoBlk">
                                            <div class="ico"><img
                                                    src="<?= get_image_src($booking->mem_image, 300, true)?>"
                                                    alt="<?= $booking->mem_name?>"></div>
                                            <div class="name"><?= $booking->mem_name?> <em><?= $booking->service?></em>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="price_bold">
                                        <?= format_amount(calc_booking_total($booking, 'sitter', true))?></li>
                                    <li class="date"><?= format_date($booking->date, 'm/d/Y H:i')?></li>
                                    <li><?= get_confirmed_status($booking)?></li>
                                </ul>
                                <?php if ($booking->status!=2 && $booking->completed!=2): ?>
                                <a href="<?= site_url('request-detail/'.$booking->encoded_id) ?>"></a>
                                <?php else: ?>
                                <a href="<?= site_url('job-detail/'.$booking->encoded_id) ?>"></a>
                                <?php endif ?>
                            </div>
                            <?php endforeach ?>
                        </div>
                    </div>
                </div>
            </section>
            <!-- dash -->


        </main>
        <?php $this->load->view('includes/footer');?>
        <?php if (!empty($pkg_row) && empty($pkg_row->one_time)): ?>
        <script type="text/javascript">
        $(function() {
            $(document).on('click', '#membership', function() {
                if (!this.checked)
                    return confirm('Are you sure, You want to cancel?');
            })
            $(document).on('change', '#membership', function() {
                let membership = this.checked;
                $.post(base_url + 'save-membership', {
                    'membership': membership
                }, function(rs) {})
            })
        });
        </script>
        <?php endif?>
    </body>

</html>