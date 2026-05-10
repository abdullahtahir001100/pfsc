<!doctype html>
<html>

    <head>
        <title>
            <?= !empty($site_content['page_title'])?$site_content['page_title'].' - ':'PFSC Safety - '?><?= $site_settings->site_name?>
        </title>
        <?php $this->load->view('includes/site-master'); ?>
    </head>

    <body id="home-page">
        <?php get_header(); ?>
        <main>


            <section id="safety" class="common safety-two">
                <div class="blocks company">
                    <div class="contain">
                        <div class="flexRow flex">
                            <div class="col col1">
                                <div class="ico"><img src="<?= get_site_image_src('images',$site_content['image1'])?>"
                                        alt=""></div>
                            </div>
                            <div class="col col2">
                                <div class="content">
                                    <h1 class="secHeading"><?= $site_content['first_heading']?></h1>
                                    <p class="pre"><?= $site_content['first_short_desc']?></p>
                                    <div class="txt">
                                        <?= $site_content['first_detail']?>
                                        <!-- <p><strong>COO</strong></p> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="blocks sample sec_back">
                    <div class="contain">
                        <div class="content text-center">
                            <h1 class="secHeading"><?= $site_content['second_heading']?></h1>
                        </div>
                        <ul class="lst flex">
                            <?php for($i=1;$i<=4;$i++):?>
                            <li>
                                <div class="inner">
                                    <div class="image"><img
                                            src="<?= get_site_image_src('images',$site_content['second_image'.$i])?>"
                                            alt=""></div>
                                    <div class="cntnt">
                                        <h3><?= $site_content['second_heading'.$i]?></h3>
                                        <p><?= $site_content['second_detail'.$i]?></p>
                                    </div>
                                </div>
                            </li>
                            <?php endfor?>
                        </ul>
                    </div>
                </div>
                <div class="blocks discover grid_main">
                    <div class="contain text-center">
                        <div class="content">
                            <h1 class="secHeading"><?= $site_content['third_heading']?></h1>
                        </div>
                        <div class="flex">
                            <div class="col col1">
                                <div class="image">
                                    <img src="<?= base_url('assets/images/press-3.jpeg')?>" alt="">
                                </div>
                            </div>
                            <div class="col col2">
                                <div class="inner-1">
                                    <ul class="lst flex">
                                        <?php for($i=1;$i<=4;$i++):?>
                                        <li>
                                            <div class="inner">
                                                <div class="icons"><img
                                                        src="<?= get_site_image_src('images',$site_content['third_image'.$i])?>"
                                                        alt=""></div>
                                                <p><?= $site_content['third_text'.$i]?></p>
                                            </div>
                                        </li>
                                        <?php endfor?>
                                    </ul>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="blocks listing sec_reserve">
                    <div class="contain">
                        <div class="flexRow flex">
                            <div class="col">
                                <div class="inBlk">
                                    <div class="image">
                                        <img src="<?= base_url('assets/images/res-1.jpg')?>" alt="">
                                    </div>
                                    <?= $site_content['fourth_left']?>
                                    <a href="<?= site_url('guarantee')?>" class="learnBtn">Learn more <i
                                            class="fi-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="col">
                                <div class="inBlk">
                                    <div class="image">
                                        <img src="<?= base_url('assets/images/res-2.jpg')?>" alt="">
                                    </div>
                                    <?= $site_content['fourth_right']?>
                                    <a href="<?= site_url('reservation-protection')?>" class="learnBtn">Learn more <i
                                            class="fi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- safety -->


        </main>
        <?php $this->load->view('includes/footer');?>
    </body>

</html>