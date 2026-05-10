<!doctype html>
<html>
<head>
<title>Profile Settings – <?= $site_settings->site_name?></title>
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
    <?php get_header(); ?>
<main>


<section id="dash">
    <div id="profileSet">
        <div class="contain">
            <div class="head">
                <h1 class="secHeading">Profile Settings</h1>
            </div>
            <!-- <form action="" method="post">
                <div class="blk">
                    <div class="_header">
                        <h3>Contact Info</h3>
                    </div>
                    <div class="formBlk">
                        <div class="row formRow">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                <div class="verifyBlk">
                                    <input type="text" name="" id="" class="txtBox" placeholder="Email Address">
                                    <a href="javascript:void(0)" class="popBtn" data-popup="edit-email">Edit</a>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                <div class="verifyBlk">
                                    <input type="text" name="" id="" class="txtBox" placeholder="Phone Number">
                                    <a href="javascript:void(0)" class="popBtn" data-popup="edit-phone">Edit</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="popup small-popup" data-popup="edit-email">
                        <div class="tableDv">
                            <div class="tableCell">
                                <div class="contain">
                                    <div class="_inner">
                                        <div class="crosBtn"></div>
                                        <h2>Edit your email address</h2>
                                        <div class="txtGrp">
                                            <input type="text" name="" id="" class="txtBox" placeholder="Email Address">
                                        </div>
                                        <div class="bTn text-center"><button type="submit" class="webBtn colorBtn blockBtn">Save</button></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="popup small-popup" data-popup="edit-phone">
                        <div class="tableDv">
                            <div class="tableCell">
                                <div class="contain">
                                    <div class="_inner">
                                        <div class="crosBtn"></div>
                                        <h2>Edit your phone number</h2>
                                        <div class="txtGrp">
                                            <input type="text" name="" id="" class="txtBox" placeholder="Phone Number">
                                        </div>
                                        <div class="bTn text-center"><button type="button" class="webBtn colorBtn blockBtn popBtn" data-popup="verify-phone">Verify</button></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="popup small-popup" data-popup="verify-phone">
                        <div class="tableDv">
                            <div class="tableCell">
                                <div class="contain">
                                    <div class="_inner">
                                        <div class="crosBtn"></div>
                                        <h2>Please verify your phone number</h2>
                                        <div class="txtGrp">
                                            <ul class="phoneLst">
                                                <li>
                                                    <input type="text" name="" id="" class="txtBox" placeholder="">
                                                </li>
                                                <li>
                                                    <input type="text" name="" id="" class="txtBox" placeholder="">
                                                </li>
                                                <li>
                                                    <input type="text" name="" id="" class="txtBox" placeholder="">
                                                </li>
                                                <li>
                                                    <input type="text" name="" id="" class="txtBox" placeholder="">
                                                </li>
                                                <li>
                                                    <input type="text" name="" id="" class="txtBox" placeholder="">
                                                </li>
                                                <li>
                                                    <input type="text" name="" id="" class="txtBox" placeholder="">
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="bTn text-center"><button type="submit" class="webBtn colorBtn blockBtn">Verify</button></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form> -->

            <div class="blk">
                <div class="_header">
                    <h3>Phone Verification</h3>
                </div>
                <form action="<?= site_url('change-phone')?>" method="post" autocomplete="off" class="frmAjax" id="frmPhone">
                    <div class="formBlk">
                        <p><?= $site_settings->site_name?> is going to send you a 6 digits code via text to verify your phone number. If you want to change the phone number on file please make sure to save the new number before proceeding with phone verification.</p>
                        <p><strong>Note: </strong> Your profile will not be shown on search results without a verified phone number on file.</p>
                        <div class="row formRow">
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3 col-xx-3"></div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                <div class="verifyBlk">
                                    <input type="text" name="phone" id="phone" class="txtBox" value="<?= $mem_data->mem_phone ? $mem_data->mem_phone : ''?>">
                                    <?php if (!empty($mem_data->mem_phone)): ?>
                                        <?php if (empty($mem_data->mem_phone_verified)): ?>
                                            <a href="<?= site_url('phone-verification')?>" class="ntVerify">Verify Phone</a>
                                        <?php else: ?>
                                            <a href="javascript:void(0)" class="fi fi-check"></a>
                                        <?php endif ?>
                                    <?php endif ?>
                                </div>
                                <div class="invald hide" id="phnMsg"></div>
                            </div>
                        </div>
                        <div class="bTn text-center">
                            <button type="submit" class="webBtn colorBtn">Save <i class="spinner hidden"></i></button>
                        </div>
                    </div>
                    <div class="alertMsg" style="display: none;"></div>
                </form>
            </div>

            <div class="blk">
                <div class="_header">
                    <h3>Profile Info</h3>
                    <div class="lblBtn flex">
                        <label for="vacation_mode" class="semi">Vacation Mode:</label>
                        <div class="switchBtn">
                            <input type="checkbox" name="vacation_mode" id="vacation_mode" value="1" <?= empty($mem_data->mem_vacation_mode) ? '' : 'checked=""' ?>>
                        </div>
                    </div>
                    
                </div>
                <form action="" method="post" autocomplete="off" class="frmAjax" id="frmSetting">
                    <div class="formBlk">
                        <div class="flexRow flex">
                            <div class="col col1">
                                <div class="upLoadDp">
                                    <div class="proDp ico">
                                        <img src="<?= get_image_src($mem_data->mem_image, '300', true)?>" alt="" id="userImage">
                                    </div>
                                    <div class="text-center"><button type="button" class="webBtn smBtn" id="uploadDp" data-image-src="dp"><i class="fi-user-alt"></i> Change Photo</button></div>
                                    <div class="noHats text-center">(Please upload your photo, no hats and sunglasses)</div>
                                </div>
                            </div>
                            <div class="col col2">
                                <h4 class="color">Account Details</h4>
                                <div class="row formRow">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <input type="text" name="fname" id="fname" value="<?= ($mem_data->mem_fname ? $mem_data->mem_fname : '')?>" class="txtBox" placeholder="First Name" autofocus>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <input type="text" name="lname" id="lname" value="<?= ($mem_data->mem_lname ? $mem_data->mem_lname : '')?>" class="txtBox" placeholder="Last Name">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <div class="verifyBlk">
                                            <input type="text" id="email" name="email" class="txtBox" value="<?= $mem_data->mem_email?$mem_data->mem_email:''?>" placeholder="Email Address">
                                            
                                            <?php if (!empty($mem_data->mem_email)): ?>
                                            <?php if (empty($mem_data->mem_verified)): ?>
                                            <a href="<?= site_url('email-verification')?>" class="ntVerify">Verify</a>
                                            <?php else: ?>
                                            <a href="javascript:void(0)" class="fi fi-check"></a>
                                            <?php endif ?>
                                            <?php endif ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <input type="text" name="profile_heading" id="profile_heading" class="txtBox" value="<?= $mem_data->mem_profile_heading ? $mem_data->mem_profile_heading : ''?>" placeholder="Profile Header">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <div id="dob"></div>
                                        <input type="text" name="dob" id="dob" class="txtBox" data-field="date" readonly value="<?= $mem_data->mem_dob ? format_date($mem_data->mem_dob, 'm-d-Y') : ''?>" placeholder="Date of birth">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <div class="pasDv">
                                            <input type="password" name="ssn" id="ssn" class="txtBox" value="<?= $mem_data->mem_ssn ? doDecode($mem_data->mem_ssn) : ''?>" placeholder="Social Security Number">
                                            <i class="icon-eye" id="eye"></i>
                                            <span class="txt_info"><img src="<?= base_url('assets/images/icon-info.svg')?>"><em>SS must be provided to do a background check and become an approved sitter on PFSC.</em></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <div class="pasDv">
                                            <input type="password" name="dln" id="dln" class="txtBox" value="<?= $mem_data->mem_dln ? doDecode($mem_data->mem_dln) : ''?>" placeholder="Driver’s License Number">
                                            <i class="icon-eye" id="eye"></i>
                                            <span class="txt_info"><img src="<?= base_url('assets/images/icon-info.svg')?>"><em>DL must be provided to do a background check and become an approved sitter on PFSC.</em></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <input type="text" name="travel_radius" id="travel_radius" class="txtBox" value="<?= $mem_data->mem_travel_radius ? $mem_data->mem_travel_radius : ''?>" placeholder="Travel Distance(Miles)">
                                        <!-- <input type="text" name="travel_radius" id="travel_radius" class="txtBox" value="<?= $mem_data->mem_travel_radius ? $mem_data->mem_travel_radius : ''?>" placeholder="Maximum distance you willing to travel? (in miles)"> -->
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                        <input type="text" id="address1" name="address1" class="txtBox" value="<?= $mem_data->mem_address1 ? $mem_data->mem_address1 : ''?>" placeholder="Address 1">
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                        <input type="text" id="address2" name="address2" class="txtBox" value="<?= $mem_data->mem_address2 ? $mem_data->mem_address2 : ''?>" placeholder="Address 2">
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                        <input type="text" name="city" id="city" class="txtBox" value="<?= $mem_data->mem_city ? $mem_data->mem_city : ''?>" placeholder="City">
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                        <select name="state" id="state" class="txtBox selectpicker" data-live-search="true">
                                            <option value="">State</option>
                                            <?= get_states_options('code', $mem_data->mem_state)?>
                                        </select>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                        <input type="text" id="zip" name="zip" class="txtBox" value="<?= $mem_data->mem_zip ? $mem_data->mem_zip : ''?>" placeholder="Zip Code">
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                        <textarea name="profile_bio" id="profile_bio" class="txtBox" placeholder="Profile Bio"><?= $mem_data->mem_about ? $mem_data->mem_about : ''?></textarea>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12">
                                        <label for="locationTextField">Enter your full address below to see the pinpointed location on the map</label>
                                        <div class="txtGrp icoField">
                                            <input type="text" id="locationTextField" name="location" value="<?= $mem_data->mem_location ? $mem_data->mem_location : $mem_data->mem_zip?>" class="txtBox" placeholder="Location" onchange="codeAddress()" required>
                                            <button type="button" onclick="codeAddress()" class="locatBtn"><i class="fi-search"></i></button>
                                        </div>
                                        <div class="txtGrp">
                                            <small>Please drag the marker to set location!</small>
                                            <div id="map-canvas" class="googleMap"></div>
                                            <input type="hidden" name="map_lat" id="pro_lat" value="<?= $mem_data->mem_map_lat?>">
                                            <input type="hidden" name="map_lng" id="pro_lng" value="<?= $mem_data->mem_map_lng?>">
                                        </div>
                                    </div>
                                </div>
                                <input type="file" id="prof_PicUpdate" name="uploadFile" accept="image/*" class="" style="display: none;" data-file="">
                                <div class="bTn text-center">
                                    <button type="submit" class="webBtn colorBtn">Save <i class="spinner hidden"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="alertMsg" style="display: none;"></div>
                </form>
            </div>

            <div class="blk">
                <div class="_header">
                    <h3>Required Gallery Photo</h3>
                </div>
                <form action="<?= site_url('save-gallery')?>" method="post" autocomplete="off" class="frmAjax">
                    <div class="formBlk">
                        <div class="formRow row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                <h4>Upload file <a href="javascript:void(0)" class="delBtn">Delete all</a></h4>
                                <button type="button" class="txtBox uploadmlImg" data-image-src="member">Select file to upload</button>
                                <div class="uploadBar hidden"><span></span></div>
                                <div class="upLoadBlk txtBox">
                                    <div class="inside scrollbar">
                                        <ul class="imgLst flex">
                                            <?php foreach ($mem_data->images as $pic) :?>
                                                <li>
                                                    <input type="hidden" name="images[]" value="<?= $pic->image?>">
                                                    <div class="image"><img src="<?= get_image_src($pic->image,300); ?>" alt=""><div class="closeBtn"></div></div>
                                                </li>
                                            <?php endforeach ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="file" id="uploadFiles" name="" multiple="true" class="" style="display: none;" data-file="" accept="image/*">
                        <div class="bTn text-center">
                            <button type="submit" class="webBtn colorBtn">Save <i class="spinner hidden"></i></button>
                        </div>
                    </div>
                    <div class="alertMsg" style="display:none"></div>
                </form>
            </div>
        
            <div class="blk" id="calendar-settings">
                <div class="_header">
                    <h3>Availability</h3>
                </div>
                <form action="<?= site_url('save-availability')?>" method="post" autocomplete="off" class="frmAjax" id="frmAvailability">
                    <div class="formBlk">
                        <div class="row formRow">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                <ul class="dayLst flex">
                                    <?php $days = get_week_days(); ?>
                                    <?php foreach ($days as $day_key => $day): ?>
                                        <li>
                                            <div class="inner <?= (empty($sitter_timings[$day_key]->day) || $sitter_timings[$day_key]->day == $day) && empty($sitter_timings[$day_key]->available) ? 'notAvail' : ''?>">
                                                <h5><?= $day?>:</h5>
                                                <div class="flexGrp">
                                                    <select name="start_time[<?= $day_key?>]" class="txtBox selectpicker time"<?= empty($sitter_timings[$day_key]->available) ? ' disabled' : '' ?>>
                                                        <option disabled="" selected="">From</option>
                                                        <?= show_time_option('full', $sitter_timings[$day_key]->start_time)?>
                                                    </select>
                                                    <!-- <input type="text" name="start_time[<?= $day_key?>]" class="txtBox timepicker" value="<?= empty($sitter_timings[$day_key]->available)?'':get_meridian_time($sitter_timings[$day_key]->start_time) ?>" <?= empty($sitter_timings[$day_key]->available)?'disabled':'' ?>> -->
                                                    <em>to</em>
                                                    <select name="end_time[<?= $day_key?>]" class="txtBox selectpicker time"<?= empty($sitter_timings[$day_key]->available) ? ' disabled' : '' ?>>
                                                        <option disabled="" selected="">To</option>
                                                        <?= show_time_option('full', $sitter_timings[$day_key]->end_time)?>
                                                    </select>
                                                    <!-- <input type="text" name="end_time[<?= $day_key?>]" class="txtBox timepicker" value="<?= empty($sitter_timings[$day_key]->available)?'':get_meridian_time($sitter_timings[$day_key]->end_time) ?>" <?= empty($sitter_timings[$day_key]->available)?'disabled':'' ?>> -->
                                                    <div class="unavail">Unavailable</div>
                                                </div>
                                                <div class="switchBtn">
                                                    <input type="checkbox" name="days[<?= $day_key?>]" value="<?= $day?>" <?= empty($sitter_timings[$day_key]->available) ? '' : 'checked=""' ?>>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                        </div>
                        <div class="bTn text-center">
                            <button type="submit" class="webBtn colorBtn">Save <i class="spinner hidden"></i></button>
                        </div>
                    </div>
                    <div class="alertMsg" style="display: none;"></div>
                </form>
            </div>

            <!-- <div class="blk">
                <div class="_header">
                    <h3>Additional Details</h3>
                </div>
                <form action="<?= site_url('additional-info')?>" method="post" autocomplete="off" class="frmAjax" id="frmAdditionalInfo">
                    <div class="formBlk">
                        <div class="filters">
            
                            <div class="inBlk">
                                <h4>Housing conditions</h4>
                                <ul class="ctgLst">
                                    <li>
                                        <input type="checkbox" id="has_home" name="has_home" value="1"<?= empty($mem_data->mem_has_home)?'':' checked'?>>
                                        <label for="has_home">Has house (excludes apartments)</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="has_fenced_yard" name="has_fenced_yard" value="1"<?= empty($mem_data->mem_has_fenced_yard)?'':' checked'?>>
                                        <label for="has_fenced_yard">Has fenced yard</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="allow_furniture" name="allow_furniture" value="1"<?= empty($mem_data->mem_allow_furniture)?'':' checked'?>>
                                        <label for="allow_furniture">Dogs allowed on furniture</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="allow_bed" name="allow_bed" value="1"<?= empty($mem_data->mem_allow_bed)?'':' checked'?>>
                                        <label for="allow_bed">Dogs allowed on bed</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="non_smoke_house" name="non_smoke_house" value="1"<?= empty($mem_data->mem_non_smoke_house)?'':' checked'?>>
                                        <label for="non_smoke_house">Non-smoking home</label>
                                    </li>
                                </ul>
                            </div>
                            <div class="inBlk">
                                <h4>Pets in the home</h4>
                                <ul class="ctgLst">
                                    <li>
                                        <input type="checkbox" id="not_dog" name="not_dog" value="1"<?= empty($mem_data->mem_not_dog)?'':' checked'?>>
                                        <label for="not_dog">Doesn't own a dog</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="not_cat" name="not_cat" value="1"<?= empty($mem_data->mem_not_cat)?'':' checked'?>>
                                        <label for="not_cat">Doesn't own a cat</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="one_client" name="one_client" value="1"<?= empty($mem_data->mem_one_client)?'':' checked'?>>
                                        <label for="one_client">Accepts only one client at a time</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="caged_pet" name="caged_pet" value="1"<?= empty($mem_data->mem_caged_pet)?'':' checked'?>>
                                        <label for="caged_pet">Does not own caged pets</label>
                                    </li>
                                </ul>
                            </div>
                            <div class="inBlk">
                                <h4>Children in the home</h4>
                                <ul class="ctgLst">
                                    <li>
                                        <input type="radio" id="childrenno" name="children" value="No"<?= $mem_data->mem_children=='No'?' checked':''?>>
                                        <label for="childrenno">Has no children</label>
                                    </li>
                                    <li>
                                        <input type="radio" id="children05" name="children" value="0-5"<?= $mem_data->mem_children=='0-5'?' checked':''?>>
                                        <label for="children05">No children 0-5 years old</label>
                                    </li>
                                    <li>
                                        <input type="radio" id="children612" name="children" value="6-12"<?= $mem_data->mem_children=='6-12'?' checked':''?>>
                                        <label for="children612">No children 6-12 years old</label>
                                    </li>
                                </ul>
                            </div>
                            <div class="inBlk">
                                <h4>Additional services</h4>
                                <ul class="ctgLst">
                                    <li>
                                        <input type="checkbox" id="puppy_care" name="puppy_care" value="1"<?= empty($mem_data->mem_puppy_care)?'':' checked'?>>
                                        <label for="puppy_care">Puppy care</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="cat_care" name="cat_care" value="1"<?= empty($mem_data->mem_cat_care)?'':' checked'?>>
                                        <label for="cat_care">Cat care</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="play_dates" name="play_dates" value="1"<?= empty($mem_data->mem_play_dates)?'':' checked'?>>
                                        <label for="play_dates">Play Dates</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="first_aid_certified" name="first_aid_certified" value="1"<?= empty($mem_data->mem_first_aid_certified)?'':' checked'?>>
                                        <label for="first_aid_certified">Dog first-aid certified</label>
                                    </li>
                                </ul>
                            </div>
                            <div class="inBlk">
                                <h4>Sitter memberships</h4>
                                <ul class="ctgLst">
                                    <li>
                                        <input type="checkbox" id="apse_member" name="apse_member" value="1"<?= empty($mem_data->mem_apse_member)?'':' checked'?>>
                                        <label for="apse_member">APSE member</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="petsit_member" name="petsit_member" value="1"<?= empty($mem_data->mem_petsit_member)?'':' checked'?>>
                                        <label for="petsit_member">PetsitUSA member</label>
                                    </li>
                                    <li>
                                        <input type="checkbox" id="volunteer_member" name="volunteer_member" value="1"<?= empty($mem_data->mem_volunteer_member)?'':' checked'?>>
                                        <label for="volunteer_member">Volunteer / Donor</label>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="bTn text-center">
                            <button type="reset" class="webBtn">Cancel</button>
                            <button type="submit" class="webBtn colorBtn">Change <i class="spinner hidden"></i></button>
                        </div>
                    </div>
                    <div class="alertMsg" style="display:none"></div>
                </form>
            </div> -->

            <div class="blk">
                <div class="_header">
                    <h3>Change Password</h3>
                    <div class="info">
                        <i class="fi-question-circle"></i>
                        <div class="infoIn">
                            <p class="semi">Your password must contain the following:</p>
                            <ol class="_list2">
                                <li>At least 8 characters in length (a strong password has at least 14 characters)</li>
                                <li>At least 1 letter and at least 1 number or symbol</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <form action="<?= site_url('change-password')?>" method="post" autocomplete="off" class="frmAjax" id="frmChangePass">
                    <div class="formBlk">
                        <div class="row formRow">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                <input type="password" id="pswd" name="pswd" value="" class="txtBox" placeholder="Current password">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                <input type="password" id="npswd" name="npswd" value="" class="txtBox pwstrnt" placeholder="New password">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                <input type="password" id="cpswd" name="cpswd" value="" class="txtBox" placeholder="Confirm new password">
                            </div>
                        </div>
                        <div class="bTn text-center">
                            <button type="reset" class="webBtn">Cancel</button>
                            <button type="submit" class="webBtn colorBtn">Change <i class="spinner hidden"></i></button>
                        </div>
                    </div>
                    <div class="alertMsg" style="display:none"></div>
                </form>
            </div>

            <div class="blk mshipBlk">
                <div class="txt">
                    <h4 class="color">Deactivate Your Account</h4>
                    <p>Note: If you deactivate your account, your profile will not appear in search results.</p>
                </div>
                <div class="switchBtn">
                    <input type="checkbox" name="deactivate" id="deactivate"<?= !empty($mem_data->mem_deactivate)?' checked=""':''?>>
                </div>
            </div>
            
        </div>
    </div>
