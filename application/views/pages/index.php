<!doctype html>
<html>

    <head>
        <title>
            <?= !empty($site_content['page_title'])?$site_content['page_title'].' - ':'Home - '?><?= $site_settings->site_name?>
        </title>
        <?php $this->load->view('includes/site-master'); ?>
    </head>

    <body id="home-page" class="home_page">
        <?php get_header(); ?>
        <main>


            <section class="new_banner">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="elementor-shape-fill"
                        d="M500,97C126.7,96.3,0.8,19.8,0,0v100l1000,0V1C1000,19.4,873.3,97.8,500,97z"></path>
                </svg>
                <!-- <div class="shape">
                    <img src="<?= base_url('assets/images/banner_a.webp')?>" alt="">
                </div> -->

                <div class="contain">
                    <div class="content">
                        <div class="inner">
                            <div class="sec_heading">
                                <h1>Being away <strong>from home</strong> doesn't have to be ruff.</h1>
                                <p>Puppy Friends Social Club is your pet’s vacation home away from home.</p>
                            </div>
                        </div>
                    </div>
                    <div class="form_change">
                        <div class="content_it" data-form="main">

                            <div class="interset">
                                <div class="head">
                                    <h4 class="color2">I'm looking for services for my:</h4>
                                    <span class="lblBtn">
                                        <input type="checkbox" name="animal" id="dog" checked value="dog">
                                        <label for="dog">Dog</label>
                                    </span>
                                    <span class="lblBtn">
                                        <input type="checkbox" name="animal" id="cat" value="cat">
                                        <label for="cat">Cat</label>
                                    </span>
                                </div>
                                <ul class="nav nav-tabs">
                                    <li class="active"><a data-toggle="tab" href="#PFSC-Vacations"><img
                                                src="<?= base_url('assets/images/form-1.svg')?>" alt=""><span>
                                                Vacations</span></a></li>
                                    <li><a data-toggle="tab" href="#House-Sitting"><img
                                                src="<?= base_url('assets/images/form-2.svg')?>" alt=""><span>House
                                                Sitting</span></a></li>
                                    <li><a data-toggle="tab" href="#Drop-in-Visits"><img
                                                src="<?= base_url('assets/images/form-3.svg')?>" alt=""><span>
                                                <!-- Drop-in Visits / Dog Walking -->Drop-in
                                                Visits
                                            </span></a></li>
                                    <li><a data-toggle="tab" href="#PFSC-Day-Care"><img
                                                src="<?= base_url('assets/images/form-4.svg')?>" alt=""><span> Day
                                                Care</span></a></li>
                                    <li><a data-toggle="tab" href="#Grooming-and-Baths"><img
                                                src="<?= base_url('assets/images/form-5.svg')?>" alt=""><span> Play
                                                Dates</span></a></li>
                                </ul>
                                <div class="tab-content">
                                    <div id="PFSC-Vacations" class="tab-pane active in">
                                        <form action="http://localhost/pfsc/search" method="post" data-form="dog">
                                            <input type="hidden" name="service" value="1">
                                            <input type="hidden" name="dog" value="dog">
                                            <input type="hidden" name="cat" value>
                                            <div class="formRow row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-12 txtGrp">
                                                    <h4>PetPalCare Vacations near</h4>
                                                    <input type="text" name="zip" id="zip" class="txtBox"
                                                        placeholder="Zip code">
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-12 txtGrp">
                                                    <h4>PetPalCare ride to daycare</h4>
                                                    <select name="ride_daycare" id="ride_daycare"
                                                        class="txtBox selectpicker">
                                                        <option value>Select</option>
                                                        <option value="Pick up">Pick
                                                            up</option>
                                                        <option value="Drop off">Drop
                                                            off</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <h4>For these days</h4>
                                                    <div class="flexGrp">
                                                        <input type="text" name="dropoff_date" id="dropoff_date"
                                                            class="txtBox datepicker" placeholder="Drop off">
                                                        <em>&#8594;</em>
                                                        <input type="text" name="pickup_date" id="pickup_date"
                                                            class="txtBox datepicker" placeholder="Pick up">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <h4>My dog size (lbs)</h4>
                                                    <ul class="selectLst sizeLst">
                                                        <li>
                                                            <div data-radio="Small" class="lnk"><em>Small</em>
                                                                <small>0-15lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Medium" class="lnk"><em>Medium</em>
                                                                <small>16-40lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Large" class="lnk"><em>Large</em>
                                                                <small>41-100lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Giant" class="lnk"><em>Giant</em>
                                                                <small>101+lbs</small>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <input type="hidden" name="dog_size" id="dog_size" value>
                                                </div>
                                            </div>
                                            <button type="submit" class="webBtn colorBtn"><i class="fi-search"></i>
                                                Search</button>
                                        </form>
                                        <form action="http://localhost/pfsc/search" method="post" data-form="cat">
                                            <input type="hidden" name="service" value="1">
                                            <input type="hidden" name="dog" value="dog">
                                            <input type="hidden" name="cat" value>
                                            <div class="formRow row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                                    <h4>PetPalCare Vacations near</h4>
                                                    <input type="text" name="zip" id="zip" class="txtBox"
                                                        placeholder="Zip code">
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                                    <h4>For these days</h4>
                                                    <div class="flexGrp">
                                                        <input type="text" name="dropoff_date" id="dropoff_date"
                                                            class="txtBox datepicker" placeholder="Drop off">
                                                        <em>&#8594;</em>
                                                        <input type="text" name="pickup_date" id="pickup_date"
                                                            class="txtBox datepicker" placeholder="Pick up">
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="webBtn colorBtn"><i class="fi-search"></i>
                                                Search</button>
                                        </form>
                                    </div>
                                    <div id="House-Sitting" class="tab-pane">
                                        <form action="http://localhost/pfsc/search" method="post" data-form="dog">
                                            <input type="hidden" name="service" value="2">
                                            <input type="hidden" name="dog" value="dog">
                                            <input type="hidden" name="cat" value>
                                            <div class="formRow row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                                    <h4>House Sitting near</h4>
                                                    <input type="text" name="zip" id="zip" class="txtBox"
                                                        placeholder="Zip code">
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                                    <h4>For these days</h4>
                                                    <div class="flexGrp">
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="Start date">
                                                        <em>&#8594;</em>
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="End date">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <h4>My dog size (lbs)</h4>
                                                    <ul class="selectLst sizeLst">
                                                        <li>
                                                            <div data-radio="Small" class="lnk"><em>Small</em>
                                                                <small>0-15lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Medium" class="lnk"><em>Medium</em>
                                                                <small>16-40lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Large" class="lnk"><em>Large</em>
                                                                <small>41-100lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Giant" class="lnk"><em>Giant</em>
                                                                <small>101+lbs</small>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <input type="hidden" name="dog_size" id="dog_size" value>
                                                </div>
                                            </div>
                                            <button type="submit" class="webBtn colorBtn"><i class="fi-search"></i>
                                                Search</button>
                                        </form>
                                        <form action="" method="post" data-form="cat">
                                            <input type="hidden" name="service" value="2">
                                            <input type="hidden" name="dog" value="dog">
                                            <input type="hidden" name="cat" value>
                                            <div class="formRow row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                                    <h4>House Sitting near</h4>
                                                    <input type="text" name="zip" id="zip" class="txtBox"
                                                        placeholder="Zip code">
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                                    <h4>For these days</h4>
                                                    <div class="flexGrp">
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="Start date">
                                                        <em>&#8594;</em>
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="End date">
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="webBtn colorBtn"><i class="fi-search"></i>
                                                Search</button>
                                        </form>
                                    </div>
                                    <div id="Drop-in-Visits" class="tab-pane">
                                        <form action="" method="post" data-form="dog">
                                            <input type="hidden" name="service" value="3">
                                            <input type="hidden" name="dog" value="dog">
                                            <input type="hidden" name="cat" value>
                                            <div class="formRow row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                                    <h4>Drop-in Visits / Dog Walking near</h4>
                                                    <input type="text" name="zip" id="zip" class="txtBox"
                                                        placeholder="Zip code">
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                                    <h4>How often do you need this
                                                        service? (Drop-In)</h4>
                                                    <div class="flexGrp">
                                                        <button type="button" class="txtBox active"
                                                            data-days="one-time"><i class="fi-dice"></i>
                                                            One
                                                            Time</button>
                                                        <em></em>
                                                        <button type="button" class="txtBox" data-days="repeat"><i
                                                                class="fi-sync"></i>
                                                            <em>Repeat</em> Weekly</button>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp active"
                                                    data-days="one-time">
                                                    <h4>For these days</h4>
                                                    <div class="flexGrp">
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="Start date">
                                                        <em>&#8594;</em>
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="End date">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12"
                                                    data-days="repeat">
                                                    <div class="formRow row">
                                                        <div
                                                            class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-7 txtGrp">
                                                            <h4>For which days?</h4>
                                                            <ul class="selectLst daysLst">
                                                                <li>
                                                                    <div data-radio="days" class="lnk">S</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">M</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">T</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">W</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">T</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">F</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">S</div>
                                                                </li>
                                                            </ul>
                                                            <input type="hidden" name="days" id value>
                                                        </div>
                                                        <div
                                                            class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-5 txtGrp">
                                                            <h4>Start date</h4>
                                                            <input type="text" name id class="txtBox datepicker"
                                                                placeholder="Start date">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <h4>My dog size (lbs)</h4>
                                                    <ul class="selectLst sizeLst">
                                                        <li>
                                                            <div data-radio="Small" class="lnk"><em>Small</em>
                                                                <small>0-15lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Medium" class="lnk"><em>Medium</em>
                                                                <small>16-40lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Large" class="lnk"><em>Large</em>
                                                                <small>41-100lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Giant" class="lnk"><em>Giant</em>
                                                                <small>101+lbs</small>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <input type="hidden" name="dog_size" id="dog_size" value>
                                                </div>
                                            </div>
                                            <button type="submit" class="webBtn colorBtn"><i class="fi-search"></i>
                                                Search</button>
                                        </form>
                                        <form action="" method="post" data-form="cat">
                                            <input type="hidden" name="service" value="3">
                                            <input type="hidden" name="dog" value="dog">
                                            <input type="hidden" name="cat" value>
                                            <div class="formRow row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                                    <h4>Drop-in Visits / Dog Walking near</h4>
                                                    <input type="text" name="zip" id="zip" class="txtBox"
                                                        placeholder="Zip code">
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                                    <h4>For these days</h4>
                                                    <div class="flexGrp">
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="Start date">
                                                        <em>&#8594;</em>
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="End date">
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="webBtn colorBtn"><i class="fi-search"></i>
                                                Search</button>
                                        </form>
                                    </div>
                                    <div id="PFSC-Day-Care" class="tab-pane">
                                        <form action="" method="post">
                                            <input type="hidden" name="service" value="4">
                                            <input type="hidden" name="dog" value="dog">
                                            <input type="hidden" name="cat" value>
                                            <div class="formRow row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-12 txtGrp">
                                                    <h4>PetPalCare Day Care near</h4>
                                                    <input type="text" name="zip" id="zip" class="txtBox"
                                                        placeholder="Zip code">
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-12 txtGrp">
                                                    <h4>PetPalCare ride to daycare</h4>
                                                    <select name="ride_daycare" id="ride_daycare"
                                                        class="txtBox selectpicker">
                                                        <option value>Select</option>
                                                        <option value="Pick up">Pick
                                                            up</option>
                                                        <option value="Drop off">Drop
                                                            off</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <h4>How often do you need this
                                                        service?
                                                        (PetPalCare Day Care)</h4>
                                                    <div class="flexGrp">
                                                        <button type="button" class="txtBox active"
                                                            data-days="one-time"><i class="fi-dice"></i>
                                                            One
                                                            Time</button>
                                                        <em></em>
                                                        <button type="button" class="txtBox" data-days="repeat"><i
                                                                class="fi-sync"></i>
                                                            <em>Repeat</em> Weekly</button>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp active"
                                                    data-days="one-time">
                                                    <h4>For these days</h4>
                                                    <div class="flexGrp">
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="Start date">
                                                        <em>&#8594;</em>
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="End date">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12"
                                                    data-days="repeat">
                                                    <div class="formRow row">
                                                        <div
                                                            class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-7 txtGrp">
                                                            <h4>For which days?</h4>
                                                            <ul class="selectLst daysLst">
                                                                <li>
                                                                    <div data-radio="days" class="lnk">S</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">M</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">T</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">W</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">T</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">F</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">S</div>
                                                                </li>
                                                            </ul>
                                                            <input type="hidden" name="days" id value>
                                                        </div>
                                                        <div
                                                            class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-5 txtGrp">
                                                            <h4>Start date</h4>
                                                            <input type="text" name id class="txtBox datepicker"
                                                                placeholder="Start date">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <h4>My dog size (lbs)</h4>
                                                    <ul class="selectLst sizeLst">
                                                        <li>
                                                            <div data-radio="Small" class="lnk"><em>Small</em>
                                                                <small>0-15lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Medium" class="lnk"><em>Medium</em>
                                                                <small>16-40lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Large" class="lnk"><em>Large</em>
                                                                <small>41-100lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Giant" class="lnk"><em>Giant</em>
                                                                <small>101+lbs</small>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <input type="hidden" name="dog_size" id="dog_size" value>
                                                </div>
                                            </div>
                                            <button type="submit" class="webBtn colorBtn"><i class="fi-search"></i>
                                                Search</button>
                                        </form>
                                    </div>
                                    <div id="Grooming-and-Baths" class="tab-pane">
                                        <form action="" method="post">
                                            <input type="hidden" name="service" value="5">
                                            <input type="hidden" name="dog" value="dog">
                                            <input type="hidden" name="cat" value>
                                            <div class="formRow row">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                                    <h4>PetPalCare Play Dates near</h4>
                                                    <input type="text" name="zip" id="zip" class="txtBox"
                                                        placeholder="Zip code">
                                                </div>
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                                    <h4>How often do you need this
                                                        service?
                                                        (PetPalCare Play Dates)</h4>
                                                    <div class="flexGrp">
                                                        <button type="button" class="txtBox active"
                                                            data-days="one-time"><i class="fi-dice"></i>
                                                            One
                                                            Time</button>
                                                        <em></em>
                                                        <button type="button" class="txtBox" data-days="repeat"><i
                                                                class="fi-sync"></i>
                                                            <em>Repeat</em> Weekly</button>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp active"
                                                    data-days="one-time">
                                                    <h4>For these days</h4>
                                                    <div class="flexGrp">
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="Start date">
                                                        <em>&#8594;</em>
                                                        <input type="text" name id class="txtBox datepicker"
                                                            placeholder="End date">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12"
                                                    data-days="repeat">
                                                    <div class="formRow row">
                                                        <div
                                                            class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-7 txtGrp">
                                                            <h4>For which days?</h4>
                                                            <ul class="selectLst daysLst">
                                                                <li>
                                                                    <div data-radio="days" class="lnk">S</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">M</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">T</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">W</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">T</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">F</div>
                                                                </li>
                                                                <li>
                                                                    <div data-radio="days" class="lnk">S</div>
                                                                </li>
                                                            </ul>
                                                            <input type="hidden" name="days" id value>
                                                        </div>
                                                        <div
                                                            class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-5 txtGrp">
                                                            <h4>Start date</h4>
                                                            <input type="text" name id class="txtBox datepicker"
                                                                placeholder="Start date">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                                    <h4>My dog size (lbs)</h4>
                                                    <ul class="selectLst sizeLst">
                                                        <li>
                                                            <div data-radio="Small" class="lnk"><em>Small</em>
                                                                <small>0-15lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Medium" class="lnk"><em>Medium</em>
                                                                <small>16-40lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Large" class="lnk"><em>Large</em>
                                                                <small>41-100lbs</small>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div data-radio="Giant" class="lnk"><em>Giant</em>
                                                                <small>101+lbs</small>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <input type="hidden" name="dog_size" id="dog_size" value>
                                                </div>
                                            </div>
                                            <button type="submit" class="webBtn colorBtn"><i class="fi-search"></i>
                                                Search</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <video loop="" muted="" autoplay="" playsinline="">
                    <source src="<?= base_url('assets/images/mine-2.mp4')?>" type="video/mp4">
                </video>
            </section>
            <!-- ========== -->
            <section id="future">
                <div class="contain">
                    <div class="flexRow flex">
                        <div class="col col1">
                            <div class="image">
                                <div class="fig">
                                    <figure href="">
                                        <img src="<?= base_url('assets/images/fut-1.webp')?>">
                                    </figure>
                                    <figure href="">
                                        <img src="<?= base_url('assets/images/fut-2.webp')?>">
                                    </figure>
                                </div>
                                <div class="fig">
                                    <figure href="">
                                        <img src="<?= base_url('assets/images/fut-4.webp')?>">
                                    </figure>
                                    <figure href="">
                                        <img src="<?= base_url('assets/images/fut-3.webp')?>">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="col col2">
                            <div class="content">
                                <h1 class="secHeading">We’re The Dog People.</h1>
                                <p class="pre">Puppy Friends Social Club is a full service pet sitter. Everyday we
                                    dedicatedly seek to use our <strong class="color2">skills, knowledge, and
                                        compassion</strong> to serve you and your pet.
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sequi laudantium, at quod
                                    explicabo hic neque quam similique quis eius animi impedit nihil autem facere? Nobis
                                    doloremque quidem sint libero consequatur!</p>
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Mollitia, rem quam eos
                                    ipsum unde ut repudiandae repellendus culpa explicabo aperiam reprehenderit quas
                                    asperiores possimus voluptate. Odit dolorum dolore temporibus perspiciatis.</p>
                                <div class="bTn"><a href="services.php" class="webBtn colorBtn">Explore more <i
                                            class="fi-arrow-right"></i></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- =========== -->

            <section id="bala">
                <div id="blocks" class="service_block">
                    <div class="contain regular relative">
                        <ul class="tileLst flex">
                            <li>
                                <div class="content">
                                    <h1 class="secHeading">Puppy Friends Social Club <em>Services</em></h1>
                                    <p>We're Pawssionate about our pack. PFSC offers the highest level of petcare
                                        available on
                                        the market. Lorem ipsum dolor sit, amet consectetur adipisicing elit.
                                        Consectetur praesentium veritatis tenetur, aut quos alias repellat id at
                                        incidunt, eveniet enim expedita vitae nulla voluptatem, excepturi recusandae
                                        animi suscipit dolore!</p>

                                    <p>Puppy Friends Social club isn't just your on-demand concierge for top pet
                                        sitting; we
                                        offer a wide range of vacay experiences so your fur kid will have plenty of fun
                                        while
                                        you're away. Now that's something to wag about!</p>
                                </div>
                            </li>
                            <li>
                                <div class="inner" data-div="icon">
                                    <div class="icon">
                                        <svg version="1.1" id="Layer_1" x="0px" y="0px" width="512px" height="512px"
                                            viewBox="-223 25 512 512" style="enable-background:new -223 25 512 512;"
                                            xml:space="preserve">
                                            <style type="text/css">
                                            .st0 {
                                                fill: none;
                                                stroke: #4F5456;
                                                stroke-width: 14;
                                                stroke-linecap: round;
                                                stroke-linejoin: round;
                                                stroke-miterlimit: 10
                                            }
                                            </style>
                                            <g>
                                                <path class="st0"
                                                    d="M61.4358253,278.6983032C-0.5998495,216.6625671-8.6664181,121.1072998,37.2126808,50.3404732 C6.0590906,58.0640755-23.4575977,74.094368-47.8076363,98.4444733c-71.3234406,71.3233643-71.3234406,186.9614716,0,258.2848511 c71.3233643,71.3234558,186.9614716,71.3234558,258.2849121,0c9.2876892-9.2876892,17.3543243-19.3320923,24.2231445-29.927063 C174.6025238,341.7018738,108.4091568,325.6716309,61.4358253,278.6983032z">
                                                </path>
                                                <path class="st0"
                                                    d="M-168.7004242,502.3173828c15.1970673-9.6521301,50.6586075-38.2760315,99.8116608-39.578125 c56.9392281-1.5083618,97.8642807,31.4804077,112.6261749,41.1427002">
                                                </path>
                                                <path class="st0"
                                                    d="M37.8237228,479.5150757l6.8559914,25.0681458L37.8237228,479.5150757z">
                                                </path>
                                                <polyline class="st0"
                                                    points="18.8060379,511.6595154 44.6797142,504.5832214 18.8060379,511.6595154">
                                                </polyline>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="cntnt">
                                        <p><strong>PetPalCare Vacations:</strong> Lorem ipsum dolor sit amet consectetur
                                            adipisicing elit. Voluptatum
                                            reprehenderit ea cumque at! Deleniti consectetur nemo quod expedita odio
                                            optio doloremque.Quisquam, illum voluptates! Est cum culpa. </p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner" data-div="icon">
                                    <div class="icon">
                                        <svg version="1.1" id="Layer_1" x="0px" y="0px" width="512px" height="512px"
                                            viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;"
                                            xml:space="preserve">
                                            <style type="text/css">
                                            .st0 {
                                                fill: none;
                                                stroke: #4F5456;
                                                stroke-width: 14;
                                                stroke-linecap: round;
                                                stroke-linejoin: round;
                                                stroke-miterlimit: 10
                                            }
                                            </style>
                                            <g id="XMLID_7_">
                                                <path id="XMLID_6_" class="st0"
                                                    d="M493.8861084,214.9127502L293.7615356,77.1723785 c-22.741394-15.6522903-52.781723-15.6522903-75.5231171,0L18.1138268,214.9127502">
                                                </path>
                                                <path id="XMLID_5_" class="st0"
                                                    d="M87.8643036,166.8300781v227.607666c0,28.7901001,23.3389893,52.1290894,52.1290894,52.1290894 h232.0131378c28.7901306,0,52.1291199-23.3389893,52.1291199-52.1290894v-227.607666">
                                                </path>
                                                <path id="XMLID_4_" class="st0"
                                                    d="M353.8911743,446.5668335v-87.3143311 c0-27.3225708-22.1493225-49.4718933-49.4718933-49.4718933s-49.4719086,22.1493225-49.4719086,49.4718933v87.3143311">
                                                </path>
                                                <path id="XMLID_3_" class="st0"
                                                    d="M148.6354218,123.4206161V88.099472c0-11.0527649-8.960022-20.0128021-20.0127869-20.0128021 s-20.0128021,8.9600372-20.0128021,20.0128021v64.5273132">
                                                </path>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="cntnt">
                                        <p><strong>House Sitting:</strong> Lorem ipsum dolor sit amet consectetur
                                            adipisicing elit. Voluptatum
                                            reprehenderit ea cumque at! Deleniti consectetur nemo quod expedita odio
                                            optio doloremque.Quisquam, illum voluptates! Est cum culpa.</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner" data-div="icon">
                                    <div class="icon">
                                        <svg version="1.1" id="Layer_1" x="0px" y="0px" width="512px" height="512px"
                                            viewBox="-223 25 512 512" style="enable-background:new -223 25 512 512;"
                                            xml:space="preserve">
                                            <style type="text/css">
                                            .st0 {
                                                fill: none;
                                                stroke: #4F5456;
                                                stroke-width: 14;
                                                stroke-linecap: round;
                                                stroke-linejoin: round;
                                                stroke-miterlimit: 10
                                            }
                                            </style>
                                            <g>
                                                <path class="st0"
                                                    d="M-159.3927612,448.9308472h384.8114624c21.0007324,0,43.8701172-19.9216309,37.3563843-43.5386963 l-35.9860229-129.8093872c-16.6759644-60.2150421-65.0132446-23.8046417-107.4240112-16.0948486 c-54.9044189,9.9795532-117.7998047,9.9795532-172.7042236,0c-40.8980103-7.4471588-89.0038452-50.3105621-107.4417725,16.0948486 l-35.9860229,129.8093872C-203.3341064,429.0467529-180.2333374,448.9308472-159.3927612,448.9308472z">
                                                </path>
                                                <path class="st0"
                                                    d="M143.0476074,135.4185028c2.2243042,2.6273804,4.0432129,5.5757446,5.3356934,8.7683105 c4.4026489-1.5300903,9.1706543-2.1984253,14.1396484-1.8290405c5.7845459,0.4241333,11.1155396,2.2268066,15.6803589,5.0432739">
                                                </path>
                                                <path class="st0"
                                                    d="M187.2398071,236.4319305c18.6884155,1.354248,34.9653931-12.1351929,36.4085693-30.109375 c1.3884277-17.5872192-11.9656372-32.940918-29.9963989-34.9282837 c-1.1170044-9.9876099-6.9523315-18.7510376-15.4486694-23.9932251">
                                                </path>
                                                <path class="st0"
                                                    d="M-106.3121948,239.0172577c-18.670105-1.3718262-32.6818237-17.0772095-31.256897-35.0513916 c1.4066162-17.9917603,17.7201538-31.463562,36.3902588-30.0917969c1.0961304,0.0703735,2.1008911,0.1934814,3.1421509,0.3517456 c0-0.6858521,0.0365601-1.3893433,0.1096191-2.1104736c1.4066772-17.9741211,17.7019043-31.463562,36.3902588-30.109314 c10.2667847,0.7738037,19.1085815,5.8389282,24.7717285,13.2431641c5.9736938-4.0274658,13.3175659-6.2434692,21.1363525-5.8917236 c-0.2374878-1.9873657-0.2922974-4.0274658-0.1096191-6.0852051c1.4249268-17.9917603,17.7201538-31.463562,36.3902588-30.109314 c12.6233521,0.9144897,23.0910645,8.371521,28.1330566,18.6248779c5.9737549-3.6581421,13.2079468-5.5575562,20.8075562-5.0123901 c8.0562744,0.5803833,15.2722168,3.8692017,20.734375,8.8112183c6.7592773-8.1253052,17.4279175-12.961792,29.0281982-12.1000366 c9.642395,0.6946411,18.0256958,5.2380981,23.6925049,11.9318848">
                                                </path>
                                                <path class="st0"
                                                    d="M123.354126,152.7109833c3.7369385-8.6387939,11.1209717-14.7276001,19.6934814-17.2924805">
                                                </path>
                                                <path class="st0"
                                                    d="M143.0476074,135.4185028c6.7525024-2.0203247,14.2420044-1.8552856,21.2700195,0.9799805 c5.8627319,2.3626099,10.5817261,6.258606,13.8856812,11.0025635">
                                                </path>
                                                <path class="st0"
                                                    d="M181.1829224,176.0431976c4.1948853-9.7626343,2.7151489-20.4654541-2.9796143-28.6421509">
                                                </path>
                                                <path class="st0"
                                                    d="M2.881958,184.9025116c-2.8264771-19.5339966-18.4978638-32.675415-35.0221558-29.3306885 c-16.5075684,3.3447266-27.6129761,21.928772-24.7697144,41.4627075">
                                                </path>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="cntnt">
                                        <p><strong>Drop-in Visits:</strong> Lorem ipsum dolor sit amet
                                            consectetur adipisicing elit. Voluptatum
                                            reprehenderit ea cumque at! Deleniti consectetur nemo quod expedita odio
                                            optio doloremque.Quisquam, illum voluptates! Est cum culpa. </p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner" data-div="icon">
                                    <div class="icon">
                                        <svg version="1.1" id="Layer_1" x="0px" y="0px" width="512px" height="512px"
                                            viewBox="-223 25 512 512" style="enable-background:new -223 25 512 512;"
                                            xml:space="preserve">
                                            <style type="text/css">
                                            .st0 {
                                                fill: none;
                                                stroke: #4F5456;
                                                stroke-width: 14;
                                                stroke-linecap: round;
                                                stroke-linejoin: round;
                                                stroke-miterlimit: 10
                                            }
                                            </style>
                                            <g>
                                                <circle class="st0" cx="32.9999695" cy="281" r="119.6334534"></circle>
                                                <g>
                                                    <line class="st0" x1="33" y1="50.2472153" x2="33" y2="133.7490997">
                                                    </line>
                                                    <line class="st0" x1="33" y1="428.2509155" x2="33" y2="511.7527771">
                                                    </line>
                                                </g>
                                                <g>
                                                    <line class="st0" x1="263.7527771" y1="281" x2="180.2509003"
                                                        y2="281"></line>
                                                    <line class="st0" x1="-114.2509079" y1="281" x2="-197.7527924"
                                                        y2="281"></line>
                                                </g>
                                                <g>
                                                    <line class="st0" x1="196.1666412" y1="117.8333588" x2="137.122467"
                                                        y2="176.877533"></line>
                                                    <line class="st0" x1="-71.122467" y1="385.122467" x2="-130.1666412"
                                                        y2="444.1666565"></line>
                                                </g>
                                                <g>
                                                    <line class="st0" x1="196.1666412" y1="444.1666565" x2="137.122467"
                                                        y2="385.122467"></line>
                                                    <line class="st0" x1="-71.122467" y1="176.877533" x2="-130.1666412"
                                                        y2="117.8333588"></line>
                                                </g>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="cntnt">
                                        <p><strong>PetPalCare Day Care:</strong> Lorem ipsum dolor sit amet consectetur
                                            adipisicing elit. Voluptatum
                                            reprehenderit ea cumque at! Deleniti consectetur nemo quod expedita odio
                                            optio doloremque.Quisquam, illum voluptates! Est cum culpa.</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner" data-div="icon">
                                    <div class="icon">
                                        <svg version="1.1" id="Layer_1" x="0px" y="0px" width="512px" height="512px"
                                            viewBox="-223 25 512 512" style="enable-background:new -223 25 512 512;"
                                            xml:space="preserve">
                                            <style type="text/css">
                                            .st0 {
                                                fill: none;
                                                stroke: #4F5456;
                                                stroke-width: 14;
                                                stroke-linecap: round;
                                                stroke-linejoin: round;
                                                stroke-miterlimit: 10
                                            }
                                            </style>
                                            <g>
                                                <path class="st0"
                                                    d="M-112.1031113,434.6907043c-9.5877304-0.0872803-26.402565-1.4984741-44.9672165-10.1812439 c-21.8094177-10.2003784-34.7557068-25.1614685-40.7250366-33.0891113 c7.1723938,21.7808228,23.7348022,60.2153625,61.0875549,79.7532043 c22.777092,11.9138489,43.8924484,11.8781128,64.4727173,11.8781128c55.9997635,0,111.9995575,0,167.9993134,0 c10.1383286-20.8311157,22.3729477-52.8457336,25.4531479-93.328186 c1.577301-20.7304077,0.4069214-119.1193542-1.6968765-134.3000336c8.8865967,4.0386505,24.5731201,9.6479645,44.1187744,8.4843903 c39.5107422-2.3521118,63.9208832-30.5423889,71.2687988-39.0281677 c23.5366669-27.1814728,27.8472137-57.5188751,28.8872833-69.5719147c-47.5259857,0-95.0519867,0-142.5779724,0 c0.9377136-8.7477417,1.2722397-21.1911774-1.6968765-35.634407c-3.8319016-18.6402054-11.4912033-32.4624405-16.9687653-40.725029 c-3.6724014,17.7160187-11.2899094,43.7864609-28.8468933,70.4203644 c-15.0402298,22.8160095-34.5533485,39.2773743-72.9656754,71.2687988 c-40.5834503,33.7996216-49.250576,116.8300171-72.1172409,141.0875549 c-15.8575668,16.822113-36.1645432,41.3285828-39.8765945,72.9656677 c-1.5833588,13.4946594,0.6194229,21.7509766,4.2421951,27.9984436 c9.371582,16.161377,28.7047195,19.6720581,33.0890884,20.3625183">
                                                </path>
                                                <path class="st0"
                                                    d="M119,115c2.0192261-1.0962219,5.6358337-3.4075928,8.6666565-7.6666565 c3.4433289-4.8387451,4.313324-9.6376648,4.5804138-11.9650269c4.3708191,5.9566345,9.6835327,14.7629089,12.7265625,26.0307922 c1.8806458,6.9636841,2.2434082,12.6103821,2.3536987,14.7874451c0.3831787,7.5636597-0.5289001,13.8984375-1.505249,18.401825">
                                                </path>
                                                <path class="st0"
                                                    d="M228.6666565,156.3333435c-3.0471191,7.440155-1.9901123,15.8617859,2.8476563,21.8822327 c5.8439026,7.272522,16.2618713,9.8678589,25.4856873,6.1177673">
                                                </path>
                                                <circle class="st0" cx="129.7017517" cy="194.335907" r="1.6105018">
                                                </circle>
                                                <path class="st0"
                                                    d="M15.1626043,394.8141174c5.8757086,1.2814026,24.6707039,6.1654663,38.1797142,23.7562561 c20.8098793,27.0976257,10.3072739,59.9078064,9.3328171,62.7844238">
                                                </path>
                                                <path class="st0"
                                                    d="M120.3333435,285c-10.0539551-1.1237183-34.6325073-5.271637-56.8097534-24.4859314 c-4.0080261-3.4725342-18.5488892-16.6307678-27.9984741-39.0281372 c-3.8113708-9.0336914-5.7417297-17.0752258-6.7875061-22.9078369">
                                                </path>
                                                <path class="st0"
                                                    d="M147.4166718,481.3547974c-7.3190155,0-14.638092,0-21.9571152,0 c3.0998306-4.6976318,6.5675278-10.9325867,9.3328171-18.6656494c4.1112823-11.4970093,5.0376587-21.7407837,5.0906372-28.8468933">
                                                </path>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="cntnt">
                                        <p><strong>Meet &amp; Greet:</strong> Lorem ipsum dolor sit amet consectetur
                                            adipisicing elit. Voluptatum
                                            reprehenderit ea cumque at! Deleniti consectetur nemo quod expedita odio
                                            optio doloremque.Quisquam, illum voluptates! Est cum culpa.</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="inner" data-div="icon">
                                    <div class="icon">
                                        <svg version="1.1" id="Layer_1" x="0px" y="0px" width="512px" height="512px"
                                            viewBox="-49 141 512 512" style="" xml:space="preserve" class="">
                                            <style type="text/css">
                                            .st0 {
                                                fill: none;
                                                stroke: #4F5456;
                                                stroke-width: 14;
                                                stroke-linecap: round;
                                                stroke-linejoin: round;
                                                stroke-miterlimit: 10;
                                            }
                                            </style>
                                            <g>
                                                <path class="st0"
                                                    d="M226.9818115,435.7677612c-5.8684387,5.8071594-8.5810852,5.34552-10.2687073-2.3895264c-1.6059265-7.3606567-2.8262482-14.8714905-3.3815765-22.3779907c-0.6491852-8.7749939,4.6564941-13.3710938,13.4052734-12.3101807c4.3095245,0.522583,9.6839294,3.3565979,12.5597382,1.6817627c3.2805786-1.9104614,0.1361389-8.1061401,1.6234894-12.2754822c0.6610718-1.8530884,0.5066528-4.18396,1.586319-5.6705627c7.1542969-9.8510132,3.6921844-20.1515808,1.4307404-30.3191223c-1.1268311-5.0662842-5.1697693-7.6155701-9.773941-9.6426697c-8.9857788-3.9560547-16.7217102-9.2104492-18.8323059-19.87854c-1.4499664-7.3291931,1.6478271-11.2188416,8.8694611-9.5488281c8.0794678,1.8683777,15.8013306,2.7921753,23.99646,0.2271423c4.4917908-1.4058533,9.4692535-0.3018799,13.9730682,1.7121277c2.6648865,1.1916809,5.2407532,1.7125854,8.4218445,1.5747681c5.983429-0.2591858,8.4026794,5.5587463,8.3769531,9.763031c-0.0562744,9.2011414,3.8485718,16.9655151,6.9029236,25.0107117c6.7575684,17.7996216,11.7055054,36.3665771,20.7245789,53.2183228c13.9552002,26.0745239,34.4917297,46.578949,57.5977783,64.4865112c11.1002197,8.6028748,28.9185791,6.002594,37.6313477-4.0068665c2.24646-2.5809937,2.3142395-4.4786377,0.4032288-7.2754822c-4.280365-6.2648621-10.0193176-10.659668-16.8648071-14.0585938c15.8412476-5.6034241,37.1801758,10.6776428,35.3347778,26.7775574c-0.6023254,5.2549744-4.6567993,8.2103577-8.7299194,10.7354126c-9.2272034,5.7204285-19.7241516,7.0945435-30.2319641,8.0661316c-4.7371826,0.4379883-9.5475159,0.3161621-14.3129578,0.1378784c-3.3866272-0.126709-5.1646729,0.2607727-5.7848511,4.4816895c-1.9747009,13.4391479-5.9188232,26.2036133-13.2948914,37.9518433c-3.9723206,6.3270874-1.647522,13.7719116,2.5527649,19.0593262c6.1125793,7.6946411,5.214447,14.5512085,1.1467896,22.4679565c-2.8901672,5.6248779-4.8356323,11.7485962-7.0345459,17.711853c-2.8796082,7.8093872-8.9065552,11.2683716-16.6516724,12.6486816c-2.87677,0.5126953-4.4595032-1.0057983-5.9115906-3.0424805c-1.6645203-2.3346558,0.3112793-3.6556396,1.4637451-5.1372681c3.2453003-4.171875,9.2102966-5.7858276,10.8348999-11.4956665c0.2307129-2.9917603,1.3491821-5.6906128,2.5527954-7.8487549c-0.6338806,1.8670654-1.6990356,4.0022583-4.027832,5.1943359c-3.7109985,5.6373901-9.8742371,7.0287476-15.7071228,8.7818604c-2.911499,0.8751831-6.4062805,0.7639771-7.6430054-2.6860962c-1.0898743-3.0404663,1.7692566-4.6675415,3.9830322-5.8504639c6.3257751-3.380249,11.3115845-8.0239868,14.6856079-14.3692627c2.2398682-4.2122803,3.2556458-8.7102051,1.3971863-13.1907959c-2.7391663-6.6039429-5.6147461-13.3164063-10.7609253-18.4243774c-9.9851379-9.9107666-11.226532-22.2717896-8.9804382-34.836731c1.3340759-7.4629822-0.6202698-12.8043823-5.0839844-17.9403381c-2.7372131-3.1493835-5.7192688-6.1586609-9.5442505-8.0044861c-8.8929138-4.291626-15.8302612-11.2498474-23.6661072-16.9883423c-9.1353149-6.6903381-16.4842529-14.8153992-22.1724091-24.541748c-0.6955414-1.1893921-1.5760345-2.3094788-2.5455933-3.2885742c-0.9479218-0.9571838-2.260437-0.8134155-3.3500366-0.2585144c-1.7034302,0.8676453-0.3753815,1.9919739-0.0423431,2.9634094c1.3500519,3.938446,2.88974,7.8181763,4.0732727,11.8045349c0.5535736,1.8648987,0.6060333,3.9222107,0.6184998,5.8940125c0.0197601,3.1227722-1.5323944,5.536499-4.5522003,6.2082825c-3.1117249,0.6922913-4.6515503-1.719574-5.6528015-4.2150269c-2.0699463-5.1585999-3.968689-10.3857117-6.0181427-15.5527954c-0.800705-2.0185852-1.8175507-3.951416-2.7358856-5.9232483c-1.7492065-1.6690369-1.8136292-3.7905579-1.7248535-5.3747864C227.9775391,428.6158752,228.5107117,432.2857971,226.9818115,435.7677612z">
                                                </path>
                                                <path class="st0"
                                                    d="M82.8681717,425.9114075c0.4994965,0.1192322,0.9990005,0.2384949,1.498497,0.3577576c0.401413,5.8812256,0.7817917,11.7640381,1.2079086,17.6435242c1.7253723,23.8053894,3.2235107,47.6311035,5.3177109,71.4042053c0.8380127,9.5132446-2.9869843,17.8947754-4.8780823,26.715332c-5.5354996,25.8197021-11.4249344,51.5679932-17.5438232,77.2565918c-3.3494797,14.0617676-19.6632118,20.1727905-31.1679878,12.118042c-1.6205711-1.1345215-3.2077332-1.9753418-2.170723-4.6970825">
                                                </path>
                                                <path class="st0"
                                                    d="M88.315712,199.8567047c-0.0072174,22.6533203-18.3877106,41.2080994-40.8219337,41.2090149c-22.3617115,0.0009155-41.0226021-18.8903503-40.7897606-41.293335c0.2374344-22.8478394,18.4639034-40.8996124,41.1662788-40.7717133C70.156395,159.1262207,88.3228531,177.4770966,88.315712,199.8567047z">
                                                </path>
                                                <path class="st0"
                                                    d="M84.2726212,280.5383606c25.684227,9.305603,48.3818283-0.0149231,71.0393906-9.4345703c4.0252228-1.6734924,7.821701-3.8944702,11.8371582-5.5949402c6.9649658-2.9494934,15.2343445-0.0281677,18.4806671,6.332489c3.5892181,7.0324097,1.5214691,15.3017883-5.7514801,18.9496765c-26.5028534,13.2928467-53.8213425,23.5629272-84.3478317,20.8465271c-11.0788422-0.9858093-11.1040955-0.8052063-11.2409592-11.5537109c-0.0404816-3.1777954-0.0146866-6.3565369-0.0165787-9.5348206C84.2710953,287.3898621,84.2726212,284.2306824,84.2726212,280.5383606z">
                                                </path>
                                                <path class="st0"
                                                    d="M262.6502991,238.7232971c2.2059937-0.1350098,3.8241577,0.1698456,4.148407,2.1394196c0.5070801,3.0804596-1.1702881,4.8867493-3.9754028,5.7179565c-8.1731873,2.4218597-16.3503113,4.8314362-24.5460205,7.1756897c-9.3382111,2.6710968-18.6990814,5.2624359-28.0467529,7.9006805c-0.9508362,0.2683411-1.8626099,0.8241882-2.819046,0.8966675c-3.2006226,0.2424316-4.7166138-2.5646973-5.5497589-4.5592957c-0.892807-2.1378479,2.0807953-2.170639,3.6100616-2.6256561c17.4732056-5.1993561,34.9595337-10.3545074,52.4494171-15.497345C259.6297607,239.3690338,261.385437,239.0270844,262.6502991,238.7232971z">
                                                </path>
                                                <path class="st0"
                                                    d="M85.290863,363.9087524c20.3267975,13.8998108,43.5489349,22.153595,70.4776764,23.0765991c3.9732056,0,7.9677582,0.2608337,11.914505-0.0620117c5.7043152-0.4667969,10.6827087-4.9646301,11.7677155-10.2233887c1.2607727-6.1101685-0.8437042-10.8893127-5.8714447-14.4888c-3.1160126-2.2309265-6.6440735-2.4277649-10.2679749-2.2137451c-12.0544128,0.7120361-23.8085022-1.0048828-35.2296906-4.7585144c-16.7133179-5.4928894-30.6641464-14.88797-42.853096-26.7328491">
                                                </path>
                                                <path class="st0"
                                                    d="M52.5328789,334.172821c-8.6047707-9.9554749-15.7218971-20.9570313-21.5154972-32.7915039c-3.9062233-7.9790344-1.8537788-15.1369629,5.5126591-19.255127c6.4452705-3.6029663,14.7614441-1.143158,18.8473854,6.1254883c5.561924,9.8942566,11.3995438,19.5653076,18.7293243,28.2696228c3.5486145,4.2141113,7.24823,8.2204895,11.1218033,11.9847412l-0.0206223-11.7068787c0-11.4970398,0.2195053-21.3773804-0.0450363-31.244751c-0.5768967-21.5117188-18.7354507-39.5995636-40.2653732-40.3843842c-24.519352-0.8938293-44.2172165,18.4640656-44.3040848,43.8795929c-0.1278996,37.4017944-0.027329,74.8043823-0.0437264,112.2066345c-0.0042998,9.849884,2.7135139,18.8776245,8.456974,26.8471985c1.9666672,2.7289734,2.8915539,5.4969788,3.1012211,8.7738342c1.6634254,25.9962158,3.3824549,51.9889221,5.1514053,77.978241c0.2885227,4.2398071-0.3034611,8.3230591-1.4009199,12.3768311c-7.2638273,26.8302612-14.4895401,53.6709595-21.8197594,80.4830322c-1.8744774,6.8562622-0.6259432,13.0422363,3.5518944,18.5932617c4.9325552,6.553833,11.6189756,9.7611084,19.7969742,8.3607178c8.7183132-1.492981,14.9560299-6.4816895,17.3456745-15.2321777c6.9551201-25.46875,13.601532-51.0223389,20.6356468-76.468811c3.0791397-11.138916,5.5174713-22.0500488,4.243576-33.9118042c-2.1220436-19.7596436-2.9207039-39.6598206-4.3939209-59.4920654c-0.2520828-3.3933105,0.5855713-5.1474609,4.0415573-6.6787109c16.6310387-7.3686218,25.5580711-20.2545471,25.9435234-38.6238708c0.1877289-8.948822-0.0827942-17.9073486,0.1110611-26.8558655l-0.0237579-13.4973145C73.4405746,355.8053589,62.5719452,345.7876587,52.5328789,334.172821z">
                                                </path>
                                                <path class="st0"
                                                    d="M85.2285538,328.5060425c-3.8735733-3.7642517-7.5731888-7.7706299-11.1218033-11.9847412c-7.3297806-8.7043152-13.1674004-18.3753662-18.7293243-28.2696228c-4.0859413-7.2686462-12.4021149-9.7284546-18.8473854-6.1254883c-7.3664379,4.1181641-9.4188824,11.2760925-5.5126591,19.255127c5.7936001,11.8344727,12.9107265,22.8360291,21.5154972,32.7915039c10.0390663,11.6148376,20.9076958,21.6325378,32.7579842,29.7359314">
                                                </path>
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="cntnt">
                                        <p><strong>PetPalCare Play Dates:</strong> Lorem ipsum dolor sit amet
                                            consectetur
                                            adipisicing elit. Voluptatum
                                            reprehenderit ea cumque at! Deleniti consectetur nemo quod expedita odio
                                            optio doloremque.Quisquam, illum voluptates! Est cum culpa.
                                        </p>
                                    </div>
                                </div>
                            </li>
                        </ul>

                    </div>
                </div>
            </section>
            <!-- =========== -->
            <!-- ======== -->
            <section id="how_works">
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
            <!-- bala -->
            <section class="sec_experience">
                <div class="contain">
                    <div class="flex">
                        <div class="col col1">
                            <div class="sec_heading">
                                <h1 class="secHeading">Guaranteed Wag-Inducing Experience</h1>
                                <p class="pre">Enjoy your time away knowing your fur kid is being cared for with as much
                                    love as
                                    you give them. </p>
                            </div>
                        </div>
                        <div class="col col2">
                            <div class="owl-exp owl-carousel owl-theme" class="">
                                <div class="item">
                                    <div class="inner">
                                        <div class="image">
                                            <img src="<?= base_url('assets/images/shutterstock_655467991-min.jpg')?>"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <ul class="stars">
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                            </ul>
                                            <div class="detail">
                                                <p>My sweet fur baby, Ziggy, had the wonderful opportunity of
                                                    staying with Kyss and her family for 5 days. He came home exhausted!
                                                    Kyss
                                                    sent
                                                    me photos and videos of Ziggy playing and having fun with his new
                                                    friends -
                                                    he
                                                    was having a blast!</p>
                                            </div>
                                            <div class="name">
                                                <h4>Lori R</h4>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="inner">
                                        <div class="image">
                                            <img src="<?= base_url('assets/images/shutterstock_655467991-min.jpg')?>"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <ul class="stars">
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                            </ul>
                                            <div class="detail">
                                                <p>My sweet fur baby, Ziggy, had the wonderful opportunity of
                                                    staying with Kyss and her family for 5 days. He came home exhausted!
                                                    Kyss
                                                    sent
                                                    me photos and videos of Ziggy playing and having fun with his new
                                                    friends -
                                                    he
                                                    was having a blast!</p>
                                            </div>
                                            <div class="name">
                                                <h4>Lori R</h4>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="inner">
                                        <div class="image">
                                            <img src="<?= base_url('assets/images/shutterstock_655467991-min.jpg')?>"
                                                alt="">
                                        </div>
                                        <div class="content">
                                            <ul class="stars">
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                                <li><img src="<?= base_url('assets/images/star.png')?>" alt=""></li>
                                            </ul>
                                            <div class="detail">
                                                <p>My sweet fur baby, Ziggy, had the wonderful opportunity of
                                                    staying with Kyss and her family for 5 days. He came home exhausted!
                                                    Kyss
                                                    sent
                                                    me photos and videos of Ziggy playing and having fun with his new
                                                    friends -
                                                    he
                                                    was having a blast!</p>
                                            </div>
                                            <div class="name">
                                                <h4>Lori R</h4>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </section>
            <!-- =====sec_experience -->

            <section class="sec_team">

                <div class="shape-1">
                    <img src="<?= base_url('assets/images/home-1-bg.svg')?>" alt="">
                </div>
                <div class="contain">
                    <div class="sec_heading">
                        <h1 class="secHeading">Our Professionals</h1>
                        <p class="pre">Enjoy your time away knowing your fur kid is being cared for with as much love as
                            you give them. </p>
                    </div>
                    <div class="owl-team owl-carousel owl-theme" class="">
                        <!-- <div class="item">
                            <div class="inner">
                                <div class="content">
                                    <div class="image">
                                        <img class="img" src="<?= base_url('assets/images/prof-1.jpeg')?>" alt="">
                                    </div>
                                    <h4>liwes</h4>
                                    <p>CEO</p>
                                    <ul>
                                        <li><img src="<?= base_url('assets/images/facebook.png')?>" alt=""></li>
                                        <li><img src="<?= base_url('assets/images/twitter.png')?>" alt=""></li>
                                        <li><img src="<?= base_url('assets/images/instagram.png')?>" alt=""></li>

                                    </ul>
                                </div>
                            </div>
                        </div> -->
                        <div class="item">
                            <div class="inner">

                                <div class="col">

                                    <div class="paw-1"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="paw-2"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="paw-3"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>

                                    <div class="image">
                                        <img src="<?= base_url('assets/images/testi.jpg')?>" alt="">
                                    </div>
                                    <div class="cntnt">
                                        <h4>Mathus Willy</h4>
                                        <h6>Financial Analyst</h6>
                                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nihil minus aperiam
                                            itaque.</p>
                                    </div>
                                    <ul class="social-links">
                                        <li>
                                            <div class="image1">
                                                <a href=""><img src="<?= base_url('assets/images/facebook.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="image1">
                                                <a href=""><img src="<?= base_url('assets/images/instagram.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="image1">
                                                <a href=""> <img src="<?= base_url('assets/images/twitter.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="inner">
                                <div class="col">
                                    <div class="paw-1"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="paw-2"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="paw-3"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="image">
                                        <img src="<?= base_url('assets/images/testi-3.jpg')?>" alt="">
                                    </div>
                                    <div class="cntnt">
                                        <h4>Mathus Willy</h4>
                                        <h6>Financial Analyst</h6>
                                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nihil minus aperiam
                                            itaque.</p>
                                    </div>
                                    <ul class="social-links">
                                        <li>
                                            <div class="image1">
                                                <a href=""><img src="<?= base_url('assets/images/facebook.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="image1">
                                                <a href=""> <img src="<?= base_url('assets/images/instagram.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="image1">
                                                <a href=""> <img src="<?= base_url('assets/images/twitter.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="inner">
                                <div class="col">
                                    <div class="paw-1"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="paw-2"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="paw-3"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="image">
                                        <img src="<?= base_url('assets/images/testi-2.jpg')?>" alt="">
                                    </div>
                                    <div class="cntnt">
                                        <h4>Mathus Willy</h4>
                                        <h6>Financial Analyst</h6>
                                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nihil minus aperiam
                                            itaque.</p>
                                    </div>
                                    <ul class="social-links">
                                        <li>
                                            <div class="image1">
                                                <a href=""> <img src="<?= base_url('assets/images/facebook.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="image1">
                                                <a href=""> <img src="<?= base_url('assets/images/instagram.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="image1">
                                                <a href=""> <img src="<?= base_url('assets/images/twitter.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="inner">
                                <div class="col">
                                    <div class="paw-1"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="paw-2"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="paw-3"> <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                    </div>
                                    <div class="image">
                                        <img src="<?= base_url('assets/images/testi-2.jpg')?>" alt="">
                                    </div>
                                    <div class="cntnt">
                                        <h4>Mathus Willy</h4>
                                        <h6>Financial Analyst</h6>
                                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nihil minus aperiam
                                            itaque.</p>
                                    </div>
                                    <ul class="social-links">
                                        <li>
                                            <div class="image1">
                                                <a href=""><img src="<?= base_url('assets/images/facebook.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="image1">
                                                <a href=""> <img src="<?= base_url('assets/images/instagram.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="image1">
                                                <a href=""> <img src="<?= base_url('assets/images/twitter.png')?>"
                                                        alt=""></a>
                                            </div>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </section>
            <!-- =======team===== -->
            <section id="sec_prof">
                <div class="contain">
                    <div class="flex">
                        <div class="col col1">
                            <div class="content">
                                <h1 class="secHeading">We’re the pet person’s pet people.</h1>
                                <p class="pre">
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ducimus molestiae ullam,
                                    accusantium repellendus, temporibus voluptate, blanditiis qui obcaecati tempora enim
                                    eaque quos. Error quae exercitationem illum expedita modi sequi? Amet.
                                </p>
                                <p class="pre">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Culpa ipsam
                                    neque sed
                                    expedita aliquam doloremque deserunt exercitationem dolorum inventore minus
                                    laboriosam ipsa beatae, maiores saepe quasi reprehenderit quis cumque quod!</p>
                                <div class="bTn"><a href="" class="webBtn colorBtn">Fetch A
                                        Sitter <i class="fi-arrow-right"></i></a></div>
                            </div>
                        </div>
                        <div class="col col2">

                            <div class="image">
                                <img src="<?= base_url('assets/images/prof-1.jpeg')?>" alt="">

                            </div>

                        </div>
                    </div>
                </div>

            </section>

            <!-- ============= -->
            <!-- professional -->

            <section class="sec_gallaey">
                <div class="contain">
                    <div class="content text-center">
                        <h1 class="secHeading">Great Click With Our Happy Customers</h1>
                        <p class="pre">With Puppy Friends Social Club, your pet stays in a sitter’s home or yours,
                            whether you’re traveling or just out for the day. Here’s how it works.</p>
                    </div>
                    <div class="flex">
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img class="main_img" src="<?= base_url('assets/images/prof-2.jpeg')?>" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img class="main_img" src="<?= base_url('assets/images/prof-3.jpeg')?>" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img class="main_img" src="<?= base_url('assets/images/prof-4.jpeg')?>" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img class="main_img" src="<?= base_url('assets/images/prof-6.jpeg')?>" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img class="main_img" src="<?= base_url('assets/images/prof-5.jpeg')?>" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image">
                                    <img class="main_img" src="<?= base_url('assets/images/prof-7.jpeg')?>" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- ====sec_gallaey====== -->
            <section id="sec_news">
                <div class="contain text-center">
                    <div class="content">
                        <h1 class="secHeading">Latest News</h1>
                        <p class="pre">With Puppy Friends Social Club, your pet stays in a sitter’s home or yours,
                            whether you’re traveling or just out for the day. Here’s how it works.</p>
                    </div>
                    <div class="lst flex">
                        <div class="col">
                            <div class="inner">

                                <div class="image"><img class="main_img"
                                        src="<?= base_url('assets/images/news-2.jpeg')?>" alt="">
                                    <div class="date_it">
                                        <!-- <div class="dog_foot">
                                            <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                        </div> -->
                                        <span>10</span>
                                        <span>Jul</span>
                                    </div>
                                </div>
                                <div class="cntnt">
                                    <h3>Tips and tricks: Puppy’s First Grooming</h3>
                                    <p>Collaboratively administrate empowered markets via plug-and-play networks.</p>
                                    <div class="cta">
                                        <a href="">Read More <i class="fa fa-angle-double-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image"><img class="main_img"
                                        src="<?= base_url('assets/images/news-1.jpeg')?>" alt="">
                                    <div class="date_it">
                                        <!-- <div class="dog_foot">
                                            <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                        </div> -->
                                        <span>10</span>
                                        <span>Jul</span>
                                    </div>
                                </div>
                                <div class="cntnt">

                                    <h3>Cat Health – Keeping Them Purr-fect</h3>
                                    <p>Holistically pontificate installed base portals after maintainable products.</p>
                                    <div class="cta">
                                        <a href="">Read More <i class="fa fa-angle-double-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="inner">
                                <div class="image"><img class="main_img"
                                        src="<?= base_url('assets/images/news-3.jpeg')?>" alt="">
                                    <div class="date_it">
                                        <!-- <div class="dog_foot">
                                            <img src="<?= base_url('assets/images/paws.png')?>" alt="">
                                        </div> -->
                                        <span>10</span>
                                        <span>Jul</span>
                                    </div>
                                </div>
                                <div class="cntnt">

                                    <h3>14 Foods You Can Share with Your Dog</h3>
                                    <p>Collaboratively administrate turnkey channels whereas virtual e-tailers.</p>
                                    <div class="cta">
                                        <a href="">Read More <i class="fa fa-angle-double-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- ====== -->
            <section id="sec_cta">
                <div class="container">
                    <div class="content">
                        <div class="inner">
                            <div class="cta-left">
                                <h3>WE SERVE YOU THE BEST</h3>
                            </div>
                            <div class="cta-right">
                                <div class="cta-call">
                                    <div class="call-icon">
                                        <i class="fa fa-phone"></i>
                                    </div>
                                    <div class="call-number">
                                        <a href="tel:9200368090">+92 (003) 68-090</a>
                                        <p>Call to Our Experts</p>
                                    </div>
                                </div>
                                <div class="btn-box">
                                    <a href="" class="webBtn thm-btn">Join Now</a>
                                </div>
                            </div>
                            <div class="cta-img">
                                <img src="<?= base_url('assets/images/news-1.jpeg')?>" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- ======sec_news==== -->


            <section id="location" class="locations">


                <div class="contain">
                    <h1 class="secHeading text-center"><?= $site_content['cities_heading']?></h1>
                    <ul class="lst flex">
                        <?php foreach ($cities as $key => $city): ?>
                        <li><a href="<?= site_url('search?city='.$city->city.', '.$city->state)?>"><?= $city->city?>,
                                <?= $city->state?></a></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            </section>
            <!-- location -->


            <script type="text/javascript">
            $(function() {
                $(document).on('click', '.selectLst > li > .lnk', function() {
                    var radio = $(this).data('radio');
                    // $(this).parents('.selectLst').find('.lnk').removeClass('active');
                    $(this).toggleClass('active');
                    $(this).parents('.txtGrp').children('input[type="hidden"]').val(radio);
                });
                $(document).on('click', '#banner form button.txtBox', function() {
                    var days = $(this).attr('data-days');
                    $(this).parents('form').find('div[data-days]').removeClass('active');
                    $(this).parents('form').find('button[data-days]').removeClass('active');
                    $(this).parents('form').find(this).addClass('active');
                    $(this).parents('form').find('div[data-days = ' + days + ']').addClass('active');
                });

                /*$(document).on('click', '[data-form="main"] .head .lblBtn > *', function(){
                    $('[data-form="cat"]').show();
                    $('[data-form="dog"]').hide();
                });*/

                $(document).on('change', 'input[name="animal"]', function(e) {
                    if (!$("#dog").prop('checked') && $("#cat").prop('checked')) {
                        $('[data-form="dog"]').hide();
                        $('[data-form="cat"]').show();
                        $('[data-form="main"] .nav-tabs > li:nth-child(n+4)').addClass('none');
                        $('a[href="#Drop-in-Visits"] em').addClass('hidden');
                    } else {
                        $('[data-form="dog"]').show();
                        $('[data-form="cat"]').hide();
                        $('[data-form="main"] .nav-tabs > li:nth-child(n+4)').removeClass('none');
                        $('a[href="#Drop-in-Visits"] em').removeClass('hidden');
                    }

                    $("#cat").prop('checked') ? $('input[name="cat"').val('cat') : $('input[name="cat"')
                        .val('');
                    $("#dog").prop('checked') ? $('input[name="dog"').val('dog') : $('input[name="dog"')
                        .val('');
                });
            });
            </script>
        </main>
        <?php $this->load->view('includes/footer'); ?>
    </body>

</html>