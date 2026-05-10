<!doctype html>
<html>
<head>
<title>Notifications – <?= $site_settings->site_name?></title>
    <?php $this->load->view('includes/site-master'); ?>
</head>
<body id="home-page">
<?php get_header(); ?>
<main>


<section id="dash">
    <div id="notification">
        <div class="contain">
            <div class="head">
                <h1 class="secHeading">Notifications</h1>
            </div>
            <div class="blk">
                <div class="notiBlk">
                    <?php if(count($rows)<1):?>
                        <div class="inner">
                            <div class="semi color">
                                No new notification
                            </div>
                        </div>
                    <?php endif?>
                    <?php foreach ($rows as $key => $row) :?>
                        <div class="inner">
                            <?php if ($row->from_id==0): ?>
                                <div class="ico"><img src="<?= SITE_IMAGES.'/images/'.$site_settings->site_icon.'?v-'.$site_settings->site_version?>" alt="<?= $site_settings->site_name?>"></div>
                            <?php else: ?>
                                <?php if ($row->mem_type=='owner'): ?>
                                    <div class="ico"><img src="<?= get_image_src($row->mem_image, 150, true)?>" alt="<?= $row->mem_name?>"></div>
                                <?php else: ?>
                                    <div class="ico"><a href="<?= profile_url($row->from_id, $row->mem_name)?>"><img src="<?= get_image_src($row->mem_image, 150, true)?>" alt="<?= $row->mem_name?>"></a></div>
                                <?php endif ?>
                            <?php endif ?>
                            <div class="cntnt" data-store="<?= $row->encoded_id?>">
                                <p><?= $row->txt ?></p>
                                <!-- <p><strong><?= $row->mem_name?></strong> <?=$row->txt ?></p> -->
                                <span class="time"><?= time_ago($row->date) ?></span>
                            </div>
                        </div>
                    <?php endforeach?>
                </div>
            </div>
        </div>
        <div class="popup detail-pupup" data-popup="view-detail">
            <div class="tableDv">
                <div class="tableCell">
                    <div class="contain">
                        <div class="_inner">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="popup small-popup" data-popup="cnacel-request">
            <div class="tableDv">
                <div class="tableCell">
                    <div class="contain">
                        <div class="_inner">
                            <div class="crosBtn"></div>
                            <h2>Cancel Request</h2>
                            <div class="text-center">
                                <p>Are you sure you want to cancel this request?</p>
                                <div class="bTn">
                                    <button type="button" class="webBtn">Go Back</button>
                                    <button type="submit" class="webBtn redBtn">Confirm</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="popup" data-popup="leave-feedback">
            <div class="tableDv">
                <div class="tableCell">
                    <div class="contain">
                        <div class="_inner">
                            <div class="crosBtn"></div>
                            <h2>Leave Feedback</h2>
                            <form action="" method="post">
                                <div class="txtGrp">
                                    <h4>Respond to review</h4>
                                    <div class="row formRow">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-xx-12 txtGrp">
                                            <textarea name="" id="" class="txtBox" placeholder="Write a little description"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="bTn text-center">
                                    <button type="submit" class="webBtn colorBtn">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- dash -->


