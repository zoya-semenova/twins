<!-- BEGIN auto_form -->
<!-- BEGIN field -->

<!-- BEGIN hidden -->
<input id="{auto_form.field.hidden.NAME}{auto_form.KEY}" class="tooltipped {auto_form.field.hidden.CLASS}" type="hidden"
       data-tooltip="{auto_form.field.hidden.HINT}"
       data-delay="50" data-position="right"
       value="{auto_form.field.hidden.VALUE}" name="{auto_form.field.hidden.NAME}{auto_form.KEY}">
<!-- END hidden -->

<!-- BEGIN varchar -->
<div class="field col s12">
    <div class="input-field">
        <input id="{auto_form.field.varchar.NAME}{auto_form.KEY}" class="tooltipped" type="text"
               data-tooltip="{auto_form.field.varchar.HINT}"
               data-delay="50" data-position="right"
               value="{auto_form.field.varchar.VALUE}" name="{auto_form.field.varchar.NAME}{auto_form.KEY}"
               {auto_form.field.varchar.READONLY}>
        <label class="active" for="{auto_form.field.varchar.NAME}{auto_form.KEY}">{auto_form.field.varchar.TITLE}
            :</label>
    </div>
</div>
<!-- END varchar -->

<!-- BEGIN textarea -->
<div class="field col s12">
    <div class="input-field">
        <label class="active" for="{auto_form.field.textarea.NAME}{auto_form.KEY}">{auto_form.field.textarea.TITLE}
            :</label>
        <textarea id="{auto_form.field.textarea.NAME}{auto_form.KEY}" class="tooltipped materialize-textarea"
                  data-tooltip="{auto_form.field.textarea.HINT}"
                  data-delay="50" data-position="right" name="{auto_form.field.textarea.NAME}{auto_form.KEY}"
        >{auto_form.field.textarea.VALUE}</textarea>
    </div>
</div>
<!-- END textarea -->

<!-- BEGIN img -->
<div class="col s12">
<div class="field col s6">
    <div class="input-field card-panel" style="margin-top: 3rem">
        <!-- BEGIN current -->
        <div class="auto-form-img-block">
            <img class="current_img tooltipped" data-position="right" data-tooltip="{auto_form.field.img.HINT}"
                 src="{auto_form.field.img.current.SRC}?cache={auto_form.field.img.RAND}" alt="Текущее изображение"/>
        </div>
        <div class="row">
            <input type="checkbox" name="{auto_form.field.img.DEL_NAME}{auto_form.KEY}"
                id="{auto_form.field.img.DEL_NAME}{auto_form.KEY}"
                value="{auto_form.field.img.VALUE}"/>
            <label class="tooltipped" for="{auto_form.field.img.DEL_NAME}{auto_form.KEY}" data-position="right">
                Удалить текущее изображение
            </label>
        </div>
        <!-- END current -->
        <div>
            <label style="top:-2rem" for="{auto_form.field.img.NAME}{auto_form.KEY}">{auto_form.field.img.TITLE}</label>
            <input class="tooltipped" type="file" name="{auto_form.field.img.NAME}{auto_form.KEY}"
                   id="{auto_form.field.img.NAME}{auto_form.KEY}"
                   data-tooltip="{auto_form.field.img.HINT}"
                   data-delay="50" data-position="right"/>
        </div>


    </div>

</div>
</div>
<!-- END img -->

<!-- BEGIN file -->
<div class="col s12">
    <div class="field col s6">
        <div class="input-field file-field card-panel" style="margin-top: 3rem">
            <label style="top:-2rem" for="{auto_form.field.file.NAME}{auto_form.KEY}">{auto_form.field.file.TITLE}</label>
            <!-- BEGIN link_file -->
                <a href="{auto_form.field.file.link_file.LINK}">{auto_form.field.file.link_file.NAME}</a>
            <!-- END link_file -->
            <!-- BEGIN add_file -->
            <div class="btn">
                <span>Файл</span>
                <input type="file" name="{auto_form.field.file.NAME}" value="">
            </div>
            <!-- BEGIN current -->
            <div class="file-path-wrapper">
                <input class="file-path validate" type="text" value="{auto_form.field.file.add_file.current.NAME}">
            </div>
            <!-- END current -->
            <div>
                <input type="checkbox" name="{auto_form.field.file.DEL_NAME}{auto_form.KEY}"
                    id="{auto_form.field.file.DEL_NAME}{auto_form.KEY}" value="{auto_form.field.file.VALUE}"/>
                <label class="tooltipped" for="{auto_form.field.file.DEL_NAME}{auto_form.KEY}" data-position="right">
                    Удалить текущий файл
                </label>
            </div>
            <!-- END add_file -->
        </div>
    </div>
</div>
<!-- END file -->

