@extends('layouts.main.main')
@section('title')
Home
@endsection

@section('content')
<div class="main-content tkd-home">

    {{-- ================= HERO ACTION SLIDER ================= --}}
    <section class="tkd-hero" id="top" aria-label="Featured Taekwondo Highlights">
        <div class="tkd-hero-slides">
            @forelse ($sliders as $i => $item)
                <div class="tkd-slide {{ $i == 0 ? 'active' : '' }}"
                     style="background-image:url('{{ $item->backgroundImage }}')"
                     data-desc="{{ strip_tags($item->description) }}"
                     data-url="{{ $item->url }}"
                     data-btn="{{ $item->linkButtonText }}"></div>
            @empty
                <div class="tkd-slide active"
                     style="background-image:url('{{ asset('storage/main/sliders/slider_2.jpg') }}')"
                     data-desc="Official national governing body for Olympic Taekwondo in India — developing champions from grassroots dojangs to the global podium."
                     data-url="{{ url('taekwondo') }}"
                     data-btn="Explore Taekwondo"></div>
            @endforelse
        </div>
        <div class="tkd-hero-scrim" aria-hidden="true"></div>

        <div class="tkd-hero-content">
            <div class="container">
                <div class="tkd-hero-box">
                    <div class="tkd-hero-badge">
                        <span class="tkd-badge-dot"></span>
                        <span>Official Member National Association · World Taekwondo</span>
                    </div>
                    <h1 class="tkd-hero-title">
                        INDIA <span class="accent-red">TAEKWONDO</span>
                    </h1>
                    <p class="tkd-hero-sub" id="heroSub">
                        {{ count($sliders) && trim(strip_tags($sliders[0]->description)) !== '' ? \Illuminate\Support\Str::limit(strip_tags($sliders[0]->description), 170) : 'Courtesy. Integrity. Perseverance. Self-Control. Indomitable Spirit. Building India’s next generation of Olympic Taekwondo champions.' }}
                    </p>
                    <div class="tkd-hero-actions">
                        <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer" class="tkd-btn tkd-btn-primary">
                            <i class="fas fa-id-card"></i> UID Registration
                        </a>
                        <a id="heroLink"
                           href="{{ count($sliders) && $sliders[0]->url ? $sliders[0]->url : url('/events/national_event') }}"
                           class="tkd-btn tkd-btn-outline"
                           @if(count($sliders) && $sliders[0]->url) target="_blank" rel="noopener noreferrer" @endif>
                           <span>{{ count($sliders) && $sliders[0]->linkButtonText ? $sliders[0]->linkButtonText : 'National Championships' }}</span>
                           <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if(count($sliders) > 1)
        <div class="tkd-hero-controls">
            <div class="container tkd-hero-controls-inner">
                <div class="tkd-hero-dots" role="tablist" aria-label="Hero slides">
                    @foreach ($sliders as $i => $item)
                        <button type="button" class="{{ $i == 0 ? 'active' : '' }}" data-slide-to="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}"></button>
                    @endforeach
                </div>
                <div class="tkd-hero-arrows">
                    <button type="button" class="tkd-arrow" data-slide-prev aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
                    <button type="button" class="tkd-arrow" data-slide-next aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
        @endif
    </section>

    {{-- ================= QUICK ATHLETE & EVENT ACCESS BAR ================= --}}
    <section class="tkd-quickbar" aria-label="Quick Links">
        <div class="container">
            <div class="tkd-quick-grid">
                <a href="{{ url('/events/national_event') }}" class="tkd-quick-item">
                    <span class="tkd-q-ico red"><i class="fas fa-trophy"></i></span>
                    <div>
                        <strong>National Events</strong>
                        <span>Championships &amp; calendar</span>
                    </div>
                    <i class="fas fa-chevron-right tkd-q-arrow"></i>
                </a>
                <a href="{{ isset($rules) && count($rules) ? url('rulesandregulations/'.$rules->sortBy('name')->first()->name) : url('rulesandregulations') }}" class="tkd-quick-item">
                    <span class="tkd-q-ico blue"><i class="fas fa-gavel"></i></span>
                    <div>
                        <strong>Competition Rules</strong>
                        <span>Kyorugi, Poomsae &amp; Para</span>
                    </div>
                    <i class="fas fa-chevron-right tkd-q-arrow"></i>
                </a>
                <a href="{{ url('documentsanddownloads') }}" class="tkd-quick-item">
                    <span class="tkd-q-ico navy"><i class="fas fa-file-alt"></i></span>
                    <div>
                        <strong>Circulars &amp; Forms</strong>
                        <span>Official notices &amp; downloads</span>
                    </div>
                    <i class="fas fa-chevron-right tkd-q-arrow"></i>
                </a>
                <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer" class="tkd-quick-item highlight">
                    <span class="tkd-q-ico red"><i class="fas fa-user-plus"></i></span>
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
            <div class="tkd-sec-head">
                <div>
                    <span class="tkd-kicker">Championship Desk</span>
                    <h2 class="tkd-heading">Latest <span>News &amp; Updates</span></h2>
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
                {{-- Featured Lead Story --}}
                @if($leadNews)
                    @php
                        $leadIsIntl = $leadNews->type == 'international_news';
                        $leadLink = $leadIsIntl ? $leadNews->link : url('/'.$leadNews->type.'/'.$leadNews->id.'/'.$leadNews->title);
                    @endphp
                    <a class="tkd-news-featured" href="{{ $leadLink }}" @if($leadIsIntl) target="_blank" rel="noopener noreferrer" @endif>
                        <div class="tkd-nf-media">
                            <img src="{{ $resolveNewsImg($leadNews) }}" alt="{{ $leadNews->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ $indianFallbackImg }}';">
                            <span class="tkd-cat-pill {{ $leadIsIntl ? 'blue' : 'red' }}">{{ $leadIsIntl ? 'International' : 'National' }}</span>
                        </div>
                        <div class="tkd-nf-body">
                            <div class="tkd-news-meta">
                                <span><i class="far fa-calendar-alt"></i> {{ date('d M Y', strtotime($leadNews->Date)) }}</span>
                                <span class="tkd-meta-tag">Featured Story</span>
                            </div>
                            <h3>{{ $leadNews->title }}</h3>
                            @if(!empty($leadNews->description))
                                <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($leadNews->description)), 165) }}</p>
                            @endif
                            <span class="tkd-read-more">Read Full Story <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                @endif

                {{-- Secondary News Cards --}}
                @if($gridNews->count() > 0)
                    <div class="tkd-news-grid">
                        @foreach ($gridNews as $item)
                            @php
                                $isIntl = $item->type == 'international_news';
                                $link = $isIntl ? $item->link : url('/'.$item->type.'/'.$item->id.'/'.$item->title);
                            @endphp
                            <a class="tkd-news-card" href="{{ $link }}" @if($isIntl) target="_blank" rel="noopener noreferrer" @endif>
                                <div class="tkd-nc-thumb">
                                    <img src="{{ $resolveNewsImg($item) }}" alt="{{ $item->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ $indianFallbackImg }}';">
                                    <span class="tkd-cat-pill {{ $isIntl ? 'blue' : 'red' }}">{{ $isIntl ? 'International' : 'National' }}</span>
                                </div>
                                <div class="tkd-nc-body">
                                    <div class="tkd-nc-date"><i class="far fa-calendar-alt"></i> {{ date('d M Y', strtotime($item->Date)) }}</div>
                                    <h4>{{ \Illuminate\Support\Str::limit($item->title, 78, '...') }}</h4>
                                    <span class="tkd-read-more">Read Story <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- ================= OLYMPIC DISCIPLINES & OFFICIAL SCORING ================= --}}
    <section class="tkd-section tkd-disciplines" id="disciplines">
        <div class="container">
            <div class="tkd-sec-head light">
                <div>
                    <span class="tkd-kicker">Olympic Martial Art &amp; Combat Sport</span>
                    <h2 class="tkd-heading">Taekwondo <span>Disciplines</span></h2>
                </div>
                <p class="tkd-head-sub">
                    Explore Kyorugi sparring, Poomsae precision forms, Paralympic Para Taekwondo, and the Kukkiwon belt progression system.
                </p>
            </div>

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

            <div class="tkd-panels">
                {{-- PANEL 1: KYORUGI --}}
                <div class="tkd-panel active" data-arena-panel="kyorugi" role="tabpanel">
                    <div class="tkd-panel-grid">
                        <div class="tkd-panel-info">
                            <div class="tkd-match-tag">
                                <span class="hong">HONG (RED)</span>
                                <span class="vs">VS</span>
                                <span class="chung">CHUNG (BLUE)</span>
                            </div>
                            <h3>Olympic Full-Contact Sparring</h3>
                            <p>
                                Kyorugi is the ultimate test of speed, timing, and tactical precision. Competed on an 8m × 8m octagonal mat across best-of-three 2-minute rounds, athletes wear electronic Protector and Scoring Systems (PSS) that register valid impact in real time.
                            </p>
                            <div class="tkd-specs">
                                <div class="tkd-spec"><strong>3 × 2 MIN</strong><span>Match Format</span></div>
                                <div class="tkd-spec"><strong>8M × 8M</strong><span>Octagonal Mat</span></div>
                                <div class="tkd-spec"><strong>PSS</strong><span>Electronic Scoring</span></div>
                            </div>
                            <a href="{{ url('/events/national_event') }}" class="tkd-btn tkd-btn-primary">National Championships <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="tkd-panel-visual">
                            <div class="tkd-scoreboard">
                                <div class="tkd-sb-head">
                                    <span><i class="fas fa-bolt"></i> World Taekwondo Scoring</span>
                                    <span class="tkd-sb-badge">Best of 3 Rounds</span>
                                </div>
                                <div class="tkd-sb-list">
                                    <div class="tkd-sb-row">
                                        <span class="tkd-pts">+1</span>
                                        <div><strong>Valid Punch</strong><span>Clean strike to the trunk protector</span></div>
                                    </div>
                                    <div class="tkd-sb-row">
                                        <span class="tkd-pts">+2</span>
                                        <div><strong>Trunk Kick</strong><span>Standard kick to the electronic hogu</span></div>
                                    </div>
                                    <div class="tkd-sb-row blue">
                                        <span class="tkd-pts">+3</span>
                                        <div><strong>Head Kick</strong><span>Controlled foot strike to the head gear</span></div>
                                    </div>
                                    <div class="tkd-sb-row">
                                        <span class="tkd-pts">+4</span>
                                        <div><strong>Turning or Spinning Trunk Kick</strong><span>Spinning kick to the body protector</span></div>
                                    </div>
                                    <div class="tkd-sb-row red">
                                        <span class="tkd-pts">+6</span>
                                        <div><strong>Turning or Spinning Head Kick</strong><span>Spinning kick to the head — highest single score</span></div>
                                    </div>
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
                                <span class="chung">품새 · PATTERNS OF MASTERY</span>
                            </div>
                            <h3>Recognized &amp; Freestyle Poomsae</h3>
                            <p>
                                Poomsae is a defined sequence of offensive and defensive techniques performed against imaginary opponents. Athletes are evaluated on technical accuracy, explosive power, balance, rhythm, and commanding presentation.
                            </p>
                            <div class="tkd-specs">
                                <div class="tkd-spec"><strong>4.0 PTS</strong><span>Accuracy Score</span></div>
                                <div class="tkd-spec"><strong>6.0 PTS</strong><span>Presentation Score</span></div>
                                <div class="tkd-spec"><strong>17 FORMS</strong><span>Taegeuk to Ilyeo</span></div>
                            </div>
                            <a href="{{ url('taekwondo') }}" class="tkd-btn tkd-btn-primary">Explore Technique <i class="fas fa-arrow-right"></i></a>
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
                                <span class="chung">PARALYMPIC DISCIPLINE</span>
                            </div>
                            <h3>Para Taekwondo India</h3>
                            <p>
                                Debuting at the Tokyo 2020 Paralympic Games, Para Taekwondo showcases extraordinary athleticism and determination. India Taekwondo develops Para Kyorugi and Para Poomsae athletes for national and international podiums.
                            </p>
                            <div class="tkd-specs">
                                <div class="tkd-spec"><strong>K44</strong><span>Paralympic Class</span></div>
                                <div class="tkd-spec"><strong>5 MIN</strong><span>Single Round</span></div>
                                <div class="tkd-spec"><strong>WT</strong><span>Sanctioned Sport</span></div>
                            </div>
                            <a href="{{ url('contact') }}" class="tkd-btn tkd-btn-primary">Join Para Program <i class="fas fa-arrow-right"></i></a>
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

                {{-- PANEL 4: BELT RANKS --}}
                <div class="tkd-panel" data-arena-panel="belts" role="tabpanel">
                    <div class="tkd-panel-grid">
                        <div class="tkd-panel-info">
                            <div class="tkd-match-tag">
                                <span class="hong">급 · 단 · GRADING PATHWAY</span>
                            </div>
                            <h3>From White Belt to Black Belt</h3>
                            <p>
                                Every belt color symbolizes a milestone of growth — from the openness of a beginner to the mastery, leadership, and discipline of a Kukkiwon-certified Dan black belt.
                            </p>
                            <a href="{{ url('taekwondo') }}" class="tkd-btn tkd-btn-primary">Learn About Grading <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="tkd-panel-visual">
                            <div class="tkd-belts">
                                <div class="tkd-belt"><span class="swatch" style="background:#f5f6fa"></span><div><strong>White (10th Gup)</strong><span>Innocence — a new student starting their journey.</span></div></div>
                                <div class="tkd-belt"><span class="swatch" style="background:#f5c518"></span><div><strong>Yellow (8th Gup)</strong><span>Earth — where the foundation of Taekwondo takes root.</span></div></div>
                                <div class="tkd-belt"><span class="swatch" style="background:#179c45"></span><div><strong>Green (6th Gup)</strong><span>Growth — athletic skill and technique begin to flourish.</span></div></div>
                                <div class="tkd-belt"><span class="swatch" style="background:#1258dc"></span><div><strong>Blue (4th Gup)</strong><span>Sky — reaching higher as precision and power mature.</span></div></div>
                                <div class="tkd-belt"><span class="swatch" style="background:#d91e36"></span><div><strong>Red (2nd Gup)</strong><span>Caution — high power tempered by self-control.</span></div></div>
                                <div class="tkd-belt"><span class="swatch" style="background:#111522; border:1px solid rgba(255,255,255,.35)"></span><div><strong>Black (1st–9th Dan)</strong><span>Mastery — the true beginning of lifelong excellence.</span></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= ABOUT INDIA TAEKWONDO ================= --}}
    <section class="tkd-section tkd-about-section" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <span class="tkd-kicker">About India Taekwondo</span>
                    <h2 class="tkd-heading">Developing Champions Across <span>Every State</span></h2>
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
                        <a href="{{ url('taekwondo') }}" class="tkd-btn tkd-btn-primary">Read Our Story <i class="fas fa-arrow-right"></i></a>
                        <a href="{{ url('governance') }}" class="tkd-btn tkd-btn-dark">Governance &amp; Structure</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="tkd-about-media">
                        <img src="{{ asset('images/tae_win_1738566434.jpg') }}" alt="India Taekwondo Athlete" loading="lazy">
                        <div class="tkd-about-caption">
                            <strong>Team India Taekwondo</strong>
                            <span>Grassroots to Olympic Podium</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tkd-stats-row">
                <div class="tkd-stat-card">
                    <div class="tkd-stat-num">{{ count($news) }}</div>
                    <div class="tkd-stat-label">News &amp; Reports</div>
                    <p>National &amp; international updates from India Taekwondo.</p>
                </div>
                <div class="tkd-stat-card blue">
                    <div class="tkd-stat-num">{{ count($images) }}</div>
                    <div class="tkd-stat-label">Photo Albums</div>
                    <p>Championship action, training camps &amp; podium moments.</p>
                </div>
                <div class="tkd-stat-card">
                    <div class="tkd-stat-num">{{ count($videos) }}</div>
                    <div class="tkd-stat-label">Video Highlights</div>
                    <p>Bouts, kicks, finals, and championship highlights.</p>
                </div>
                <div class="tkd-stat-card blue">
                    <div class="tkd-stat-num">5</div>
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
            <div class="tkd-sec-head">
                <div>
                    <span class="tkd-kicker">Action From The Mat</span>
                    <h2 class="tkd-heading">Photo <span>Gallery</span></h2>
                </div>
                <a href="{{ url('image_gallery') }}" class="tkd-link-btn">All Photo Albums <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="tkd-media-grid">
                @foreach ($images->sortByDesc('timestamp')->take(6) as $item)
                    <a class="tkd-media-card" href="{{ url('image_gallery/'.$item->id.'/'.$item->album_name) }}">
                        <img src="{{ $item->coverImage ?: asset('images/tae_win_1738566434.jpg') }}" alt="{{ $item->album_name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/tae_win_1738566434.jpg') }}';">
                        <span class="tkd-media-badge"><i class="fas fa-camera"></i> Album</span>
                        <div class="tkd-media-overlay">
                            <h4>{{ $item->album_name }}</h4>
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
            <div class="tkd-sec-head">
                <div>
                    <span class="tkd-kicker">Match Highlights</span>
                    <h2 class="tkd-heading">Video <span>Gallery</span></h2>
                </div>
                <a href="{{ url('video_gallery') }}" class="tkd-link-btn">All Videos <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="tkd-media-grid">
                @foreach ($videos->sortByDesc('timestamp')->take(6) as $item)
                    <a class="tkd-media-card is-video" href="{{ url('video_gallery/'.$item->id.'/'.$item->album_name) }}">
                        <img src="{{ $item->cover_image ?: asset('images/tae_win_1738566434.jpg') }}" alt="{{ $item->album_name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/tae_win_1738566434.jpg') }}';">
                        <span class="tkd-play-btn" aria-hidden="true"><i class="fas fa-play"></i></span>
                        <div class="tkd-media-overlay">
                            <h4>{{ $item->album_name }}</h4>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= ATHLETE REGISTRATION CTA BANNER ================= --}}
    <section class="tkd-cta-banner">
        <div class="container">
            <div class="tkd-cta-inner">
                <div>
                    <span class="tkd-kicker">Official Athlete Portal</span>
                    <h2>Ready to Compete for India Taekwondo?</h2>
                    <p>Register your official UID to participate in State, National, and World Taekwondo sanctioned championships.</p>
                </div>
                <div class="tkd-cta-actions">
                    <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer" class="tkd-btn tkd-btn-primary">
                        <i class="fas fa-id-card"></i> UID Registration
                    </a>
                    <a href="{{ url('contact') }}" class="tkd-btn tkd-btn-outline">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
