<header class="ease">
    <div class="contain-fluid">
        <div class="logo ease">
            <a href="<?= site_url()?>"><img src="<?= SITE_IMAGES.'/images/'.$site_settings->site_logo.'?v-'.$site_settings->site_version?>" alt="<?= $site_settings->site_name?>"></a>
        </div>
        <div class="toggle"><span></span></div>
        <nav class="ease">
            <ul id="nav">
                <li class="<?php if($page=="search"){echo 'active';} ?>">
                    <a href="<?= site_url('search') ?>">Search Sitters</a>
                </li>
                <li class="<?php if($page=="become-pet-sitter"){echo 'active';} ?> btnLi">
                    <a href="<?= site_url('become-pet-sitter')?>">Become Pet Sitter</a>
                </li>
                <li class="<?php if($page=="services"){echo 'active';} ?>">
                    <a href="<?= site_url('services') ?>">Our Services</a>
                </li>
            </ul>
            <ul id="logged">
                <li class="<?php if($page=="login"){echo 'active';} ?>">
                    <a href="<?= site_url('login') ?>">Log in</a>
                </li>
                <li class="<?php if($page=="signup"){echo 'active';} ?>">
                    <a href="<?= site_url('signup')?>">Sign up</a>
                </li>
                <li class="<?php if($page=="help"){echo 'active';} ?>">
                    <a href="<?= site_url('help') ?>">Help</a>
                </li>
            </ul>
        </nav>
    </div>
</header>
<!-- header -->


<div class="upperlay"></div>
<!-- <div id="pageloader">
    <span class="loader"></span>
</div> -->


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
    });
</script>
