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
	.add_item{
		margin-bottom: 20px;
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
				<div class="col s6 valign-wrapper">
					<span class="valign title">{list.item.NUM}{list.item.TITLE}</span>
				</div>
				<div class="col s5 button-list">
					<div class="items">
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
	<!-- BEGIN add_news -->
	<div class="add_item">
            <a class="btn white garken-1 waves-effect waves-light light_btn_color"  href="{list.add_news.LINK}"><i class="left">
                <object type="image/svg+xml" data="{TEMPLATE_PATH}/images/icons/user_plus.svg" width="30" height="30">
                   Your browser does not support SVG
                </object>
              
                </i>{ADD_NEWS_TITLE}</a>
	</div>
	<!-- END add_news -->
	<!-- BEGIN add_action -->
	<div class="add_item">
            <a class="btn white garken-1 waves-effect waves-light light_btn_color"  href="{list.add_action.LINK}"><i class="left">
                <object type="image/svg+xml" data="{TEMPLATE_PATH}/images/icons/user_plus.svg" width="30" height="30">
                   Your browser does not support SVG
                </object>
              
                </i>{ADD_ACTION_TITLE}</a>
	</div>
	<!-- END add_action -->

	<div class="note">
		<p>
			{ADD_DESC}
		</p>
	</div>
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