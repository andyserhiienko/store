<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>@lang('titles.editor_graphics')</title>
@vite([
  'resources/css/admin/parts/style.css',
  'resources/css/fonts/style.css',
  'resources/css/main/style.css',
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
