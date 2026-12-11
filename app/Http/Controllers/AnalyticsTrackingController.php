<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsTrackingController extends Controller
{
    protected $analytics;

    public function __construct(AnalyticsService $analytics)
    {
        $this->analytics = $analytics;
    }

    /**
     * Receive lightweight client-side beacons for file downloads, UID registration clicks,
     * outbound clicks, and contact submissions.
     */
    public function track(Request $request)
    {
        $allowedTypes = [
            'file_download',
            'uid_registration_click',
            'outbound_click',
            'contact_submit',
        ];

        // Support both standard JSON POST and navigator.sendBeacon (text/plain JSON payload)
        $data = $request->all();
        if (empty($data)) {
            $raw = json_decode($request->getContent(), true);
            if (is_array($raw)) {
                $data = $raw;
            }
        }

        $eventType = isset($data['event_type']) ? trim((string) $data['event_type']) : '';
        if (!in_array($eventType, $allowedTypes, true)) {
            return response()->json(['ok' => false, 'error' => 'invalid_event'], 422);
        }

        $this->analytics->record($request, $eventType, [
            'page_path'    => $data['page_path'] ?? '/',
            'page_title'   => $data['page_title'] ?? null,
            'target_url'   => $data['target_url'] ?? null,
            'target_label' => $data['target_label'] ?? null,
            'referrer'     => $data['referrer'] ?? null,
            'timezone'     => $data['timezone'] ?? null,
        ]);

        return response()->json(['ok' => true]);
    }
}
