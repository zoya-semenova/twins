<!-- BEGIN form -->
<h1>{AD_EDITING_SECTION}</h1>

<form action="{form.ACTION}" method="post" enctype="multipart/form-data">
    <div class="row">
      <div class="col s6 b-permanent-height card">
       <div class="col s12 b-user_add">
        <ul class="tabs">
          <li class="tab col s1"><a href="#main" class="active" >{AD_COMMON_SETTINGS}</a></li>
          <li class="tab col s1"><a href="#templ">{AD_TEMPLATES}</a></li>
          <li class="tab col s1"><a href="#seo">SEO</a></li>
        </ul>
       </div>
       <div id="main" class="col s12">
	<div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_LANGUAGE_TOOLTIP}">
		<label for="lang">
			{AD_LANGUAGE}:
		</label>
		<select class="lang-parent-js" name="lang" id="lang">
			<option value="0">{AD_NOT_SELECTED}</option>
			<!-- BEGIN lang -->
			<!-- BEGIN selected -->
			<option value="{form.lang.CODE}" selected>{form.lang.TITLE}</option>
			<!-- END selected -->
			<!-- BEGIN unselected -->
			<option value="{form.lang.CODE}">{form.lang.TITLE}</option>
			<!-- END unselected -->
			<!-- END lang -->
		</select>
		
	</div>

	<div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_PARENT_SECTION_TOOLTIP}">
	        <label for="parent-section">
			{AD_PARENT_SECTION}:
		</label>
		<select name="parent" id="parent-section">
			<option value="0">{AD_NOT_SELECTED}</option>
			<!-- BEGIN parent -->
			<!-- BEGIN selected -->
			<option data-lang="{form.parent.LANG}" value="{form.parent.ID}" style="margin-left: {form.parent.LEVEL}0px;" selected>{form.parent.TITLE}</option>
			<!-- END selected -->
			<!-- BEGIN unselected -->
			<option data-lang="{form.parent.LANG}" value="{form.parent.ID}" style="margin-left: {form.parent.LEVEL}0px;">{form.parent.TITLE}</option>
			<!-- END unselected -->
			<!-- END parent -->
		</select>
	
	</div>

	<div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_SECTION_TITLE_TOOLTIP}">
		<label for="title">
			{AD_SECTION_TITLE}:
		</label>
		<input type="text" name="title" id="title" value="{form.TITLE}" />
		
	</div>

        <div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_SECTION_URL_TOOLTIP}">
		<label for="url">
			URL:
		</label>
		<input type="text" name="url" id="url" value="{form.URL}" data-generate="url" data-input-source="title" data-use-translation="true" data-use-transliteration="true" data-edited="true" />
		<div class="input_result">{AD_LINK}: <span id="resultURL">/</span></div>
		
	</div>
            <div class="row el-line">
                    <div class="field tooltipped col s4" data-position="bottom" data-delay="50" data-tooltip="{AD_SECTION_VIEWING_TOOLTIP}">
                        <!-- BEGIN active -->
                        <input type="checkbox" class="filled-in" name="active" id="active" checked />
                        <!-- END active -->
                        <!-- BEGIN not_active -->
                        <input type="checkbox" class="filled-in" name="active" id="active" />
                        <!-- END not_active -->
                        <label for="active">
                        {AD_SECTION_VIEWING}
                        </label>
                    </div>

                    <div class="field tooltipped col s4" data-position="bottom" data-delay="50" data-tooltip="{AD_SHOW_IN_MENU_TOOLTIP}">
                        <!-- BEGIN visible -->
                        <input type="checkbox" class="filled-in" name="visible" id="visible" checked />
                        <!-- END visible -->
                        <!-- BEGIN not_visible -->
                        <input type="checkbox" class="filled-in" name="visible" id="visible" />
                        <!-- END not_visible -->
                        <label for="visible">
                        {AD_SHOW_IN_MENU}
                        </label>
					</div>
					<div class="field tooltipped col s4" data-position="bottom" data-delay="50" data-tooltip="{AD_SECTION_STATIC_LINK_TOOLTIP}">
                        <!-- BEGIN static -->
                        <input type="checkbox" class="filled-in" name="static_link" id="static_link" checked />
                        <!-- END static -->
                        <!-- BEGIN not_static -->
                        <input type="checkbox" class="filled-in" name="static_link" id="static_link" />
                        <!-- END not_static -->
                        <label for="static_link">
                        {AD_SECTION_STATIC_LINK}
                        </label>
                    </div>
            </div>
	<div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_LOCATION_IN_THE_MENU_TOOLTIP}">
		<label for="order">
			{AD_LOCATION_IN_THE_MENU}:
		</label>
		<select name="order" id="order">
			<!-- BEGIN order_min_selected -->
			<option value="0" selected>{AD_MAKE_FIRST}</option>
			<!-- END order_min_selected -->
			<!-- BEGIN order_max_selected -->
			<option value="0">{AD_MAKE_FIRST}</option>
			<!-- END order_max_selected -->
			<!-- BEGIN order -->
			<!-- BEGIN selected -->
			<option value="{form.order.ID}" selected>После &laquo;{form.order.TITLE}&raquo;</option>
			<!-- END selected -->
			<!-- BEGIN unselected -->
			<option value="{form.order.ID}">После &laquo;{form.order.TITLE}&raquo;</option>
			<!-- END unselected -->
			<!-- END order -->
			<!-- BEGIN order_min_selected -->
			<option value="max">{AD_MAKE_LAST}</option>
			<!-- END order_min_selected -->
			<!-- BEGIN order_max_selected -->
			<option value="max" selected>{AD_MAKE_LAST}</option>
			<!-- END order_max_selected -->
		</select>
		
	</div>

	
       </div>
       <div id="templ" class="col s12">
	<div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_PAGE_TEMPLATE_TOOLTIP}">
		<label for="template">
			{AD_PAGE_TEMPLATE}:
		</label>
		<select name="template">
			<!-- BEGIN pages -->
			<!-- BEGIN selected -->
			<option value="{form.pages.PATH}" selected>{form.pages.TITLE}</option>
			<!-- END selected -->
			<!-- BEGIN unselected -->
			<option value="{form.pages.PATH}">{form.pages.TITLE}</option>
			<!-- END unselected -->
			<!-- END pages -->
		</select>
		
	</div>
                        
        <div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_TEMPLATE_HEADER}">
		<label for="head">
			{AD_TEMPLATE_HEADER}:
		</label>
		<select name="head">
			<!-- BEGIN heads -->
			<!-- BEGIN selected -->
			<option value="{form.heads.PATH}" selected>{form.heads.TITLE}</option>
			<!-- END selected -->
			<!-- BEGIN unselected -->
			<option value="{form.heads.PATH}">{form.heads.TITLE}</option>
			<!-- END unselected -->
			<!-- END heads -->
		</select>
	</div>
                        
        <div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_TEMPLATE_FOOTER}">
		<label for="footer">
			{AD_TEMPLATE_FOOTER}:
		</label>
		<select name="footer">
			<!-- BEGIN footers -->
			<!-- BEGIN selected -->
			<option value="{form.footers.PATH}" selected>{form.footers.TITLE}</option>
			<!-- END selected -->
			<!-- BEGIN unselected -->
			<option value="{form.footers.PATH}">{form.footers.TITLE}</option>
			<!-- END unselected -->
			<!-- END footers -->
		</select>
	</div>                  

	<div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_MODULE_MANAGEMENT_TOOLTIP}">
		<label for="module">
			{AD_MODULE_MANAGEMENT}:
		</label>
		<select name="module" id="module">
			<option value="">{AD_NOT_SELECTED}</option>
			<!-- BEGIN module -->
			<!-- BEGIN selected -->
			<option value="{form.module.NAME}" selected>{form.module.TITLE}</option>
			<!-- END selected -->
			<!-- BEGIN unselected -->
			<option value="{form.module.NAME}">{form.module.TITLE}</option>
			<!-- END unselected -->
			<!-- END module -->
		</select>
		
	</div>
                        
        <div class="field tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_PARTITION_ASSIGNMENT_TOOLTIP}">
		<label for="appointment">
			{AD_PARTITION_ASSIGNMENT}:
		</label>
		<input type="text" name="appointment" id="appointment" value="{form.APPOINTMENT}" />
		
	</div>                
       
      
       </div>
        <div id="seo" class="col s12">
            <div class="field tooltipped" data-position="bottom" data-delay="50" data-tooltip="{AD_PAGE_TITLE_TOOLTIP}">
		<label for="meta_title">
			{AD_PAGE_TITLE}:
		</label>
		<input type="text" name="meta_title" id="meta_title" value="{form.META_TITLE}" />
		
	</div>
               <div class="field tooltipped" data-position="bottom" data-delay="50" data-tooltip="{AD_KEYWORDS_TOOLTIP}">
                      <label for="meta_keywords">
                              {AD_KEYWORDS}:
                      </label>
				   <textarea class="materialize-textarea" name="meta_keywords" id="meta_keywords">{form.META_KEYWORDS}</textarea>

              </div>
              <div class="field tooltipped" data-position="bottom" data-delay="50" data-tooltip="{AD_DESCRIPTION_TOOLTIP}">
                      <label for="meta_description">
                              {AD_DESCRIPTION}:
                      </label>
				  <textarea class="materialize-textarea" name="meta_description" id="meta_description">{form.META_DESCRIPTION}</textarea>

              </div>
          </div>
       	
      </div>
         <div class="col s6"></div>   
    </div>
	<button class="btn waves-effect waves-light" type="submit" name="sbmt">{AD_BUTTON_SAVE}
          <i class="material-icons right">send</i>
         </button>
        </div>
    </div>
