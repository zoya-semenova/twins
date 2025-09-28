$(function() {
    
    textareaInit();

    var yandex_translations_api_key = $('#yandex_translations_api_key').val();

    var menuOpened = false;
    $(document).on('click', function() {
        $('HEADER NAV>UL>LI').removeClass('active').children('UL').hide();
        menuOpened = false;
    });
    $('HEADER NAV>UL>LI').on('click mouseenter', function(e) {
        e.stopPropagation();
        var t = $(this);
        if (e.type == 'click' && menuOpened)
        {
            menuOpened = false;
            t.removeClass('active').children('UL').hide();
        }
        else if (e.type == 'click' || (e.type == 'mouseenter' && menuOpened))
        {
            menuOpened = true;
            t.addClass('active').closest('UL').children('LI').not(t).removeClass('active').children('UL').hide();
            t.children('UL').show();
        }
    }); /*.on('mouseleave', function() {
	 $('HEADER NAV>UL>LI').removeClass('active').children('UL').hide();
	 });*/

    $('HEADER NAV>UL>LI>A').on('click', function(e) {
        if ($(this).closest('LI').children('UL').size()) {
            e.preventDefault();
        }
    });
    var cleanupUri = function(str) {
        var newstr = str.replace('\\', '/').replace('\'', '').replace('"', '');
        newstr = newstr.replace(/[^a-z0-9_\/]+/ig, '_');
        return newstr;
    }

    var transliterate = function(word) {
        var a = {"Ё": "YO", "Й": "I", "Ц": "TS", "У": "U", "К": "K", "Е": "E", "Н": "N", "Г": "G", "Ш": "SH", "Щ": "SCH", "З": "Z", "Х": "H", "Ъ": "'", "ё": "yo", "й": "i", "ц": "ts", "у": "u", "к": "k", "е": "e", "н": "n", "г": "g", "ш": "sh", "щ": "sch", "з": "z", "х": "h", "ъ": "'", "Ф": "F", "Ы": "I", "В": "V", "А": "a", "П": "P", "Р": "R", "О": "O", "Л": "L", "Д": "D", "Ж": "ZH", "Э": "E", "ф": "f", "ы": "i", "в": "v", "а": "a", "п": "p", "р": "r", "о": "o", "л": "l", "д": "d", "ж": "zh", "э": "e", "Я": "Ya", "Ч": "CH", "С": "S", "М": "M", "И": "I", "Т": "T", "Ь": "'", "Б": "B", "Ю": "YU", "я": "ya", "ч": "ch", "с": "s", "м": "m", "и": "i", "т": "t", "ь": "'", "б": "b", "ю": "yu"};
        return word.split('').map(function(char) {
            return a[char] || char;
        }).join("");
    }

    $('*[data-generate="url"]').each(function() {
        var t = $(this);

        var fromInput = t.attr('data-input-source');
        if (fromInput === undefined || fromInput == '')
        {
            return true;
        }

        $('#' + fromInput).on('keyup', function() {
            if ((t.attr('data-edited') == '1' || t.attr('data-edited') == 'true' || t.attr('data-edited') == 'y') && t.val() !== undefined && t.val() != '')
            {
                return true;
            }

            var use_translate = t.attr('data-use-translation');
            var use_transliterate = t.attr('data-use-transliteration');
            var use_case = t.attr('data-transform-case');

            if (!use_translate && !use_transliterate)
            {
                transliterate = true;
            }

            var callback = t.attr('data-use-callback');

            var fromInp = $(this);
            var input = fromInp.val().replace(/^\s+/, '').replace(/\s+$/, '');
            var prev_input = t.attr('data-previous-input');
            if (prev_input !== undefined && input == prev_input)
            {
                return true;
            }
            t.attr('data-previous-input', input);
            if (input === undefined || input == '')
            {
                t.val('');
                return true;
            }
            if (use_translate && !/^[^a-zа-яё]+$/i.test(input))
            {
                $.ajaxQueue({
                    url: 'https://translate.yandex.net/api/v1.5/tr.json/translate?key=' + encodeURIComponent(yandex_translations_api_key) + '&text=' + encodeURIComponent(input.replace(/[^a-zа-яё0-9]/ig, ' ')) + '&lang=en&format=plain',
                    dataType: 'jsonp',
                    success: function(r) {
                        var output = input;
                        if (r.text !== undefined && r.text[0] !== undefined && r.text[0])
                        {
                            var output = r.text[0];
                        }
                        if (use_transliterate)
                        {
                            output = transliterate(output);
                        }
                        t.val(cleanupUri(output));
                    },
                    error: function() {
                        if (use_transliterate)
                        {
                            t.val(cleanupUri(transliterate(input)));
                        }
                        else
                        {
                            t.val(cleanupUri(input));
                        }
                    }
                });
            }
            else if (use_transliterate)
            {
                t.val(cleanupUri(transliterate(input)));
            }
            else
            {
                t.val(cleanupUri(input));
            }
        });
    }).keyup(function() {
        var t = $(this);
        if (t.val() !== undefined && t.val() != '')
        {
            t.attr('data-edited', 'true');
        }
        else
        {
            t.attr('data-edited', 'false');
        }
    });
    ;


    $('.lang-parent-js').on('change', function(){
        var lang = $(this).val();
        $.each($('#parent option'), function( index, value ) {
            if($(this).attr('data-lang') === lang){
                if($(this).hasClass('hidden'))
                    $(this).removeClass('hidden');
            }
            else {
                if($(this).val() === '0'){
                    if($(this).hasClass('hidden'))
                        $(this).removeClass('hidden');
                }
                else {
                    if(!$(this).hasClass('hidden'))
                        $(this).addClass('hidden');
                }
            }
        });

        var $parent_opt = $('#parent option:selected');
        if($parent_opt.length){
            if($parent_opt.hasClass('hidden')){
                $parent_opt.removeAttr('selected');
                $('#parent option:first').attr('selected', 'selected');
            }
        }

    });
    if($('.lang-parent-js').length){
        if(!$('.lang-parent-js option:selected').length){
            $('#parent option:first').attr('selected', 'selected');
        }
        $('.lang-parent-js').trigger('change');
    }

    function addBlock($additionBlock, $whoAddition) {
        var id = $($additionBlock).data('id');
        var html = $($additionBlock).html().replace(/###/g, id);
       
        $($whoAddition).append(html);

        id = parseInt(id) + 1;
        $($additionBlock).data('id', id);
        recalcOrders($whoAddition);
        textareaInit();
        return id;
    }

    $('.j-add-model').click(function () {
        tinymce.remove('.textarea');
        $('select').material_select('destroy');
        $('.date').datepicker('destroy');
        $('.datetime').datepicker('destroy');
        addBlock($(this).parent('.child-list').children('.j-add-block-models'), $(this).parent('.child-list').children('.j-block-from-models'))
    });

    $(document).on('click', '.j-del-item', function (e) {
        e.preventDefault();
        var block = $(this).closest('.models-block-item');
        block.remove();
    });

    var recalcOrders = function (list) {
        tinymce.remove('.textarea');
        $('select').material_select('destroy');
        $('.date').datepicker('destroy');
        $('.datetime').datepicker('destroy');
        $(list).children('LI').each(function (index, el) {
            $(el).find('INPUT.order').val(index + 1);
            var parent = $(el).closest('UL').closest('.item').find('INPUT.id').val();
            $(el).find('INPUT.parent').val(parent);
        });
    };

    $('.models_list').each(function (index, el) {
        $(el).sortable({
            handle: ".drop-panel",
            cancel: ".js-li-drag-child-block",
            placeholder: 'models_list_placeholder',
            cursor: "move",
            helper: 'clone',
            distance: 3,
            tolerance: 'pointer',
            update: function () {
                recalcOrders(this);
                textareaInit();
                
                
            }
        });
        recalcOrders(el);
        textareaInit();
    });
});


function textareaInit(){
    $('select').material_select();
    $('.date').bootstrapMaterialDatePicker({weekStart : 0, time: false, lang : 'ru', switchOnClick:true, format : 'DD/MM/YYYY' });
    $('.datetime').bootstrapMaterialDatePicker({weekStart : 0, time: true, lang : 'ru', switchOnClick:true, format : 'DD/MM/YYYY HH:mm' });

    tinymce.init({
        language : "ru",
        // content_css : "/html_editor/skins/lightgray/content-mce.css",
        selector: ".textarea",
        theme: "modern",
        convert_urls: false,
        verify_html : false,
        plugins: [
            "advlist autolink link image lists charmap print preview hr anchor pagebreak",
            "searchreplace wordcount visualblocks visualchars insertdatetime media nonbreaking",
            "table contextmenu directionality emoticons paste textcolor responsivefilemanager fullscreen code"
        ],
        toolbar1: "undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | styleselect",
        toolbar2: "responsivefilemanager | link unlink anchor | image media | forecolor backcolor  | print preview code | inserttable | fullscreen",
        image_advtab: true ,

        resize: "both",
        min_height: 450,
        save_enablewhendirty: true,
        save_onsavecallback: function() {console.log("Save");},

        external_filemanager_path: "/template/admin/js/tinymce/filemanager/",
        filemanager_title:"Responsive Filemanager" ,
        external_plugins: { "filemanager" : "/template/admin/js/tinymce/filemanager/plugin.min.js"}
    });
}