<!doctype html>
<html>

    <head>
        <title>Search Results – <?= $site_settings->site_name?></title>
        <?php $this->load->view('includes/site-master'); ?>
        <script type="text/javascript"
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAmqmsf3pVEVUoGAmwerePWzjUClvYUtwM&libraries=geometry,places&ext=.js">
        </script>
    </head>

    <body id="home-page">
        <?php get_header() ?>
        <main>


            <section id="srch">
                <?php if (!empty($city)): ?>
                <h1 class="secHeading text-center" id="SrchHdng">Pet sitters in <?= $city?></h1>
                <?php endif?>
                <div id="layer"></div>
                <div class="topHead">
                    <h1 class="secHeading">Search Result</h1>
                    <ul class="sortLst flex">
                        <li class="srchView active"><a href="javascript:void(0)"><i class="fi-grid"></i></a></li>
                        <li class="fltrView"><a href="javascript:void(0)"><i class="fi-slider"></i></a></li>
                        <li class="mapView"><a href="javascript:void(0)"><i class="fi-map"></i></a></li>
                    </ul>
                </div>
                <div class="internal relative">
                    <div id="formBlk">
                        <div class="headBlk">
                            <h2>Filters</h2>
                            <div class="crosBtn"></div>
                        </div>
                        <div class="inDiv scrollbar">
                            <form action="" method="" id="searchForm">
                                <input type="hidden" name="cmd" value="search">
                                <input type="hidden" name="lat" id="map_lat">
                                <input type="hidden" name="lng" id="map_lng">
                                <?php if (!empty($city)): ?>
                                <input type="hidden" name="city" id="city" value="<?= $city?>">
                                <?php endif ?>
                                <div class="head">
                                    <h4 class="color2">I'm looking for services for my:</h4>
                                    <span class="lblBtn">
                                        <input type="checkbox" name="dog" id="dog" value="dog"
                                            <?= $post['dog']=='dog' || (empty($post['dog']) && empty($post['cat']))?' checked':''?>>
                                        <label for="dog">Dog</label>
                                    </span>
                                    <span class="lblBtn">
                                        <input type="checkbox" name="cat" id="cat" value="cat"
                                            <?= $post['cat']=='cat'?' checked':''?>>
                                        <label for="cat">Cat</label>
                                    </span>
                                </div>
                                <div class="filters">
                                    <div class="inBlk">
                                        <h4>Service Type</h4>
                                        <select name="service" id="service" class="txtBox selectpicker svcSlct">
                                            <?php foreach ($services as $key => $service): ?>
                                            <option data-icon="icon-<?= $service->id?>" value="<?= $service->id?>"
                                                <?= $service->id==$post['service']?' selected':''?>>
                                                <?= $service->title?></option>
                                            <?php endforeach ?>
                                            <!-- 
                                <option value="Dog Boarding" data-subtext="24h stay, at sitter's home">Dog Boarding</option>
                                <option value="House Sitting" data-subtext="Daytime care, at sitter's home">House Sitting</option>
                                <option value="Drop-in Visits" data-subtext="Min. 30-minute walks">Drop-in Visits</option>
                                <option value="Doggy Day Care" data-subtext="Min. 30-minute visits in your home">Doggy Day Care</option>
                                <option value="Dog Walking" data-subtext="24h stay, in your home">Dog Walking</option>
                                 -->
                                        </select>
                                    </div>
                                    <div class="inBlk">
                                        <h4>Dog Boarding near</h4>
                                        <input type="text" name="zip" id="zip" class="txtBox" placeholder="Zip code"
                                            value="<?= $post['zip']?>">
                                    </div>
                                    <div class="inBlk">
                                        <h4>PFSC ride to daycare</h4>
                                        <select name="ride_daycare" id="ride_daycare" class="txtBox selectpicker">
                                            <option value="">Select</option>
                                            <option value="Pick up"
                                                <?= $post['ride_daycare']=='Pick up'?' selected':''?>>Pick up</option>
                                            <option value="Drop off"
                                                <?= $post['ride_daycare']=='Drop off'?' selected':''?>>Drop off</option>
                                        </select>
                                    </div>
                                    <div class="inBlk">
                                        <h4>For these days</h4>
                                        <div class="flexGrp">
                                            <input type="text" name="dropoff_date" id="dropoff_date"
                                                class="txtBox datepicker" placeholder="Drop off"
                                                value="<?= $post['dropoff_date']?>">
                                            <em>&#8594;</em>
                                            <input type="text" name="pickup_date" id="pickup_date"
                                                class="txtBox datepicker" placeholder="Pick up"
                                                value="<?= $post['pickup_date']?>">
                                        </div>
                                    </div>
                                    <!--
                        <div class="inBlk">
                            <h4>Dog breed(s)</h4>
                            <select name="breed" id="breed" class="txtBox selectpicker">
                                <option value="">Select</option>
                                <?php foreach ($pet_breeds as $key => $pet_breed): ?>
                                    <option value="<?= $pet_breed->id?>"><?= $pet_breed->breed?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        -->
                                    <div class="inBlk">
                                        <h4>My dog size (lbs)</h4>
                                        <!--
                            <select name="dog_size" id="dog_size" class="txtBox on value="small" data-subtext="0-15lbs"<?= $post['dog_size']=='Small'?' selected':''?>>Small</option>
                                <optionselectpicker">
                                <option value="" data-subtext="no size">None</option>
                                <opti value="medium" data-subtext="16-40lbs"<?= $post['dog_size']=='Medium'?' selected':''?>>Medium</option>
                                <option value="large" data-subtext="41-100lbs"<?= $post['dog_size']=='Large'?' selected':''?>>Large</option>
                                <option value="giant" data-subtext="101+lbs"<?= $post['dog_size']=='Giant'?' selected':''?>>Giant</option>
                            </select>
                            -->
                                        <ul class="selectLst sizeLst">
                                            <li>
                                                <div data-radio="small" class="lnk"><img
                                                        src="<?= site_url('assets/images/size_small.svg')?>"
                                                        alt="">Small<small>0-15lbs</small></div>
                                            </li>
                                            <li>
                                                <div data-radio="medium" class="lnk"><img
                                                        src="<?= site_url('assets/images/size_medium.svg')?>"
                                                        alt="">Medium<small>16-40lbs</small></div>
                                            </li>
                                            <li>
                                                <div data-radio="large" class="lnk"><img
                                                        src="<?= site_url('assets/images/size_large.svg')?>"
                                                        alt="">Large<small>41-100lbs</small></div>
                                            </li>
                                            <li>
                                                <div data-radio="giant" class="lnk"><img
                                                        src="<?= site_url('assets/images/size_giant.svg')?>"
                                                        alt="">Gaint<small>101+lbs</small></div>
                                            </li>
                                        </ul>
                                        <input type="hidden" name="dog_size" id="dog_size" value="">
                                    </div>
                                    <div class="inBlk">
                                        <h4>How many pets?</h4>
                                        <ul class="selectLst">
                                            <li>
                                                <div data-radio="1" class="lnk">1</div>
                                            </li>
                                            <li>
                                                <div data-radio="2" class="lnk">2</div>
                                            </li>
                                            <li>
                                                <div data-radio="3+" class="lnk">3+</div>
                                            </li>
                                        </ul>
                                        <input type="hidden" name="pets" id="pets" value="">
                                    </div>
                                    <div class="inBlk">
                                        <h4>Rate per night?</h4>
                                        <input type="text" name="price" id="price" value="">
                                    </div>
                                    <div class="inBlk fltrDv">
                                        <h5>Filters</h5>
                                        <a href="javascript:void(0)" class="resetAll">Reset all</a>
                                    </div>
                                    <div class="inBlk fltrBx">
                                        <h4>Rating</h4>
                                        <ul class="ctgLst ratingLst">
                                            <li>
                                                <input type="radio" id="start_none" name="start_rating" value="">
                                                <label for="start_none">None</label>
                                            </li>
                                            <li>
                                                <input type="radio" id="start_four_five" name="start_rating"
                                                    value="4.5">
                                                <div class="rateYo" data-rateyo-read-only="true"
                                                    data-rateyo-rating="4.5" data-rateyo-star-width="16px"></div>
                                                <label for="start_four_five">4.5 & up</label>
                                            </li>
                                            <li>
                                                <input type="radio" id="start_four" name="start_rating" value="4">
                                                <div class="rateYo" data-rateyo-read-only="true" data-rateyo-rating="4"
                                                    data-rateyo-star-width="16px"></div>
                                                <label for="start_four">4.0 & up</label>
                                            </li>
                                            <li>
                                                <input type="radio" id="start_three_five" name="start_rating"
                                                    value="3.5">
                                                <div class="rateYo" data-rateyo-read-only="true"
                                                    data-rateyo-rating="3.5" data-rateyo-star-width="16px"></div>
                                                <label for="start_three_five">3.5 & up</label>
                                            </li>
                                            <li>
                                                <input type="radio" id="start_three" name="start_rating" value="3">
                                                <div class="rateYo" data-rateyo-read-only="true" data-rateyo-rating="3"
                                                    data-rateyo-star-width="16px"></div>
                                                <label for="start_three">3.0 & up</label>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="inBlk fltrBx">
                                        <h4>Housing conditions</h4>
                                        <ul class="ctgLst">
                                            <li>
                                                <input type="checkbox" id="has_home" name="has_home" value="1">
                                                <label for="has_home">Has house (excludes apartments)</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="has_fenced_yard" name="has_fenced_yard"
                                                    value="1">
                                                <label for="has_fenced_yard">Has fenced yard</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="allow_furniture" name="allow_furniture"
                                                    value="1">
                                                <label for="allow_furniture">Dogs allowed on furniture</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="allow_bed" name="allow_bed" value="1">
                                                <label for="allow_bed">Dogs allowed on bed</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="non_smoke_house" name="non_smoke_house"
                                                    value="1">
                                                <label for="non_smoke_house">Non-smoking home</label>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="inBlk fltrBx">
                                        <h4>Pets in the home</h4>
                                        <ul class="ctgLst">
                                            <li>
                                                <input type="checkbox" id="not_dog" name="not_dog" value="1">
                                                <label for="not_dog">Doesn't own a dog</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="not_cat" name="not_cat" value="1">
                                                <label for="not_cat">Doesn't own a cat</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="one_client" name="one_client" value="1">
                                                <label for="one_client">Accepts only one client at a time</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="caged_pet" name="caged_pet" value="1">
                                                <label for="caged_pet">Does not own caged pets</label>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="inBlk fltrBx">
                                        <h4>Children in the home</h4>
                                        <ul class="ctgLst">
                                            <li>
                                                <input type="checkbox" id="nochild" name="children[]" value="no">
                                                <label for="nochild">Has no children</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="children05" name="children[]" value="0-5">
                                                <label for="children05">No children 0-5 years old</label>
                                            </li>
                                            <li>
                                                <input type="checkbox" id="children612" name="children[]" value="6-12">
                                                <label for="children612">No children 6-12 years old</label>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="inBlk fltrBx">
                                        <h4>Additional services</h4>
                                        <ul class="ctgLst">
                                            <li>
                                                <input type="checkbox" id="first_aid_certified"
                                                    name="first_aid_certified" value="1">
                                                <label for="first_aid_certified">Dog first-aid certified</label>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="inBlk fltrBx">
                                        <h4>Sitter memberships</h4>
                                        <ul class="ctgLst">
                                            <li>
                                                <input type="checkbox" id="pfsc_member" name="pfsc_member" value="1">
                                                <label for="pfsc_member">PFSC member</label>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div id="srchBlk">
                        <div class="appLoad">
                            <div class="appLoader"><span class="spiner"></span></div>
                        </div>
                        <div class="inDiv scrollbar" id="srchLst">
                            <!-- 
                <ul class="pagination">
                    <li><a href="?">1</a></li>
                    <li><a href="?" class="active">2</a></li>
                    <li><a href="?">3</a></li>
                    <li><a href="?">4</a></li>
                    <li><a href="?">5</a></li>
                </ul>
                 -->
                        </div>
                    </div>
                    <!-- <div id="mapBlk">
            <div id="map_canvas"></div>
        </div> -->
                </div>
                <div class="popup" data-popup="calendar">
                    <div class="tableDv">
                        <div class="tableCell">
                            <div class="contain">
                                <div class="_inner">
                                    <div class="crosBtn"></div>
                                    <h2>Availability</h2>
                                    <div class="datepicker"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- srch -->


            <!-- Google Map Api -->
            <!-- <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAmqmsf3pVEVUoGAmwerePWzjUClvYUtwM&libraries=geometry,places&ext=.js"></script> -->
            <script type="text/javascript" src="<?= base_url('assets/js/map.api.js') ?>"></script>
            <!-- Ion Slider -->
            <link type="text/css" rel="stylesheet" href="<?= base_url('assets/css/ion.slider.min.css')?>">
            <script type="text/javascript" src="<?= base_url('assets/js/ion.slider.min.js')?>"></script>
            <script type="text/javascript" src="<?= base_url('assets/js/ion.slider.skins.js')?>"></script>
            <!-- 
