/*** start facebook ***/
window.fbAsyncInit = function() {
    FB.init({
        appId      : '457436055279682',
        cookie     : true,
        xfbml      : true,
        version    : 'v9.0'
    });
    FB.AppEvents.logPageView();   
};

(function(d, s, id){
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) {return;}
    js = d.createElement(s); js.id = id;
    js.src = "https://connect.facebook.net/en_US/sdk.js";
    fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));
  /*FB.getLoginStatus(function(response) {
    statusChangeCallback(response);
  });*/

function statusChangeCallback(response) {
    if (response.status === 'connected') {
        $('.fb-login-button').hide();
        FB.api('/me?fields=id,name,email,picture.type(large)', function(response) {
            $.ajax({
                url: base_url+'facebook-login',
                data : response,
                dataType: 'JSON',
                method: 'POST'
            })
            .done(function(rs) {
                if (rs.status == 1) {
                    window.location.href = rs.redirect_url;
                }
            })
            .fail(function(rs) {
                alert('Network error has occurred please try again!');
            })
            .always(function() {
                needToConfirm = false;
            });
        });
    } else {
        console.log('Please log ' + 'into this webpage.');
    }
}
function checkLoginState() {
    FB.getLoginStatus(function(response) {
        statusChangeCallback(response);
    });
}
  /*function fb_login(){
    FB.login(function(response) {
        if (response.status === 'connected') {
            statusChangeCallback(response);
        }
    }, {scope: 'public_profile, email'});
  }*/

  /*** end facebook ***/