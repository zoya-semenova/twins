<h1>Импорт данных по квартирам</h1>
<div class="row">
    <form id='formElem' enctype="multipart/form-data">
        <div class="row">
            <div class="col s2">
                        <div class="input-field col s12">
                            <select name="turn">
                                <!-- BEGIN select_item -->
                                <!-- BEGIN select -->
                                <option value="{select_item.ID}" selected>{select_item.TITLE}</option>
                                <!-- END select -->
                                <!-- BEGIN unselect -->
                                <option value="{select_item.ID}">{select_item.TITLE}</option>
                                <!-- END unselect -->
                                <!-- END select_item -->
                            </select>
                            <label>{SELECT_LABEL}</label>
                        </div>

                    <label for="file" >Выберите файл</label>
                    <input id="file" type="file" name="excel"><br>
                    <input type="submit" value="Импорт">
            </div>
        </div>
    <div class="ready"></div>
    <div class="col s6 j-table-false">
        <h3>Ошибки импорта</h3>
        <table>
            <thead>
              <tr>
                  <th>Номер</th>
                  <th>Этаж</th>
                  <th>Комнатность</th>
                  <th>На сайте</th>
              </tr>
            </thead>
            <tbody class="j-falseFlat">
            </tbody>
          </table>
    </div>
</div>

<style>
    .j-table-false{
        display: none;
    }
</style>
<script type="text/javascript" src="{TEMPLATE_PATH}/import/main.js"></script>