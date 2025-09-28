<!-- BEGIN list -->
<h1>{AD_USERS}</h1>

<div class="panel50">
	<ul class="users_list">
		<!-- BEGIN item -->
		<li class="item valign-wrapper">
                    <span class="tooltipped" data-position="top" data-delay="50" data-tooltip="{list.item.NAME}">{list.item.LOGIN}</span>
			
			<!-- BEGIN edit -->
                                 <a href="{list.item.edit.LINK}" class="j-href ico-link tooltipped" title="{AD_EDIT_PROFILE}" data-position="right" data-delay="50" data-tooltip="{AD_EDIT_PROFILE}">
                                     <span class="user-edit">
                                         
                                     </span>
                                 </a>
			<!-- END edit -->
			<!-- BEGIN delete -->

                         <a href="{list.item.delete.LINK}" class="j-href ico-link tooltipped" title="{AD_DEL_USER}" data-position="right" data-delay="50" data-tooltip="{AD_DEL_USER}">
                                     <span class="user-delete">
                                         
                                     </span>
                                 </a>

			<!-- END delete -->
		</li>
		<!-- END item -->
	</ul>
	<!-- END list -->
	<!-- BEGIN list -->
</div><!--
--><div class="panel50">
	<!-- BEGIN add -->
	<div class="add_item">
            <a class="btn white garken-1 waves-effect waves-light light_btn_color"  href="{list.add.LINK}"><i class="left">
                <object type="image/svg+xml" data="{TEMPLATE_PATH}/images/icons/user_plus.svg" width="30" height="30">
                   Your browser does not support SVG
                </object>
              
                </i>{AD_ADD_USERS}</a>
	</div>
	<!-- END add -->

	<div class="note">
		<p>
                                            {AD_ADD_USERS_TOOLTIP}
		</p>
	</div>
</div>

<div class="clear"></div>
<!-- END list -->