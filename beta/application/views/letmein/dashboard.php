
<div class="row">
    <?php if(access(1)):?>
    <div class="col-md-3 col-sm-3 col-xs-6">
        <a href="<?= site_url(ADMIN.'/owners') ?>">
            <div class="tile-stats tile-white">
                <div class="icon"><i class="entypo-user"></i></div>
                <div class="num" data-start="0" data-end="<?=$total_owners?>" data-postfix="" data-duration="1500" data-delay="0"><?=$total_owners?></div>
                <h3>Total Pet Owners </h3>
                <p>Total Pet Owners in our website </p>
            </div>
        </a>
    </div>
    <?php endif?>
    <?php if(access(2)):?>
    <div class="col-md-3 col-sm-3 col-xs-6">
        <a href="<?= site_url(ADMIN.'/sitters') ?>">
            <div class="tile-stats tile-green">
                <div class="icon"><i class="entypo-user"></i></div>
                <div class="num" data-start="0" data-end="<?=$total_sitters?>" data-postfix="" data-duration="1500" data-delay="0"><?=$total_sitters?></div>
                <h3>Total Pet Sitters </h3>
                <p>Total Pet Sitters in our website </p>
            </div>
        </a>
    </div>
    <?php endif?>
    <?php if(is_admin()):?>
    <div class="col-md-3 col-sm-3 col-xs-6">
        <a href="<?= site_url(ADMIN.'/sitter-applications') ?>">
            <div class="tile-stats tile-orange">
                <div class="icon"><i class="entypo-user"></i></div>
                <div class="num" data-start="0" data-end="<?=$total_applications?>" data-postfix="" data-duration="1500" data-delay="0"><?=$total_applications?></div>
                <h3>Total Sitter Applications </h3>
                <p>Total Sitter Applications in our website </p>
            </div>
        </a>
    </div>
    <?php endif?>
    <?php if(is_admin()):?>
    <div class="col-md-3 col-sm-3 col-xs-6">
        <a href="<?= site_url(ADMIN.'/sitters/sitter-registrations') ?>">
            <div class="tile-stats tile-red">
                <div class="icon"><i class="entypo-user"></i></div>
                <div class="num" data-start="0" data-end="<?=$total_sitter_regs?>" data-postfix="" data-duration="1500" data-delay="0"><?=$total_sitter_regs?></div>
                <h3>Total Sitter Registrations </h3>
                <p>Total Sitter Registrations in our website </p>
            </div>
        </a>
    </div>
    <?php endif?>
</div>
<div class="row">
    <?php if(is_admin()):?>
    <div class="col-md-3 col-sm-3 col-xs-6">
        <a href="<?= site_url(ADMIN.'/settings') ?>">
            <div class="tile-stats tile-black">
                <div class="icon"><i class="fa fa-cogs"></i></div>
                <div class="num" data-start="0" data-end="0" data-postfix="" data-duration="1500" data-delay="1800"> Settings</div>

                <h3>Change Settings</h3>
                <p>on our site right now.</p>
            </div>
        </a>		
    </div>
    <?php endif?>
</div>
