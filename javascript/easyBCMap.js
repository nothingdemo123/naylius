/************************************
//
//  Easy BC Map v1.0 - Joe Watkins
//
//  V3 Google Maps - https://developers.google.com/maps/documentation/javascript/
//  jQuery UI Maps - https://code.google.com/p/jquery-ui-map/
//  Normalize - http://necolas.github.io/normalize.css/
//  
//  ## Options
//
//  mapWrapper : '.map-wrapper',
//  dataItem : '.locations li', // each element containing data attributes
//  dataAttrLat : 'lat', // name of Latitude data attribute eg. data-lat
//  dataAttrLong : 'long', // name of Longitude 
//  infoBox : '.info-box', // <div class="info-box">..
//  iconBase : 'images/', // folder housing marker images
//  marker : 'marker.png', // images/marker.png
//  markerShadow : 'marker-shadow.png', // images/marker-shadow.png
//  disableDefaultUI: true,
//  mapTypeId: google.maps.MapTypeId.ROADMAP
//
//  ## EXAMPLE HTML


*/
(function($){
 
    $.fn.easyBCMap = function(options) {


          $('.locations li').each(function(){
              if ($(this).attr("data-lat").length <= 0 || $(this).attr("data-long").length <= 0 ){
                $(this).remove();
              }
          });


         //Set the default values, use comma to separate the settings
         var defaults = {
          styles: [
    {
        "featureType": "administrative",
        "elementType": "labels.text.fill",
        "stylers": [
            {
                "color": "#444444"
            }
        ]
    },
    {
        "featureType": "landscape",
        "elementType": "all",
        "stylers": [
            {
                "color": "#f2f2f2"
            }
        ]
    },
    {
        "featureType": "poi",
        "elementType": "all",
        "stylers": [
            {
                "visibility": "off"
            }
        ]
    },
    {
        "featureType": "road",
        "elementType": "all",
        "stylers": [
            {
                "saturation": -100
            },
            {
                "lightness": 45
            }
        ]
    },
    {
        "featureType": "road.highway",
        "elementType": "all",
        "stylers": [
            {
                "visibility": "simplified"
            }
        ]
    },
    {
        "featureType": "road.arterial",
        "elementType": "labels.icon",
        "stylers": [
            {
                "visibility": "off"
            }
        ]
    },
    {
        "featureType": "transit",
        "elementType": "all",
        "stylers": [
            {
                "visibility": "off"
            }
        ]
    },
    {
        "featureType": "water",
        "elementType": "all",
        "stylers": [
            {
                "color": "#ddb7fe"
            },
            {
                "visibility": "on"
            }
        ]
    }
],
              mapWrapper : '.map-wrapper',
              mapContainer : this, // <div class="map">..
              dataItem : '.locations li', // <ul class="locations">..
              dataAttrLat : 'lat', // data-lat
              dataAttrLong : 'long', // data-long
              infoBox : '.info-box', // <div class="info-box">..
              iconBase : 'images/icons/', // folder housing marker images
              marker : 'map-pin.png', // images/marker.png
              //markerShadow : 'marker-shadow.png', // images/marker-shadow.png
              disableDefaultUI: true,
              mapTypeId: google.maps.MapTypeId.ROADMAP,
              
         }
             
         var options =  $.extend(defaults, options);

         var o = options;

         var bounds  = new google.maps.LatLngBounds();

         var thisMap;
         $(o.mapContainer).gmap({
              //'disableDefaultUI': o.disableDefaultUI,
              mapTypeId: o.mapTypeId, // ROADMAP, SATELLITE, HYBRID, TERRAIN
              'callback': function() {
                  var self = this;
                  thisMap = this;
                  $(o.dataItem).each(function(i, el) {
                      var lattitude = $(this).data(o.dataAttrLat),
                          longitude = $(this).data(o.dataAttrLong);
                        var loc = new google.maps.LatLng(lattitude,longitude);
                        bounds.extend(loc);
                      self.addMarker({
                          'position': loc,
                          'bounds': true,
                          icon: o.iconBase + o.marker,
                          shadow: o.iconBase + o.markerShadow
                      }, function(map, marker) {
                          $(el).click(function() {
                              $(marker).triggerEvent('click');
                          });
                      }).click(function() {
                          self.openInfoWindow({
                              'content': $(el).find(o.infoBox).html()
                          }, this);
                      });

                   
                  });
                  
              }
          });




          // on resize for fun
          $(window).resize(function() {
            var parentWidth = $(o.mapWrapper).width();
            $(o.mapWrapper+' iframe').each(function(){
              $(this).attr('style', 'border: medium none; overflow: hidden; width: ' + parentWidth +  'px').attr("width",parentWidth+"px");
            });
          });

          // onload
          /*$(window).load(function() {
            var parentWidth = $(o.mapWrapper).width();
            $(o.mapWrapper+' iframe').each(function(){
              $(this).attr('style', 'border: medium none; overflow: hidden; width: ' + parentWidth +  'px').attr("width",parentWidth+"px");
            });
          });*/

 
    };
 
}(jQuery));