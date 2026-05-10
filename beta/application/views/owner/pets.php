<!doctype html>
<html>
<head>
<title>My Pets – <?= $site_settings->site_name?></title>
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
    <?php get_header(); ?>
<main>


<section id="dash">
    <div id="myPets">
        <div class="contain">
            <div class="head">
                <h1 class="secHeading">My Pets</h1>
                <div class="bTn">
                    <a href="https://app.fitbark.com/oauth/authorize?client_id=8876db89933b5c37aaf90463146e29e64331ce05a6e102909d98a5298a9047b9&redirect_uri=<?= site_url('connect-fitbark')?>&response_type=code" class="webBtn colorBtn" target="_blank">Connect to FitBark</a>
                    <button type="button" class="webBtn colorBtn crtPt">Add new Pet</button>
                </div>
            </div>
                <?= showMsg()?>
            <div class="inside rsltLst">
            </div>
            <div class="appLoad"><div class="appLoader"><span class="spiner"></span></div></div>
        </div>
        <div class="popup" data-popup="add-pet">
            <div class="tableDv">
                <div class="tableCell">
                    <div class="contain">
                        <div class="_inner">
                            <div class="crosBtn"></div>
                            <h2>Add new Pet</h2>
                            <form action="<?= site_url('add-new-pet')?>" method="post" autocomplete="off" id="frmPet" class="frmAjax">
                                <input type="hidden" name="store" id="store" value="">
                                <div class="row formRow">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                        <h4>What type of pet?</h4>
                                        <ul class="selectLst">
                                            <li><div data-radio="dog" class="lnk">Dog</div></li>
                                            <li><div data-radio="cat" class="lnk">Cat</div></li>
                                        </ul>
                                        <input type="hidden" name="pet_type" id="pet_type" value="">
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12">
                                        <hr>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <h4>Name</h4>
                                        <input type="text" name="name" id="name" class="txtBox" placeholder="Name">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <h4>Dog breed(s)</h4>
                                        <select name="breed" id="breed" class="txtBox selectpicker">
                                            <option disabled="" selected="">Dog breed(s)</option>
                                            <?php foreach ($pet_breeds as $key => $pet_breed): ?>
                                                <option value="<?= $pet_breed->id?>"><?= $pet_breed->breed?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                        <h4>Weight (lbs)</h4>
                                        <input type="text" name="weight" id="weight" class="txtBox" placeholder="Weight (lbs)">
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                        <h4>Age (years)</h4>
                                        <select name="age_year" id="age_year" class="txtBox selectpicker">
                                            <option disabled="" selected="">Age (years)</option>
                                            <?php for($i=1;$i<12;$i++):?>
                                                <option value="<?= $i;?>" <?= ($i==$mem_data->mem_card_exp_month?'selected':'')?>><?= $i;?></option>
                                            <?php endfor?>
                                        </select>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 col-xx-4 txtGrp">
                                        <h4>Age (months)</h4>
                                        <select name="age_month" id="age_month" class="txtBox selectpicker">
                                            <option disabled="" selected="">Age (months)</option>
                                            <?php for($i=1;$i<12;$i++):?>
                                                <option value="<?= $i;?>" <?= ($i==$mem_data->mem_card_exp_month?'selected':'')?>><?= $i;?></option>
                                            <?php endfor?>
                                        </select>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                        <div class="gender flex">
                                            <span class="auto semi">Gender</span>
                                            <span class="lblBtn">
                                                <input type="radio" name="gender" id="male" value="male">
                                                <label for="male">Male</label>
                                            </span>
                                            <span class="lblBtn">
                                                <input type="radio" name="gender" id="female" value="female">
                                                <label for="female">Female</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12">
                                        <hr>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                        <h4>Upload file <a href="javascript:void(0)" class="delBtn">Delete all</a></h4>
                                        <button type="button" class="txtBox uploadmlImg" data-image-src="pet">Select file to upload</button>
                                        <div class="uploadBar hidden"><span></span></div>
                                        <div class="upLoadBlk txtBox">
                                            <div class="inside scrollbar">
                                                <ul class="imgLst flex">
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <h4>Spayed or Neutered?</h4>
                                        <ul class="selectLst">
                                            <li><div data-radio="1" class="lnk">Yes</div></li>
                                            <li><div data-radio="0" class="lnk">No</div></li>
                                        </ul>
                                        <input type="hidden" name="neutered" id="neutered" value="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <h4>Micro-chipped?</h4>
                                        <ul class="selectLst">
                                            <li><div data-radio="1" class="lnk">Yes</div></li>
                                            <li><div data-radio="0" class="lnk">No</div></li>
                                        </ul>
                                        <input type="hidden" name="micro_chipped" id="micro_chipped" value="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <h4>Along well with dogs</h4>
                                        <ul class="selectLst">
                                            <li><div data-radio="1" class="lnk">Yes</div></li>
                                            <li><div data-radio="0" class="lnk">No</div></li>
                                        </ul>
                                        <input type="hidden" name="well_dogs" id="well_dogs" value="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <h4>Along well with cats?</h4>
                                        <ul class="selectLst">
                                            <li><div data-radio="1" class="lnk">Yes</div></li>
                                            <li><div data-radio="0" class="lnk">No</div></li>
                                        </ul>
                                        <input type="hidden" name="well_cats" id="well_cats" value="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <h4>Along well with children?</h4>
                                        <ul class="selectLst">
                                            <li><div data-radio="1" class="lnk">Yes</div></li>
                                            <li><div data-radio="0" class="lnk">No</div></li>
                                        </ul>
                                        <input type="hidden" name="well_children" id="well_children" value="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 col-xx-6 txtGrp">
                                        <h4>House-trained</h4>
                                        <ul class="selectLst">
                                            <li><div data-radio="1" class="lnk">Yes</div></li>
                                            <li><div data-radio="0" class="lnk">No</div></li>
                                        </ul>
                                        <input type="hidden" name="house_trained" id="house_trained" value="">
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                        <h4>Special requirements</h4>
                                        <textarea name="requirements" id="requirements" class="txtBox" placeholder="Write a little description"></textarea>
                                    </div>
                                </div>
                                <input type="file" id="uploadFiles" name="" multiple="true" class="" style="display: none;" data-file="" accept="image/*">
                                <div class="bTn text-center">
                                    <button type="submit" id="" class="webBtn colorBtn">Save <i class="spinner hidden"></i></button>
                                </div>
                                <div class="alertMsg" id="alertMsg"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="popup" data-popup="view-detail">
            <div class="tableDv">
                <div class="tableCell">
                    <div class="contain">
                        <div class="_inner">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- dash -->


