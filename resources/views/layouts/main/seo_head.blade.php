@php
    $yieldTitle = trim($__env->yieldContent('title'));
    $seo = app(\App\Services\SeoService::class)->resolve(request(), $profile ?? null, $defaults ?? null, $yieldTitle);
    $finalTitle = trim($__env->yieldContent('seo_title')) ?: $seo['title'];
    $finalDesc  = trim($__env->yieldContent('meta_description')) ?: $seo['description'];
    $finalKeys  = trim($__env->yieldContent('meta_keywords')) ?: $seo['keywords'];
    $finalImg   = trim($__env->yieldContent('og_image')) ?: $seo['og_image'];
@endphp
<title>{{ $finalTitle }}</title>
<meta name="description" content="{{ $finalDesc }}">
<meta name="keywords" content="{{ $finalKeys }}">
<meta name="author" content="India Taekwondo">
<meta name="robots" content="{{ $seo['robots'] }}">
<meta name="theme-color" content="#0f1f3d">
<meta name="geo.region" content="IN">
<meta name="geo.placename" content="India">
<meta property="article:published_time" content="2023-09-06T00:00:00+05:30">
<meta property="article:modified_time" content="{{ now()->setTimezone('Asia/Kolkata')->startOfDay()->toIso8601String() }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">
<link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">
<link rel="alternate" hreflang="en-IN" href="{{ $seo['canonical'] }}">
<link rel="alternate" hreflang="x-default" href="{{ $seo['canonical'] }}">
<link rel="alternate" type="text/markdown" title="India Taekwondo LLM Knowledge Index" href="{{ url('/llms.txt') }}">

{{-- Open Graph (Facebook, WhatsApp, LinkedIn, AI Previews) --}}
<meta property="og:site_name" content="{{ $seo['site_name'] }}">
<meta property="og:type" content="{{ $seo['og_type'] }}">
<meta property="og:locale" content="{{ $seo['locale'] }}">
<meta property="og:title" content="{{ $finalTitle }}">
<meta property="og:description" content="{{ $finalDesc }}">
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:image" content="{{ $finalImg }}">
<meta property="og:image:alt" content="India Taekwondo — Official Olympic Taekwondo in India">

{{-- Twitter / X Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $finalTitle }}">
<meta name="twitter:description" content="{{ $finalDesc }}">
<meta name="twitter:image" content="{{ $finalImg }}">

{{-- Structured Data JSON-LD (SEO + AEO + GEO Entity Graph) --}}
<script type="application/ld+json">{!! json_encode($seo['json_ld'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
