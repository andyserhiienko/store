<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EditController;
use App\Http\Controllers\Admin\EventsController;
use App\Http\Controllers\Admin\LoadedController;
use App\Http\Controllers\Admin\ShowController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-register', function () {
    // Данные для регистрации
    $data = [
        'email' => 'user1@test.com',
        'name' => 'Alice1',
        'password' => 'secret'
    ];

    // Инициализация cURL
    $ch = curl_init('http://store.tt/api/v1/auth/register');

    // Настройки cURL
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,                     // вернуть ответ в переменную
        CURLOPT_POST => true,                               // POST-запрос
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json'               // заголовок Content-Type
        ],
        CURLOPT_POSTFIELDS => json_encode($data),          // данные в JSON
    ]);

    // Выполнение запроса
    $response = curl_exec($ch);
    $error = curl_error($ch);

    // Закрытие cURL
    curl_close($ch);

    // Вывод результата
    if ($error) {
        echo "cURL Error: $error";
    } else {
        // декодируем JSON-ответ в массив
        $result = json_decode($response, true);
        print_r($result);
    }
});

Route::get('/test-logout', function () {

    // Новый токен пользователя (создай через Tinker)
    $token = "2|XNdUOJYgGhTZ1DI3Z31rLq6oJrKKXFOjdNQtlPVA500c0af0";

    // URL API
    $url = "http://127.0.0.1/api/v1/auth/logout";

    // Инициализация cURL
    $ch = curl_init($url);

    // Открываем поток для verbose
    $verbose = fopen('php://temp', 'w+');

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,                      // POST-запрос
        CURLOPT_HTTPHEADER => [
            "Accept: application/json",
            "Authorization: Bearer $token",
            "Host: store.tt"                       // Важно для Docker + Apache виртуального хоста
        ],
        CURLOPT_VERBOSE => true,
        CURLOPT_STDERR => $verbose,
    ]);

    // Выполнение запроса
    $response = curl_exec($ch);
    $error = curl_error($ch);

    // Получаем verbose лог
    rewind($verbose);
    $verboseLog = stream_get_contents($verbose);
    fclose($verbose);

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    // Вывод результата
    header('Content-Type: application/json');
    echo json_encode([
        'http_code' => $httpCode,
        'response' => json_decode($response, true),
        'error' => $error ?: null,
        'verbose' => $verboseLog,
    ]);
});

Route::prefix('admin')->group(function(){

    Route::get('/auth',[LoadedController::class,'auth'])
    ->name('admin.auth');

    Route::get('/loaded/archive',[LoadedController::class,'archive'])
    ->name('admin.loaded.archive');
    Route::get('/loaded/audio',[LoadedController::class,'audio'])
    ->name('admin.loaded.audio');
    Route::get('/loaded/photo',[LoadedController::class,'photo'])
    ->name('admin.loaded.photo');
    Route::get('/loaded/video',[LoadedController::class,'video'])
    ->name('admin.loaded.video');

    Route::get('/edit/contacts',[EditController::class,'contacts'])
    ->name('admin.edit.contacts');
    Route::get('/edit/currencies',[EditController::class,'currencies'])
    ->name('admin.edit.currencies');
    Route::get('/edit/goods',[EditController::class,'goods'])
    ->name('admin.edit.goods');
    Route::get('/edit/parts',[EditController::class,'parts'])
    ->name('admin.edit.parts');
    Route::get('/edit/photos',[EditController::class,'photos'])
    ->name('admin.edit.photos');
    Route::get('/edit/posts',[EditController::class,'posts'])
    ->name('admin.edit.posts');

    Route::get('/events/orders',[EventsController::class,'orders'])
    ->name('admin.events.orders');
    Route::get('/events/consult',[EventsController::class,'consult'])
    ->name('admin.events.consult');

    Route::get('/show/main',[ShowController::class,'main'])
    ->name('admin.show.main');
    Route::get('/show/goods',[ShowController::class,'goods'])
    ->name('admin.show.goods');
    Route::get('/show/posts',[ShowController::class,'posts'])
    ->name('admin.show.posts');
    Route::get('/show/photos',[ShowController::class,'photos'])
    ->name('admin.show.photos');

});