<!DOCTYPE html>
<html>
    <head>
        <title><?= $email_subject; ?></title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
    </head>
    <body>
        <table width="650" cellspacing="0" cellpadding="0" style="font-family:Arial;font-size:14px;color:#333;margin:0 auto;border:0">
            <tbody>
                <tr>
                    <td>
                        <table width="100%" cellspacing="0" cellpadding="0" style="padding:20px 0;border:0">
                            <tbody>
                                <tr>
                                    <td>
                                        <a href="<?= base_url(); ?>" target="_blank" style="display:block;width:220px;">
                                            <img src="<?= SITE_IMAGES.'/images/'.$site_settings->site_logo.'?v-'.$site_settings->site_version?>" alt="<?= $site_settings->site_name?> Logo" style="display:block;width:100%" />
                                        </a>
                                    </td>
                                    <td valign="top" style="font-size:12px;text-align:right">
                                        <strong><?= date("h:i a"); ?></strong>
                                        <br />
                                        <strong><?= date("m/d/Y"); ?><br></strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="background:#fafafa;padding:15px;border:1px solid #eee">
                        <table width="100%" cellspacing="0" cellpadding="0" style="background:#fff;padding:5px 0;border:1px solid #eee">
                            <tbody>
                                <tr>
                                    <td style="padding:10px 15px">
                                        <strong> Hi! <?= format_name($mem_data->mem_fname, $mem_data->mem_lname)?>, </strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 15px">Your booking with <?= $row->mem_name?> for <?= $row->service?> has been confirmed. Below you will find the booking details.</td>
                                </tr>
                            </tbody>
                        </table>
                        <table width="100%" cellspacing="0" cellpadding="0" style="background:#fff;padding:5px 0 0;border:1px solid #eee">
                            <tbody>
                                <tr>
                                    <td style="padding: 15px;">
                                        <strong style="display: block; font-size: 18px; margin-bottom: 10px;"><a href="<?= profile_url($row->mem_id, $row->mem_name)?>" target="_blank"><?= $row->mem_name?></a></strong>
                                        <strong style="display: block; font-size: 15px; margin-bottom: 5px;"><?= $row->service?> Details</strong>
                                        <strong style="display: block; font-size: 13px; margin-bottom: 10px;"><?= $row->price_overview?></strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table width="100%" cellspacing="0" cellpadding="0" style="padding: 0 10px 10px">
                                            <tbody>
                                                <tr>
                                                    <td style="padding: 5px;">Booking No:</td>
                                                    <td style="padding: 5px; text-align: right;"><?= num_size($row->id)?></td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 5px;"><?= ucfirst($row->price_label)?>s:</td>
                                                    <td style="padding: 5px; text-align: right;"><?= $row->num_stays?></td>
                                                </tr>
                                                <?php
                                                switch ($row->service_id) {
                                                    case 1:
                                                        echo '<tr>
                                                            <td style="padding: 5px;">Drop-Off Date:</td>
                                                            <td style="padding: 5px; text-align: right;">
                                                                <div>'.$row->start_date.'<div>'.$row->dropoff_from_time.' - '.$row->dropoff_to_time.'</div></div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="padding: 5px;">Pick-Up Date:</td>
                                                            <td style="padding: 5px; text-align: right;">
                                                                <div>'.$row->end_date.'<div>'.$row->pickup_from_time.' - '.$row->pickup_to_time.'</div></div>
                                                            </td>
                                                        </tr>';
                                                        break;
                                                    case 2:
                                                        echo '<tr>
                                                            <td style="padding: 5px;">Start Date:</td>
                                                            <td style="padding: 5px; text-align: right;">
                                                                <div>'.$row->start_date.'<div>'.$row->dropoff_from_time.' - '.$row->dropoff_to_time.'</div></div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="padding: 5px;">End Date:</td>
                                                            <td style="padding: 5px; text-align: right;">
                                                                <div>'.$row->end_date.'<div>'.$row->pickup_from_time.' - '.$row->pickup_to_time.'</div></div>
                                                            </td>
                                                        </tr>';
                                                        break;
                                                    case 3:
                                                        echo '<tr>
                                                            <td style="padding: 5px;">Dates:</td>
                                                            <td style="padding: 5px; text-align: right;">';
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
                                                        echo '</td></tr>';
                                                        break;
                                                    case 4:
                                                        echo '<tr>
                                                            <td style="padding: 5px;">Dates:</td>
                                                            <td style="padding: 5px; text-align: right;">';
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
                                                        echo '</td></tr>';
                                                        break;
                                                    case 5:
                                                        echo '<tr>
                                                            <td style="padding: 5px;">Dates:</td>
                                                            <td style="padding: 5px; text-align: right;">';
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
                                                        echo '</td></tr>';
                                                        break;
                                                }
                                                ?>
                                                <tr>
                                                    <td style="padding: 5px;">Pets:</td>
                                                    <td style="padding: 5px; text-align: right;">
                                                        <?php foreach ($row->pet_rows as $key => $pet): ?>
                                                            <?= ($key==0)?$pet->name:', '.$pet->name;?>
                                                        <?php endforeach?>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <table style="width: 100%; border-top:1px solid #eee;" cellpadding="0" cellspacing="0">
                                            <tbody>
                                                <?php $calc_row = calc_booking_total($row, 'owner');?>
                                                <?php $total_pets = $row->puppies+$row->cats+$row->dogs;?>
                                                <?php $total_stays = $row->num_stays-$row->num_holidays;?>
                                                <?php $stays_label = $total_stays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                                <?php if ($row->dogs>0 && $total_stays>0): ?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>First Dog</strong> <small>$<?= $row->rate?>/<?= ucfirst($row->price_label)?> x 1 Dog x <?= $total_stays?> <?= $stays_label?></small></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['dog_total'])?></td>
                                                    </tr>
                                                    <?php if ($row->dogs-1>0): ?>
                                                        <?php $stotal += ($row->additional_dog_rate*$total_stays*($row->dogs-1));?>
                                                        <?php $pet_label = $row->dogs-1>1?'Dogs':'Dog';?>
                                                        <tr>
                                                            <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>Additional dogs</strong> <small>$<?= $row->additional_dog_rate?>/<?= ucfirst($row->price_label)?> x <?= $row->dogs-1?> <?= $pet_label?> x <?= $total_stays?> <?= $stays_label?></small></td>
                                                            <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['additional_dog_total'])?></td>
                                                        </tr>
                                                    <?php endif ?>
                                                <?php endif ?>
                                                <?php if ($row->puppies>0): ?>
                                                        <?php $pet_label = $row->puppies>1?'Puppies':'puppy';?>
                                                        <tr>
                                                            <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>Puppies</strong> <small>$<?= $row->puppy_rate?>/<?= ucfirst($row->price_label)?> x <?= $row->puppies?> <?= $pet_label?> x <?= $total_stays?> <?= $stays_label?></small></td>
                                                            <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['puppies_total'])?></td>
                                                        </tr>
                                                <?php endif ?>

                                                <?php if ($row->extended_stays>0 && ($row->puppies+$row->dogs)>0): ?>
                                                    <?php $pet_label = ($row->puppies+$row->dogs)>1?'Dogs':'Dog';?>
                                                    <?php $stays_label = $row->extended_stays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>Extended stay rate</strong> <small>$<?= $row->extended_stay_rate?>/<?= ucfirst($row->price_label)?> x <?= ($row->puppies+$row->dogs)?> <?= $pet_label?> x <?= $row->extended_stays?> <?= $stays_label?></small></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['extended_dog_total'])?></td>
                                                    </tr>
                                                <?php endif ?>

                                                <?php if ($row->cats>0 && $total_stays>0): ?>
                                                    <?php $stays_label = $total_stays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>First Cat</strong> <small>$<?= $row->cat_care_rate?>/<?= ucfirst($row->price_label)?> x 1 Cat x <?= $total_stays?> <?= $stays_label?></small></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['cat_total'])?></td>
                                                    </tr>
                                                    <?php if ($row->cats-1>0): ?>
                                                        <?php $pet_label = $row->cats-1>1?'Cats':'Cat';?>
                                                        <tr>
                                                            <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>Additional cats</strong> <small>$<?= $row->additional_cat_rate?>/<?= ucfirst($row->price_label)?> x <?= $row->cats-1?> <?= $pet_label?> x <?= $row->num_holidays?> <?= $stays_label?></small></td>
                                                            <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['additional_cat_total'])?></td>
                                                        </tr>
                                                    <?php endif ?>
                                                <?php endif ?>
                                                <?php if ($row->extended_stays>0 && $row->cats>0): ?>
                                                    <?php $pet_label = $row->cats>1?'Cats':'Cat';?>
                                                    <?php $stays_label = $row->extended_stays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>Extended stay rate</strong> <small>$<?= $row->extended_stay_rate?>/<?= ucfirst($row->price_label)?> x <?= $row->cats?> <?= $pet_label?> x <?= $row->extended_stays?> <?= $stays_label?></small></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['extended_cat_total'])?></td>
                                                    </tr>
                                                <?php endif ?>
                                                <?php if ($row->holiday_rate>0 && $row->num_holidays>0): ?>
                                                    <?php $pet_label = $total_pets>1?'Pets':'Pet';?>
                                                    <?php $stays_label = $row->num_holidays>1?ucfirst($row->price_label).'s':ucfirst($row->price_label);?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>Holidays stay rate</strong> <small>$<?= $row->holiday_rate?>/<?= ucfirst($row->price_label)?> x <?= $total_pets?> <?= $pet_label?> x <?= $row->num_holidays?> <?= $stays_label?></small></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['holiday_total'])?></td>
                                                    </tr>
                                                <?php endif ?>

                                                <?php if ($row->pickup_extra>0): ?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>Pick-Up and Drop-Off:</strong></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['pickup_extra'])?></td>
                                                    </tr>
                                                <?php endif ?>
                                                <?php if ($row->sixty_minuts_extra>0): ?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>60 Minute rate:</strong></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['sixty_minuts_extra'])?></td>
                                                    </tr>
                                                <?php endif ?>
                                                <?php if ($row->bathing_extra>0): ?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>Bathing and Grooming:</strong></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['bathing_extra'])?></td>
                                                    </tr>
                                                <?php endif ?>
                                                <?php if ($row->play_dates_exta>0): ?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>Play Dates</strong></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['play_dates_exta'])?></td>
                                                    </tr>
                                                <?php endif ?>

                                                <tr>
                                                    <td style="padding: 7px 15px; border-top: 1px solid #eee; border-right: 1px solid #eee;"><strong>PFSC Service Fee</strong></td>
                                                    <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['pfsc_fee'])?></td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 7px 15px; border-top: 1px solid #eee">Subtotal:</td>
                                                    <td style="padding: 7px 15px; border-top: 1px solid #eee" data-total="<?= $calc_row['stotal']?>"><?= format_amount($calc_row['stotal'])?></td>
                                                </tr>
                                                <?php if ($row->discount_amount>0 && !empty($row->discount_code)): ?>
                                                    <?php $stotal -= $row->discount_amount;?>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee">Discount <strong>(<?= $row->discount_code?>)</strong></td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($row->discount_amount)?></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee">Total:</td>
                                                        <td style="padding: 7px 15px; border-top: 1px solid #eee"><?= format_amount($calc_row['total'])?></td>
                                                    </tr>
                                                <?php endif ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="background:#27aae1;color:#fff;padding:15px;font-size:12px;line-height:1.6">
                        <p>Remember, all services booked through PFSC are covered by PFSC's Terms of Service and include the PFSC Guarantee , 24/7 support, and a reservation protection. If you need help or want to make changes to your booking, contact our Support team.</p>
                    </td>
                </tr>
                <!-- <tr>
                    <td style="background:#ea1f66;color:#fff;padding:15px;font-size:12px;line-height:1.6;text-align:center">
                        Don't want to be emailed?
                        <br />
                        Change your <a href="<?= site_url('notification-settings') ?>" style="color:#fff">notification preferences</a>.
                    </td>
                </tr> -->
                <tr>
                    <td style="background:#2f2f2f;color:#fff;font-size:12px;padding:15px;text-align:center">
                        Copyright ©
                        <?= $site_settings->site_copyright?>
                        <a href="<?=site_url()?>" style="color: #2cb1ff; text-decoration: none;"> <?= $site_settings->site_name?></a>.
                        <br>
                        <?php if($site_settings->site_facebook != ''):?>
                            <a href="<?= $site_settings->site_facebook ?>" style="display:inline-block;margin-top:5px">
                                <img src="<?= base_url('assets/images/social-facebook.png')?>" style="width: 26px; height: 26px" alt="">
                            </a>
                        <?php endif?>
                        <?php if($site_settings->site_twitter != ''):?>
                            <a href="<?= $site_settings->site_twitter ?>" style="display:inline-block;margin-top:5px">
                                <img src="<?= base_url('assets/images/social-twitter.png')?>" style="width: 26px; height: 26px" alt="">
                            </a>
                        <?php endif?>
                        <?php if($site_settings->site_instagram != ''):?>
                            <a href="<?= $site_settings->site_instagram ?>" style="display:inline-block;margin-top:5px">
                                <img src="<?= base_url('assets/images/social-instagram.png')?>" style="width: 26px; height: 26px" alt="">
                            </a>
                        <?php endif?>
                        <?php if($site_settings->site_youtube != ''):?>
                            <a href="<?= $site_settings->site_youtube ?>" style="display:inline-block;margin-top:5px">
                                <img src="<?= base_url('assets/images/social-youtube.png')?>" style="width: 26px; height: 26px" alt="">
                            </a>
                        <?php endif?>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>