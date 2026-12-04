<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'BookSwap REST API',
    description: 'Документація REST API для вебплатформи обміну книгами BookSwap (Лабораторна робота №8)'
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000/api/v1',
    description: 'Локальний сервер розробки'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Введіть Bearer-токен, отриманий після /login або /register'
)]
abstract class Controller
{
    use AuthorizesRequests;
}
