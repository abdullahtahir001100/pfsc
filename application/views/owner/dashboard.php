<!doctype html>
<html>

    <head>
        <title>Dashboard - <?= $site_settings->site_name?></title>
        <?php $this->load->view('includes/site-master'); ?>
    </head>

    <body id="home-page">
        <?php get_header(); ?>
        <main>

            <section id="dash" class="dash_new">
                <div id="dashboard">
                    <div class="contain">
                        <?= showMsg()?>
                        <div class="head">
                            <h1 class="secHeading">Dashboard</h1>
                        </div>
                        <div id="logScreen">
                            <ul class="list dropLst blk">
                                <!-- <li><a href="<?= site_url('dashboard')?>"><i class="fi-dashboard"></i><span>Dashboard</span></a></li> -->
                                <li><a href="<?= site_url('profile-settings')?>"><i
                                            class="fi-user-alt"></i><span>Profile Settings</span></a></li>
                                <li><a href="<?= site_url('membership')?>"><i
                                            class="fi-license"></i><span>Membership</span></a></li>
                                <li><a href="<?= site_url('notification-settings') ?>"><i
                                            class="fi-bell"></i><span>Notification Settings</span></a></li>
                                <li><a href="<?= site_url('logout')?>"><i
                                            class="fi-power-switch"></i><span>Logout</span></a></li>
                            </ul>
                        </div>
                        <div class="blk topBlk top_new">
                            <div class="icoBlk">
                                <div class="ico"><img src="<?= get_image_src($mem_data->mem_image, '150', true)?>"
                                        alt="<?= format_name($mem_data->mem_fname,$mem_data->mem_lname)?>"></div>
                                <h3 class="bold">Welcome back, <?= $mem_data->mem_fname?>! <span class="regular">Nice to
                                        see you again.</span></h3>
                            </div>
                            <ul class="blkLst text-center">
                                <li>
                                    <div class="price_bold"><?= $pending_requests?></div>
                                    <strong>Pending Requests</strong>
                                </li>
                                <li>
                                    <div class="price_bold"><?= $total_pets?></div>
                                    <strong>Total Pets</strong>
                                </li>
                                <li>
                                    <div class="price_bold"><?= $completed_bookings?></div>
                                    <strong>Completed Bookings</strong>
                                </li>
                                <!-- 
                        <li>
                            <div class="price_bold"><?= format_amount($total_spending)?></div>
                            <strong>Spend Money</strong>
                        </li>
                    -->
                            </ul>
                        </div>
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
                                        <?= format_amount(calc_booking_total($booking, 'owner', true))?></li>
                                    <li class="date"><?= format_date($booking->date, 'm/d/Y H:i')?></li>
                                    <li><?= get_confirmed_status($booking)?></li>
                                </ul>
                                <?php if ($booking->status!=2 && $booking->completed!=2): ?>
                                <a href="<?= site_url('request-detail/'.$booking->encoded_id) ?>"></a>
                                <?php else: ?>
                                <a href="<?= site_url('booking-detail/'.$booking->encoded_id) ?>"></a>
                                <?php endif ?>
                            </div>
                            <?php endforeach ?>
                        </div>
                        <!-- <div class="blk">
                <div class="_header">
                    <h3>Job Progress</h3>
                </div>
                <div class="lstBlk">
                    <ul class="lst semi">
                        <li><h5>Dog Boarding <em>24h stay, at sitter's home</em></h5></li>
                        <li><div class="inner active">Apply</div></li>
                        <li><div class="inner">Test</div></li>
                        <li><div class="inner">Review</div></li>
                        <li><div class="inner">Contract</div></li>
                    </ul>
                </div>
                <div class="lstBlk">
                    <ul class="lst semi">
                        <li><h5>House Sitting <em>Daytime care, at sitter's home</em></h5></li>
                        <li><div class="inner active">Apply</div></li>
                        <li><div class="inner active">Test</div></li>
                        <li><div class="inner active">Review</div></li>
                        <li><div class="inner active">Contract</div></li>
                    </ul>
                </div>
                <div class="lstBlk">
                    <ul class="lst semi">
                        <li><h5>Drop-in Visits <em>Min. 30-minute walks</em></h5></li>
                        <li><div class="inner active">Apply</div></li>
                        <li><div class="inner active">Test</div></li>
                        <li><div class="inner active">Review</div></li>
                        <li><div class="inner">Contract</div></li>
                    </ul>
                </div>
                <div class="lstBlk">
                    <ul class="lst semi">
                        <li><h5>Doggy Day Care <em>Min. 30-minute visits in your home</em></h5></li>
                        <li><div class="inner active">Apply</div></li>
                        <li><div class="inner">Test</div></li>
                        <li><div class="inner">Review</div></li>
                        <li><div class="inner">Contract</div></li>
                    </ul>
                </div>
                <div class="lstBlk">
                    <ul class="lst semi">
                        <li><h5>Dog Walking <em>24h stay, in your home</em></h5></li>
                        <li><div class="inner active">Apply</div></li>
                        <li><div class="inner active">Test</div></li>
                        <li><div class="inner">Review</div></li>
                        <li><div class="inner">Contract</div></li>
                    </ul>
                </div>
            </div> -->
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