<!doctype html>
<html>

    <head>
        <title>
            <?= !empty($site_content['page_title'])?$site_content['page_title'].' - ':'Blog Articles - '?><?= $site_settings->site_name?>
        </title>
        <?php $this->load->view('includes/site-master'); ?>
    </head>

    <body id="home-page">
        <?php get_header(); ?>
        <main>


            <!-- <section id="blog" class="common">
                <div class="contain">
                    <h1 class="secHeading"><?= $site_content['heading']?></h1>
                    <div class="flexRow flex">
                        <div class="col col1">
                            <ul class="lst flex">
                                <?php foreach ($rows as $key => $blog): ?>
                                <li>
                                    <div class="newsBlk">
                                        <div class="image"><a
                                                href="<?= site_url('blog-detail/'.$blog->id.'/'.$blog->slug)?>"
                                                style="display: block;"><img
                                                    src="<?=  get_site_image_src("blog",$blog->image,'300p_'); ?>"
                                                    alt=""></a></div>
                                        <div class="cntnt">
                                            <div class="date"><?= format_date($blog->date)?></div>
                                            <h2><a
                                                    href="<?= site_url('blog-detail/'.$blog->id.'/'.$blog->slug)?>"><?= $blog->title?></a>
                                            </h2>
                                            <p><?= short_text($blog->detail)?></p>
                                            <a href="<?= site_url('blog-detail/'.$blog->id.'/'.$blog->slug)?>"
                                                class="learnBtn">Learn more <i class="fi-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </li>
                                <?php endforeach?>
                            </ul>

                        </div>
                        <?php $this->load->view('includes/blog-right');?>
                    </div>
                </div>
            </section> -->
            <!-- blog -->
            <div class="sec_new_blog common">
                <div class="sec_heading">
                    <h2>Blog Articles</h2>
                </div>
                <div class="contain">
                    <div class="flex">
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img src="<?= base_url('assets/images/blog-3.jpeg')?>" alt="">
                                </div>
                                <div class="content">
                                    <div class="dateL">
                                        <div class="action">
                                            <p>PetPalCare</p>
                                        </div>
                                        <div class="date_it">
                                            <p>09 Sep, 2023</p>
                                        </div>
                                    </div>
                                    <div class="bottom">
                                        <h4>ATL Launch Recap!</h4>
                                        <p>The importance of healthy and nutritious food is undeniable when it comes to
                                            our health. Same goes for the health of your pooch. A balanced, nutrit...
                                        </p>
                                        <div class="cta">
                                            <a href="">Learn More <i class="fi-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img src="<?= base_url('assets/images/blog-1.jpeg')?>" alt="">
                                </div>
                                <div class="content">
                                    <div class="dateL">
                                        <div class="action">
                                            <p>PetPalCare</p>
                                        </div>
                                        <div class="date_it">
                                            <p>09 Sep, 2023</p>
                                        </div>
                                    </div>
                                    <div class="bottom">
                                        <h4>ATL Launch Recap!</h4>
                                        <p>The importance of healthy and nutritious food is undeniable when it comes to
                                            our health. Same goes for the health of your pooch. A balanced, nutrit...
                                        </p>
                                        <div class="cta">
                                            <a href="">Learn More <i class="fi-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img src="<?= base_url('assets/images/blog-2.jpeg')?>" alt="">
                                </div>
                                <div class="content">
                                    <div class="dateL">
                                        <div class="action">
                                            <p>PetPalCare</p>
                                        </div>
                                        <div class="date_it">
                                            <p>09 Sep, 2023</p>
                                        </div>
                                    </div>
                                    <div class="bottom">
                                        <h4>ATL Launch Recap!</h4>
                                        <p>The importance of healthy and nutritious food is undeniable when it comes to
                                            our health. Same goes for the health of your pooch. A balanced, nutrit...
                                        </p>
                                        <div class="cta">
                                            <a href="">Learn More <i class="fi-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img src="<?= base_url('assets/images/blog-4.jpeg')?>" alt="">
                                </div>
                                <div class="content">
                                    <div class="dateL">
                                        <div class="action">
                                            <p>PetPalCare</p>
                                        </div>
                                        <div class="date_it">
                                            <p>09 Sep, 2023</p>
                                        </div>
                                    </div>
                                    <div class="bottom">
                                        <h4>ATL Launch Recap!</h4>
                                        <p>The importance of healthy and nutritious food is undeniable when it comes to
                                            our health. Same goes for the health of your pooch. A balanced, nutrit...
                                        </p>
                                        <div class="cta">
                                            <a href="">Learn More <i class="fi-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img src="<?= base_url('assets/images/blog-5.jpeg')?>" alt="">
                                </div>
                                <div class="content">
                                    <div class="dateL">
                                        <div class="action">
                                            <p>PetPalCare</p>
                                        </div>
                                        <div class="date_it">
                                            <p>09 Sep, 2023</p>
                                        </div>
                                    </div>
                                    <div class="bottom">
                                        <h4>ATL Launch Recap!</h4>
                                        <p>The importance of healthy and nutritious food is undeniable when it comes to
                                            our health. Same goes for the health of your pooch. A balanced, nutrit...
                                        </p>
                                        <div class="cta">
                                            <a href="">Learn More <i class="fi-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img src="<?= base_url('assets/images/blog-6.jpeg')?>" alt="">
                                </div>
                                <div class="content">
                                    <div class="dateL">
                                        <div class="action">
                                            <p>PetPalCare</p>
                                        </div>
                                        <div class="date_it">
                                            <p>09 Sep, 2023</p>
                                        </div>
                                    </div>
                                    <div class="bottom">
                                        <h4>ATL Launch Recap!</h4>
                                        <p>The importance of healthy and nutritious food is undeniable when it comes to
                                            our health. Same goes for the health of your pooch. A balanced, nutrit...
                                        </p>
                                        <div class="cta">
                                            <a href="">Learn More <i class="fi-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
        <?php $this->load->view('includes/footer');?>
    </body>

</html>