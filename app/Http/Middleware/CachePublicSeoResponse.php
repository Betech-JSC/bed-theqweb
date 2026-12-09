<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CachePublicSeoResponse
{
    /**
     * Bật Edge Cache công khai cho các trang SEO khi khách chưa đăng nhập
     * để tránh Cold Start và giúp Googlebot nhận phản hồi nhanh.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isEligible = $request->isMethod('GET')
            && !$request->header('X-Inertia')
            && !$request->cookies->has((string) config('session.cookie'))
            && (
                $request->is('/')
                || $request->is('tin-tuc/*')
                || $request->is('tac-gia/*')
                || $request->is('sitemap.xml')
                || $request->is('robots.txt')
            );

        $response = $next($request);

        if (!$isEligible || $response->getStatusCode() !== 200 || $request->user() !== null) {
            return $response;
        }

        // Gỡ cookie session ẩn danh để Vercel Edge CDN được phép cache public
        foreach ($response->headers->getCookies() as $cookie) {
            $response->headers->removeCookie($cookie->getName(), $cookie->getPath(), $cookie->getDomain());
        }
        $response->headers->remove('Set-Cookie');

        // shortcut: cache Edge 5 phút (stale 1 giờ), khi nâng cấp lên traffic cao thì bổ sung revalidate theo webhook CMS
        $response->headers->set('Cache-Control', 'public, s-maxage=300, stale-while-revalidate=3600');
        $response->headers->set('Vary', 'X-Inertia, Accept-Encoding');

        return $response;
    }
}
