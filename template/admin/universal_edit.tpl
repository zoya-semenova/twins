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

<!-- END form -->

<!-- BEGIN instruct -->
<!-- BEGIN admin_instruct -->

<div class="field col s12">
    <label for="instruct2">
        <h5>Инструкция:</h5>
    </label>
    <textarea id="instruct2" 
                class="textarea"
                data-delay="50" data-position="right" 
                name="instruct_bottom"
        >{instruct.admin_instruct.TEXT_BOTTOM}</textarea>
</div>
<div class="field col s12" style="display: none;">
    <label for="instruct1">
        <h5>Инструкция:</h5>
    </label>
    <textarea id="instruct1" 
                class="textarea"
                data-delay="50" data-position="right" 
                name="instruct_top"
        >{instruct.admin_instruct.TEXT_TOP}</textarea>
</div>
<div class="instruct-button-submit">
    <button class="btn waves-effect waves-light j-instruct-success">Сохранить инструкцию</button>
</div>
<style>
    .instruct-button-submit{
        position: fixed;
        bottom: 20px;
        right: 20px;
    }
</style>
<!-- END admin_instruct -->
<!-- BEGIN no_admin_instruct -->
<div>
<!-- BEGIN bottom_title -->
<h2>Инструкция</h2>
<!-- END Bottom_title -->
{instruct.no_admin_instruct.TEXT_BOTTOM}
</div>
<!-- END no_admin_instruct -->
<!-- END instruct -->