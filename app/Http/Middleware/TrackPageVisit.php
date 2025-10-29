<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\PageVisit;

class TrackPageVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->is('admin/*') && !$request->is('api/*')) {
            PageVisit::create([
                'url' => $request->fullUrl(),
                'page_type' => $this->getPageType($request),
                'entity_id' => $this->getEntityId($request),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referrer' => $request->header('referer')
            ]);
        }

        return $next($request);
    }

    private function getPageType($request)
    {
        $path = $request->path();
        if (str_starts_with($path, 'agency/')) return 'agency';
        if (str_starts_with($path, 'software/')) return 'software';
        if (str_starts_with($path, 'industry/')) return 'industry';
        if (str_starts_with($path, 'location/')) return 'location';
        if (str_starts_with($path, 'requirement/')) return 'requirement';
        if ($path === '/') return 'home';
        return 'other';
    }

    private function getEntityId($request)
    {
        $segments = $request->segments();
        return isset($segments[1]) && is_numeric($segments[1]) ? $segments[1] : null;
    }
}
