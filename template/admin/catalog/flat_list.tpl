<!-- BEGIN list -->
<style>
.input-field {
    margin-right: 10px;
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
<div class="row bread-crumbs">
<!-- BEGIN breadCrumbsLink -->
	<a href="{list.breadCrumbsLink.LINK}">{list.breadCrumbsLink.TITLE}</a> /
<!-- END breadCrumbsLink -->
<!-- BEGIN breadCrumbs -->
	<span>{list.breadCrumbs.TITLE}</span>
<!-- END breadCrumbs -->
</div>
<h1>{list.TITLE}</h1>
<div class="panel100 row">
	<ul class="users_list collection col s8">
		<!-- BEGIN item -->
		<li class="item collection-item valign-wrapper">
        <input class='order' type='hidden' name='order[{list.item.ID}]' value='{list.item.ORDER}' />
        <input class='order' type='hidden' name='{REORDER}' value='ok' />
				<input id="id" type="hidden" name="id" value="{list.item.ID}">
			<div class="input-field">
				<input id="num{list.item.ID}" type="text" name="num" value="{list.item.NUM}">
				<label class="" for="num{list.item.ID}">Номер:</label>
			</div>
			<div class="input-field">
				<input id="area{list.item.ID}" type="text" name="area" value="{list.item.AREA}">
				<label class="" for="area{list.item.ID}">Площадь:</label>
			</div>
			<div class="input-field">
				<input id="price{list.item.ID}" type="text" name="price" value="{list.item.PRICE}">
				<label class="" for="price{list.item.ID}">Цена:</label>
			</div>
			<div class="input-field">
				<input id="price{list.item.ID}" type="text" name="room" value="{list.item.ROOM}">
				<label class="" for="price{list.item.ID}">Комнат:</label>
			</div>
			<!-- BEGIN status -->
			<div class="col s1">
				<label>
					<h6>Статус</h6>
				</label>
			</div>
			<select name="status" id="status{list.item.ID}" class="col s4">
				<!-- BEGIN option -->
				<!-- BEGIN selected -->
				<option value="{list.item.status.option.VALUE}" selected>{list.item.status.option.TITLE}</option>
				<!-- END selected -->
				<!-- BEGIN unselected -->
				<option value="{list.item.status.option.VALUE}">{list.item.status.option.TITLE}</option>
				<!-- END unselected -->
				<!-- END option -->
			</select>
			<!-- END status -->
			<!-- BEGIN type -->
			<div class="col s1">
				<label>
					<h6>Тип</h6>
				</label>
			</div>
			<select name="type" id="type{list.item.ID}" class="col s4">
				<option value="0" disabled selected>Не выбрано</option>
				<!-- BEGIN option -->
				<!-- BEGIN selected -->
				<option value="{list.item.type.option.VALUE}" selected>{list.item.type.option.TITLE}</option>
				<!-- END selected -->
				<!-- BEGIN unselected -->
				<option value="{list.item.type.option.VALUE}">{list.item.type.option.TITLE}</option>
				<!-- END unselected -->
				<!-- END option -->
			</select>
			<!-- END type -->
			<!-- BEGIN view -->
			<div class="col s1">
				<label>
					<h6>Вид</h6>
				</label>
			</div>
			<select name="view" id="view{list.item.ID}" class="col s2">
				<option value="0" disabled selected>Не выбрано</option>
				<!-- BEGIN option -->
				<!-- BEGIN selected -->
				<option value="{list.item.view.option.VALUE}" selected>{list.item.view.option.TITLE}</option>
				<!-- END selected -->
				<!-- BEGIN unselected -->
				<option value="{list.item.view.option.VALUE}">{list.item.view.option.TITLE}</option>
				<!-- END unselected -->
				<!-- END option -->
			</select>
			<!-- END view -->
			<a href=""  class="ico-link tooltipped valign save-btn" data-position="right" data-delay="50"
				data-tooltip="Сохранить">
				<i class="material-icons">check</i>

			</a>
			<!-- BEGIN child -->
			<a href="{list.item.child.LINK}" class="ico-link tooltipped valign" data-position="right" data-delay="50"
				data-tooltip="{CHILD_TOOLTIP}">
				<span class="ico-folder"></span>
			</a>
			<!-- END child -->
			<!-- BEGIN edit -->
			<a href="{list.item.edit.LINK}" class="ico-link tooltipped valign" data-position="right" data-delay="50"
				data-tooltip="{EDIT_TOOLTIP}">
				<span class="ico-edit">

				</span>
			</a>
			<!-- END edit -->
			<!-- BEGIN delete -->
			<a href="{list.item.delete.LINK}" class="ico-link tooltipped valign" title="Редактировать профиль"
				data-position="right" data-delay="50" data-tooltip="{EDIT_TOOLTIP}">
				<span class="user-delete">

				</span>
			</a>
			<!-- END delete -->
		</li>
		<!-- END item -->
	</ul>
	<!-- END list -->
	<!-- BEGIN paging -->
	<div class="paging">
		<div class="controls">
			<!-- BEGIN prev -->
			<a href="{paging.prev.LINK}" class="prev">Предыдущая</a>
			<!-- END prev -->
			<!-- BEGIN prev_inactive -->
			<span class="prev">Предыдущая</span>
			<!-- END prev_inactive -->
			<!-- BEGIN next -->
			<a href="{paging.next.LINK}" class="next">Следующая</a>
			<!-- END next -->
			<!-- BEGIN next_inactive -->
			<span class="next">Следующая</span>
			<!-- END next_inactive -->
		</div>
		<!-- BEGIN page -->
		<!-- BEGIN inactive -->
		<a href="{paging.page.LINK}">{paging.page.NUM}</a>
		<!-- END inactive -->
		<!-- BEGIN active -->
		<span>{paging.page.NUM}</span>
		<!-- END active -->
		<!-- END page -->
	</div>
	<!-- END paging -->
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

		<div class="note">
			<p>
				{ADD_DESC}
			</p>
		</div>
<!--  		<div class="add_item">
			<a class="btn white garken-1 waves-effect waves-light light_btn_color" href="{list.ADD_FLAT}"><i class="left">
					<object type="image/svg+xml" data="{TEMPLATE_PATH}/images/icons/user_plus.svg" width="30" height="30">
						Your browser does not support SVG
					</object>

				</i>Копировать этаж</a>
		</div>

		<div class="note">
			<p>
				Кнопка копирует выбранный этаж.
			</p>
		</div> -->
    <!-- BEGIN chess -->
		<div class="add_item">
			<a class="btn white garken-1 waves-effect waves-light light_btn_color" href="{list.chess.LINK}"><i class="left">
					<object type="image/svg+xml" data="{TEMPLATE_PATH}/images/icons/user_plus.svg" width="30" height="30">
						Your browser does not support SVG
					</object>

				</i>Добавить пустые квартиры</a>
		</div>

		<div class="note">
			<p>
				Кнопка добавления пустот в шахматку.
			</p>
		</div>
		<!-- END chess -->
	</div>
</div>
<button class="btn waves-effect waves-light" type="submit" name="sbmt" id="save-all-btn">Сохранить все
	<i class="material-icons right">send</i>
</button>
	<br>
	<br>


<div class="clear"></div>
<script type="text/javascript">
    var saveFlat = function (fd) {
        $.ajax({
				cache: false,
				processData: false, // important
				contentType: false,
				data: fd,
				type: 'POST',
				url: '{SITE_URL}/admin/module.php/?load=catalog&action=ajax_flat_edit'
			});
    }
    $(function () {

        $('.save-btn').click(function(e){
			e.preventDefault();
			id = $(this).parent().find('input[name="id"]').val();
			num = $(this).parent().find('input[name="num"]').val();
			area = $(this).parent().find('input[name="area"]').val();
			price = $(this).parent().find('input[name="price"]').val();
			room = $(this).parent().find('input[name="room"]').val();
			status = $(this).parent().find('select[name="status"]').val();
			type = $(this).parent().find('select[name="type"]').val();
			view = $(this).parent().find('select[name="view"]').val();
			fd = new FormData();
			fd.append('id',id);
			fd.append('cat_flat__num',num);
			fd.append('area',area);
			fd.append('price',price);
			fd.append('room',room);
			fd.append('status',status);
			fd.append('type',type);
			fd.append('view',view);
			saveFlat(fd);
			alert('Сохранено');
		});
		$('#save-all-btn').click(function(e){
			$.each($('li.item'),function(){
				id = $(this).find('input[name="id"]').val();
				num = $(this).find('input[name="num"]').val();
				area = $(this).find('input[name="area"]').val();
				price = $(this).find('input[name="price"]').val();
				room = $(this).find('input[name="room"]').val();
				status = $(this).find('select[name="status"]').val();
				type = $(this).find('select[name="type"]').val();
				view = $(this).find('select[name="view"]').val();
				fd = new FormData();
				fd.append('id',id);
				fd.append('cat_flat__num',num);
				fd.append('area',area);
				fd.append('price',price);
				fd.append('status',status);
				fd.append('room',room);
				fd.append('type',type);
				fd.append('view',view);
				saveFlat(fd);
			});
			alert('Сохранено');

		});

    });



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


</script>
<!-- END list -->
