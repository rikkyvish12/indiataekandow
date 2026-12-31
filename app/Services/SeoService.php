<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SeoService
{
    /**
     * Canonical FAQ items used for both visible AEO FAQ UI and FAQPage JSON-LD schema.
     * Written in clear, voice-friendly plain English (40-55 words each) for answer engines.
     */
    public static function homepageFaqs(): array
    {
        return [
            [
                'q' => 'What is India Taekwondo?',
                'a' => 'India Taekwondo is the official national governing body for Olympic and Para Taekwondo in India. As the Member National Association of World Taekwondo, it runs national events, trains coaches and referees, and supports state bodies across India so athletes can compete at Asian and Olympic levels.',
                'upvotes' => 42,
            ],
            [
                'q' => 'How do athletes, coaches, and referees register for an India Taekwondo UID?',
                'a' => 'Athletes, coaches, and referees can register online at https://portal.indiataekwondo.com/register. Pick your role, enter your details matching your government ID, and upload your birth certificate and Aadhaar card. A valid UID is required to enter district, state, zonal, and national events.',
                'upvotes' => 68,
            ],
            [
                'q' => 'How can I verify an official certificate online?',
                'a' => 'Visit the Certificate Authenticity page at /certificate-authenticity to confirm whether a merit or event certificate is genuine. You can also email indiataekwondo2020@gmail.com with the athlete name, event title, and certificate number so the secretariat can verify it against official records.',
                'upvotes' => 35,
            ],
            [
                'q' => 'Which competition formats are governed by India Taekwondo?',
                'a' => 'India Taekwondo governs three official formats set by World Taekwondo: Kyorugi (Olympic full-contact sparring with electronic scoring), Poomsae (recognized and freestyle technical forms), and Para Kyorugi and Para Poomsae pathways for para-athletes competing at national and Paralympic levels.',
                'upvotes' => 29,
            ],
            [
                'q' => 'Where can I download official competition rules, circulars, and forms?',
                'a' => 'Official rules for sparring, forms, and para events are posted on the Rules & Regulations page (/rulesandregulations). All circulars, election notices, event calendars, and forms are published under Documents & Downloads (/documentsanddownloads) and Election 2027 - 2031 (/election-2027-2031).',
                'upvotes' => 31,
            ],
            [
                'q' => 'Does India Taekwondo follow WADA and NADA anti-doping rules?',
                'a' => 'Yes. India Taekwondo enforces clean sport standards under the World Anti-Doping Agency (WADA), the National Anti-Doping Agency (NADA), and World Taekwondo rules. Full clean-sport notices, testing rules, and age-check safeguards are posted on the Anti-Doping page (/antidoping).',
                'upvotes' => 24,
            ],
        ];
    }

    /**
     * Build complete SEO, AEO, and GEO payload for the current public request.
     */
    public function resolve(Request $request, $profile = null, $defaults = null, ?string $pageTitleOverride = null): array
    {
        $baseUrl = rtrim($request->getSchemeAndHttpHost() ?: config('app.url', 'https://indiataekwondo.com'), '/');
        $path = '/' . ltrim($request->path(), '/');
        if ($path === '//') {
            $path = '/';
        }
        $canonical = $path === '/' ? $baseUrl . '/' : $baseUrl . $path;

        $siteName = 'India Taekwondo';
        $defaultImage = $this->resolveShareImage($baseUrl, $defaults);

        $meta = $this->matchRouteMeta($path, $pageTitleOverride, $siteName);
        $meta['site_name'] = $siteName;
        $meta['canonical'] = $canonical;
        $meta['base_url'] = $baseUrl;
        $meta['og_image'] = $defaultImage;
        $meta['locale'] = 'en_IN';
        $meta['robots'] = $this->isIndexable($path)
            ? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'
            : 'noindex, nofollow';

        $meta['json_ld'] = $this->buildJsonLd($meta, $path, $baseUrl, $profile, $defaults);

        return $meta;
    }

    protected function resolveShareImage(string $baseUrl, $defaults): string
    {
        $candidates = [];
        if (!empty($defaults) && !empty($defaults->background) && $defaults->background !== 'text') {
            $candidates[] = $defaults->background;
        }
        if (!empty($defaults) && !empty($defaults->logo) && $defaults->logo !== 'text') {
            $candidates[] = $defaults->logo;
        }
        $candidates[] = '/assets/web_logo.png';

        foreach ($candidates as $cand) {
            if (preg_match('#^https?://#i', $cand)) {
                return $cand;
            }
            $rel = '/' . ltrim($cand, '/');
            if (is_file(public_path(ltrim($rel, '/')))) {
                return $baseUrl . $rel;
            }
        }

        return $baseUrl . '/assets/web_logo.png';
    }

    protected function isIndexable(string $path): bool
    {
        $blocked = ['/admin', '/event_admin', '/assoc_admin', '/login', '/register', '/password', '/account', '/home'];
        foreach ($blocked as $prefix) {
            if ($path === $prefix || strpos($path, $prefix . '/') === 0) {
                return false;
            }
        }
        return true;
    }

    protected function matchRouteMeta(string $path, ?string $pageTitleOverride, string $siteName): array
    {
        $routes = [
            '/' => [
                'title'       => 'India Taekwondo — National Olympic Governing Body',
                'description' => 'Official site of India Taekwondo, Member National Association of World Taekwondo. UID registration, national championships, rules, and official updates.',
                'keywords'    => 'India Taekwondo, World Taekwondo India, Olympic Taekwondo India, UID Registration, Kyorugi, Poomsae, Para Taekwondo, National Championship India',
                'og_type'     => 'website',
                'schema_type' => 'WebPage',
                'include_faq' => true,
            ],
            '/taekwondo' => [
                'title'       => 'About Taekwondo & Olympic Structure | India Taekwondo',
                'description' => 'Learn about Olympic Taekwondo in India, the five tenets, Kyorugi, Poomsae, Para Taekwondo, and India Taekwondo organizational structure under World Taekwondo.',
                'keywords'    => 'About India Taekwondo, Taekwondo India, Olympic Taekwondo, Taekwondo structure India, World Taekwondo',
                'og_type'     => 'article',
                'schema_type' => 'AboutPage',
            ],
            '/governance' => [
                'title'       => 'Governance & Executive Structure | India Taekwondo',
                'description' => 'Explore the official governance structure, office bearers, and leadership framework of India Taekwondo.',
                'keywords'    => 'India Taekwondo governance, Taekwondo leadership India, office bearers India Taekwondo',
                'og_type'     => 'website',
                'schema_type' => 'AboutPage',
            ],
            '/election-2027-2031' => [
                'title'       => 'Election 2027 - 2031 — Official Notices, Schedule & Electoral College | India Taekwondo',
                'description' => 'Official India Taekwondo Election 2027 - 2031 notifications, electoral college list, nomination forms, returning officer notices, schedules, and results.',
                'keywords'    => 'India Taekwondo Election 2027 - 2031, India Taekwondo electoral college, Taekwondo election India, nomination form India Taekwondo',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ],
            '/secretariat' => [
                'title'       => 'Secretariat | India Taekwondo',
                'description' => 'Official Secretariat administration and leadership directory of India Taekwondo.',
                'keywords'    => 'India Taekwondo secretariat, Taekwondo administration India',
                'og_type'     => 'website',
                'schema_type' => 'WebPage',
            ],
            '/management' => [
                'title'       => 'Management Team | India Taekwondo',
                'description' => 'Meet the management team overseeing operations, competitions, and athlete programs at India Taekwondo.',
                'keywords'    => 'India Taekwondo management, Taekwondo officials India',
                'og_type'     => 'website',
                'schema_type' => 'WebPage',
            ],
            '/department' => [
                'title'       => 'Departments | India Taekwondo',
                'description' => 'Technical, referee, coaching, and administrative departments of India Taekwondo.',
                'keywords'    => 'India Taekwondo departments, Taekwondo referee coaching India',
                'og_type'     => 'website',
                'schema_type' => 'WebPage',
            ],
            '/petrons_and_advisor' => [
                'title'       => 'Patrons & Advisers | India Taekwondo',
                'description' => 'Distinguished Patrons and Advisers guiding the growth of Olympic Taekwondo in India.',
                'keywords'    => 'India Taekwondo patrons, advisers India Taekwondo',
                'og_type'     => 'website',
                'schema_type' => 'WebPage',
            ],
            '/documentsanddownloads' => [
                'title'       => 'Official Documents, Circulars & Downloads | India Taekwondo',
                'description' => 'Download official India Taekwondo circulars, notifications, affiliation forms, selection policies, and championship documents.',
                'keywords'    => 'India Taekwondo circulars, Taekwondo forms download, official notices India Taekwondo',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ],
            '/rulesandregulations' => [
                'title'       => 'Competition Rules & Interpretation (Kyorugi, Poomsae, Para) | India Taekwondo',
                'description' => 'Official World Taekwondo and India Taekwondo Competition Rules & Interpretation for Kyorugi, Poomsae, and Para Taekwondo.',
                'keywords'    => 'Taekwondo competition rules, Kyorugi rules, Poomsae rules, Para Taekwondo rules, India Taekwondo rules',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ],
            '/certificate-authenticity' => [
                'title'       => 'Certificate Authenticity & Verification | India Taekwondo',
                'description' => 'Verify the authenticity of official India Taekwondo national championship, participation, and merit certificates online.',
                'keywords'    => 'India Taekwondo certificate verification, verify Taekwondo certificate India, certificate authenticity',
                'og_type'     => 'website',
                'schema_type' => 'WebPage',
            ],
            '/national_news' => [
                'title'       => 'National Taekwondo News & Announcements | India Taekwondo',
                'description' => 'Latest official news, championship updates, selection announcements, and press releases from India Taekwondo.',
                'keywords'    => 'India Taekwondo news, National Taekwondo championship news, Taekwondo India updates',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ],
            '/international_news' => [
                'title'       => 'International Taekwondo News | India Taekwondo',
                'description' => 'World Taekwondo updates, Asian Taekwondo news, and international championship highlights featuring Team India.',
                'keywords'    => 'World Taekwondo news, International Taekwondo India, Team India Taekwondo',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ],
            '/antidoping' => [
                'title'       => 'Anti-Doping Policy (WADA & NADA Compliance) | India Taekwondo',
                'description' => 'Clean-sport anti-doping guidelines, WADA/NADA compliance rules, and athlete testing procedures published by India Taekwondo.',
                'keywords'    => 'India Taekwondo anti-doping, WADA NADA Taekwondo India, clean sport Taekwondo',
                'og_type'     => 'article',
                'schema_type' => 'WebPage',
            ],
            '/halloffame' => [
                'title'       => 'India Taekwondo Hall of Fame | India Taekwondo',
                'description' => 'Celebrating iconic athletes, coaches, and pioneers honored in the India Taekwondo Hall of Fame.',
                'keywords'    => 'India Taekwondo Hall of Fame, famous Indian Taekwondo players',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ],
            '/awards_and_honorured' => [
                'title'       => 'Awards & Honours | India Taekwondo',
                'description' => 'National awards, honours, and recognitions earned by India Taekwondo athletes, coaches, and officials.',
                'keywords'    => 'India Taekwondo awards, Taekwondo honours India',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ],
            '/image_gallery' => [
                'title'       => 'Photo Gallery | India Taekwondo',
                'description' => 'Official championship photography and event photo albums from India Taekwondo national and international tournaments.',
                'keywords'    => 'India Taekwondo photo gallery, Taekwondo tournament photos India',
                'og_type'     => 'website',
                'schema_type' => 'ImageGallery',
            ],
            '/video_gallery' => [
                'title'       => 'Video Gallery & Match Highlights | India Taekwondo',
                'description' => 'Watch official Kyorugi, Poomsae, and championship video highlights from India Taekwondo events.',
                'keywords'    => 'India Taekwondo videos, Taekwondo match highlights India',
                'og_type'     => 'website',
                'schema_type' => 'VideoGallery',
            ],
            '/contact' => [
                'title'       => 'Contact India Taekwondo | Official Secretariat & Support',
                'description' => 'Contact India Taekwondo for UID registration assistance, championship queries, state affiliation inquiries, and official secretariat correspondence.',
                'keywords'    => 'Contact India Taekwondo, India Taekwondo email phone, Taekwondo secretariat India',
                'og_type'     => 'website',
                'schema_type' => 'ContactPage',
            ],
            '/results' => [
                'title'       => 'Championship Results & Medalists | India Taekwondo',
                'description' => 'Official competition results, medal standings, and downloadable result sheets from India Taekwondo championships.',
                'keywords'    => 'India Taekwondo results, National Taekwondo Championship results',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ],
        ];

        if (isset($routes[$path])) {
            return $routes[$path];
        }

        // Prefix-based dynamic routes (events, rules details, news details, members, committees, galleries)
        if (strpos($path, '/events/national_event') === 0) {
            return [
                'title'       => 'National Taekwondo Championships & Calendar | India Taekwondo',
                'description' => 'Official calendar, schedules, venues, and details of Sub-Junior, Cadet, Junior, Senior, and Para National Taekwondo Championships in India.',
                'keywords'    => 'National Taekwondo Championship India, India Taekwondo events calendar, Sub-Junior Cadet Junior Senior Taekwondo',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ];
        }
        if (strpos($path, '/events/international_event') === 0) {
            return [
                'title'       => 'International Taekwondo Events & World Championships | India Taekwondo',
                'description' => 'Upcoming and past World Taekwondo, Asian, and international championship schedules featuring India Taekwondo athletes.',
                'keywords'    => 'International Taekwondo events, World Taekwondo championships, Team India Taekwondo',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ];
        }
        if (strpos($path, '/event/') === 0) {
            $slug = urldecode(last(explode('/', trim($path, '/'))) ?: 'Championship Event');
            $cleanTitle = Str::title(str_replace(['-', '_'], ' ', $slug));
            return [
                'title'       => $cleanTitle . ' | India Taekwondo Events',
                'description' => 'Official event information, venue details, schedule, and participation guidelines for ' . $cleanTitle . ' sanctioned by India Taekwondo.',
                'keywords'    => $cleanTitle . ', India Taekwondo event, Taekwondo championship India',
                'og_type'     => 'article',
                'schema_type' => 'SportsEvent',
                'event_name'  => $cleanTitle,
            ];
        }
        if (strpos($path, '/national_news/') === 0) {
            $slug = urldecode(last(explode('/', trim($path, '/'))) ?: 'News Update');
            $cleanTitle = Str::title(str_replace(['-', '_'], ' ', $slug));
            return [
                'title'       => $cleanTitle . ' | India Taekwondo News',
                'description' => 'Read the official India Taekwondo news update: ' . $cleanTitle . '.',
                'keywords'    => $cleanTitle . ', India Taekwondo news, Olympic Taekwondo India',
                'og_type'     => 'article',
                'schema_type' => 'NewsArticle',
                'headline'    => $cleanTitle,
            ];
        }
        if (strpos($path, '/rulesandregulations/') === 0) {
            $rule = urldecode(last(explode('/', trim($path, '/'))) ?: 'Competition Rules');
            return [
                'title'       => $rule . ' Competition Rules | India Taekwondo',
                'description' => 'Official ' . $rule . ' competition rules, scoring guidelines, and interpretation published by India Taekwondo under World Taekwondo standards.',
                'keywords'    => $rule . ' Taekwondo rules, World Taekwondo ' . $rule . ', India Taekwondo rules',
                'og_type'     => 'article',
                'schema_type' => 'WebPage',
            ];
        }
        if (strpos($path, '/members/') === 0) {
            $seg = Str::title(str_replace(['-', '_'], ' ', urldecode(last(explode('/', trim($path, '/'))) ?: 'Members')));
            return [
                'title'       => $seg . ' — Affiliated State & District Members | India Taekwondo',
                'description' => 'Official directory of affiliated State, UT, District, and Associate Member Taekwondo associations recognized by India Taekwondo.',
                'keywords'    => 'India Taekwondo affiliated state associations, ' . $seg . ', Taekwondo clubs India',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ];
        }
        if (strpos($path, '/committee_commission') === 0) {
            return [
                'title'       => 'Committees & Commissions | India Taekwondo',
                'description' => 'Official committees and commissions supporting governance, athlete welfare, refereeing, and technical excellence at India Taekwondo.',
                'keywords'    => 'India Taekwondo committees, Taekwondo commissions India',
                'og_type'     => 'website',
                'schema_type' => 'CollectionPage',
            ];
        }

        // Generic clean fallback for any other route
        $cleanOverride = trim((string) $pageTitleOverride);
        $title = $cleanOverride !== '' ? ($cleanOverride . ' | ' . $siteName) : ($siteName . ' — Official Olympic Taekwondo Website');

        return [
            'title'       => $title,
            'description' => 'Official website of India Taekwondo — Member National Association of World Taekwondo, promoting Olympic Kyorugi, Poomsae, and Para Taekwondo across India.',
            'keywords'    => 'India Taekwondo, World Taekwondo, Olympic Taekwondo India, Kyorugi, Poomsae, Para Taekwondo',
            'og_type'     => 'website',
            'schema_type' => 'WebPage',
        ];
    }

    protected function buildJsonLd(array $meta, string $path, string $baseUrl, $profile, $defaults): array
    {
        $orgId = $baseUrl . '/#organization';
        $siteId = $baseUrl . '/#website';
        $pageId = $meta['canonical'] . '#webpage';

        $logoUrl = $baseUrl . '/assets/web_logo.png';
        if (!empty($defaults) && !empty($defaults->logo) && $defaults->logo !== 'text') {
            $logoUrl = preg_match('#^https?://#i', $defaults->logo)
                ? $defaults->logo
                : $baseUrl . '/' . ltrim($defaults->logo, '/');
        }

        $orgNode = [
            '@type'       => 'SportsOrganization',
            '@id'         => $orgId,
            'name'        => 'India Taekwondo',
            'url'         => $baseUrl . '/',
            'sport'       => 'Taekwondo',
            'logo'        => [
                '@type' => 'ImageObject',
                'url'   => $logoUrl,
            ],
            'image'       => $meta['og_image'],
            'description' => 'Official national governing body for Olympic and Para Taekwondo in India and Member National Association of World Taekwondo.',
            'areaServed'  => [
                '@type' => 'Country',
                'name'  => 'India',
            ],
            'memberOf'    => [
                '@type' => 'SportsOrganization',
                'name'  => 'World Taekwondo',
                'url'   => 'https://www.worldtaekwondo.org',
            ],
            'knowsAbout'  => [
                'Olympic Taekwondo',
                'Kyorugi',
                'Poomsae',
                'Para Taekwondo',
                'World Taekwondo Competition Rules',
                'Taekwondo UID Registration',
                'National Taekwondo Championships in India',
                'WADA and NADA Anti-Doping Compliance',
            ],
            'sameAs'      => [
                'https://www.facebook.com/taekwondoindiaofficial',
                'https://www.instagram.com/taekwondoindia/',
                'https://portal.indiataekwondo.com/register',
            ],
        ];

        $contactPoint = ['@type' => 'ContactPoint', 'contactType' => 'customer support', 'areaServed' => 'IN', 'availableLanguage' => ['English', 'Hindi']];
        if (!empty($profile->email)) {
            $contactPoint['email'] = $profile->email;
        }
        if (!empty($profile->phone)) {
            $contactPoint['telephone'] = $profile->phone;
        }
        $orgNode['contactPoint'] = [$contactPoint];

        $publishedIso = '2023-09-06T00:00:00+05:30';
        $modifiedIso = now()->setTimezone('Asia/Kolkata')->startOfDay()->toIso8601String();

        $graph = [
            $orgNode,
            [
                '@type'           => 'WebSite',
                '@id'             => $siteId,
                'url'             => $baseUrl . '/',
                'name'            => 'India Taekwondo',
                'description'     => 'Official portal of India Taekwondo, the national governing body for Olympic Kyorugi, Poomsae, and Para Taekwondo in India.',
                'inLanguage'      => 'en-IN',
                'publisher'       => ['@id' => $orgId],
                'potentialAction' => [
                    '@type'       => 'SearchAction',
                    'target'      => [
                        '@type'       => 'EntryPoint',
                        'urlTemplate' => $baseUrl . '/national_news?q={search_term_string}',
                    ],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@type'         => in_array($meta['schema_type'], ['WebPage', 'AboutPage', 'CollectionPage', 'ContactPage', 'ImageGallery', 'VideoGallery'], true)
                    ? $meta['schema_type']
                    : 'WebPage',
                '@id'           => $pageId,
                'url'           => $meta['canonical'],
                'name'          => $meta['title'],
                'description'   => $meta['description'],
                'inLanguage'    => 'en-IN',
                'datePublished' => $publishedIso,
                'dateModified'  => $modifiedIso,
                'author'        => ['@id' => $orgId],
                'publisher'     => ['@id' => $orgId],
                'isPartOf'      => ['@id' => $siteId],
                'about'         => ['@id' => $orgId],
                'speakable'     => [
                    '@type'       => 'SpeakableSpecification',
                    'cssSelector' => ['h1', '.tkd-hero-sub', '.tkd-answer-copy', '.tkd-faq-a'],
                ],
            ],
        ];

        // BreadcrumbList for all pages (including Home for clear hierarchy)
        $segments = $path === '/' ? [] : array_values(array_filter(explode('/', trim($path, '/'))));
        $items = [
            [
                '@type'    => 'ListItem',
                'position' => 1,
                'name'     => 'Home',
                'item'     => $baseUrl . '/',
            ],
        ];
        $running = '';
        foreach ($segments as $idx => $seg) {
            $running .= '/' . $seg;
            $label = Str::title(str_replace(['-', '_'], ' ', urldecode($seg)));
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 2,
                'name'     => $label,
                'item'     => $baseUrl . $running,
            ];
        }
        $graph[] = [
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        ];

        // NewsArticle / SportsEvent schema on detail pages
        if (($meta['schema_type'] ?? '') === 'NewsArticle') {
            $graph[] = [
                '@type'            => 'NewsArticle',
                'headline'         => $meta['headline'] ?? $meta['title'],
                'description'      => $meta['description'],
                'image'            => $meta['og_image'],
                'mainEntityOfPage' => ['@id' => $pageId],
                'author'           => ['@id' => $orgId],
                'publisher'        => ['@id' => $orgId],
                'inLanguage'       => 'en-IN',
            ];
        } elseif (($meta['schema_type'] ?? '') === 'SportsEvent') {
            $graph[] = [
                '@type'       => 'SportsEvent',
                'name'        => $meta['event_name'] ?? $meta['title'],
                'description' => $meta['description'],
                'sport'       => 'Taekwondo',
                'url'         => $meta['canonical'],
                'organizer'   => ['@id' => $orgId],
                'location'    => [
                    '@type'   => 'Place',
                    'name'    => 'India',
                    'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'IN'],
                ],
            ];
        }

        // FAQPage schema on Homepage (matches visible AEO FAQ accordion 1:1)
        if (!empty($meta['include_faq'])) {
            $faqEntities = [];
            foreach (self::homepageFaqs() as $faq) {
                $answerNode = [
                    '@type'       => 'Answer',
                    'text'        => $faq['a'],
                    'dateCreated' => $publishedIso,
                    'upvoteCount' => $faq['upvotes'] ?? 20,
                    'author'      => ['@id' => $orgId],
                ];
                $faqEntities[] = [
                    '@type'           => 'Question',
                    'name'            => $faq['q'],
                    'text'            => $faq['q'],
                    'dateCreated'     => $publishedIso,
                    'upvoteCount'     => $faq['upvotes'] ?? 20,
                    'author'          => ['@id' => $orgId],
                    'acceptedAnswer'  => $answerNode,
                    'suggestedAnswer' => [$answerNode],
                ];
            }
            $graph[] = [
                '@type'         => 'FAQPage',
                'name'          => 'India Taekwondo Frequently Asked Questions',
                'description'   => 'Official answers on UID registration, competition disciplines, rules, certificate verification, and clean-sport policies from India Taekwondo.',
                'datePublished' => $publishedIso,
                'dateModified'  => $modifiedIso,
                'author'        => ['@id' => $orgId],
                'mainEntity'    => $faqEntities,
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph'   => $graph,
        ];
    }
}
