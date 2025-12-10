@extends('admin.layouts.loaded.audio.index')

<div class="css-admin-main-container">
	<div class="css-admin-main-title-block">@lang('titles.audio')</div>
	<div class="css-admin-content-audio-list">
		<div class="css-admin-content-sound-block">
			<center>
				<div class="css-admin-content-sound-block-outer">
					<div class="css-admin-content-sound-block-player">
						
						<button id="bpl1503952586" class="css-admin-content-sound-button-play" onclick="playButton('1503952586','/catalogsound/1503847248_1503952586.mp3',false);">
						</button>
					
						<div class="css-admin-content-sound-block-player-gear-container">
							<div class="css-admin-content-sound-block-player-gear-sound-title" onmouseover="playName('1503952586');" onmouseout="stopName('1503952586');">
								<span class="js-admin-content-sound-block-player-gear-sound-title-static" style="display: block;">Артур Конан Дойль - Записки о Шерлоке Холмсе - Последнее дело Хо.mp3</span>
								<marquee class="js-admin-content-sound-block-player-gear-sound-title-dynamic" style="display: none;">Артур Конан Дойль - Записки о Шерлоке Холмсе - Последнее дело Хо.mp3</marquee>
							</div>
							
							<div id="progress_bar_1503952586" class="css-admin-content-sound-block-player-gear-play-bar-outer" title="43%" onmousemove="infoBar(event,'1503952586');" onclick="playBar('1503952586','/catalogsound/1503847248_1503952586.mp3');">
								<div id="progress_1503952586" class="css-admin-content-sound-block-player-gear-play-bar-inner">
									<div id="pointplay_1503952586" class="css-admin-content-sound-block-player-gear-play-bar-point"></div>
								</div>
							</div>
							
							<div class="css-admin-content-sound-block-player-gear-info">

								<div class="css-admin-content-sound-block-player-gear-info-value-container">
									<span class="css-admin-content-sound-block-player-gear-info-value">0</span>
								</div>

								<div class="css-admin-content-sound-block-player-gear-info-picto css-admin-content-sound-block-player-gear-info-picto-listners"></div> 

								<div class="css-admin-content-sound-block-player-gear-info-value-container">
									<span class="css-admin-content-sound-block-player-gear-info-value">0</span>
								</div>
								<div class="css-admin-content-sound-block-player-gear-info-picto css-admin-content-sound-block-player-gear-info-picto-downloads"></div>
								<div class="css-admin-content-sound-block-player-gear-info-value-container">
									<span class="css-admin-content-sound-block-player-gear-info-value">23.79 M</span> 
								</div>

								<div id="timePlay_1503952586" class="css-admin-content-sound-block-player-gear-info-time js-admin-content-sound-block-player-gear-info-time"></div>
							
								<div id="volume_bar_1503952586" class="css-admin-content-sound-block-player-gear-volume-bar-container">
									<div id="volume_line_1503952586" class="css-admin-content-sound-block-player-gear-volume-bar-container-inner sound-bar-style">
										<div id="volume_point_1503952586" class="css-admin-content-sound-block-player-gear-volume-bar-point"></div>
									</div>
									<div class="css-admin-content-sound-block-player-gear-volume-bar-area" onclick="volumeBar(event,'1503952586');"></div>
								</div>
							</div>
						</div>
						
				  
						<button class="css-admin-content-sound-button-download css-main-box-sizing color-download download-style" onclick="downloadFunction('/catalogsound/1503847248_1503952586.mp3','Артур Конан Дойль - Записки о Шерлоке Холмсе - Последнее дело Хо.mp3','1503952586');">
							<div class="css-admin-content-sound-button-download-pictogram"></div>
						</button>
				 
					</div>
				</div>
			</center>
		</div>		
			
		<div class="css-admin-content-sound-side">
			<div class="css-admin-content-common-marker-block css-main-float-right" data-input="1504024297" title="Отметить">
				<input class="css-admin-content-common-marker-block-input-check" type="checkbox" value="1504024297">
			</div>
		</div>
	</div>
</div>