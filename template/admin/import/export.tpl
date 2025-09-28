
<h1>Экспорт данных по квартирам</h1>
<div class="row">
    <form id='exportElem'>
        <input class="waves-effect waves-light btn" 
                type="submit"
                name="export"
                value="Сформировать файл">
    </form>
    <div class="ready"></div>
</div>

<style>
    INPUT[type="submit"]{
        margin: 0;
        padding: 0;
        color: inherit;
        line-height: inherit;
    }
    .ready {
        margin-top: 20px;
    }
</style>
<script type="text/javascript">
/**
 * Export
 */
exportElem.onsubmit = async (e) => {
    e.preventDefault();
    
    let formData = new FormData(exportElem);
    formData.append('export', 'ok');

    fetch('/admin/module.php/?load=import&action=export', {
      method: 'POST',
      body: formData,
    }).then(function(response) {
            if (response.ok) {
                response.json().then(function(json) {
                    var block = document.querySelector('.ready');
                    var links = '';console.log(json.data);

                    json.data.forEach(function (item, i, arr) {console.log(item);
                        links += '<a href="'+item+'" download>'+item+'</a>'+'<br>';
                    });
                    block.innerHTML = links;
                });
            }
    });
};
</script>