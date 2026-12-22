<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Events;
use App\Models\MainProfile;
use App\Models\News;
use App\Models\RulesAndRegulations;
use App\Models\VideoAlbum;
use App\Services\SeoService;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    /**
     * Dynamic XML Sitemap (/sitemap.xml) for Google, Bing, and AI Search Engines.
     */
    public function sitemap(Request $request)
    {
        $baseUrl = rtrim($request->getSchemeAndHttpHost() ?: config('app.url', 'https://indiataekwondo.com'), '/');
        $today = date('Y-m-d');

        $urls = [
            ['loc' => $baseUrl . '/', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => $baseUrl . '/taekwondo', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/events/national_event', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/events/international_event', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/rulesandregulations', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/documentsanddownloads', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/certificate-authenticity', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/national_news', 'lastmod' => $today, 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/international_news', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/governance', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/election-2027-2031', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/secretariat', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/management', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/department', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/petrons_and_advisor', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => $baseUrl . '/committee_commission', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/members/full_member', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/members/district_member', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/members/associate_member', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/antidoping', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/results', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/awards_and_honorured', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => $baseUrl . '/halloffame', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/image_gallery', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/video_gallery', 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/contact', 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        // Dynamic DB-backed URLs (safe if DB is temporarily unavailable)
        try {
            foreach (RulesAndRegulations::select('name', 'updated_at')->orderBy('name')->get() as $rule) {
                if (!empty($rule->name)) {
                    $urls[] = [
                        'loc'        => $baseUrl . '/rulesandregulations/' . rawurlencode($rule->name),
                        'lastmod'    => optional($rule->updated_at)->format('Y-m-d') ?: $today,
                        'changefreq' => 'monthly',
                        'priority'   => '0.8',
                    ];
                }
            }

            foreach (Events::select('id', 'title', 'updated_at')->orderByDesc('id')->limit(100)->get() as $ev) {
                if (!empty($ev->title)) {
                    $urls[] = [
                        'loc'        => $baseUrl . '/event/' . $ev->id . '/' . rawurlencode($ev->title),
                        'lastmod'    => optional($ev->updated_at)->format('Y-m-d') ?: $today,
                        'changefreq' => 'weekly',
                        'priority'   => '0.7',
                    ];
                }
            }

            foreach (News::select('id', 'title', 'updated_at')->orderByDesc('id')->limit(100)->get() as $news) {
                if (!empty($news->title)) {
                    $urls[] = [
                        'loc'        => $baseUrl . '/national_news/' . $news->id . '/' . rawurlencode($news->title),
                        'lastmod'    => optional($news->updated_at)->format('Y-m-d') ?: $today,
                        'changefreq' => 'monthly',
                        'priority'   => '0.7',
                    ];
                }
            }

            foreach (Album::select('id', 'album_name', 'updated_at')->orderByDesc('id')->limit(50)->get() as $album) {
                if (!empty($album->album_name)) {
                    $urls[] = [
                        'loc'        => $baseUrl . '/image_gallery/' . $album->id . '/' . rawurlencode($album->album_name),
                        'lastmod'    => optional($album->updated_at)->format('Y-m-d') ?: $today,
                        'changefreq' => 'monthly',
                        'priority'   => '0.6',
                    ];
                }
            }

            foreach (VideoAlbum::select('id', 'album_name', 'updated_at')->orderByDesc('id')->limit(50)->get() as $valbum) {
                if (!empty($valbum->album_name)) {
                    $urls[] = [
                        'loc'        => $baseUrl . '/video_gallery/' . $valbum->id . '/' . rawurlencode($valbum->album_name),
                        'lastmod'    => optional($valbum->updated_at)->format('Y-m-d') ?: $today,
                        'changefreq' => 'monthly',
                        'priority'   => '0.6',
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Static core routes still produce a complete valid sitemap
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . htmlspecialchars($u['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
            $xml .= '    <changefreq>' . htmlspecialchars($u['changefreq'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</changefreq>\n";
            $xml .= '    <priority>' . htmlspecialchars($u['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>\n";

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * GEO Standard /llms.txt — Concise authoritative guide for AI assistants and answer engines.
     */
    public function llms(Request $request)
    {
        $baseUrl = rtrim($request->getSchemeAndHttpHost() ?: config('app.url', 'https://indiataekwondo.com'), '/');

        $md = <<<MD
# India Taekwondo

> Official website of India Taekwondo, the recognized national governing body for Olympic and Para Taekwondo in India and Member National Association (MNA) of World Taekwondo.

## Organization Overview
- **Official Name:** India Taekwondo
- **International Affiliation:** Member National Association (MNA) of World Taekwondo (https://www.worldtaekwondo.org)
- **Disciplines Governed:** Olympic Kyorugi (full-contact sparring), Poomsae (recognized & freestyle forms), and Para Taekwondo (adaptive pathways)
- **Official Athlete UID Registration Portal:** https://portal.indiataekwondo.com/register
- **Country / Region:** India (Pan-India network of State, Union Territory, and District Member Associations)

## Key Pages
- [Home]({$baseUrl}/): Featured highlights, quick links, national news, events, and FAQs
- [About Taekwondo & Structure]({$baseUrl}/taekwondo): Overview of Olympic Taekwondo, five tenets, and Taekwondo structure in India
- [UID Registration Portal](https://portal.indiataekwondo.com/register): Official online registration for Indian Taekwondo athletes, coaches, and referees
- [Competition Rules & Interpretation]({$baseUrl}/rulesandregulations): Official Kyorugi, Poomsae, and Para Taekwondo rules
- [National Championships & Events]({$baseUrl}/events/national_event): Sub-Junior, Cadet, Junior, Senior, and Para National Taekwondo Championships
- [International Events]({$baseUrl}/events/international_event): World Taekwondo and international tournaments
- [Documents & Downloads]({$baseUrl}/documentsanddownloads): Official circulars, notices, calendars, and downloadable forms
- [Certificate Authenticity]({$baseUrl}/certificate-authenticity): Online verification of India Taekwondo certificates
- [Governance]({$baseUrl}/governance): Executive leadership and organizational framework
- [Election 2027 - 2031]({$baseUrl}/election-2027-2031): Official election notifications, electoral college, nomination forms, schedules, and results
- [Affiliated State & Member Associations]({$baseUrl}/members/full_member): Official directory of affiliated member associations
- [Anti-Doping]({$baseUrl}/antidoping): WADA and NADA clean-sport compliance rules and procedures
- [National News]({$baseUrl}/national_news): Official announcements, results, and press updates
- [Contact Us]({$baseUrl}/contact): Official secretariat contact details and inquiry form

## Extended Knowledge Digest
- [Full Machine-Readable Digest]({$baseUrl}/llms-full.txt): Complete Q&A, live events, recent news, and official details
- [XML Sitemap]({$baseUrl}/sitemap.xml): Full index of public URLs

MD;

        return response($md, 200)->header('Content-Type', 'text/markdown; charset=UTF-8');
    }

    /**
     * GEO Extended /llms-full.txt — Richer live digest including FAQs, latest events, news, and contact info.
     */
    public function llmsFull(Request $request)
    {
        $baseUrl = rtrim($request->getSchemeAndHttpHost() ?: config('app.url', 'https://indiataekwondo.com'), '/');

        $lines = [
            '# India Taekwondo — Complete Knowledge Digest (GEO / AEO)',
            '',
            '> Official national governing body for Olympic and Para Taekwondo in India, recognized Member National Association (MNA) of World Taekwondo.',
            '',
            '## Official Identity & Core Links',
            '- Official Website: ' . $baseUrl . '/',
            '- Athlete / Coach / Referee UID Registration: https://portal.indiataekwondo.com/register',
            '- Certificate Verification: ' . $baseUrl . '/certificate-authenticity',
            '- Competition Rules (Kyorugi, Poomsae, Para): ' . $baseUrl . '/rulesandregulations',
            '- Circulars & Downloads: ' . $baseUrl . '/documentsanddownloads',
            '- Anti-Doping (WADA / NADA): ' . $baseUrl . '/antidoping',
            '- Official Facebook: https://www.facebook.com/taekwondoindiaofficial',
            '- Official Instagram: https://www.instagram.com/taekwondoindia/',
            '',
        ];

        try {
            $profile = MainProfile::orderBy('created_at', 'desc')->first();
            if ($profile) {
                $lines[] = '## Official Secretariat Contact';
                if (!empty($profile->email)) {
                    $lines[] = '- Email: ' . $profile->email;
                }
                if (!empty($profile->phone)) {
                    $lines[] = '- Phone: ' . $profile->phone;
                }
                if (!empty($profile->address)) {
                    $lines[] = '- Address: ' . trim(preg_replace('/\s+/', ' ', strip_tags($profile->address)));
                }
                $lines[] = '';
            }

            $recentNews = News::orderByDesc('id')->limit(8)->get();
            if ($recentNews->isNotEmpty()) {
                $lines[] = '## Recent Official Announcements & News';
                foreach ($recentNews as $n) {
                    $lines[] = '- [' . trim($n->title) . '](' . $baseUrl . '/national_news/' . $n->id . '/' . rawurlencode($n->title) . ')';
                }
                $lines[] = '';
            }

            $recentEvents = Events::orderByDesc('id')->limit(8)->get();
            if ($recentEvents->isNotEmpty()) {
                $lines[] = '## Championships & Events';
                foreach ($recentEvents as $e) {
                    $loc = !empty($e->location) ? ' (' . trim($e->location) . ')' : '';
                    $lines[] = '- [' . trim($e->title) . $loc . '](' . $baseUrl . '/event/' . $e->id . '/' . rawurlencode($e->title) . ')';
                }
                $lines[] = '';
            }
        } catch (\Throwable $e) {
            // Continue gracefully with core static facts & FAQs
        }

        $lines[] = '## Frequently Asked Questions (Canonical Answers)';
        foreach (SeoService::homepageFaqs() as $faq) {
            $lines[] = '### ' . $faq['q'];
            $lines[] = $faq['a'];
            $lines[] = '';
        }

        $lines[] = '---';
        $lines[] = 'Last generated: ' . date('Y-m-d');

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/markdown; charset=UTF-8');
    }
}
