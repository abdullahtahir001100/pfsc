<!doctype html>
<html>
<head>
    <title>Book Now – Puppy Friends Social Club</title>
    <!-- <title><?= !empty($site_content['page_title'])?$site_content['page_title'].' - ':'Book Now - '?><?= $site_settings->site_name?></title> -->
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
    <?php get_header() ?>
<main>


<section id="bookNow">
	<div class="contain">
        <h1 class="secHeading">Book Now</h1>
        <div class="outer">
            <div class="proBlk srchItm blk">
                <div class="icoBlk">
                    <div class="ico"><img src="https://herosolutions.com.pk/sarim/pfsc/v/p150x150/d709f38ef758b5066ef31b18039b8ce5_1580903880_5958.jpg" alt="Jennifer Kem"></div>
                    <div class="rateBlk">
                        <div class="rating"><div class="rateYo"></div><!-- <strong>(0 reviews)</strong>--></div>
                    </div>
                </div>
                <div class="txt">
                    <h2>Jennifer Kem
                        <span class="bg_check">
                            <em><strong>Verified Background Check</strong>This sitter has successfully passed a basic background check by a third party provider.</em>
                        </span><span class="mem_check">
                            <em><strong>Membership Approved</strong>This sitter has approved PFSC membership.</em>
                        </span>
                    </h2>
                    <div class="slogan">Testing Profile Heading</div>
                    <div class="locate">New York, NY, 10001</div>
                    <div class="price"><em>50<small>/per night</small></em></div>
                    <h4>Total: <span class="color">$ <em>60</em></span></h4>
                </div>
            </div>
            <div class="dataBlk blk">
                <div data-form="main">
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#PFSC-Vacations"><img src="images/icon-boarding.svg" alt=""><span>PFSC <em>Vacations</em></span></a></li>
                        <li><a data-toggle="tab" href="#House-Sitting"><img src="images/icon-home.svg" alt=""><span>House <em>Sitting</em></span></a></li>
                        <li><a data-toggle="tab" href="#Drop-in-Visits"><img src="images/icon-food.svg" alt=""><span>Drop-in <em>Visits</em></span></a></li>
                        <li><a data-toggle="tab" href="#PFSC-Day-Care"><img src="images/icon-sun.svg" alt=""><span>PFSC <em>Day Care</em></span></a></li>
                        <li><a data-toggle="tab" href="#Grooming-and-Baths"><img src="images/icon-grooming.svg" alt=""><span>Grooming <em>& Baths</em></span></a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="PFSC-Vacations" class="tab-pane active in">
                            <form action="search.php" method="post">
                                <div class="formRow row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                        <h4>PFSC Vacations near</h4>
                                        <input type="text" name="" id="" class="txtBox" placeholder="Zip code or Address">
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                        <h4>For these days</h4>
                                        <div class="flexGrp">
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="Drop off">
                                            <em>&#8594;</em>
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="Pick up">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div id="House-Sitting" class="tab-pane">
                            <form action="search.php" method="post">
                                <div class="formRow row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                        <h4>House Sitting near</h4>
                                        <input type="text" name="" id="" class="txtBox" placeholder="Zip code or Address">
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                        <h4>For these days</h4>
                                        <div class="flexGrp">
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="Start date">
                                            <em>&#8594;</em>
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="End date">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div id="Drop-in-Visits" class="tab-pane">
                            <form action="search.php" method="post">
                                <div class="formRow row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                        <h4>Drop-In Visits near</h4>
                                        <input type="text" name="" id="" class="txtBox" placeholder="Zip code or Address">
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                        <h4>How often do you need this service? (Drop-In)</h4>
                                        <div class="flexGrp">
                                            <button type="button" class="txtBox active" data-days="one-time"><i class="fi-dice"></i> One Time</button>
                                            <em></em>
                                            <button type="button" class="txtBox" data-days="repeat"><i class="fi-sync"></i> <em>Repeat</em> Weekly</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp active" data-days="one-time">
                                        <h4>For these days</h4>
                                        <div class="flexGrp">
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="Start date">
                                            <em>&#8594;</em>
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="End date">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12" data-days="repeat">
                                        <div class="formRow row">
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-7 txtGrp">
                                                <h4>For which days?</h4>
                                                <ul class="selectLst daysLst">
                                                    <li><div data-radio="days" class="lnk">S</div></li>
                                                    <li><div data-radio="days" class="lnk">M</div></li>
                                                    <li><div data-radio="days" class="lnk">T</div></li>
                                                    <li><div data-radio="days" class="lnk">W</div></li>
                                                    <li><div data-radio="days" class="lnk">T</div></li>
                                                    <li><div data-radio="days" class="lnk">F</div></li>
                                                    <li><div data-radio="days" class="lnk">S</div></li>
                                                </ul>
                                                <input type="hidden" name="days" id="" value="">
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-5 txtGrp">
                                                <h4>Start date</h4>
                                                <input type="text" name="" id="" class="txtBox datepicker" placeholder="Start date">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div id="PFSC-Day-Care" class="tab-pane">
                            <form action="search.php" method="post">
                                <div class="formRow row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                        <h4>PFSC Day Care near</h4>
                                        <input type="text" name="" id="" class="txtBox" placeholder="Zip code or Address">
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                        <h4>How often do you need this service? (PFSC Day Care)</h4>
                                        <div class="flexGrp">
                                            <button type="button" class="txtBox active" data-days="one-time"><i class="fi-dice"></i> One Time</button>
                                            <em></em>
                                            <button type="button" class="txtBox" data-days="repeat"><i class="fi-sync"></i> <em>Repeat</em> Weekly</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp active" data-days="one-time">
                                        <h4>For these days</h4>
                                        <div class="flexGrp">
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="Start date">
                                            <em>&#8594;</em>
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="End date">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12" data-days="repeat">
                                        <div class="formRow row">
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-7 txtGrp">
                                                <h4>For which days?</h4>
                                                <ul class="selectLst daysLst">
                                                    <li><div data-radio="days" class="lnk">S</div></li>
                                                    <li><div data-radio="days" class="lnk">M</div></li>
                                                    <li><div data-radio="days" class="lnk">T</div></li>
                                                    <li><div data-radio="days" class="lnk">W</div></li>
                                                    <li><div data-radio="days" class="lnk">T</div></li>
                                                    <li><div data-radio="days" class="lnk">F</div></li>
                                                    <li><div data-radio="days" class="lnk">S</div></li>
                                                </ul>
                                                <input type="hidden" name="days" id="" value="">
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-5 txtGrp">
                                                <h4>Start date</h4>
                                                <input type="text" name="" id="" class="txtBox datepicker" placeholder="Start date">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div id="Grooming-and-Baths" class="tab-pane">
                            <form action="search.php" method="post">
                                <div class="formRow row">
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-12 txtGrp">
                                        <h4>Grooming & Baths near</h4>
                                        <input type="text" name="" id="" class="txtBox" placeholder="Zip code or Address">
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-12 txtGrp">
                                        <h4>How often do you need this service? (Grooming & Baths)</h4>
                                        <div class="flexGrp">
                                            <button type="button" class="txtBox active" data-days="one-time"><i class="fi-dice"></i> One Time</button>
                                            <em></em>
                                            <button type="button" class="txtBox" data-days="repeat"><i class="fi-sync"></i> <em>Repeat</em> Weekly</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp active" data-days="one-time">
                                        <h4>For these days</h4>
                                        <div class="flexGrp">
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="Start date">
                                            <em>&#8594;</em>
                                            <input type="text" name="" id="" class="txtBox datepicker" placeholder="End date">
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12" data-days="repeat">
                                        <div class="formRow row">
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 col-xx-7 txtGrp">
                                                <h4>For which days?</h4>
                                                <ul class="selectLst daysLst">
                                                    <li><div data-radio="days" class="lnk">S</div></li>
                                                    <li><div data-radio="days" class="lnk">M</div></li>
                                                    <li><div data-radio="days" class="lnk">T</div></li>
                                                    <li><div data-radio="days" class="lnk">W</div></li>
                                                    <li><div data-radio="days" class="lnk">T</div></li>
                                                    <li><div data-radio="days" class="lnk">F</div></li>
                                                    <li><div data-radio="days" class="lnk">S</div></li>
                                                </ul>
                                                <input type="hidden" name="days" id="" value="">
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-5 txtGrp">
                                                <h4>Start date</h4>
                                                <input type="text" name="" id="" class="txtBox datepicker" placeholder="Start date">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <form action="" method="post">
                    <div class="petBlk">
                        <h4>My Pets</h4>
                        <select name="" id="" class="txtBox selectpicker">
                            <option value="">Cheeko</option>
                            <option value="">Indro</option>
                            <option value="">Jannee</option>
                        </select>
                    </div>
                    <div class="petBlk addNewPet hidden">
                        <h4>Pet Detail</h4>
                        <div class="formRow row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                <input type="text" name="" id="" class="txtBox" placeholder="Pet Name">
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                <select name="" id="" class="txtBox selectpicker">
                                    <option value="">Dog breed(s)</option>
                                    <option value="">Afghan Hound</option>
                                    <option value="">Akbash Dog</option>
                                    <option value="">Alaskan Husky</option>
                                    <option value="">American Bulldog</option>
                                    <option value="">American Bully</option>
                                    <option value="">Argentine Dogo</option>
                                    <option value="">Australian Bulldog</option>
                                    <option value="">Billy</option>
                                    <option value="">Black Russian Terrier</option>
                                    <option value="">Bulldog</option>
                                    <option value="">Bully Kutta</option>
                                    <option value="">Cat</option>
                                    <option value="">Dunker</option>
                                    <option value="">Dutch Smoushond</option>
                                    <option value="">English Foxhound</option>
                                    <option value="">Fox Terrier</option>
                                    <option value="">French Bulldog</option>
                                    <option value="">German Shepherd Dog</option>
                                    <option value="">Mexican Hairless Dog</option>
                                    <option value="">Papillon</option>
                                    <option value="">Parson Russell Terrier</option>
                                    <option value="">Sloughi</option>
                                    <option value="">Slovak Cuvac</option>
                                    <option value="">Slovakian Rough-haired Pointer</option>
                                </select>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                <input type="text" name="" id="" class="txtBox" placeholder="Weight (lbs)">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                <input type="text" name="" id="" class="txtBox" placeholder="Age (years)">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                <input type="text" name="" id="" class="txtBox" placeholder="Age (months)">
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12">
                                <div class="gender flex">
                                    <span class="auto semi">Gender</span>
                                    <span class="lblBtn">
                                        <input type="radio" name="gender" id="male" checked="">
                                        <label for="male">Male</label>
                                    </span>
                                    <span class="lblBtn">
                                        <input type="radio" name="gender" id="female">
                                        <label for="female">Female</label>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="txtGrp">
                        <a href="javascript:void(0)" class="newPet popBtn" data-popup="add-pet">+ Add another pet</a>
                    </div>
                    <div class="txtGrp">
                        <textarea name="" id="" class="txtBox" placeholder="Share a little info"></textarea>
                    </div>
                    <div class="txtGrp">
                        <a href="javascript:void(0)" class="newPet popBtn" data-popup="add-pet">+ Add another pet</a>
                    </div>
                    <div class="bTn text-center txtGrp">
                        <button type="submit" class="webBtn colorBtn">Submit Request</button>
                    </div>
                    <p class="text-center small">Contact Chris for free without obligation. You decide when to finalize the booking by paying with PFSC. All bookings are covered by The PFSC Guarantee, which includes veterinary coverage and more.</p>
                </form>
            </div>
        </div>
	</div>
    <div class="popup" data-popup="add-pet">
        <div class="tableDv">
            <div class="tableCell">
                <div class="contain">
                    <div class="_inner">
                        <div class="crosBtn"></div>
                        <h2>Add new Pet</h2>
                        <form action="" method="post">
                            <div class="row formRow">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                    <h4>What type of pet?</h4>
                                    <ul class="selectLst">
                                        <li><div data-radio="petType" class="lnk">Dog</div></li>
                                        <li><div data-radio="petType" class="lnk">Cat</div></li>
                                    </ul>
                                    <input type="hidden" name="petType" id="" value="">
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12">
                                    <hr>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                    <input type="text" name="" id="" class="txtBox" placeholder="Name">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                    <select name="" id="" class="txtBox selectpicker">
                                        <option value="">Dog breed(s)</option>
                                        <option value="">Afghan Hound</option>
                                        <option value="">Akbash Dog</option>
                                        <option value="">Alaskan Husky</option>
                                        <option value="">American Bulldog</option>
                                        <option value="">American Bully</option>
                                        <option value="">Argentine Dogo</option>
                                        <option value="">Australian Bulldog</option>
                                        <option value="">Billy</option>
                                        <option value="">Black Russian Terrier</option>
                                        <option value="">Bulldog</option>
                                        <option value="">Bully Kutta</option>
                                        <option value="">Cat</option>
                                        <option value="">Dunker</option>
                                        <option value="">Dutch Smoushond</option>
                                        <option value="">English Foxhound</option>
                                        <option value="">Fox Terrier</option>
                                        <option value="">French Bulldog</option>
                                        <option value="">German Shepherd Dog</option>
                                        <option value="">Mexican Hairless Dog</option>
                                        <option value="">Papillon</option>
                                        <option value="">Parson Russell Terrier</option>
                                        <option value="">Sloughi</option>
                                        <option value="">Slovak Cuvac</option>
                                        <option value="">Slovakian Rough-haired Pointer</option>
                                    </select>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                    <input type="text" name="" id="" class="txtBox" placeholder="Weight (lbs)">
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                    <select name="" id="" class="txtBox selectpicker" data-live-search="true">
                                        <option value="Age (years)">Age (years)</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                        <option value="11">11</option>
                                        <option value="12">12</option>
                                        <option value="13">13</option>
                                        <option value="14">14</option>
                                        <option value="15">15</option>
                                        <option value="16">16</option>
                                        <option value="17">17</option>
                                        <option value="18">18</option>
                                        <option value="19">19</option>
                                        <option value="20">20</option>
                                    </select>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                    <select name="" id="" class="txtBox selectpicker" data-live-search="true">
                                        <option value="Age (months)">Age (months)</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                        <option value="11">11</option>
                                        <option value="12">12</option>
                                    </select>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                    <div class="gender flex">
                                        <span class="auto semi">Gender</span>
                                        <span class="lblBtn">
                                            <input type="radio" name="gender" id="male">
                                            <label for="male">Male</label>
                                        </span>
                                        <span class="lblBtn">
                                            <input type="radio" name="gender" id="female">
                                            <label for="female">Female</label>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12">
                                    <hr>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                    <h4>Upload file <a href="?" class="delBtn">Delete all</a></h4>
                                    <button type="button" class="txtBox uploadImg" id="" data-image-src="files">Select file to upload</button>
                                    <div class="upLoadBlk txtBox">
                                        <div class="inside scrollbar">
                                            <ul class="imgLst flex">
                                                <li>
                                                    <div class="image"><img src="../images/dog-looking-at-person-960x540.jpg" alt=""><div class="closeBtn"></div></div>
                                                </li>
                                                <li>
                                                    <div class="image"><img src="../images/fencing-widegate-e1546564006411-960x540.jpg" alt=""><div class="closeBtn"></div></div>
                                                </li>
                                                <li>
                                                    <div class="image"><img src="../images/pets-4415649_1920.jpg" alt=""><div class="closeBtn"></div></div>
                                                </li>
                                                <li>
                                                    <div class="image"><img src="../images/shutterstock_655467991-min.jpg" alt=""><div class="closeBtn"></div></div>
                                                </li>
                                                <li>
                                                    <div class="image"><img src="../images/Eleonora.jpg" alt=""><div class="closeBtn"></div></div>
                                                </li>
                                                <li>
                                                    <div class="image"><img src="../images/shutterstock_667679134-min.jpg" alt=""><div class="closeBtn"></div></div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                    <h4>Spayed or Neutered?</h4>
                                    <ul class="selectLst">
                                        <li><div data-radio="neutered" class="lnk">Yes</div></li>
                                        <li><div data-radio="neutered" class="lnk">No</div></li>
                                    </ul>
                                    <input type="hidden" name="neutered" id="" value="">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                    <h4>Micro-chipped?</h4>
                                    <ul class="selectLst">
                                        <li><div data-radio="microchipped" class="lnk">Yes</div></li>
                                        <li><div data-radio="microchipped" class="lnk">No</div></li>
                                    </ul>
                                    <input type="hidden" name="microchipped" id="" value="">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                    <h4>Along well with dogs</h4>
                                    <ul class="selectLst">
                                        <li><div data-radio="wellDog" class="lnk">Yes</div></li>
                                        <li><div data-radio="wellDog" class="lnk">No</div></li>
                                    </ul>
                                    <input type="hidden" name="wellDog" id="" value="">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                    <h4>Along well with cats?</h4>
                                    <ul class="selectLst">
                                        <li><div data-radio="wellCat" class="lnk">Yes</div></li>
                                        <li><div data-radio="wellCat" class="lnk">No</div></li>
                                    </ul>
                                    <input type="hidden" name="wellCat" id="" value="">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                    <h4>Along well with children?</h4>
                                    <ul class="selectLst">
                                        <li><div data-radio="wellChildren" class="lnk">Yes</div></li>
                                        <li><div data-radio="wellChildren" class="lnk">No</div></li>
                                    </ul>
                                    <input type="hidden" name="wellChildren" id="" value="">
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                    <h4>House-trained</h4>
                                    <ul class="selectLst">
                                        <li><div data-radio="housetrained" class="lnk">Yes</div></li>
                                        <li><div data-radio="housetrained" class="lnk">No</div></li>
                                    </ul>
                                    <input type="hidden" name="housetrained" id="" value="">
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                    <h4>Special requirements</h4>
                                    <textarea name="" id="" class="txtBox" placeholder="Write a little description"></textarea>
                                </div>
                            </div>
                            <input type="file" id="uploadFile" name="uploadFile" class="uploadFile" data-file="">
                            <div class="bTn text-center">
                                <button type="submit" class="webBtn colorBtn">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- bookNow -->


<script type="text/javascript">
    $(function(){
        $(document).on('click', '.selectLst > li > .lnk', function() {
            var radio = $(this).data('radio');
            // $(this).parents('.selectLst').find('.lnk').removeClass('active');
            $(this).toggleClass('active');
            $(this).parents('.frmGrp').children('input[type="hidden"]').val(radio);
        });
        $(document).on('click', '#bookNow form button.txtBox', function(){
            var days = $(this).attr('data-days');
            $(this).parents('form').find('div[data-days]').removeClass('active');
            $(this).parents('form').find('button[data-days]').removeClass('active');
            $(this).parents('form').find(this).addClass('active');
            $(this).parents('form').find('div[data-days = ' + days + ']').addClass('active');
        });
    });
</script>


</main>
<?php $this->load->view('includes/footer');?>
</body>
</html>