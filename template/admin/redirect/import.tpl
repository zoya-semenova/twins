<h1>Загрузка редиректов из xlsx файла</h1>
<div class="row">
    <form id='formElem' enctype="multipart/form-data">
        <div class="row">
            <div class="col s2">
                <label for="file" >Выберите xlsx файл</label>
                <input id="file" type="file" name="excel"><br>
                <div id="preloader" class="hidden">Загрузка...</div>
                <input type="submit" value="Импорт">
            </div>
        </div>
    <div class="ready"></div>
    <div class="col s6 j-table-false">
        <h3>Ошибки импорта</h3>
        <table>
            <thead>
              <tr>
                  <th>Откуда редирект</th>
                  <th>Куда редирект</th>
              </tr>
            </thead>
            <tbody class="j-falseRedirect">
            </tbody>
          </table>
    </div>
</div>

<style>
    td, th {
        max-width: 200px;
        overflow-x: scroll;
    }
    .j-table-false{
        display: none;
    }
    .visible {
        visibility: visible;
    }
    .hidden {
        visibility: hidden;
    }
</style>
<script type="text/javascript" src="{TEMPLATE_PATH}/redirect/main.js"></script>