<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>@lang('titles.auth')</title>
@vite([
  'resources/css/admin/auth/style.css',
  'resources/css/admin/parts/style.css',
  'resources/css/fonts/style.css',
  'resources/css/main/style.css',
])
</head>
<body>
  @yield('content')
</body>
</html>
