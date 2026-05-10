<!doctype html>
<html>
<head>
    <title>Booking Request – <?= $site_settings->site_name?></title>
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
    <?php get_header() ?>
<main>


<section id="bookNow" data-request>
    <div class="contain">
        <h1 class="secHeading">Booking Request</h1>
        <div class="outer">
            <div class="sideBlk">
                <div class="smalBlk blk">
                    <div class="sumyBlk">
                        <h4 class="bold"><a href="<?= profile_url($row->mem_id, $row->mem_name)?>" target="_blank"><?= $row->mem_name?></a></h4>
                        <h4 class="color2"><?= $row->service?> Details</h4>
                        <h5 class="ovrVew"><?= $row->price_overview?></h5>
                        <ul class="list">
                            <li>
                                <div><?= ucfirst($row->price_label)?>s:</div>
                                <div><?= $row->num_stays?></div>
                            </li>
                            <?php
                            switch ($row->service_id) {
                                case 1:
                                    echo '<li>
                                        <div>Drop-Off Date:</div>
                                        <div>
                                            <div>'.$row->start_date.'<div>'.$row->dropoff_from_time.' - '.$row->dropoff_to_time.'</div></div>
                                        </div>
                                    </li>
                                    <li>
                                        <div>Pick-Up Date:</div>
                                        <div>
                                            <div>'.$row->end_date.'<div>'.$row->pickup_from_time.' - '.$row->pickup_to_time.'</div></div>
                                        </div>
                                    </li>';
                                    break;
                                case 2:
                                    echo '<li>
                                        <div>Start Date:</div>
                                        <div>
                                            <div>'.$row->start_date.'<div>'.$row->dropoff_from_time.' - '.$row->dropoff_to_time.'</div></div>
                                        </div>
                                    </li>
                                    <li>
                                        <div>End Date:</div>
                                        <div>
                                            <div>'.$row->end_date.'<div>'.$row->pickup_from_time.' - '.$row->pickup_to_time.'</div></div>
                                        </div>
                                    </li>';
                                    break;
                                case 3:
                                    echo '<li>
                                        <div>Dates:</div>
                                        <div>';
                                        if ($row->days_type=='one-time') {
                                            $dates = @explode(', ', $row->dates);
                                            $times = json_decode($row->visits);
                                            foreach ($dates as $key => $date) {
                                                echo '<div>'.$date;
                                                    foreach ($times[$key] as $time) {
                                                        echo '<div>'.$time.'</div>';
                                                    }
                                                echo '</div>';
                                            }
                                        }else {
                                            $days = @explode(', ', $row->days);
                                            $times = json_decode($row->visits);
                                            foreach ($days as $key => $day) {
                                                echo '<div>'.$day;
                                                    foreach ($times[$key] as $time) {
                                                        echo '<div>'.$time.'</div>';
                                                    }
                                                echo '</div>';
                                            }
                                        }
                                    echo '</div></li>';
                                    break;
                                case 4:
                                    echo '<li>
                                        <div>Dates:</div>
                                        <div>';
                                        $dropoff_times = json_decode($row->dropoff_times);
                                        $pickup_times = json_decode($row->pickup_times);
                                        if ($row->days_type=='one-time') {
                                            $dates = @explode(', ', $row->dates);

                                            foreach ($dates as $key => $date) {
                                                echo '<div>'.$date.'<div>'.$dropoff_times[$key].' - '.$pickup_times[$key].'</div></div>';
                                            }
                                        }else {
                                            $days = @explode(', ', $row->days);
                                            $times = json_decode($row->visits);
                                            foreach ($days as $key => $day) {
                                                echo '<div>'.$day.'<div>'.$dropoff_times[$key].' - '.$pickup_times[$key].'</div></div>';
                                            }
                                        }
                                    echo '</div></li>';
                                    break;
                                case 5:
                                    echo '<li>
                                        <div>Dates:</div>
                                        <div>';
                                        $dropoff_times = json_decode($row->dropoff_times);
                                        $pickup_times = json_decode($row->pickup_times);
                                        if ($row->days_type=='one-time') {
                                            $dates = @explode(', ', $row->dates);

                                            foreach ($dates as $key => $date) {
                                                echo '<div>'.$date.'<div>'.$dropoff_times[$key].' - '.$pickup_times[$key].'</div></div>';
                                            }
                                        }else {
                                            $days = @explode(', ', $row->days);
                                            $times = json_decode($row->visits);
                                            foreach ($days as $key => $day) {
                                                echo '<div>'.$day.'<div>'.$dropoff_times[$key].' - '.$pickup_times[$key].'</div></div>';
                                            }
                                        }
                                    echo '</div></li>';
                                    break;
                            }
                            ?>
                            <li>
                                <div>Pets:</div>
                                <div>
                                    <?php foreach ($row->pet_rows as $key => $pet): ?>
                                        <?= ($key==0)?$pet->name:', '.$pet->name;?>
                                    <?php endforeach?>
                                </div>
                            </li>
                        </ul>
                        <div class="tblBlk clcMn">
                            <table>
                                <tbody>
                                    <?php $calc_row = calc_booking_total($row, 'owner');?>
                                    
                                    <?php $total_pets = $row->puppies+$row->cats+$row->dogs;?>
                                    <?php $total_stays = $row->num_stays-$row->num_holidays;?>
                                    <?php $stays_label = $total_stays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                    <?php if ($row->dogs>0 && $total_stays>0): ?>
                                        <tr class="no_border">
                                            <td><strong>First Dog</strong> <small>$<?= $row->rate?>/<?= ucfirst($row->price_label)?> x 1 Dog x <?= $total_stays?> <?= $stays_label?></small></td>
                                            <td class="price"><?= format_amount($calc_row['dog_total'])?></td>
                                        </tr>
                                        <?php if ($row->dogs-1>0): ?>
                                            <?php $stotal += ($row->additional_dog_rate*$total_stays*($row->dogs-1));?>
                                            <?php $pet_label = $row->dogs-1>1?'Dogs':'Dog';?>
                                            <tr class="no_border">
                                                <td><strong>Additional dogs</strong> <small>$<?= $row->additional_dog_rate?>/<?= ucfirst($row->price_label)?> x <?= $row->dogs-1?> <?= $pet_label?> x <?= $total_stays?> <?= $stays_label?></small></td>
                                                <td class="price"><?= format_amount($calc_row['additional_dog_total'])?></td>
                                            </tr>
                                        <?php endif ?>
                                    <?php endif ?>
                                    <?php if ($row->puppies>0): ?>
                                            <?php $pet_label = $row->puppies>1?'Puppies':'puppy';?>
                                            <tr class="no_border">
                                                <td><strong>Puppies</strong> <small>$<?= $row->puppy_rate?>/<?= ucfirst($row->price_label)?> x <?= $row->puppies?> <?= $pet_label?> x <?= $total_stays?> <?= $stays_label?></small></td>
                                                <td class="price"><?= format_amount($calc_row['puppies_total'])?></td>
                                            </tr>
                                    <?php endif ?>

                                    <?php if ($row->extended_stays>0 && ($row->puppies+$row->dogs)>0): ?>
                                        <?php $pet_label = ($row->puppies+$row->dogs)>1?'Dogs':'Dog';?>
                                        <?php $stays_label = $row->extended_stays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                        <tr class="no_border">
                                            <td><strong>Extended stay rate</strong> <small>$<?= $row->extended_stay_rate?>/<?= ucfirst($row->price_label)?> x <?= ($row->puppies+$row->dogs)?> <?= $pet_label?> x <?= $row->extended_stays?> <?= $stays_label?></small></td>
                                            <td class="price"><?= format_amount($calc_row['extended_dog_total'])?></td>
                                        </tr>
                                    <?php endif ?>

                                    <?php if ($row->cats>0 && $total_stays>0): ?>
                                        <?php $stays_label = $total_stays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                        <tr class="no_border">
                                            <td><strong>First Cat</strong> <small>$<?= $row->cat_care_rate?>/<?= ucfirst($row->price_label)?> x 1 Cat x <?= $total_stays?> <?= $stays_label?></small></td>
                                            <td class="price"><?= format_amount($calc_row['cat_total'])?></td>
                                        </tr>
                                        <?php if ($row->cats-1>0): ?>
                                            <?php $pet_label = $row->cats-1>1?'Cats':'Cat';?>
                                            <tr class="no_border">
                                                <td><strong>Additional cats</strong> <small>$<?= $row->additional_cat_rate?>/<?= ucfirst($row->price_label)?> x <?= $row->cats-1?> <?= $pet_label?> x <?= $row->num_holidays?> <?= $stays_label?></small></td>
                                                <td class="price"><?= format_amount($calc_row['additional_cat_total'])?></td>
                                            </tr>
                                        <?php endif ?>
                                    <?php endif ?>
                                    <?php if ($row->extended_stays>0 && $row->cats>0): ?>
                                        <?php $pet_label = $row->cats>1?'Cats':'Cat';?>
                                        <?php $stays_label = $row->extended_stays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                        <tr class="no_border">
                                            <td><strong>Extended stay rate</strong> <small>$<?= $row->extended_stay_rate?>/<?= ucfirst($row->price_label)?> x <?= $row->cats?> <?= $pet_label?> x <?= $row->extended_stays?> <?= $stays_label?></small></td>
                                            <td class="price"><?= format_amount($calc_row['extended_cat_total'])?></td>
                                        </tr>
                                    <?php endif ?>
                                    <?php if ($row->holiday_rate>0 && $row->num_holidays>0): ?>
                                        <?php $pet_label = $total_pets>1?'Pets':'Pet';?>
                                        <?php $stays_label = $row->num_holidays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                        <tr class="no_border">
                                            <td><strong>Holidays stay rate</strong> <small>$<?= $row->holiday_rate?>/<?= ucfirst($row->price_label)?> x <?= $total_pets?> <?= $pet_label?> x <?= $row->num_holidays?> <?= $stays_label?></small></td>
                                            <td class="price"><?= format_amount($calc_row['holiday_total'])?></td>
                                        </tr>
                                    <?php endif ?>

                                    <?php if ($row->pickup_extra>0): ?>
                                        <tr class="ext no_border">
                                            <td><strong>Pick-Up and Drop-Off:</strong></td>
                                            <td class="price"><?= format_amount($calc_row['pickup_extra'])?></td>
                                        </tr>
                                    <?php endif ?>
                                    <?php if ($row->sixty_minuts_extra>0): ?>
                                        <tr class="ext no_border">
                                            <td><strong>60 Minute rate:</strong></td>
                                            <td class="price"><?= format_amount($calc_row['sixty_minuts_extra'])?></td>
                                        </tr>
                                    <?php endif ?>
                                    <?php if ($row->bathing_extra>0): ?>
                                        <tr class="ext no_border">
                                            <td><strong>Bathing and Grooming:</strong></td>
                                            <td class="price"><?= format_amount($calc_row['bathing_extra'])?></td>
                                        </tr>
                                    <?php endif ?>
                                    <?php if ($row->play_dates_exta>0): ?>
                                        <tr class="no_border">
                                            <td><strong>Play Dates</strong></td>
                                            <td class="price"><?= format_amount($calc_row['play_dates_exta'])?></td>
                                        </tr>
                                    <?php endif ?>

                                    <tr class="ext no_border">
                                        <td><strong>PFSC Service Fee</strong></td>
                                        <td class="price" id="pfscFee"><?= format_amount($calc_row['pfsc_fee'])?></td>
                                    </tr>
                                    <tr>
                                        <td class="bold">Subtotal:</td>
                                        <td class="price" id="gttl" data-total="<?= $calc_row['stotal']?>"><?= format_amount($calc_row['stotal'])?></td>
                                    </tr>
                                    <?php if ($row->discount_amount>0 && !empty($row->discount_code)): ?>
                                        <?php $stotal -= $row->discount_amount;?>
                                        <tr class="ext no_border bold">
                                            <td>Discount <strong>(<?= $row->discount_code?>)</strong></td>
                                            <td class="price"><?= format_amount($row->discount_amount)?></td>
                                        </tr>
                                        <tr>
                                            <td class="bold">Total:</td>
                                            <td class="price" id="gttl"><?= format_amount($calc_row['total'])?></td>
                                        </tr>
                                    <?php endif ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if ($row->status==1): ?>
                            <div class="lblBtn">
                                <input type="checkbox" name="confirm" id="confirm">
                                <label for="confirm">By clicking Book it Now, I agree to PFSC’s <a href="<?= site_url('terms-conditions')?>">Terms of Service,</a>
                                    and
                                    <a href="<?= site_url('privacy-policy')?>">Privacy Policy</a>.
                                </label>
                            </div>
                            <div class="bTn">
                                <button type="button" id="bkNw" class="webBtn colorBtn">Book it Now <i class="spinner hidden"></i></button>
                            </div>
                            <p class="small text-center">Booking and paying on PFSC is required per PFSC's <a href="<?= site_url('terms-conditions')?>">Terms of Service</a> — never pay in cash.</p>
                            <!-- <div class="bTn">
                                <button type="submit" class="webBtn colorBtn red">Reject</button>
                                <button type="submit" class="webBtn colorBtn green">Accept</button>
                            </div> -->
                        <?php endif?>
                    </div>
                </div>
            </div>
            <div class="dataBlk blk">
                <div class="_header">
                    <h3>Pay with Credit card</h3>
                </div>
                <div id="alertMsg" class="alertMsg"></div>
                    
                <form action="" method="post" id="frmPayment">
                    <div class="row formRow">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                            <h4>Cards on File</h4>
                            <select name="card" id="card" class="txtBox selectpicker">
                                <option value="">Add New Card</option>
                                <?php foreach ($cards as $key => $card_row): ?>
                                    <option value="<?= $card_row->encoded_id ?>"<?= (empty($card_row->default_method)?'':' selected=""') ?>><em>&#9679; &#9679; &#9679; &#9679; &#9679;</em> <?= $card_row->last_digits ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="row formRow hidden" id="newCard">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                            <h4>Name on Card</h4>
                            <input type="text" name="" id="card_holder_name" class="txtBox" placeholder="Name on Card" required="">
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                            <h4>Card Number</h4>
                            <input type="text" name="cardnumber" id="cardnumber" class="txtBox" placeholder="Card Number" required="">
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3 col-xx-3 txtGrp">
                            <h4>Expiration</h4>
                            <input type="text" name="expiry" id="expiry" class="txtBox monthpicker" placeholder="MM/YYYY" required="">
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3 col-xx-3 txtGrp">
                            <h4>CVC?</h4>
                            <input type="text" name="cvc" id="cvc" class="txtBox" placeholder="CVC?" required="">
                        </div>
                    </div>
                    <hr>
                    <h4>Billing Address</h4>
                    <div class="lblBtn txtGrp">
                        <input type="checkbox" name="billing" id="billing">
                        <label for="billing">Use my primary address as the billing address.</label>
                    </div>
                </form>
                <form action="" method="post" id="frmbilling">
                    <div class="row formRow">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                            <h4>Country</h4>
                            <select name="country" id="country" class="txtBox">
                                <option value="us">United States</option>
                            </select>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-8 txtGrp">
                            <h4>Address Line 1</h4>
                            <input type="text" name="address" id="address" class="txtBox" placeholder="Address Line 1">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                            <h4>Apt, Ste, Bldg, (Optional)</h4>
                            <input type="text" name="apt" id="apt" class="txtBox" placeholder="Apt, Ste, Bldg">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                            <h4>City</h4>
                            <input type="text" name="city" id="city" class="txtBox" placeholder="City">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                            <h4>State</h4>
                            <select name="state" id="state" class="txtBox selectpicker" data-live-search="true">
                                <option value="">State</option>
                                <?= get_states_options('code')?>
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                            <h4>Zip Code</h4>
                            <input type="text" name="zip" id="zip" class="txtBox" placeholder="Zip Code">
                        </div>
                        <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                            <div class="bTn text-right"><button type="button" class="webBtn smBtn colorBtn saveCardBtn">Save Card</button></div>
                        </div> -->
                    </div>
                    <hr>
                    <?php if ($row->status==1): ?>
                    <h4>Promo Code</h4>
                        <div class="blk promoBlk">
                            <input type="text" name="promocode" id="promocode" class="txtBox" placeholder="Enter Code">
                            <button type="button" id="redeem" class="webBtn">Redeem</button>
                        </div>
                    <?php endif ?>
                    <p class="txtGrp price_bold">24/7 support when booking through PFSC.</p>
                    <ul class="checkList">
                        <li>All services booked and paid through PFSC are covered by the <a href="<?= site_url('guarantee')?>" target="_blank">PFSC Guarantee</a></li>
                        <li>Access to advice from a qualified veterinary professional through PFSC's Trust & Safety team for your pet during the service.</li>
                    </ul>
                    <?php if ($row->status==0): ?>
                        <div class="alertDiv accept">Request has been sent, Waiting for respond!</div>
                    <?php elseif ($row->status==1): ?>
                        <div class="alertDiv accept">Request has been accepted! Please confirm the booking by making payment</div>
                    <?php elseif ($row->status == 2): ?>
                        <div class="alertDiv accept">Booking has been Confirmed!</div>
                    <?php elseif ($row->status==3): ?>
                        <div class="alertDiv reject">Request has been Declined.</div>
                    <?php endif ?>
                    <?php if ($row->status == 2 && $row->canceled==1): ?>
                        <div class="alertDiv reject">Booking has been Cancelled.</div>
                    <?php endif ?>
                    <!-- <div class="bTn text-center txtGrp">
                        <button type="submit" class="webBtn colorBtn">Request to Book</button>
                    </div>
                    <p class="text-center small">By clicking "Request to Book", you are authorizing payment to your card for this stay. Final charges to your card will occur once the stay is delivered.</p> -->
                </form>
                <!-- 
                <div data-form="main">
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="javascript:void(0)" style="display: block;"><img src="https://herosolutions.com.pk/sarim/pfsc/uploads/services/f9a40a4780f5e1306c46f1c8daecee3b_1577441072_8654.svg" alt="PFSC Vacations"><span>PFSC Vacations</span></a></li>
                    </ul>
                    <div id="Drop-in-Visits" class="tab-pane<?= $services[0]->id==$service->id?' active in':'' ?>">
                        <form action="" method="post" autocomplete="off" id="frmBkng" class="frmAjax">
                            <div class="formRow row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                    <h4>How often do you need this service? (Drop-In)</h4>
                                    <div class="flexGrp">
                                        <button type="button" class="txtBox active" data-days="one-time"><i class="fi-dice"></i> One Time</button>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 active" data-days="one-time">
                                    <div class="formRow row">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                            <h4>When would you like to drop-off?</h4>
                                            <p class="txtBox">05/12/2020</p>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                            <h4>Between what time?</h4>
                                            <div class="flexGrp">
                                                <p class="txtBox">From: 01:00</p>
                                                <em>→</em>
                                                <p class="txtBox">To: 01:00</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                            <h4>When would you like to pick-up?</h4>
                                            <p class="txtBox">06/12/2020</p>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                            <h4>Between what time?</h4>
                                            <div class="flexGrp">
                                                <p class="txtBox">From: 01:00</p>
                                                <em>→</em>
                                                <p class="txtBox">To: 01:00</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                            <h4>For these days</h4>
                                            <p class="txtBox">04/24/2020, 04/25/2020, 04/26/2020</p>
                                        </div>
                                    </div>
                                    <div class="formRow row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                            <h4>Add and select preferred times for your visits</h4>
                                            <div class="visitBlk">
                                                <h5>Apr24</h5>
                                                <p class="txtBox"><strong>Visit 1:</strong> 02:00 pm</p>
                                            </div>
                                            <div class="visitBlk">
                                                <h5>Apr25</h5>
                                                <p class="txtBox"><strong>Visit 1:</strong> 02:00 pm</p>
                                            </div>
                                            <div class="visitBlk">
                                                <h5>Apr26</h5>
                                                <p class="txtBox"><strong>Visit 1:</strong> 02:00 pm</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12" data-days="repeat">
                                    <div class="formRow row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                            <h4>For which days?</h4>
                                            <p class="txtBox">Monday, Tuesday, Sunday</p>
                                            <ul class="selectLst daysLst">
                                                <li><div data-checkbox="Sunday" class="lnk">S</div></li>
                                                <li><div data-checkbox="Monday" class="lnk">M</div></li>
                                                <li><div data-checkbox="Tuesday" class="lnk">T</div></li>
                                                <li><div data-checkbox="Wednesday" class="lnk">W</div></li>
                                                <li><div data-checkbox="Thursday" class="lnk">T</div></li>
                                                <li><div data-checkbox="Friday" class="lnk">F</div></li>
                                                <li><div data-checkbox="Saturday" class="lnk">S</div></li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                            <h4>Add and select preferred times for your visits</h4>
                                            <div class="visitBlk">
                                                <h5>Monday</h5>
                                                <p class="txtBox"><strong>Visit 1:</strong> 05:00 pm</p>
                                            </div>
                                            <div class="visitBlk">
                                                <h5>Tuesday</h5>
                                                <p class="txtBox"><strong>Visit 1:</strong> 05:00 pm</p>
                                            </div>
                                            <div class="visitBlk">
                                                <h5>Sunday</h5>
                                                <p class="txtBox"><strong>Visit 1:</strong> 05:00 pm</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="petBlk">
                                <h4>My Pets</h4>
                                <div class="dropDown petDropDown">
                                    <ul class="dropCnt dropLst">
                                        <li>
                                            <a><img src="https://herosolutions.com.pk/sarim/pfsc/v/vp/0d7de1aca9299fe63f3e0041f02638a3_1586168550_9178.jpg" alt=""> <span>Chata kuta <small>(American Bully)</small></span></a>
                                        </li>
                                        <li>
                                            <a><img src="https://herosolutions.com.pk/sarim/pfsc/v/vp/05f971b5ec196b8c65b75d2ef8267331_1586168107_1920.jpg" alt=""> <span>Chotha Kuta <small>(American Bully)</small></span></a>
                                        </li>
                                        <li>
                                            <a><img src="https://herosolutions.com.pk/sarim/pfsc/v/vp/11b9842e0a271ff252c1903e7132cd68_1579085007_2678.jpg" alt=""> <span>Dusra kuta <small>(Afghan Hound)</small></span></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="txtGrp extraUp">
                                <h4 class="color">Extras and Upgrades</h4>
                                <p>Treat yourself (and your dog) by upgrading your booking</p>
                                <div class="lblBtn">
                                    <p class="txtBox">Pick-up and Drop-off: <strong class="color">$25.00</strong></p>
                                </div>
                                <div class="lblBtn">
                                    <p class="txtBox">Bathing and Grooming: <strong class="color">$15.00</strong></p>
                                </div>
                                <div class="lblBtn">
                                    <p class="txtBox">Would you like the sitter to take your pet on a Play Date? <strong class="color">$20.00</strong></p>
                                </div>
                            </div>
                            <div class="txtGrp">
                                <h4>Notes:</h4>
                                <p class="txtBox">I work from home where I live with my partner Kev and our active fur-child Dusty the Labradoodle. We love dogs and have owned our own and looked after others. When we first came to Tassie we house and pet sat for 3 months, loving every minute with Nellie the corgi x border collie cross.</p>
                            </div>
                            <div class="lblBtn txtGrp">
                                <h4>Receive Photos:</h4>
                                <p class="txtBox">I'd like to receive photos of my pets during this stay.</p>
                            </div>
                        </form>
                    </div>
                </div>
                 -->
            </div>
        </div>
    </div>
