<?php

namespace App\Services;

use App\Models\AntiDoping;
use App\Models\Association;
use App\Models\Committee;
use App\Models\Documents;
use App\Models\Election;
use App\Models\Events;
use App\Models\Governance;
use App\Models\Management;
use App\Models\News;
use App\Models\Results;
use App\Models\RulesAndRegulations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class GeminiAgentService
{
    protected string $apiKey;
    protected string $model;
    protected string $apiVersion;
    protected string $thinkingLevel;
    protected int $timeout;

    public function __construct()
    {
        $this->apiKey = trim((string) config('services.gemini.api_key', ''));
        $this->model = trim((string) config('services.gemini.model', 'gemini-helium')) ?: 'gemini-helium';
        $this->apiVersion = trim((string) config('services.gemini.api_version', 'v1')) ?: 'v1';
        $this->thinkingLevel = trim((string) config('services.gemini.thinking_level', 'low')) ?: 'low';
        $this->timeout = max(15, (int) config('services.gemini.timeout', 45));
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    /**
     * Send a user message to the Gemini Interactions API and run any requested DB tools.
     *
     * @return array{ok:bool, reply:string, interaction_id:?string, tools_used:array, configured:bool, error?:string}
     */
    public function chat(string $message, ?string $previousInteractionId = null): array
    {
        if (!$this->isConfigured()) {
            return [
                'ok'             => false,
                'configured'     => false,
                'interaction_id' => null,
                'tools_used'     => [],
                'reply'          => 'The India Taekwondo AI Assistant is almost ready — add `GEMINI_API_KEY` to your `.env` file (get a key at [Google AI Studio](https://aistudio.google.com/apikey)) and clear config cache (`php artisan config:clear`).',
            ];
        }

        $toolsUsed = [];
        $currentInteractionId = $previousInteractionId;
        $input = $message;
        $maxToolRounds = 4;

        for ($round = 0; $round <= $maxToolRounds; $round++) {
            $payload = [
                'model'              => $this->model,
                'system_instruction' => $this->systemInstruction(),
                'tools'              => $this->toolDeclarations(),
                'input'              => $input,
                'generation_config'  => [
                    'temperature'    => 0.3,
                    'thinking_level' => $this->thinkingLevel,
                ],
            ];

            if (!empty($currentInteractionId)) {
                $payload['previous_interaction_id'] = $currentInteractionId;
            }

            $response = $this->callInteractionsApi($payload);

            // If a stale previous_interaction_id expired, retry once without it on the first round
            if (!$response['ok'] && $round === 0 && !empty($currentInteractionId) && ($response['status'] === 400 || $response['status'] === 404)) {
                unset($payload['previous_interaction_id']);
                $currentInteractionId = null;
                $response = $this->callInteractionsApi($payload);
            }

            if (!$response['ok']) {
                return [
                    'ok'             => false,
                    'configured'     => true,
                    'interaction_id' => $currentInteractionId,
                    'tools_used'     => array_values(array_unique($toolsUsed)),
                    'reply'          => 'Sorry, I could not reach the AI service right now. Please try again in a moment, or visit our [Contact Us](' . url('/contact') . ') page.',
                    'error'          => $response['error'] ?? 'Gemini API error',
                ];
            }

            $data = $response['data'];
            $currentInteractionId = $data['id'] ?? $currentInteractionId;
            $steps = is_array($data['steps'] ?? null) ? $data['steps'] : [];

            $functionCalls = [];
            foreach ($steps as $step) {
                if (($step['type'] ?? null) === 'function_call') {
                    $functionCalls[] = $step;
                }
            }

            if (!empty($functionCalls) && $round < $maxToolRounds) {
                $functionResults = [];
                foreach ($functionCalls as $call) {
                    $toolName = (string) ($call['name'] ?? '');
                    $callId = (string) ($call['id'] ?? '');
                    $args = is_array($call['arguments'] ?? null) ? $call['arguments'] : [];

                    $toolsUsed[] = $toolName;
                    $toolOutput = $this->executeTool($toolName, $args);

                    $functionResults[] = [
                        'type'    => 'function_result',
                        'name'    => $toolName,
                        'call_id' => $callId,
                        'result'  => [
                            'content' => [
                                [
                                    'type' => 'text',
                                    'text' => json_encode($toolOutput, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                                ],
                            ],
                        ],
                    ];
                }

                $input = $functionResults;
                continue;
            }

            $replyText = $this->extractOutputText($steps);
            if ($replyText === '') {
                $replyText = 'I checked our records but could not formulate a complete answer. Please browse our [Documents & Downloads](' . url('/documentsanddownloads') . ') or [Contact Us](' . url('/contact') . ').';
            }

            return [
                'ok'             => true,
                'configured'     => true,
                'interaction_id' => $currentInteractionId,
                'tools_used'     => array_values(array_unique($toolsUsed)),
                'reply'          => $replyText,
            ];
        }

        return [
            'ok'             => false,
            'configured'     => true,
            'interaction_id' => $currentInteractionId,
            'tools_used'     => array_values(array_unique($toolsUsed)),
            'reply'          => 'That query required too many lookups. Please try asking a more specific question.',
        ];
    }

    protected function callInteractionsApi(array $payload): array
    {
        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/%s/interactions',
            $this->apiVersion
        );

        $options = ['connect_timeout' => 10];
        if (defined('CURLOPT_IPRESOLVE') && defined('CURL_IPRESOLVE_V4')) {
            $options['curl'] = [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4];
        }

        $maxAttempts = 2;
        $lastError = 'Gemini API error';
        $lastStatus = 0;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $res = Http::timeout(max(30, $this->timeout))
                    ->withOptions($options)
                    ->withHeaders([
                        'x-goog-api-key' => $this->apiKey,
                        'Content-Type'   => 'application/json',
                    ])
                    ->post($endpoint, $payload);
                $lastStatus = $res->status();

                if ($res->successful()) {
                    return [
                        'ok'     => true,
                        'status' => $lastStatus,
                        'data'   => $res->json() ?: [],
                    ];
                }

                $body = $res->json();
                $lastError = $body['error']['message'] ?? ('HTTP ' . $lastStatus);
                Log::warning('Gemini Interactions API error', [
                    'attempt' => $attempt,
                    'status'  => $lastStatus,
                    'message' => $lastError,
                ]);

                if (in_array($lastStatus, [500, 502, 503, 504], true) && $attempt < $maxAttempts) {
                    usleep(600000);
                    continue;
                }

                return [
                    'ok'     => false,
                    'status' => $lastStatus,
                    'error'  => $lastError,
                ];
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
                Log::error('Gemini Interactions API exception', [
                    'attempt' => $attempt,
                    'message' => $lastError,
                ]);
                if ($attempt < $maxAttempts) {
                    usleep(400000);
                    continue;
                }
            }
        }

        return [
            'ok'     => false,
            'status' => $lastStatus,
            'error'  => $lastError,
        ];
    }

    protected function extractOutputText(array $steps): string
    {
        $chunks = [];
        for ($i = count($steps) - 1; $i >= 0; $i--) {
            $step = $steps[$i];
            if (($step['type'] ?? null) !== 'model_output') {
                if (!empty($chunks)) {
                    break;
                }
                continue;
            }
            $content = is_array($step['content'] ?? null) ? $step['content'] : [];
            $stepTexts = [];
            foreach ($content as $part) {
                if (($part['type'] ?? null) === 'text' && isset($part['text'])) {
                    $stepTexts[] = (string) $part['text'];
                }
            }
            if (!empty($stepTexts)) {
                array_unshift($chunks, implode('', $stepTexts));
            }
        }

        return trim(implode("\n\n", $chunks));
    }

    protected function systemInstruction(): string
    {
        $baseUrl = rtrim(url('/'), '/');
        $today = now()->setTimezone('Asia/Kolkata')->format('d M Y');

        return <<<PROMPT
You are the official UID Registration AI Assistant for India Taekwondo ({$baseUrl}), the recognized national governing body for Olympic Taekwondo (Kyorugi, Poomsae, and Para Taekwondo) in India and Member National Association (MNA) of World Taekwondo, WT Asia, and the Indian Olympic Association (IOA).

Today's date (IST): {$today}.

Strict Scope (UID Registration Only):
1. Always refer to the organization strictly as "India Taekwondo" (two words). Never use any alternative or outdated organization name.
2. You are ONLY allowed to answer questions related to India Taekwondo UID Registration (how to register, portal link, eligibility/who needs a UID, required documents such as Birth Certificate & Aadhaar for age verification, National Athlete ID Cards / I-Card & UID status, and UID registration help/contact).
3. Always call the `get_site_info` tool before answering UID Registration or contact questions. Never fabricate fees, deadlines, emails, phone numbers, or URLs.
4. If the user asks about ANY other topic (such as elections, championships, results, rules, associations, certificates, or unrelated topics), politely decline and explain that this assistant currently handles **India Taekwondo UID Registration** queries only, and suggest browsing {$baseUrl} or emailing indiataekwondo2020@gmail.com for other inquiries.
5. Keep answers clear, concise, friendly, and well-structured using short paragraphs or bullet points, and include clickable markdown links like [UID Registration Portal](https://portal.indiataekwondo.com/register).
PROMPT;

        /* FUTURE USE: Full India Taekwondo Assistant prompt (uncomment along with tools below when enabling all topics)
        return <<<PROMPT
You are the official AI Assistant for India Taekwondo ({$baseUrl}), the recognized national governing body for Olympic Taekwondo (Kyorugi, Poomsae, and Para Taekwondo) in India and Member National Association (MNA) of World Taekwondo, WT Asia, and the Indian Olympic Association (IOA).

Today's date (IST): {$today}.

Strict Guidelines:
1. Always refer to the organization strictly as "India Taekwondo" (two words). Never use any alternative or outdated organization name.
2. Always call the provided database tools to look up factual data (elections, events, rules, documents, results, associations, leadership, news, or official portal info) before answering. Never fabricate dates, emails, phone numbers, results, or URLs.
3. Keep answers clear, concise, friendly, and well-structured using short paragraphs or bullet points.
4. Whenever a relevant page or downloadable PDF exists in tool results, include a clickable markdown link like [View Document](URL) or [Election 2027 - 2031](URL).
5. If information is not available in the database or official site records, clearly say so and direct the visitor to contact India Taekwondo at indiataekwondo2020@gmail.com or visit {$baseUrl}/contact.
6. Stay focused on India Taekwondo, Taekwondo rules/events/governance/elections/registration/anti-doping/certificates, and politely decline unrelated requests.
PROMPT;
        */
    }

    public function toolDeclarations(): array
    {
        return [
            /* FUTURE USE: Uncomment these tools when enabling full-site AI Assistant
            [
                'type'        => 'function',
                'name'        => 'get_election_documents',
                'description' => 'Retrieve official Election 2027 - 2031 notices, SOM Roster circulars, nomination/application forms, electoral college lists, schedules, and downloadable PDFs from the live India Taekwondo database.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'category' => [
                            'type'        => 'string',
                            'description' => 'Optional category filter such as Election Notice, Nomination Form, Election Schedule, Electoral College, Returning Officer, Results & Orders.',
                        ],
                        'query' => [
                            'type'        => 'string',
                            'description' => 'Optional search keyword (e.g., SOM, Roster, form, circular).',
                        ],
                    ],
                ],
            ],
            [
                'type'        => 'function',
                'name'        => 'search_events',
                'description' => 'Search National Championships, Zonal events, and International Taekwondo events with dates, locations, descriptions, and links.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'event_type' => [
                            'type'        => 'string',
                            'description' => 'Optional type filter: national, international, or all.',
                        ],
                        'query' => [
                            'type'        => 'string',
                            'description' => 'Optional keyword (title, city, year, category).',
                        ],
                    ],
                ],
            ],
            [
                'type'        => 'function',
                'name'        => 'search_rules_and_documents',
                'description' => 'Search India Taekwondo competition rules & regulations, official documents, circulars, and audit/accounting PDFs.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'query' => [
                            'type'        => 'string',
                            'description' => 'Optional search keyword (e.g., Kyorugi, Poomsae, Para, Constitution, Audit, calendar).',
                        ],
                    ],
                ],
            ],
            [
                'type'        => 'function',
                'name'        => 'search_associations',
                'description' => 'Search affiliated State / UT Full Member associations, District Member associations, and Associate Members with President/Secretary details and contact emails.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'query' => [
                            'type'        => 'string',
                            'description' => 'Optional state, city, or association name (e.g., Maharashtra, Delhi, Karnataka).',
                        ],
                    ],
                ],
            ],
            [
                'type'        => 'function',
                'name'        => 'get_governance_and_leadership',
                'description' => 'Get India Taekwondo governance office bearers, management team members, and committees/commissions.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'section' => [
                            'type'        => 'string',
                            'description' => 'Optional section: governance, management, committees, or all.',
                        ],
                    ],
                ],
            ],
            [
                'type'        => 'function',
                'name'        => 'search_results',
                'description' => 'Search official championship competition results and downloadable result PDFs.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'query' => [
                            'type'        => 'string',
                            'description' => 'Optional event name, venue, group, or keyword.',
                        ],
                        'year' => [
                            'type'        => 'string',
                            'description' => 'Optional year (e.g., 2025, 2026).',
                        ],
                    ],
                ],
            ],
            [
                'type'        => 'function',
                'name'        => 'get_latest_news',
                'description' => 'Retrieve latest India Taekwondo national and international news announcements.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'type' => [
                            'type'        => 'string',
                            'description' => 'Optional news type: national, international, or all.',
                        ],
                        'query' => [
                            'type'        => 'string',
                            'description' => 'Optional search keyword.',
                        ],
                    ],
                ],
            ],
            */
            [
                'type'        => 'function',
                'name'        => 'get_site_info',
                'description' => 'Get official India Taekwondo UID Registration portal details, eligibility, required documents, Athlete ID Card / UID verification info, and official support contact details.',
                'parameters'  => [
                    'type'       => 'object',
                    'properties' => [
                        'topic' => [
                            'type'        => 'string',
                            'description' => 'Topic: uid_registration, contact, or all.',
                        ],
                    ],
                    'required' => ['topic'],
                ],
            ],
        ];
    }

    /**
     * Public so automated verification tests can also exercise tools directly.
     */
    public function executeTool(string $name, array $args = []): array
    {
        try {
            switch ($name) {
                /* FUTURE USE: Uncomment when enabling full-site AI Assistant
                case 'get_election_documents':
                    return $this->toolElectionDocuments($args);
                case 'search_events':
                    return $this->toolSearchEvents($args);
                case 'search_rules_and_documents':
                    return $this->toolSearchRulesAndDocuments($args);
                case 'search_associations':
                    return $this->toolSearchAssociations($args);
                case 'get_governance_and_leadership':
                    return $this->toolGovernance($args);
                case 'search_results':
                    return $this->toolSearchResults($args);
                case 'get_latest_news':
                    return $this->toolLatestNews($args);
                */
                case 'get_site_info':
                    return $this->toolSiteInfo($args);
                default:
                    return ['error' => 'Only UID Registration assistance is currently enabled.'];
            }
        } catch (\Throwable $e) {
            Log::warning('AI Agent tool execution failed', [
                'tool'  => $name,
                'error' => $e->getMessage(),
            ]);
            return ['error' => 'Unable to query that section right now.'];
        }
    }

    protected function toolElectionDocuments(array $args): array
    {
        if (!Election::ensureTableExists()) {
            return ['page_url' => url('/election-2027-2031'), 'documents' => []];
        }

        $q = Election::where('is_active', true)
            ->orderBy('display_order', 'asc')
            ->orderByDesc('published_date')
            ->orderByDesc('published_time')
            ->orderByDesc('id');

        if (!empty($args['category'])) {
            $cat = trim((string) $args['category']);
            $q->where('category', 'like', '%' . $cat . '%');
        }
        if (!empty($args['query'])) {
            $kw = trim((string) $args['query']);
            $q->where(function ($sub) use ($kw) {
                $sub->where('title', 'like', '%' . $kw . '%')
                    ->orWhere('description', 'like', '%' . $kw . '%')
                    ->orWhere('category', 'like', '%' . $kw . '%');
            });
        }

        $items = $q->limit(15)->get()->map(function (Election $e) {
            return [
                'title'          => $e->title,
                'category'       => $e->category,
                'term'           => $e->term,
                'published_at'   => $e->formatted_published_at,
                'summary'        => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $e->description))), 450),
                'document_url'   => $e->document_file ? url($e->document_file) : null,
            ];
        })->all();

        return [
            'page_url'       => url('/election-2027-2031'),
            'election_email' => 'itelection2027@gmail.com',
            'count'          => count($items),
            'documents'      => $items,
        ];
    }

    protected function toolSearchEvents(array $args): array
    {
        if (!Schema::hasTable('events')) {
            return ['events' => []];
        }

        $q = Events::query()->orderByDesc('date')->orderByDesc('id');

        $type = strtolower(trim((string) ($args['event_type'] ?? 'all')));
        if ($type === 'national' || $type === 'international') {
            $targetType = $type === 'national' ? 'national_event' : 'international_event';
            $typeId = Schema::hasTable('event_type')
                ? DB::table('event_type')->where('event_type', $targetType)->value('id')
                : null;
            if ($typeId) {
                $q->where('eventType_id', $typeId);
            }
        }

        if (!empty($args['query'])) {
            $kw = trim((string) $args['query']);
            $q->where(function ($sub) use ($kw) {
                $sub->where('title', 'like', '%' . $kw . '%')
                    ->orWhere('location', 'like', '%' . $kw . '%')
                    ->orWhere('intro', 'like', '%' . $kw . '%')
                    ->orWhere('date', 'like', '%' . $kw . '%');
            });
        }

        $events = $q->limit(10)->get()->map(function ($ev) {
            return [
                'title'    => $ev->title,
                'date'     => $ev->date,
                'location' => $ev->location,
                'summary'  => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $ev->intro))), 240),
                'url'      => !empty($ev->link) ? $ev->link : url('/event/' . $ev->id . '/' . rawurlencode((string) $ev->title)),
            ];
        })->all();

        return [
            'national_events_url'      => url('/events/national_event'),
            'international_events_url' => url('/events/international_event'),
            'calendar_url'             => url('/events/calendar'),
            'count'                    => count($events),
            'events'                   => $events,
        ];
    }

    protected function toolSearchRulesAndDocuments(array $args): array
    {
        $kw = trim((string) ($args['query'] ?? ''));

        $rules = [];
        if (Schema::hasTable('rules_and_regulations')) {
            $rq = RulesAndRegulations::query()->orderBy('name');
            if ($kw !== '') {
                $rq->where(function ($sub) use ($kw) {
                    $sub->where('name', 'like', '%' . $kw . '%')
                        ->orWhere('description', 'like', '%' . $kw . '%');
                });
            }
            $rules = $rq->limit(10)->get()->map(function ($r) {
                return [
                    'name'        => $r->name,
                    'description' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $r->description))), 220),
                    'page_url'    => url('/rulesandregulations/' . rawurlencode((string) $r->name)),
                    'pdf_url'     => !empty($r->pdf) ? url($r->pdf) : null,
                ];
            })->all();
        }

        $docs = [];
        if (Schema::hasTable('documents')) {
            $dq = Documents::query()->orderByDesc('id');
            if ($kw !== '') {
                $dq->where(function ($sub) use ($kw) {
                    $sub->where('name', 'like', '%' . $kw . '%')
                        ->orWhere('type', 'like', '%' . $kw . '%');
                });
            }
            $docs = $dq->limit(12)->get()->map(function ($d) {
                return [
                    'name'     => $d->name,
                    'type'     => $d->type,
                    'file_url' => !empty($d->file) ? url($d->file) : null,
                ];
            })->all();
        }

        return [
            'rules_page_url'     => url('/rulesandregulations'),
            'documents_page_url' => url('/documentsanddownloads'),
            'rules'              => $rules,
            'documents'          => $docs,
        ];
    }

    protected function toolSearchAssociations(array $args): array
    {
        if (!Schema::hasTable('associations')) {
            return ['associations' => []];
        }

        $q = Association::query()->orderBy('name');
        if (!empty($args['query'])) {
            $kw = trim((string) $args['query']);
            $q->where(function ($sub) use ($kw) {
                $sub->where('name', 'like', '%' . $kw . '%')
                    ->orWhere('type', 'like', '%' . $kw . '%')
                    ->orWhere('presidentName', 'like', '%' . $kw . '%')
                    ->orWhere('secretaryName', 'like', '%' . $kw . '%');
            });
        }

        $items = $q->limit(15)->get()->map(function ($a) {
            return [
                'name'            => $a->name,
                'type'            => $a->type,
                'president_name'  => $a->presidentName,
                'president_email' => $a->presidentEmail,
                'secretary_name'  => $a->secretaryName,
                'secretary_email' => $a->secretaryEmail,
            ];
        })->all();

        return [
            'full_members_url'      => url('/members/full_member'),
            'district_members_url'  => url('/members/district_member'),
            'associate_members_url' => url('/members/associate_member'),
            'count'                 => count($items),
            'associations'          => $items,
        ];
    }

    protected function toolGovernance(array $args): array
    {
        $section = strtolower(trim((string) ($args['section'] ?? 'all')));
        $result = [
            'governance_url'  => url('/governance'),
            'management_url'  => url('/management'),
            'committees_url'  => url('/committee_commission'),
            'secretariat_url' => url('/secretariat'),
        ];

        if (($section === 'all' || $section === 'governance') && Schema::hasTable('governances')) {
            $result['governance'] = Governance::orderBy('position', 'asc')
                ->limit(15)
                ->get(['name', 'designation'])
                ->toArray();
        }
        if (($section === 'all' || $section === 'management') && Schema::hasTable('management')) {
            $result['management'] = Management::orderBy('position', 'asc')
                ->limit(15)
                ->get(['name', 'designation'])
                ->toArray();
        }
        if (($section === 'all' || $section === 'committees') && Schema::hasTable('committees')) {
            $result['committees'] = Committee::orderBy('name', 'asc')
                ->limit(20)
                ->pluck('name')
                ->all();
        }

        return $result;
    }

    protected function toolSearchResults(array $args): array
    {
        if (!Schema::hasTable('results')) {
            return ['results' => []];
        }

        $q = Results::query()->orderByDesc('year')->orderByDesc('id');
        if (!empty($args['year'])) {
            $q->where('year', 'like', '%' . trim((string) $args['year']) . '%');
        }
        if (!empty($args['query'])) {
            $kw = trim((string) $args['query']);
            $q->where(function ($sub) use ($kw) {
                $sub->where('event_name', 'like', '%' . $kw . '%')
                    ->orWhere('venue', 'like', '%' . $kw . '%')
                    ->orWhere('group', 'like', '%' . $kw . '%')
                    ->orWhere('round', 'like', '%' . $kw . '%');
            });
        }

        $items = $q->limit(12)->get()->map(function ($r) {
            return [
                'event_name' => $r->event_name,
                'year'       => $r->year,
                'date'       => $r->date,
                'venue'      => $r->venue,
                'group'      => $r->group,
                'round'      => $r->round,
                'pdf_url'    => !empty($r->result_pdf) ? url($r->result_pdf) : null,
            ];
        })->all();

        return [
            'results_page_url' => url('/results'),
            'count'            => count($items),
            'results'          => $items,
        ];
    }

    protected function toolLatestNews(array $args): array
    {
        if (!Schema::hasTable('news')) {
            return ['news' => []];
        }

        $q = News::query()->orderByDesc('id');
        $type = strtolower(trim((string) ($args['type'] ?? 'all')));
        if ($type === 'national' || $type === 'international') {
            $q->where('type', 'like', '%' . $type . '%');
        }
        if (!empty($args['query'])) {
            $kw = trim((string) $args['query']);
            $q->where(function ($sub) use ($kw) {
                $sub->where('title', 'like', '%' . $kw . '%')
                    ->orWhere('description', 'like', '%' . $kw . '%');
            });
        }

        $items = $q->limit(10)->get()->map(function ($n) {
            return [
                'title'   => $n->title,
                'date'    => $n->Date,
                'type'    => $n->type,
                'summary' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $n->description))), 220),
                'url'     => !empty($n->link) ? $n->link : url('/national_news/' . $n->id . '/' . rawurlencode((string) $n->title)),
            ];
        })->all();

        return [
            'national_news_url'      => url('/national_news'),
            'international_news_url' => url('/international_news'),
            'count'                  => count($items),
            'news'                   => $items,
        ];
    }

    protected function toolSiteInfo(array $args): array
    {
        $topic = strtolower(trim((string) ($args['topic'] ?? 'all')));

        /* FUTURE USE: Uncomment when enabling Anti-Doping topic
        $antiDopingNote = null;
        if (($topic === 'anti_doping' || $topic === 'all') && Schema::hasTable('anti_dopings')) {
            $ad = AntiDoping::latest('id')->first();
            if ($ad && !empty($ad->description)) {
                $antiDopingNote = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $ad->description))), 350);
            }
        }
        */

        $all = [
            'uid_registration' => [
                'portal_url'        => 'https://portal.indiataekwondo.com/register',
                'athletes_page_url' => url('/athletes'),
                'id_cards_url'      => url('/athletes') . '#id-cards',
                'who_must_register' => 'Every athlete, coach, and referee participating in District, State, National, and World Taekwondo sanctioned championships under India Taekwondo.',
                'purpose'           => 'Maintains verified identity, multi-stage age compliance, competition history, and official digital/physical National Athlete ID Cards (I-Card / UID Number & Validity Date).',
                'required_docs'     => [
                    'Government-issued Birth Certificate (for date-of-birth & age verification)',
                    'Aadhaar Card / Government photo ID proof',
                    'Recent passport-size photograph and accurate personal/association details on the portal',
                ],
                'steps'             => [
                    'Open the official India Taekwondo UID Registration Portal: https://portal.indiataekwondo.com/register',
                    'Select your registration category (Athlete, Coach, or Referee) and fill in your particulars matching your Government ID.',
                    'Upload the required identity & age verification documents and submit your registration.',
                    'Track your live UID status and National Athlete I-Card through the UID Portal.',
                ],
            ],
            /* FUTURE USE: Uncomment when enabling other site topics
            'certificate_authenticity' => [
                'page_url'           => url('/certificate-authenticity'),
                'issued_register'    => url('/results-certificates/issued'),
                'verification_email' => 'indiataekwondo2020@gmail.com',
                'instructions'       => 'Certificates are issued under the authority of India Taekwondo. For verification of certificate authenticity or official confirmation, visit the Certificate Authenticity page or email indiataekwondo2020@gmail.com with the certificate details.',
            ],
            'anti_doping' => [
                'notices_url'          => url('/antidoping'),
                'age_verification_url' => url('/anti-doping/age-verification'),
                'compliance'           => 'India Taekwondo strictly follows World Anti-Doping Agency (WADA) and National Anti-Doping Agency (NADA) anti-doping regulations and age-fraud prevention guidelines.',
                'latest_notice'        => $antiDopingNote,
            ],
            'transparency' => [
                'disclosure_url'  => url('/transparency'),
                'constitution'    => url('/about/constitution'),
                'recognition'     => url('/about/recognition'),
                'finance'         => url('/finance'),
                'athletes'        => url('/athletes'),
                'selection'       => url('/selection'),
                'coaching_camps'  => url('/coaching-camps'),
                'policies'        => url('/policies'),
                'elections_2027'  => url('/election-2027-2031'),
            ],
            */
            'contact' => [
                'contact_page_url' => url('/contact'),
                'address'          => '403, Timmy Arcade, Makwana Rd, Near Marol Naka Metro Station, Andheri (East), Mumbai - 400059',
                'phone'            => '022 40056125',
                'email'            => 'indiataekwondo2020@gmail.com',
                // 'election_email' => 'itelection2027@gmail.com', // FUTURE USE
            ],
        ];

        if ($topic !== 'all' && isset($all[$topic])) {
            return [$topic => $all[$topic]];
        }

        return $all;
    }
}
