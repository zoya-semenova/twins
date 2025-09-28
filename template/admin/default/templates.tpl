<!-- BEGIN form -->
<h1>{AD_EDITING_TEMPLATES}</h1>

<form action="{form.ACTION}" method="post" enctype="multipart/form-data">
	<div class="panel50">
		<div class="source_editor">
			<div class="loader" id="editor_loader"></div>
			<div id="openfile_first" class="editor_notification">{AD_EDITING_TEMPLATES_NOTE}</div>
			<div id="editor_block" class="editor_container">
				<div name="editor" id="editor"></div>
			</div>
		</div>

		<input type="hidden" name="template" id="template" value="" />
		<input type="submit" name="s" id="save_tpl" value="{AD_BUTTON_SAVE}" onclick="return templateSave();" />

		<span id="fileoperation_loader"></span>
		<span id="fileoperation_result_container"><span id="fileoperation_result"></span></span>
	</div><!--
	--><div class="panel50">
		<div class="files_list">
			<ul>
				<!-- BEGIN item -->
				<!-- BEGIN file -->
				<li class="file"><a href="#" onclick="return loadFileToEdit('{form.item.FILENAME_JS}', this);"><span class="ico ico-folder"></span>{form.item.TITLE}</a></li>
				<!-- END file -->
				<!-- BEGIN folder -->
				<li class="folder"><a href="#" onclick="return openFolder('{form.item.FILENAME_JS}', this);"><span class="ico ico-folder-open"></span>{form.item.TITLE}</a></li>
				<!-- END folder -->
				<!-- END item -->
			</ul>
		</div>
	</div>