</section>
<!-- dash -->


<script type="text/javascript" src="<?= base_url('assets/js/ckeditor5.js?v-'.$site_settings->site_version)?>"></script>
<script type="text/javascript">
    ClassicEditor
	.create(document.querySelector('#profile_bio'), {
        toolbar: {
            items: [
                'heading',
                '|',
                'bold',
                'italic',
                'link',
                'bulletedList',
                'numberedList',
                '|',
                '|',
                'blockQuote',
                'undo',
                'redo'
            ]
        }
    })
	.then(editor => {
		console.log('Editor was initialized', editor);
	})
	.catch( err => {
		console.error(err.stack);
	});
</script>
</main>
<?php $this->load->view('includes/footer');?>
<!-- datepicker -->
<link type="text/css" rel="stylesheet" href="<?= base_url('assets/dbdatepicker/DateTimePicker.css?v-'.$site_settings->site_version)?>">
<script type="text/javascript" src="<?= base_url('assets/dbdatepicker/DateTimePicker.min.js') ?>"></script>
<script type="text/javascript">
    $(function(){

        $(document).on('change', '#vacation_mode', function() {
            let vacation_mode = this.checked;
            console.log(vacation_mode)
            $.post(base_url+'vacation-mode', {'vacationmode':vacation_mode}, function(rs){})
        });

        $(document).on('click', '#deactivate', function() {
            if (this.checked)
                return confirm('Are you sure, You want to deactivate your account?');
        });
        $(document).on('change', '#deactivate', function() {
            let deactivate = this.checked;
            $.post(base_url+'account-deactivate', {'deactivate':deactivate}, function(rs){
                if (deactivate == true)
                    location.reload();
            })
        });

        $("#dob").DateTimePicker({
            dateFormat:"MM-dd-yyyy"
        });
        $(document).on('click', '#profileSet .dayLst li .switchBtn', function(){
            if($(this).children('input[type="checkbox"]').is(':checked')){
                $(this).parents('.inner').removeClass('notAvail');
                $(this).parents('.inner').find('select').val('').attr('disabled',false).selectpicker('refresh');
                // $(this).parents('.inner').find('input[type="text"]').val('').attr('disabled',false);
            } else{
                $(this).parents('.inner').addClass('notAvail');
                $(this).parents('.inner').find('select').attr('disabled',true);
                // $(this).parents('.inner').find('input[type="text"]').attr('disabled',true);
            }
        });

        $('.phoneLst > li > input').keyup(function(){
            $(this).parent().next().children().focus();
            // console.log();
        });
        $('.imgLst').sortable();
    });
</script>
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAmqmsf3pVEVUoGAmwerePWzjUClvYUtwM&libraries=geometry,places&ext=.js"></script>
<script type="text/javascript" src="<?= base_url('assets/js/setMarker.js') ?>"></script>
</body>
</html>