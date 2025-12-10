<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>@lang('titles.consultations')</title>
@vite([
  'resources/css/admin/parts/style.css',
  'resources/css/fonts/style.css',
  'resources/css/main/style.css',
  'resources/css/admin/main/style.css',
  'resources/css/admin/content/about/style.css',
  'resources/css/admin/content/common/style.css',
  'resources/css/admin/content/common/info/style.css',
  'resources/css/admin/content/common/marker/style.css',
  'resources/css/admin/content/common/notes/style.css',
  'resources/css/admin/content/consultations/style.css',  
])
</head>
<body>
  @include('elements.console.index')
  @include('admin.panels.top.index')
  @include('admin.menu.left.index')
  @include('admin.panels.bottom.index')
  @yield('content')
</body>
</html>
