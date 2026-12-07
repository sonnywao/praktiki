<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Пропускает только пользователей с одной из перечисленных ролей.
 * Использование в маршрутах: RoleMiddleware::class . ':journalist,admin'
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasRole(...$roles)) {
            abort(403, 'Доступ запрещён: у вас нет прав для этого раздела.');
        }

        return $next($request);
    }
}
