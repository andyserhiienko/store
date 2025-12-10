@extends('admin.layouts.events.consult.index')

<div class="css-admin-main-container">

		<div class="css-admin-main-title-block">@lang('titles.consultations')</div>

		<div class="css-admin-consultations-list-container css-admin-common-info-part-desktop css-admin-content-common-clearfix">
			<div class="css-admin-consultations-list-container-inner  css-admin-content-common-clearfix">
				<div class="css-admin-consultations-list-container-part-data css-main-box-sizing"><b>@lang('consult.name')</b></div>

				<div class="css-admin-consultations-list-container-part-data css-main-box-sizing"><b>@lang('consult.contacts')</b></div>

				<div class="css-admin-consultations-list-container-part-data css-main-box-sizing"><b>@lang('consult.comments')</b></div>

				<div class="css-admin-consultations-list-container-part-data css-main-box-sizing"><b>@lang('consult.data')</b></div>
			</div>
		</div>
		
		<div class="css-admin-consultations-list-container css-admin-consultations-list-splitter-line css-admin-content-common-clearfix">
			<div class="css-admin-consultations-list-container-part-preview">5</div>

			<div class="css-admin-consultations-list-container-inner css-admin-common-info-part-desktop css-admin-content-common-clearfix">
				<div class="css-admin-consultations-list-container-part-data css-main-box-sizing">Джон Коннор</div>

				<div class="css-admin-consultations-list-container-part-data css-main-box-sizing">+7 (987) 654 32 10</div>

				<div class="css-admin-consultations-list-container-part-data css-main-container-table css-admin-consultations-list-container-part-comment css-main-box-sizing">
					<div class="css-main-container-td css-admin-consultations-list-container-part-comment-inner">Разница между ними даёт положение блока внутри контейнера. Добавляем + $outer.scrollTop(), чтобы учесть текущую прокрутку. Затем анимируем scrollTop контейнера к вычисленному значению.</div>
				</div>

				<div class="css-admin-consultations-list-container-part-data css-main-box-sizing">30 Мар 07:39</div>
			</div>

			<div class="css-admin-consultations-list-container-inner css-admin-common-info-part-mobile css-main-box-sizing">
 				<!--Для Mobile-->
 				<div class="css-admin-content-common-notes-mark-vertical css-admin-content-common-notes-persona css-main-box-sizing css-main-display-block">Джон Коннор</div>
				<div class="css-admin-content-common-notes-mark-vertical css-admin-content-common-notes-phone css-main-box-sizing css-main-display-block">+7 (987) 654 32 10</div>
				<div class="css-admin-content-common-notes-mark-vertical css-admin-content-common-notes-email css-main-box-sizing css-main-display-block">cerccercerer@edwdwemdwe.dwe</div>
				<div class="css-admin-content-common-notes-mark-vertical css-admin-content-common-notes-date css-main-box-sizing css-main-display-block">30 Мар 07:39</div>
				<!--Для Mobile-->
			</div>
	

			<div class="css-admin-consultations-list-container-part-select  css-admin-content-common-clearfix">
				<div class="css-admin-content-common-marker-block css-admin-content-common-marker-block-center css-main-float-right" data-input="1504024297" title="@lang('consult.check')">
					<input class="css-admin-content-common-marker-block-input-check" type="checkbox" value="1504024297">
				</div>

				<div class="css-admin-content-common-marker-block css-admin-content-common-marker-block-center css-main-float-right css-admin-content-common-marker-block-complete" data-new="1504024297" title="@lang('consult.notice_recomendation')">
				</div>
			</div>

		</div>

		<div class="css-admin-consultations-list-splitter-line css-main-margin-top-10 css-main-align-center css-admin-common-info-part-mobile">Разница между ними даёт положение блока внутри контейнера. Добавляем + $outer.scrollTop(), чтобы учесть текущую прокрутку. Затем анимируем scrollTop контейнера к вычисленному значению.</div>
</div>
