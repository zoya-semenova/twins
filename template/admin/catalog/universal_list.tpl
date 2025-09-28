<style>
	.date {
		color: #555;
		display: block;
		font-size: 10px;
	}
	.button-list .items {
		float: right;
		width: auto;
		display: flex;
		justify-content: flex-end;
		align-items: center;
	}
	.button-list .items > a {
		width: auto !important;
		flex: 1;
	}
	.button-list .items .ico-link span {
		float: right;
	}
	.valign-wrapper{
		display: -ms-flexbox;
		display: -webkit-flex;
		display: flex;
		-webkit-flex-direction: row;
		-ms-flex-direction: row;
		flex-direction: row;
		-webkit-flex-wrap: nowrap;
		-ms-flex-wrap: nowrap;
		flex-wrap: nowrap;
		-webkit-justify-content: space-between;
		-ms-flex-pack: justify;
		justify-content: space-between;
		-webkit-align-content: stretch;
		-ms-flex-line-pack: stretch;
		align-content: stretch;
		-webkit-align-items: center;
		-ms-flex-align: center;
		align-items: center;
		overflow: hidden;
	}
	.vdate{
		font-size: 10px;
		color: grey;
	}
	.paging{
		clear: both;
	}
	.help-select-block{
			cursor: help;
			display: none;
	}
	ul li:nth-child(-n+3) .help-select-block{
		display: initial;
	}
	.collection.col{
		padding: 0;
	}
	.collection .collection-item{
		padding: 10px 0px;
	}
	.bread-crumbs{
		padding-top: 2rem
	}
	.bread-crumbs A{
		border-bottom: 1px solid;
	}
</style>

<!-- BEGIN list -->
<div class="row bread-crumbs">
<!-- BEGIN breadCrumbsLink -->
	<a href="{list.breadCrumbsLink.LINK}">{list.breadCrumbsLink.TITLE}</a> /
<!-- END breadCrumbsLink -->
<!-- BEGIN breadCrumbs -->
	<span>{list.breadCrumbs.TITLE}</span>
