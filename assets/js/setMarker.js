 var geocoder;
    var map;
    var marker;
    function initialize() {   
        geocoder = new google.maps.Geocoder();
        var adr = document.getElementById('locationTextField').value;
        if (adr != '') {
            var lat = $('#pro_lat').val();
            var lng = $('#pro_lng').val();
            var latlng = new google.maps.LatLng(lat, lng);
            var mapOptions = {
                zoom: 16,
                center: latlng,
            };
        } else {
            // var lat = 25.2048;
            var lat = 32.1656;
            var lng = 82.9001;
            // var lng = 55.2708;
            var latlng = new google.maps.LatLng(lat, lng);
            var mapOptions = {
                zoom: 16,
                center: latlng,
            };
        }
        var input = document.getElementById('locationTextField');
        google.maps.event.addDomListener(input, 'keydown', function(e) { 
            if (e.keyCode == 13 && $('.pac-container:visible').length) { 
                e.preventDefault(); 
            }
        });
        var autocomplete = new google.maps.places.Autocomplete(input);
        map = new google.maps.Map(document.getElementById('map-canvas'), mapOptions);
        marker = new google.maps.Marker({
            position: new google.maps.LatLng(lat, lng),
            map: map,
            draggable:true,
            title:"Drag me!"
        });
        google.maps.event.addListener(marker, 'dragend', function() {
            geocoder.geocode({'latLng': marker.getPosition()}, function(results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    if (results[0]) {
                        $('#pro_lat').val(marker.getPosition().lat());
                        $('#pro_lng').val(marker.getPosition().lng());
                        $('#locationTextField').val(results[0].formatted_address);
                    }
                }
            });
        });
    }

    function codeAddress() {
        marker.setMap(null);
        $('#pro_lat').val('');
        $('#pro_lng').val('');
        var address = document.getElementById('locationTextField').value;
        geocoder.geocode( { 'address': address}, function(results, status) {
            if (status == google.maps.GeocoderStatus.OK) {
                var position = results[0].geometry.location;
                var latitude = results[0].geometry.location.lat();
                var longitude = results[0].geometry.location.lng();
                map.setCenter(position);
                marker = new google.maps.Marker({
                    position: position,
                    map: map,
                    draggable:true,
                    title:"Drag me!"
                });
                map.setZoom(16);
                $('#pro_lat').val(latitude);
                $('#pro_lng').val(longitude);
                google.maps.event.addListener(marker, 'dragend', function() {
                    geocoder.geocode({'latLng': marker.getPosition()}, function(results, status) {
                        if (status == google.maps.GeocoderStatus.OK) {
                            if (results[0]) {
                                $('#pro_lat').val(marker.getPosition().lat());
                                $('#pro_lng').val(marker.getPosition().lng());
                                $('#locationTextField').val(results[0].formatted_address);
                            }
                        }
                    });
                });
            } else {
                alert('Geocode was not successful for the following reason: ' + status);
                return false;
            }
        });
        return false;
    }
    google.maps.event.addDomListener(window, 'load', initialize);