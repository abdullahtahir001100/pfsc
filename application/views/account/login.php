<!doctype html>
<html>
<head>
    <title><?= !empty($site_content['page_title'])?$site_content['page_title'].' - ':'Login - '?><?= $site_settings->site_name?></title>
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
    <?php $this->load->view('includes/header'); ?>
    <script type="text/javascript" src="<?= base_url('assets/js/social-login.js?v-'.$site_settings->site_version)?>"></script>
    <div id="fb-root"></div>
<main>


<section id="logOn">
    <!-- <div class="topHead">
        <div class="contain-fluid">
            <div class="logo ease">
                <a href="index.php"><img src="images/logo.svg" alt=""></a>
            </div>
            <div class="navLnk">
                <span>Don't have an account?</span>
                <a href="signup.php" class="webBtn colorBtn">Sign up</a>
            </div>
        </div>
    </div> -->
    <div class="image"><img src="<?= SITE_IMAGES.'images/'.$site_content['image']?>" alt=""></div>
    <div class="logBlk">
        <div class="inside">
            <form action="" method="post" autocomplete="off" class="frmAjax" id="frmLogin">
                <h2><?= $site_content['heading']?></h2>
                <p class="pre"><?= $site_content['short_desc']?></p>
                <div class="txtGrp">
                    <input type="email" id="email" name="email" class="txtBox" placeholder="Email Address" autofocus>
                </div>
                <div class="txtGrp">
                    <input type="password" id="password" name="password" class="txtBox" placeholder="Password">
                </div>
                <div class="rememberMe">
                    <div class="lblBtn pull-left">
                        <input type="checkbox" name="remeberMe" id="rememberMe">
                        <label for="rememberMe">Remember me</label>
                    </div>
                    <a href="<?= site_url('forgot-password')?>" id="pass" class="pull-right color">Forgot Password ?</a>
                    <div class="clearfix"></div>
                </div>
                <div class="bTn text-center">
                    <button type="submit" class="webBtn colorBtn">Login to your account <i class="spinner hidden"></i></button>
                </div>
                <div class="alertMsg" style="display:none"></div>
                <div class="oRLine"><span>OR</span></div>
                <div class="bTn socialLnks text-center">
                    <!-- <a href="<?= site_url('facebook-login'); ?>" class="webBtn facebookBtn"><i class="fi-facebook-square"></i>Sign in with Facebook</a> -->

                    <div class="fb-login-button" data-size="large" data-button-type="" data-layout="" data-auto-logout-link="false" data-use-continue-as="" data-width="" data-scope="public_profile, email" onlogin="checkLoginState();"></div>
                    
                    <a href="<?= site_url('google-login'); ?>" class="webBtn googleBtn"><i class="fi-google"></i>Sign in with Google</a>
                </div>
                
            </form>
        </div>
    </div>
</section>
<!-- logOn -->


<!-- Main Js -->
<script type="text/javascript" src="<?= base_url('assets/js/custom-validation.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('assets/js/main.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('assets/js/custom.js') ?>"></script>
<?php //require_once('includes/footer.php');?>
</main>
</body>
</html>