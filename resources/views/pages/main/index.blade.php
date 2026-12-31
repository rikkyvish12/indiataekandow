@extends('layouts.main.main')
@section('title')
Home
@endsection

@section('content')
<div class="main-content tkd-home">

    {{-- ================= FULL-WIDTH MULTI-TRANSITION OLYMPIC HERO SLIDESHOW ================= --}}
    @php
        $heroSlides = [];
        $seenImages = [];
        $seenHashes = [];
        $defaultDesc = 'Official national governing body for Olympic Taekwondo in India — nurturing athletes, coaches, and referees from grassroots dojangs to the global podium.';

        // Helper to validate local paths, deduplicate by path & content hash, and cache-bust
        $addHeroSlide = function ($path, $desc = null, $url = null, $btn = null) use (&$heroSlides, &$seenImages, &$seenHashes, $defaultDesc) {
            $raw = trim((string) $path);
            if ($raw === '' || $raw === 'text') {
                return;
            }
            $normKey = strtolower(ltrim($raw, '/'));
            if (isset($seenImages[$normKey])) {
                return;
            }

            if (preg_match('#^https?://#i', $raw)) {
                $finalUrl = $raw;
            } else {
                $rel = '/' . ltrim($raw, '/');
                $full = public_path(ltrim($rel, '/'));
                if (!is_file($full)) {
                    return;
                }
                $hash = @md5_file($full);
                if ($hash && isset($seenHashes[$hash])) {
                    return;
                }
                if ($hash) {
                    $seenHashes[$hash] = true;
                }
                $finalUrl = url($rel) . '?v=' . filemtime($full);
            }

            $seenImages[$normKey] = true;
            $cleanDesc = trim(strip_tags((string) ($desc ?? '')));
            $heroSlides[] = [
                'image' => $finalUrl,
                'desc'  => $cleanDesc !== '' ? \Illuminate\Support\Str::limit($cleanDesc, 175) : $defaultDesc,
                'url'   => !empty($url) ? $url : url('/events/national_event'),
                'btn'   => !empty($btn) ? $btn : 'Explore More',
            ];
        };

        // 1. Primary Hero Background from Admin -> Home -> Defaults (fallback: built-in arena photo)
        $primaryPath = (!empty($defaults) && !empty($defaults->background) && $defaults->background !== 'text')
            ? $defaults->background
            : '/images/hero-taekwondo-arena.jpg';
        $addHeroSlide($primaryPath, $defaultDesc, url('/events/national_event'), 'Explore More');

        // 2. Curated India Taekwondo Arena Action Slides
        $addHeroSlide('/images/hero-taekwondo-arena-2.jpg', $defaultDesc, url('/events/national_event'), 'Explore More');
        $addHeroSlide('/images/hero-taekwondo-arena-3.jpg', $defaultDesc, url('/events/national_event'), 'Explore More');

        // 3. Additional slides uploaded from Admin -> Home -> Slider (auto-deduplicated & skips missing files)
        if (!empty($sliders)) {
            foreach ($sliders as $item) {
                $addHeroSlide(
                    $item->backgroundImage ?? '',
                    $item->description ?? '',
                    $item->url ?? '',
                    $item->linkButtonText ?? ''
                );
            }
        }

        // Fallback safeguard
        if (empty($heroSlides)) {
            $addHeroSlide('/images/hero-taekwondo-arena.jpg', $defaultDesc, url('/events/national_event'), 'Explore More');
        }
    @endphp
    <section class="tkd-hero tkd-hero-fullbg" id="top" aria-label="Featured Taekwondo Highlights">
        <div class="tkd-hero-bg-slideshow" id="tkdHeroBgSlideshow" aria-hidden="true">
            @foreach ($heroSlides as $i => $slide)
                <div class="tkd-bg-slide {{ $i === 0 ? 'is-active' : '' }}"
                     style="background-image: url('{{ $slide['image'] }}');"
                     data-desc="{{ $slide['desc'] }}"
                     data-url="{{ $slide['url'] }}"
                     data-btn="{{ $slide['btn'] }}"></div>
            @endforeach
        </div>
        <div class="tkd-hero-scrim" aria-hidden="true"></div>

        <div class="container position-relative">
            <div class="tkd-hero-single">
                <div class="tkd-hero-box" data-reveal>
                    <div class="tkd-hero-badge">
                        <span class="tkd-live-dot"></span>
                        <span>Official Member National Association · World Taekwondo</span>
                    </div>
                    <h1 id="hero-heading" class="tkd-hero-title">
                        Empowering <span class="tkd-text-gradient">India Taekwondo</span> Champions
                    </h1>
                    <p class="tkd-hero-sub" id="heroSub">
                        {{ $heroSlides[0]['desc'] }}
                    </p>
                    <div class="tkd-hero-actions">
                        <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer" class="tkd-btn tkd-btn-primary">
                            <i class="fas fa-id-card"></i>
                            <span>UID Registration</span>
                            <i class="fas fa-arrow-right tkd-btn-arrow"></i>
                        </a>
                        <a id="heroLink"
                           href="{{ $heroSlides[0]['url'] }}"
                           class="tkd-btn tkd-btn-glass"
                           @if(preg_match('#^https?://#i', $heroSlides[0]['url'])) target="_blank" rel="noopener noreferrer" @endif>
                           <span>{{ $heroSlides[0]['btn'] }}</span>
                           <i class="fas fa-arrow-right tkd-btn-arrow"></i>
                        </a>
                    </div>

                    <div class="tkd-hero-metrics">
                        <div class="tkd-hm-item">
                            <span class="tkd-hm-dot red"></span>
                            <div>
                                <strong>Olympic Sport</strong>
                                <span>Kyorugi &amp; Poomsae</span>
                            </div>
                        </div>
                        <div class="tkd-hm-item">
                            <span class="tkd-hm-dot blue"></span>
                            <div>
                                <strong>Para Taekwondo</strong>
                                <span>Paralympic Pathway</span>
                            </div>
                        </div>
                        <div class="tkd-hm-item">
                            <span class="tkd-hm-dot green"></span>
                            <div>
                                <strong>Pan-India Network</strong>
                                <span>States &amp; UT Associations</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(count($heroSlides) > 1)
        <div class="tkd-hero-bg-controls" aria-label="Hero slideshow controls">
            <span class="tkd-slide-counter" id="heroSlideCounter">01 / {{ str_pad(count($heroSlides), 2, '0', STR_PAD_LEFT) }}</span>
            <div class="tkd-bg-dots" role="tablist" aria-label="Hero background slides">
                @foreach ($heroSlides as $i => $slide)
                    <button type="button" class="tkd-bg-dot {{ $i === 0 ? 'is-active' : '' }}" data-bg-slide-to="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}">
                        <span class="tkd-bg-dot-fill"></span>
                    </button>
                @endforeach
            </div>
            <div class="tkd-bg-arrows">
                <button type="button" class="tkd-bg-arrow" data-bg-prev aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
                <button type="button" class="tkd-bg-arrow" data-bg-next aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
        @endif
    </section>

    {{-- ================= CLEAN LIGHT KINETIC TENETS RIBBON ================= --}}
    <div class="tkd-tenet-strip" aria-label="Five Tenets of Taekwondo">
        <div class="tkd-tenet-track">
            @for ($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                <span class="tkd-tenet-pill"><i class="dot red"></i> Courtesy <em>예의</em></span>
                <span class="tkd-tenet-pill"><i class="dot blue"></i> Integrity <em>염치</em></span>
                <span class="tkd-tenet-pill"><i class="dot red"></i> Perseverance <em>인내</em></span>
                <span class="tkd-tenet-pill"><i class="dot blue"></i> Self-Control <em>극기</em></span>
                <span class="tkd-tenet-pill"><i class="dot green"></i> Indomitable Spirit <em>백절불굴</em></span>
                <span class="tkd-tenet-pill"><i class="dot red"></i> India Taekwondo <em>태권도</em></span>
            @endfor
        </div>
    </div>

    {{-- ================= INTERACTIVE QUICK ACCESS BENTO BAR ================= --}}
    <section class="tkd-quickbar" aria-label="Quick Links">
        <div class="container">
            <div class="tkd-quick-grid">
                <a href="{{ url('/events/national_event') }}" class="tkd-quick-item tkd-spotlight" data-reveal>
                    <span class="tkd-q-ico red"><i class="fas fa-trophy"></i></span>
                    <div>
                        <strong>National Events</strong>
                        <span>Championships &amp; calendar</span>
                    </div>
                    <i class="fas fa-arrow-right tkd-q-arrow"></i>
                </a>
                <a href="{{ isset($rules) && count($rules) ? url('rulesandregulations/'.$rules->sortBy('name')->first()->name) : url('rulesandregulations') }}" class="tkd-quick-item tkd-spotlight" data-reveal="delay-1">
                    <span class="tkd-q-ico blue"><i class="fas fa-gavel"></i></span>
                    <div>
                        <strong>Competition Rules</strong>
                        <span>Kyorugi, Poomsae &amp; Para</span>
                    </div>
                    <i class="fas fa-arrow-right tkd-q-arrow"></i>
                </a>
                <a href="{{ url('documentsanddownloads') }}" class="tkd-quick-item tkd-spotlight" data-reveal="delay-2">
                    <span class="tkd-q-ico slate"><i class="fas fa-file-alt"></i></span>
                    <div>
                        <strong>Circulars &amp; Forms</strong>
                        <span>Official notices &amp; downloads</span>
                    </div>
                    <i class="fas fa-arrow-right tkd-q-arrow"></i>
                </a>
                <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer" class="tkd-quick-item highlight" data-reveal="delay-3">
                    <span class="tkd-q-ico white"><i class="fas fa-user-plus"></i></span>
                    <div>
                        <strong>UID Registration</strong>
                        <span>Athlete, Coach &amp; Referee ID</span>
                    </div>
                    <i class="fas fa-external-link-alt tkd-q-arrow"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- ================= LATEST NEWS & CHAMPIONSHIP UPDATES ================= --}}
    @if(count($news) > 0)
    <section class="tkd-section tkd-news-section" id="news">
        <div class="container">
            <div class="tkd-sec-head" data-reveal>
                <div>
                    <span class="tkd-kicker">Championship Desk</span>
                    <h2 id="news-heading" class="tkd-heading">Latest News &amp; <span>Updates</span></h2>
                </div>
                <div class="tkd-sec-links">
                    <a href="{{ url('national_news') }}" class="tkd-link-btn">National News <i class="fas fa-arrow-right"></i></a>
                    <a href="{{ url('international_news') }}" class="tkd-link-btn muted">International <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            @php
                $indianFallbackImg = asset('images/tae_win_1738566434.jpg');
                $resolveNewsImg = function ($item) use ($indianFallbackImg) {
                    $rawCover = trim((string) ($item->coverImage ?? ''));
                    if ($rawCover === '') {
                        return $indianFallbackImg;
                    }
                    if (preg_match('#^https?://#i', $rawCover) || substr($rawCover, 0, 1) === '/') {
                        return $rawCover;
                    }
                    return asset($rawCover);
                };
                $leadNews = $news->first();
                $gridNews = $news->slice(1, 6);
            @endphp

            <div class="tkd-news-layout">
                @if($leadNews)
                    @php
                        $leadIsIntl = $leadNews->type == 'international_news';
                        $leadLink = $leadIsIntl ? $leadNews->link : url('/'.$leadNews->type.'/'.$leadNews->id.'/'.$leadNews->title);
                        $leadImg = \App\Services\WebpImageService::attrs($resolveNewsImg($leadNews), 720, 440);
                        $leadTs = strtotime((string) $leadNews->Date) ?: time();
                    @endphp
                    <a class="tkd-news-featured tkd-spotlight" href="{{ $leadLink }}" data-reveal @if($leadIsIntl) target="_blank" rel="noopener noreferrer" @endif>
                        <div class="tkd-nf-media">
                            <img src="{{ $leadImg['src'] }}" alt="{{ $leadNews->title }}" width="{{ $leadImg['width'] }}" height="{{ $leadImg['height'] }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ $indianFallbackImg }}';">
                            <span class="tkd-cat-pill {{ $leadIsIntl ? 'blue' : 'red' }}">{{ $leadIsIntl ? 'International' : 'National' }}</span>
                        </div>
                        <div class="tkd-nf-body">
                            <div class="tkd-news-meta">
                                <span><i class="far fa-calendar-alt" aria-hidden="true"></i> <time datetime="{{ date('Y-m-d', $leadTs) }}">{{ date('d M Y', $leadTs) }}</time></span>
                                <span class="tkd-meta-tag">Featured</span>
                            </div>
                            <h3 id="news-featured-{{ $leadNews->id }}">{{ $leadNews->title }}</h3>
                            @if(!empty($leadNews->description))
                                <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($leadNews->description)), 165) }}</p>
                            @endif
                            <span class="tkd-read-more">Read Full Story <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                        </div>
                    </a>
                @endif

                @if($gridNews->count() > 0)
                    <div class="tkd-news-grid">
                        @foreach ($gridNews as $idx => $item)
                            @php
                                $isIntl = $item->type == 'international_news';
                                $link = $isIntl ? $item->link : url('/'.$item->type.'/'.$item->id.'/'.$item->title);
                                $delayAttr = 'delay-' . (($idx % 3) + 1);
                                $itemImg = \App\Services\WebpImageService::attrs($resolveNewsImg($item), 480, 320);
                                $itemTs = strtotime((string) $item->Date) ?: time();
                            @endphp
                            <a class="tkd-news-card tkd-spotlight" href="{{ $link }}" data-reveal="{{ $delayAttr }}" @if($isIntl) target="_blank" rel="noopener noreferrer" @endif>
                                <div class="tkd-nc-thumb">
                                    <img src="{{ $itemImg['src'] }}" alt="{{ $item->title }}" width="{{ $itemImg['width'] }}" height="{{ $itemImg['height'] }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ $indianFallbackImg }}';">
                                    <span class="tkd-cat-pill {{ $isIntl ? 'blue' : 'red' }}">{{ $isIntl ? 'International' : 'National' }}</span>
                                </div>
                                <div class="tkd-nc-body">
                                    <div class="tkd-nc-date"><i class="far fa-calendar-alt" aria-hidden="true"></i> <time datetime="{{ date('Y-m-d', $itemTs) }}">{{ date('d M Y', $itemTs) }}</time></div>
                                    <h3 id="news-card-{{ $item->id }}" class="tkd-nc-title">{{ \Illuminate\Support\Str::limit($item->title, 78, '...') }}</h3>
                                    <span class="tkd-read-more">Read Story <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- ================= INTERACTIVE OLYMPIC DISCIPLINES & LIVE PSS SCORING ================= --}}
    <section class="tkd-section tkd-disciplines" id="disciplines">
        <div class="container">
            <div class="tkd-sec-head" data-reveal>
                <div>
                    <span class="tkd-kicker">Interactive Olympic Guide</span>
                    <h2 id="disciplines-heading" class="tkd-heading">Olympic <span>Disciplines</span></h2>
                </div>
                <p class="tkd-head-sub">
                    Switch disciplines below — and tap any Kyorugi strike to test the live World Taekwondo electronic PSS scoreboard.
                </p>
            </div>

            <div class="tkd-tabs-wrap" data-reveal>
                <div class="tkd-tabs" role="tablist" aria-label="Taekwondo Disciplines">
                    <button type="button" class="tkd-tab active" role="tab" aria-selected="true" data-arena-tab="kyorugi">
                        <span class="tkd-tab-num">01</span>
                        <span class="tkd-tab-text">Kyorugi <small>Olympic Sparring</small></span>
                    </button>
                    <button type="button" class="tkd-tab" role="tab" aria-selected="false" data-arena-tab="poomsae">
                        <span class="tkd-tab-num">02</span>
                        <span class="tkd-tab-text">Poomsae <small>Forms &amp; Precision</small></span>
                    </button>
                    <button type="button" class="tkd-tab" role="tab" aria-selected="false" data-arena-tab="para">
                        <span class="tkd-tab-num">03</span>
                        <span class="tkd-tab-text">Para TKD <small>Paralympic Sport</small></span>
                    </button>
                    <button type="button" class="tkd-tab" role="tab" aria-selected="false" data-arena-tab="belts">
                        <span class="tkd-tab-num">04</span>
                        <span class="tkd-tab-text">Belt Ranks <small>Gup to Dan</small></span>
                    </button>
                </div>
            </div>

            <div class="tkd-panels" data-reveal="delay-1">
                {{-- PANEL 1: KYORUGI + LIVE INTERACTIVE PSS SCOREBOARD --}}
                <div class="tkd-panel active" data-arena-panel="kyorugi" role="tabpanel">
                    <div class="tkd-panel-grid">
                        <div class="tkd-panel-info">
                            <div class="tkd-match-tag">
                                <span class="hong">Hong (Red)</span>
                                <span class="vs">vs</span>
                                <span class="chung">Chung (Blue)</span>
                            </div>
                            <h3 id="discipline-kyorugi">Olympic Full-Contact Sparring</h3>
                            <p>
                                Kyorugi is the ultimate test of speed, timing, and tactical discipline. Competed on an 8m × 8m octagonal mat across best-of-three 2-minute rounds, athletes wear electronic Protector and Scoring Systems (PSS) that register valid strikes in real time.
                            </p>
                            <div class="tkd-specs">
                                <div class="tkd-spec"><strong>3 × 2 min</strong><span>Match Format</span></div>
                                <div class="tkd-spec"><strong>8m × 8m</strong><span>Octagonal Mat</span></div>
                                <div class="tkd-spec"><strong>PSS</strong><span>Electronic Scoring</span></div>
                            </div>
                            <a href="{{ url('/events/national_event') }}" class="tkd-btn tkd-btn-primary">
                                <span>National Championships</span>
                                <i class="fas fa-arrow-right tkd-btn-arrow"></i>
                            </a>
                        </div>
                        <div class="tkd-panel-visual">
                            <div class="tkd-scoreboard" id="pssDemo">
                                <div class="tkd-sb-head">
                                    <span><i class="fas fa-bolt"></i> World Taekwondo Scoring</span>
                                    <button type="button" class="tkd-sb-reset" id="pssReset" title="Reset demo score"><i class="fas fa-redo-alt"></i> Reset</button>
                                </div>
                                {{-- Live Interactive Hong vs Chung Match Bar --}}
                                <div class="tkd-pss-live">
                                    <button type="button" class="tkd-pss-side hong active" data-pss-side="hong" aria-pressed="true">
                                        <span class="side-name">Hong (Red)</span>
                                        <strong class="side-score" id="pssScoreHong">0</strong>
                                    </button>
                                    <div class="tkd-pss-center">
                                        <span class="round-pill">R1 · Best of 3</span>
                                        <span class="pss-burst" id="pssBurst">Tap strike</span>
                                    </div>
                                    <button type="button" class="tkd-pss-side chung" data-pss-side="chung" aria-pressed="false">
                                        <span class="side-name">Chung (Blue)</span>
                                        <strong class="side-score" id="pssScoreChung">0</strong>
                                    </button>
                                </div>
                                <div class="tkd-sb-list">
                                    <button type="button" class="tkd-sb-row interactive" data-pss-pts="1">
                                        <span class="tkd-pts">+1</span>
                                        <div><strong>Valid Punch</strong><span>Clean strike to the trunk protector</span></div>
                                        <i class="fas fa-plus-circle tkd-sb-tap"></i>
                                    </button>
                                    <button type="button" class="tkd-sb-row interactive" data-pss-pts="2">
                                        <span class="tkd-pts">+2</span>
                                        <div><strong>Trunk Kick</strong><span>Standard kick to the electronic hogu</span></div>
                                        <i class="fas fa-plus-circle tkd-sb-tap"></i>
                                    </button>
                                    <button type="button" class="tkd-sb-row interactive blue" data-pss-pts="3">
                                        <span class="tkd-pts">+3</span>
                                        <div><strong>Head Kick</strong><span>Controlled foot strike to the head gear</span></div>
                                        <i class="fas fa-plus-circle tkd-sb-tap"></i>
                                    </button>
                                    <button type="button" class="tkd-sb-row interactive" data-pss-pts="4">
                                        <span class="tkd-pts">+4</span>
                                        <div><strong>Turning or Spinning Trunk Kick</strong><span>Spinning kick to the body protector</span></div>
                                        <i class="fas fa-plus-circle tkd-sb-tap"></i>
                                    </button>
                                    <button type="button" class="tkd-sb-row interactive red" data-pss-pts="6">
                                        <span class="tkd-pts">+6</span>
                                        <div><strong>Turning or Spinning Head Kick</strong><span>Spinning kick to the head — highest single score</span></div>
                                        <i class="fas fa-plus-circle tkd-sb-tap"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PANEL 2: POOMSAE --}}
                <div class="tkd-panel" data-arena-panel="poomsae" role="tabpanel">
                    <div class="tkd-panel-grid">
                        <div class="tkd-panel-info">
                            <div class="tkd-match-tag">
                                <span class="chung">품새 · Patterns of Mastery</span>
                            </div>
                            <h3 id="discipline-poomsae">Recognized &amp; Freestyle Poomsae</h3>
                            <p>
                                Poomsae is a defined sequence of offensive and defensive techniques performed against imaginary opponents. Athletes are judged on technical accuracy, explosive power, balance, rhythm, and commanding presentation.
                            </p>
                            <div class="tkd-specs">
                                <div class="tkd-spec"><strong>4.0 pts</strong><span>Accuracy Score</span></div>
                                <div class="tkd-spec"><strong>6.0 pts</strong><span>Presentation Score</span></div>
                                <div class="tkd-spec"><strong>17 Forms</strong><span>Taegeuk to Ilyeo</span></div>
                            </div>
                            <a href="{{ url('taekwondo') }}" class="tkd-btn tkd-btn-blue">
                                <span>Explore Technique</span>
                                <i class="fas fa-arrow-right tkd-btn-arrow"></i>
                            </a>
                        </div>
                        <div class="tkd-panel-visual">
                            <div class="tkd-criteria-grid">
                                <div class="tkd-crit"><span>01</span><strong>Accuracy</strong><p>Crisp stances, exact angles, and disciplined hand &amp; foot placement.</p></div>
                                <div class="tkd-crit"><span>02</span><strong>Speed &amp; Power</strong><p>Explosive snap at impact balanced with fluid transitions.</p></div>
                                <div class="tkd-crit"><span>03</span><strong>Rhythm &amp; Tempo</strong><p>Controlled breathing and dynamic pacing throughout the form.</p></div>
                                <div class="tkd-crit"><span>04</span><strong>Expression of Energy</strong><p>Commanding presence, sharp focus, and indomitable spirit.</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PANEL 3: PARA TAEKWONDO --}}
                <div class="tkd-panel" data-arena-panel="para" role="tabpanel">
                    <div class="tkd-panel-grid">
                        <div class="tkd-panel-info">
                            <div class="tkd-match-tag">
                                <span class="chung">Paralympic Discipline</span>
                            </div>
                            <h3 id="discipline-para">Para Taekwondo India</h3>
                            <p>
                                Debuting at the Tokyo 2020 Paralympic Games, Para Taekwondo showcases extraordinary athleticism and resilience. India Taekwondo develops Para Kyorugi and Para Poomsae athletes for national and international podiums.
                            </p>
                            <div class="tkd-specs">
                                <div class="tkd-spec"><strong>K44</strong><span>Paralympic Class</span></div>
                                <div class="tkd-spec"><strong>5 min</strong><span>Single Round</span></div>
                                <div class="tkd-spec"><strong>WT</strong><span>Sanctioned Sport</span></div>
                            </div>
                            <a href="{{ url('contact') }}" class="tkd-btn tkd-btn-blue">
                                <span>Join Para Program</span>
                                <i class="fas fa-arrow-right tkd-btn-arrow"></i>
                            </a>
                        </div>
                        <div class="tkd-panel-visual">
                            <div class="tkd-scoreboard">
                                <div class="tkd-sb-head">
                                    <span><i class="fas fa-medal"></i> Para Competition Pillars</span>
                                    <span class="tkd-sb-badge">Inclusive Excellence</span>
                                </div>
                                <div class="tkd-sb-list">
                                    <div class="tkd-sb-row blue">
                                        <span class="tkd-pts">K40</span>
                                        <div><strong>Para Kyorugi</strong><span>Dynamic trunk-focused sparring with electronic PSS scoring</span></div>
                                    </div>
                                    <div class="tkd-sb-row">
                                        <span class="tkd-pts">P20</span>
                                        <div><strong>Para Poomsae</strong><span>Precision forms competition across adaptive classifications</span></div>
                                    </div>
                                    <div class="tkd-sb-row red">
                                        <span class="tkd-pts">IND</span>
                                        <div><strong>National Training Camps</strong><span>Dedicated coaching, classification &amp; international exposure</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PANEL 4: INTERACTIVE BELT RANKS --}}
                <div class="tkd-panel" data-arena-panel="belts" role="tabpanel">
                    <div class="tkd-panel-grid">
                        <div class="tkd-panel-info">
                            <div class="tkd-match-tag">
                                <span class="hong">급 · 단 · Grading Pathway</span>
                            </div>
                            <h3 id="discipline-belts">From White Belt to Black Belt</h3>
                            <p>
                                Every belt color symbolizes a milestone of growth — from the openness of a beginner to the mastery, leadership, and discipline of a Kukkiwon-certified Dan black belt.
                            </p>
                            <div class="tkd-belt-preview" id="beltPreview">
                                <div class="tkd-belt-sash" id="beltSash" style="background:#ffffff"></div>
                                <div>
                                    <strong id="beltTitle">White Belt · 10th Gup</strong>
                                    <span id="beltDesc">Innocence — a new student starting their Taekwondo journey with an open mind.</span>
                                </div>
                            </div>
                            <a href="{{ url('taekwondo') }}" class="tkd-btn tkd-btn-primary mt-4">
                                <span>Learn About Grading</span>
                                <i class="fas fa-arrow-right tkd-btn-arrow"></i>
                            </a>
                        </div>
                        <div class="tkd-panel-visual">
                            <div class="tkd-belts">
                                <button type="button" class="tkd-belt active" data-belt-color="#ffffff" data-belt-title="White Belt · 10th Gup" data-belt-desc="Innocence — a new student starting their Taekwondo journey with an open mind."><span class="swatch" style="background:#ffffff"></span><div><strong>White (10th Gup)</strong><span>Innocence — foundation of the journey.</span></div></button>
                                <button type="button" class="tkd-belt" data-belt-color="#f5c518" data-belt-title="Yellow Belt · 8th Gup" data-belt-desc="Earth — like a plant taking root in soil, the fundamentals of Taekwondo are planted."><span class="swatch" style="background:#f5c518"></span><div><strong>Yellow (8th Gup)</strong><span>Earth — fundamentals take root.</span></div></button>
                                <button type="button" class="tkd-belt" data-belt-color="#179c45" data-belt-title="Green Belt · 6th Gup" data-belt-desc="Growth — athletic skill, balance, and kicking technique begin to flourish."><span class="swatch" style="background:#179c45"></span><div><strong>Green (6th Gup)</strong><span>Growth — skills begin to flourish.</span></div></button>
                                <button type="button" class="tkd-belt" data-belt-color="#1560d8" data-belt-title="Blue Belt · 4th Gup" data-belt-desc="Sky — reaching upward toward higher precision, speed, and ring strategy."><span class="swatch" style="background:#1560d8"></span><div><strong>Blue (4th Gup)</strong><span>Sky — reaching higher as technique matures.</span></div></button>
                                <button type="button" class="tkd-belt" data-belt-color="#d91e36" data-belt-title="Red Belt · 2nd Gup" data-belt-desc="Caution — signaling strong technical power tempered by strict self-control."><span class="swatch" style="background:#d91e36"></span><div><strong>Red (2nd Gup)</strong><span>Caution — power tempered by self-control.</span></div></button>
                                <button type="button" class="tkd-belt" data-belt-color="#161d2e" data-belt-title="Black Belt · 1st–9th Dan" data-belt-desc="Mastery — maturity and responsibility; the true beginning of lifelong learning."><span class="swatch" style="background:#161d2e"></span><div><strong>Black (1st–9th Dan)</strong><span>Mastery — lifelong pursuit of excellence.</span></div></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= ABOUT INDIA TAEKWONDO & ANIMATED STATS ================= --}}
    <section class="tkd-section tkd-about-section" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-4 mb-lg-0" data-reveal>
                    <span class="tkd-kicker">About India Taekwondo</span>
                    <h2 id="about-heading" class="tkd-heading">Developing Champions Across <span>Every State</span></h2>
                    <p class="tkd-about-copy">
                        @if ($profile && !empty($profile->description))
                            {{ \Illuminate\Support\Str::limit(strip_tags($profile->description), 540) }}
                        @else
                            India Taekwondo is the governing body for the sport of Taekwondo in India. It promotes and organizes national championships, trains athletes, coaches, and referees, and represents India at World Taekwondo Championships, Asian Games, and the Olympic Games.
                        @endif
                    </p>
                    <div class="tkd-tenets-inline">
                        <span><i class="fas fa-check-circle"></i> Courtesy</span>
                        <span><i class="fas fa-check-circle"></i> Integrity</span>
                        <span><i class="fas fa-check-circle"></i> Perseverance</span>
                        <span><i class="fas fa-check-circle"></i> Self-Control</span>
                        <span><i class="fas fa-check-circle"></i> Indomitable Spirit</span>
                    </div>
                    <div class="mt-4 d-flex flex-wrap" style="gap: 12px;">
                        <a href="{{ url('taekwondo') }}" class="tkd-btn tkd-btn-primary">
                            <span>Read Our Story</span>
                            <i class="fas fa-arrow-right tkd-btn-arrow"></i>
                        </a>
                        <a href="{{ url('governance') }}" class="tkd-btn tkd-btn-glass">Governance &amp; Structure</a>
                    </div>
                </div>
                <div class="col-lg-5" data-reveal="delay-1">
                    <div class="tkd-about-media">
                        @php $aboutImg = \App\Services\WebpImageService::attrs('images/tae_win_1738566434.jpg', 640, 440); @endphp
                        <div class="tkd-about-img-wrap">
                            <img src="{{ $aboutImg['src'] }}" alt="India Taekwondo Athlete" width="{{ $aboutImg['width'] }}" height="{{ $aboutImg['height'] }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ $aboutImg['fallback'] }}';">
                        </div>
                        <div class="tkd-about-caption">
                            <div>
                                <strong>Team India Taekwondo</strong>
                                <span>Grassroots to Olympic Podium</span>
                            </div>
                            <span class="tkd-caption-badge"><i class="fas fa-medal"></i> National Pride</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tkd-stats-row">
                <div class="tkd-stat-card tkd-spotlight" data-reveal>
                    <div class="tkd-stat-num" data-count-to="{{ count($news) }}">{{ count($news) }}</div>
                    <div class="tkd-stat-label">News &amp; Reports</div>
                    <p>National &amp; international updates from India Taekwondo.</p>
                </div>
                <div class="tkd-stat-card blue tkd-spotlight" data-reveal="delay-1">
                    <div class="tkd-stat-num" data-count-to="{{ count($images) }}">{{ count($images) }}</div>
                    <div class="tkd-stat-label">Photo Albums</div>
                    <p>Championship action, training camps &amp; podium moments.</p>
                </div>
                <div class="tkd-stat-card tkd-spotlight" data-reveal="delay-2">
                    <div class="tkd-stat-num" data-count-to="{{ count($videos) }}">{{ count($videos) }}</div>
                    <div class="tkd-stat-label">Video Highlights</div>
                    <p>Bouts, kicks, finals, and championship highlights.</p>
                </div>
                <div class="tkd-stat-card blue tkd-spotlight" data-reveal="delay-3">
                    <div class="tkd-stat-num" data-count-to="5">5</div>
                    <div class="tkd-stat-label">Core Tenets</div>
                    <p>Values that guide every Taekwondo practitioner in India.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= PHOTO GALLERY ================= --}}
    @if(count($images) > 0)
    <section class="tkd-section tkd-media-section bg-tint" id="gallery">
        <div class="container">
            <div class="tkd-sec-head" data-reveal>
                <div>
                    <span class="tkd-kicker">Action From The Mat</span>
                    <h2 id="gallery-heading" class="tkd-heading">Photo <span>Gallery</span></h2>
                </div>
                <a href="{{ url('image_gallery') }}" class="tkd-link-btn">All Photo Galleries <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="tkd-media-grid">
                @foreach ($images->sortByDesc('timestamp')->take(6) as $idx => $item)
                    @php
                        $galSrc = $item->coverImage ?: 'images/tae_win_1738566434.jpg';
                        $galImg = \App\Services\WebpImageService::attrs($galSrc, 480, 320);
                    @endphp
                    <a class="tkd-media-card tkd-spotlight" href="{{ url('image_gallery/'.$item->id.'/'.$item->album_name) }}" data-reveal="delay-{{ ($idx % 3) + 1 }}">
                        <div class="tkd-media-thumb">
                            <img src="{{ $galImg['src'] }}" alt="{{ $item->album_name }}" width="{{ $galImg['width'] }}" height="{{ $galImg['height'] }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/tae_win_1738566434.jpg') }}';">
                            <span class="tkd-media-badge"><i class="fas fa-camera" aria-hidden="true"></i> Photos</span>
                        </div>
                        <div class="tkd-media-caption">
                            <h3 id="gallery-item-{{ $item->id }}" class="tkd-media-title">{{ $item->album_name }}</h3>
                            <span class="tkd-media-go">Explore Photos <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= VIDEO GALLERY ================= --}}
    @if(count($videos) > 0)
    <section class="tkd-section tkd-media-section" id="videos">
        <div class="container">
            <div class="tkd-sec-head" data-reveal>
                <div>
                    <span class="tkd-kicker">Match Highlights</span>
                    <h2 id="videos-heading" class="tkd-heading">Video <span>Gallery</span></h2>
                </div>
                <a href="{{ url('video_gallery') }}" class="tkd-link-btn">All Videos <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="tkd-media-grid">
                @foreach ($videos->sortByDesc('timestamp')->take(6) as $idx => $item)
                    @php
                        $vidSrc = $item->cover_image ?: 'images/tae_win_1738566434.jpg';
                        $vidImg = \App\Services\WebpImageService::attrs($vidSrc, 480, 320);
                    @endphp
                    <a class="tkd-media-card is-video tkd-spotlight" href="{{ url('video_gallery/'.$item->id.'/'.$item->album_name) }}" data-reveal="delay-{{ ($idx % 3) + 1 }}">
                        <div class="tkd-media-thumb">
                            <img src="{{ $vidImg['src'] }}" alt="{{ $item->album_name }}" width="{{ $vidImg['width'] }}" height="{{ $vidImg['height'] }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/tae_win_1738566434.jpg') }}';">
                            <span class="tkd-play-btn" aria-hidden="true"><i class="fas fa-play"></i></span>
                        </div>
                        <div class="tkd-media-caption">
                            <h3 id="video-item-{{ $item->id }}" class="tkd-media-title">{{ $item->album_name }}</h3>
                            <span class="tkd-media-go">Watch Videos <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= OFFICIAL GUIDE: ANSWER SNIPPETS, COMPARISON TABLE & GLOSSARY (AEO / GEO / VOICE) ================= --}}
    <section class="tkd-section tkd-guide-section" id="official-guide" aria-labelledby="guideHeading">
        <div class="container">
            <nav aria-label="Breadcrumb" class="tkd-home-breadcrumb">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li aria-current="page">Official Guide &amp; Quick Reference</li>
                </ol>
                <span class="tkd-pub-stamp">
                    Published by <strong>India Taekwondo</strong> &middot; Updated <time datetime="{{ now()->setTimezone('Asia/Kolkata')->toDateString() }}">{{ now()->setTimezone('Asia/Kolkata')->format('d M Y') }}</time>
                </span>
            </nav>

            <div class="tkd-sec-head" data-reveal>
                <div>
                    <span class="tkd-kicker">Official Quick Reference</span>
                    <h2 id="guideHeading" class="tkd-heading">Athlete Guide &amp; <span>Pathways</span></h2>
                </div>
                <p class="tkd-head-sub">Plain-language answers on athlete ID setup, event formats, and key sport terms across India.</p>
            </div>

            <div class="tkd-answer-grid" data-reveal="delay-1">
                <article class="tkd-answer-card">
                    <h3 id="what-is-india-taekwondo">What is India Taekwondo?</h3>
                    <p class="tkd-answer-copy">
                        India Taekwondo is the official national body for Olympic and Para sport in India. Recognized by World Taekwondo, it runs national events, trains coaches and referees, and works with state units so players from every district can reach Asian and Olympic stages.
                    </p>
                </article>

                <article class="tkd-answer-card">
                    <h3 id="what-are-official-disciplines">What are the official competition formats?</h3>
                    <p class="tkd-answer-copy">
                        Players in India compete in three main formats set by World Taekwondo. Kyorugi is full-contact Olympic sparring with body sensors. Poomsae tests set forms, balance, and sharp skill. Para divisions offer fair pathways for para-athletes in both sparring and forms.
                    </p>
                </article>

                <article class="tkd-answer-card">
                    <h3 id="how-to-verify-certificate">How to verify an official certificate?</h3>
                    <p class="tkd-answer-copy">
                        To check if a merit or event certificate is genuine, open the Certificate Authenticity page and follow the official check steps. You can also write to the secretariat with the player name, event year, and certificate number for direct verification from official records.
                    </p>
                </article>

                <article class="tkd-answer-card tkd-answer-steps">
                    <h3 id="how-to-register-uid">How to register for an official UID?</h3>
                    <p class="tkd-answer-copy">
                        Every player, coach, and referee needs a Unique Identification (UID) before joining state or national events. Complete your online form in five simple steps on the official athlete portal:
                    </p>
                    <ol class="tkd-step-list">
                        <li>Open the official portal at <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer">portal.indiataekwondo.com/register</a>.</li>
                        <li>Choose your role as an Athlete, Coach, or Referee.</li>
                        <li>Enter your full name and date of birth to match your government ID.</li>
                        <li>Upload your birth certificate, Aadhaar card, and a recent passport photo.</li>
                        <li>Submit your form and track your approved UID card online.</li>
                    </ol>
                </article>
            </div>

            <div class="tkd-ref-split" data-reveal="delay-1">
                <div class="tkd-ref-box">
                    <h3 id="disciplines-comparison">Competition Formats Comparison</h3>
                    <div class="table-responsive">
                        <table class="tkd-data-table">
                            <thead>
                                <tr>
                                    <th scope="col">Format</th>
                                    <th scope="col">Match Style</th>
                                    <th scope="col">Scoring Method</th>
                                    <th scope="col">Age Divisions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Kyorugi</strong></td>
                                    <td>Best of 3 rounds (2 min each)</td>
                                    <td>Electronic PSS head &amp; trunk sensors</td>
                                    <td>Sub-Junior, Cadet, Junior, Senior</td>
                                </tr>
                                <tr>
                                    <td><strong>Poomsae</strong></td>
                                    <td>Individual, Pair, or Team forms</td>
                                    <td>Accuracy (4.0) + Presentation (6.0)</td>
                                    <td>Cadet, Junior, Under-30, Over-30+</td>
                                </tr>
                                <tr>
                                    <td><strong>Para Kyorugi</strong></td>
                                    <td>Single 5-minute adaptive bout</td>
                                    <td>Electronic trunk PSS (K44 class)</td>
                                    <td>Junior &amp; Senior Para classes</td>
                                </tr>
                                <tr>
                                    <td><strong>Para Poomsae</strong></td>
                                    <td>Adaptive technical form showcase</td>
                                    <td>Judge panel accuracy &amp; presentation</td>
                                    <td>P20 &amp; recognized Para divisions</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tkd-ref-box">
                    <h3 id="key-sport-terms">Key Terms &amp; Definitions</h3>
                    <dl class="tkd-glossary-dl">
                        <dt>UID (Unique Identification)</dt>
                        <dd>An official national ID number issued to every player, coach, and referee for age checks and event entry.</dd>
                        <dt>Kyorugi</dt>
                        <dd>Olympic full-contact sparring fought on an 8m octagonal mat using electronic scoring gear.</dd>
                        <dt>Poomsae</dt>
                        <dd>A set pattern of blocks, stances, and kicks judged on form, speed, power, and balance.</dd>
                        <dt>PSS (Protector and Scoring System)</dt>
                        <dd>Sensor-equipped vests and head gear that record clean hits live during bouts.</dd>
                        <dt>MNA (Member National Association)</dt>
                        <dd>The single national body recognized by World Taekwondo to govern the sport in India.</dd>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FREQUENTLY ASKED QUESTIONS (AEO & GEO CANONICAL ANSWERS + WEBMCP) ================= --}}
    <section class="tkd-section tkd-faq-section bg-tint" id="faq" aria-labelledby="faqHeading">
        <div class="container">
            <div class="tkd-sec-head" data-reveal>
                <div>
                    <span class="tkd-kicker">Quick Answers</span>
                    <h2 class="tkd-heading" id="faqHeading">Frequently Asked <span>Questions</span></h2>
                </div>
                <p class="tkd-head-sub">Clear official answers for players, coaches, referees, parents, and state units across India.</p>
            </div>

            <form id="tkdFaqSearchForm"
                  class="tkd-faq-search"
                  role="search"
                  toolname="searchFAQ"
                  tooldescription="Search official India Taekwondo frequently asked questions about UID registration, rules, events, anti-doping, and certificate verification."
                  toolautosubmit="true">
                <label for="tkdFaqSearchInput" class="sr-only">Search official FAQs</label>
                <input type="search"
                       id="tkdFaqSearchInput"
                       name="query"
                       class="tkd-faq-search-input"
                       placeholder="Search FAQs (e.g., UID, certificate, rules, WADA)..."
                       toolparamdescription="Keyword to filter India Taekwondo frequently asked questions">
                <button type="submit" class="tkd-btn tkd-btn-primary tkd-faq-search-btn">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <span>Search FAQs</span>
                </button>
            </form>

            <div class="tkd-faq-grid" id="tkdFaqList" data-reveal="delay-1">
                @foreach (\App\Services\SeoService::homepageFaqs() as $idx => $faq)
                    <details class="tkd-faq-item" {{ $idx === 0 ? 'open' : '' }}>
                        <summary class="tkd-faq-q">
                            <h3 id="faq-q-{{ $idx + 1 }}" class="tkd-faq-heading">{{ $faq['q'] }}</h3>
                            <i class="fas fa-chevron-down tkd-faq-icon" aria-hidden="true"></i>
                        </summary>
                        <div class="tkd-faq-a">
                            <p>{{ $faq['a'] }}</p>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= BRIGHT MODERN ATHLETE PORTAL CTA ================= --}}
    <section class="tkd-cta-banner" data-reveal>
        <div class="container">
            <div class="tkd-cta-box">
                <div class="tkd-cta-accent" aria-hidden="true"></div>
                <div class="tkd-cta-inner">
                    <div>
                        <span class="tkd-kicker">Official Athlete Portal</span>
                        <h2 id="cta-uid-heading">Ready to Compete for India Taekwondo?</h2>
                        <p>Register your official UID to enter State, National, and World Taekwondo sanctioned events.</p>
                    </div>
                    <div class="tkd-cta-actions">
                        <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer" class="tkd-btn tkd-btn-primary">
                            <i class="fas fa-id-card" aria-hidden="true"></i>
                            <span>UID Registration</span>
                            <i class="fas fa-arrow-right tkd-btn-arrow" aria-hidden="true"></i>
                        </a>
                        <a href="{{ url('contact') }}" class="tkd-btn tkd-btn-glass">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <button type="button" class="tkd-back-top" id="tkdBackTop" aria-label="Back to top">
        <i class="fas fa-arrow-up" aria-hidden="true"></i>
    </button>
