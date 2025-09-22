<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class SwaggerController extends Controller
{
    /**
     * Display Swagger UI page.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        // Проверяем, существует ли файл документации API
        $jsonDocPath = storage_path('api-docs/api-docs.json');

        if (file_exists($jsonDocPath)) {
            return view('swagger.index');
        } else {
            // Если файла нет, генерируем документацию API
            \Artisan::call('l5-swagger:generate');

            if (file_exists($jsonDocPath)) {
                return view('swagger.index');
            }

            // Если всё ещё не удалось сгенерировать документацию, возвращаем ошибку
            return response()->view('errors.500', ['message' => 'Failed to generate API documentation'], 500);
        }
    }
}