<!-- BEGIN color -->
<div class="field col s12">
    <div class="input-field" style="margin-top: 3rem">
        <label style="top:-2rem" for="{auto_form.field.color.NAME}{auto_form.KEY}">{auto_form.field.color.TITLE}</label>

        <input type="color" id="{auto_form.field.color.NAME}{auto_form.KEY}"
               name="{auto_form.field.color.NAME}{auto_form.KEY}"
               value="{auto_form.field.color.VALUE}">

    </div>
</div>
<!-- END color -->

<!-- BEGIN yesno -->
<div class="field col s12">
    <input type="hidden" class="hidden filled-in" value="n" name="{auto_form.field.yesno.NAME}{auto_form.KEY}"/>
    <div class="field _space s12">
        <!-- BEGIN unchecked -->
        <input class="filled-in" id="{auto_form.field.yesno.NAME}{auto_form.KEY}"
               type="checkbox" name="{auto_form.field.yesno.NAME}{auto_form.KEY}"
               value="y"/>
        <!-- END unchecked -->
        <!-- BEGIN checked -->
        <input class="filled-in" id="{auto_form.field.yesno.NAME}{auto_form.KEY}"
               type="checkbox" name="{auto_form.field.yesno.NAME}{auto_form.KEY}"
               value="y" checked/>
        <!-- END checked -->
        <label class="tooltipped" for="{auto_form.field.yesno.NAME}{auto_form.KEY}"
               data-tooltip="{auto_form.field.yesno.HINT}"
               data-delay="50" data-position="right">
            {auto_form.field.yesno.TITLE}
        </label>
    </div>
</div>
<!-- END yesno -->

<!-- BEGIN enum -->
<div class="col s12">
    <h6>{auto_form.field.enum.TITLE}</h6>
    <select name="{auto_form.field.enum.NAME}" class="col l8 m10 s12">
        <!-- BEGIN option -->
        <!-- BEGIN selected -->
        <option value="{auto_form.field.enum.option.VALUE}" selected>{auto_form.field.enum.option.TITLE}</option>
        <!-- END selected -->
        <!-- BEGIN unselected -->
        <option value="{auto_form.field.enum.option.VALUE}">{auto_form.field.enum.option.TITLE} </option>
        <!-- END unselected -->
        <!-- END option -->
    </select>
</div>
<!-- END enum -->

<!-- BEGIN text -->
<div class="field col s12">
    <label for="{auto_form.field.text.NAME}{auto_form.KEY}">
        <h6> {auto_form.field.text.TITLE}:</h6>
    </label>
    <textarea id="{auto_form.field.text.NAME}{auto_form.KEY}"
                class="textarea"
                data-delay="50" data-position="right"
                name="{auto_form.field.text.NAME}{auto_form.KEY}"
        >{auto_form.field.text.VALUE}</textarea>
</div>
<!-- END text -->

<!-- BEGIN date -->
<div class="field col s12">
    <div class="input-field col s6 date-sel">
        <input type="text" id="{auto_form.field.date.NAME}{auto_form.KEY}"
               name="{auto_form.field.date.NAME}{auto_form.KEY}"
               class="form-control floating-label date" value="{auto_form.field.date.DATE}">
        <label class="active" for="{auto_form.field.date.NAME}{auto_form.KEY}">{auto_form.field.date.TITLE}</label>
    </div>
</div>
<!-- END date -->

<!-- BEGIN datetime -->
<div class="field col s12">
    <div class="input-field col l3 m4 s6 date-sel">
        <input type="text" id="{auto_form.field.datetime.NAME}{auto_form.KEY}"
               name="{auto_form.field.datetime.NAME}{auto_form.KEY}"
               class="form-control floating-label datetime" value="{auto_form.field.datetime.DATETIME}">
        <label class="active"
               for="{auto_form.field.datetime.NAME}{auto_form.KEY}">{auto_form.field.datetime.TITLE}</label>
    </div>
</div>
<!-- END datetime -->

<!-- BEGIN assoc -->
<div class="col s12">
    <label>
        <h6>{auto_form.field.assoc.TITLE}</h6>
    </label>
</div>
<select name="{auto_form.field.assoc.NAME}{auto_form.KEY}" class="col s12 icons">
  <!-- BEGIN option -->
    <option value="{auto_form.field.assoc.option.VALUE}"
  <!-- BEGIN selected -->
     selected
  <!-- END selected -->
  <!-- BEGIN image -->
    data-icon="{auto_form.field.assoc.option.image.SRC}"
  <!-- END image -->
  >{auto_form.field.assoc.option.TITLE}</option>
    <!-- END option -->
</select>
<!-- END assoc -->

<!-- BEGIN child -->

