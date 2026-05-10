<?php if ($this->uri->segment(3) == 'manage'): ?>
    <?= showMsg(); ?>
    <?= getBredcrum(ADMIN, array('#' => 'Add/Update Pet Owner')); ?>
    <div class="row margin-bottom-10">
        <div class="col-md-6">
            <h2 class="no-margin"><i class="entypo-users"></i> Add/Update <strong>Pet Owner</strong></h2>
        </div>
        <div class="col-md-6 text-right">
            <a href="<?= site_url(ADMIN . '/owners'); ?>" class="btn btn-lg btn-default"><i class="fa fa-arrow-left"></i> Cancel</a>
        </div>
    </div>
    <div>
        <hr>
        <div class="row col-md-12">
            <form action=""  role="form" class="form-horizontal" method="post" enctype="multipart/form-data">

                <div class="col-md-6">
                    <h3><i class="fa fa-bars"></i> Profile Detail</h3>
                    <hr class="hr-short">
                    <?php if (isset($row)):?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-condensed">
                                <tbody>
                                    <tr>
                                        <th>Member Since:</th>
                                        <td><?= format_date($row->mem_date); ?></td>
                                        <th>Last Login:</th>
                                        <td><?= format_date($row->mem_last_login, 'M d Y h:i:s A'); ?></td>
                                    </tr>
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
                            <label class="control-label"> First Name <span class="symbol required">*</span></label>
                            <input type="text" name="mem_fname" value="<?php if (isset($row->mem_fname)) echo $row->mem_fname; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label"> Last Name <span class="symbol required">*</span></label>
                            <input type="text" name="mem_lname" value="<?php if (isset($row->mem_lname)) echo $row->mem_lname; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_company"> Company (optional) </label>
                            <input type="text" name="mem_company" id="mem_company" value="<?= ($row->mem_company?$row->mem_company:'')?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label"> Phone Number <span class="symbol required">*</span></label>
                            <input type="text" name="mem_phone" value="<?php if (isset($row->mem_phone)) echo $row->mem_phone; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_address1"> Address 1 <span class="symbol required">*</span></label>
                            <input type="text" name="mem_address1" id="mem_address1" value="<?php if (isset($row->mem_address1)) echo $row->mem_address1; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_address2"> Address 2</label>
                            <input type="text" name="mem_address2" id="mem_address2" value="<?php if (isset($row->mem_address2)) echo $row->mem_address2; ?>" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label"> City <span class="symbol required">*</span></label>
                            <input type="text" name="mem_city" value="<?php if (isset($row->mem_city)) echo $row->mem_city; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_state"> State <span class="symbol required">*</span></label>
                            <select id="mem_state" name="mem_state" class="form-control" required="">
                                <option value="">Please select State</option>
                                <?= get_states_options('code', $row->mem_state)?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label"> Zip Code <span class="symbol required">*</span></label>
                            <input type="text" name="mem_zip" value="<?php if (isset($row->mem_zip)) echo $row->mem_zip; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-12">
                            <label class="control-label" for="mem_country_id"> Country <span class="symbol required">*</span></label>
                            <select id="mem_country_id" name="mem_country_id" class="form-control" required="">
                                <option value="">Please select Country</option>
                                <?= get_countries_options('id',$row->mem_country_id);?>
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
                </div>    
                <div class="col-md-6">

                    <div class="col-md-12">
                        <h3><i class="fa fa-bars"></i> Account Detail</h3>
                        <hr class="hr-short">
                        <div class="form-group">
                            <div class="col-md-4">
                                <label class="control-label"> Account Status</label>
                                <select name="mem_status" id="mem_status" class="form-control">
                                    <option value="0" <?= isset($row->mem_status) && '0' == $row->mem_status?' selected':''?>>InActive</option>
                                    <option value="1" <?= isset($row->mem_status) && '1' == $row->mem_status ? ' selected':''?>>Active</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="control-label"> Email Verified</label>
                                <select name="mem_verified" id="mem_verified" class="form-control">
                                    <option value="0" <?= isset($row->mem_verified) && '0' == $row->mem_verified ? ' selected':''?>>No</option>
                                    <option value="1" <?= isset($row->mem_verified) && '1' == $row->mem_verified ? ' selected':''?>>Yes</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="control-label"> Phone Verified</label>
                                <select name="mem_phone_verified" id="mem_phone_verified" class="form-control">
                                    <option value="0"<?= isset($row->mem_phone_verified) && '0' == $row->mem_phone_verified?' selected':''?>>No</option>
                                    <option value="1" <?= isset($row->mem_phone_verified) && '1' == $row->mem_phone_verified?' selected':''?>>Yes</option>
                                </select>
                            </div>
                        </div>
                        <!-- <div class="form-group">
                            <div class="col-md-12">
                                <label class="control-label"> Gender </label>
                                <select id="mem_sex" name="mem_sex" class="form-control">
                                    <option value="" text="Gender">Gender</option>
                                    <option value="male" <?= $row->mem_sex=='male'?'selected':''?>>Male</option>
                                    <option value="female" <?= $row->mem_sex=='female'?'selected':''?>>Female</option>
                                    <option value="other" <?= $row->mem_sex=='other'?'selected':''?>>Other</option>
                                </select>
                            </div>
                        </div> -->
                    </div>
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
<?php else: ?>
    <?= showMsg(); ?>
    <?= getBredcrum(ADMIN, array('#' => 'Manage Pet Owners')); ?>
    <div class="row margin-bottom-10">
        <div class="col-md-6">
            <h2 class="no-margin"><i class="entypo-users"></i> Manage <strong>Pet Owners</strong></h2>
        </div>
        <div class="col-md-6 text-right">
            <?php if (is_admin()): ?>
                <a href="<?= site_url(ADMIN . '/owners/marketing-csv-export'); ?>" target="_blank" class="btn btn-lg btn-primary"><i class="fa fa-download"></i> Marketing CSV Export</a>
                <a href="<?= site_url(ADMIN . '/owners/csv-export'); ?>" target="_blank" class="btn btn-lg btn-primary"><i class="fa fa-download"></i> CSV Export</a>
            <?php endif ?>
            <a href="<?= site_url(ADMIN . '/owners/manage'); ?>" class="btn btn-lg btn-primary"><i class="fa fa-plus-circle"></i> Add New</a>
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
                                <img src = "<?= get_image_src($row->mem_image,50,true); ?>" height = "60" loading="lazy">
                            </div>
                        </td>
                        <td><b><?= $row->mem_fname . ' ' . $row->mem_lname; ?></b></td>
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
                                        <li><a href="<?= site_url(ADMIN); ?>/owners/active/<?= $row->mem_id; ?>">Active</a></li>
                                        <?php else: ?>
                                            <li><a href="<?= site_url(ADMIN); ?>/owners/inactive/<?= $row->mem_id; ?>">Inactive</a></li>
                                        <?php endif; ?>

                                        <li><a href="<?= site_url(ADMIN); ?>/owners/manage/<?= $row->mem_id; ?>">Edit</a></li>
                                        <li><a href="<?= site_url(ADMIN); ?>/owners/delete/<?= $row->mem_id; ?>" onclick="return confirm('Are you sure?');">Delete</a></li>
                                    <li class="divider"></li>
                                    <!-- <li><a href="<?= site_url(ADMIN.'/owners/comics/'.$row->mem_id); ?>" >Comics</a></li>
                                    <li><a href="<?= site_url(ADMIN.'/owners/novels/'.$row->mem_id); ?>" >Novels</a></li>
                                    <li><a href="<?= site_url(ADMIN.'/owners/transactions/'.$row->mem_id); ?>" >Transactions</a></li>
                                    <li><a href="<?= site_url(ADMIN.'/owners/withdraws/'.$row->mem_id); ?>" >Withdraws</a></li> -->
                                    <li><a href="<?= site_url(ADMIN.'/owners/payment-methods/'.$row->mem_id); ?>" >Payment Methods</a></li>
                                    <!-- <li><a href="<?= site_url(ADMIN.'/owners/chats/'.$row->mem_id); ?>" >Chats</a></li> -->
                                </ul>
                            </div>  
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
<?php endif; ?>