@vite([
  'resources/css/admin/parts/style.css',
  'resources/css/fonts/style.css',
  'resources/css/main/style.css',
  'resources/css/admin/panels/top/style.css'
])
<!--Begin Top Admin Panel-->
<span class="css-admin-top-panel">
  <span class="css-admin-block-inner css-main-align-left">
    
    <button class="css-admin-menu-button">@lang('menu.menu')</button>
    
    <button class="css-admin-more-search-button"></button>
    <span class="css-admin-search-block">
      <input class="css-admin-search-input-top-panel css-main-box-sizing" maxlength="50" />
      <button class="css-admin-search-input-top-panel-button"></button>
    </span>
    
  </span>
</span>
<!--End Top Admin Panel-->