<!-- END breadCrumbs -->
</div>
<h1>{list.TITLE}</h1>
<div class="panel50 row">
	<ul class="users_list collection col s10">
		<!-- BEGIN item -->
		<li class="item collection-item valign-wrapper">
				<input class='order' type='hidden' name='order[{list.item.ID}]' value='{list.item.ORDER}' />
				<input class='order' type='hidden' name='{REORDER}' value='ok' />

				<!-- BEGIN sub_title -->
				<div class="col s2">
					<span class="valign title"><b>{list.item.sub_title.TITLE}</b></span>
				</div>
				<!-- END sub_title -->
				<!-- BEGIN show -->
				 <div class="col s1">
					<i class="material-icons right tooltipped green-text lighten-4 help-select-block" data-tooltip="{list.item.show.TOOLTIP}" >done</i>
				</div>
				<!-- END show -->
				<!-- BEGIN no_show -->
				 <div class="col s1">
					<i class="material-icons right tooltipped red-text lighten-4 help-select-block" data-tooltip="{list.item.no_show.TOOLTIP}" >do_not_disturb</i>
				</div>
				<!-- END no_show -->
				<!-- BEGIN in_slide -->
				 <div class="col s1">
					<i class="material-icons right tooltipped blue-text lighten-4 help-select-block" data-tooltip="Данный сотрудник будет выводится в слайдер" >info</i>
				</div>
				<!-- END in_slide -->
				<div class="col s6 valign-wrapper">
					<span class="valign title">{list.item.NUM}{list.item.TITLE}</span>
				</div>
				<div class="col s5 button-list">
					<div class="items">
            <!-- BEGIN bank -->
            <a href="{list.item.bank.LINK}" class="col s4 ico-link tooltipped valign" data-position="right"
              data-delay="50" data-tooltip="{BANK_TOOLTIP}" style="padding-top: 6px;">
              <i class="material-icons red-text text-darken-4">attach_money</i>
            </a>
            <!-- END bank -->
            <!-- BEGIN info_block -->
						<a href="{list.item.info_block.LINK}" class="col s4 ico-link tooltipped valign" data-position="right"
              data-delay="50" data-tooltip="{INFO_TOOLTIP}" style="padding-top: 6px;">
              <i class="material-icons red-text text-darken-4">chrome_reader_mode</i>
            </a>
            <!-- END info_block -->
            <!-- BEGIN banner -->
						<a href="{list.item.banner.LINK}" class="col s4 ico-link tooltipped valign" data-position="right"
              data-delay="50" data-tooltip="{BANNER_TOOLTIP}" style="padding-top: 6px;">
              <i class="material-icons red-text text-darken-4">assistant</i>
            </a>
            <!-- END banner -->
						<!-- BEGIN infrastructure -->
						<a href="{list.item.infrastructure.LINK}" class="col s4 ico-link tooltipped valign" data-position="right"
						   data-delay="50" data-tooltip="{INFRA_TOOLTIP}" style="padding-top: 6px;">
							<i class="material-icons red-text text-darken-4">map</i>
						</a>
						<!-- END infrastructure -->
						<!-- BEGIN docs -->
						<a href="{list.item.docs.LINK}" class="col s4 ico-link tooltipped valign" data-position="right"
						   data-delay="50" data-tooltip="{DOCS_TOOLTIP}" style="padding-top: 6px;">
							<i class="material-icons red-text text-darken-4">book</i>
						</a>
						<!-- END docs -->
						<!-- BEGIN progress -->
						<a href="{list.item.progress.LINK}" class="col s4 ico-link tooltipped valign" data-position="right"
							data-delay="50" data-tooltip="{PROGRESS_TOOLTIP}" style="padding-top: 6px;">
							<i class="material-icons red-text text-darken-4">monochrome_photos</i>
						</a>
						<!-- END progress -->
            <!-- BEGIN video -->
						<a href="{list.item.video.LINK}" class="col s4 ico-link tooltipped valign" data-position="right"
              data-delay="50" data-tooltip="{VIDEO_TOOLTIP}" style="padding-top: 6px;">
              <i class="material-icons red-text text-darken-4">monochrome_photos</i>
            </a>
            <!-- END video -->
						<!-- BEGIN child -->
						<a href="{list.item.child.LINK}" class="col s4 ico-link tooltipped valign" data-position="right"
							data-delay="50" data-tooltip="{CHILD_TOOLTIP}">
							<span class="ico-folder"></span>
						</a>
						<!-- END child -->

						<!-- BEGIN edit -->
						<a href="{list.item.edit.LINK}" class="col s4 ico-link tooltipped valign" data-position="right"
							data-delay="50" data-tooltip="Редактировать">
							<span class="ico-edit"></span>
						</a>
						<!-- END edit -->
						<!-- BEGIN delete -->
						<a href="{list.item.delete.LINK}" class="col s4 ico-link tooltipped valign j-del" title="Удалить" data-position="right" data-delay="50" data-tooltip="Удалить">
							<span class="user-delete"></span>
						</a>
						<!-- END delete -->
					</div>

				</div>
		</li>
		<!-- END item -->

	</ul>
	<!-- END list -->

	<!-- BEGIN instruct -->
	<!-- BEGIN admin_instruct -->
	<div class="field col s12">
		<label for="instruct2">
			<h5>Инструкция:</h5>
		</label>
		<textarea id="instruct2"
					class="textarea"
					data-delay="50" data-position="right"
					name="instruct_bottom"
			>{instruct.admin_instruct.TEXT_BOTTOM}</textarea>
	</div>
	<!-- END admin_instruct -->

	<!-- BEGIN no_admin_instruct -->
	<div>
		<!-- BEGIN bottom_title -->
		<h2>Инструкция</h2>
		<!-- END Bottom_title -->
		{instruct.no_admin_instruct.TEXT_BOTTOM}
	</div>
	<!-- END no_admin_instruct -->
	<!-- END instruct -->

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
</div>

<div class="panel50">
	<!-- BEGIN add -->
	<div class="add_item">
            <a class="btn white garken-1 waves-effect waves-light light_btn_color"  href="{list.add.LINK}"><i class="left">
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
<!-- END list -->

<!-- BEGIN instruct -->
	<!-- BEGIN admin_instruct -->
	<div class="field col s12">
		<label for="instruct1">
			<h5>Инструкция:</h5>
		</label>
		<textarea id="instruct1"
					class="textarea"
					data-delay="50" data-position="right"
					name="instruct_top"
			>{instruct.admin_instruct.TEXT_TOP}</textarea>
	</div>
	<div class="instruct-button-submit">
		<button class="btn waves-effect waves-light j-instruct-success">Сохранить инструкцию</button>
	</div>
	<style>
		.instruct-button-submit{
			position: fixed;
			bottom: 20px;
			right: 20px;
		}
	</style>

	<!-- END admin_instruct -->

	<!-- BEGIN no_admin_instruct -->
	<div>
		<!-- BEGIN top_title -->
		<h2>Инструкция</h2>
		<!-- END top_title -->
		{instruct.no_admin_instruct.TEXT_TOP}
	</div>

	<!-- END no_admin_instruct -->
<!-- END instruct -->
<!-- BEGIN list -->
</div>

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

</script>
<!-- END list -->
