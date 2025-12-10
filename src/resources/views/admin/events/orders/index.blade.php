@extends('admin.layouts.events.orders.index')

<div class="css-admin-main-container">

		<div class="css-admin-main-title-block">@lang('orders.title') <span class="css-admin-orders-title-notaton">@lang('orders.click_for_show')</span></div>

		<div class="css-admin-orders-list-container css-admin-common-info-part-desktop css-admin-content-common-clearfix">
			<div class="css-admin-orders-list-container-inner  css-admin-content-common-clearfix">
				<div class="css-admin-orders-list-container-part-data css-main-box-sizing"><b>@lang('orders.name')</b></div>

				<div class="css-admin-orders-list-container-part-data css-main-box-sizing"><b>@lang('orders.contacts')</b></div>

				<div class="css-admin-orders-list-container-part-data css-main-box-sizing"><b>@lang('orders.cost')</b></div>

				<div class="css-admin-orders-list-container-part-data css-main-box-sizing"><b>@lang('orders.data')</b></div>
			</div>
		</div>

		<div class="css-admin-orders-list-container-bar">
			<div class="css-admin-orders-list-container css-admin-orders-list-splitter-line css-admin-content-common-clearfix">
				<div class="css-admin-orders-list-container-part-preview">5</div>

				<div class="css-admin-orders-list-container-inner css-admin-common-info-part-desktop css-admin-content-common-clearfix">
					<div class="css-admin-orders-list-container-part-data css-main-box-sizing">Джон Коннор</div>

					<div class="css-admin-orders-list-container-part-data css-main-box-sizing">+7 (987) 654 32 10</div>

					<div class="css-admin-orders-list-container-part-data css-main-container-table css-admin-orders-list-container-part-comment css-main-box-sizing">
						<div class="css-main-container-td css-admin-orders-list-container-part-comment-inner">6666 руб.</div>
					</div>

					<div class="css-admin-orders-list-container-part-data css-main-box-sizing">30 Мар 07:39</div>
				</div>

				<div class="css-admin-orders-list-container-inner css-admin-common-info-part-mobile css-main-box-sizing">
	 				<!--Для Mobile-->
	 				<div class="css-admin-content-common-notes-mark-vertical css-admin-content-common-notes-persona css-main-box-sizing css-main-display-block">Джон Коннор</div>
					<div class="css-admin-content-common-notes-mark-vertical css-admin-content-common-notes-phone css-main-box-sizing css-main-display-block">+7 (987) 654 32 10</div>
					<div class="css-admin-content-common-notes-mark-vertical css-admin-content-common-notes-price css-main-box-sizing css-main-display-block">6666 руб.</div>
					<div class="css-admin-content-common-notes-mark-vertical css-admin-content-common-notes-date css-main-box-sizing css-main-display-block">30 Мар 07:39</div>
					<!--Для Mobile-->
				</div>
		

				<div class="css-admin-orders-list-container-part-select  css-admin-content-common-clearfix">
					<div class="css-admin-content-common-marker-block css-admin-content-common-marker-block-center css-main-float-right" data-input="1504024297" title="@lang('orders.check')">
						<input class="css-admin-content-common-marker-block-input-check" type="checkbox" value="1504024297">
					</div>

					<div class="css-admin-content-common-marker-block css-admin-content-common-marker-block-center css-main-float-right css-admin-content-common-marker-block-complete" data-new="1504024297" title="@lang('orders.notice_recomendation')">
					</div>
				</div>

			</div>
 		</div>
</div>