</form>

<script type="text/javascript" src="http://www.google.com/jsapi"></script>
<script type="text/javascript">
	/* google.load("language", "1");
			var url_edited = true;
			function editURL()
			{
			var url = document.getElementById('url').value;
					if (url != '')
			{
			url_edited = true;
			}
			else
			{
			url_edited = false;
			}
			formatURL();
			}

	function editedURL()
	{
	var url = document.getElementById('url').value;
			if (url != '')
	{
	url_edited = true;
			formatURL();
	}
	else
	{
	url_edited = false;
			var title = document.getElementById('title').value;
			if (title != '')
	{
	makeURL();
	}
	}
	}

	function makeURL()
	{
	if (url_edited)
	{
	return;
	}
	var title = document.getElementById('title');
			var url = document.getElementById('url');
			if (title.value == '')
	{
	url.value = '';
			formatURL();
	}

	google.language.translate(title.value, "", "en", function(result) {
	//console.log(result);
	if (!result.error)
	{
	url.value = result.translation;
			formatURL();
	}
	if (result.error && result.error.code == 400)
	{
	google.language.translate(title.value, "ru", "en", function(result2)
	{
	//console.log(result2);
	if (!result2.error)
	{
	url.value = result2.translation;
			formatURL();
	}
	});
	}
	else
	{
	if (result.error)
	{
	formatURL();
	}
	}
	if (!result)
	{
	formatURL();
	} */
	/*if (result.error || /[^a-zA-Z0-9_-\\/]+/.test(url.value))
	 {
	 //url.value = transliterate(title.value);
	 }*/
