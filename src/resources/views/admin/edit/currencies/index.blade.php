@extends('admin.layouts.edit.currencies.index')

<div class="css-admin-main-container">

	<div class="css-admin-main-title-block">@lang('info.currencies_chunk_0')</div>

		<div class="css-admin-exchange-container-table">
 			
 			<div class="css-admin-exchange-container-table-row">

				<div class="css-admin-exchange-container-part-info">
					
					<span class="css-admin-text-span-container">
						
						<p>
							<b class="css-admin-text-title">@lang('info.currencies_chunk_1')</b>
							<span class="css-admin-text-span">
							@lang('info.currencies_chunk_2')
							</span>
						</p>
							
						<p>
							<b class="css-admin-text-title">@lang('info.currencies_chunk_3'):</b>
							<span class="css-admin-text-span">@lang('info.currencies_chunk_4')</span> 
							<span class="css-admin-text-span">@lang('info.currencies_chunk_5')</span> 
							<span class="css-admin-text-span">@lang('info.currencies_chunk_6')</span> 
						</p>
						
						<p>
							<b class="css-admin-text-title">@lang('info.currencies_chunk_7')</b>
								
							<!--Начало Параметры смены курса-->
							<input class="css-admin-exchange-input block-100 shadow-box datainp old-curse" value="" maxlength="5" placeholder="@lang('info.currencies_chunk_8')">
							<!--Завершение Параметры смены курса-->
				
							<!--Начало Параметры смены курса-->
							<input class="css-admin-exchange-input block-100 shadow-box datainp new-curse" value="" maxlength="5" placeholder="@lang('info.currencies_chunk_9')">
							<!--Завершение Параметры смены курса-->

							<button class="css-admin-exchange-button">
								<span>@lang('info.currencies_chunk_10')</span>
							</button>					
						</p>
						
						<!--Начало Подтверждение смены курса-->
						<p class="css-main-display-none-important">
							
							<b class="css-admin-text-title">@lang('info.currencies_chunk_11')</b>
							
							<span class="css-admin-text-span css-admin-exchange-margin-bottom">@lang('info.currencies_chunk_12')</span> 

							<button class="css-admin-exchange-button">
								<span>@lang('info.currencies_chunk_13')</span>
							</button>
							
							<button class="css-admin-exchange-button">
								<span>@lang('info.currencies_chunk_14')</span>
							</button>
							
						</p>
						<!--Завершение Подтверждение смены курса-->

						<!--Начало Ожидание смены курса-->
						<p class="css-main-display-none-important">
							
							<b class="css-admin-text-title">@lang('info.currencies_chunk_16')</b>
							
							<span class="css-admin-text-span css-admin-exchange-margin-bottom">@lang('info.currencies_chunk_13')</span>
							
							<button class="css-admin-exchange-button">
								<span>@lang('info.currencies_chunk_16')</span>
							</button>
							
						</p>
						<!--Завершение Ожидание смены курса-->
						
						<p class="css-main-display-none-important">
							<b class="css-admin-text-title">@lang('info.currencies_chunk_17')</b>	
						</p>
							
					</span>

				</div>

				<div class="css-admin-exchange-container-part-image"></div>
			
			</div>

		</div>

	</div>

</div>