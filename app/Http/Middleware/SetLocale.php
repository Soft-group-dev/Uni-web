<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Sessionda locale bor yoki yo'qligini tekshirish
        $locale = Session::get('locale', 'uz'); // default uz

        // App::setLocale orqali tillarni o'rnatamiz
        App::setLocale($locale);

        // Log qilamiz, tekshirish uchun
        Log::info('Middleware: Locale set', ['locale' => $locale]);

        return $next($request);
    }
}
