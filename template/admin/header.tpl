<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml">
<head>
<title>pcgCMS &mdash; панель администратора</title>

<link href="{TEMPLATE_PATH}/css/default.css" rel="stylesheet" type="text/css" />
<link href="{TEMPLATE_PATH}/css/ui-lightness/jquery-ui-1.8.5.custom.css" rel="stylesheet" type="text/css" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="text/javascript" src="{TEMPLATE_PATH}/js/jquery-2.2.0.min.js"></script>
<script type="text/javascript" src="{TEMPLATE_PATH}/js/jquery-ui-1.10.3.custom.min.js"></script>

</head>
<body>
	<div class="header">
		<div class="service_block">
			<div><a href="{SITE_LINK}">{AD_RETURN_TO_THE_SITE}</a></div>
			<!-- BEGIN user_block -->
			<div><a href="{user_block.CHANGE_PASSWORD_LINK}">{AD_CHANGE_PASSWORD}</a></div>
			<div><a href="{SITE_URL}/admin/logout.php">{AD_LOG_OUT}</a></div>
			<!-- END user_block -->
		</div>
		<!--<div class="logo"><img src="{TEMPLATE_PATH}/images/logo.gif" alt="pcgCMS" /></div>-->
		<div class="title">pcgCMS <span class="version">версия {ENGINE_VERSION}</span></div>
	</div>

	<div class="page">

		<div class="sidebar">
			<!-- BEGIN admin_menu -->
			<!-- BEGIN block -->
			<div class="menu_block">
				<!-- BEGIN link -->
				<h3><a href="{admin_menu.block.LINK}">{admin_menu.block.TITLE}</a></h3>
				<!-- END link -->
				<!-- BEGIN nolink -->
				<h3>{admin_menu.block.TITLE}</h3>
				<!-- END nolink -->
				<div class="items">
				<!-- BEGIN item -->
				<div><a href="{admin_menu.block.item.LINK}">{admin_menu.block.item.TITLE}</a></div>
				<!-- END item -->
				</div>
			</div>
			<!-- END block -->
			<!-- END admin_menu -->
		</div>

		<div class="content">