<style>
    div[title] {
        width: 30px;
        height: 30px;

    }
    div[title] img {
        width: 60px !important;
    }
</style>
 -->
            <script type="text/javascript">
            var startLatLng, map, bounds, startLat = 41.850033,
                startLng = -87.6500523;
            <?php if (!empty($city)): ?>
            let srvc_title = $('#service option:selected').text();
            srvc_title = $("#service option:selected").val() == 1 ? 'Dog Boarding' : srvc_title;
            let title = `${srvc_title} in <?= $city?>`;
            $('#srch h1:first').html(title);
            document.title = title + ' | <?= $site_settings->site_name?>';
            $(document).on('change', '#service', function() {
                srvc_title = $(this).find("option:selected").text();
                srvc_title = $(this).find("option:selected").val() == 1 ? 'Dog Boarding' : srvc_title;
                title = `${srvc_title} in <?= $city?>`;
                $('#SrchHdng').html(title);
                document.title = title + ' | <?= $site_settings->site_name?>';
            });
            $('#map_lat').val(<?= $city_lat?>);
            $('#map_lng').val(<?= $city_lng?>);
            startLat = <?= $city_lat?>;
            startLng = <?= $city_lng?>;
            startLatLng = new google.maps.LatLng(startLat, startLng);
            <?php else:?>
            $.get("https://ipinfo.io", function(response) {
                // console.log(response.loc, response.city, response.country);
                let loc = response.loc.split(',')
                $('#map_lat').val(loc[0]);
                $('#map_lng').val(loc[1]);
                startLat = loc[0];
                startLng = loc[1];
                startLatLng = new google.maps.LatLng(startLat, startLng);
            }, "jsonp");
            <?php endif?>
            var locations = []
            var markers = [];
            var infowindows = [];
            // var startLatLng = new google.maps.LatLng(startLat, startLng);
            var image = {
                url: base_url + "assets/images/map-marker.png?1", // url
                // url: base_url + "assets/images/marker.svg", // url
                scaledSize: new google.maps.Size(50, 50), // scaled size
                origin: new google.maps.Point(0, 0), // origin
                anchor: new google.maps.Point(25, 50) // anchor
            };

            var image1 = {
                url: base_url + "assets/images/map-marker-highlight.png?1", // url
                // url: base_url + "assets/images/marker.svg", // url
                scaledSize: new google.maps.Size(50, 50), // scaled size
                origin: new google.maps.Point(0, 0), // origin
                anchor: new google.maps.Point(25, 50) // anchor
            };

            function init() {
                map = new google.maps.Map(document.getElementById('map_canvas'), {
                    center: startLatLng,
                    zoom: 12,
                    styles: grayStyles
                });
                bounds = new google.maps.LatLngBounds();
                map.addListener('dragend', function() {
                    closeInfos();
                });
                searchSitters();
            }

            function setMarkers() {

                closeMarks();
                closeInfos();
                markers = [];
                // infowindows = [];
                bounds = new google.maps.LatLngBounds();

                if (locations.length > 0) {

                    for (var i = 0; i < locations.length; i++) {

                        var location = locations[i];
                        // console.log(location)
                        var title = location[0],
                            //zindex = location[3],
                            lat = location[1];
                        lng = location[2];
                        content = location[4];
                        var latlngset = new google.maps.LatLng(lat, lng);
                        markers[i] = new google.maps.Marker({
                            position: latlngset,
                            map: map,
                            icon: image,
                            title: title,
                            label: location[5],
                            customInfo: i,
                            //zIndex: zindex
                        });
                        google.maps.event.addListener(markers[i], 'mouseover', function(e) {
                            let index = this.customInfo;
                            $('.srchItm').removeClass('highlight').eq(index).addClass('highlight');
                            this.setIcon(image1);
                        });
                        google.maps.event.addListener(markers[i], 'mouseout', function(e) {
                            $('.srchItm').removeClass('highlight');
                            this.setIcon(image);
                        });

                        bounds.extend(markers[i].getPosition());
                        //bounds.extend(markers[i].position);
                        /*
                        infowindows[i] = new google.maps.InfoWindow({
                            content: content
                        });
                        google.maps.event.addListener(markers[i], 'click', (function (inneri) {
                            return function () {
                                closeInfos();
                                infowindows[inneri].open(map, markers[inneri]);
                            }
                        })(i));
                        google.maps.event.addListener(infowindows[i], 'domready', function () {
                            var iwOuter = $('.gm-style-iw');
                            var iwBackground = iwOuter.prev();
                            // iwBackground.parent().css({'background': '#ffffff'});
                            iwBackground.children(':nth-child(2)').css({'display': 'none'});
                            iwBackground.children(':nth-child(4)').css({'display': 'none'});
                            iwBackground.children(':nth-child(3)').find('div').children().css({
                                'box-shadow': 'rgba(72, 181, 233, 0.6) 0px 1px 6px', 'z-index': '1'});
                            iwBackground.children(':nth-child(1)').attr('style', function (i, s) {
                                return s + 'margin-top: 2px !important;'
                            });
                            iwBackground.children(':nth-child(3)').attr('style', function (i, s) {
                                return s + 'margin-top: 2px !important;'
                            });
                            iwBackground.children(':nth-child(3)').find('div').children().css({
                                'box-shadow': 'rgba(72, 181, 233, 0.6) 0px 1px 6px', 'z-index': '1'});
                            var iwCloseBtn = iwOuter.next();

                            iwCloseBtn.css({
                                opacity: '1', // by default the close button has an opacity of 0.7
                                right: '4px', top: '4px', // button repositioning
                                border: '7px solid #fff', // increasing button border and new color
                                'border-radius': '13px', // circular effect
                                'padding': '6px', // padding
                                'box-shadow': '0 0 5px #3990B9', // 3D effect to highlight the button
                                'z-index': '999999', // z-index
                            });

                            iwCloseBtn.mouseout(function () {
                                $(this).css({opacity: '1'});
                            });
                        });

                        google.maps.event.addListener(map, 'click', function () {
                            closeInfos();
                        });
                        */
                    }
                    map.fitBounds(bounds);
                    var zoomChangeBoundsListener =
                        google.maps.event.addListener(map, 'bounds_changed', function(event) {
                            google.maps.event.removeListener(zoomChangeBoundsListener);
                            map.setZoom(Math.min(10, map.getZoom()));
                        });

                    /*
                    console.log(map.getZoom());
                    map.setZoom(14);
                    console.log(map.getZoom());
                    */
                }
                //map.fitBounds(bounds);
            }

            function closeInfos() {
                if (infowindows.length > 0) {
                    for (var i = 0; i < infowindows.length; i++) {
                        infowindows[i].close();
                    }
                }
            }

            function closeMarks() {
                if (markers.length > 0) {
                    for (var i = 0; i < markers.length; i++) {
                        markers[i].setMap(null);
                    }
                }
            }

            var xhr = new window.XMLHttpRequest();
            var ajaxSearch = false;

            function searchSitters() {

                if (xhr && xhr.readyState != 4) {
                    xhr.abort();
                }
                if (ajaxSearch)
                    return;
                ajaxSearch = true;
                if (!empty($('#zip').val()) && !empty($('#city').val())) {
                    $('#city').remove();
                    $('#SrchHdng').remove();
                    document.title = 'Search Results – <?= $site_settings->site_name?>';
                    window.history.pushState({}, "", base_url + "search");
                }
                let formData = $("#searchForm").serializeArray();
                /*
                formData.push({name:'q', value:$('#pq').val()})
                formData.push({name:'zip', value:$('#zip').val()})
                */

                $('#srchLst').html("");
                $('#layer, .appLoad').show();

                $.ajax({
                    url: base_url + 'search',
                    type: "POST",
                    data: $.param(formData),
                    success: function(rs) {
                        // console.log(rs);
                        // $('#srchLst').html('');
                        setTimeout(function() {
                            locations = [];
                            if (rs.no_result != '' && rs.no_result != undefined) {
                                $('#srchLst').append(rs.no_result);
                            } else {
                                $.each(rs.locations, function(i, item) {
                                    $('#srchLst').append(rs.sitter[i]);
                                    locations.push(item);
                                });
                                /*
                                $.each(rs, function (i, item) {
                                    $('#srchLst').append(item.sitter);
                                    locations.push(item.locations);
                                });
                                */
                                refresh_rateYo();
                                refresh_datepicker('.calendarDate');
                            }
                            setMarkers();
                            if ((!empty(rs.locations) && rs.locations.length == 1) || empty(rs
                                    .locations)) {
                                if (rs.lat && rs.lng) {
                                    startLatLng = new google.maps.LatLng(rs.lat, rs.lng);
                                    map.panTo(startLatLng);
                                }
                                map.setZoom(10);
                                // console.log('here');
                            }
                            $('#layer, .appLoad').hide();
                            $('#srchLst').show();
                        }, 1500);
                    },
                    error: function(data) {
                        console.log(data);
                    },
                    complete: function(data) {
                        ajaxSearch = false;
                    },
                    xhr: function() {
                        return xhr;
                    }
                });
            }

            google.maps.event.addDomListener(window, 'load', init);
            $(function() {
                $(document).on('mouseover', '.srchItm', function() {
                    let index = $(this).index();
                    markers[index].setIcon(image1);
                });

                $(document).on('mouseout', '.srchItm', function() {
                    let index = $(this).index();
                    markers[index].setIcon(image);
                });

                $('#price').ionRangeSlider({
                    skin: 'square',
                    from: 1,
                    to: 150,
                    min: 1,
                    max: 150,
                    type: 'double',
                    prettify: function(num) {
                        return '$' + num;
                    },
                    onFinish: function(data) {
                        searchSitters();
                    },
                    grid: true
                });

                $(document).on('change',
                    '#service, #breed, #dog, #cat, input[name="children[]"], #puppy_care, #cat_care, #play_dates, #first_aid_certified, #apse_member, #petsit_member, #volunteer_member, #has_home, #has_fenced_yard, #allow_furniture, #allow_bed, #non_smoke_house, #not_dog, #not_cat, #one_client, #caged_pet, #zip, #dog_size, #pets, input[name="start_rating"], #pfsc_member, #dropoff_date, #pickup_date',
                    function() {
                        searchSitters();
                    });

                /*
                $(document).on('change', '#dropoff_date, #pickup_date', function(){
                    if ($('#dropoff_date').val() && $('#pickup_date').val()) {
                        searchSitters();
                    }
                });
                */

                $(document).on('click', 'a.resetAll', function(e) {
                    e.preventDefault();
                    $('.fltrBx input[type="checkbox"], .fltrBx input[type="radio"]').prop('checked',
                        false);
                    searchSitters();
                });

                $(document).on('click', '.selectLst > li > [data-radio].lnk', function() {
                    if ($(this).hasClass('active')) {
                        $(this).removeClass('active');
                        $(this).parents('.inBlk').children('input[type="hidden"]').val('');
                    } else {
                        let radio = $(this).data('radio');
                        // $(this).toggleClass('active');
                        $(this).parents('ul').find('.lnk').addClass('active').not($(this)).removeClass(
                            'active');
                        $(this).parents('.inBlk').children('input[type="hidden"]').val(radio);
                    }
                    searchSitters();
                });

                $(document).on('click', '.sortLst > li > a', function() {
                    $('.sortLst > li').removeClass('active');
                    $(this).parent().addClass('active');
                });

                $(document).on('click', '.sortLst > li.fltrView', function() {
                    $('#srch #formBlk').addClass('active');
                });

                $(document).on('click', '.sortLst > li.mapView', function() {
                    $('#srch #srchBlk').addClass('height');
                    $('#srch #mapBlk').addClass('active');
                });

                $(document).on('click', '.sortLst > li.srchView', function() {
                    $('#srch #mapBlk').removeClass('active');
                    $('#srch #srchBlk').removeClass('height');
                });

                $(document).on('click', '#srch .headBlk .crosBtn', function() {
                    $('#srch #formBlk').removeClass('active');
                });

                $(document).on('click', '.srchItm > .txt .calendar', function() {
                    $('.srchItm > .txt .calendar').not($(this).toggleClass('active')).removeClass(
                        'active');
                });

                // var startLat =0, startLng =0;
                /*
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function (position) {
                        startLat = position.coords.latitude;
                        startLng = position.coords.longitude;
                        // console.log('Your latitude is :' + startLat + ' and longitude is ' + startLng);
                        $('#map_lat').val(startLat);
                        $('#map_lng').val(startLng);

                        searchSitters();
                    }, function () {
                    // Do Nothing
                        searchSitters();
                    });
                }
                */
            });
            </script>
        </main>
        <?php $this->load->view('includes/footer'); ?>
    </body>

</html>