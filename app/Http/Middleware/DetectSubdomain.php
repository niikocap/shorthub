<?php

namespace App\Http\Middleware;

use App\Models\ExcludedSubdomain;
use App\Models\Link;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectSubdomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $domain = config('app.domain', parse_url(config('app.url'), PHP_URL_HOST));

        $subdomain = null;
        if (str_ends_with($host, '.' . $domain) && $host !== $domain) {
            $subdomain = str_replace('.' . $domain, '', $host);
        }

        if ($subdomain) {
            $excluded = ExcludedSubdomain::where('subdomain', $subdomain)->exists();
            if ($excluded) {
                abort(404);
            }

            $link = Link::where('subdomain', $subdomain)->where('is_active', true)->first();
            if (!$link) {
                abort(404);
            }

            $request->attributes->set('shortlink', $link);
            return $next($request);
        }

        return $next($request);
    }
}