</main>
<?php $this->load->view('includes/footer');?>
<script type="text/javascript">
    $(function(){
        <?php if(!empty($noti)):?>
            setTimeout(function(){
                let ntShw = '<?= $noti?>';
                $('.notiBlk .cntnt[data-store="'+ntShw+'"]>p> a').trigger('click');
            },500)
        <?php endif?>
        var ajaxSearch = false;
        $(document).on('click','a.view-detail',function(e){
            e.preventDefault()
            if(ajaxSearch)
                return;

            let btn = $(this);
            let store = btn.data('store');
            let link = btn.data('link');
            if (store=='' || link=='')
                return false;
            needToConfirm = true;

            $.ajax({
                url: base_url+'/'+link,
                data : {'store':store},
                dataType: 'JSON',
                method: 'POST',
                success: function (rs) {
                    if(rs.status===1){
                        /*btn.find('span').remove();
                        $('#lsn-detail').html('flow');*/
                        $('body').addClass('flow');
                        let detail_popup = $(".popup[data-popup='view-detail']");
                        detail_popup.find('._inner').html(rs.data);
                        refresh_rateYo();
                        refresh_selectpicker();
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
                    needToConfirm = false;
                }
            })
        })
        <?php if ($this->session->mem_type=='sitter'):?>
        $(document).on('click','div[data-popup="view-detail"] a.actn-btn',function(e){
            e.preventDefault()
            if(ajaxSearch)
                return;
            
            var btn=$(this);
            var store=btn.data('store');
            var link=btn.data('link');
            if (store=='' || link=='')
                return false;
            if (btn.data("disabled"))
                return false;
            if (link=='reject-lesson-request')
               if(!confirm('Are you sure ?'))
                return false;
            needToConfirm = true;


            btn.data("disabled", "disabled");
            btn.find("i.spinner").removeClass('hidden');
            $.ajax({
                url: base_url+'/'+link,
                data : {'store':store},
                dataType: 'JSON',
                method: 'POST',
                success: function (rs) {
                    if(rs.status===1){
                        setTimeout(function(){
                            btn.parents('div.bTn').after(rs.data);
                            btn.parents('div.bTn').remove();
                        },1000)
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
                }
            })
        })
        <?php endif?>
        <?php if ($this->session->mem_type=='owner'):?>
        $(document).on('click', 'div[data-popup="view-detail"] .bkNow', function(e) {
            e.preventDefault()
            if(ajaxSearch)
                return;

            let btn = $(this);
            let payment_method = $('#payment_method').val();
            // let promocode = $('#promocode').val();
            let store = btn.data('store');
            if (store=='' || payment_method=='' || payment_method==null)
                return false;
            needToConfirm = true;

            btn.attr("disabled", true);
            btn.find("i.spinner").removeClass('hidden');
            $('div[data-popup="view-detail"] .alertMsg:first').html('');
            $.ajax({
                url: base_url+'/confirm-booking',
                data : {'store':store,'payment_method':payment_method, /*'promocode':promocode,*/'payment_type':'saved-card'},
                dataType: 'JSON',
                method: 'POST',
                success: function (rs) {
                    setTimeout(function() {
                        if(rs.status===1) {
                            btn.parents('div._inner').append(rs.data);
                            btn.parents('.svdCards').remove();
                            $('div[data-popup="view-detail"] .alertMsg:first, div[data-popup="view-detail"] form').remove();
                        } else {
                            $('div[data-popup="view-detail"] .alertMsg:first').html(rs.msg)
                            btn.attr("disabled", false);
                            btn.find("i.spinner").addClass('hidden');
                        }
                    }, 1000)
                },
                error: function(rs){
                    console.log(rs);
                },
                complete: function (rs) {
                    ajaxSearch = false;
                    needToConfirm = false;
                }
            })
        })
        /*$(document).on('submit', 'div[data-popup="view-detail"] form.frmCreditCard', function(e){
            e.preventDefault()
            needToConfirm = true;
            var frmbtn=$(this).find("button[type='submit']");
            var frmIcon=frmbtn.find("i.spinner");
            var frmMsg=$(this).find("div.alertMsg:first");
            var frm=this;

            var store=frmbtn.data('store');
            if (store=='')
                return false;

            frmbtn.attr("disabled", true);
            frmIcon.removeClass("hidden");
            frmMsg.html('');

            var formData = new FormData(frm);
            formData.append('store', store);
            $.ajax({
                url: base_url+'/book-now',
                data : formData,
                    // data : new FormData(frm),
                    processData: false,
                    contentType: false,
                    dataType: 'JSON',
                    method: 'POST',
                    success: function (rs) {
                        setTimeout(function(){
                            if(rs.status===1){
                                frmbtn.parents('div._inner').append(rs.data);
                                frmbtn.parents('.svdCards').remove();
                                $(frm).remove();
                            }
                            else{
                                frmMsg.html(rs.msg)
                                frmbtn.attr("disabled", false);
                                frmbtn.find("i.spinner").addClass('hidden');
                            }
                        },1000)
                    },
                    error: function(rs){
                        console.log(rs);
                    },
                    complete: function (rs) {
                        needToConfirm = false;
                    }
                })
        })

        $(document).on('click', 'div[data-popup="view-detail"] .addCard,div[data-popup="view-detail"]  .cnclBtnNCard', function(){
            $('div[data-popup="view-detail"] form,div[data-popup="view-detail"]  .svdCards').slideToggle();
        });*/
            $(document).on("rateyo.set",'#rating',function(e, data){
                var rating=data.rating;
                $('input[name="rating"]').val(rating);
            });
        <?php endif?>
        $(document).on('reset', 'div[data-popup="view-detail"] form.frmAjax', function(e){
            let pupUpCBtn=$(this).parents('._inner').find('.crosBtn');
            setTimeout(function(){
                pupUpCBtn.trigger('click');
            },500)
        })

    });
</script>
</body>
</html>