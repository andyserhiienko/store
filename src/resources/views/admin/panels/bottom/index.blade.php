@vite([
  'resources/css/admin/parts/style.css',
  'resources/css/fonts/style.css',
  'resources/css/main/style.css',
  'resources/css/admin/panels/bottom/style.css'
])
<!--Begin Bootom Admin Panel-->
<span class="css-admin-bottom-block">
  
  <span class="css-admin-bottom-block-under">
    <button class="css-admin-button">@lang('common.select_all')</button>
    <button class="css-admin-button">@lang('common.reset')</button>
    
    <select class="css-admin-selected css-main-box-sizing">
      <option value="">@lang('common.with_select'):</option>
      <option value="delete">@lang('common.remove')</option>
      <option value="hide">@lang('common.hide')</option>  
      <option value="vis">@lang('common.show')</option>      
    </select>
    
    <button class="css-admin-button">@lang('common.accept')</button>
  </span> 
  
</span>
<!--End Bootom Admin Panel-->