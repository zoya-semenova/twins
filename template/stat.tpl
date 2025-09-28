<!-- BEGIN stat -->
<style>
    .pcg_stat{
        position: fixed;
        bottom: 0px;
        left: 0;
        width: 380px;
        height: 75px;
        border-top-right-radius: 20px;
        background-color: {stat.STAT_COLOR};
        padding: 10px;
        z-index: 9999;
        cursor: pointer;
        color: {stat.STAT_TEXT_COLOR};
    }

    .pcg_full_stat{
        position: fixed;
        bottom: 0px;
        width: 380px;
        left: -100%;
        border-top-right-radius: 20px;
        z-index: 9999;
    }
    .pcg_full_stat.active{
        left: 0;
    }

    .pcg_full_stat-header{
        background-color: {stat.STAT_COLOR};
        color: {stat.STAT_TEXT_COLOR};
        padding: 20px;
        text-align: left;
        border-top-right-radius: 20px;
        cursor: pointer;
        position: relative;
    }
    .pcg_full_stat-header:after{
        content: "X";
        position: absolute;
        top: 8px;
        right: 12px;
    }
    .pcg_full_stat-body{
        min-height: 400px;
        background-color: white;
        padding: 10px;
        overflow-x: hidden;
    }
    .pcg_full_stat-footer{
        position: absolute;
        bottom: 0;
        min-height: 50px;
        width: 100%;
        background-color: black;
        color: white;
        text-align: center;
        padding-top: 5px;
        cursor: pointer;
    }
    .pcg_full_stat-body UL{
        list-style-type: none;
        padding: 0;
        margin: 0;
    }
    .pcg_full_stat-body UL LI{
        list-style-type: none;
        display: block;
    }

    .pcg_full_stat-spoiler{
        text-decoration: none;
        border-bottom: 1px dashed black;
        color: black;
    }

    .pcg_full_stat P, .pcg_full_stat LI{
        font-size: 14px;
        margin: 10px 0;
    }

    .pcg_full_stat .pcg_full_stat-spoiler_content P{
        margin: 3px 0;
        padding: 0;
    }

    .pcg_full_stat-spoiler_content .pcg_full_stat-small{
        font-size: 10px;
    }

    .pcg_full_stat-spoiler_content{
        display: none;
        background-color: #f2f2f2;
        margin-top: 10px;
        padding: 10px;
        border-radius: 10px;
    }

    .pcg_full_stat-spoiler_content.active{
        display: block;
    }
</style>

<div class="pcg_stat">
    Время выполнения: {stat.STAT_TIME_SHORT}ms<br>
    Кол-во использованной памяти: {stat.STAT_MEMORY_SHORT}kb<br>
    Количество запросов: {stat.QUERY_COUNT} ({stat.QUERY_TIME}ms)
</div>
<div class="pcg_full_stat">
    <div class="pcg_full_stat-header">
        Время выполнения: {stat.STAT_TIME}ms<br>
        Кол-во использованной памяти: {stat.STAT_MEMORY_TRUE}kb<br>
        Количество запросов: {stat.QUERY_COUNT} ({stat.QUERY_TIME}ms)
    </div>
    <div class="pcg_full_stat-body">
        <ul>
            <!-- END stat -->
            <!-- BEGIN info -->
            <li class="pcg_full_stat-list">
                <a href="#" class="pcg_full_stat-spoiler">{info.TITLE} ({info.TIME}ms)</a>
                <div class="pcg_full_stat-spoiler_content">
                    <p>Кол-во использованной памяти: {info.MEMORY}kb</p>
                    <p>Количество запросов: {info.QUERY_COUNT} ({info.TOTAL_QUERY_TIME}ms)</p>
                    <p>Самый долгий запрос ({info.LONG_QUERY_TIME}ms) </p>
                    <p class="pcg_full_stat-small">{info.LONG_QUERY}</p>
                </div>
            </li>
            <!-- END info -->
            <!-- BEGIN stat -->
        </ul>
    </div>
    <div class="pcg_full_stat-footer j-clear-cache">
        <p>Сбросить кэш</p>
    </div>
</div>



<script>
    let statShort = document.querySelector('.pcg_stat')

    statShort.onclick = function(e) {
        e.preventDefault()
        let stat = document.querySelector('.pcg_full_stat')
        stat.classList.add('active')
    }


    let clearCache = document.querySelector('.j-clear-cache')

    clearCache.onclick = function(e) {
        e.preventDefault()
        fetch('/admin/clear_cache.php/?ajax=1').then(function(response) {
            if(response.ok == true){
                alert('Кеш очищен');
            } 
        })
    }

    let statHeader = document.querySelector('.pcg_full_stat-header')

    statHeader.onclick = function(e) {
        e.preventDefault()
        let stat = document.querySelector('.pcg_full_stat')
        stat.classList.remove('active')
    }

    let spoilerBlocks = document.querySelectorAll('.pcg_full_stat-list')
    for (let i = 0; i < spoilerBlocks.length; ++i) {
        let spoilerContent = spoilerBlocks[i].querySelector('.pcg_full_stat-spoiler_content');
        spoilerBlocks[i].querySelector('.pcg_full_stat-spoiler').onclick = function(e){
            e.preventDefault()
            spoilerContent.classList.toggle("active")
        }

    }

</script>
<!-- END stat -->