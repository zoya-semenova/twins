<!DOCTYPE html>
<html>
    <head>
        <title>pcgCMS &mdash; панель администратора</title>
        <!-- BEGIN apple_icon -->
        <link rel="apple-touch-icon" sizes="180x180" href="{apple_icon.SRC}">
        <!-- END apple_icon -->
        <!-- BEGIN icon_32 -->
        <link rel="icon" type="image/png" sizes="32x32" href="{icon_32.SRC}">
        <!-- END icon_32 -->
        <!-- BEGIN icon_16 -->
        <link rel="icon" type="image/png" sizes="16x16" href="{icon_16.SRC}">
        <!-- END icon_16 -->
        <!-- BEGIN safari_icon -->
        <link rel="mask-icon" href="{safari_icon.SRC}" color="{safari_icon.COLOR}">
        <!-- END safari_icon -->
        <!-- BEGIN theme_color -->
        <meta name="theme-color" content="{theme_color.COLOR}">
        <!-- END theme_color -->
        <link href="https://fonts.googleapis.com/css?family=Inconsolata" rel="stylesheet" type="text/css">
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="{TEMPLATE_PATH}/css/default.css" rel="stylesheet" type="text/css">
        <link href="{TEMPLATE_PATH}/css/ui-lightness/jquery-ui-1.10.3.custom.min.css" rel="stylesheet" type="text/css">
        <!--<link href="{TEMPLATE_PATH}/css/material.datepicker.css" rel="stylesheet" type="text/css">-->
        <link href="{TEMPLATE_PATH}/css/bootstrap-material-datetimepicker.css" rel="stylesheet" type="text/css">
        <link href="{TEMPLATE_PATH}/css/materialize.css" rel="stylesheet" type="text/css">

        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/jquery-2.2.0.min.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/jquery-ui-1.10.3.custom.min.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/jquery.ajaxQueue.min.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/tinymce/tinymce.min.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/global.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/materialize.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/snap.svg-min.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/moment.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/bootstrap-material-datetimepicker.js"></script>

    </head>
    <body>
        <div class="page-wrapper">
            <nav>
                <div class="right b-user dropdown-button" data-activates="dropdown1">
                   <span class="photo"></span>{USER_NAME}
                    <ul id="dropdown1" class="dropdown-content">
                        <!-- BEGIN user_block -->
                        <li><a href="{user_block.CHANGE_PASSWORD_LINK}">Сменить пароль</a></li>
                        <!-- END user_block -->
                        <li><a href="{SITE_URL}">Вернуться на сайт</a></li>
                        <!-- BEGIN user_block -->
                        <li><a href="{SITE_URL}/admin/logout.php">Выйти</a></li>
                        <!-- END user_block -->
                    </ul>
                </div>
                <!-- BEGIN admin_menu -->
                <ul id="nav-mobile" class="j-admin-menu left hide-on-med-and-down">
                    <!-- BEGIN block -->
                    <li>
                        <!-- BEGIN link -->
                            <a class="first-link" href="{admin_menu.block.LINK}">{admin_menu.block.TITLE}</a>
                        <!-- END link -->
                        <!-- BEGIN no_link -->
                            <a class="first-link">{admin_menu.block.TITLE}</a>
                        <!-- END no_link -->
                        <!-- BEGIN submenu -->
                            <ul  class="dropdown-content" >
                                <!-- BEGIN subblock -->
                                <li class="block">
                                    <!-- BEGIN no_link -->
                                        <span class="lighten-5 z-depth-1">{admin_menu.block.submenu.subblock.TITLE}</span>
                                    <!-- END no_link -->
                                    <!-- BEGIN link -->
                                        <a class="lighten-5 z-depth-1" href="{admin_menu.block.submenu.subblock.LINK}">{admin_menu.block.submenu.subblock.TITLE}</a>
                                    <!-- END link -->
                                    <ul>
                                        <!-- BEGIN item -->
                                        <li>
                                            <a href="{admin_menu.block.submenu.subblock.item.LINK}">{admin_menu.block.submenu.subblock.item.TITLE}</a>
                                        </li>
                                        <!-- END item -->
                                    </ul>
                                </li>
                                <!-- END subblock -->
                                <!-- BEGIN item -->
                                <li>
                                    <a href="{admin_menu.block.submenu.item.LINK}">{admin_menu.block.submenu.item.TITLE}</a>
                                </li>
                                <!-- END item -->
                            </ul>
                        <!-- END submenu -->
                    </li>
                    <!-- END block -->
                </ul>
                <!-- END admin_menu -->
            </nav>
            <div class="content">
                <!-- BEGIN section_content -->
                {section_content.CONTENT}
                <!-- END section_content -->
            </div>
            <div class="footer-placeholder"></div>
            <!-- BEGIN metric_error -->
            <div id="metric-error" class="modal">
                <div class="modal-content">
                    <h4>Внимание!</h4>
                    <p>Не заполнен код счетчика для Яндекс.Метрики</p>
                </div>
            </div>
            <!-- END metric_error -->
            <!-- BEGIN big_imgs_in_resources_error -->
            <div id="metric-error" class="modal">
                <div class="modal-content">
                    <h4>Внимание!</h4>
                    <p>Данные изображения в ресурсах превышают максимальную ширину (1920px)</p>
                    <!-- BEGIN img -->
                    <p>{big_imgs_in_resources_error.img.PATH}</p>
                    <!-- END img -->
                </div>
            </div>
            <!-- END big_imgs_in_resources_error -->
            <!-- BEGIN not_applied_migrations_exists -->
            <div id="metric-error" class="modal">
                <div class="modal-content">
                    <h4>Внимание!</h4>
                    <p>Есть непримененные миграции:</p>
                    <!-- BEGIN one_migration -->
                    <p>{not_applied_migrations_exists.one_migration.NAME}</p>
                    <!-- END one_migration -->
                    <a href="{not_applied_migrations_exists.LINK_APPLY}">Применить все</a>
                </div>
            </div>
            <!-- END not_applied_migrations_exists -->
        </div>
        <div class="front-build __closed {CMS_FRONT_BUILD}">
            <div class="front-build_head-wrap">
                <div class="front-build_head __back">
                <div class="front-build_head_title">
                    Сборка проекта
                    <span class="front-build_head_progress">0%</span>
                </div>
                <img
                    src="/template/admin/images/icons/arrow-top-gray.svg"
                    class="front-build_head_icon"
                >
                </div>
                <div class="front-build_head __progress">
                <div class="front-build_head_title">
                    Сборка проекта
                    <span class="front-build_head_progress">0%</span>
                </div>
                <img
                    src="/template/admin/images/icons/arrow-top-white.svg"
                    class="front-build_head_icon"
                >
                </div>
            </div>
            <pre class="front-build_content"></pre>
        </div>

        <div class="front-build-notice front-build-run {CMS_FRONT_BUILD}">
            <img
                src="/template/admin/images/icons/notice-icon.svg"
                class="front-build-notice_icon"
            >
            Собрать проект
            <a href="/admin/front_build.php"></a>
        </div>

<script type="text/javascript" src="{TEMPLATE_PATH}/js/main.js"></script>
    </body>
</html>
