<!doctype html>
<html>

    <head>
        <title>
            <?= !empty($site_content['page_title'])?$site_content['page_title'].' - ':'Advertise with us - '?><?= $site_settings->site_name?>
        </title>
        <?php $this->load->view('includes/site-master'); ?>
    </head>

    <body id="home-page">
        <?php get_header(); ?>
        <main>


            <section id="panaflex" class="common sec_panaflex">
                <div class="blocks company">
                    <div class="contain">
                        <div class="flexRow flex">
                            <div class="col col1">
                                <div class="image"><img src="<?= get_site_image_src('images',$site_content['image1'])?>"
                                        alt=""></div>
                            </div>
                            <div class="col col2">
                                <div class="content">
                                    <h1 class="secHeading"><?= $site_content['first_heading']?></h1>
                                    <p class="pre"><?= $site_content['first_detail']?></p>
                                    <div class="bTn"><a href="<?= site_url('contact-us')?>"
                                            class="webBtn colorBtn"><?= $site_content['first_btn_text']?> <i
                                                class="fi-arrow-right"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="blocks strip text-center">
                    <div class="contain">
                        <p><?= $site_content['second_detail']?></p>
                    </div>
                </div>
                <div class="blocks listing text-center sec_story-icon">
                    <div class="contain">
                        <ul class="lst flex">
                            <li>
                                <div class="inner">
                                    <div class="image">
                                        <img src="<?= base_url('assets/images/story-1.jpeg')?>" alt="">
                                        <div class="cntnt">
                                            <h3><?= $site_content['third_heading1']?></h3>
                                            <p><?= $site_content['third_detail1']?></p>
                                        </div>
                                    </div>
                                    <!-- <div class="icon"><i class="fa fa-book"></i></div> -->

                                </div>
                            </li>
                            <li>
                                <div class="inner">
                                    <div class="image">
                                        <img src="<?= base_url('assets/images/story-2.jpeg')?>" alt="">
                                        <div class="cntnt">
                                            <h3><?= $site_content['third_heading2']?></h3>
                                            <p><?= $site_content['third_detail2']?></p>
                                        </div>
                                    </div>

                                </div>
                            </li>
                            <li>
                                <div class="inner">
                                    <!-- <div class="icon"><i class="fa fa-shopping-basket"></i></div> -->
                                    <div class="image">
                                        <img src="<?= base_url('assets/images/story-3.jpeg')?>" alt="">
                                        <div class="cntnt">
                                            <h3><?= $site_content['third_heading3']?></h3>
                                            <p><?= $site_content['third_detail3']?></p>
                                        </div>
                                    </div>

                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="blocks audience">
                    <div class="contain">
                        <div class="outer">
                            <div class="image"><img src="<?= get_site_image_src('images',$site_content['image2'])?>"
                                    alt=""></div>
                            <div class="content">
                                <div class="txt">
                                    <h1 class="secHeading"><?= $site_content['fourth_heading']?></h1>
                                    <p class="pre"><?= $site_content['fourth_detail']?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="blocks circles">
                    <div class="contain">
                        <ul class="lst flex">
                            <li>
                                <div class="inner">
                                    <div class="icon"><i class="fi-paw"></i></div>
                                    <div class="cntnt">
                                        <h4><?= $site_content['fifth_heading1']?></h4>
                                        <p><?= $site_content['fifth_detail1']?></p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner">
                                    <div class="icon"><i class="fi-money"></i></div>
                                    <div class="cntnt">
                                        <h4><?= $site_content['fifth_heading2']?></h4>
                                        <p><?= $site_content['fifth_detail2']?></p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner">
                                    <div class="icon"><i class="fi-key"></i></div>
                                    <div class="cntnt">
                                        <h4><?= $site_content['fifth_heading3']?></h4>
                                        <p><?= $site_content['fifth_detail3']?></p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner">
                                    <div class="icon"><i class="fi-graduation-hat"></i></div>
                                    <div class="cntnt">
                                        <h4><?= $site_content['fifth_heading4']?></h4>
                                        <p><?= $site_content['fifth_detail4']?></p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner">
                                    <div class="icon"><i class="fi-women"></i></div>
                                    <div class="cntnt">
                                        <h4><?= $site_content['fifth_heading5']?></h4>
                                        <p><?= $site_content['fifth_detail5']?></p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner">
                                    <div class="icon"><i class="fi-cart"></i></div>
                                    <div class="cntnt">
                                        <h4><?= $site_content['fifth_heading6']?></h4>
                                        <p><?= $site_content['fifth_detail6']?></p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="blocks pitch sec_cta">
                    <div class="shape"> <img src="<?= base_url('assets/images/dog_cta.png')?>" alt=""></div>
                    <div class="contain text-center">
                        <div class="content">
                            <h1 class="secHeading"><?= $site_content['sixth_heading'] ?></h1>
                            <div class="bTn">
                                <a href="mailto:<?= $site_settings->site_email ?>"
                                    class="webBtn"><?= $site_content['sixth_btn1_text'] ?></a>
                                <a href="<?= site_url('contact-us')?>"
                                    class="webBtn colorBtn"><?= $site_content['sixth_btn2_text'] ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- panaflex -->


        </main>
        <?php $this->load->view('includes/footer');?>
    </body>

</html>