<script type="text/javascript">
    $(function(){
        $(document).on('click', '.selectLst > li > .lnk', function() {
            let radio = $(this).data('radio');
            // $(this).toggleClass('active');
            $(this).parents('ul').find('.lnk').addClass('active').not($(this)).removeClass('active');
            $(this).parents('.txtGrp').children('input[type="hidden"]').val(radio);
        });
        $('.imgLst').sortable();

        let ajaxSearch = false;
        let load = 0;
        let reached = false;
        function get_pets()
        {
            if(ajaxSearch)
                return;
            ajaxSearch = true;
            $('.rsltLst').html('');
            $('.appLoad').fadeIn('fast');
            load=0;

            $.ajax({
                url: base_url+'my-pets',
                data : {'load':load},
                dataType: 'JSON',
                method: 'POST',
                success: function(res){
                    if(res.found){
                        reached=res.reached;
                        load=res.load;
                        $('.rsltLst').html(res.items);
                    }
                },
                error: function(res){
                    console.log(res);
                },
                complete: function(res){
                    setTimeout(function(){
                        $('.appLoad').hide();
                        $('.rsltLst>.jobBlk').removeClass('hidden');
                        ajaxSearch=false;
                    },1500)
                }
            })
        }
        get_pets();
        $(window).scroll(function() {   
            if($(window).scrollTop() + $(window).height() >= $(document).height()-10) {
                if(reached)
                    return;
                if(ajaxSearch)
                    return;
                ajaxSearch=true;
                $('.appLoad').fadeIn();
                $.ajax({
                    url: base_url+'my-pets',
                    data : {'load':load},
                    dataType: 'JSON',
                    method: 'POST',
                    success: function(res){
                        if(res.found){
                            reached=res.reached;
                            load=res.load;
                            $('.rsltLst').append(res.items);
                        }
                    },
                    error: function(rs){
                        console.log(rs);
                    },
                    complete: function(res){
                        setTimeout(function(){
                            $('.appLoad').hide();
                            $('.rsltLst>.jobBlk').removeClass('hidden');
                            ajaxSearch=false;
                        },1500)
                    }
                })
            }
        });

        /*
        $(document).on('click','a.dltBtn',function(e){
            e.preventDefault();
            if(!confirm("Delete ?"))
                return false;
            let btn=$(this);
            let store=btn.data('store');
            if (store=='')
                return false;
            if (btn.data("disabled"))
                    return false;
            if(ajaxSearch)
                    return;
            ajaxSearch = true;
            needToConfirm = true;
            btn.attr("disabled", true);

            $.ajax({
                url: base_url+'/delete-job',
                data : {'store':store},
                dataType: 'JSON',
                method: 'POST',
                success: function (rs) {
                    if(rs.status===1){
                        btn.parents('li').remove();
                        setTimeout(function(){
                            get_pets();
                        },100)
                    }
                    else
                        alert('Something went wrong!')
                },
                error: function(rs){
                    console.log(rs);
                },
                complete: function (rs) {
                    ajaxSearch=false;
                    needToConfirm = false;
                    btn.attr("disabled", false);
                }
            })
        })
        */

        $(document).on('click', 'a.edtBtn', function(e) {
            e.preventDefault();
            let btn = $(this);
            let store = $(this).parents('.jobBlk.vwDtl:first').data('store');
            let frm = $('div[data-popup="add-pet"] form.frmAjax');
            $('div[data-popup="add-pet"] h2').text('Edit Pet');
            frm.find('input[type="hidden"]').val('');
            frm.find('div.alertMsg').html('');
            ajaxSearch = true;
            needToConfirm = true;
            btn.attr("disabled", true);
            $.ajax({
                url: base_url+'pet-detail',
                data : {'store':store},
                dataType: 'JSON',
                method: 'POST',
                success: function (rs) {
                    if((typeof rs !== 'undefined') && rs){
                        frm.attr("action", 'edit-pet/'+store);
                        frm.find('input#store').val(store);
                        frm.find('input#pet_type').val(rs.pet_type).prev('.selectLst').find(`[data-radio="${rs.pet_type}"]`).addClass('active');

                        frm.find('input#name').val(rs.name);
                        frm.find('select#breed').val(rs.breed_id);
                        frm.find('input#weight').val(rs.weight);
                        frm.find('select#age_month').val(rs.age_month);
                        frm.find('select#age_year').val(rs.age_year);
                        frm.find(`input[name="gender"][value="${rs.gender}"]`).prop('checked', true);
                        let $images = `<li><input type="hidden" name="images[]" value="${rs.image}"><div class="image"><img src="${base_url+'v/p300x300/'+rs.image}" alt=""><div class="closeBtn"></div></div></li>`
                        $.each(rs.images, function(i, img){
                            $images += `<li><input type="hidden" name="images[]" value="${img.image}"><div class="image"><img src="${base_url+'v/p300x300/'+img.image}" alt=""><div class="closeBtn"></div></div></li>`;
                        })
                        frm.find('ul.imgLst').html($images);

                        frm.find('input#neutered').val(rs.neutered).prev('.selectLst').find(`[data-radio="${rs.neutered}"]`).addClass('active');

                        frm.find('input#micro_chipped').val(rs.micro_chipped).prev('.selectLst').find(`[data-radio="${rs.micro_chipped}"]`).addClass('active');

                        frm.find('input#well_dogs').val(rs.well_dogs).prev('.selectLst').find(`[data-radio="${rs.well_dogs}"]`).addClass('active');

                        frm.find('input#well_cats').val(rs.well_cats).prev('.selectLst').find(`[data-radio="${rs.well_cats}"]`).addClass('active');

                        frm.find('input#well_children').val(rs.well_children).prev('.selectLst').find(`[data-radio="${rs.well_children}"]`).addClass('active');

                        frm.find('input#house_trained').val(rs.house_trained).prev('.selectLst').find(`[data-radio="${rs.house_trained}"]`).addClass('active');

                        frm.find('textarea#requirements').val(rs.special_requirements);
                        
                        $('body').addClass('flow');
                        $('.popup[data-popup= "add-pet"]').fadeIn().find('input:first').focus();
                        refresh_selectpicker();
                    }
                    else
                        alert('Something went wrong!')
                },
                error: function(rs){
                    console.log(rs);
                },
                complete: function (rs) {
                    ajaxSearch = false;
                    needToConfirm = false;
                    btn.attr("disabled", false);
                }
            })
        });

        $(document).on('click', '.crtPt', function() {
            $('body').addClass('flow');
            let frm = $('div[data-popup="add-pet"] form.frmAjax');
            refresh_selectpicker();
            frm.find(`[data-radio]`).removeClass('active');
            frm.find('input[type="hidden"]').val('');
            frm.find('ul.imgLst').html('');
            $('.popup[data-popup= "add-pet"]').fadeIn().find('h2').text('Add new Pet').end().find('input:first').focus().end().find('form').attr('action', 'add-new-pet').find('div.alertMsg').html('').end().end().find('form').get(0).reset();
        });

        $(document).on('click','.vwDtl',function(e){
            e.preventDefault();
            if(ajaxSearch)
                return;
            let btn = $(this);
            let store = btn.data('store');
            if (store=='')
                return false;
            needToConfirm = true;
            $.ajax({
                url: base_url+'get-pet',
                data : {'store':store},
                dataType: 'JSON',
                method: 'POST',
                success: function (rs) {
                    if(rs.status===1){
                        // btn.find('span').remove();
                        $('body').addClass('flow');
                        let detail_popup = $ (".popup[data-popup='view-detail']");
                        detail_popup.find('._inner').html(rs.data);
                        detail_popup.fadeIn();
                    }
                    else
                        alert('Something went wrong!')
                },
                error: function(rs){
                    console.log(rs);
                },
                complete: function (rs) {
                    ajaxSearch = false;
                    needToConfirm  = false;
                }
            })
        })
    });
</script>
</main>
<?php $this->load->view('includes/footer');?>
</body>
</html>