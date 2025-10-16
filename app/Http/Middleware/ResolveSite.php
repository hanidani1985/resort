<?php

namespace App\Http\Middleware;

use App\Models\Site;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ResolveSite
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();

        $site = Site::query()
            ->where('host', $host)
            ->where('is_active', true)
            ->first();

        if (! $site) {
            $site = Site::make([
                'host' => $host,
                'name' => config('app.name'),
                'is_active' => false,
            ]);
        }

        app()->instance(Site::class, $site);
        View::share('currentSite', $site);

        return $next($request);
    }
}
