<!-- BEGIN form -->
<h1>{form.TITLE}</h1>
<form action="{form.ACTION}" method="post" enctype="multipart/form-data">
    <!-- BEGIN top_send_button -->
    <button class="btn waves-effect waves-light" type="submit" name="sbmt">Сохранить
        <i class="material-icons right">send</i>
    </button>  
    <!-- END top_send_button -->
    <!-- BEGIN blocks -->
    <div class="row card">
        <div class="col s12 b-user_add">
            <ul class="tabs">
                <!-- BEGIN block -->
                <li class="tab col s1">
                    <a href="#{form.blocks.block.ID}" class="main-click">{form.blocks.block.NAME}</a>
                </li>
                <!-- END block -->
            </ul>
        </div>
        <!-- BEGIN block -->
        <div id="{form.blocks.block.ID}" class="col l8 m10 s12">
            <!-- BEGIN contents -->
                {form.blocks.block.contents.CONTENT}
            <!-- END contents -->
        </div>
        <!-- END block -->
    </div>
    <!-- END blocks -->
    <!-- BEGIN one_block -->
    <div class="row">
        <div class="col l8 m10 s12">
        <!-- BEGIN contents -->
            {form.one_block.contents.CONTENT}
        <!-- END contents -->
        </div>
    </div>
    <!-- END one_block -->
    <button class="btn waves-effect waves-light" type="submit" name="sbmt">Сохранить
        <i class="material-icons right">send</i>
    </button> 
</form>
<!-- BEGIN selectCat -->
<input type="hidden" class="sectionTitle" data-id="{form.selectCat.ID}" value="{form.selectCat.TITLE}">
<!-- END selectCat -->
<script type="text/javascript">
$(document).ready(function () {
    $.each($('input.sectionTitle'),function(i,val){
        var id = $(this).attr('data-id');
        $('select[name={ASSOC_NAME}]').find('option[value='+id+']').text($(val).val());
    });
    $('select[name={ASSOC_NAME}]').material_select();
});
</script>
<!-- END form -->
