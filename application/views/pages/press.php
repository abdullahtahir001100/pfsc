<!doctype html>
<html>

    <head>
        <title>
            <?= !empty($site_content['page_title'])?$site_content['page_title'].' - ':'Press Room - '?><?= $site_settings->site_name?>
        </title>
        <?php $this->load->view('includes/site-master'); ?>
    </head>

    <body id="home-page">
        <?php get_header(); ?>
        <main>


            <section id="press" class="common sec_press">
                <div class="contain">
                    <h1 class="secHeading"><?= $site_content['heading']?></h1>
                    <ul class="lst flex">
                        <?php foreach ($rows as $key => $press): ?>
                        <li>
                            <div class="newsBlk">
                                <div class="photo">
                                    <div class="image"><a href="<?= $press->url?>" target="_blank"
                                            style="display: block;"><img
                                                src="<?=  get_site_image_src("press",$press->image,'thumb_'); ?>"
                                                alt=""></a></div>
                                </div>
                                <div class="cntnt">
                                    <div class="head">
                                        <div class="date"><?= format_date($press->date)?></div>
                                    </div>
                                    <h2><a href="<?= $press->url?>" target="_blank"><?= $press->title?></a></h2>
                                    <!-- <p><?= short_text($press->detail)?></p> -->
                                    <a href="<?= $press->url?>" target="_blank" class="learnBtn">Learn more <i
                                            class="fi-arrow-right"></i></a>
                                </div>
                            </div>
                        </li>
                        <?php endforeach?>
                    </ul>
                    <ul class="pagination">
                        <?= $links?>
                        <!-- <li><a href="?">1</a></li>
            <li><a href="?" class="active">2</a></li>
            <li><a href="?">3</a></li>
            <li><a href="?">4</a></li>
            <li><a href="?">5</a></li> -->
                    </ul>
                </div>
            </section>
            <!-- blog -->


        </main>
        <?php $this->load->view('includes/footer');?>
    </body>

</html>