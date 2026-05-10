<!doctype html>
<html>
<head>
<title>Invite a Friend – <?= $site_settings->site_name?></title>
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
<?php get_header(); ?>
<main>


<section id="dash">
    <div id="inviteFrnd">
    	<div class="contain">
            <div class="head">
                <h1 class="secHeading">Invite a Friend</h1>
            </div>
            <form action="" method="post">
                <div class="blk">
                    <div class="image"><img src="<?= base_url('assets/images/cartoon.svg')?>" alt=""></div>
                    <div class="refLnk relative">
                        <input type="text" name="" id="" class="txtBox" placeholder="Add friends Email addresses, separated by commas">
                        <button type="submit" class="webBtn colorBtn">Send</button>
                    </div>
                </div>
            </form>
    	</div>
    </div>
</section>
<!-- dash -->


</main>
<?php $this->load->view('includes/footer');?>
</body>
</html>