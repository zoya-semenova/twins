<!-- BEGIN list -->
<style>
.input-field {
    margin-right: 10px;
	width: 40%;
}
.input-field.request {
	width: 50%;
}
.add{
	float: left;
	margin-left: 40px;
}
.bread-crumbs{
	padding-top: 2rem
}
.bread-crumbs A{
	border-bottom: 1px solid;
}
</style>
<h1>{list.TITLE}</h1>
<div class="panel100 row">
	<ul class="users_list collection col s8">
		<!-- BEGIN item -->
		<li class="item collection-item valign-wrapper">
			<input class='order' type='hidden' name='order[{list.item.ID}]' value='{list.item.ORDER}' />
			<input class='order' type='hidden' name='{REORDER}' value='ok' />
			<input id="id" type="hidden" name="id" value="{list.item.ID}">
			<div class="input-field request">
				<input id="request{list.item.ID}" type="text" name="request" value="{list.item.REQUEST}">
				<label class="" for="request{list.item.ID}">URL запроса:</label>
			</div>
			<div class="input-field">
				<input id="redirect{list.item.ID}" type="text" name="redirect" value="{list.item.REDIRECT}">
				<label class="" for="redirect{list.item.ID}">URL редиректа:</label>
			</div>
			<a href=""  class="ico-link tooltipped valign save-btn" data-position="right" data-delay="50"
				data-tooltip="Сохранить">
				<i class="material-icons">check</i>

			</a>
			<!-- BEGIN edit -->
			<a href="{list.item.edit.LINK}" class="ico-link tooltipped valign" data-position="right" data-delay="50"
				data-tooltip="{EDIT_TOOLTIP}">
				<span class="ico-edit">

				</span>
			</a>
			<!-- END edit -->
			<!-- BEGIN delete -->
			<a href="{list.item.delete.LINK}" class="ico-link tooltipped valign j-del" title="Редактировать профиль"
				data-position="right" data-delay="50" data-tooltip="{EDIT_TOOLTIP}">
				<span class="user-delete">

				</span>
			</a>
			<!-- END delete -->
		</li>
		<!-- END item -->
	</ul>
	<!-- END list -->
	<!-- BEGIN list -->
	<div class="add">
		<!-- BEGIN add -->
		<div class="add_item">
			<a class="btn white garken-1 waves-effect waves-light light_btn_color" href="{list.add.LINK}"><i class="left">
					<object type="image/svg+xml" data="{TEMPLATE_PATH}/images/icons/user_plus.svg" width="30" height="30">
						Your browser does not support SVG
					</object>
	
				</i>{ADD_TITLE}</a>
		</div>
		<!-- END add -->
		<!-- BEGIN import -->
		<div class="add_item">
			<a class="btn white garken-1 waves-effect waves-light light_btn_color" href="{list.import.LINK}"><i class="left">
					<object type="image/svg+xml" data="{TEMPLATE_PATH}/images/icons/user_plus.svg" width="30" height="30">
						Your browser does not support SVG
					</object>

				</i>{IMPORT_TITLE}</a>
		</div>
		<!-- END import_excel -->
	
		<div class="note">
			<p>
				{ADD_DESC}
			</p>
		</div>
	</div>
</div>
<button class="btn waves-effect waves-light" type="submit" name="sbmt" id="save-all-btn">Сохранить все
	<i class="material-icons right">send</i>
</button>
	<br>
	<br>


<div class="clear"></div>
<script type="text/javascript">
	var saveOrder = function () {
		var str = '';
		$('.users_list LI INPUT.order').each(function (index, el) {
			str += $(el).attr('name') + '=' + $(el).val() + '&';
		});
		$.ajax({cache: false,
		data: str,
		type: 'POST',
		url: '{SITE_URL}/admin/module.php/?load={MODULE_NAME}&action=reorder_list'});
	}

	var recalcOrders = function (list) {
		$(list).children('LI').each(function (index, el) {
			$(el).find('INPUT.order').val(index + 1);
			var parent = $(el).closest('UL').closest('.item').find('INPUT.id').val();
			$(el).find('INPUT.parent').val(parent);
		});

		saveOrder();
	}

    var saveRedirect = function (fd) {
        $.ajax({
				cache: false,
				processData: false, // important
				contentType: false,
				data: fd,
				type: 'POST',
				url: '{SITE_URL}/admin/module.php/?load=redirect&action=ajax_edit'
			});
    }

	$(function () {

		$('.users_list').sortable({
			connectWith: '.users_list',
			placeholder: 'users_list_placeholder',
			helper: 'clone',
			opacity: 0.5,
			distance: 3,
			tolerance: 'pointer',
			update: function () {
				recalcOrders(this);
			},
			change: function () {
				recalcOrders(this);
			},
			out: function () {
				recalcOrders(this);
			}
		})

	});


	$(document).ready(function () {

		$('.j-del').click(function (e) {
			if (!confirm('Вы уверены, что хотите удалить ' + $(this).parent().find('span.title').text() + '?')) {
				e.preventDefault();
			}
		});
	});

    $(function () {

        $('.save-btn').click(function(e){
			e.preventDefault();
			id = $(this).parent().find('input[name="id"]').val();
			request = $(this).parent().find('input[name="request"]').val();
			redirect = $(this).parent().find('input[name="redirect"]').val();
			fd = new FormData();
			fd.append('id',id);
			fd.append('request',request);
			fd.append('redirect',redirect);
			saveRedirect(fd);
			alert('Сохранено');
		});
		$('#save-all-btn').click(function(e){
			$.each($('li.item'),function(){
				id = $(this).find('input[name="id"]').val();
				request = $(this).find('input[name="request"]').val();
				redirect = $(this).find('input[name="redirect"]').val();
				fd = new FormData();
				fd.append('id',id);
				fd.append('request',request);
				fd.append('redirect',redirect);
				saveRedirect(fd);
			});
			alert('Сохранено');
		});
    });
</script>
<!-- END list -->