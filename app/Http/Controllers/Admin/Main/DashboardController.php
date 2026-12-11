<?php

namespace App\Http\Controllers\Admin\Main;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Association;
use App\Models\Documents;
use App\Models\Events;
use App\Models\News;
use App\Models\SiteAnalyticsEvent;
use App\Models\Slider;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Render the Admin Analytics Dashboard.
     */
    public function index(Request $request)
    {
        $range = $request->get('range', '30d');
        $allowedRanges = ['today', '7d', '30d', '90d', 'all'];
        if (!in_array($range, $allowedRanges, true)) {
            $range = '30d';
        }

        $activityFilter = $request->get('event_type', 'all');
        $allowedEvents = ['all', 'page_view', 'file_download', 'uid_registration_click', 'outbound_click', 'contact_submit'];
        if (!in_array($activityFilter, $allowedEvents, true)) {
            $activityFilter = 'all';
        }

        $tableReady = SiteAnalyticsEvent::ensureTableExists();
        [$startDate, $prevStartDate, $prevEndDate, $rangeLabel] = $this->resolveDateWindow($range);

        // Default empty metrics in case DB table has no data yet
        $kpis = [
            'total_visits'          => 0,
            'unique_visitors'       => 0,
            'visits_trend'          => null,
            'uid_clicks'            => 0,
            'uid_trend'             => null,
            'uid_ctr'               => 0.0,
            'file_downloads'        => 0,
            'unique_files'          => 0,
            'downloads_trend'       => null,
            'top_location'          => 'No data yet',
            'distinct_locations'    => 0,
            'outbound_clicks'       => 0,
            'contact_submits'       => 0,
        ];

        $chartData = [
            'labels'    => [],
            'visits'    => [],
            'downloads' => [],
            'uidClicks' => [],
        ];

        $topLocations = collect();
        $topDownloads = collect();
        $uidSources = collect();
        $topPages = collect();
        $deviceBreakdown = collect();
        $browserBreakdown = collect();
        $recentActivity = collect();

        if ($tableReady) {
            $baseQuery = SiteAnalyticsEvent::query();
            if ($startDate) {
                $baseQuery->where('created_at', '>=', $startDate);
            }

            // KPI counts
            $kpis['total_visits'] = (clone $baseQuery)->where('event_type', 'page_view')->count();
            $kpis['unique_visitors'] = (clone $baseQuery)
                ->where('event_type', 'page_view')
                ->whereNotNull('visitor_hash')
                ->distinct('visitor_hash')
                ->count('visitor_hash');

            $kpis['uid_clicks'] = (clone $baseQuery)->where('event_type', 'uid_registration_click')->count();
            $kpis['file_downloads'] = (clone $baseQuery)->where('event_type', 'file_download')->count();
            $kpis['unique_files'] = (clone $baseQuery)
                ->where('event_type', 'file_download')
                ->whereNotNull('target_url')
                ->distinct('target_url')
                ->count('target_url');
            $kpis['outbound_clicks'] = (clone $baseQuery)->where('event_type', 'outbound_click')->count();
            $kpis['contact_submits'] = (clone $baseQuery)->where('event_type', 'contact_submit')->count();

            $kpis['uid_ctr'] = $kpis['unique_visitors'] > 0
                ? round(($kpis['uid_clicks'] / $kpis['unique_visitors']) * 100, 1)
                : ($kpis['total_visits'] > 0 ? round(($kpis['uid_clicks'] / $kpis['total_visits']) * 100, 1) : 0.0);

            // Previous period comparisons for trend badges
            if ($prevStartDate && $prevEndDate) {
                $prevQuery = SiteAnalyticsEvent::whereBetween('created_at', [$prevStartDate, $prevEndDate]);
                $prevVisits = (clone $prevQuery)->where('event_type', 'page_view')->count();
                $prevUid = (clone $prevQuery)->where('event_type', 'uid_registration_click')->count();
                $prevDownloads = (clone $prevQuery)->where('event_type', 'file_download')->count();

                $kpis['visits_trend'] = $this->computeTrend($kpis['total_visits'], $prevVisits);
                $kpis['uid_trend'] = $this->computeTrend($kpis['uid_clicks'], $prevUid);
                $kpis['downloads_trend'] = $this->computeTrend($kpis['file_downloads'], $prevDownloads);
            }

            // Daily Trend Series
            $chartData = $this->buildTrendSeries($range, $startDate);

            // Top Visitor Locations (Country / State / City)
            $topLocations = (clone $baseQuery)
                ->select(
                    DB::raw("COALESCE(NULLIF(country, ''), 'Unknown') as country"),
                    DB::raw("COALESCE(NULLIF(region, ''), 'Unknown') as region"),
                    DB::raw("COALESCE(NULLIF(city, ''), 'Unknown') as city"),
                    DB::raw('COUNT(*) as total_events'),
                    DB::raw("SUM(CASE WHEN event_type = 'page_view' THEN 1 ELSE 0 END) as visits"),
                    DB::raw('COUNT(DISTINCT visitor_hash) as unique_visitors')
                )
                ->groupBy('country', 'region', 'city')
                ->orderByDesc('visits')
                ->orderByDesc('total_events')
                ->limit(10)
                ->get();

            $kpis['distinct_locations'] = (clone $baseQuery)
                ->select(DB::raw("COUNT(DISTINCT CONCAT(COALESCE(country,''), '|', COALESCE(region,''), '|', COALESCE(city,''))) as c"))
                ->value('c') ?: 0;

            if ($topLocations->isNotEmpty()) {
                $firstLoc = $topLocations->first();
                $parts = array_filter([
                    $firstLoc->city !== 'Unknown' ? $firstLoc->city : null,
                    $firstLoc->region !== 'Unknown' && $firstLoc->region !== 'Local Network' ? $firstLoc->region : null,
                    $firstLoc->country !== 'Unknown' ? $firstLoc->country : null,
                ]);
                $kpis['top_location'] = !empty($parts) ? implode(', ', array_slice($parts, 0, 2)) : 'Unknown';
            }

            // Top Downloaded Files
            $topDownloads = (clone $baseQuery)
                ->where('event_type', 'file_download')
                ->select(
                    DB::raw("COALESCE(NULLIF(target_label, ''), target_url, 'Unnamed File') as file_name"),
                    'target_url',
                    'page_path',
                    DB::raw('COUNT(*) as download_count'),
                    DB::raw('MAX(created_at) as last_downloaded')
                )
                ->groupBy('file_name', 'target_url', 'page_path')
                ->orderByDesc('download_count')
                ->limit(10)
                ->get();

            // UID Registration Click Sources
            $uidSources = (clone $baseQuery)
                ->where('event_type', 'uid_registration_click')
                ->select(
                    DB::raw("COALESCE(NULLIF(target_label, ''), 'UID Registration Link') as source_label"),
                    'page_path',
                    DB::raw('COUNT(*) as click_count'),
                    DB::raw('MAX(created_at) as last_clicked')
                )
                ->groupBy('source_label', 'page_path')
                ->orderByDesc('click_count')
                ->limit(8)
                ->get();

            // Most Visited Pages
            $topPages = (clone $baseQuery)
                ->where('event_type', 'page_view')
                ->select(
                    'page_path',
                    DB::raw('COUNT(*) as views'),
                    DB::raw('COUNT(DISTINCT visitor_hash) as unique_visitors')
                )
                ->groupBy('page_path')
                ->orderByDesc('views')
                ->limit(10)
                ->get();

            // Device Breakdown
            $deviceBreakdown = (clone $baseQuery)
                ->select(
                    DB::raw("COALESCE(NULLIF(device_type, ''), 'Desktop') as device_type"),
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy('device_type')
                ->orderByDesc('total')
                ->get();

            // Browser Breakdown
            $browserBreakdown = (clone $baseQuery)
                ->select(
                    DB::raw("COALESCE(NULLIF(browser, ''), 'Other') as browser"),
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy('browser')
                ->orderByDesc('total')
                ->limit(6)
                ->get();

            // Live Activity Feed
            $recentQuery = (clone $baseQuery)->orderByDesc('created_at');
            if ($activityFilter !== 'all') {
                $recentQuery->where('event_type', $activityFilter);
            }
            $recentActivity = $recentQuery->limit(25)->get();
        }

        // CMS Content Overview Counts (safe fallback if any table is empty/unavailable)
        $cmsStats = $this->fetchCmsSummary();

        return view('pages.admin.main.dashboard', compact(
            'range',
            'rangeLabel',
            'activityFilter',
            'kpis',
            'chartData',
            'topLocations',
            'topDownloads',
            'uidSources',
            'topPages',
            'deviceBreakdown',
            'browserBreakdown',
            'recentActivity',
            'cmsStats',
            'tableReady'
        ));
    }

    /**
     * Export filtered analytics events as a CSV spreadsheet.
     */
    public function exportCsv(Request $request)
    {
        $range = $request->get('range', '30d');
        [$startDate] = $this->resolveDateWindow($range);

        $filename = 'india-taekwondo-analytics-' . $range . '-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($startDate) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Timestamp',
                'Event Type',
                'Page Path',
                'Target / File Label',
                'Target URL',
                'Country',
                'State / Region',
                'City',
                'Device',
                'Browser',
                'OS',
                'Referrer',
            ]);

            if (SiteAnalyticsEvent::ensureTableExists()) {
                $query = SiteAnalyticsEvent::orderByDesc('created_at');
                if ($startDate) {
                    $query->where('created_at', '>=', $startDate);
                }

                $query->chunk(500, function ($rows) use ($out) {
                    foreach ($rows as $row) {
                        fputcsv($out, [
                            optional($row->created_at)->format('Y-m-d H:i:s'),
                            $row->event_type,
                            $row->page_path,
                            $row->target_label,
                            $row->target_url,
                            $row->country,
                            $row->region,
                            $row->city,
                            $row->device_type,
                            $row->browser,
                            $row->os,
                            $row->referrer,
                        ]);
                    }
                });
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function resolveDateWindow(string $range): array
    {
        $now = Carbon::now();

        switch ($range) {
            case 'today':
                $start = $now->copy()->startOfDay();
                return [$start, $start->copy()->subDay(), $start->copy()->subSecond(), 'Today'];
            case '7d':
                $start = $now->copy()->subDays(6)->startOfDay();
                return [$start, $start->copy()->subDays(7), $start->copy()->subSecond(), 'Last 7 Days'];
            case '90d':
                $start = $now->copy()->subDays(89)->startOfDay();
                return [$start, $start->copy()->subDays(90), $start->copy()->subSecond(), 'Last 90 Days'];
            case 'all':
                return [null, null, null, 'All Time'];
            case '30d':
            default:
                $start = $now->copy()->subDays(29)->startOfDay();
                return [$start, $start->copy()->subDays(30), $start->copy()->subSecond(), 'Last 30 Days'];
        }
    }

    protected function computeTrend(int $current, int $previous): ?float
    {
        if ($previous === 0) {
            return $current > 0 ? 100.0 : null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    protected function buildTrendSeries(string $range, ?Carbon $startDate): array
    {
        $now = Carbon::now();
        $daysCount = $range === 'today' ? 1 : ($range === '7d' ? 7 : ($range === '90d' ? 90 : 30));

        if ($range === 'today') {
            // Hourly buckets for Today
            $rows = SiteAnalyticsEvent::where('created_at', '>=', $startDate)
                ->select(
                    DB::raw('HOUR(created_at) as bucket'),
                    'event_type',
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy('bucket', 'event_type')
                ->get();

            $map = [];
            foreach ($rows as $r) {
                $map[(int) $r->bucket][$r->event_type] = (int) $r->total;
            }

            $labels = $visits = $downloads = $uidClicks = [];
            $maxHour = (int) $now->format('G');
            for ($h = 0; $h <= $maxHour; $h++) {
                $labels[] = sprintf('%02d:00', $h);
                $visits[] = $map[$h]['page_view'] ?? 0;
                $downloads[] = $map[$h]['file_download'] ?? 0;
                $uidClicks[] = $map[$h]['uid_registration_click'] ?? 0;
            }

            return compact('labels', 'visits', 'downloads', 'uidClicks');
        }

        // Daily buckets
        $seriesStart = $startDate ?: $now->copy()->subDays($daysCount - 1)->startOfDay();
        $rows = SiteAnalyticsEvent::where('created_at', '>=', $seriesStart)
            ->select(
                DB::raw('DATE(created_at) as bucket'),
                'event_type',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bucket', 'event_type')
            ->get();

        $map = [];
        foreach ($rows as $r) {
            $map[$r->bucket][$r->event_type] = (int) $r->total;
        }

        $labels = $visits = $downloads = $uidClicks = [];
        $cursor = $seriesStart->copy();
        $end = $now->copy()->startOfDay();
        while ($cursor->lte($end)) {
            $key = $cursor->format('Y-m-d');
            $labels[] = $cursor->format('d M');
            $visits[] = $map[$key]['page_view'] ?? 0;
            $downloads[] = $map[$key]['file_download'] ?? 0;
            $uidClicks[] = $map[$key]['uid_registration_click'] ?? 0;
            $cursor->addDay();
        }

        return compact('labels', 'visits', 'downloads', 'uidClicks');
    }

    protected function fetchCmsSummary(): array
    {
        $counts = [
            'events'       => 0,
            'news'         => 0,
            'documents'    => 0,
            'associations' => 0,
            'albums'       => 0,
            'sliders'      => 0,
        ];

        $safeCount = function (callable $fn) {
            try {
                return (int) $fn();
            } catch (\Throwable $e) {
                return 0;
            }
        };

        $counts['events'] = $safeCount(fn () => Events::count());
        $counts['news'] = $safeCount(fn () => News::count());
        $counts['documents'] = $safeCount(fn () => Documents::count());
        $counts['associations'] = $safeCount(fn () => Association::count());
        $counts['albums'] = $safeCount(fn () => Album::count());
        $counts['sliders'] = $safeCount(fn () => Slider::count());

        return $counts;
    }
}
