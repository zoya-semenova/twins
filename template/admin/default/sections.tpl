
<!-- BEGIN list -->
<h1>{AD_SECTIONS_OF_SITE}</h1>
    

<div class="row">
    <div class="col s6">
        <input type="hidden" class="id" value="0" />    
    <div class="select-wr row">
       <!-- BEGIN filters -->
         <div class="input-field col s6 tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_FILTERING_SEARCH_LANGUAGE}.">
            <select name="lang" id="lang">
              <option value="0" disabled selected>{AD_NOT_SELECTED}</option>
                <!-- BEGIN lang -->
                <!-- BEGIN selected -->
                <option value="{list.filters.lang.CODE}" selected>{list.filters.lang.TITLE}</option>
                <!-- END selected -->
                <!-- BEGIN unselected -->
                <option value="{list.filters.lang.CODE}">{list.filters.lang.TITLE}</option>
                <!-- END unselected -->
                <!-- END lang -->
            </select>
            <label for="lang">{AD_LANGUAGE}:</label>
          </div>
      <!-- END filters -->  
    </div>
        <ul class="sections_list collapsible col s12">{list.SECTIONS}</ul>
    </div>
    <div class="col s6">
       <!-- BEGIN add -->
	<div class="add_item">
            <a class="btn white garken-1 waves-effect waves-light light_btn_color"  href="{list.add.LINK}">
             
                <object type="image/svg+xml" data="{TEMPLATE_PATH}/images/icons/user_plus.svg" width="30" height="30">
                   Your browser does not support SVG
                </object>
              
               {AD_ADD_SECTION}</a>
	</div>
	<!-- END add -->

	<div class="note">
		<p>
			{AD_ADD_SECTION_TOOLTIP}
		</p>
		<p>
			{AD_ADD_SECTION_TOOLTIP2}
		</p>
	</div>
    </div>
</div>



<div class="clear"></div>

<script type="text/javascript">
	var saveOrder = function()
	{
		var str = '';
		$('.sections_list LI INPUT.order, .sections_list LI INPUT.parent').each(function(index, el) {
			if($(this).context.className == 'parent'){
				let parentDivFromInput = $(this).closest('UL').prev();
				let parentId = parentDivFromInput.find('INPUT.id').val();
				if(parentId != undefined && parentId != $(this).val()){
					str += $(el).attr('name') + '=' + parentId + '&';
				}else{
					str += $(el).attr('name') + '=' + $(el).val() + '&';
				}
			}else{
				str += $(el).attr('name') + '=' + $(el).val() + '&';
			}
		});
		$.ajax({cache: false, data: str, type: 'POST', url: '{SITE_URL}/admin/sections_setorder.php/'});
	}

	var recalcOrders = function(list)
	{
		$(list).children('LI').each(function(index, el) {
			$(el).find('INPUT.order').first().val(index + 1);
		});
		saveOrder();
	}

	$(function() {

		$('.sections_list, .sections_list UL').sortable({
			connectWith: '.sections_list, .sections_list UL',
			placeholder: 'sections_list_placeholder',
			helper: 'clone',
			opacity: 0.5,
			distance: 3,
			tolerance: 'pointer',
			update: function() {
				recalcOrders(this);
			},
			change: function() {
			//	recalcOrders(this);
			},
			out: function() {
			//	recalcOrders(this);
			}
		})

		$('.sections_list *:not(.sections_list .section_url)').disableSelection();

		$('.del').click(function(e) {
			if (!confirm('{AD_SURE_YOU_WANT_TO_DELETE} ' + $(this).parent().find('span.title').text() + '?'))
			{
				e.preventDefault();
			}
		});
                
                $('#lang').on('change', function(e){
                        var lang = $(this).val();
                        if(lang !== '0')
                            window.location.href = window.location.href.split('?')[0] + '?lang=' + $(this).val();
                        else window.location.href = window.location.href.split('?')[0];
                });
	});
</script>
<!-- END list -->

<!-- BEGIN section_item -->
<li class="item">
    <div class="collapsible-header"><div class="language">{section_item.LANG}</div>
		<span class="title" id="section_{section_item.ID}">{section_item.TITLE}</span> <span class="section_url">(<a href="{section_item.LINK}" target="_blank">{section_item.URL}</a>)</span>
	<!-- BEGIN text -->	
	<a href="{section_item.text.LINK}" class="ico ico-edit tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_TEXT_IN_SECTION}"></a>
	<!-- END text -->
    <!-- BEGIN edit -->
	<a href="{section_item.edit.LINK}" class="ico ico-settings tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_PROPERTIES}"></a>
	<!-- END edit -->
	<!-- BEGIN delete -->
	<a href="{section_item.delete.LINK}" class="del ico ico-del tooltipped" data-position="right" data-delay="50" data-tooltip="{AD_DELETE_SECTION}"></a>
	<!-- END delete -->
	<input type="hidden" class="order" name="section_order[{section_item.ID}]" id="section_order_{section_item.ID}" value="{section_item.ORDER}" />
	<input type="hidden" class="parent" name="section_parent[{section_item.ID}]" id="section_parent_{section_item.ID}" value="{section_item.PARENT_ID}" />
	<input type="hidden" class="id" name="section_id[{section_item.ID}]" id="section_id_{section_item.ID}" value="{section_item.ID}" />
    </div>
        
    <ul class="collapsible-body collapsible">
            {section_item.SUBSECTIONS}
    </ul>
</li>
<!-- END section_item -->