<div class="child-list col s12">
    <label class="active mr-left20"><h6>{auto_form.field.child.TITLE}</h6></label>

    <ul class="models_list collection j-block-from-models  col s12 ui-sortable">

        <!-- BEGIN sub_form -->
        <li class="item collection-item valign-wrapper col s12 card block-add models-block-item">
            <div class="panel-child drop-panel">
                <span class="dpagg-span">Drag panel</span>
                <a href="#" class="ico-link tooltipped valign ico-del file-ico j-del-item"
                    title="Удалить" data-position="right" data-delay="50" data-tooltip="Удалить"
                    data-id="{auto_form.field.child.sub_form.ID}">
                     <span class="user-delete drop-del"></span>
                </a>
            </div>
            <div class="row js-li-drag-child-block">
                {auto_form.field.child.sub_form.FORM}
            </div>
        </li>
        <!-- END sub_form -->

    </ul>
    <!-- BEGIN save -->
    <div class="col s12 j-add-model mr-bottom40">
        <div class="waves-effect waves-light btn-large">Добавить</div>
    </div>
    <!-- END save -->

    <!-- BEGIN empty -->
    <div class="j-add-block-models" data-id="{auto_form.field.child.empty.MAX_ID}">
        <li class="item collection-item valign-wrapper col s12 card block-add models-block-item">
            <div class="panel-child drop-panel">
                <span class="dpagg-span">Drag panel</span>
                <a href="#" class="ico-link tooltipped valign ico-del file-ico j-del-item"
                    title="Удалить" data-position="right" data-delay="50" data-tooltip="Удалить"
                    data-id="{auto_form.field.child.sub_form.ID}">
                     <span class="user-delete drop-del"></span>
                </a>
            </div>
            <div class="row js-li-drag-child-block">
                {auto_form.field.child.empty.FORM}
            </div>
        </li>
    </div>
    <!-- END empty -->
</div>
<!-- END child -->

<!-- BEGIN multiselect -->
<div class="field col l12 m12 s12">
    <label class="active mr-left20"><h6>{auto_form.field.multiselect.TITLE}</h6></label>
    <div class="row s12 typesBlock">
        <div class="sortablediv1">
            <h5>Не выбранные</h5>
            <ul id="sortable{auto_form.field.multiselect.NUM_FIRST_LIST}" class="connectedSortable card sortableul1">
                <!-- BEGIN not_selected_items -->
                <li class="ui-state-default" data-id="{auto_form.field.multiselect.not_selected_items.ID}">
                    <span>{auto_form.field.multiselect.not_selected_items.TITLE}</span>
                    <input name="{auto_form.field.multiselect.PARENT_TABLE_NAME}__{auto_form.field.multiselect.TABLE_NAME}__del_item_{auto_form.field.multiselect.LIST_FIELD_NAME}-{auto_form.field.multiselect.ITEM_FIELD_NAME}[{auto_form.field.multiselect.not_selected_items.ID}]" value="{auto_form.field.multiselect.not_selected_items.ID}" type="hidden">
                </li>
                <!-- END not_selected_items -->
            </ul>
        </div>
        <div class="sortablediv2">
            <h5>Выбранные</h5>
            <ul id="sortable{auto_form.field.multiselect.NUM_SECOND_LIST}" class="connectedSortable card sortableul2">
                <!-- BEGIN selected_items -->
                    <li class="ui-state-default" data-id="{auto_form.field.multiselect.selected_items.ID}">
                        <span>{auto_form.field.multiselect.selected_items.TITLE}</span>
                        <input name="{auto_form.field.multiselect.PARENT_TABLE_NAME}__{auto_form.field.multiselect.TABLE_NAME}__multiselectPCG_{auto_form.field.multiselect.LIST_FIELD_NAME}[{auto_form.field.multiselect.selected_items.ID}]" value="{auto_form.field.multiselect.selected_items.ID}" type="hidden">
                    </li>
                <!-- END selected_items -->
            </ul>
        </div>
    </div>
</div>

<script type="text/javascript">

    $( "#sortable{auto_form.field.multiselect.NUM_FIRST_LIST}, #sortable{auto_form.field.multiselect.NUM_SECOND_LIST}" ).sortable({
        connectWith: ".connectedSortable",
        opacity: 0.5,
        receive: function(event, ui) {
            var obj =ui.item;
            var data = obj.data('id');
            if("dropped on = "+this.id == "dropped on = sortable{auto_form.field.multiselect.NUM_SECOND_LIST}"){

                obj.find('input').attr('name', '{auto_form.field.multiselect.PARENT_TABLE_NAME}__{auto_form.field.multiselect.TABLE_NAME}__multiselectPCG_{auto_form.field.multiselect.LIST_FIELD_NAME}['+data+']');
                obj.css("color", "#1b5e20");
            }
            else{

                obj.find('input').attr('name', '{auto_form.field.multiselect.PARENT_TABLE_NAME}__{auto_form.field.multiselect.TABLE_NAME}__del_item_{auto_form.field.multiselect.LIST_FIELD_NAME}-{auto_form.field.multiselect.ITEM_FIELD_NAME}['+data+']');
                obj.css('color', 'black;');
            }
        }
    }).disableSelection();

</script>
<!-- END multiselect -->

<!-- END field -->
<!-- END auto_form -->

