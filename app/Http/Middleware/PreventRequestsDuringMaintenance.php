<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * The URIs that should be reachable while maintenance mode is enabled.
     *
     * @var array
     */
    protected $except = [
        'my-ip',
    ];

    /**
     * Let whitelisted public (internet) IPs from MAINTENANCE_ALLOWED_IPS see the
     * full site while everyone else gets the maintenance page.
     */
    public function handle($request, Closure $next)
    {
        if ($this->app->isDownForMaintenance()
            && in_array(static::publicIp($request), config('app.maintenance_allowed_ips', []), true)) {
            return $next($request);
        }

        return parent::handle($request, $next);
    }

    /**
     * The visitor's real internet IP.
     *
     * When the site is behind Cloudflare / a load balancer / nginx proxy, the
     * connecting IP is the proxy's, so the real one is read from the proxy headers.
     * Enable that only behind a proxy (MAINTENANCE_TRUST_PROXY_HEADERS=true),
     * otherwise anyone could fake these headers.
     */
    public static function publicIp($request): string
    {
        $remote = (string) $request->server('REMOTE_ADDR');

        // A loopback/private REMOTE_ADDR (127.0.0.1, 10.x, 172.16-31.x, 192.168.x) means
        // the request came through a proxy on the server, so its headers are safe to trust.
        $fromLocalProxy = $remote !== ''
            && ! filter_var($remote, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);

        if ($fromLocalProxy || config('app.maintenance_trust_proxy_headers')) {
            foreach (['CF-Connecting-IP', 'True-Client-IP', 'X-Real-IP', 'X-Forwarded-For'] as $header) {
                $value = $request->headers->get($header);
                if ($value) {
                    $ip = trim(explode(',', $value)[0]);
                    if (filter_var($ip, FILTER_VALIDATE_IP)) {
                        return $ip;
                    }
                }
            }
        }

        return $remote;
    }
}
