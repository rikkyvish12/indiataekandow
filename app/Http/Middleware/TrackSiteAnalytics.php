<?php

namespace App\Http\Middleware;

use App\Services\AnalyticsService;
use Closure;
use Illuminate\Http\Request;

class TrackSiteAnalytics
{
    protected $analytics;

    public function __construct(AnalyticsService $analytics)
    {
        $this->analytics = $analytics;
    }

    /**
     * Automatically log public website page visits without touching admin/API/asset requests.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            if (!$this->shouldTrack($request, $response)) {
                return $response;
            }

            $this->analytics->record($request, 'page_view', [
                'page_path' => '/' . ltrim($request->path(), '/'),
            ]);
        } catch (\Throwable $e) {
            // Never disrupt user navigation
        }

        return $response;
    }

    protected function shouldTrack(Request $request, $response): bool
    {
        if (!$request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        // Only track successful HTML pages
        if (method_exists($response, 'getStatusCode') && $response->getStatusCode() >= 400) {
            return false;
        }

        $contentType = $response->headers->get('Content-Type', '');
        if ($contentType !== '' && stripos($contentType, 'text/html') === false) {
            return false;
        }

        $path = ltrim($request->path(), '/');
        $excludedPrefixes = [
            'admin',
            'event_admin',
            'assoc_admin',
            'analytics',
            'login',
            'logout',
            'register',
            'password',
            'home',
            'ckeditorr',
            'getDistricts',
            'storage_symlink',
            '_debugbar',
            'sitemap.xml',
            'llms.txt',
            'llms-full.txt',
        ];

        foreach ($excludedPrefixes as $prefix) {
            if ($path === $prefix || strpos($path, $prefix . '/') === 0) {
                return false;
            }
        }

        // Skip static file paths
        if (preg_match('/\.(css|js|png|jpg|jpeg|gif|svg|ico|webp|woff2?|ttf|eot|map|mp4|webm|pdf|zip)$/i', $path)) {
            return false;
        }

        return true;
    }
}
