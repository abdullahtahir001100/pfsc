<header class="ease">
    <div class="contain-fluid">
        <div class="logo ease">
            <a href="<?= site_url()?>"><img src="<?= SITE_IMAGES.'/images/'.$site_settings->site_logo.'?v-'.$site_settings->site_version?>" alt="<?= $site_settings->site_name?>"></a>
        </div>
        <div class="toggle"><span></span></div>
        <div class="proIco dropDown">
            <div class="inside dropBtn">
                <div class="proName semi"><?= format_name($mem_data->mem_fname,$mem_data->mem_lname)?> <em>Profile</em></div>
                <div class="ico"><img src="<?= get_image_src($mem_data->mem_image, '50', true)?>" alt="<?= format_name($mem_data->mem_fname,$mem_data->mem_lname)?>"></div>
            </div>
            <ul class="proDrop dropCnt">
                <!-- <li><a href="<?= $baseurl ?>sitter/dashboard.php"><i class="fi-dashboard"></i><span>Dashboard</span></a></li> -->
                <li class="mobile"><a href="<?= site_url('notifications')?>"><i class="fi-bell"></i><span>Notifications</span></a></li>
                <li><a href="<?= site_url('profile-settings')?>"><i class="fi-user-alt"></i><span>Profile Settings</span></a></li>
                <li class="mobile"><a href="<?= site_url('messages')?>"><i class="fi-envelope"></i><span>Messages</span></a></li>
                <?php if ($this->session->mem_type == 'sitter'): ?>
                    <!-- <li><a href="<?= $baseurl ?>sitter/bookings.php"><i class="fi-check-list"></i><span>Bookings</span></a></li> -->
                    <!-- <li><a href="<?= $baseurl ?>sitter/calendar.php"><i class="fi-calendar"></i><span>Calendar</span></a></li> -->
                <?php endif?>
                <li><a href="<?= site_url('membership')?>"><i class="fi-license"></i><span>Membership</span></a></li>
                <?php if ($this->session->mem_type == 'sitter'): ?>
                    <li><a href="<?= base_url('earnings') ?>"><i class="fi-dollar"></i><span>Earnings</span></a></li>
                <?php endif?>
                <?php if ($this->session->mem_type == 'owner'): ?>
                    <li><a href="<?= base_url('favorites') ?>"><i class="fi-dollar"></i><span>Favorites</span></a></li>
                <?php endif?>
                <li><a href="<?= site_url('notification-settings') ?>"><i class="fi-bell"></i><span>Notification Settings</span></a></li>
                <li><a href="<?= site_url('logout')?>"><i class="fi-power-switch"></i><span>Logout</span></a></li>
            </ul>
        </div>
        <div id="msgBtn" class="dropDown">
            <!--
                <a href="<?= site_url('messages')?>">
                    <i class="fi-envelope"></i>
                    <?php if (count_new_msgs()>0): ?>
                        <span class="dot blue"></span>
                    <?php endif ?>
                </a>
            -->
            
            <a href="javascript:void(0)" class="dropBtn">
                <i class="fi-envelope"></i>
                <?php if (count_new_msgs()>0): ?>
                    <span class="dot blue"></span>
                <?php endif ?>
            </a>
            <div class="notifiDrop dropCnt">
                <ul class="dropLst">
                    <?php $msg_rows = get_header_msgs(10)?>
                    <?php if (count($msg_rows)<1): ?>
                        <li>
                            <div class="cnt">
                                No new message
                            </div>
                        </li>
                    <?php endif ?>
                    <?php foreach ($msg_rows as $key => $msg_row): ?>
                        <li>
                            <a href="<?= site_url('messages/'.doEncode($msg_row->mem_id))?>"></a>
                            <dic class="ico"><img src="<?= get_image_src($msg_row->mem_image, 50, true)?>" alt=""></dic>
                            <div class="cnt">
                                <h5><?= format_name($msg_row->mem_fname, $msg_row->mem_lname)?></h5>
                                <p><?= empty($msg_row->msg)?'<i class="fi-link"></i> Attachment':$msg_row->msg ?></p>
                                <span class="time"><?= time_ago($msg_row->time)?></span>
                            </div>
                        </li>
                    <?php endforeach ?>
                </ul>
                <a href="<?= site_url('messages')?>">View all messages</a>
            </div>
            
        </div>
        <div id="notiBtn" class="dropDown">
            <!-- <a href="<?= site_url('notifications')?>"> -->

                
            <a href="javascript:void(0)" class="dropBtn">
                <i class="fi-bell"></i>
                <?php if (count_new_header_notis()>0): ?>
                    <span class="dot red"></span>
                <?php endif ?>
            </a>
            <div class="notifiDrop dropCnt">
                <ul class="dropLst">
                    <?php $noti_rows = get_header_notis(10)?>
                    <?php if (count($noti_rows)<1): ?>
                        <li>
                            <div class="cnt">
                                No new notification
                            </div>
                        </li>
                    <?php endif ?>
                    <?php foreach ($noti_rows as $key => $noti_row): ?>
                        <!-- <li data-store="<?= $noti_row->encoded_id?>"> -->
                        <li>
                            <a href="<?= $noti_row->link?>"></a>
                            <?php if ($noti_row->from_id==0): ?>
                                <div class="ico"><img src="<?= SITE_IMAGES.'/images/'.$site_settings->site_icon.'?v-'.$site_settings->site_version?>" alt="<?= $site_settings->site_name?>"></div>
                            <?php else: ?>
                                <dic class="ico"><img src="<?= get_image_src($noti_row->mem_image, 50, true)?>" alt=""></dic>
                            <?php endif ?>
                            <div class="cnt">
                                <h5><?= $noti_row->mem_name?></h5>
                                <p><?=$noti_row->txt ?></p>
                                <span class="time"><?=time_ago($noti_row->date) ?></span>
                            </div>
                        </li>
                    <?php endforeach ?>
                </ul>
                <a href="<?= site_url('notifications')?>">View all notifications</a>
            </div>
        </div>
        <nav class="ease">
            <ul id="nav">
                <li class="<?php if($page=="dashboard"){echo 'active';} ?>">
                    <a href="<?= site_url('dashboard')?>">Dashboard</a>
                </li>
                <?php if ($this->session->mem_type == 'sitter'): ?>
                    <li class="<?php if($page == "services-setting"){echo 'active';} ?>">
                        <a href="<?= site_url('services-setting')?>">Services</a>
                    </li>
                    <!-- <li class="<?php if($page == "sitter-profile"){echo 'active';} ?>">
                        <a href="<?= site_url('sitter-profile')?>">Sitter Profile</a>
                    </li> -->
                    <!-- <li class="<?php if($page == "bookings"){echo 'active';} ?>">
                        <a href="<?= site_url('bookings')?>">Bookings</a>
                    </li> -->
                    <li class="<?php if($page == "jobs"){echo 'active';} ?>">
                        <a href="<?= site_url('jobs')?>">Bookings</a>
                    </li>
                    <!-- <li class="<?php if($page == "your-pets"){echo 'active';} ?>">
                        <a href="<?= site_url('your-pets')?>">Your Pets</a>
                    </li> -->
                    <li class="<?php if($page == "calendar"){echo 'active';} ?>">
                        <a href="<?= site_url('calendar')?>">Calendar</a>
                    </li>
                    <li class="<?php if($page == "bank-accounts"){echo 'active';} ?>">
                        <a href="<?= site_url('bank-accounts')?>">Bank Account</a>
                    </li>
                    <li class="<?php if($page == "sitter-guidelines"){echo 'active';} ?>">
                        <a href="<?= site_url('sitter-guidelines')?>" target="_blank">Sitter Guidelines <i class="fi-external-link fi-2x"></i></a>
                    </li>
                <?php endif ?>
                <?php if ($this->session->mem_type == 'owner'): ?>
                    <li class="<?php if($page == "bookings"){echo 'active';} ?>">
                        <a href="<?= site_url('bookings')?>">Bookings</a>
                    </li>
                    <li class="<?php if($page == "transactions"){echo 'active';} ?>">
                        <a href="<?= site_url('transactions')?>">Transactions</a>
                    </li>
                    <li class="<?php if($page == "payment-methods"){echo 'active';} ?>">
                        <a href="<?= site_url('payment-methods')?>">Payment Method</a>
                    </li>
                    <!-- <li class="<?php if($page == "membership"){echo 'active';} ?>">
                        <a href="<?= site_url('membership')?>">Membership</a>
                    </li> -->
                    <li class="<?php if($page == "my-pets"){echo 'active';} ?>">
                        <a href="<?= site_url('my-pets')?>">My Pets</a>
                    </li>
                    <li class="<?php if($page == "invite-friend"){echo 'active';} ?>">
                        <a href="<?= site_url('invite-friend')?>">Invite a Friend</a>
                    </li>
                <?php endif ?>
            </ul>

            <ul id="logged">
                <?php if ($this->session->mem_type == 'sitter'): ?>
                    <li class="btnLi semi"><a href="<?= site_url('switch-owner') ?>" class="webBtn colorBtn">Switch to Owner</a></li>
                <?php elseif ($this->session->mem_type == 'owner'): ?>
                    <li class="btnLi semi"><a href="<?= site_url('switch-sitter')?>" class="webBtn colorBtn">Switch to Sitter</a></li>
                <?php endif ?>
            </ul>
        </nav>
    </div>
</header>
<!-- header -->


<div class="upperlay"></div>
<!-- <div id="pageloader">
    <span class="loader"></span>
</div> -->
<div class="pBar hidden"><span id="myBar" style="width:0%"></span></div>
<script type="text/javascript">
    $(function(){
        // header fix
        let offSet = $('body').offset().top;
        offSet = offSet + 5;
        if($(window).scrollTop()>=offSet)
            $('header').addClass("fix");
        $(window).scroll(function() {
            scrollPos = $(window).scrollTop();
            if (scrollPos >= offSet) {
                $('header').addClass('fix');
            } else {
                $('header').removeClass('fix');
            }
        });

        /*
        $(document).on('click','.notifiDrop>ul>li',function(){
            window.location=base_url+'notifications/1/'+$(this).data('store')
        })
        */
        $(document).on('click','a.dropBtn>i.fi-bell',function(){
            $.post(base_url+'open-notifications',function(data){})
        })
    });
</script>