<!doctype html>
<html>
<head>
<title>Profile Settings – <?=$site_settings->site_name?></title>
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
    <?php get_header() ?>
<main>


<section id="dash">
    <div id="profileSet">
        <div class="contain">
            <div class="head">
                <h1 class="secHeading">Profile Settings</h1>
            </div>
            <form action="" method="post" autocomplete="off" class="frmAjax" id="frmSetting">
                <?= showMsg()?>
                <div class="blk">
                    <div class="_header">
                        <h3>Profile Info</h3>
                    </div>
                    <div class="formBlk">
                        <div class="flexRow flex">
                            <div class="col col1">
                                <div class="upLoadDp">
                                    <div class="proDp ico">
                                        <img src="<?= get_image_src($mem_data->mem_image,'300',true)?>" alt="" id="userImage">
                                    </div>
                                    <div class="text-center"><button type="button" class="webBtn smBtn" id="uploadDp" data-image-src="dp"><i class="fi-user-alt"></i> Change Photo</button></div>
                                    <div class="noHats text-center">(Please upload your photo, no hats and sunglasses)</div>
                                </div>
                            </div>
                            <div class="col col2">
                                <h4 class="color">Account Details</h4>
                                <div class="row formRow">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <input type="text" name="fname" id="fname" value="<?= ($mem_data->mem_fname?$mem_data->mem_fname:'')?>" class="txtBox" placeholder="First Name" autofocus>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <input type="text" name="lname" id="lname" value="<?= ($mem_data->mem_lname?$mem_data->mem_lname:'')?>" class="txtBox" placeholder="Last Name">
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
                                        <input type="text" name="company" id="company" value="<?= ($mem_data->mem_company?$mem_data->mem_company:'')?>" class="txtBox shwFld" placeholder="Company (optional)">
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                        <input type="text" id="address1" name="address1" class="txtBox" value="<?= $mem_data->mem_address1 ? $mem_data->mem_address1 : ''?>" placeholder="Address 1">
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                        <input type="text" id="address2" name="address2" class="txtBox" value="<?= $mem_data->mem_address2?$mem_data->mem_address2:''?>" placeholder="Address 2">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <input type="text" name="city" id="city" class="txtBox" value="<?= $mem_data->mem_city?$mem_data->mem_city:''?>" placeholder="City">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <select name="state" id="state" class="txtBox selectpicker" data-live-search="true">
                                            <option value="">State</option>
                                            <?= get_states_options('code', $mem_data->mem_state)?>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <input type="text" id="zip" name="zip" class="txtBox" value="<?= $mem_data->mem_zip?$mem_data->mem_zip:''?>" placeholder="Zip Code">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <select name="country" id="country" class="txtBox">
                                            <option value="us">United States</option>
                                        </select>
                                    </div>
                                    <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12">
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
                                    </div> -->
                                </div>
                            </div>
                        </div>
                        <input type="file" id="prof_PicUpdate" name="uploadFile" accept="image/*" class="" style="display: none;" data-file="">
                        <div class="bTn text-center">
                            <!-- <button type="reset" class="webBtn">Cancel</button> -->
                            <button type="submit" class="webBtn colorBtn">Save <i class="spinner hidden"></i></button>
                        </div>
                    </div>
                    <div class="alertMsg" style="display: none;"></div>
                </div>
            </form>
            <div class="blk">
                <div class="_header">
                    <h3>Phone Verification</h3>
                </div>
                <form action="<?= site_url('change-phone')?>" method="post" autocomplete="off" class="frmAjax" id="frmPhone">
                    <div class="formBlk">
                        <p><?= $site_settings->site_name?> is going to send you a 6 digits code via text to verify your phone number. If you want to change the phone number on file please make sure to save the new number before proceeding with phone verification.</p>
                        <p><strong>Note: </strong> A verified phone number is required to book pet sitting services on PFSC.</p>
                        <div class="row formRow">
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3 col-xx-3"></div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                <div class="verifyBlk">
                                    <input type="text" name="phone" id="phone" class="txtBox" value="<?= $mem_data->mem_phone?$mem_data->mem_phone:''?>">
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
                    <p>Note: If you deactivate your account, you will no longer be able to book services for your pet(s).</p>
                </div>
                <div class="switchBtn">
                    <input type="checkbox" name="deactivate" id="deactivate"<?= !empty($mem_data->mem_deactivate)?' checked=""':''?>>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- dash -->


</main>
    <script type="text/javascript" src="<?= base_url('assets/js/additional-methods.js')?>"></script>
    <?php $this->load->view('includes/footer'); ?>
    <script type="text/javascript">
        $(function(){
            $(document).on('click', '#deactivate', function() {
                if (this.checked)
                    return confirm('Are you sure, You want to deactivate your account?');
            });
            
            $(document).on('change', '#deactivate', function() {
                let deactivate = this.checked;
                $.post(base_url+'account-deactivate', {'deactivate':deactivate}, function(rs){
                    if (deactivate==true)
                        location.reload();
                })
            });
        });
    </script>
    <!-- <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAmqmsf3pVEVUoGAmwerePWzjUClvYUtwM&libraries=geometry,places&ext=.js"></script> -->
<!-- <script type="text/javascript" src="<?= base_url('assets/js/setMarker.js') ?>"></script> -->
</body>
</html>