</form>
<script type="text/javascript" src="{TEMPLATE_PATH}/js/spin.min.js"></script>
<script type="text/javascript" src="{TEMPLATE_PATH}/js/ace-min-noconflict/ace.js"></script>
<script type="text/javascript">
			var savefileSpinner = null;
			var openfileSpinner = null;

			var savefileSpinOpts = {
				lines: 11, // The number of lines to draw
				length: 5, // The length of each line
				width: 3, // The line thickness
				radius: 5, // The radius of the inner circle
				corners: 1, // Corner roundness (0..1)
				rotate: 0, // The rotation offset
				direction: 1, // 1: clockwise, -1: counterclockwise
				color: '#000', // #rgb or #rrggbb or array of colors
				speed: 1, // Rounds per second
				trail: 50, // Afterglow percentage
				shadow: false, // Whether to render a shadow
				hwaccel: true, // Whether to use hardware acceleration
				className: 'spinner', // The CSS class to assign to the spinner
				zIndex: 2e9, // The z-index (defaults to 2000000000)
				top: 'auto', // Top position relative to parent in px
				left: 'auto' // Left position relative to parent in px
			};
			var fileSpinOpts = {
				lines: 9, // The number of lines to draw
				length: 2, // The length of each line
				width: 2, // The line thickness
				radius: 2, // The radius of the inner circle
				corners: 1, // Corner roundness (0..1)
				rotate: 0, // The rotation offset
				direction: 1, // 1: clockwise, -1: counterclockwise
				color: '#000', // #rgb or #rrggbb or array of colors
				speed: 1, // Rounds per second
				trail: 50, // Afterglow percentage
				shadow: false, // Whether to render a shadow
				hwaccel: true, // Whether to use hardware acceleration
				className: 'spinner', // The CSS class to assign to the spinner
				zIndex: 2e9, // The z-index (defaults to 2000000000)
				top: 'auto', // Top position relative to parent in px
				left: 'auto' // Left position relative to parent in px
			};
			var openfileSpinnerTarget = document.getElementById('editor_loader');
			var savefileSpinnerTarget = document.getElementById('fileoperation_loader');
			savefileSpinner = new Spinner(savefileSpinOpts).spin(savefileSpinnerTarget).stop();
			openfileSpinner = new Spinner(savefileSpinOpts).spin(openfileSpinnerTarget).stop();

			var editor = new ace.edit('editor');
			editor.setAutoScrollEditorIntoView();
			editor.setOption("minLines", 2);
			editor.setOption('maxLines', 100);
			//editor.getSession().on('change', heightUpdateFunction);
			//editor.setTheme("ace/theme/monokai");
			//editor.getSession().setMode("ace/mode/javascript");

			var loadFileToEdit = function(filename, link) {
				$('.files_list .loader').remove();
				var link_parent = $(link).parent();
				link_parent.append('<span class="loader"></span>');
				var spinContainer = link_parent.find('.loader')[0];
				fileSpinner = new Spinner(fileSpinOpts).spin(spinContainer);
				$('#openfile_first').hide();
				$('#editor_block').hide();
				$('#editor_loader').show();
				openfileSpinner.spin(openfileSpinnerTarget);

				$.ajax({
					cache: false,
					dataType: 'text',
					type: 'get',
					url: '{SITE_URL}/admin/template_load.php',
					data: {'template': filename},
					error: function() {
						link_parent.addClass('error');
						$('.files_list LI').removeClass('active');
						$('#save_tpl').hide();
					},
					complete: function() {
						link_parent.children('.loader').remove();
						openfileSpinner.stop();
						$('#editor_loader').hide();
					},
					success: function(text) {
						var ext = (filename.substr(filename.length - 3)).toLowerCase();
						if (ext == 'css')
						{
							editor.getSession().setMode("ace/mode/css");
							//editor.setParser('CSSParser');
						}
						else if (ext == 'js')
						{
							editor.getSession().setMode('ace/mode/javascript')
						}
						else
						{
							editor.getSession().setMode('ace/mode/html');
						}
						/*else
						 {
						 editor.setParser('HTMLMixedParser');
						 }*/
						//editor.setCode(text);
						//$('editor').val(text);
						link_parent.removeClass('error');
						$('#template').val(filename);
						$('#openfile_first').hide();
						$('#editor_block').show();
						editor.setValue(text);
						editor.getSelection().moveCursorFileStart();
						//heightUpdateFunction();
						$('#save_tpl').show();
						$('.files_list LI').removeClass('active');
						link_parent.addClass('active');
					}
				});

				return false;
			};

			var openFolder = function(foldername, link)
			{
				var link_parent = $(link).parent();
				link_parent.append('<span class="loader"></span>');
				if (link_parent.children('UL').length == 0)
				{
					var spinContainer = link_parent.find('.loader')[0];
					fileSpinner = new Spinner(fileSpinOpts).spin(spinContainer);
					$.ajax({
						cache: false,
						dataType: 'text',
						type: 'get',
						url: '{SITE_URL}/admin/template_folder.php',
						data: {'folder': foldername},
						error: function() {
							link_parent.addClass('error');
						},
						complete: function() {
							link_parent.children('.loader').remove();
						},
						success: function(text) {
							link_parent.removeClass('error');
							link_parent.append('<ul style="display: none;">' + text + '</ul>');
							link_parent.children('UL').slideToggle();
							link_parent.toggleClass('opened');
						}
					});
				}
				else
				{
					link_parent.children('UL').slideToggle();
					link_parent.toggleClass('opened');
				}
				return false;
			}

			var hideFileOperationResult = function()
			{
				$('#fileoperation_result').fadeOut();
			}

			var templateSave = function()
			{
				savefileSpinner.spin(savefileSpinnerTarget);
				$('#fileoperation_result').fadeOut();

				var tpl = $('#template').val();
				var data = editor.getValue();

				$.ajax({
					cache: false,
					dataType: 'text',
					type: 'post',
					url: '{SITE_URL}/admin/template_save.php/',
					data: {'template': tpl, 'data': data},
					error: function() {
						$('#fileoperation_result').html('{AD_UNABLE_TEMPLATES}');
						$('#fileoperation_loader, #fileoperation_result').removeClass('success').addClass('error');
					},
					complete: function() {
						$('#fileoperation_result').fadeIn();
						savefileSpinner.stop();
						window.setTimeout(hideFileOperationResult, 3000);
					},
					success: function(text) {
						$('#fileoperation_result').html('{AD_SAVE_TEMPLATES}');
						$('#fileoperation_result, #fileoperation_loader').addClass('success').removeClass('error');
					}
				});

				return false;
			}
</script>
<!-- END form -->

<!-- BEGIN fileitem -->
<!-- BEGIN file -->
<li class="file"><a href="#" onclick="return loadFileToEdit('{fileitem.FILENAME_JS}', this);"><span class="ico"></span>{fileitem.TITLE}</a></li>
<!-- END file -->
<!-- BEGIN folder -->
<li class="folder"><a href="#" onclick="return openFolder('{fileitem.FOLDERNAME_JS}', this);"><span class="ico"></span>{fileitem.TITLE}</a></li>
<!-- END folder -->
<!-- END fileitem -->