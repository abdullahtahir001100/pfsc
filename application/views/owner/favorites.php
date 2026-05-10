<!doctype html>
<html>
<head>
<title>Favorites – <?= $site_settings->site_name?></title>
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
<?php get_header(); ?>
<main>


<section id="dash">
    <div id="favorites">
        <div class="contain">
            <h1 class="secHeading">Favorites</h1>
            <div class="flexRow flex">
                <?php if (count($rows) < 1): ?>
                    <div class="col">
                        <div class="srchItm">
                            <div class="txt">
                                Nothing in favorite
                            </div>
                        </div>
                    </div>
                <?php endif ?>
                <?php foreach ($rows as $key => $row): ?>
                    <div class="col">
                        <div class="srchItm">
                            <div class="icoBlk">
                                <div class="ico"><img src="<?= get_image_src($row->mem_image, '150', true) ?>" alt=""></div>
                                <div class="rateBlk">
                                    <div class="rating"><div class="rateYo" data-rateyo-rating="<?= round($row->mem_avg_rating, 1) ?>" data-rateyo-read-only="true"></div></div>
                                </div>
                            </div>
                            <div class="txt">
                                <h2>
                                    <?= format_name($row->mem_fname, $row->mem_lname)?>
                                    <?php if(!empty($row->mem_bg_check)) :?>
                                        <span class="bg_check"><em><strong><?= $this->data['site_settings']->site_background_check_heading ?></strong><?= $this->data['site_settings']->site_background_check_txt ?></em></span>
                                    <?php endif?>
                                    <?php if(!empty($row->membership)) :?>
                                        <span class="mem_check"><em><strong><?= $this->data['site_settings']->site_membership_approved_heading ?></strong><?= $this->data['site_settings']->site_membership_approved_txt ?></em></span>
                                    <?php endif?>
                                    <?php if(!empty($row->mem_inspected)) :?>
                                        <span class="home_inspect"><em><strong><?= $this->data['site_settings']->site_home_inspected_heading ?></strong><?= $this->data['site_settings']->site_home_inspected_txt ?></em></span>
                                    <?php endif?>
                                </h2>
                                <div class="slogan"><?= $row->mem_profile_heading ?></div>
                                <div class="locate"><?= $row->mem_city ?>, <?= $row->mem_state ?>, <?= $row->mem_zip ?></div>
                                <?= favorite_btn($row->mem_id, 'sitter') ?>
                                <p><?= short_text($row->mem_about) ?></p>
                            </div>
                            <a href="<?= profile_url($row->mem_id, $row->mem_fname .' '. $row->mem_lname) ?>" target="_blank"></a>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</section>
<!-- dash -->


</main>
<?php $this->load->view('includes/footer');?>
</body>
</html>