<?php if ($this->uri->segment(3) == 'manage'): ?>
    <?= showMsg(); ?>
    <?= getBredcrum(ADMIN, array('#' => 'Add/Update Sitter')); ?>
    <div class="row margin-bottom-10">
        <div class="col-md-6">
            <h2 class="no-margin"><i class="entypo-users"></i> Add/Update <strong>Sitter</strong></h2>
        </div>
        <div class="col-md-6 text-right">
            <button type="button" onclick="window.history.back()" class="btn btn-lg btn-default"><i class="fa fa-arrow-left"></i> Back</button>
        </div>
    </div>
    <div>
        <hr>
        <div class="row col-md-12">
            <form action=""  role="form" class="form-horizontal" method="post" enctype="multipart/form-data">

                <div class="col-md-6">
                    <h3><i class="fa fa-bars"></i> Profile Detail</h3>
                    <hr class="hr-short">

                    <?php if (isset($row->mem_fname)):?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-condensed">
                                <tbody>
                                    <tr>
                                        <th>Member Since:</th>
                                        <td><?= format_date($row->mem_date); ?></td>
                                        <th>Last Login:</th>
                                        <td><?= format_date($row->mem_last_login, 'M d Y h:i:s A'); ?></td>
                                    </tr>
                                    <?php if ($memberships): ?>
                                        <?php foreach ($memberships as $key => $memship): ?>
                                            <tr>
                                                <th>Package Type</th>
                                                <td colspan="3"><?= ucfirst($memship->type) ?></td>
                                            </tr>
                                            <tr>
                                                <th>Package</th>
                                                <td><?= $memship->title ?></td>
                                                <th>Package Status:</th>
                                                <td><?= get_pkg_status($memship->mem_pkg_status); ?></td>
                                            </tr>
                                            <?php if (empty($memship->one_time)): ?>
                                                <tr>
                                                    <th>Auto Membership:</th>
                                                    <td><?= get_membership_status($memship->mem_membership_auto) ?></td>
                                                    <th>Validity:</th>
                                                    <td><?= format_date($memship->mem_pkg_expiry_date) ?></td>
                                                </tr>
                                            <?php endif ?>
                                        <?php endforeach ?>
                                    <?php endif ?>
                                    <?php if ($pkg_row): ?>
                                        <tr>
                                            <th>Package</th>
                                            <td><?= $pkg_row->title ?></td>
                                            <th>Package Status:</th>
                                            <td><?= get_pkg_status($pkg_row->mem_pkg_status); ?></td>
                                        </tr>
                                        <?php if (empty($pkg_row->one_time)): ?>
                                            <tr>
                                                <th>Auto Membership:</th>
                                                <td><?= get_membership_status($pkg_row->mem_membership_auto) ?></td>
                                                <th>Validity:</th>
                                                <td><?= format_date($pkg_row->mem_pkg_expiry_date) ?></td>
                                            </tr>
                                        <?php endif ?>
                                    <?php endif ?>
                                </tbody>
                            </table>
                        </div>
                        <!--
                            <div style="font-size: 13px"><b>Member Since:</b> <small> <?= format_date($row->mem_date); ?></small></div>
                            <div style="font-size: 13px"><b>Last Login:</b> <small> <?= format_date($row->mem_last_login,'M d Y h:i:s A'); ?></small></div>
                        -->
                    <?php endif?>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_fname"> First Name <span class="symbol required">*</span></label>
                            <input type="text" name="mem_fname" id="mem_fname" value="<?php if (isset($row->mem_fname)) echo $row->mem_fname; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_lname"> Last Name <span class="symbol required">*</span></label>
                            <input type="text" name="mem_lname" id="mem_lname" value="<?php if (isset($row->mem_lname)) echo $row->mem_lname; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_phone"> Phone Number <span class="symbol required">*</span></label>
                            <input type="text" name="mem_phone" id="mem_phone" value="<?php if (isset($row->mem_phone)) echo $row->mem_phone; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_profile_heading"> Profile Nickname</label>
                            <input type="text" name="mem_profile_heading" id="mem_profile_heading" value="<?php if (isset($row->mem_profile_heading)) echo $row->mem_profile_heading; ?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_dob"> Date Of Birth</label>
                            <input type="text" name="mem_dob" id="mem_dob" value="<?php if (isset($row->mem_dob)) echo format_date($row->mem_dob,'m/d/Y'); ?>" class="form-control datepicker">
                        </div>
                    </div>
                    <?php
                        $ssn = isset($row->mem_ssn) ? doDecode($row->mem_ssn) : '';
                        $dln = isset($row->mem_dln) ? doDecode($row->mem_dln) : '';
                        $type = 'text';
                        if ($this->session->loged_in['admin_type'] != 'admin') {
                            $ssn = substr($ssn, -4);
                            $dln = $row->mem_dln;
                            $type = 'password';

                        }
                    ?>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_ssn"> SSN</label>
                            <input type="text" name="mem_ssn" id="mem_ssn" value="<?= $ssn ?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_dln"> Driver’s License Number</label>
                            <input type="<?= $type?>" name="mem_dln" id="mem_dln" value="<?= $dln ?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_travel_radius"> Travel Radius (distance willing to travel) <span class="symbol required">*</span></label>
                            <input type="text" name="mem_travel_radius" id="mem_travel_radius" value="<?php if (isset($row->mem_travel_radius)) echo $row->mem_travel_radius; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_address1"> Address 1</label>
                            <input type="text" name="mem_address1" value="<?php if (isset($row->mem_address1)) echo $row->mem_address1; ?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_address2"> Address 2</label>
                            <input type="text" name="mem_address2" value="<?php if (isset($row->mem_address2)) echo $row->mem_address2; ?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label"> City</label>
                            <input type="text" name="mem_city" value="<?php if (isset($row->mem_city)) echo $row->mem_city; ?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label"> State</label>
                            <select id="mem_state" name="mem_state" class="form-control">
                                <option value="">Please select State</option>
                                <?= get_states_options('code', $row->mem_state);?>
                                
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label"> Zip Code</label>
                            <input type="text" name="mem_zip" value="<?php if (isset($row->mem_zip)) echo $row->mem_zip; ?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label"> Hear About us?</label>
                            <input type="text" name="mem_hear_about" value="<?php if (isset($row->mem_hear_about)) echo $row->mem_hear_about; ?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_about">Profile Bio </label>
                            <textarea name="mem_about" id="mem_about" rows="4" class="form-control ckeditor"><?= $row->mem_about; ?></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_sitter_reason">Why are you becoming a PFSC sitter? </label>
                            <select name="mem_sitter_reason" id="mem_sitter_reason" class="form-control">
                                <option value="">Select an answer</option>
                                <?php foreach ($why_questions as $key => $why): ?>

                                    <option value="<?= $why->question?>"<?= $why->question==$row->mem_sitter_reason?' selected':''?>><?= $why->question?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_monthly_income">Expected average income each month?</label>
                            <select name="mem_monthly_income" id="mem_monthly_income" class="form-control">
                                <option value="">Select an answer</option>
                                <?php foreach ($income_questions as $key => $income): ?>

                                    <option value="<?= $income->question?>"<?= $income->question==$row->mem_monthly_income?' selected':''?>><?= $income->question?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_contact_name"> Emergency Contact Name</label>
                            <input type="text" name="mem_contact_name" id="mem_contact_name" value="<?php if (isset($row->mem_contact_name)) echo $row->mem_contact_name; ?>" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_contact_phone"> Emergency Contact Phone</label>
                            <input type="text" name="mem_contact_phone" id="mem_contact_phone" value="<?php if (isset($row->mem_contact_phone)) echo $row->mem_contact_phone; ?>" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class = "col-md-6">
                            <label class="control-label"> Profile Image <span class="symbol required">*</span></label><br>
                            <img src = "<?= get_image_src($row->mem_image,150,true); ?>" height = "80"><br>
                            <input type = "file" name = "mem_image" id = "mem_image" class = "form-control file2 inline btn btn-primary" data-label = "<i class='fa fa-upload'></i> Browse" />
                            <div><br />
                                <small style = "color:#F00;">* Best resolution is <strong>600 x 600</strong>.</small><br />
                                <small style = " color:#F00;">* Allowed formats are <strong>JPG | JPEG | PNG</strong>.</small><br>
                                <small style = "color:#F00;">* Image size maximum <strong>2MB</strong> allowed.</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-4">
                            <label class="control-label"> Email Verified</label>
                            <select name="mem_verified" id="mem_verified" class="form-control">
                                <option value="0" <?php
                                if (isset($row->mem_verified) && '0' == $row->mem_verified) {
                                    echo 'selected';
                                }
                                ?>>No</option>
                                <option value="1" <?php
                                if (isset($row->mem_verified) && '1' == $row->mem_verified) {
                                    echo 'selected';
                                }
                                ?>>Yes</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label"> Phone Verified</label>
                            <select name="mem_phone_verified" id="mem_phone_verified" class="form-control">
                                <option value="0" <?php
                                if (isset($row->mem_phone_verified) && '0' == $row->mem_phone_verified) {
                                    echo 'selected';
                                }
                                ?>>No</option>
                                <option value="1" <?php
                                if (isset($row->mem_phone_verified) && '1' == $row->mem_phone_verified) {
                                    echo 'selected';
                                }
                                ?>>Yes</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label"> Account Status</label>
                            <select name="mem_status" id="mem_status" class="form-control">
                                <option value="0" <?php
                                if (isset($row->mem_status) && '0' == $row->mem_status) {
                                    echo 'selected';
                                }
                                ?>>InActive</option>
                                <option value="1" <?php
                                if (isset($row->mem_status) && '1' == $row->mem_status) {
                                    echo 'selected';
                                }
                                ?>>Active</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="col-md-4">
                            <label class="control-label" for="mem_bg_check"> Background Check</label>
                            <select name="mem_bg_check" id="mem_bg_check" class="form-control">
                                <option value="0" <?php
                                if (isset($row->mem_bg_check) && '0' == $row->mem_bg_check) {
                                    echo 'selected';
                                }
                                ?>>No</option>
                                <option value="1" <?php
                                if (isset($row->mem_bg_check) && '1' == $row->mem_bg_check) {
                                    echo 'selected';
                                }
                                ?>>Yes</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label" for="mem_inspected"> Home Inspected</label>
                            <select name="mem_inspected" id="mem_inspected" class="form-control">
                                <option value="0" <?php
                                if (isset($row->mem_inspected) && '0' == $row->mem_inspected) {
                                    echo 'selected';
                                }
                                ?>>No</option>
                                <option value="1" <?php
                                if (isset($row->mem_inspected) && '1' == $row->mem_inspected) {
                                    echo 'selected';
                                }
                                ?>>Yes</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="control-label" for="mem_featured"> Featured Sitter</label>
                            <select name="mem_featured" id="mem_featured" class="form-control">
                                <option value="0" <?php
                                if (isset($row->mem_featured) && '0' == $row->mem_featured) {
                                    echo 'selected';
                                }
                                ?>>No</option>
                                <option value="1" <?php
                                if (isset($row->mem_featured) && '1' == $row->mem_featured) {
                                    echo 'selected';
                                }
                                ?>>Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="inspctnPrv<?= (isset($row->mem_inspected) && '1' == $row->mem_inspected)?'':' hidden'?>">
                        <div class="form-group">
                            <div class="col-md-12">
                                <h3><i class="fa fa-bars"></i> Inspection Video</h3>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!-- <label for="field">Upload Video</label> -->
                                        <input type="file" name="mem_video" id="mem_video" accept="video/mp4" class="form-control file2 inline btn btn-primary" data-label="<i class='fa fa-upload'></i> Browse Inspection Video" />
                                    </div>
                                </div>
                                <div class="col-md-6 vdBlk">
                                    <?php if (!empty($row->mem_video)): ?>
                                        <video controls="" width="100%">
                                            <source src="<?= SITE_VPATH.'attachments/'.$row->mem_video?>" type="video/mp4" />
                                        </video>
                                        <button type="button" id="delteVideo" class="btn btn-danger btn-sm" data-image="<?= $img->image; ?>"><i class="fa fa-times"></i> Delete</button>
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-12">
                                <h3><i class="fa fa-bars"></i> Inspection Images</h3>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <!--<label for="field">Upload Images</label>-->
                                        <input type="file" name="upload_files[]" id="uplocamp_file" multiple class="form-control file2 inline btn btn-primary" accept="image/*" data-label="<i class='fa fa-upload'></i> Browse Inspection Images" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <?php
                                    if (count($row->images) > 0) :
                                        foreach ($row->images as $img) :
                                            ?>
                                            <div class="col-md-3 text-center margin-bottom-10 img-blk">
                                                <img src="<?= get_image_src($img->image, '150')?>" style="height:50px; margin-bottom: 10px;"><br>
                                                <button type="button" class="deletePic btn btn-danger btn-sm" data-image="<?= $img->image; ?>"><i class="fa fa-times"></i> Delete</button>
                                            </div>
                                            <?php
                                        endforeach;
                                    endif;
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h3><i class="fa fa-bars"></i> Hosting Preferences (PFSC Vacations, PFSC Day Care)</h3>
                        <hr class="hr-short">
                        <div class="srvcsBlk">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <ul class="qsnLst">
                                        <li>
                                            <h5>Dogs size?</h5>
                                            <?php $host_dog_size = @explode(',', $row->mem_host_dog_size)?>
                                            <div class="selectLst">
                                                <label for="host_dog_size_small" class="control-label">
                                                    <input type="checkbox" value="small" id="host_dog_size_small"<?= in_array('small', $host_dog_size)?' checked="true"':''?><?= $disabled?>>Small <small>0-15lbs</small>
                                                </label>
                                                <label for="host_dog_size_medium" class="control-label">
                                                    <input type="checkbox" value="medium" id="host_dog_size_medium"<?= in_array('medium', $host_dog_size)?' checked="true"':''?><?= $disabled?>>Medium <small>16-40lbs</small>
                                                </label>
                                                <label for="host_dog_size_large" class="control-label">
                                                    <input type="checkbox" value="large" id="host_dog_size_large"<?= in_array('large', $host_dog_size)?' checked="true"':''?><?= $disabled?>>Large <small>41-100lbs</small>
                                                </label>
                                                <label for="host_dog_size_giant" class="control-label">
                                                    <input type="checkbox" value="giant" id="host_dog_size_giant"<?= in_array('giant', $host_dog_size)?' checked="true"':''?><?= $disabled?>>Giant <small>101+lbs</small>
                                                </label>
                                                <input type="hidden" name="mem_host_dog_size" id="mem_host_dog_size" value="<?= $row->mem_host_dog_size?>">
                                            </div>
                                        </li>
                                        <li>
                                            <h5>Do you want to host cats?</h5>
                                            <label for="host_cat_yes" class="control-label">
                                                <input type="radio" name="mem_host_cat" value="1" id="host_cat_yes"<?= !empty($row->mem_host_cat)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="host_cat_no" class="control-label">
                                                <input type="radio" name="mem_host_cat" value="0" id="host_cat_no"<?= $row->mem_host_cat==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Do you want to host puppies under 1 year old?</h5>
                                            <label for="host_puppy_under_one_yes" class="control-label">
                                                <input type="radio" name="mem_host_puppy_under_one" value="1" id="host_puppy_under_one_yes"<?= !empty($row->mem_host_puppy_under_one)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="host_puppy_under_one_no" class="control-label">
                                                <input type="radio" name="mem_host_puppy_under_one" value="0" id="host_puppy_under_one_no"<?= $row->mem_host_puppy_under_one==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Do you plan to host dogs from different families at the same time?</h5>
                                            <label for="different_families_dog_yes" class="control-label">
                                                <input type="radio" name="mem_different_families_dog" value="1" id="different_families_dog_yes"<?= !empty($row->mem_different_families_dog)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="different_families_dog_no" class="control-label">
                                                <input type="radio" name="mem_different_families_dog" value="0" id="different_families_dog_no"<?= $row->mem_different_families_dog==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h3><i class="fa fa-bars"></i> Travelling Preferences (House sitting, Drop in visits / Dog Walking, PFSC Play Dates)</h3>
                        <hr class="hr-short">
                        <div class="srvcsBlk">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <ul class="qsnLst">
                                        <li>
                                            <h5>Dogs size?</h5>
                                            <?php $accept_dog_size = @explode(',', $row->mem_accept_dog_size)?>
                                            <div class="selectLst">
                                                <label for="accept_dog_size_small" class="control-label">
                                                    <input type="checkbox" value="small" id="accept_dog_size_small"<?= in_array('small', $accept_dog_size)?' checked="true"':''?><?= $disabled?>>Small <small>0-15lbs</small>
                                                </label>
                                                <label for="accept_dog_size_medium" class="control-label">
                                                    <input type="checkbox" value="medium" id="accept_dog_size_medium"<?= in_array('medium', $accept_dog_size)?' checked="true"':''?><?= $disabled?>>Medium <small>16-40lbs</small>
                                                </label>
                                                <label for="accept_dog_size_large" class="control-label">
                                                    <input type="checkbox" value="large" id="accept_dog_size_large"<?= in_array('large', $accept_dog_size)?' checked="true"':''?><?= $disabled?>>Large <small>41-100lbs</small>
                                                </label>
                                                <label for="accept_dog_size_giant" class="control-label">
                                                    <input type="checkbox" value="giant" id="accept_dog_size_giant"<?= in_array('giant', $accept_dog_size)?' checked="true"':''?><?= $disabled?>>Giant <small>101+lbs</small>
                                                </label>
                                                <input type="hidden" name="mem_accept_dog_size" id="mem_accept_dog_size" value="<?= $row->mem_accept_dog_size?>">
                                            </div>
                                        </li>
                                        <li>
                                            <h5>Do you accept cats?</h5>
                                            <label for="accept_cat_yes" class="control-label">
                                                <input type="radio" name="mem_accept_cat" value="1" id="accept_cat_yes"<?= !empty($row->mem_accept_cat)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="accept_cat_no" class="control-label">
                                                <input type="radio" name="mem_accept_cat" value="0" id="accept_cat_no"<?= $row->mem_accept_cat==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Do you accept puppies under 1 year old?</h5>
                                            <label for="accept_puppy_under_one_yes" class="control-label">
                                                <input type="radio" name="mem_accept_puppy_under_one" value="1" id="accept_puppy_under_one_yes"<?= !empty($row->mem_accept_puppy_under_one)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="accept_puppy_under_one_no" class="control-label">
                                                <input type="radio" name="mem_accept_puppy_under_one" value="0" id="accept_puppy_under_one_no"<?= $row->mem_accept_puppy_under_one==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h3><i class="fa fa-bars"></i> Tell us about your home</h3>
                        <hr class="hr-short">
                        <div class="srvcsBlk">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <ul class="qsnLst">
                                        <li>
                                            <h5>Have a house?</h5>
                                            <label for="home_type_House" class="control-label">
                                                <input type="radio" name="mem_home_type" value="House" id="home_type_House"<?= $row->mem_home_type=='House'?' checked="true"':''?><?= $disabled?>> House
                                            </label>
                                            <label for="home_type_Apartment" class="control-label">
                                                <input type="radio" name="mem_home_type" value="Apartment" id="home_type_Apartment"<?= $row->mem_home_type=='Apartment'?' checked="true"':''?><?= $disabled?>> Apartment
                                            </label>
                                            <label for="home_type_Farm" class="control-label">
                                                <input type="radio" name="mem_home_type" value="Farm" id="home_type_Farm"<?= $row->mem_home_type=='Farm'?' checked="true"':''?><?= $disabled?>> Farm
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Have a yard?</h5>
                                            <label for="have_yard_Fenced" class="control-label">
                                                <input type="radio" name="mem_have_yard" value="Fenced" id="have_yard_Fenced"<?= $row->mem_have_yard=='Fenced'?' checked="true"':''?><?= $disabled?>> Fenced
                                            </label>
                                            <label for="have_yard_Unfenced" class="control-label">
                                                <input type="radio" name="mem_have_yard" value="Unfenced" id="have_yard_Unfenced"<?= $row->mem_have_yard=='Unfenced'?' checked="true"':''?><?= $disabled?>> Unfenced
                                            </label>
                                            <label for="have_yard_no" class="control-label">
                                                <input type="radio" name="mem_have_yard" value="No" id="have_yard_no"<?= $row->mem_have_yard=='No'?' checked="true"':''?><?= $disabled?>> Don't have
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Does anyone smoke?</h5>
                                            <label for="non_smoke_house_yes" class="control-label">
                                                <input type="radio" name="mem_non_smoke_house" value="1" id="non_smoke_house_yes"<?= !empty($row->mem_non_smoke_house)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="non_smoke_house_no" class="control-label">
                                                <input type="radio" name="mem_non_smoke_house" value="0" id="non_smoke_house_no"<?= $row->mem_non_smoke_house==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Children in home?</h5>
                                            <label for="children_0-5" class="control-label">
                                                <input type="radio" name="mem_children" value="0-5" id="children_0-5"<?= $row->mem_children=='0-5'?' checked="true"':''?><?= $disabled?>> 0-5 age
                                            </label>
                                            <label for="children_6-12" class="control-label">
                                                <input type="radio" name="mem_children" value="6-12" id="children_6-12"<?= $row->mem_children=='6-12'?' checked="true"':''?><?= $disabled?>> 6-12 age
                                            </label>
                                            <label for="children_no" class="control-label">
                                                <input type="radio" name="mem_children" value="No" id="children_no"<?= $row->mem_children=='No'?' checked="true"':''?><?= $disabled?>> No child
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h3><i class="fa fa-bars"></i> Tell us about your pets</h3>
                        <hr class="hr-short">
                        <div class="srvcsBlk">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <ul class="qsnLst">
                                        <li>
                                            <h5>Do you own a Dog?</h5>
                                            <label for="own_dog_yes" class="control-label">
                                                <input type="radio" name="mem_own_dog" value="1" id="own_dog_yes"<?= !empty($row->mem_own_dog)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="own_dog_no" class="control-label">
                                                <input type="radio" name="mem_own_dog" value="0" id="own_dog_no"<?= $row->mem_own_dog==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Do you own a Cat?</h5>
                                            <label for="own_cat_yes" class="control-label">
                                                <input type="radio" name="mem_own_cat" value="1" id="own_cat_yes"<?= !empty($row->mem_own_cat)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="own_cat_no" class="control-label">
                                                <input type="radio" name="mem_own_cat" value="0" id="own_cat_no"<?= $row->mem_own_cat==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Caged pets?</h5>
                                            <label for="caged_pet_yes" class="control-label">
                                                <input type="radio" name="mem_caged_pet" value="1" id="caged_pet_yes"<?= !empty($row->mem_caged_pet)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="caged_pet_no" class="control-label">
                                                <input type="radio" name="mem_caged_pet" value="0" id="caged_pet_no"<?= $row->mem_caged_pet==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h3><i class="fa fa-bars"></i> What's your dog-sitting style?</h3>
                        <hr class="hr-short">
                        <div class="srvcsBlk">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <ul class="qsnLst">
                                        <li>
                                            <h5>Allowed on furniture?</h5>
                                            <label for="allow_furniture_yes" class="control-label">
                                                <input type="radio" name="mem_allow_furniture" value="1" id="allow_furniture_yes"<?= !empty($row->mem_allow_furniture)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="allow_furniture_no" class="control-label">
                                                <input type="radio" name="mem_allow_furniture" value="0" id="allow_furniture_no"<?= $row->mem_allow_furniture==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Allowed on bed?</h5>
                                            <label for="allow_bed_yes" class="control-label">
                                                <input type="radio" name="mem_allow_bed" value="1" id="allow_bed_yes"<?= !empty($row->mem_allow_bed)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="allow_bed_no" class="control-label">
                                                <input type="radio" name="mem_allow_bed" value="0" id="allow_bed_no"<?= $row->mem_allow_bed==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <h3><i class="fa fa-bars"></i> Additional Details</h3>
                        <hr class="hr-short">
                        <div class="srvcsBlk">
                            
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label class="control-label" for="mem_stay_activities">What sort of activities will a dog enjoy on a stay with you? </label>
                                    <textarea name="mem_stay_activities" id="mem_stay_activities" rows="4" class="form-control"><?= $row->mem_stay_activities; ?></textarea>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label class="control-label" for="mem_breed_prefrences">What would you like to know about a dog before sitting him or her? Do you have any breed preferences?</label>
                                    <textarea name="mem_breed_prefrences" id="mem_breed_prefrences" rows="4" class="form-control"><?= $row->mem_breed_prefrences; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <ul class="qsnLst">
                                        <li>
                                            <h5>Do you know dog first aid and/or CPR?</h5>
                                            <label for="dog_first_aid_yes" class="control-label">
                                                <input type="radio" name="mem_dog_first_aid" value="1" id="dog_first_aid_yes"<?= !empty($row->mem_dog_first_aid)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="dog_first_aid_no" class="control-label">
                                                <input type="radio" name="mem_dog_first_aid" value="0" id="dog_first_aid_no"<?= $row->mem_dog_first_aid==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Can you administer oral medication to dogs?</h5>
                                            <label for="oral_medication_yes" class="control-label">
                                                <input type="radio" name="mem_oral_medication" value="1" id="oral_medication_yes"<?= !empty($row->mem_oral_medication)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="oral_medication_no" class="control-label">
                                                <input type="radio" name="mem_oral_medication" value="0" id="oral_medication_no"<?= $row->mem_oral_medication==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Can you administer injected medication to dogs?</h5>
                                            <label for="injected_medication_yes" class="control-label">
                                                <input type="radio" name="mem_injected_medication" value="1" id="injected_medication_yes"<?= !empty($row->mem_injected_medication)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="injected_medication_no" class="control-label">
                                                <input type="radio" name="mem_injected_medication" value="0" id="injected_medication_no"<?= $row->mem_injected_medication==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Do you have experience taking care of senior dogs?</h5>
                                            <label for="senior_dog_care_yes" class="control-label">
                                                <input type="radio" name="mem_senior_dog_care" value="1" id="senior_dog_care_yes"<?= !empty($row->mem_senior_dog_care)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="senior_dog_care_no" class="control-label">
                                                <input type="radio" name="mem_senior_dog_care" value="0" id="senior_dog_care_no"<?= $row->mem_senior_dog_care==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Do you have experience taking care of special needs dogs?</h5>
                                            <label for="special_need_dog_yes" class="control-label">
                                                <input type="radio" name="mem_special_need_dog" value="1" id="special_need_dog_yes"<?= !empty($row->mem_special_need_dog)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="special_need_dog_no" class="control-label">
                                                <input type="radio" name="mem_special_need_dog" value="0" id="special_need_dog_no"<?= $row->mem_special_need_dog==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Can you provide daily exercise for high-energy dogs?</h5>
                                            <label for="daily_exercise_yes" class="control-label">
                                                <input type="radio" name="mem_daily_exercise" value="1" id="daily_exercise_yes"<?= !empty($row->mem_daily_exercise)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="daily_exercise_no" class="control-label">
                                                <input type="radio" name="mem_daily_exercise" value="0" id="daily_exercise_no"<?= $row->mem_daily_exercise==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                        <li>
                                            <h5>Are you willing to accept stays longer than one week?</h5>
                                            <label for="week_longer_stay_yes" class="control-label">
                                                <input type="radio" name="mem_week_longer_stay" value="1" id="week_longer_stay_yes"<?= !empty($row->mem_week_longer_stay)?' checked="true"':''?><?= $disabled?>> Yes
                                            </label>
                                            <label for="week_longer_stay_no" class="control-label">
                                                <input type="radio" name="mem_week_longer_stay" value="0" id="week_longer_stay_no"<?= $row->mem_week_longer_stay==0?' checked="true"':''?><?= $disabled?>> No
                                            </label>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="col-md-6">

                    <div class="col-md-12">
                        <h3><i class="fa fa-bars"></i> Availablity</h3>
                        <hr class="hr-short">
                        <div class="form-group">
                            <div class="col-md-12">
                                <?php $days=get_week_days()?>
                                <?php foreach ($days as $day_key => $day): ?>
                                    <div class="form-group col-md-12 dayLst">
                                        <label for="<?= $day?>">
                                            <input type="checkbox" name="days[<?= $day_key?>]" value="<?= $day?>" id="<?= $day?>" <?= empty($sitter_timings[$day_key]->available)?'':'checked=""' ?>> <?= $day?>
                                        </label>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" name="start_time[<?= $day_key?>]" value="<?= empty($sitter_timings[$day_key]->available)?'':get_meridian_time($sitter_timings[$day_key]->start_time) ?>" <?= empty($sitter_timings[$day_key]->available)?'disabled':'' ?> class="form-control timepicker">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" name="end_time[<?= $day_key?>]" value="<?= empty($sitter_timings[$day_key]->available)?'':get_meridian_time($sitter_timings[$day_key]->end_time) ?>" <?= empty($sitter_timings[$day_key]->available)?'disabled':'' ?> class="form-control timepicker">
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    </div>

                    <div class="clearfix"></div>

                    <div class="col-md-12">
                        <h3><i class="fa fa-bars"></i> Services</h3>
                        <hr class="hr-short">
                        <div class="srvcsBlk">
                            <?php foreach ($services as $key => $service): ?>
                                <?php $is_mem_service = is_mem_service($row->mem_id,$service->id)?>
                                <?php $disabled = $is_mem_service ? '' : ' disabled="disabled"'?>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4><?= $service->title?> &emsp;<input type="checkbox" name="services[<?= $service->id?>]" id="service<?= $key?>" class="bindCls<?= $key?>" value="<?= $service->id?>"<?= $is_mem_service?' checked=""':''?>></h4>
                                        <div class="prcBlk">
                                            <label class="control-label">Price <span class="symbol required">*</span></label>
                                            <input type="text" name="prices[<?= $service->id?>]" id="price<?= $service->id?>" class="form-control bindCls<?= $key?>" placeholder="0" value="<?= empty($is_mem_service->price)?$service->default_price:$is_mem_service->price?>"<?= $disabled?>>
                                            <?php if ($service->id==1): ?>
                                                <div class="inter aditionDv">
                                                    <ul class="aditionLst">
                                                        <li>
                                                            <div><strong>Holiday Rate</strong> This rate overrides your default rate during the holidays.</div>
                                                            <div><div class="txtGrp"><input type="text" name="holiday_rate1" id="holiday_rate1" class="price form-control" value="<?= (empty($is_mem_service->holiday_rate)?'':$is_mem_service->holiday_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Additional Dog Rate</strong> Applies to each additional dog from the same client.</div>
                                                            <div><div class="txtGrp"><input type="text" name="additional_dog_rate1" id="additional_dog_rate1" class="price form-control" value="<?= (empty($is_mem_service->additional_dog_rate_plus)?'':$is_mem_service->additional_dog_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Extended Stay Rate</strong> Applies to longer stays.</div>
                                                            <div>
                                                                <div class="flex">
                                                                    <div class="txtGrp dayBox"><input type="text" name="extended_stay_days1" id="extended_stay_days1" class="price form-control" value="<?= (empty($is_mem_service->extended_stay_days)?'':$is_mem_service->extended_stay_days)?>" placeholder="0" required<?= $disabled?>></div>
                                                                    <em>days x</em>
                                                                    <div class="txtGrp"><input type="text" name="extended_stay_rate1" id="extended_stay_rate1" class="price form-control" value="<?= (empty($is_mem_service->extended_stay_rate)?'':$is_mem_service->extended_stay_rate)?>" placeholder="0" required<?= $disabled?>></div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Puppy Rate</strong> For dogs under 1 year old.</div>
                                                            <div><div class="txtGrp"><input type="text" name="puppy_rate1" id="puppy_rate1" class="price form-control" value="<?= (empty($is_mem_service->puppy_rate)?'':$is_mem_service->puppy_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Bathing / Grooming</strong> For bathing and grooming pets.</div>
                                                            <div>
                                                                <div class="txtGrp"><input type="text" name="bathing_rate1" id="bathing_rate1" class="price form-control" value="<?= (empty($is_mem_service->bathing_rate_plus)?'':$is_mem_service->bathing_rate_plus)?>" placeholder="0" required<?= $disabled?><?= empty($is_mem_service->bathing_is_free)?'':' disabled'?>></div>
                                                                <div class="lblBtn"><label><input type="checkbox" name="bathing_is_free1" id="bathing_is_free1" class="txtBox freeBathing" value="1"<?= (empty($is_mem_service->bathing_is_free)?'':' checked')?><?= $disabled?>> Offer for free</label></div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Pick up and Drop off</strong> For picking up and dropping off pets.</div>
                                                            <div><div class="txtGrp"><input type="text" name="pick_drop_rate1" id="pick_drop_rate1" class="price form-control" value="<?= (empty($is_mem_service->pick_drop_rate_plus)?'':$is_mem_service->pick_drop_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Cat Care</strong> For watching cats.</div>
                                                            <div><div class="txtGrp"><input type="text" name="cat_care_rate1" id="cat_care_rate1" class="price form-control" value="<?= (empty($is_mem_service->cat_care_rate)?$service->default_cat_care_rate:$is_mem_service->cat_care_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Additional Cat Rate</strong> Applies to each additional cat from the same client.</div>
                                                            <div><div class="txtGrp"><input type="text" name="additional_cat_rate1" id="additional_cat_rate1" class="price form-control" value="<?= (empty($is_mem_service->additional_cat_rate_plus)?'':$is_mem_service->additional_cat_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            <?php endif ?>
                                            <?php if ($service->id==2): ?>
                                                <div class="inter aditionDv">
                                                    <ul class="aditionLst">
                                                        <li>
                                                            <div><strong>Holiday Rate</strong> This rate overrides your default rate during the holidays.</div>
                                                            <div><div class="txtGrp"><input type="text" name="holiday_rate2" id="holiday_rate2" class="price form-control" value="<?= (empty($is_mem_service->holiday_rate)?'':$is_mem_service->holiday_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Additional Dog Rate</strong> Applies to each additional dog from the same client.</div>
                                                            <div><div class="txtGrp"><input type="text" name="additional_dog_rate2" id="additional_dog_rate2" class="price form-control" value="<?= (empty($is_mem_service->additional_dog_rate_plus)?'':$is_mem_service->additional_dog_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Extended Stay Rate</strong> Applies to longer stays.</div>
                                                            <div>
                                                                <div class="flex">
                                                                    <div class="txtGrp dayBox"><input type="text" name="extended_stay_days2" id="extended_stay_days2" class="price form-control" value="<?= (empty($is_mem_service->extended_stay_days)?'':$is_mem_service->extended_stay_days)?>" placeholder="0" required<?= $disabled?>></div>
                                                                    <em class="txtBox">days x</em>
                                                                    <div class="txtGrp"><input type="text" name="extended_stay_rate2" id="extended_stay_rate2" class="price form-control" value="<?= (empty($is_mem_service->extended_stay_rate)?'':$is_mem_service->extended_stay_rate)?>" placeholder="0" required<?= $disabled?>></div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Puppy Rate</strong> For dogs under 1 year old.</div>
                                                            <div><div class="txtGrp"><input type="text" name="puppy_rate2" id="puppy_rate2" class="price form-control" value="<?= (empty($is_mem_service->puppy_rate)?'':$is_mem_service->puppy_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Bathing / Grooming</strong> For bathing and grooming pets.</div>
                                                            <div>
                                                                <div class="txtGrp"><input type="text" name="bathing_rate2" id="bathing_rate2" class="price form-control" value="<?= (empty($is_mem_service->bathing_rate_plus)?'':$is_mem_service->bathing_rate_plus)?>" placeholder="0" required<?= $disabled?><?= empty($is_mem_service->bathing_is_free)?'':' disabled'?>></div>
                                                                <div class="lblBtn"><label><input type="checkbox" name="bathing_is_free2" id="bathing_is_free2" class="txtBox freeBathing" value="1"<?= (empty($is_mem_service->bathing_is_free)?'':' checked')?><?= $disabled?>> Offer for free</label></div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Cat Care</strong> For watching cats.</div>
                                                            <div><div class="txtGrp"><input type="text" name="cat_care_rate2" id="cat_care_rate2" class="price form-control" value="<?= (empty($is_mem_service->cat_care_rate)?$service->default_cat_care_rate:$is_mem_service->cat_care_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Additional Cat Rate</strong> Applies to each additional cat from the same client.</div>
                                                            <div><div class="txtGrp"><input type="text" name="additional_cat_rate2" id="additional_cat_rate2" class="price form-control" value="<?= (empty($is_mem_service->additional_cat_rate_plus)?'':$is_mem_service->additional_cat_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            <?php endif ?>
                                            <?php if ($service->id==3): ?>
                                                <div class="inter aditionDv">
                                                    <ul class="aditionLst">
                                                        <li>
                                                            <div><strong>60 Minutes Rate</strong> This will be added to your 30-minute standard rate.</div>
                                                            <div><div class="txtGrp"><input type="text" name="sixty_minute_rate3" id="sixty_minute_rate3" class="price form-control" value="<?= (empty($is_mem_service->sixty_minute_rate_plus)?$service->default_sixty_minute_rate_plus:$is_mem_service->sixty_minute_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Holiday Rate</strong> This rate overrides your default rate during the holidays.</div>
                                                            <div><div class="txtGrp"><input type="text" name="holiday_rate3" id="holiday_rate3" class="price form-control" value="<?= (empty($is_mem_service->holiday_rate)?'':$is_mem_service->holiday_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Additional Dog Rate</strong> Applies to each additional dog from the same client.</div>
                                                            <div><div class="txtGrp"><input type="text" name="additional_dog_rate3" id="additional_dog_rate3" class="price form-control" value="<?= (empty($is_mem_service->additional_dog_rate_plus)?'':$is_mem_service->additional_dog_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Extended Stay Rate</strong> Applies to longer stays.</div>
                                                            <div>
                                                                <div class="flex">
                                                                    <div class="txtGrp dayBox"><input type="text" name="extended_stay_days3" id="extended_stay_days3" class="price form-control" value="<?= (empty($is_mem_service->extended_stay_days)?'':$is_mem_service->extended_stay_days)?>" placeholder="0" required<?= $disabled?>></div>
                                                                    <em class="txtBox">days x</em>
                                                                    <div class="txtGrp"><input type="text" name="extended_stay_rate3" id="extended_stay_rate3" class="price form-control" value="<?= (empty($is_mem_service->extended_stay_rate)?'':$is_mem_service->extended_stay_rate)?>" placeholder="0" required<?= $disabled?>></div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Puppy Rate</strong> For dogs under 1 year old.</div>
                                                            <div><div class="txtGrp"><input type="text" name="puppy_rate3" id="puppy_rate3" class="price form-control" value="<?= (empty($is_mem_service->puppy_rate)?'':$is_mem_service->puppy_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Bathing / Grooming</strong> For bathing and grooming pets.</div>
                                                            <div>
                                                                <div class="txtGrp"><input type="text" name="bathing_rate3" id="bathing_rate3" class="price form-control" value="<?= (empty($is_mem_service->bathing_rate_plus)?'':$is_mem_service->bathing_rate_plus)?>" placeholder="0" required<?= $disabled?><?= empty($is_mem_service->bathing_is_free)?'':' disabled'?>></div>
                                                                <div class="lblBtn"><label><input type="checkbox" name="bathing_is_free3" id="bathing_is_free3" class="txtBox freeBathing" value="1"<?= (empty($is_mem_service->bathing_is_free)?'':' checked')?><?= $disabled?>> Offer for free</label></div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Cat Care</strong> For watching cats.</div>
                                                            <div><div class="txtGrp"><input type="text" name="cat_care_rate3" id="cat_care_rate3" class="price form-control" value="<?= (empty($is_mem_service->cat_care_rate)?$service->default_cat_care_rate:$is_mem_service->cat_care_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Additional Cat Rate</strong> Applies to each additional cat from the same client.</div>
                                                            <div><div class="txtGrp"><input type="text" name="additional_cat_rate3" id="additional_cat_rate3" class="price form-control" value="<?= (empty($is_mem_service->additional_cat_rate_plus)?'':$is_mem_service->additional_cat_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            <?php endif ?>
                                            <?php if ($service->id==4): ?>
                                                <div class="inter aditionDv">
                                                    <ul class="aditionLst">
                                                        <li>
                                                            <div><strong>Holiday Rate</strong> This rate overrides your default rate during the holidays.</div>
                                                            <div><div class="txtGrp"><input type="text" name="holiday_rate4" id="holiday_rate4" class="price form-control" value="<?= (empty($is_mem_service->holiday_rate)?'':$is_mem_service->holiday_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Additional Dog Rate</strong> Applies to each additional dog from the same client.</div>
                                                            <div><div class="txtGrp"><input type="text" name="additional_dog_rate4" id="additional_dog_rate4" class="price form-control" value="<?= (empty($is_mem_service->additional_dog_rate_plus)?'':$is_mem_service->additional_dog_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Puppy Rate</strong> For dogs under 1 year old.</div>
                                                            <div><div class="txtGrp"><input type="text" name="puppy_rate4" id="puppy_rate4" class="price form-control" value="<?= (empty($is_mem_service->puppy_rate)?'':$is_mem_service->puppy_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Bathing / Grooming</strong> For bathing and grooming pets.</div>
                                                            <div>
                                                                <div class="txtGrp"><input type="text" name="bathing_rate4" id="bathing_rate4" class="price form-control" value="<?= (empty($is_mem_service->bathing_rate_plus)?'':$is_mem_service->bathing_rate_plus)?>" placeholder="0" required<?= $disabled?><?= empty($is_mem_service->bathing_is_free)?'':' disabled'?>></div>
                                                                <div class="lblBtn"><label><input type="checkbox" name="bathing_is_free4" id="bathing_is_free4" class="txtBox freeBathing" value="1"<?= (empty($is_mem_service->bathing_is_free)?'':' checked')?><?= $disabled?>> Offer for free</label></div>
                                                            </div>
                                                        </li>
                                                        <!--<li>
                                                            <div><strong>Pick up and Drop off</strong> For picking up and dropping off pets.</div>
                                                            <div><div class="txtGrp"><input type="text" name="pick_drop_rate4" id="pick_drop_rate4" class="price form-control" value="<?= (empty($is_mem_service->pick_drop_rate_plus)?'':$is_mem_service->pick_drop_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>-->
                                                    </ul>
                                                </div>
                                            <?php endif ?>
                                            <?php if ($service->id==5): ?>
                                                <div class="inter aditionDv">
                                                    <ul class="aditionLst">
                                                        <li>
                                                            <div><strong>Holiday Rate</strong> This rate overrides your default rate during the holidays.</div>
                                                            <div><div class="txtGrp"><input type="text" name="holiday_rate5" id="holiday_rate5" class="price form-control" value="<?= (empty($is_mem_service->holiday_rate)?'':$is_mem_service->holiday_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Additional Dog Rate</strong> Applies to each additional dog from the same client.</div>
                                                            <div><div class="txtGrp"><input type="text" name="additional_dog_rate5" id="additional_dog_rate5" class="price form-control" value="<?= (empty($is_mem_service->additional_dog_rate_plus)?'':$is_mem_service->additional_dog_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Puppy Rate</strong> For dogs under 1 year old.</div>
                                                            <div><div class="txtGrp"><input type="text" name="puppy_rate5" id="puppy_rate5" class="price form-control" value="<?= (empty($is_mem_service->puppy_rate)?'':$is_mem_service->puppy_rate)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>
                                                        <li>
                                                            <div><strong>Bathing / Grooming</strong> For bathing and grooming pets.</div>
                                                            <div>
                                                                <div class="txtGrp"><input type="text" name="bathing_rate5" id="bathing_rate5" class="price form-control" value="<?= (empty($is_mem_service->bathing_rate_plus)?'':$is_mem_service->bathing_rate_plus)?>" placeholder="0" required<?= $disabled?><?= empty($is_mem_service->bathing_is_free)?'':' disabled'?>></div>
                                                                <div class="lblBtn"><label><input type="checkbox" name="bathing_is_free5" id="bathing_is_free5" class="txtBox freeBathing" value="1"<?= (empty($is_mem_service->bathing_is_free)?'':' checked')?><?= $disabled?>> Offer for free</label></div>
                                                            </div>
                                                        </li>
                                                        <!--<li>
                                                            <div><strong>Pick up and Drop off</strong> For picking up and dropping off pets.</div>
                                                            <div><div class="txtGrp"><input type="text" name="pick_drop_rate5" id="pick_drop_rate5" class="price form-control" value="<?= (empty($is_mem_service->pick_drop_rate_plus)?'':$is_mem_service->pick_drop_rate_plus)?>" placeholder="0" required<?= $disabled?>></div></div>
                                                        </li>-->
                                                    </ul>
                                                </div>
                                            <?php endif ?>
                                        </div>

                                        
                                        

                                        <h4>Questions</h4>
                                        <?php if ($service->id==1): ?>
                                            <ul class="qsnLst">
                                                <li>
                                                    <h5>Do you provide this service for?</h5>
                                                    <label for="service_for1_dog" class="control-label">
                                                        <input type="radio" name="service_for1" value="dog" id="service_for1_dog"<?= $is_mem_service->service_for=='dog'?' checked="true"':''?><?= $disabled?>> Dog
                                                    </label>
                                                    <label for="service_for1_cat" class="control-label">
                                                        <input type="radio" name="service_for1" value="cat" id="service_for1_cat"<?= $is_mem_service->service_for=='cat'?' checked="true"':''?><?= $disabled?>> Cat
                                                    </label>
                                                    <label for="service_for1_both" class="control-label">
                                                        <input type="radio" name="service_for1" value="both" id="service_for1_both"<?= $is_mem_service->service_for=='both'?' checked="true"':''?><?= $disabled?>> Both
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>How many spaces do you have available each day?(Note: Maximum of 4 dogs is allowed per day)</h5>
                                                    <input type="number" name="available_spaces1" id="available_spaces1" value="<?= $is_mem_service->available_spaces?>" class="form-control" placeholder="0 Dogs"<?= $disabled?>>
                                                </li>
                                                <li>
                                                    <h5>Are you home full-time during the week?</h5>
                                                    <label for="full_time_home1_yes" class="control-label">
                                                        <input type="radio" name="full_time_home1" value="1" id="full_time_home1_yes"<?= !empty($is_mem_service->full_time_home)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="full_time_home1_no" class="control-label">
                                                        <input type="radio" name="full_time_home1" value="0" id="full_time_home1_no"<?= $is_mem_service->full_time_home==0?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>When hosting dogs in your home, how frequently can you provide potty breaks?</h5>
                                                    <label for="potty_break1_0-2" class="control-label">
                                                        <input type="radio" name="potty_break1" value="0-2" id="potty_break1_0-2"<?= $is_mem_service->potty_break=='0-2'?' checked="true"':''?><?= $disabled?>>0-2 hours
                                                    </label>
                                                    <label for="potty_break1_2-4" class="control-label">
                                                        <input type="radio" name="potty_break1" value="2-4" id="potty_break1_2-4"<?= $is_mem_service->potty_break=='2-4'?' checked="true"':''?><?= $disabled?>>2-4 hours
                                                    </label>
                                                    <label for="potty_break1_4-8" class="control-label">
                                                        <input type="radio" name="potty_break1" value="4-8" id="potty_break1_4-8"<?= $is_mem_service->potty_break=='4-8'?' checked="true"':''?><?= $disabled?>>4-8 hours
                                                    </label>
                                                    <label for="potty_break1_8" class="control-label">
                                                        <input type="radio" name="potty_break1" value="8+" id="potty_break1_8"<?= $is_mem_service->potty_break=='8+'?' checked="true"':''?><?= $disabled?>>8+ hours
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>Do you want to enable flexible availability?</h5>
                                                    <label for="flex_availability1_yes" class="control-label">
                                                        <input type="radio" name="flex_availability1" value="1" id="flex_availability1_yes"<?= !empty($is_mem_service->flex_availability)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="flex_availability1_no" class="control-label">
                                                        <input type="radio" name="flex_availability1" value="0" id="flex_availability1_no"<?= empty($is_mem_service->flex_availability)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>What is your Cancellation policy for <?= $service->title;?></h5>
                                                    <?php foreach ($policies as $key => $policy): ?>
                                                        <label for="cancellation_policy1<?= strtolower($policy->title)?>" class="control-label">
                                                            <input type="radio" name="cancellation_policy1" value="<?= strtolower($policy->title)?>" id="cancellation_policy1<?= strtolower($policy->title)?>" <?= $is_mem_service->cancellation_policy==strtolower($policy->title)?' checked="true"':''?>"><?= $policy->title?>
                                                        </label>
                                                    <?php endforeach ?>
                                                </li>
                                            </ul>
                                        <?php endif ?>
                                        <?php if ($service->id==2): ?>
                                            <ul class="qsnLst">
                                                <li>
                                                    <h5>Do you provide this service for?</h5>
                                                    <label for="service_for2_dog" class="control-label">
                                                        <input type="radio" name="service_for2" value="dog" id="service_for2_dog"<?= $is_mem_service->service_for=='dog'?' checked="true"':''?><?= $disabled?>> Dog
                                                    </label>
                                                    <label for="service_for2_cat" class="control-label">
                                                        <input type="radio" name="service_for2" value="cat" id="service_for2_cat"<?= $is_mem_service->service_for=='cat'?' checked="true"':''?><?= $disabled?>> Cat
                                                    </label>
                                                    <label for="service_for2_both" class="control-label">
                                                        <input type="radio" name="service_for2" value="both" id="service_for2_both"<?= $is_mem_service->service_for=='both'?' checked="true"':''?><?= $disabled?>> Both
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>What is the maximum distance you'll travel to get to a client's home?(Miles)</h5>
                                                    <input type="text" name="travel_radius2" id="travel_radius2" value="<?= $is_mem_service->travel_radius?>" class="form-control" placeholder="Miles"<?= $disabled?>>
                                                </li>
                                                <!-- <li>
                                                    <h5>Per day visits?</h5>
                                                    <input type="text" name="per_day_visits2" id="per_day_visits2" class="form-control" value="<?= $is_mem_service->per_day_visits?>" placeholder="Visits"<?= $disabled?>>
                                                </li>
                                                <li>
                                                    <h5>Per day walks?</h5>
                                                    <input type="text" name="per_day_walks2" id="per_day_walks2" class="form-control" value="<?= $is_mem_service->per_day_walks?>" placeholder="Visits"<?= $disabled?>>
                                                </li>
                                                <li>
                                                    <h5>Dog Walking time? <small class="color">(check all that apply)</small></h5>
                                                    <?php $dog_walk_time2 = @explode(',', $is_mem_service->dog_walk_time)?>
                                                    <div class="selectLst">
                                                        <label for="dog_walk_time2_6am-11am" class="control-label">
                                                            <input type="checkbox" value="6am-11am" id="dog_walk_time2_6am-11am"<?= in_array('6am-11am', $dog_walk_time2)?' checked="true"':''?><?= $disabled?>>6am-11am
                                                        </label>
                                                        <label for="dog_walk_time2_11am-3pm" class="control-label">
                                                            <input type="checkbox" value="11am-3pm" id="dog_walk_time2_11am-3pm"<?= in_array('11am-3pm', $dog_walk_time2)?' checked="true"':''?><?= $disabled?>>11am-3pm
                                                        </label>
                                                        <label for="dog_walk_time2_3pm-10pm" class="control-label">
                                                            <input type="checkbox" value="3pm-10pm" id="dog_walk_time2_3pm-10pm"<?= in_array('3pm-10pm', $dog_walk_time2)?' checked="true"':''?><?= $disabled?>>3pm-10pm
                                                        </label>
                                                        <label for="dog_walk_time2_10pm–1am" class="control-label">
                                                            <input type="checkbox" value="10pm–1am" id="dog_walk_time2_10pm–1am"<?= in_array('10pm–1am', $dog_walk_time2)?' checked="true"':''?><?= $disabled?>>10pm–1am
                                                        </label>
                                                        <input type="hidden" name="dog_walk_time2" id="dog_walk_time2" value="<?= $is_mem_service->dog_walk_time?>">
                                                    </div>
                                                </li>
                                                <li>
                                                    <h5>Drop-In Visits time? <small class="color">(check all that apply)</small></h5>
                                                    <?php $dropin_visits_time2 = @explode(',', $is_mem_service->dropin_visits_time)?>
                                                    <div class="selectLst">
                                                        <label for="dropin_visits_time2_6am-11am" class="control-label">
                                                            <input type="checkbox" value="6am-11am" id="dropin_visits_time2_6am-11am"<?= in_array('6am-11am', $dropin_visits_time2)?' checked="true"':''?><?= $disabled?>>6am-11am
                                                        </label>
                                                        <label for="dropin_visits_time2_11am-3pm" class="control-label">
                                                            <input type="checkbox" value="11am-3pm" id="dropin_visits_time2_11am-3pm"<?= in_array('11am-3pm', $dropin_visits_time2)?' checked="true"':''?><?= $disabled?>>11am-3pm
                                                        </label>
                                                        <label for="dropin_visits_time2_3pm-10pm" class="control-label">
                                                            <input type="checkbox" value="3pm-10pm" id="dropin_visits_time2_3pm-10pm"<?= in_array('3pm-10pm', $dropin_visits_time2)?' checked="true"':''?><?= $disabled?>>3pm-10pm
                                                        </label>
                                                        <label for="dropin_visits_time2_10pm–1am" class="control-label">
                                                            <input type="checkbox" value="10pm–1am" id="dropin_visits_time2_10pm–1am"<?= in_array('10pm–1am', $dropin_visits_time2)?' checked="true"':''?><?= $disabled?>>10pm–1am
                                                        </label>
                                                        <input type="hidden" name="dropin_visits_time2" id="dropin_visits_time2" value="<?= $is_mem_service->dropin_visits_time?>">
                                                    </div>
                                                </li> -->

                                                <li>
                                                    <h5>For your House Sitting bookings, will you be staying at your client's home full-time on weekdays?</h5>
                                                    <label for="full_time_home2_yes" class="control-label">
                                                        <input type="radio" name="full_time_home2" value="1" id="full_time_home2_yes"<?= !empty($is_mem_service->full_time_home)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="full_time_home2_no" class="control-label">
                                                        <input type="radio" name="full_time_home2" value="0" id="full_time_home2_no"<?= empty($is_mem_service->full_time_home)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>When taking care of dogs in your client's home, how frequently can you provide potty breaks?</h5>
                                                    <label for="potty_break2_0-2" class="control-label">
                                                        <input type="radio" name="potty_break2" value="0-2" id="potty_break2_0-2"<?= $is_mem_service->potty_break=='0-2'?' checked="true"':''?><?= $disabled?>>0-2 hours
                                                    </label>
                                                    <label for="potty_break2_2-4" class="control-label">
                                                        <input type="radio" name="potty_break2" value="2-4" id="potty_break2_2-4"<?= $is_mem_service->potty_break=='2-4'?' checked="true"':''?><?= $disabled?>>2-4 hours
                                                    </label>
                                                    <label for="potty_break2_4-8" class="control-label">
                                                        <input type="radio" name="potty_break2" value="4-8" id="potty_break2_4-8"<?= $is_mem_service->potty_break=='4-8'?' checked="true"':''?><?= $disabled?>>4-8 hours
                                                    </label>
                                                    <label for="potty_break2_8" class="control-label">
                                                        <input type="radio" name="potty_break2" value="8+" id="potty_break2_8"<?= $is_mem_service->potty_break=='8+'?' checked="true"':''?><?= $disabled?>>8+ hours
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>What is your Cancellation policy for <?= $service->title;?></h5>
                                                    <?php foreach ($policies as $key => $policy): ?>
                                                        <label for="cancellation_policy2<?= strtolower($policy->title)?>" class="control-label">
                                                            <input type="radio" name="cancellation_policy2" value="<?= strtolower($policy->title)?>" id="cancellation_policy2<?= strtolower($policy->title)?>" <?= $is_mem_service->cancellation_policy==strtolower($policy->title)?' checked="true"':''?>"><?= $policy->title?>
                                                        </label>
                                                    <?php endforeach ?>
                                                </li>
                                            </ul>
                                        <?php endif ?>
                                        <?php if ($service->id==3): ?>
                                            <ul class="qsnLst">
                                                <li>
                                                    <h5>Do you provide this service for?</h5>
                                                    <label for="service_for3_dog" class="control-label">
                                                        <input type="radio" name="service_for3" value="dog" id="service_for3_dog"<?= $is_mem_service->service_for=='dog'?' checked="true"':''?><?= $disabled?>> Dog
                                                    </label>
                                                    <label for="service_for3_cat" class="control-label">
                                                        <input type="radio" name="service_for3" value="cat" id="service_for3_cat"<?= $is_mem_service->service_for=='cat'?' checked="true"':''?><?= $disabled?>> Cat
                                                    </label>
                                                    <label for="service_for3_both" class="control-label">
                                                        <input type="radio" name="service_for3" value="both" id="service_for3_both"<?= $is_mem_service->service_for=='both'?' checked="true"':''?><?= $disabled?>> Both
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>What is the maximum distance you'll travel to get to a client's home?(Miles)</h5>
                                                    <input type="text" name="travel_radius3" id="travel_radius3" value="<?= $is_mem_service->travel_radius?>" class="form-control" placeholder="Miles"<?= $disabled?>>
                                                </li>
                                                <li>
                                                    <h5>Per day visits?</h5>
                                                    <input type="text" name="per_day_visits3" id="per_day_visits3" class="form-control" value="<?= $is_mem_service->per_day_visits?>" placeholder="Visits"<?= $disabled?>>
                                                </li>
                                                <li>
                                                    <h5>Per day walks?</h5>
                                                    <input type="text" name="per_day_walks3" id="per_day_walks3" class="form-control" value="<?= $is_mem_service->per_day_walks?>" placeholder="Visits"<?= $disabled?>>
                                                </li>
                                                <!-- <li>
                                                    <h5>Staying at client's home?</h5>
                                                    <label for="staying_at_client3_yes" class="control-label">
                                                        <input type="radio" name="staying_at_client3" value="1" id="staying_at_client3_yes"<?= !empty($is_mem_service->staying_at_client)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="staying_at_client3_no" class="control-label">
                                                        <input type="radio" name="staying_at_client3" value="0" id="staying_at_client3_no"<?= empty($is_mem_service->staying_at_client)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li> -->
                                                <li>
                                                    <h5>What times are you available for Drop in visits / Dog Walking on weekdays? <small class="color">(check all that apply)</small></h5>
                                                    <?php $available_times3 = @explode(',', $is_mem_service->available_times)?>
                                                    <div class="selectLst">
                                                        <label for="available_times3_6am-11am" class="control-label">
                                                            <input type="checkbox" value="6am-11am" id="available_times3_6am-11am"<?= in_array('6am-11am', $available_times3)?' checked="true"':''?><?= $disabled?>>6am-11am
                                                        </label>
                                                        <label for="available_times3_11am-3pm" class="control-label">
                                                            <input type="checkbox" value="11am-3pm" id="available_times3_11am-3pm"<?= in_array('11am-3pm', $available_times3)?' checked="true"':''?><?= $disabled?>>11am-3pm
                                                        </label>
                                                        <label for="available_times3_3pm-10pm" class="control-label">
                                                            <input type="checkbox" value="3pm-10pm" id="available_times3_3pm-10pm"<?= in_array('3pm-10pm', $available_times3)?' checked="true"':''?><?= $disabled?>>3pm-10pm
                                                        </label>
                                                        <label for="available_times3_10pm–1am" class="control-label">
                                                            <input type="checkbox" value="10pm–1am" id="available_times3_10pm–1am"<?= in_array('10pm–1am', $available_times3)?' checked="true"':''?><?= $disabled?>>10pm–1am
                                                        </label>
                                                        <input type="hidden" name="available_times3" id="available_times3" value="<?= $is_mem_service->available_times?>">
                                                    </div>
                                                </li>
                                                <!-- 
                                                <li>
                                                    <h5>Drop-In Visits time? <small class="color">(check all that apply)</small></h5>
                                                    <?php $dropin_visits_time3 = @explode(',', $is_mem_service->dropin_visits_time)?>
                                                    <div class="selectLst">
                                                        <label for="dropin_visits_time3_6am-11am" class="control-label">
                                                            <input type="checkbox" value="6am-11am" id="dropin_visits_time3_6am-11am"<?= in_array('6am-11am', $dropin_visits_time3)?' checked="true"':''?><?= $disabled?>>6am-11am
                                                        </label>
                                                        <label for="dropin_visits_time3_11am-3pm" class="control-label">
                                                            <input type="checkbox" value="11am-3pm" id="dropin_visits_time3_11am-3pm"<?= in_array('11am-3pm', $dropin_visits_time3)?' checked="true"':''?><?= $disabled?>>11am-3pm
                                                        </label>
                                                        <label for="dropin_visits_time3_3pm-10pm" class="control-label">
                                                            <input type="checkbox" value="3pm-10pm" id="dropin_visits_time3_3pm-10pm"<?= in_array('3pm-10pm', $dropin_visits_time3)?' checked="true"':''?><?= $disabled?>>3pm-10pm
                                                        </label>
                                                        <label for="dropin_visits_time3_10pm–1am" class="control-label">
                                                            <input type="checkbox" value="10pm–1am" id="dropin_visits_time3_10pm–1am"<?= in_array('10pm–1am', $dropin_visits_time3)?' checked="true"':''?><?= $disabled?>>10pm–1am
                                                        </label>
                                                        <input type="hidden" name="dropin_visits_time3" id="dropin_visits_time3" value="<?= $is_mem_service->dropin_visits_time?>">
                                                    </div>
                                                </li>
                                                <li>
                                                    <h5>Potty breaks?</h5>
                                                    <label for="potty_break3_0-2" class="control-label">
                                                        <input type="radio" name="potty_break3" value="0-2" id="potty_break3_0-2"<?= $is_mem_service->potty_break=='0-2'?' checked="true"':''?><?= $disabled?>>0-2 hours
                                                    </label>
                                                    <label for="potty_break3_2-4" class="control-label">
                                                        <input type="radio" name="potty_break3" value="2-4" id="potty_break3_2-4"<?= $is_mem_service->potty_break=='2-4'?' checked="true"':''?><?= $disabled?>>2-4 hours
                                                    </label>
                                                    <label for="potty_break3_4-8" class="control-label">
                                                        <input type="radio" name="potty_break3" value="4-8" id="potty_break3_4-8"<?= $is_mem_service->potty_break=='4-8'?' checked="true"':''?><?= $disabled?>>4-8 hours
                                                    </label>
                                                    <label for="potty_break3_8" class="control-label">
                                                        <input type="radio" name="potty_break3" value="8+" id="potty_break3_8"<?= $is_mem_service->potty_break=='8+'?' checked="true"':''?><?= $disabled?>>8+ hours
                                                    </label>
                                                </li> -->
                                                <li>
                                                    <h5>What is your Cancellation policy for <?= $service->title;?></h5>
                                                    <?php foreach ($policies as $key => $policy): ?>
                                                        <label for="cancellation_policy3<?= strtolower($policy->title)?>" class="control-label">
                                                            <input type="radio" name="cancellation_policy3" value="<?= strtolower($policy->title)?>" id="cancellation_policy3<?= strtolower($policy->title)?>" <?= $is_mem_service->cancellation_policy==strtolower($policy->title)?' checked="true"':''?>"><?= $policy->title?>
                                                        </label>
                                                    <?php endforeach ?>
                                                </li>
                                            </ul>
                                        <?php endif ?>
                                        <?php if ($service->id==4): ?>
                                            <ul class="qsnLst">
                                                <!--
                                                <li>
                                                    <h5>Do you provide this service for?</h5>
                                                    <label for="service_for4_dog" class="control-label">
                                                        <input type="radio" name="service_for4" value="dog" id="service_for4_dog"<?= $is_mem_service->service_for=='dog'?' checked="true"':''?><?= $disabled?>> Dog
                                                    </label>
                                                    <label for="service_for4_cat" class="control-label">
                                                        <input type="radio" name="service_for4" value="cat" id="service_for4_cat"<?= $is_mem_service->service_for=='cat'?' checked="true"':''?><?= $disabled?>> Cat
                                                    </label>
                                                    <label for="service_for4_both" class="control-label">
                                                        <input type="radio" name="service_for4" value="both" id="service_for4_both"<?= $is_mem_service->service_for=='both'?' checked="true"':''?><?= $disabled?>> Both
                                                    </label>
                                                </li>
                                                -->
                                                <li>
                                                    <h5>How many spaces do you have available each day?(Note: Maximum of 4 dogs is allowed per day)</h5>
                                                    <input type="number" name="available_spaces4" id="available_spaces4" value="<?= $is_mem_service->available_spaces?>" class="form-control" placeholder="0 Dogs"<?= $disabled?>>
                                                </li>
                                                <li>
                                                    <h5>Are you home full-time during the week?</h5>
                                                    <label for="full_time_home4_yes" class="control-label">
                                                        <input type="radio" name="full_time_home4" value="1" id="full_time_home4_yes"<?= !empty($is_mem_service->full_time_home)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="full_time_home4_no" class="control-label">
                                                        <input type="radio" name="full_time_home4" value="0" id="full_time_home4_no"<?= empty($is_mem_service->full_time_home)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li>
                                                <!-- <li>
                                                    <h5>When hosting dogs in your home, how frequently can you provide potty breaks?</h5>
                                                    <label for="potty_break1_0-2" class="control-label">
                                                        <input type="radio" name="potty_break1" value="0-2" id="potty_break1_0-2"<?= $is_mem_service->potty_break=='0-2'?' checked="true"':''?><?= $disabled?>>0-2 hours
                                                    </label>
                                                    <label for="potty_break1_2-4" class="control-label">
                                                        <input type="radio" name="potty_break1" value="2-4" id="potty_break1_2-4"<?= $is_mem_service->potty_break=='2-4'?' checked="true"':''?><?= $disabled?>>2-4 hours
                                                    </label>
                                                    <label for="potty_break1_4-8" class="control-label">
                                                        <input type="radio" name="potty_break1" value="4-8" id="potty_break1_4-8"<?= $is_mem_service->potty_break=='4-8'?' checked="true"':''?><?= $disabled?>>4-8 hours
                                                    </label>
                                                    <label for="potty_break1_8" class="control-label">
                                                        <input type="radio" name="potty_break1" value="8+" id="potty_break1_8"<?= $is_mem_service->potty_break=='8+'?' checked="true"':''?><?= $disabled?>>8+ hours
                                                    </label>
                                                </li>

                                                <li>
                                                    <h5>Dogs size?</h5>
                                                    <?php $dog_size4 = @explode(',', $is_mem_service->dog_size)?>
                                                    <div class="selectLst">
                                                        <label for="dog_size4_small" class="control-label">
                                                            <input type="checkbox" value="small" id="dog_size4_small"<?= in_array('small', $dog_size4)?' checked="true"':''?><?= $disabled?>>Small <small>0-15lbs</small>
                                                        </label>
                                                        <label for="dog_size4_medium" class="control-label">
                                                            <input type="checkbox" value="medium" id="dog_size4_medium"<?= in_array('medium', $dog_size4)?' checked="true"':''?><?= $disabled?>>Medium <small>16-40lbs</small>
                                                        </label>
                                                        <label for="dog_size4_large" class="control-label">
                                                            <input type="checkbox" value="large" id="dog_size4_large"<?= in_array('large', $dog_size4)?' checked="true"':''?><?= $disabled?>>Large <small>41-100lbs</small>
                                                        </label>
                                                        <label for="dog_size4_giant" class="control-label">
                                                            <input type="checkbox" value="giant" id="dog_size4_giant"<?= in_array('giant', $dog_size4)?' checked="true"':''?><?= $disabled?>>Giant <small>101+lbs</small>
                                                        </label>
                                                        <input type="hidden" name="dog_size4" id="dog_size4" value="<?= $is_mem_service->dog_size?>">
                                                    </div>
                                                </li>
                                                <li>
                                                    <h5>Host cats?</h5>
                                                    <label for="host_cat4_yes" class="control-label">
                                                        <input type="radio" name="host_cat4" value="1" id="host_cat4_yes"<?= !empty($is_mem_service->host_cat)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="host_cat4_no" class="control-label">
                                                        <input type="radio" name="host_cat4" value="0" id="host_cat4_no"<?= empty($is_mem_service->host_cat)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>Host puppies under 1 year old?</h5>
                                                    <label for="host_puppy_under_one4_yes" class="control-label">
                                                        <input type="radio" name="host_puppy_under_one4" value="1" id="host_puppy_under_one4_yes"<?= !empty($is_mem_service->host_puppy_under_one)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="host_puppy_under_one4_no" class="control-label">
                                                        <input type="radio" name="host_puppy_under_one4" value="0" id="host_puppy_under_one4_no"<?= empty($is_mem_service->host_puppy_under_one)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>Neutered/Spayed dogs?</h5>
                                                    <label for="neutered_dog4_yes" class="control-label">
                                                        <input type="radio" name="neutered_dog4" value="1" id="neutered_dog4_yes"<?= !empty($is_mem_service->neutered_dog)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="neutered_dog4_no" class="control-label">
                                                        <input type="radio" name="neutered_dog4" value="0" id="neutered_dog4_no"<?= empty($is_mem_service->neutered_dog)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>Crate trained?</h5>
                                                    <label for="crate_trained4_yes" class="control-label">
                                                        <input type="radio" name="crate_trained4" value="1" id="crate_trained4_yes"<?= !empty($is_mem_service->crate_trained)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="crate_trained4_no" class="control-label">
                                                        <input type="radio" name="crate_trained4" value="0" id="crate_trained4_no"<?= empty($is_mem_service->crate_trained)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li> -->
                                                <li>
                                                    <h5>When hosting dogs in your home, how frequently can you provide potty breaks?</h5>
                                                    <label for="potty_break4_0-2" class="control-label">
                                                        <input type="radio" name="potty_break4" value="0-2" id="potty_break4_0-2"<?= $is_mem_service->potty_break=='0-2'?' checked="true"':''?><?= $disabled?>>0-2 hours
                                                    </label>
                                                    <label for="potty_break4_2-4" class="control-label">
                                                        <input type="radio" name="potty_break4" value="2-4" id="potty_break4_2-4"<?= $is_mem_service->potty_break=='2-4'?' checked="true"':''?><?= $disabled?>>2-4 hours
                                                    </label>
                                                    <label for="potty_break4_4-8" class="control-label">
                                                        <input type="radio" name="potty_break4" value="4-8" id="potty_break4_4-8"<?= $is_mem_service->potty_break=='4-8'?' checked="true"':''?><?= $disabled?>>4-8 hours
                                                    </label>
                                                    <label for="potty_break4_8" class="control-label">
                                                        <input type="radio" name="potty_break4" value="8+" id="potty_break4_8"<?= $is_mem_service->potty_break=='8+'?' checked="true"':''?><?= $disabled?>>8+ hours
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>What is your Cancellation policy for <?= $service->title;?></h5>
                                                    <?php foreach ($policies as $key => $policy): ?>
                                                        <label for="cancellation_policy4<?= strtolower($policy->title)?>" class="control-label">
                                                            <input type="radio" name="cancellation_policy4" value="<?= strtolower($policy->title)?>" id="cancellation_policy4<?= strtolower($policy->title)?>" <?= $is_mem_service->cancellation_policy==strtolower($policy->title)?' checked="true"':''?>"><?= $policy->title?>
                                                        </label>
                                                    <?php endforeach ?>
                                                </li>
                                            </ul>
                                        <?php endif ?>
                                        <?php if ($service->id==5): ?>
                                            <ul class="qsnLst">
                                                <!-- 
                                                <li>
                                                    <h5>Dogs size?</h5>
                                                    <?php $dog_size5 = @explode(',', $is_mem_service->dog_size)?>
                                                    <div class="selectLst">
                                                        <label for="dog_size5_small" class="control-label">
                                                            <input type="checkbox" value="small" id="dog_size5_small"<?= in_array('small', $dog_size5)?' checked="true"':''?><?= $disabled?>>Small <small>0-15lbs</small>
                                                        </label>
                                                        <label for="dog_size5_medium" class="control-label">
                                                            <input type="checkbox" value="medium" id="dog_size5_medium"<?= in_array('medium', $dog_size5)?' checked="true"':''?><?= $disabled?>>Medium <small>16-40lbs</small>
                                                        </label>
                                                        <label for="dog_size5_large" class="control-label">
                                                            <input type="checkbox" value="large" id="dog_size5_large"<?= in_array('large', $dog_size5)?' checked="true"':''?><?= $disabled?>>Large <small>41-100lbs</small>
                                                        </label>
                                                        <label for="dog_size5_giant" class="control-label">
                                                            <input type="checkbox" value="giant" id="dog_size5_giant"<?= in_array('giant', $dog_size5)?' checked="true"':''?><?= $disabled?>>Giant <small>101+lbs</small>
                                                        </label>
                                                        <input type="hidden" name="dog_size5" id="dog_size5" value="<?= $is_mem_service->dog_size?>">
                                                    </div>
                                                </li>
                                                <li>
                                                    <h5>Accept cats?</h5>
                                                    <label for="accept_cat5_yes" class="control-label">
                                                        <input type="radio" name="accept_cat5" value="1" id="accept_cat5_yes"<?= !empty($is_mem_service->accept_cat)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="accept_cat5_no" class="control-label">
                                                        <input type="radio" name="accept_cat5" value="0" id="accept_cat5_no"<?= empty($is_mem_service->accept_cat)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li>
                                                <li>
                                                    <h5>Host puppies under 1 year old?</h5>
                                                    <label for="host_puppy_under_one5_yes" class="control-label">
                                                        <input type="radio" name="host_puppy_under_one5" value="1" id="host_puppy_under_one5_yes"<?= !empty($is_mem_service->host_puppy_under_one)?' checked="true"':''?><?= $disabled?>> Yes
                                                    </label>
                                                    <label for="host_puppy_under_one5_no" class="control-label">
                                                        <input type="radio" name="host_puppy_under_one5" value="0" id="host_puppy_under_one5_no"<?= empty($is_mem_service->host_puppy_under_one)?' checked="true"':''?><?= $disabled?>> No
                                                    </label>
                                                </li>
                                                 -->
                                                 <li>
                                                    <h5>What is the maximum distance you'll travel to get to a client's home?(Miles)</h5>
                                                    <input type="text" name="travel_radius5" id="travel_radius5" value="<?= $is_mem_service->travel_radius?>" class="form-control" placeholder="Miles"<?= $disabled?>>
                                                </li>
                                                 <li>
                                                    <h5>What times are you available for Drop in visits / Dog Walking on weekdays? <small class="color">(check all that apply)</small></h5>
                                                    <?php $available_times5 = @explode(',', $is_mem_service->available_times)?>
                                                    <div class="selectLst">
                                                        <label for="available_times5_6am-11am" class="control-label">
                                                            <input type="checkbox" value="6am-11am" id="available_times5_6am-11am"<?= in_array('6am-11am', $available_times5)?' checked="true"':''?><?= $disabled?>>6am-11am
                                                        </label>
                                                        <label for="available_times5_11am-3pm" class="control-label">
                                                            <input type="checkbox" value="11am-3pm" id="available_times5_11am-3pm"<?= in_array('11am-3pm', $available_times5)?' checked="true"':''?><?= $disabled?>>11am-3pm
                                                        </label>
                                                        <label for="available_times5_3pm-10pm" class="control-label">
                                                            <input type="checkbox" value="3pm-10pm" id="available_times5_3pm-10pm"<?= in_array('3pm-10pm', $available_times5)?' checked="true"':''?><?= $disabled?>>3pm-10pm
                                                        </label>
                                                        <label for="available_times5_10pm–1am" class="control-label">
                                                            <input type="checkbox" value="10pm–1am" id="available_times5_10pm–1am"<?= in_array('10pm–1am', $available_times5)?' checked="true"':''?><?= $disabled?>>10pm–1am
                                                        </label>
                                                        <input type="hidden" name="available_times5" id="available_times5" value="<?= $is_mem_service->available_times?>">
                                                    </div>
                                                </li>
                                                <li>
                                                    <h5>What is your Cancellation policy for <?= $service->title;?></h5>
                                                    <?php foreach ($policies as $key => $policy): ?>
                                                        <label for="cancellation_policy5<?= strtolower($policy->title)?>" class="control-label">
                                                            <input type="radio" name="cancellation_policy5" value="<?= strtolower($policy->title)?>" id="cancellation_policy5<?= strtolower($policy->title)?>" <?= $is_mem_service->cancellation_policy==strtolower($policy->title)?' checked="true"':''?>"><?= $policy->title?>
                                                        </label>
                                                    <?php endforeach ?>
                                                </li>
                                            </ul>
                                        <?php endif ?>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        </div>
                    </div>

                    <div class="clearfix"></div>

                    <div class="col-md-12">
                        <h3><i class="fa fa-lock"></i> Login Credentials</h3>
                        <hr class="hr-short">
                        <div class="form-group">
                            <div class="col-md-12">
                                <label class="control-label">Email <span class="symbol required">*</span></label>
                                <input type="text" name="mem_email" value="<?php if (isset($row->mem_email)) echo $row->mem_email; ?>"  class="form-control" required>
                            </div>
                        </div>
                        <?php $pswd = isset($row->mem_pswd) && $this->session->loged_in['admin_type']=='admin' ? doDecode($row->mem_pswd) : ''; ?>
                        <div class="form-group">
                            <div class="col-md-12">
                                <label class="control-label">Password </label>
                                <input type="text"  name="mem_pswd" value="<?= $pswd ?>" class="form-control" autocomplete="off" placeholder="password" <?php  if (empty($row)) echo 'required';  ?> >
                            </div>
                        </div>
                    </div>

                    <div class="clearfix"></div>
                    <div class="col-md-12">
                        <hr class="hr-short">
                        <div class="form-group text-right">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="fa fa-save"></i> Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <input type="file" id="uploadFile" name="uploadFile" accept="image/*" class="uploadFile" data-file="">
            <div class="clearfix"></div>
        </div>
        <script type="text/javascript">
            (function($){
                $(function() {

                    $(document).on('change', '.freeBathing', function(e){
                        let freeBathing = this.checked;
                        $(this).parents('li:first').find("input[type='text'].price").val('').prop('disabled', freeBathing);
                    });

                    $(document).on('click', '#delteVideo', function() {
                        $(this).parents("form:first").append('<input type="hidden" name="inspection_video" value="delete" />');
                        $(this).parents(".vdBlk:first").html('');
                    });

                    /*
                    $('.timepicker5').timepicker({
                        template: false,
                        showInputs: false,
                        defaultTime: false,
                        minuteStep: 5
                    });
                    */

                    $(document).on('change', 'input[name^="days"]', function(){
                        if(this.checked){
                            $(this).parents('div.dayLst').find('input[type="text"]').attr('disabled',false);
                        } else{
                            $(this).parents('div.dayLst').find('input[type="text"]').attr('disabled',true);
                        }
                    });

                    $(document).on('change','#mem_inspected',function() {
                        $(".inspctnPrv").toggleClass("hidden");
                    });

                    $(document).on('change','.srvcsBlk h4 > input[type="checkbox"]',function() {
                        let chkVl = !this.checked;
                        $(this).parents('.form-group').find('.prcBlk input, .qsnLst input').attr('disabled',chkVl);
                    });
                    $(document).on('change', '.selectLst > label input[type="checkbox"]', function() {
                        let checkbox = '';
                        /*if (this.checked && this.value=='none')
                            $(this).parents('.selectLst').find('input[type="checkbox"]').not($(this)).prop('checked', false);
                        else
                            $(this).parents('.selectLst').find('input[type="checkbox"]:last').prop('checked', false);*/

                        $(this).parents('.selectLst').find('input[type="checkbox"]:checked').each(function( index ) {
                            checkbox += $( this ).val() +',';
                        });
                        checkbox = checkbox.slice(0, -1);
                        $(this).parents('.selectLst').find('input[type="hidden"]').val(checkbox);
                    });
                    $(document).on('click','.deletePic',function() {
                        let image = $(this).data('image');
                        $('form').append('<input type="hidden" name="dlt_images[]" value="'+image+'">');
                        $(this).parents('.img-blk').remove();
                    })
                })
            }(jQuery))
        </script>