</section>
<!-- bookNow -->


</main>
<?php $this->load->view('includes/footer');?>
</body>
<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
<script type="text/javascript">
    $(function() {
        let $billing = {'address':'<?= $mem_data->mem_address1?>', 'city':'<?= $mem_data->mem_city?>', 'state':'<?= $mem_data->mem_state?>', 'zip':'<?= $mem_data->mem_zip?>'};
        $(document).on('change', '#billing', function() {
            $('#address').val('');
            $('#city').val('');
                $('#state').val('').selectpicker('refresh');
                    $('#zip').val('');
            if(this.checked){
                $('#address').val($billing.address);
                $('#city').val($billing.city);
                $('#state').selectpicker('val', $billing.state);
                $('#zip').val($billing.zip);
                $('#apt').focus();
            }
        });

        $(document).on('change', '#promocode', function(){
            $('.dscntAmnt').remove();
            $('#redeem').attr("disabled", false).removeClass('disabled').text('Redeem');
        });

        $(document).on('click', '#redeem', function(){
            let btn = $(this);
            if (btn.attr("disabled")) {
                return false;
            }
            let code = $('#promocode').val();
            if (code=='') {
                return false;
            }
            btn.attr("disabled", true);
            $.ajax({
                url: base_url+'redeem-code',
                data : {'code':code},
                dataType: 'JSON',
                method: 'POST',
                success: function (rs) {
                    if (!empty(rs.status)) {
                        let total = floatval($('#gttl').data('total'));
                        let discount = rs.code_type=='fixed' ? floatval(rs.amount) : floatval(round((total*rs.amount)/100));

                        $('#gttl').parents('tr:first').after(
                        `<tr class="dscntAmnt">
                            <td class="bold">Discount:</td>
                            <td class="price">${formatter.format(discount)}</td>
                        </tr>
                        <tr class="dscntAmnt">
                            <td class="bold">Total:</td>
                            <td class="price">${formatter.format(total-discount)}</td>
                        </tr>`
                        );
                        setTimeout(function(){
                            btn.attr("disabled", true).addClass('disabled').text('Redeemed');
                            // $('#promocode').attr("readonly", true);
                        }, 100);
                    }
                    else
                        alert('Invalid code!');
                },
                error: function (rs) {
                    console.log(rs);
                },
                complete: function (rs) {
                    btn.removeAttr("disabled");
                }
            })
        });

        $(document).on('click','div[data-popup="view-detail"] a.actn-btn',function(e){
            e.preventDefault()
            if(ajaxSearch)
                return;
            
            var btn=$(this);
            var store=btn.data('store');
            var link=btn.data('link');
            if (store=='' || link=='')
                return false;
            if (btn.data("disabled"))
                return false;
            if (link=='reject-lesson-request')
               if(!confirm('Are you sure ?'))
                return false;
            needToConfirm = true;

            btn.data("disabled", "disabled");
            btn.find("i.spinner").removeClass('hidden');
            $.ajax({
                url: base_url+'/'+link,
                data : {'store':store},
                dataType: 'JSON',
                method: 'POST',
                success: function (rs) {
                    if(rs.status===1){
                        setTimeout(function(){
                            btn.parents('div.bTn').after(rs.data);
                            btn.parents('div.bTn').remove();
                        },1000)
                    }
                    else
                        alert('Something went wrong!')
                },
                error: function(rs){
                    console.log(rs);
                },
                complete: function (rs) {
                    ajaxSearch = false;
                    needToConfirm = false;
                }
            })
        });
        
        $(document).on('change', '#card', function (e) {

            if(empty(this.value))
                $('#newCard').removeClass('hidden');
            else
                $('#newCard').addClass('hidden');
        });
        
        $(document).on('click', '#bkNw', function (e) {
            $("#alertMsg").html('');
            if(empty($('#card').val()) && $('#frmPayment').valid()){
                $('#frmPayment').submit();
            }
            else
                book_now();
        });

        $(document).on('submit', '#frmPayment', function (e) {
            e.preventDefault();

            needToConfirm = true;
            // createToken returns immediately - the supplied callback submits the form if there are no errors
            $('#bkNw').attr("disabled", true).find("i.spinner").removeClass("hidden");
            let expiry = $('#expiry').val().split('/');
            console.log(expiry, $('#expiry').val())
            Stripe.card.createToken({
                number: $('#cardnumber').val(),
                cvc: $('#cvc').val(),
                exp_month: expiry[0],
                exp_year: expiry[1],
                name: $('#card_holder_name').val()
            }, stripeResponseHandler);
            return false; // submit from callback
        });

        Stripe.setPublishableKey('<?= API_PUBLIC_KEY; ?>');
        let nonce;
        function stripeResponseHandler(status, response) {
            if (response.error) {
                needToConfirm = false;
                $('#bkNw').attr("disabled", false).find("i.spinner").addClass("hidden");

                $("#alertMsg").html('<div class="alert alert-danger alert-sm"><strong>Error:</strong> ' + response.error.message + '</div>');
                $("#alertMsg").focus();
            } else {
                nonce = response['id'];
                book_now();
            }
        }

        function book_now() {
            let form$ = $("#frmbilling");
            let sbtn = $('#bkNw');
            let frmIcon = sbtn.find("i.spinner");
            if (!form$.valid()){
                needToConfirm = false;
                frmIcon.addClass("hidden");
                sbtn.attr("disabled", false);
                return false;
            }
            needToConfirm = true;
            frmIcon.removeClass("hidden");
            sbtn.attr("disabled", true);
            let frmMsg = $('#alertMsg');
            let frmData = new FormData(form$[0]);
            frmData.append('store', '<?= $encoded_id?>');
            frmData.append('confirm', $('#confirm').is(':checked'));

            if (empty(nonce))
                frmData.append('card', $('#card').val());
            else
                frmData.append('nonce', nonce);

            $.ajax({
                url: base_url+'confirm-booking',
                data : frmData,
                dataType: 'JSON',
                method: 'POST',
                processData: false,
                contentType: false,
                success: function (rs) {
                    // $("html, body").animate({ scrollTop: 100 }, "slow");
                    $('html, body').animate({ scrollTop: frmMsg.offset().top-300}, 'slow');
                    frmMsg.html(rs.msg).slideDown(500);
                    if (rs.status == 1) {
                        setTimeout(function () {
                            frmIcon.addClass("hidden");
                            form$[0].reset();
                            window.location.href = rs.redirect_url;
                        }, 3000);
                    } else {
                        setTimeout(function () {
                            frmIcon.addClass("hidden");
                            sbtn.attr("disabled", false);
                        }, 3000);
                    }
                },
                error: function (rs) {
                    alert('Network error has occurred please try again!');
                    frmIcon.addClass("hidden");
                    sbtn.attr("disabled", false);
                },
                complete: function (rs) {
                    needToConfirm = false;
                }
            });
        }

        $('#frmPayment').validate({
            rules: {
                card_holder_name: {
                    required: true,
                },
                cardnumber: {
                    required: true,
                    maxlength: 19
                },
                expiry: {
                    required: true,
                },
                cvc: {
                    required: true,
                    maxlength: 4
                },
                country: {
                    required: true,
                },
                address: {
                    required: true,
                },
                city: {
                    required: true,
                },
                state: {
                    required: true,
                },
                zip: {
                    required: true,
                },
                confirm: "required"
            },errorPlacement: function(){
                return false;
            }
        });

        $('#frmbilling').validate({
            rules: {
                card: {
                    required: true,
                },
                country: {
                    required: true,
                },
                address: {
                    required: true,
                },
                city: {
                    required: true,
                },
                state: {
                    required: true,
                },
                zip: {
                    required: true,
                },
                confirm: "required"
            },errorPlacement: function(){
                return false;
            }
        });
    })
</script>
</html>