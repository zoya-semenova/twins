<!-- BEGIN images_block -->
<div class="col l12 m12 s12">
<style>
    .image_container{IMG_BLOCK_TABLE} {min-height: 400px; background-color: #eee; border: 3px dashed #bbb; border-radius: 10px; margin: 10px 0; position: relative;}
    .image_container{IMG_BLOCK_TABLE}.hover {background-color: #ddd;}
    .image_container{IMG_BLOCK_TABLE}.drop { background: #cfc;}
    .image_container{IMG_BLOCK_TABLE} h1 {width:100%; text-align: center; font-size: 30px; color: #bbb; position: absolute; left:50%; top:50%; transform: translate(-50%,-50%);}
    .image_container{IMG_BLOCK_TABLE} h1.error {color: red;}
    
    .image_container{IMG_BLOCK_TABLE} .col, .complex_assoc .row, .installation_assoc .row  {position: relative;}
    .image_container{IMG_BLOCK_TABLE} .sections_list_placeholder{
        display: block;
        float: left;
        height: 200px;
        width: 200px;
        background-color: #ddd;
    }
    .image_container{IMG_BLOCK_TABLE} .col{
        height: 200px;
        width: 200px;
    }
    .image_container{IMG_BLOCK_TABLE} .col img{
        width: 100%;
    }

    .image_container{IMG_BLOCK_TABLE} .user-delete {position: absolute; display: block; right: 12px; top: 0;}
    
    .user-delete {display: inline-block; width: 21px; height: 21px; cursor: pointer;}
    
    .ajax {border-bottom: 1px dashed; cursor: pointer;}
    .assoc {margin: 15px 0 0 15px;}
</style>
<div class="row image_container{IMG_BLOCK_TABLE} js-reorder-list">
    <h1>Перетащите изображения сюда (JPG/JPEG)</h1>
    <!-- BEGIN list -->
    <!-- BEGIN item -->
        <div class="col j-{IMG_BLOCK_TABLE}-block_img" data-id="{images_block.list.item.ID}" data-table="{IMG_BLOCK_TABLE}">
            <input type="hidden" name="{PARENT_TABLE}{IMG_BLOCK_TABLE}__{IMG_ASSOC_BLOCK_TABLE}[{images_block.list.item.ID}]" value="{PARENT_ID}">
            <input type="hidden" class="{IMG_BLOCK_TABLE}_order" name="{PARENT_TABLE}{IMG_BLOCK_TABLE}__order[{images_block.list.item.ID}]" value="{images_block.list.item.ORDER}">
            <span class="user-delete"> </span>
            <!-- BEGIN img -->
            <img style="cursor:grab" 
                 onmousedown="this.style.cursor='grabbing'" 
                 onmouseup="this.style.cursor='grab'"
                 onmouseout="this.style.cursor='grab'"
                 src="{images_block.list.item.img.SRC}" />
            <!-- END img -->
        </div>
    <!-- END item -->
    <!-- END list -->
</div>               
<script>
    $(document).ready(function() {
        
        var saveOrder = function(list){
             $.ajax({
                type: 'post',
                url: $('FORM').attr('action'),
                data: $('FORM').serialize(),
                dataType: 'json',
                success: function(r) {
                    obj_id = r.id;
                    $('FORM').data('id',obj_id);
                    $('FORM').attr('action', '{images_block.CURRENT_LINK}&id='+obj_id);
                    window.history.pushState(null, null, '{images_block.CURRENT_LINK}&id='+obj_id);
                }
            }); 
        }
        var recalcOrders = function(list){
            $(list).children('DIV').each(function(index, el) {
                $(el).find('INPUT.{IMG_BLOCK_TABLE}_order').val(index + 1);
            });
            saveOrder(list);
        }
        $(function(){
            $('.image_container{IMG_BLOCK_TABLE}.js-reorder-list').sortable({
                //connectWith: '.js-service-list',
                placeholder: 'sections_list_placeholder',
                helper: 'clone',
                opacity: 0.5,
                distance: 3,
                tolerance: 'pointer',
                update: function() {
                    recalcOrders(this);
                },
                change: function() {
                    recalcOrders(this);
                },
                out: function() {
                    recalcOrders(this);
                }
            })
        });

        $(document).on('click','.image_container{IMG_BLOCK_TABLE} .user-delete',function(e){
            e.preventDefault();
            var obj = $(this);
            var id = obj.closest('.col').data('id');
            var table = obj.closest('.col').data('table');
            $.ajax({
                        cache: false,
                        type: 'post',
                        url: '{images_block.DELETE_LINK}&id='+id+'&table='+table,
                        dataType: 'json',
                        success: function(r) {
                            obj.closest('.col').remove();
                        }
                });
        });
        
        var dropZone = $('.image_container{IMG_BLOCK_TABLE}'),
        maxFileSize = 8000000; // максимальный размер файла примерно 8 мб.
        
        if (typeof(window.FileReader) == 'undefined') {
            dropZone.find('H1').text('Не поддерживается браузером!').addClass('error');
        }
        
        dropZone[0].ondragover = function() {
            dropZone.addClass('hover');
            return false;
        };

        dropZone[0].ondragleave = function() {
            dropZone.removeClass('hover');
            return false;
        };
        
        dropZone[0].ondrop = function(e) {
            e.preventDefault();
            dropZone.removeClass('hover');
            dropZone.addClass('drop');
            
            var files = e.dataTransfer.files;
            for(var i=0; i<files.length; i++){
                var file = files[i];
                if (file.size > maxFileSize) {
                    dropZone.find('H1').text('Файл слишком большой!').addClass('error');
                    return false;
                }
            }
            
            
            var obj_id = parseInt($('FORM').data('id'));
            if(!Number.isInteger(obj_id)){
                $.ajax({
                        cache: false,
                        type: 'post',
                        url: $('FORM').attr('action'),
                        data: $('FORM').serialize(),
                        dataType: 'json',
                        success: function(r) {
                            obj_id = r.id;
                            let getParams = Object.keys(r).reduce(function (acc, key) {
                                let getParamSuccess = key+'='+encodeURIComponent(r[key])+'';
                                
/*                                 let getString = window.location.search.substr(1);
                                console.log(getString);
                                
                                console.log(getParamSuccess);
                                let checkGetParam = true;
                                console.log(checkGetParam); 
                                getString.split('&').forEach(function(item) {
                                    console.log(item);
                                    if(item == getParamSuccess){
                                        checkGetParam = false;
                                    }
                                });*/
                                    acc += '&'+getParamSuccess+'';
                                
                                return acc
                            }, '')

                            $('FORM').data('id',obj_id);
                            $('FORM').attr('action', '{images_block.CURRENT_LINK}'+getParams);


                            window.history.pushState(null, null, '{images_block.CURRENT_LINK}'+getParams);
                           
                            for(var i=0; i<files.length; i++){
                                var file = files[i];
                                makeQuery(file,obj_id)
                            }
                            
                            
                        }
                });
            }
            else{
                for(var i=0; i<files.length; i++){
                    var file = files[i];
                    makeQuery(file,obj_id)
                }
            }
            
        };
        
        function makeQuery(file,obj_id){
            // Создаем запрос
            var xhr = new XMLHttpRequest();
            xhr.upload.addEventListener('progress', uploadProgress, false);
            xhr.onreadystatechange = stateChange;
            xhr.open('POST', '{images_block.CURRENT_LINK}&ajax=1');
            xhr.setRequestHeader("X-FILE-NAME", unescape(encodeURIComponent(file.name)));
            
            var formData = new FormData();
            var formatFile = file.name.split(".").pop();
            
            formData.append('{images_block.IMAGE_TABLE}__'+formatFile+'__id', file);
            formData.append('{IMG_BLOCK_TABLE}__{IMG_ASSOC_BLOCK_TABLE}', obj_id);
            formData.append('block_img', 'ok');
            formData.append('ImgTable', '{IMG_BLOCK_TABLE}');
            formData.append('formatFile', formatFile);

            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4) {
                        if (xhr.status == 200) {
                            // вывести результат
                            var r = JSON.parse(xhr.responseText);
                            var src = r.src;
                            var id = r.id;
                            var blockCart = document.querySelector('.image_container{IMG_BLOCK_TABLE}');
                            var cartItem = document.createElement('div');
                            cartItem.classList.add('img_template{IMG_BLOCK_TABLE}');
                            cartItem.innerHTML = '\
                            <div class="col" data-id="'+id+'" data-table="{IMG_BLOCK_TABLE}">\
                                <input type="hidden" name="{PARENT_TABLE}{IMG_BLOCK_TABLE}__{IMG_ASSOC_BLOCK_TABLE}['+id+']" value="'+obj_id+'">\
                                <input type="hidden" class="{IMG_BLOCK_TABLE}_order" name="{PARENT_TABLE}{IMG_BLOCK_TABLE}__order['+id+']" value="0">\
                                <span class="user-delete"> </span>\
                                <img src="'+src+'" />\
                            </div>';
                            blockCart.appendChild(cartItem);
                        }
                }
            }
            xhr.send(formData);
        }
        
        // Показываем процент загрузки
        function uploadProgress(e) {
            var percent = parseInt(e.loaded / e.total * 100);
            dropZone.find('H1').text('Загрузка: ' + percent + '%').removeClass('error');
        }

        // Пост обрабочик
        function stateChange(e) {
            if (e.target.readyState == 4) {
                if (e.target.status == 200) {
                    dropZone.find('H1').text('Перетащите картинки сюда').removeClass('error');
                } else { 
                    dropZone.find('H1').text('Файл слишком большой!').addClass('error');
                }
            }
        }
        
    });
</script>      
</div>
<!-- END images_block -->