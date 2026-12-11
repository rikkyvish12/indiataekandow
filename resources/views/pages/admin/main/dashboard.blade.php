@extends('layouts.admin.admin')

@section('content')
<div class="adm-dash">
    {{-- Header Toolbar --}}
    <div class="adm-dash-header">
        <div>
            <h2 class="adm-dash-title">Analytics Dashboard</h2>
            <p class="adm-dash-sub">
                Live website visits, file downloads, UID registration clicks &amp; visitor locations &middot; <strong>{{ $rangeLabel }}</strong>
            </p>
        </div>
        <div class="adm-dash-controls">
            <div class="adm-range-pills" role="group" aria-label="Date range">
                @php
                    $ranges = [
                        'today' => 'Today',
                        '7d'    => '7D',
                        '30d'   => '30D',
                        '90d'   => '90D',
                        'all'   => 'All',
                    ];
                @endphp
                @foreach($ranges as $key => $label)
                    <a href="{{ route('admin.dashboard', ['range' => $key, 'event_type' => $activityFilter]) }}"
                       class="adm-range-pill {{ $range === $key ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <a href="{{ route('admin.dashboard.export', ['range' => $range]) }}" class="adm-export-btn" title="Export Analytics CSV">
                <i class="fas fa-file-csv"></i>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    @if(!$tableReady)
        <div class="alert alert-warning mb-4">
            Analytics storage table is not available yet. Run <code>php artisan migrate</code> once the database is connected to start recording live traffic.
        </div>
    @endif

    {{-- Top 4 KPI Cards --}}
    <div class="adm-kpi-grid">
        {{-- 1. Page Visits --}}
        <div class="adm-kpi-card">
            <div class="adm-kpi-top">
                <span class="adm-kpi-label">Total Page Visits</span>
                <span class="adm-kpi-icon is-blue"><i class="fas fa-chart-line"></i></span>
            </div>
            <div class="adm-kpi-value">{{ number_format($kpis['total_visits']) }}</div>
            <div class="adm-kpi-meta">
                <span><i class="fas fa-users mr-1"></i>{{ number_format($kpis['unique_visitors']) }} unique visitors</span>
                @if($kpis['visits_trend'] !== null)
                    <span class="adm-trend {{ $kpis['visits_trend'] >= 0 ? 'up' : 'down' }}">
                        {{ $kpis['visits_trend'] >= 0 ? '+' : '' }}{{ $kpis['visits_trend'] }}%
                    </span>
                @endif
            </div>
        </div>

        {{-- 2. UID Registration Clicks --}}
        <div class="adm-kpi-card">
            <div class="adm-kpi-top">
                <span class="adm-kpi-label">UID Registration Clicks</span>
                <span class="adm-kpi-icon is-red"><i class="fas fa-id-card"></i></span>
            </div>
            <div class="adm-kpi-value">{{ number_format($kpis['uid_clicks']) }}</div>
            <div class="adm-kpi-meta">
                <span><i class="fas fa-bullseye mr-1"></i>{{ $kpis['uid_ctr'] }}% visitor CTR</span>
                @if($kpis['uid_trend'] !== null)
                    <span class="adm-trend {{ $kpis['uid_trend'] >= 0 ? 'up' : 'down' }}">
                        {{ $kpis['uid_trend'] >= 0 ? '+' : '' }}{{ $kpis['uid_trend'] }}%
                    </span>
                @endif
            </div>
        </div>

        {{-- 3. File Downloads --}}
        <div class="adm-kpi-card">
            <div class="adm-kpi-top">
                <span class="adm-kpi-label">File Downloads</span>
                <span class="adm-kpi-icon is-green"><i class="fas fa-file-download"></i></span>
            </div>
            <div class="adm-kpi-value">{{ number_format($kpis['file_downloads']) }}</div>
            <div class="adm-kpi-meta">
                <span><i class="fas fa-folder-open mr-1"></i>{{ number_format($kpis['unique_files']) }} unique files</span>
                @if($kpis['downloads_trend'] !== null)
                    <span class="adm-trend {{ $kpis['downloads_trend'] >= 0 ? 'up' : 'down' }}">
                        {{ $kpis['downloads_trend'] >= 0 ? '+' : '' }}{{ $kpis['downloads_trend'] }}%
                    </span>
                @endif
            </div>
        </div>

        {{-- 4. Top Visitor Location --}}
        <div class="adm-kpi-card">
            <div class="adm-kpi-top">
                <span class="adm-kpi-label">Top Visitor Location</span>
                <span class="adm-kpi-icon is-amber"><i class="fas fa-map-marker-alt"></i></span>
            </div>
            <div class="adm-kpi-value is-text" title="{{ $kpis['top_location'] }}">{{ $kpis['top_location'] }}</div>
            <div class="adm-kpi-meta">
                <span><i class="fas fa-globe-asia mr-1"></i>{{ number_format($kpis['distinct_locations']) }} distinct locations</span>
            </div>
        </div>
    </div>

    {{-- Charts Row: Trend + Devices --}}
    <div class="row mt-4">
        <div class="col-lg-8 mb-4">
            <div class="adm-panel h-100">
                <div class="adm-panel-head">
                    <div>
                        <h4 class="adm-panel-title">Traffic &amp; Engagement Trend</h4>
                        <span class="adm-panel-sub">Page visits, UID registration clicks &amp; file downloads over time</span>
                    </div>
                    <div class="adm-chart-legend">
                        <span><i class="adm-dot is-blue"></i>Visits</span>
                        <span><i class="adm-dot is-red"></i>UID Clicks</span>
                        <span><i class="adm-dot is-green"></i>Downloads</span>
                    </div>
                </div>
                <div class="adm-chart-wrap">
                    <canvas id="admTrendChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="adm-panel h-100">
                <div class="adm-panel-head">
                    <div>
                        <h4 class="adm-panel-title">Devices &amp; Browsers</h4>
                        <span class="adm-panel-sub">Audience platform breakdown</span>
                    </div>
                </div>
                <div class="adm-donut-wrap">
                    <canvas id="admDeviceChart"></canvas>
                </div>
                @php
                    $totalBrowserEvents = max(1, (int) $browserBreakdown->sum('total'));
                @endphp
                <div class="adm-browser-list">
                    @forelse($browserBreakdown as $b)
                        @php $pct = round(($b->total / $totalBrowserEvents) * 100); @endphp
                        <div class="adm-bar-item">
                            <div class="adm-bar-row">
                                <span>{{ $b->browser }}</span>
                                <span class="adm-bar-val">{{ number_format($b->total) }} ({{ $pct }}%)</span>
                            </div>
                            <div class="adm-bar-track">
                                <div class="adm-bar-fill is-blue" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="adm-empty-inline">Browser metrics appear once visitors browse the website.</p>
                    @endforelse
                </div>
                <div class="adm-extra-pills">
                    <span><i class="fas fa-external-link-alt"></i> Outbound: <strong>{{ number_format($kpis['outbound_clicks']) }}</strong></span>
                    <span><i class="fas fa-envelope"></i> Contact Forms: <strong>{{ number_format($kpis['contact_submits']) }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Row 2: Visitor Locations + UID Registration Click Sources --}}
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="adm-panel h-100">
                <div class="adm-panel-head">
                    <div>
                        <h4 class="adm-panel-title"><i class="fas fa-map-marked-alt mr-2 text-danger"></i>Visitor Locations</h4>
                        <span class="adm-panel-sub">Top countries, states &amp; cities visiting India Taekwondo</span>
                    </div>
                </div>
                @if($topLocations->isNotEmpty())
                    @php $maxLoc = max(1, (int) $topLocations->max('total_events')); @endphp
                    <div class="table-responsive">
                        <table class="table adm-compact-table">
                            <thead>
                                <tr>
                                    <th>Location</th>
                                    <th>Visits</th>
                                    <th>Unique</th>
                                    <th style="width: 120px;">Share</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topLocations as $loc)
                                    @php
                                        $pct = round(($loc->total_events / $maxLoc) * 100);
                                        $subLoc = implode(' · ', array_filter([
                                            $loc->region !== 'Unknown' ? $loc->region : null,
                                            $loc->country !== 'Unknown' ? $loc->country : null,
                                        ]));
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="adm-cell-main">{{ $loc->city !== 'Unknown' ? $loc->city : $loc->country }}</div>
                                            @if($subLoc)
                                                <div class="adm-cell-sub">{{ $subLoc }}</div>
                                            @endif
                                        </td>
                                        <td>{{ number_format($loc->visits ?: $loc->total_events) }}</td>
                                        <td>{{ number_format($loc->unique_visitors) }}</td>
                                        <td>
                                            <div class="adm-bar-track">
                                                <div class="adm-bar-fill is-amber" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="adm-empty-state">
                        <i class="fas fa-globe-asia"></i>
                        <p>No visitor location data recorded yet. Open the public website to start capturing live visits.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="adm-panel h-100">
                <div class="adm-panel-head">
                    <div>
                        <h4 class="adm-panel-title"><i class="fas fa-id-badge mr-2 text-primary"></i>UID Registration Click Sources</h4>
                        <span class="adm-panel-sub">Which CTA buttons and pages drive portal.indiataekwondo.com registrations</span>
                    </div>
                </div>
                @if($uidSources->isNotEmpty())
                    @php $totalUid = max(1, (int) $uidSources->sum('click_count')); @endphp
                    <div class="table-responsive">
                        <table class="table adm-compact-table">
                            <thead>
                                <tr>
                                    <th>Button / Placement</th>
                                    <th>Source Page</th>
                                    <th>Clicks</th>
                                    <th style="width: 110px;">Share</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($uidSources as $src)
                                    @php $pct = round(($src->click_count / $totalUid) * 100); @endphp
                                    <tr>
                                        <td>
                                            <div class="adm-cell-main">{{ $src->source_label }}</div>
                                            <div class="adm-cell-sub">Last: {{ \Carbon\Carbon::parse($src->last_clicked)->diffForHumans() }}</div>
                                        </td>
                                        <td><code>{{ $src->page_path }}</code></td>
                                        <td><span class="adm-count-pill is-red">{{ number_format($src->click_count) }}</span></td>
                                        <td>
                                            <div class="adm-bar-track">
                                                <div class="adm-bar-fill is-red" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="adm-empty-state">
                        <i class="fas fa-mouse-pointer"></i>
                        <p>No UID Registration clicks tracked yet. Clicks on Navbar, Hero, Quick Strip, and Footer UID buttons are logged automatically.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Row 3: Top Downloaded Files + Most Visited Pages --}}
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="adm-panel h-100">
                <div class="adm-panel-head">
                    <div>
                        <h4 class="adm-panel-title"><i class="fas fa-file-pdf mr-2 text-success"></i>Top Downloaded Files</h4>
                        <span class="adm-panel-sub">Most downloaded PDFs, circulars, rules &amp; results</span>
                    </div>
                </div>
                @if($topDownloads->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table adm-compact-table">
                            <thead>
                                <tr>
                                    <th>Document / File</th>
                                    <th>Page</th>
                                    <th>Downloads</th>
                                    <th>Last Downloaded</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topDownloads as $dl)
                                    <tr>
                                        <td>
                                            @if($dl->target_url)
                                                <a href="{{ $dl->target_url }}" target="_blank" rel="noopener noreferrer" class="adm-cell-main d-block">
                                                    {{ \Illuminate\Support\Str::limit($dl->file_name, 48) }}
                                                </a>
                                            @else
                                                <span class="adm-cell-main">{{ \Illuminate\Support\Str::limit($dl->file_name, 48) }}</span>
                                            @endif
                                        </td>
                                        <td><code>{{ $dl->page_path }}</code></td>
                                        <td><span class="adm-count-pill is-green">{{ number_format($dl->download_count) }}</span></td>
                                        <td class="adm-cell-sub">{{ \Carbon\Carbon::parse($dl->last_downloaded)->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="adm-empty-state">
                        <i class="fas fa-cloud-download-alt"></i>
                        <p>No file downloads tracked yet. Any PDF or document click on Documents &amp; Downloads, Rules, or Results is logged automatically.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="adm-panel h-100">
                <div class="adm-panel-head">
                    <div>
                        <h4 class="adm-panel-title"><i class="fas fa-layer-group mr-2 text-primary"></i>Most Visited Pages</h4>
                        <span class="adm-panel-sub">Top public pages ranked by traffic volume</span>
                    </div>
                </div>
                @if($topPages->isNotEmpty())
                    @php $maxViews = max(1, (int) $topPages->max('views')); @endphp
                    <div class="table-responsive">
                        <table class="table adm-compact-table">
                            <thead>
                                <tr>
                                    <th>Page URL</th>
                                    <th>Views</th>
                                    <th>Unique</th>
                                    <th style="width: 110px;">Share</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topPages as $pg)
                                    @php $pct = round(($pg->views / $maxViews) * 100); @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ url($pg->page_path) }}" target="_blank" rel="noopener noreferrer">
                                                {{ $pg->page_path }}
                                            </a>
                                        </td>
                                        <td>{{ number_format($pg->views) }}</td>
                                        <td>{{ number_format($pg->unique_visitors) }}</td>
                                        <td>
                                            <div class="adm-bar-track">
                                                <div class="adm-bar-fill is-blue" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="adm-empty-state">
                        <i class="fas fa-compass"></i>
                        <p>No page views recorded yet. Every public page visit is automatically tracked by middleware.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Row 4: Live Recent Activity Feed --}}
    <div class="adm-panel mb-4">
        <div class="adm-panel-head">
            <div>
                <h4 class="adm-panel-title"><i class="fas fa-bolt mr-2 text-warning"></i>Recent Live Activity</h4>
                <span class="adm-panel-sub">Latest 25 tracked visitor actions across the website</span>
            </div>
            <div class="adm-filter-tabs">
                @php
                    $eventTabs = [
                        'all'                    => 'All',
                        'page_view'              => 'Visits',
                        'uid_registration_click' => 'UID Clicks',
                        'file_download'          => 'Downloads',
                        'outbound_click'         => 'Outbound',
                        'contact_submit'         => 'Contact',
                    ];
                @endphp
                @foreach($eventTabs as $ekey => $elabel)
                    <a href="{{ route('admin.dashboard', ['range' => $range, 'event_type' => $ekey]) }}"
                       class="adm-filter-tab {{ $activityFilter === $ekey ? 'active' : '' }}">
                        {{ $elabel }}
                    </a>
                @endforeach
            </div>
        </div>

        @if($recentActivity->isNotEmpty())
            <div class="table-responsive">
                <table class="table adm-compact-table">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Page / Action Detail</th>
                            <th>Location</th>
                            <th>Device &amp; Browser</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentActivity as $act)
                            @php
                                $badgeMap = [
                                    'page_view'              => ['label' => 'Page Visit', 'cls' => 'is-blue', 'icon' => 'fa-eye'],
                                    'uid_registration_click' => ['label' => 'UID Click', 'cls' => 'is-red', 'icon' => 'fa-id-card'],
                                    'file_download'          => ['label' => 'Download', 'cls' => 'is-green', 'icon' => 'fa-download'],
                                    'outbound_click'         => ['label' => 'Outbound', 'cls' => 'is-amber', 'icon' => 'fa-external-link-alt'],
                                    'contact_submit'         => ['label' => 'Contact', 'cls' => 'is-purple', 'icon' => 'fa-envelope'],
                                ];
                                $badge = $badgeMap[$act->event_type] ?? ['label' => $act->event_type, 'cls' => 'is-blue', 'icon' => 'fa-circle'];
                                $locText = implode(', ', array_filter([
                                    ($act->city && $act->city !== 'Unknown') ? $act->city : null,
                                    ($act->region && $act->region !== 'Unknown' && $act->region !== 'Local Network') ? $act->region : null,
                                    ($act->country && $act->country !== 'Unknown') ? $act->country : null,
                                ])) ?: 'Unknown';
                            @endphp
                            <tr>
                                <td>
                                    <span class="adm-event-badge {{ $badge['cls'] }}">
                                        <i class="fas {{ $badge['icon'] }}"></i> {{ $badge['label'] }}
                                    </span>
                                </td>
                                <td>
                                    <div class="adm-cell-main">
                                        @if($act->target_label)
                                            {{ \Illuminate\Support\Str::limit($act->target_label, 55) }}
                                        @else
                                            {{ $act->page_path }}
                                        @endif
                                    </div>
                                    @if($act->target_label)
                                        <div class="adm-cell-sub">on <code>{{ $act->page_path }}</code></div>
                                    @endif
                                </td>
                                <td>{{ $locText }}</td>
                                <td>
                                    <span>{{ $act->device_type ?: 'Desktop' }}</span>
                                    <span class="adm-cell-sub">&middot; {{ $act->browser ?: 'Other' }} ({{ $act->os ?: 'Other' }})</span>
                                </td>
                                <td class="adm-cell-sub" title="{{ optional($act->created_at)->format('d M Y, H:i:s') }}">
                                    {{ optional($act->created_at)->diffForHumans() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="adm-empty-state">
                <i class="fas fa-stream"></i>
                <p>No activity events match this filter yet. Visit the public site, download a PDF, or click UID Registration to see live events appear here.</p>
            </div>
        @endif
    </div>

    {{-- Row 5: CMS Quick Content Overview --}}
    <div class="adm-cms-strip">
        <a href="{{ route('admin.slider.index') }}" class="adm-cms-tile">
            <span class="adm-cms-num">{{ number_format($cmsStats['sliders']) }}</span>
            <span class="adm-cms-lbl">Home Sliders</span>
        </a>
        <a href="{{ route('admin.national_event.index') }}" class="adm-cms-tile">
            <span class="adm-cms-num">{{ number_format($cmsStats['events']) }}</span>
            <span class="adm-cms-lbl">Events</span>
        </a>
        <a href="{{ route('admin.national_news.index') }}" class="adm-cms-tile">
            <span class="adm-cms-num">{{ number_format($cmsStats['news']) }}</span>
            <span class="adm-cms-lbl">News Articles</span>
        </a>
        <a href="{{ route('admin.documents.index') }}" class="adm-cms-tile">
            <span class="adm-cms-num">{{ number_format($cmsStats['documents']) }}</span>
            <span class="adm-cms-lbl">Documents</span>
        </a>
        <a href="{{ route('admin.full_member.index') }}" class="adm-cms-tile">
            <span class="adm-cms-num">{{ number_format($cmsStats['associations']) }}</span>
            <span class="adm-cms-lbl">Associations</span>
        </a>
        <a href="{{ route('admin.album.index') }}" class="adm-cms-tile">
            <span class="adm-cms-num">{{ number_format($cmsStats['albums']) }}</span>
            <span class="adm-cms-lbl">Photo Albums</span>
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    if (typeof Chart === 'undefined') return;

    var trendData = @json($chartData);
    var deviceRows = @json($deviceBreakdown);

    function themeColors() {
        var isNight = document.documentElement.getAttribute('data-admin-theme') === 'night';
        return {
            text: isNight ? '#cbd5e1' : '#475569',
            grid: isNight ? 'rgba(148, 163, 184, 0.12)' : 'rgba(15, 31, 61, 0.07)',
            tooltipBg: isNight ? '#0f172a' : '#0f1f3d',
            blue: isNight ? '#3b82f6' : '#1d4ed8',
            blueFill: isNight ? 'rgba(59, 130, 246, 0.16)' : 'rgba(29, 78, 216, 0.10)',
            red: isNight ? '#f43f5e' : '#e11d48',
            redFill: isNight ? 'rgba(244, 63, 94, 0.16)' : 'rgba(225, 29, 72, 0.10)',
            green: isNight ? '#22c55e' : '#15803d',
            greenFill: isNight ? 'rgba(34, 197, 94, 0.15)' : 'rgba(21, 128, 61, 0.10)',
            amber: '#f59e0b',
            surface: isNight ? '#111a2e' : '#ffffff'
        };
    }

    var trendChart = null;
    var deviceChart = null;

    function renderCharts() {
        var c = themeColors();

        // 1. Trend Line Chart
        var trendEl = document.getElementById('admTrendChart');
        if (trendEl) {
            if (trendChart) trendChart.destroy();
            trendChart = new Chart(trendEl, {
                type: 'line',
                data: {
                    labels: trendData.labels && trendData.labels.length ? trendData.labels : ['Today'],
                    datasets: [
                        {
                            label: 'Page Visits',
                            data: trendData.visits && trendData.visits.length ? trendData.visits : [0],
                            borderColor: c.blue,
                            backgroundColor: c.blueFill,
                            borderWidth: 2.2,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 2.5,
                            pointHoverRadius: 5
                        },
                        {
                            label: 'UID Clicks',
                            data: trendData.uidClicks && trendData.uidClicks.length ? trendData.uidClicks : [0],
                            borderColor: c.red,
                            backgroundColor: c.redFill,
                            borderWidth: 2.2,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 2.5,
                            pointHoverRadius: 5
                        },
                        {
                            label: 'File Downloads',
                            data: trendData.downloads && trendData.downloads.length ? trendData.downloads : [0],
                            borderColor: c.green,
                            backgroundColor: c.greenFill,
                            borderWidth: 2.2,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 2.5,
                            pointHoverRadius: 5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: c.tooltipBg,
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            padding: 10,
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: c.text, maxTicksLimit: 10, font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: c.grid },
                            ticks: { color: c.text, precision: 0, font: { size: 11 } }
                        }
                    }
                }
            });
        }

        // 2. Device Doughnut Chart
        var devEl = document.getElementById('admDeviceChart');
        if (devEl) {
            if (deviceChart) deviceChart.destroy();
            var hasDevices = Array.isArray(deviceRows) && deviceRows.length > 0;
            var labels = hasDevices ? deviceRows.map(function (r) { return r.device_type; }) : ['No data yet'];
            var values = hasDevices ? deviceRows.map(function (r) { return Number(r.total) || 0; }) : [1];
            var colors = hasDevices ? [c.blue, c.red, c.amber, c.green] : [c.grid];

            deviceChart = new Chart(devEl, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: colors,
                        borderColor: c.surface,
                        borderWidth: 3,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: c.text,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 14,
                                font: { size: 12 }
                            }
                        },
                        tooltip: {
                            enabled: hasDevices,
                            backgroundColor: c.tooltipBg,
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            padding: 10,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }
    }

    renderCharts();

    // Live re-theme charts whenever the user switches Day / Night mode
    if (typeof MutationObserver !== 'undefined') {
        new MutationObserver(function () {
            renderCharts();
        }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-admin-theme'] });
    }
})();
</script>
@endsection
