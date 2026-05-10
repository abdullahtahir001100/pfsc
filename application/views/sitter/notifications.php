<!doctype html>
<html>
<head>
<title>Notifications – <?= $site_settings->site_name?></title>
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
<?php get_header(); ?>
<main>


<section id="dash">
    <div id="notification">
    	<div class="contain">
            <div class="head">
                <h1 class="secHeading">Notifications</h1>
            </div>
            <div class="blk">
                <div class="notiBlk">
                    <!-- <?php if(count($rows)<1):?>
                        <div class="inner semi color">
                            No new notification
                        </div>
                    <?php endif?> -->
                    <div class="inner">
                        <div class="ico"><img src="<? $baseurl?>assets/images/users/6.jpg" alt=""></div>
                        <div class="cntnt">
                            <p>You have a new dog boarding request from Jennifer Kem. <a href="javascript:void(0)" class="popBtn" data-popup="request-detail">click here</a> to view detail.</p>
                            <span class="time">2 hours ago</span>
                        </div>
                    </div>
                    <!-- <div class="inner">
                        <div class="ico"><img src="../images/users/1.jpg" alt=""></div>
                        <div class="cntnt">
                            <p>Jennifer Kem has accepted your dog boarding request.</p>
                            <span class="time">7 hours ago</span>
                        </div>
                    </div> -->
                    <div class="inner">
                        <div class="ico"><img src="../images/users/5.jpg" alt=""></div>
                        <div class="cntnt">
                            <p>Your dog boarding with Jennifer Kem has been confirmed! You can view your upcoming job in <a href="jobs.php">My Jobs</a></p>
                            <span class="time">Yesterday at 5:32am</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="../images/users/5.jpg" alt=""></div>
                        <div class="cntnt">
                            <p>Pet has been booked!</p>
                            <span class="time">Yesterday at 5:32am</span>
                        </div>
                    </div>
                    <!-- <div class="inner">
                        <div class="ico"><img src="../images/users/3.jpg" alt=""></div>
                        <div class="cntnt">
                            <p>Leave a review for your experience with Jennifer Kem.</p>
                            <span class="time">March 18th at 8:22pm</span>
                        </div>
                    </div> -->
                    <div class="inner">
                        <div class="ico"><img src="../images/users/4.jpg" alt=""></div>
                        <div class="cntnt">
                            <p>Jennifer Kem marked as done for you dog boarding's job.</p>
                            <span class="time">Yesterday at 5:32am</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="../images/users/4.jpg" alt=""></div>
                        <div class="cntnt">
                            <p>Jennifer Kem reviewed you 5 stars. <a href="javascript:void(0)" class="popBtn" data-popup="leave-feedback">click here</a> to respond to review of client.</p>
                            <span class="time">Yesterday at 5:32am</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="../images/users/7.jpg" alt=""></div>
                        <div class="cntnt">
                            <p>Jennifer Kem has requested a house sitting with you. <a href="javascript:void(0)" class="popBtn" data-popup="request-detail">click here</a> to view detail.</p>
                            <span class="time">7 hours ago</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="../images/users/8.jpg" alt=""></div>
                        <div class="cntnt">
                            <p>You have been cancel John Wick's house sitting request.</p>
                            <span class="time">Yesterday at 5:32am</span>
                        </div>
                    </div>
                </div>
            </div>
    	</div>
        <div class="popup" data-popup="request-detail">
            <div class="tableDv">
                <div class="tableCell">
                    <div class="contain">
                        <div class="_inner">
                            <div class="crosBtn"></div>
                            <h2>Request Boarding</h2>
                            <ul class="list">
                                <li>
                                    <div>Name:</div>
                                    <div>Jennifer Kem</div>
                                </li>
                                <li>
                                    <div>Service:</div>
                                    <div>Dog Boarding</div>
                                </li>
                                <li>
                                    <div>Drop off:</div>
                                    <div>September 25, 2018</div>
                                </li>
                                <li>
                                    <div>Pick up:</div>
                                    <div>September 26, 2018</div>
                                </li>
                                <li>
                                    <div>Amount:</div>
                                    <div>$250</div>
                                </li>
                                <li>
                                    <div>Location:</div>
                                    <div>70 east sunrise highway, V35 - 80 Dto 1070-020 Lisboa, New York 11581.</div>
                                </li>
                                <li>
                                    <div>Notes:</div>
                                    <div>I work from home where I live with my partner Kev and our active fur-child Dusty the Labradoodle. We love dogs and have owned our own and looked after others. When we first came to Tassie we house and pet sat for 3 months, loving every minute with Nellie the corgi x border collie cross.</div>
                                </li>
                            </ul>
                            <div class="bTn text-center">
                                <button type="button" class="webBtn popBtn" data-popup="cnacel-request">Decline</button>
                                <button type="submit" class="webBtn colorBtn">Accept</button>
                            </div>
                            <div class="alertMsg accept">Your request has been Accepted.</div>
                            <div class="alertMsg reject">Your request has been Rejected.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="popup small-popup" data-popup="cnacel-request">
            <div class="tableDv">
                <div class="tableCell">
                    <div class="contain">
                        <div class="_inner">
                            <div class="crosBtn"></div>
                            <h2>Cancel Request</h2>
                            <div class="text-center">
                                <p>Are you sure you want to cancel this request?</p>
                                <div class="bTn">
                                    <button type="button" class="webBtn">Go Back</button>
                                    <button type="submit" class="webBtn redBtn">Confirm</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="popup" data-popup="leave-feedback">
            <div class="tableDv">
                <div class="tableCell">
                    <div class="contain">
                        <div class="_inner">
                            <div class="crosBtn"></div>
                            <h2>Leave Feedback</h2>
                            <form action="" method="post">
                                <div class="txtGrp">
                                    <h4>Respond to review</h4>
                                    <div class="row formRow">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                            <textarea name="" id="" class="txtBox" placeholder="Write a little description"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="bTn text-center">
                                    <button type="submit" class="webBtn colorBtn">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- dash -->


</main>
<?php $this->load->view('includes/footer');?>
</body>
</html>