@extends('layouts.main.main')
@section('title')
Home
@endsection

@section('content')
<div class="main-content cine-main">

    {{-- ================= HERO (Three.js + slider backgrounds) ================= --}}
    <section class="c-hero" id="top">
        <div class="hero-bg">
            @foreach ($sliders as $i => $item)
                <div class="slide {{ $i == 0 ? 'active' : '' }}" style="background-image:url('{{ $item->backgroundImage }}')"
                     data-desc="{{ strip_tags($item->description) }}"
                     data-url="{{ $item->url }}" data-btn="{{ $item->linkButtonText }}"></div>
            @endforeach
        </div>
        <canvas id="hero3d"></canvas>

        <div class="hero-inner">
            <div class="container">
                <span class="c-eyebrow hero-anim">India Taekwondo</span>
                <h1 class="hero-title">
                    <span class="line"><span>India</span></span>
                    <span class="line"><span class="stroke">Taek</span><span class="grad">wondo</span></span>
                </h1>
                <p class="hero-sub hero-anim" id="heroSub">
                    {{ count($sliders) ? \Illuminate\Support\Str::limit(strip_tags($sliders[0]->description), 140) : 'Spirit. Discipline. Victory. Building the next generation of Indian champions.' }}
                </p>
                <div class="hero-cta hero-anim">
                    <a href="#fight" class="c-btn" data-scrollto>Enter the Arena <i class="fas fa-arrow-down"></i></a>
                    <a id="heroLink" href="{{ count($sliders) && $sliders[0]->url ? $sliders[0]->url : url('taekwondo') }}"
                       class="c-btn ghost" target="_blank" rel="noopener">
                       <span>{{ count($sliders) && $sliders[0]->linkButtonText ? $sliders[0]->linkButtonText : 'Discover More' }}</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="hero-meta container">
            <div class="scroll-cue"><i></i> Scroll to fight</div>
            <div class="hero-dots">
                @foreach ($sliders as $i => $item)
                    <button class="{{ $i == 0 ? 'active' : '' }}" data-i="{{ $i }}" aria-label="Slide {{ $i + 1 }}"></button>
                @endforeach
            </div>
        </div>
    </section>

    <div class="c-strip" aria-hidden="true">
        <div class="track">
            @for ($r = 0; $r < 2; $r++)
                <span>Courtesy <b>✦</b></span><span>Integrity <b>✦</b></span><span>Perseverance <b>✦</b></span>
                <span>Self-Control <b>✦</b></span><span>Indomitable Spirit <b>✦</b></span><span>태권도 <b>✦</b></span>
            @endfor
        </div>
    </div>

    {{-- ================= THE ARENA (Interactive Disciplines & Scoring) ================= --}}
    <section class="c-section c-arena" id="fight">
        <div class="arena-glow" aria-hidden="true"></div>
        <div class="container position-relative">
            <div class="arena-head">
                <div>
                    <span class="c-eyebrow reveal-up">Inside the Dojang &amp; Olympic Ring</span>
                    <h2 class="c-title split" data-split>Enter the <span class="grad">Arena</span></h2>
                </div>
                <p class="arena-lead reveal-up">
                    From high-velocity Olympic sparring to razor-sharp Poomsae forms, explore the pillars that define modern Taekwondo in India.
                </p>
            </div>

            <div class="arena-tabs" role="tablist" aria-label="Taekwondo Disciplines">
                <button type="button" class="arena-tab active" role="tab" aria-selected="true" data-arena-tab="kyorugi">
                    <span class="tab-num">01</span>
                    <span class="tab-label">Kyorugi <small>Olympic Sparring</small></span>
                </button>
                <button type="button" class="arena-tab" role="tab" aria-selected="false" data-arena-tab="poomsae">
                    <span class="tab-num">02</span>
                    <span class="tab-label">Poomsae <small>Forms &amp; Precision</small></span>
                </button>
                <button type="button" class="arena-tab" role="tab" aria-selected="false" data-arena-tab="para">
                    <span class="tab-num">03</span>
                    <span class="tab-label">Para TKD <small>Adaptive Sport</small></span>
                </button>
                <button type="button" class="arena-tab" role="tab" aria-selected="false" data-arena-tab="belts">
                    <span class="tab-num">04</span>
                    <span class="tab-label">Belt Ranks <small>Gup to Dan</small></span>
                </button>
            </div>

            <div class="arena-panels">
                {{-- PANEL 1: KYORUGI --}}
                <div class="arena-panel active" data-arena-panel="kyorugi" role="tabpanel">
                    <div class="arena-grid">
                        <div class="arena-info">
                            <span class="arena-badge red">Hong (Red) vs Chung (Blue)</span>
                            <h3 class="arena-panel-title">Olympic Full-Contact Sparring</h3>
                            <p class="arena-panel-desc">
                                Kyorugi is the ultimate test of speed, timing, and tactical discipline. Competed on an 8m × 8m octagonal mat across three 2-minute rounds, athletes wear Protector and Scoring Systems (PSS) that register electronic impact in real time.
                            </p>
                            <div class="arena-stats">
                                <div class="a-stat"><strong>3 × 2m</strong><span>Match Format</span></div>
                                <div class="a-stat"><strong>8m × 8m</strong><span>Octagonal Mat</span></div>
                                <div class="a-stat"><strong>PSS</strong><span>Electronic Scoring</span></div>
                            </div>
                            <a href="{{ url('/events/national_event') }}" class="c-btn mt-4">National Championships <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="arena-visual">
                            <div class="score-board">
                                <div class="sb-header">
                                    <span class="sb-tag">World Taekwondo Scoring</span>
                                    <span class="sb-live"><i></i> Best of 3 Rounds</span>
                                </div>
                                <div class="sb-rows">
                                    <div class="sb-row">
                                        <span class="sb-pts">+1</span>
                                        <div class="sb-detail"><strong>Valid Punch</strong><span>Clean strike to the trunk protector</span></div>
                                    </div>
                                    <div class="sb-row">
                                        <span class="sb-pts">+2</span>
                                        <div class="sb-detail"><strong>Trunk Kick</strong><span>Standard kick to the electronic hogu</span></div>
                                    </div>
                                    <div class="sb-row highlight">
                                        <span class="sb-pts">+3</span>
                                        <div class="sb-detail"><strong>Head Kick</strong><span>Controlled foot strike to the head gear</span></div>
                                    </div>
                                    <div class="sb-row">
                                        <span class="sb-pts">+4</span>
                                        <div class="sb-detail"><strong>Turning Trunk Kick</strong><span>Spinning kick to the body protector</span></div>
                                    </div>
                                    <div class="sb-row highlight-gold">
                                        <span class="sb-pts">+5</span>
                                        <div class="sb-detail"><strong>Turning Head Kick</strong><span>Spinning kick to the head — highest single score</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PANEL 2: POOMSAE --}}
                <div class="arena-panel" data-arena-panel="poomsae" role="tabpanel">
                    <div class="arena-grid">
                        <div class="arena-info">
                            <span class="arena-badge saffron">품새 · Patterns of Mastery</span>
                            <h3 class="arena-panel-title">Recognized &amp; Freestyle Poomsae</h3>
                            <p class="arena-panel-desc">
                                Poomsae is a defined sequence of offensive and defensive techniques performed against imaginary opponents. Athletes are judged on technical accuracy, explosive power, balance, rhythm, and expressive energy.
                            </p>
                            <div class="arena-stats">
                                <div class="a-stat"><strong>4.0 pts</strong><span>Accuracy Score</span></div>
                                <div class="a-stat"><strong>6.0 pts</strong><span>Presentation Score</span></div>
                                <div class="a-stat"><strong>17 Forms</strong><span>Taegeuk to Ilyeo</span></div>
                            </div>
                            <a href="{{ url('taekwondo') }}" class="c-btn mt-4">Explore Technique <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="arena-visual">
                            <div class="tenet-grid">
                                <div class="tenet-card"><span>01</span><strong>Accuracy</strong><p>Crisp stances, exact angles, and clean hand &amp; foot placement.</p></div>
                                <div class="tenet-card"><span>02</span><strong>Speed &amp; Power</strong><p>Explosive snap at impact balanced with fluid transitions.</p></div>
                                <div class="tenet-card"><span>03</span><strong>Rhythm &amp; Tempo</strong><p>Controlled breathing and dynamic pacing throughout the form.</p></div>
                                <div class="tenet-card"><span>04</span><strong>Expression of Energy</strong><p>Commanding presence, sharp focus, and indomitable spirit.</p></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PANEL 3: PARA TAEKWONDO --}}
                <div class="arena-panel" data-arena-panel="para" role="tabpanel">
                    <div class="arena-grid">
                        <div class="arena-info">
                            <span class="arena-badge blue">Paralympic Discipline</span>
                            <h3 class="arena-panel-title">Para Taekwondo India</h3>
                            <p class="arena-panel-desc">
                                Debuting at the Tokyo 2020 Paralympics, Para Taekwondo showcases extraordinary athleticism and resilience. India Taekwondo actively develops Para Kyorugi and Para Poomsae athletes for national and international podiums.
                            </p>
                            <div class="arena-stats">
                                <div class="a-stat"><strong>K44</strong><span>Paralympic Class</span></div>
                                <div class="a-stat"><strong>5 min</strong><span>Single Round</span></div>
                                <div class="a-stat"><strong>Global</strong><span>WT Sanctioned</span></div>
                            </div>
                            <a href="{{ url('contact') }}" class="c-btn mt-4">Join Para Program <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="arena-visual">
                            <div class="score-board">
                                <div class="sb-header">
                                    <span class="sb-tag">Para Competition Pillars</span>
                                    <span class="sb-live"><i></i> Inclusive Excellence</span>
                                </div>
                                <div class="sb-rows">
                                    <div class="sb-row">
                                        <span class="sb-pts">K40</span>
                                        <div class="sb-detail"><strong>Para Kyorugi</strong><span>Dynamic trunk-focused sparring with electronic scoring</span></div>
                                    </div>
                                    <div class="sb-row">
                                        <span class="sb-pts">P20</span>
                                        <div class="sb-detail"><strong>Para Poomsae</strong><span>Precision forms competition across adaptive classifications</span></div>
                                    </div>
                                    <div class="sb-row highlight">
                                        <span class="sb-pts">IND</span>
                                        <div class="sb-detail"><strong>National Camps</strong><span>Dedicated coaching, classification &amp; international exposure</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PANEL 4: BELT RANKS --}}
                <div class="arena-panel" data-arena-panel="belts" role="tabpanel">
                    <div class="arena-grid">
                        <div class="arena-info">
                            <span class="arena-badge saffron">급 · 단 · The Journey</span>
                            <h3 class="arena-panel-title">From White Belt to Black Belt</h3>
                            <p class="arena-panel-desc">
                                Every belt color symbolizes a stage of growth—from the innocence of a beginner to the mastery and responsibility of a Kukkiwon-certified Dan holder.
                            </p>
                            <a href="{{ url('taekwondo') }}" class="c-btn mt-4">Learn About Grading <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="arena-visual">
                            <div class="belt-list">
                                <div class="belt-item"><span class="belt-swatch" style="background:#f2f2f5"></span><div><strong>White (10th Gup)</strong><span>Innocence — a new student with no prior knowledge.</span></div></div>
                                <div class="belt-item"><span class="belt-swatch" style="background:#f5c518"></span><div><strong>Yellow (8th Gup)</strong><span>Earth — where the foundation of Taekwondo takes root.</span></div></div>
                                <div class="belt-item"><span class="belt-swatch" style="background:#17b04a"></span><div><strong>Green (6th Gup)</strong><span>Growth — skills begin to develop like a sprouting plant.</span></div></div>
                                <div class="belt-item"><span class="belt-swatch" style="background:#1e6bff"></span><div><strong>Blue (4th Gup)</strong><span>Sky — reaching higher as technique matures.</span></div></div>
                                <div class="belt-item"><span class="belt-swatch" style="background:#e8203e"></span><div><strong>Red (2nd Gup)</strong><span>Danger &amp; Caution — power tempered by self-control.</span></div></div>
                                <div class="belt-item"><span class="belt-swatch" style="background:#14141c;border:1px solid rgba(255,138,31,.7)"></span><div><strong>Black (1st–9th Dan)</strong><span>Maturity &amp; Mastery — the true beginning of lifelong learning.</span></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= ABOUT ================= --}}
    <section class="c-section c-about" id="about">
        <div class="big-num">TKD</div>
        <div class="container position-relative">
            <span class="c-eyebrow reveal-up">About India Taekwondo</span>
            <h2 class="c-title split" data-split>The way of<br><span class="grad">the foot &amp; fist</span></h2>
            <div class="row mt-5">
                <div class="col-lg-9">
                    <p class="about-text" data-words>
                        @if ($profile)
                            {{ \Illuminate\Support\Str::limit(strip_tags($profile->description), 520) }}
                        @else
                            Taekwondo is a Korean martial art and Olympic sport built on speed, precision and an indomitable spirit. India Taekwondo nurtures athletes from grassroots dojangs to the world stage.
                        @endif
                    </p>
                    <a href="{{ url('taekwondo') }}" class="c-btn mt-4 reveal-up">Read our story <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="pillars">
                <div class="pillar tilt reveal-up"><div class="n" data-count="{{ count($news) }}">0</div><div class="k">News Stories</div><p>National &amp; international updates from India Taekwondo.</p></div>
                <div class="pillar tilt reveal-up"><div class="n" data-count="{{ count($images) }}">0</div><div class="k">Photo Albums</div><p>Championships, camps and moments on the mat.</p></div>
                <div class="pillar tilt reveal-up"><div class="n" data-count="{{ count($videos) }}">0</div><div class="k">Video Albums</div><p>Relive the kicks, the clashes and the podiums.</p></div>
                <div class="pillar tilt reveal-up"><div class="n">5</div><div class="k">Tenets</div><p>Courtesy, integrity, perseverance, self-control, spirit.</p></div>
            </div>
        </div>
    </section>

    {{-- ================= NEWS (horizontal pinned scroll) ================= --}}
    @if(count($news) > 0)
    <section class="c-section c-news" id="news">
        <div class="news-pin">
            <div class="news-head">
                <div>
                    <span class="c-eyebrow">Latest from the mat</span>
                    <h2 class="c-title">News <em>Updates</em></h2>
                </div>
                <a href="{{ url('national_news') }}" class="c-btn ghost d-none d-md-inline-flex">All News <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="news-track">
                @foreach ($news as $item)
                    @php
                        $isIntl = $item->type == 'international_news';
                        $link = $isIntl ? $item->link : url('/'.$item->type.'/'.$item->id.'/'.$item->title);
                        $fallbackImg = asset('images/National-Taekwondo_1738579172.jpg');
                        $rawCover = trim((string) ($item->coverImage ?? ''));
                        if ($rawCover === '') {
                            $coverSrc = $fallbackImg;
                        } elseif (preg_match('#^https?://#i', $rawCover) || substr($rawCover, 0, 1) === '/') {
                            $coverSrc = $rawCover;
                        } else {
                            $coverSrc = asset($rawCover);
                        }
                    @endphp
                    <a class="n-card" href="{{ $link }}" @if($isIntl) target="_blank" rel="noopener" @endif>
                        <img src="{{ $coverSrc }}" alt="{{ $item->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ $fallbackImg }}';">
                        <span class="n-type">{{ $isIntl ? 'International' : 'National' }}</span>
                        <div class="n-body">
                            <div class="n-date">{{ date('d M Y', strtotime($item->Date)) }}</div>
                            <h4>{{ \Illuminate\Support\Str::limit($item->title, 60, '...') }}</h4>
                            <span class="n-more">Read story →</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= IMAGE GALLERY ================= --}}
    @if(count($images) > 0)
    <section class="c-section c-gallery" id="gallery">
        <div class="container">
            <span class="c-eyebrow reveal-up">Frozen in motion</span>
            <h2 class="c-title split" data-split>Photo <em>Gallery</em></h2>
            <div class="g-grid">
                @foreach ($images->sortByDesc('timestamp') as $item)
                    <a class="g-card tilt g-item" href="{{ url('image_gallery/'.$item->id.'/'.$item->album_name) }}">
                        <img src="{{ $item->coverImage ?: asset('images/kyorugi_1738578477.jpeg') }}" alt="{{ $item->album_name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/kyorugi_1738578477.jpeg') }}';">
                        <span class="g-ico"><i class="fas fa-image"></i></span>
                        <span class="g-label">{{ $item->album_name }}</span>
                        <span class="g-shine"></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= VIDEO GALLERY ================= --}}
    @if(count($videos) > 0)
    <section class="c-section c-videos" id="videos">
        <div class="container">
            <span class="c-eyebrow reveal-up">Watch the action</span>
            <h2 class="c-title split" data-split>Video <em>Gallery</em></h2>
            <div class="g-grid">
                @foreach ($videos->sortByDesc('timestamp') as $item)
                    <a class="g-card tilt g-item" href="{{ url('video_gallery/'.$item->id.'/'.$item->album_name) }}">
                        <img src="{{ $item->cover_image ?: asset('images/Flying_Double_Side_Kick_in_Martial_Arts_1738576722.jpg') }}" alt="{{ $item->album_name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/Flying_Double_Side_Kick_in_Martial_Arts_1738576722.jpg') }}';">
                        <span class="g-ico"><i class="fas fa-play"></i></span>
                        <span class="g-label">{{ $item->album_name }}</span>
                        <span class="g-shine"></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= CTA ================= --}}
    <section class="c-section c-cta">
        <span class="ring" style="width:40vw;height:40vw"></span>
        <span class="ring" style="width:65vw;height:65vw"></span>
        <span class="ring" style="width:90vw;height:90vw"></span>
        <div class="container position-relative">
            <span class="c-eyebrow reveal-up">Your journey starts here</span>
            <h2 class="c-title split" data-split>Step onto<br><span class="grad">the mat</span></h2>
            <div class="hero-cta justify-content-center reveal-up">
                <a href="{{ url('/events/national_event') }}" class="c-btn">Upcoming Events <i class="fas fa-arrow-right"></i></a>
                <a href="{{ url('contact') }}" class="c-btn ghost">Contact Us</a>
            </div>
        </div>
    </section>
</div>
@endsection
