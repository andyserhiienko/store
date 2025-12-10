@vite([
  'resources/css/admin/parts/style.css',
  'resources/css/fonts/style.css',
  'resources/css/main/style.css',
  'resources/css/admin/menu/left/style.css'
])
<div class="css-admin-menu-container">
      
  <!--Начало Закрытие при перезагрузке-->
  <div class="css-admin-menu-close css-main-box-sizing">@lang('common.closed')<span>&times;</span> 
  </div>
  <!--Завершение Закрытие при перезагрузке-->
      
  <ul class="css-admin-menu-ul-block css-main-box-sizing">
    <li><div class="css-admin-menu-title css-main-box-sizing">@lang('menu.pages')</div></li>
    <li><a class="css-admin-picto-web" href="/" target="_blank">@lang('menu.to_home')</a></li>
    <li><a class="css-admin-picto-home" href="{{ route('admin.show.main') }}" target="_self">@lang('menu.main')</a></li>
    <li><a class="css-admin-picto-product" href="{{ route('admin.show.goods') }}" target="_self">@lang('menu.goods')</a></li>
    <li><a class="css-admin-picto-notes" href="{{ route('admin.show.posts') }}" target="_self">@lang('menu.posts')</a></li>

    <li><div class="css-admin-menu-title css-main-box-sizing">@lang('menu.load_files')</div></li>
    <li><a class="css-admin-picto-audio" href="{{ route('admin.loaded.audio') }}" target="_self">@lang('menu.audio')</a></li>
    <li><a class="css-admin-picto-video" href="{{ route('admin.loaded.video') }}" target="_self">@lang('menu.video')</a></li>
    <li><a class="css-admin-picto-photos" href="{{ route('admin.loaded.photo') }}" target="_self">@lang('menu.photos')</a></li>
    <li><a class="css-admin-picto-archive" href="{{ route('admin.loaded.archive') }}" target="_self">@lang('menu.archives')</a></li>

    <li><div class="css-admin-menu-title css-main-box-sizing">@lang('menu.events')</div></li>
    <li><a class="css-admin-picto-orders" href="{{ route('admin.events.orders') }}" target="_self">@lang('menu.orders')</a></li>
    <li><a class="css-admin-picto-consult" href="{{ route('admin.events.consult') }}" target="_self">@lang('menu.consultations')</a></li>

    <li><div class="css-admin-menu-title css-main-box-sizing">@lang('menu.filling_and_setting')</div></li>
    <li><a class="css-admin-picto-group" href="{{ route('admin.edit.parts') }}" target="_self">@lang('menu.parts')</a></li>
    <li><a class="css-admin-picto-product" href="{{ route('admin.edit.goods') }}" target="_self">@lang('menu.goods')</a></li>
    <li><a class="css-admin-picto-notes" href="{{ route('admin.edit.posts') }}" target="_self">@lang('menu.posts')</a></li>
    <li><a class="css-admin-picto-photos" href="{{ route('admin.edit.photos') }}" target="_self">@lang('menu.photos')</a></li>
    <li><a class="css-admin-picto-contacts" href="{{ route('admin.edit.contacts') }}" target="_self">@lang('menu.contacts')</a></li>
    <li><a class="css-admin-picto-exchange" href="{{ route('admin.edit.currencies') }}" target="_self">@lang('menu.exchange')</a></li>
  </ul>
  
  <div class="css-admin-menu-bottom"></div>

</div>