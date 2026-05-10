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
                        <div class="ico"><img src="<?= base_url('assets/images/users/6.jpg')?>" alt=""></div>
                        <div class="cntnt">
                            <p>You have a new dog boarding request from Jennifer Kem. <a href="javascript:void(0)" class="popBtn" data-popup="request-detail">click here</a> to view detail.</p>
                            <span class="time">2 hours ago</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="<?= base_url('assets/images/users/1.jpg')?>" alt=""></div>
                        <div class="cntnt">
                            <p>Jennifer Kem has accepted your dog boarding request <a href="javascript:void(0)" class="popBtn" data-popup="credit-card">click here</a> to book.</p>
                            <span class="time">7 hours ago</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="<?= base_url('assets/images/users/5.jpg')?>" alt=""></div>
                        <div class="cntnt">
                            <p>Pet has been booked!</p>
                            <span class="time">Yesterday at 5:32am</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="<?= base_url('assets/images/users/4.jpg')?>" alt=""></div>
                        <div class="cntnt">
                            <p>Jennifer Kem marked as done for her dog boarding's job.</p>
                            <span class="time">Yesterday at 5:32am</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="<?= base_url('assets/images/users/3.jpg')?>" alt=""></div>
                        <div class="cntnt">
                            <p>Leave a review for your experience with Jennifer Kem <a href="javascript:void(0)" class="popBtn" data-popup="leave-feedback">click here</a></p>
                            <span class="time">March 18th at 8:22pm</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="<?= base_url('assets/images/users/4.jpg')?>" alt=""></div>
                        <div class="cntnt">
                            <p>You reviewed Jennifer Kem 5 stars.</p>
                            <span class="time">Yesterday at 5:32am</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="<?= base_url('assets/images/users/7.jpg')?>" alt=""></div>
                        <div class="cntnt">
                            <p>You have a new dog's house sitting with John Wick <a href="javascript:void(0)" class="popBtn" data-popup="request-detail">click here</a> to view detail.</p>
                            <span class="time">7 hours ago</span>
                        </div>
                    </div>
                    <div class="inner">
                        <div class="ico"><img src="<?= base_url('assets/images/users/8.jpg')?>" alt=""></div>
                        <div class="cntnt">
                            <p>Your house sitting request with John Wick has been canceled.</p>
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
                                    <div>Notes:</div>
                                    <div>I work from home where I live with my partner Kev and our active fur-child Dusty the Labradoodle. We love dogs and have owned our own and looked after others. When we first came to Tassie we house and pet sat for 3 months, loving every minute with Nellie the corgi x border collie cross.</div>
                                </li>
                            </ul>
                            <div class="alertMsg accept">Your request has been Accepted.</div>
                            <div class="alertMsg reject">Your request has been Rejected.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="popup" data-popup="credit-card">
            <div class="tableDv">
                <div class="tableCell">
                    <div class="contain">
                        <div class="_inner">
                            <div class="crosBtn"></div>
                            <h2>My Request</h2>
                            <div class="alertBlk accept">Your request has been Accepted.</div>
                            <div class="payType">
                                <div class="topHead">
                                    <h4>Payment info</h4>
                                    <ul class="checkLst flex">
                                        <li class="lblBtn">
                                            <input type="radio" name="payment" id="credit-card" checked="">
                                            <label for="credit-card">Credit Card</label>
                                        </li>
                                        <li class="lblBtn">
                                            <input type="radio" name="payment" id="paypal">
                                            <label for="paypal">PayPal</label>
                                        </li>
                                    </ul>
                                </div>
                                <form action="" method="post" data-payment="credit-card">
                                    <div class="cardStrip">
                                        <h4>Credit card</h4>
                                        <ul class="cardLst flex">
                                            <li><img src="<?= base_url('assets/images/payment-visa.svg')?>" alt=""></li>
                                            <li><img src="<?= base_url('assets/images/payment-master.svg')?>" alt=""></li>
                                            <li><img src="<?= base_url('assets/images/payment-american-express.svg')?>" alt=""></li>
                                            <li><img src="<?= base_url('assets/images/payment-discover.svg')?>" alt=""></li>
                                            <li><img src="<?= base_url('assets/images/payment-jcb.svg')?>" alt=""></li>
                                            <li><img src="<?= base_url('assets/images/payment-diners-club.svg')?>" alt=""></li>
                                        </ul>
                                    </div>
                                    <div class="row formRow">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                            <input type="text" name="" id="" class="txtBox" placeholder="Card Number">
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                            <input type="text" name="" id="" class="txtBox" placeholder="Card Holder">
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                            <select name="" id="" class="txtBox selectpicker" data-live-search="true">
                                                <option value="Month">Month</option>
                                                <option value="January">January</option>
                                                <option value="February">February</option>
                                                <option value="March">March</option>
                                                <option value="April">April</option>
                                                <option value="May">May</option>
                                                <option value="June">June</option>
                                                <option value="July">July</option>
                                                <option value="August">August</option>
                                                <option value="September">September</option>
                                                <option value="October">October</option>
                                                <option value="November">November</option>
                                                <option value="December">December</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                            <select name="" id="" class="txtBox selectpicker" data-live-search="true">
                                                <option value="Year">Year</option>
                                                <option value="2018">2018</option>
                                                <option value="2019">2019</option>
                                                <option value="2020">2020</option>
                                                <option value="2021">2021</option>
                                                <option value="2022">2022</option>
                                                <option value="2023">2023</option>
                                                <option value="2024">2024</option>
                                                <option value="2025">2025</option>
                                                <option value="2026">2026</option>
                                                <option value="2027">2027</option>
                                                <option value="2028">2028</option>
                                                <option value="2029">2029</option>
                                                <option value="2030">2030</option>
                                                <option value="2031">2031</option>
                                                <option value="2032">2032</option>
                                                <option value="2033">2033</option>
                                                <option value="2034">2034</option>
                                                <option value="2035">2035</option>
                                                <option value="2036">2036</option>
                                                <option value="2037">2037</option>
                                                <option value="2038">2038</option>
                                                <option value="2039">2039</option>
                                                <option value="2040">2040</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                            <input type="text" name="" id="" class="txtBox" placeholder="CVC?">
                                        </div>
                                    </div>
                                    <div class="bTn text-center">
                                        <button type="submit" class="webBtn colorBtn">Submit</button>
                                    </div>
                                </form>
                                <form action="" method="post" data-payment="paypal">
                                    <div class="cardStrip">
                                        <h4>Paypal</h4>
                                        <ul class="cardLst flex">
                                            <li><img src="<?= base_url('assets/images/paypal.svg"')?> alt=""></li>
                                        </ul>
                                    </div>
                                    <div class="row formRow">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                            <p class="text-center">Please click on the button below to proceed the payment through paypal</p>
                                            <!-- <input type="text" name="" id="" class="txtBox" placeholder="PayPal Address"> -->
                                        </div>
                                    </div>
                                    <div class="bTn text-center">
                                        <button type="submit" class="webBtn colorBtn">Proceed</button>
                                    </div>
                                </form>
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
                                    <h4>Leave Rating now</h4>
                                    <div class="row formRow">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                            <div class="rateYo"></div>
                                        </div>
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


<script type="text/javascript">
    $(function(){
        $(document).on('click', '.checkLst li input[type="radio"]', function(){
            id = $(this).attr('id');
            $('.payType form[data-payment]').hide(); 
            $('.payType form[data-payment=' + id + ']').fadeIn();
        });
    });
</script>
</main>
<?php $this->load->view('includes/footer');?>
</body>
</html>