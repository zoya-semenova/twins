<!-- BEGIN list -->
<h1>{AD_DESKTOP}</h1>
<div class="cms-date-update">
    <p>{CMS_DATE_UPDATE}</p>
</div>
<div class="row j-anim-ico">
    <!-- BEGIN block -->
    <div class="col s6">
        <h3>{list.block.TITLE}</h3>
        {list.block.CONTENT}
        <!-- BEGIN item -->
         <div class="card-panel hoverable lighten-2 col s3 admin-card j-card valign-wrapper {list.block.item.CLASS}"> 
             <div class="img valign center-align j-anim-ico">
                {list.block.item.ICON} 
		<!--<img src="{TEMPLATE_PATH}/images/icons/dashboard/{list.block.item.ICON}" alt="{list.block.item.TITLE}" />-->
                <div class="title"><a href="{list.block.item.LINK}">{list.block.item.TITLE}</a></div>
	     </div>
         </div>
        <!-- END item -->
    </div>
    <!-- END block -->
  
    

</div>

<!-- END list -->