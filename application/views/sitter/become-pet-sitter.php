<!doctype html>
<html>

    <head>
        <title>
            <?= !empty($site_content['page_title'])?$site_content['page_title'].' - ':'Become Pet Sitter - '?><?= $site_settings->site_name?>
        </title>
        <?php $this->load->view('includes/site-master'); ?>
    </head>

    <body id="home-page">
        <?php get_header(); ?>
        <main>
            <section id="become">
                <div id="tblock">
                    <div class="contain">
                        <div class="flexRow flex">
                            <div class="col col1">
                                <div class="content">
                                    <h1 class="secHeading"><?= $site_content['heading']?></h1>
                                    <p>
                                    <p class="pre"><?= $site_content['short_desc']?></p>
                                    <div class="bTn"><a href="<?= site_url('sitter-signup')?>"
                                            class="webBtn colorBtn"><?= $site_content['button_text']?> <i
                                                class="fi-arrow-right"></i></a></div>
                                </div>
                            </div>
                            <div class="col col2">
                                <div class="image"><img src="<?= SITE_IMAGES.'images/'.$site_content['image1']?>"
                                        alt=""></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ======== -->
                <section id="how_works" style="padding-top:70px">
                    <div class="contain text-center">
                        <div class="content">
                            <h1 class="secHeading">How it works</h1>
                            <p class="pre">With Puppy Friends Social Club, your pet stays in a sitter’s home or yours,
                                whether you’re traveling or just out for the day. Here’s how it works.</p>
                        </div>
                        <div class="lst flex">
                            <div class="col">
                                <div class="inner">
                                    <div class="image"><img src="<?= base_url('assets/images/work_h1.jpg')?>" alt="">

                                    </div>
                                    <div class="cntnt">
                                        <div class="icons"><img src="<?= base_url('assets/images/work-2.svg')?>" alt="">
                                        </div>
                                        <h3>Search</h3>
                                        <p>Search to find qualified sitters in your area. </p>
                                        <div class="cta">
                                            <a href="">Read More <i class="fa fa-angle-double-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="inner">
                                    <div class="image"><img src="<?= base_url('assets/images/work-h2.jpg')?>" alt="">

                                    </div>
                                    <div class="cntnt">
                                        <div class="icons"><img src="<?= base_url('assets/images/work-3.svg')?>" alt="">
                                        </div>
                                        <h3>Book &amp; Pay</h3>
                                        <p>Book and pay securely through the website.</p>
                                        <div class="cta">
                                            <a href="">Read More <i class="fa fa-angle-double-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="inner">
                                    <div class="image"><img src="<?= base_url('assets/images/workh3.jpg')?>" alt="">

                                    </div>
                                    <div class="cntnt">
                                        <div class="icons"><img src="<?= base_url('assets/images/work-4.svg')?>" alt="">
                                        </div>
                                        <h3>Relax</h3>
                                        <p>Relax knowing your fur kid will be in loving hands!</p>
                                        <div class="cta">
                                            <a href="">Read More <i class="fa fa-angle-double-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php if (count($testimonials)>0): ?>
                <div id="folio">
                    <div class="contain text-center">
                        <!-- <div class="content">
                    <h1 class="secHeading">Happiness guaranteed</h1>
                    <p class="pre">Relax knowing that your pet will be lovingly cared for by an experienced pet sitter.</p>
                </div> -->
                        <div class="outer">
                            <div class="inside relative">
                                <div id="owl-folio" class="owl-carousel owl-theme">
                                    <?php foreach ($testimonials as $key => $testimonial): ?>
                                    <div class="inner">
                                        <div class="ico"><img
                                                src="<?= get_site_image_src('testimonials',$testimonial->image,'thumb_',true)?>"
                                                alt=""></div>
                                        <div class="txt">
                                            <!-- <div class="rateYo" data-rateyo-rating="100%" data-rateyo-read-only="true" data-rateyo-star-width="20px"></div> -->
                                            <p><?= $testimonial->text?></p>
                                            <h4><?= $testimonial->name?></h4>
                                        </div>
                                    </div>
                                    <?php endforeach ?>
                                </div>
                            </div>
                            <div class="image"><img src="<?= SITE_IMAGES.'images/'.$site_content['image2']?>" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif ?>
                <!-- ========== -->
                <div id="listing" class="sitter-lists">
                    <div class="contain">
                        <div class="flexRow flex">
                            <div class="col">
                                <div class="image">
                                    <img src="<?= base_url('assets/images/sitter-listing-3.jpg')?>" alt="">
                                </div>
                                <div class="inBlk">
                                    <?= $site_content['left_txt']?>
                                </div>
                            </div>
                            <div class="col">
                                <div class="image">
                                    <img src="<?= base_url('assets/images/sitter-listing-2.jpg')?>" alt="">
                                </div>
                                <div class="inBlk">
                                    <?= $site_content['right_txt']?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="ouTer">
        <div class="content">
            <div class="txt">
                <h1 class="secHeading">Get paid to <em>play with dogs</em></h1>
                <p class="pre">Thanks for your interest in PFSC! To give you the best experience possible, we'd love to know what brought you here. PFSC makes it easy and promotes you to the nation’s largest network of pet parents.</p>
                <h4>We work tirelessly to ensure tails keep wagging and pet parents’ minds are at ease.</h4>
                <ul class="list">
                    <li>Every PFSC service you offer is covered by the PFSC Guarantee</li>
                    <li>Safe, secure, and convenient online payments</li>
                    <li>General background checks offered for every pet sitter and dog walker</li>
                    <li>A world-class support team that has your back around the clock</li>
                    <li>Ongoing pet care education for dog sitters</li>
                </ul>
            </div>
        </div>
        <form action="" method="post">
            <h2>Tell us a bit about yourself</h2>
            <p class="pre">Receive requests as soon as your profile is approved.</p>
            <div class="txtGrp">
                <input type="text" name="" id="" class="txtBox" placeholder="Company">
            </div>
            <div class="txtGrp">
                <input type="text" name="" id="" class="txtBox" placeholder="Full Name">
            </div>
            <div class="txtGrp">
                <input type="text" name="" id="" class="txtBox" placeholder="Email Address">
            </div>
            <div class="txtGrp">
                <select name="" id="" class="txtBox">
                    <option value="">Why are you becoming a sitter?</option>
                    <option value="sole-source-of-income">Build a dog-sitting business as my sole source of income</option>
                    <option value="extra-income">Dog sit to earn additional income</option>
                    <option value="fun">Dog sit primarily for fun</option>
                    <option value="short-term-extra-cash">Dog sit temporarily (less than 6 months) for extra cash</option>
                    <option value="expand-my-business">Expand my established dog-sitting business</option>
                </select>
            </div>
            <div class="bTn text-center">
                <button type="submit" class="webBtn colorBtn">Become Pet Sitter</button>
            </div>
            <div class="imgLst">
                <img src="<?= base_url('
                assets/images/half_dot_left.svg')?>" alt="">
                <img src="<?= base_url('
                assets/images/half_dot_right.svg')?>" alt="">
                <img src="<?= base_url('
                assets/images/dot_bottom.svg')?>" alt="">
            </div>
        </form>
    </div> -->
            </section>
            <!-- become -->


        </main>
        <?php $this->load->view('includes/footer');?>
    </body>

</html>