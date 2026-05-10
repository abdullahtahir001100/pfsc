<!doctype html>
<html>
<head>
<title>Invite a Friend - <?= $site_settings->site_name?></title>
<?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
<?php get_header(); ?>
<main>


<section id="dash">
    <div class="contain">
        <div id="inviteFrnd">
            <div class="blk">
                <div class="_header">
                    <h3>Invite a Friend</h3>
                </div>
                <form action="" method="post" autocomplete="off" class="frmAjax" id="frmInvtFrnd">
                    <div class="formBlk text-center">
                        <div class="image"><img src="<?= base_url('assets/images/cartoon.svg')?>" alt=""></div>
                        <h4>Refer a friend, and Get $20 credit</h4>
                        <p>Recieve $20 credit when a friend signs up using your referral code/link and completes their profile.</p>
                        <h5>Share your link</h5>
                        <div class="refLnk relative">
                            <input type="text" name="" id="" class="txtBox" value="<?= site_url('referral-signup/'.$mem_data->mem_referral_code) ?>" disabled="">
                            <button type="button" class="webBtn colorBtn cpyLink" data-clipboard-text="<?= site_url('referral-signup/'.$mem_data->mem_referral_code) ?>">Copy </button>
                        </div>
                    </div>
                    <hr>
                    <div class="formBlk text-center">
                        <h5>Invite via Email</h5>
                        <p>We will send your friends an email with your link.</p>
                        <div class="refLnk relative">
                            <input type="text" name="emails" id="emails" class="txtBox" placeholder="Add friends Email addresses, separated by commas">
                            <button type="submit" class="webBtn colorBtn">Send <i class="spinner hidden"></i></button>
                        </div>
                    </div>
                    <div class="alertMsg" style="display:none"></div>
                </form>
            </div>
        </div>
    </div>
</section>
<!-- dash -->


<!-- Clipboard Js -->
<script type="text/javascript" src="<?= base_url('assets/js/clipboard.min.js') ?>"></script>
<script type="text/javascript">
    $(function () {
        let clipboard = new ClipboardJS('.cpyLink');
        clipboard.on('success', function(e) {
            $(e.trigger).addClass('copied');
            setTimeout(function(){
                $('.cpyLink').removeClass('copied');
            },1500)
        });
    });
</script>
</main>
<?php $this->load->view('includes/footer');?>
</body>
</html>