</div>

<script>
(function () {
  var form = document.getElementById('tkdFaqSearchForm');
  var input = document.getElementById('tkdFaqSearchInput');
  var items = document.querySelectorAll('#tkdFaqList .tkd-faq-item');

  function filterFaqs(query) {
    var q = String(query || '').trim().toLowerCase();
    var matches = [];
    items.forEach(function (item) {
      var qText = (item.querySelector('.tkd-faq-heading') || {}).textContent || '';
      var aText = (item.querySelector('.tkd-faq-a') || {}).textContent || '';
      var hit = !q || qText.toLowerCase().indexOf(q) !== -1 || aText.toLowerCase().indexOf(q) !== -1;
      item.style.display = hit ? '' : 'none';
      if (hit) {
        if (q) item.open = true;
        matches.push({ question: qText.trim(), answer: aText.trim() });
      }
    });
    return matches;
  }

  if (form && input) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      filterFaqs(input.value);
    });
    input.addEventListener('input', function () {
      filterFaqs(input.value);
    });
  }

  // WebMCP Imperative Tool Registration for AI agents
  if (typeof navigator !== 'undefined' && navigator.modelContext && typeof navigator.modelContext.registerTool === 'function') {
    try {
      navigator.modelContext.registerTool({
        name: 'searchFAQ',
        description: 'Search official India Taekwondo frequently asked questions and return matching Q&A pairs.',
        inputSchema: {
          type: 'object',
          properties: {
            query: { type: 'string', description: 'Keyword to search in official FAQs (e.g. UID, certificate, rules, WADA).' }
          },
          required: ['query']
        },
        execute: function (params) {
          var q = params && params.query ? String(params.query) : '';
          if (input) input.value = q;
          var results = filterFaqs(q);
          return Promise.resolve({ query: q, count: results.length, results: results });
        }
      });

      navigator.modelContext.registerTool({
        name: 'submitQuestion',
        description: 'Get official India Taekwondo contact and UID registration portal details to submit a question.',
        inputSchema: {
          type: 'object',
          properties: {
            topic: { type: 'string', description: 'Topic of inquiry (uid, certificate, rules, events, contact).' }
          }
        },
        execute: function () {
          return Promise.resolve({
            uid_portal: 'https://portal.indiataekwondo.com/register',
            contact_page: '{{ url('/contact') }}',
            email: 'indiataekwondo2020@gmail.com'
          });
        }
      });
    } catch (e) {}
  }
})();
</script>
@endsection
