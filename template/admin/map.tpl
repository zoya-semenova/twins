<!-- BEGIN map -->
<div class="field col l12 m12 s12">
    {map.FORMS}

    <div class="col l5 maps_block">
        <div id="map{map.NUM_MAP}"></div>
    </div>

    <!-- BEGIN yandex_script -->
    <script src="//api-maps.yandex.ru/2.1/?lang=ru_RU" type="text/javascript"></script>
    <!-- END yandex_script -->

    <style>
        #map{map.NUM_MAP} {
            width: 100%; height: 100%; padding: 0; margin: 0;
        }
    </style>
    
    <script>

        ymaps.ready(init{map.NUM_MAP});

        function init{map.NUM_MAP} () {

            var title       = "{map.TITLE}";
            var latitude    = {map.OBJECT_LATITUDE};
            var longitude   = {map.OBJECT_LONGITUDE};
            var zoomMap = {map.MAP_ZOOM};
            var centerLatitude = {map.MAP_CENTER_LATITUDE};
            var centerLongitude = {map.MAP_CENTER_LONGITUDE};
            //var imgBallun   = $('.j-ballun-hidden').text();

            var myMap = new ymaps.Map("map{map.NUM_MAP}", {
                center: [centerLatitude, centerLongitude], // Углич
                zoom: zoomMap
            }, {
                balloonMaxWidth: 200,
                searchControlProvider: 'yandex#search'
            });

            // Обработка события, возникающего при щелчке
            // левой кнопкой мыши в любой точке карты.
            // При возникновении такого события откроем балун.
            myMap.events.add('click', function (e) {
                if (!myMap.balloon.isOpen()) {
                    var coords = e.get('coords');
                    myMap.balloon.open(coords, {
                        contentHeader:'Выбрана новая точка!',
                        contentBody:`<p>При <b>сохранении</b> координаты <b>`+title+`</b> изменятся.</p> 
                                    <p>Координаты щелчка: </p> <p>` + [
                            coords[0].toPrecision(6),
                            coords[1].toPrecision(6)
                            ].join(', ') + '</p>'
                    });
                    <!-- BEGIN object_latitude -->
                    latitude  = $('#{map.TABLE}__{map.object_latitude.FIELD_NAME}').val(coords[0].toPrecision(6));
                    <!-- END object_latitude -->
                    <!-- BEGIN object_longitude -->
                    longitude = $('#{map.TABLE}__{map.object_longitude.FIELD_NAME}').val(coords[1].toPrecision(6));
                    <!-- END object_longitude -->
                    <!-- BEGIN center_latitude -->
                    latitude  = $('#{map.TABLE}__{map.center_latitude.FIELD_NAME}').val(coords[0].toPrecision(6));
                    <!-- END center_latitude -->
                    <!-- BEGIN center_longitude -->
                    latitude  = $('#{map.TABLE}__{map.center_longitude.FIELD_NAME}').val(coords[1].toPrecision(6));
                    <!-- END center_longitude -->
                }
                else {
                    myMap.balloon.close();
                }
            });

            if(longitude){
                myMap.geoObjects.add(new ymaps.Placemark([latitude, longitude],  {
                            balloonHeader: 'Заголовок балуна',
                            balloonContent: `<div class="b-contact-card __full __map">
                                                <p class="contact-card_title">`+title+`</p>
                                                <p>`+latitude+`, `+longitude+`</p>
                                            </div>`
                        }, {
                            preset: 'islands#icon',
                            iconColor: '#0095b6'
                }))
            }
            // Скрываем хинт при открытии балуна.
            myMap.events.add('balloonopen', function (e) {
                myMap.hint.close();
            });
        }
    </script>
</div>
<!-- END map -->