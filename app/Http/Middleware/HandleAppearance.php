<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class HandleAppearance
{
    /**
     * The color palettes defined in resources/css/app.css; the first is the default.
     *
     * @var list<string>
     */
    public const array PALETTES = ['paper', 'sand', 'ink'];

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        View::share('appearance', $request->cookie('appearance') ?? 'system');

        $palette = $request->cookie('palette');

        View::share('palette', in_array($palette, self::PALETTES, true) ? $palette : self::PALETTES[0]);

        return $next($request);
    }
}