<?php else: ?>
    <?= showMsg(); ?>
    <?= getBredcrum(ADMIN, array('#' => 'Manage Sitters')); ?>
    <div class="row margin-bottom-10">
        <div class="col-md-6">
            <h2 class="no-margin"><i class="entypo-users"></i> Manage <strong>Sitters</strong></h2>
        </div>
        <div class="col-md-6 text-right">
            <?php if (is_admin()): ?>
                <a href="<?= site_url(ADMIN . '/sitters/marketing-csv-export'); ?>" target="_blank" class="btn btn-lg btn-primary"><i class="fa fa-download"></i> Marketing CSV Export</a>
                <a href="<?= site_url(ADMIN . '/sitters/csv-export'); ?>" target="_blank" class="btn btn-lg btn-primary"><i class="fa fa-download"></i> CSV Export</a>
            <?php endif ?>
            <a href="<?= site_url(ADMIN . '/sitters/manage'); ?>" class="btn btn-lg btn-primary"><i class="fa fa-plus-circle"></i> Add New</a>
        </div>
    </div>
    <table class="table table-bordered datatable" id="table-1">
        <thead>
            <tr>
                <th width="5%" class="text-center">Sr#</th>
                <th width="60px">Photo</th>
                <th width="20%">Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Package</th>
                <th>Last Login</th>
                <th width="8%" class="text-center">Deactivation</th>
                <th width="8%" class="text-center">Verified</th>
                <th width="8%" class="text-center">Status</th>
                <th width="12%" class="text-center">&nbsp;</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($rows) > 0): $count = 0; ?>
                <?php foreach ($rows as $row): ?>
                    <tr class="odd gradeX">
                        <td class="text-center"><?= ++$count; ?></td>
                        <td class="text-center">
                            <div class="icoRound">
                                <img src = "<?= get_image_src($row->mem_image,50,true); ?>" height = "60">
                            </div>
                        </td>
                        <td><b><a href="<?= profile_url($row->mem_id, $row->mem_fname . ' ' . $row->mem_lname)?>" target="_blank"><?= $row->mem_fname . ' ' . $row->mem_lname; ?></a></b></td>
                        <td><?= $row->mem_email; ?></td>
                        <td><?= $row->mem_phone; ?></td>
                        <td><?= get_pkg_name($row->mem_package_id); ?></td>
                        <td><?= format_date($row->mem_last_login,'M d Y h:i:s A'); ?></td>
                        <td class="text-center"><?= yes_no_status($row->mem_deactivate); ?></td>
                        <td class="text-center"><?= verified_status($row->mem_verified); ?></td>
                        <td class="text-center"><?= getStatus($row->mem_status); ?></td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown"> Action <span class="caret"></span></button>
                                <ul class="dropdown-menu dropdown-primary" role="menu">
                                    <?php if ($row->mem_status == '0'): ?>
                                        <li><a href="<?= site_url(ADMIN."/sitters/active/".$row->mem_id); ?>">Active</a></li>
                                    <?php else: ?>
                                        <li><a href="<?= site_url(ADMIN."/sitters/inactive/".$row->mem_id); ?>">Inactive</a></li>
                                    <?php endif; ?>

                                    <li><a href="<?= site_url(ADMIN."/sitters/manage/".$row->mem_id); ?>">Edit</a></li>
                                    <?php if(access(10)):?>
                                        <li><a href="<?= site_url(ADMIN."/sitters/delete/".$row->mem_id); ?>" onclick="return confirm('Are you sure?');">Delete</a></li>
                                    <?php endif?>
                                    <li class="divider"></li>
                                    <li><a href="<?= site_url(ADMIN.'/sitters/bank-accounts/'.$row->mem_id); ?>" >Bank Accounts</a></li>
                                    <!-- <li><a href="<?= site_url(ADMIN.'/sitters/transactions/'.$row->mem_id); ?>" >Transactions</a></li> -->
                                    <!-- <li><a href="<?= site_url(ADMIN.'/sitters/withdraws/'.$row->mem_id); ?>" >Withdraws</a></li> -->
                                    <!-- <li><a href="<?= site_url(ADMIN.'/sitters/chats/'.$row->mem_id); ?>" >Chats</a></li> -->
                                </ul>
                            </div>  
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
<?php endif; ?>