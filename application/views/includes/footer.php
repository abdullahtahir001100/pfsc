<footer>
    <!-- <div class="shape">
        <img src="<?= base_url('assets/images/white_top_wave_01.png')?>" alt="">
    </div> -->
    <div class="contain">
        <div class="flexRow flex">
            <div class="col">
                <div class="logo">
                    <a href="<?= site_url()?>"><img
                            src="<?= SITE_IMAGES.'/images/'.$site_settings->site_logo.'?v-'.$site_settings->site_version?>"
                            alt="<?= $site_settings->site_name?>"></a>
                </div>
                <!-- <h4>About PFSC</h4> -->
                <p class="pre"><?= $site_settings->site_about ?> <a href="<?= site_url('about-us')?>" class="semi">Learn
                        More</a></p>
            </div>
            <div class="col">
                <h4>About PetPalCare</h4>
                <ul class="lst">
                    <li><a href="<?= site_url('services')?>">Services</a></li>
                    <li><a href="<?= site_url('become-pet-sitter')?>">Become a Sitter</a></li>
                    <li><a href="<?= site_url('safety')?>">Safety</a></li>
                    <li><a href="<?= site_url('guarantee')?>">PetPalCare Guarantee</a></li>
                    <li><a href="<?= site_url('reservation-protection')?>">Reservation Protection</a></li>
                </ul>
            </div>
            <div class="col">
                <h4>Learn More!</h4>
                <ul class="lst">
                    <li><a href="<?= site_url('blog')?>">Our Blog</a></li>
                    <li><a href="<?= site_url('press')?>">Press</a></li>
                    <li><a href="<?= site_url('sitter-resources')?>">Sitter Resources</a></li>
                    <li><a href="<?= site_url('advertise')?>">Advertise with us</a></li>
                </ul>
            </div>
            <div class="col">
                <h4>Need Help?</h4>
                <ul class="lst">
                    <li><a href="<?= site_url('help')?>">Help Center!</a></li>
                    <li><a href="<?= site_url('contact-us')?>">Contact us</a></li>
                </ul>
            </div>
            <div class="col">
                <!-- <h4><?= getPref('newsletter','pref_title')?></h4> -->
                <h4>Sign up to get updates, exclusive offers, event notifications, and lots more!</h4>
                <form action="<?= site_url('newsletter')?>" method="post" autocomplete="off" class="frmAjax">
                    <!-- <label for="email"><?= getPref('newsletter','pref_detail')?></label> -->
                    <div class="alertMsg" style="display:none"></div>
                    <div class="inside">
                        <input type="email" name="email" id="email" class="txtBox"
                            placeholder="Enter your email address" required="">
                        <button type="submit" class="webBtn colorBtn lgBtn">Subscribe! <i
                                class="spinner hidden"></i></button>
                    </div>
                    <label for="email">By providing my e-mail address, I consent to receive marketing communications
                        from PetPalCare and its affiliates.</label>
                </form>
                <h4>Follow us</h4>
                <ul class="social flex">
                    <?php if($site_settings->site_facebook!=''):?>
                    <li><a href="<?= $site_settings->site_facebook ?>" target="_blank" class="facebook"><i
                                class="fi-facebook-square"></i></a></li>
                    <?php endif?>
                    <?php if($site_settings->site_twitter!=''):?>
                    <li><a href="<?= $site_settings->site_twitter ?>" target="_blank" class="twitter"><i
                                class="fi-twitter-square"></i></a></li>
                    <?php endif?>
                    <?php if($site_settings->site_instagram!=''):?>
                    <li><a href="<?= $site_settings->site_instagram ?>" target="_blank" class="instagram"><i
                                class="fi-instagram"></i></a></li>
                    <?php endif?>
                    <?php if($site_settings->site_youtube!=''):?>
                    <li><a href="<?= $site_settings->site_youtube ?>" target="_blank" class="youtube"><i
                                class="fi-youtube"></i></a></li>
                    <?php endif?>
                </ul>
            </div>
        </div>
    </div>
    <div class="copyright relative">
        <div class="contain">
            <div class="inner semi">
                <p>Copyright © <?= $site_settings->site_copyright ?> <a
                        href="<?= site_url()?>"><?= $site_settings->site_name?>.</a></p>
                <ul class="list relative">
                    <li><a href="<?= site_url('cookie-policy')?>">Cookie Policy</a></li>
                    <li><a href="<?= site_url('privacy-policy')?>">Privacy Policy</a></li>
                    <li><a href="<?= site_url('terms-conditions')?>">Terms & Conditions</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<!-- footer -->

<!-- Main Js -->
<script type="text/javascript" src="<?= base_url('assets/js/main.js?v-'.$site_settings->site_version)?>"></script>
<script type="text/javascript" src="<?= base_url('assets/js/custom-validation.js?v-'.$site_settings->site_version) ?>">
</script>
<script type="text/javascript" src="<?= base_url('assets/js/custom.js?v-'.$site_settings->site_version) ?>"></script>
<?php if (!in_array($page, ['messages', 'profile'])): ?>
<!-- Start of puppyfriendssocialclub Zendesk Widget script -->
<!-- <script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=7b9aa662-8391-4d5c-bdcd-6448cea32c37"> </script> -->
<!-- End of puppyfriendssocialclub Zendesk Widget script -->
<script type="text/javascript" src='https://home-c7.incontact.com/inContact/ChatClient/js/embed.min.js'></script>
<script type="text/javascript">
icPatronChat.init({
    serverHost: 'https://home-c7.incontact.com',
    bus_no: 4593271,
    poc: '7cf8b1f4-74b6-488c-a17d-d652038db5e7',
    params: ['FirstName', 'Last Name', 'first.last@company.com', 555 - 555 - 5555]
});
</script>
<?php endif ?>