/* 	});
	}

	function formatURL()
	{
	var url = document.getElementById('url');
			var nstr = url.value;
			nstr = transliterate(nstr);
			//nstr = nstr.replace(/[^\w\\\/\-0-9]/, '_');
			nstr = nstr.replace(/\s+/g, '_');
			nstr = nstr.replace(/\_+/g, '_');
			nstr = nstr.replace(/[^a-zA-Z0-9\\\/\-_\s.]/g, '');
			nstr = nstr.replace(/\\+/g, '/');
			nstr = nstr.replace(/\/+/g, '/');
			url.value = nstr;
			makeLink();
	}

	function makeLink()
	{
            var url = document.getElementById('url');
                            var selected_parent = document.getElementById('parent').value;
                            var sections = {
            <!-- BEGIN parent -->
            {form.parent.ID}: '{form.parent.LINK_JS}', 
            <!-- END parent -->
                            0
                            : '/'
            }
            ;
                            var result_url = '';
                            if (url.value[0] != '/')
            {
            result_url += sections[selected_parent];
            }
            result_url += url.value;
                            if (url.value[url.length - 1] != '/')
            {
            result_url += '/';
            }

            result_url = result_url.replace(/\/+/g, '/');
                            document.getElementById('resultURL').innerHTML = result_url;
	}

	function transliterate(str)
	{
	var nstr = str;
			var map = {
	'а' : 'a',
			'б' : 'b',
			'в' : 'v',
			'г' : 'g',
			'д' : 'd',
			'е' : 'e',
			'ё' : 'yo',
			'ж' : 'zh',
			'з' : 'z',
			'и' : 'i',
			'к' : 'k',
			'л' : 'l',
			'м' : 'm',
			'н' : 'n',
			'о' : 'o',
			'п' : 'p',
			'р' : 'r',
			'с' : 's',
			'т' : 't',
			'у' : 'u',
			'ф' : 'f',
			'х' : 'h',
			'ц' : 'c',
			'ч' : 'ch',
			'ш' : 'sh',
			'щ' : 'sh',
			'ъ' : '',
			'ы' : 'y',
			'ь' : '',
			'э' : 'e',
			'ю' : 'yu',
			'я' : 'ya',
			'й' : 'y',
			'А' : 'A',
			'Б' : 'B',
			'В' : 'V',
			'Г' : 'G',
			'Д' : 'D',
			'Е' : 'E',
			'Ё' : 'Yo',
			'Ж' : 'Zh',
			'З' : 'Z',
			'И' : 'I',
			'К' : 'K',
			'Л' : 'L',
			'М' : 'M',
			'Н' : 'N',
			'О' : 'O',
			'П' : 'P',
			'Р' : 'R',
			'С' : 'S',
			'Т' : 'T',
			'У' : 'U',
			'Ф' : 'F',
			'Х' : 'H',
			'Ц' : 'C',
			'Ч' : 'Ch',
			'Ш' : 'Sh',
			'Щ' : 'Sh',
			'Ъ' : '',
			'Ы' : 'Y',
			'Ь' : '',
			'Э' : 'E',
			'Ю' : 'Yu',
			'Я' : 'Ya',
			'Й' : 'Y'
	};
			for (var i in map)
	{
	//if (!map.hasOwnProperty(i)) continue;
	nstr = nstr.replace(i, map[i]);
	}
	return nstr;
	}

	var current_parent = 0;
			function changeParent()
			{
			var new_parent = $('#parent').val();
					if (current_parent == new_parent) { return false; }

			current_parent = new_parent; */
					/*var req = new Request({
					 url: '{SITE_URL}/admin/ajax_section_order.php?parent='+new_parent,
					 method: 'get',
					 onSuccess: function(responseText, args) {
					 $('order').innerHTML = responseText;
					 }
					 });
					 req.send();*/

	/* 				$.get('{SITE_URL}/admin/ajax_section_order.php', 'parent=' + new_parent, function(responseText) {
			$('#order').html(responseText);
			});
			}

	$(document).ready(function() {
	$('#title').bind('keyup', makeURL);
			$('#title').bind('change', makeURL);
			$('#url').bind('keyup', editURL);
			$('#url').bind('change', editedURL);
			$('#parent').bind('keyup', formatURL);
			$('#parent').bind('change', formatURL);

			current_parent = $('#parent').val();
			$('#parent').bind('change', changeParent);
			$('#parent').bind('keyup', changeParent);
	}); */
</script>

<script type="text/javascript">
/* 	$(function() {
		$('#active').click(function() {
			if (!this.checked)
			{
				$('#visible').attr('disabled', true);
			}
			else
			{
				$('#visible').attr('disabled', false);
			}
		});
	});*/
</script> 
<!-- END form -->
