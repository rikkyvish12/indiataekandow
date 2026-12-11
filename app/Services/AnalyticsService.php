<?php

namespace App\Services;

use App\Models\SiteAnalyticsEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AnalyticsService
{
    /**
     * Common crawler/bot signatures to exclude from visitor analytics.
     */
    public function isBot(?string $userAgent): bool
    {
        if (empty($userAgent)) {
            return true;
        }

        $ua = strtolower($userAgent);
        $bots = [
            'bot', 'crawl', 'spider', 'slurp', 'mediapartners', 'facebookexternalhit',
            'bingpreview', 'whatsapp', 'telegrambot', 'linkedinbot', 'twitterbot',
            'headlesschrome', 'phantomjs', 'lighthouse', 'pingdom', 'uptimerobot',
            'curl/', 'wget/', 'python-requests', 'postmanruntime', 'go-http-client',
        ];

        foreach ($bots as $sig) {
            if (strpos($ua, $sig) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Record an analytics event safely (never interrupts user requests).
     */
    public function record(Request $request, string $eventType, array $payload = []): bool
    {
        try {
            $userAgent = (string) $request->userAgent();
            if ($this->isBot($userAgent)) {
                return false;
            }

            if (!SiteAnalyticsEvent::ensureTableExists()) {
                return false;
            }

            $ip = $this->resolveClientIp($request);
            $timezone = isset($payload['timezone']) ? (string) $payload['timezone'] : null;
            $geo = $this->resolveLocation($request, $ip, $timezone);
            $uaInfo = $this->parseUserAgent($userAgent);

            $sessionId = $request->hasSession() ? $request->session()->getId() : null;
            $visitorHash = hash('sha256', ($ip ?: 'unknown') . '|' . $userAgent . '|' . date('Y-m-d'));

            $pagePath = isset($payload['page_path']) && $payload['page_path'] !== ''
                ? '/' . ltrim(parse_url((string) $payload['page_path'], PHP_URL_PATH) ?: '/', '/')
                : '/' . ltrim($request->path(), '/');

            if ($pagePath === '//') {
                $pagePath = '/';
            }

            SiteAnalyticsEvent::create([
                'event_type'   => Str::limit($eventType, 40, ''),
                'session_id'   => $sessionId ? Str::limit($sessionId, 100, '') : null,
                'visitor_hash' => $visitorHash,
                'page_path'    => Str::limit($pagePath, 255, ''),
                'page_title'   => isset($payload['page_title']) ? Str::limit(trim((string) $payload['page_title']), 255, '') : null,
                'target_url'   => isset($payload['target_url']) ? Str::limit(trim((string) $payload['target_url']), 500, '') : null,
                'target_label' => isset($payload['target_label']) ? Str::limit(trim((string) $payload['target_label']), 255, '') : null,
                'referrer'     => isset($payload['referrer'])
                    ? Str::limit(trim((string) $payload['referrer']), 500, '')
                    : ($request->headers->get('referer') ? Str::limit((string) $request->headers->get('referer'), 500, '') : null),
                'ip_address'   => $ip ? Str::limit($ip, 45, '') : null,
                'country'      => Str::limit($geo['country'], 100, ''),
                'region'       => Str::limit($geo['region'], 100, ''),
                'city'         => Str::limit($geo['city'], 100, ''),
                'device_type'  => $uaInfo['device_type'],
                'browser'      => $uaInfo['browser'],
                'os'           => $uaInfo['os'],
                'user_agent'   => Str::limit($userAgent, 500, ''),
                'created_at'   => now(),
            ]);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Resolve best client IP accounting for reverse proxies / Cloudflare.
     */
    public function resolveClientIp(Request $request): ?string
    {
        $headers = ['CF-Connecting-IP', 'X-Forwarded-For', 'X-Real-IP'];
        foreach ($headers as $header) {
            $value = $request->headers->get($header);
            if (!empty($value)) {
                $parts = array_map('trim', explode(',', $value));
                foreach ($parts as $candidate) {
                    if (filter_var($candidate, FILTER_VALIDATE_IP)) {
                        return $candidate;
                    }
                }
            }
        }

        return $request->ip();
    }

    /**
     * Resolve country, state/region, and city via CDN headers, cached IP lookup, or timezone fallback.
     */
    public function resolveLocation(Request $request, ?string $ip, ?string $timezone = null): array
    {
        // 1. Check standard reverse-proxy / CDN geolocation headers first (zero latency)
        $cdnCountry = $request->headers->get('CF-IPCountry')
            ?: $request->headers->get('X-Vercel-IP-Country')
            ?: $request->headers->get('X-AppEngine-Country')
            ?: $request->headers->get('X-Geo-Country');

        if ($cdnCountry && strtoupper($cdnCountry) !== 'XX') {
            return [
                'country' => $this->normalizeCountry($cdnCountry),
                'region'  => $request->headers->get('X-Vercel-IP-Country-Region')
                    ?: $request->headers->get('X-AppEngine-Region')
                    ?: $request->headers->get('X-Geo-Region')
                    ?: 'Unknown',
                'city'    => $request->headers->get('X-Vercel-IP-City')
                    ?: $request->headers->get('X-AppEngine-City')
                    ?: $request->headers->get('X-Geo-City')
                    ?: 'Unknown',
            ];
        }

        // 2. For public IPs, use fast cached IP geolocation (1s timeout, cached for 7 days)
        $isPublicIp = $ip && filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        );

        if ($isPublicIp) {
            $cacheKey = 'analytics_geo_' . md5($ip);
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && !empty($cached['country'])) {
                return $cached;
            }

            $geo = $this->lookupPublicIp($ip);
            if ($geo !== null) {
                Cache::put($cacheKey, $geo, now()->addDays(7));
                return $geo;
            }
        }

        // 3. Fallback for local/private networks using optional timezone hint
        if (!empty($timezone)) {
            $tz = trim($timezone);
            if (stripos($tz, 'Kolkata') !== false || stripos($tz, 'Calcutta') !== false) {
                return [
                    'country' => 'India',
                    'region'  => 'Local Network',
                    'city'    => 'Localhost (IST)',
                ];
            }
            $tzParts = explode('/', $tz);
            if (count($tzParts) === 2) {
                return [
                    'country' => str_replace('_', ' ', $tzParts[0]),
                    'region'  => 'Local Network',
                    'city'    => str_replace('_', ' ', $tzParts[1]),
                ];
            }
        }

        return [
            'country' => 'India (Local)',
            'region'  => 'Local Network',
            'city'    => $ip === '127.0.0.1' || $ip === '::1' ? 'Localhost' : 'Private IP',
        ];
    }

    /**
     * Lightweight IP lookup with strict 1-second timeout so page loads are never delayed.
     */
    protected function lookupPublicIp(string $ip): ?array
    {
        try {
            $ctx = stream_context_create([
                'http' => [
                    'timeout' => 1.0,
                    'ignore_errors' => true,
                ],
            ]);
            $raw = @file_get_contents('http://ip-api.com/json/' . urlencode($ip) . '?fields=status,country,regionName,city', false, $ctx);
            if (!$raw) {
                return null;
            }
            $data = json_decode($raw, true);
            if (is_array($data) && ($data['status'] ?? '') === 'success') {
                return [
                    'country' => $data['country'] ?: 'Unknown',
                    'region'  => $data['regionName'] ?: 'Unknown',
                    'city'    => $data['city'] ?: 'Unknown',
                ];
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }

    /**
     * Map common ISO-2 country codes to readable names.
     */
    protected function normalizeCountry(string $value): string
    {
        $map = [
            'IN' => 'India',
            'US' => 'United States',
            'GB' => 'United Kingdom',
            'KR' => 'South Korea',
            'AE' => 'United Arab Emirates',
            'CA' => 'Canada',
            'AU' => 'Australia',
            'SG' => 'Singapore',
            'DE' => 'Germany',
            'FR' => 'France',
            'JP' => 'Japan',
            'NP' => 'Nepal',
            'BD' => 'Bangladesh',
            'LK' => 'Sri Lanka',
        ];
        $upper = strtoupper(trim($value));

        return $map[$upper] ?? $value;
    }

    /**
     * Parse device type, browser, and OS from User-Agent string.
     */
    public function parseUserAgent(string $ua): array
    {
        $lower = strtolower($ua);

        // Device type
        if (preg_match('/ipad|tablet|playbook|silk|(android(?!.*mobile))/i', $ua)) {
            $device = 'Tablet';
        } elseif (preg_match('/mobile|iphone|ipod|android.*mobile|windows phone|blackberry|opera mini/i', $ua)) {
            $device = 'Mobile';
        } else {
            $device = 'Desktop';
        }

        // Browser
        if (strpos($lower, 'edg/') !== false || strpos($lower, 'edge/') !== false) {
            $browser = 'Edge';
        } elseif (strpos($lower, 'opr/') !== false || strpos($lower, 'opera') !== false) {
            $browser = 'Opera';
        } elseif (strpos($lower, 'chrome') !== false && strpos($lower, 'chromium') === false) {
            $browser = 'Chrome';
        } elseif (strpos($lower, 'firefox') !== false) {
            $browser = 'Firefox';
        } elseif (strpos($lower, 'safari') !== false && strpos($lower, 'chrome') === false) {
            $browser = 'Safari';
        } else {
            $browser = 'Other';
        }

        // Operating System
        if (strpos($lower, 'windows') !== false) {
            $os = 'Windows';
        } elseif (strpos($lower, 'android') !== false) {
            $os = 'Android';
        } elseif (strpos($lower, 'iphone') !== false || strpos($lower, 'ipad') !== false || strpos($lower, 'ios') !== false) {
            $os = 'iOS';
        } elseif (strpos($lower, 'mac os') !== false || strpos($lower, 'macintosh') !== false) {
            $os = 'macOS';
        } elseif (strpos($lower, 'linux') !== false) {
            $os = 'Linux';
        } else {
            $os = 'Other';
        }

        return [
            'device_type' => $device,
            'browser'     => $browser,
            'os'          => $os,
        ];
    }
}
