@extends('layouts.main.main')

@php
    $metaMap = [
        'constitution' => [
            'num' => '01',
            'title' => 'Constitution, Registration & MoA',
            'section' => 'About Us',
            'subtitle' => 'Statutory registration, constitution, and Memorandum & Articles of Association of India Taekwondo.',
            'reqs' => ['Req #1', 'Req #8', 'Req #9'],
        ],
        'recognition' => [
            'num' => '01',
            'title' => 'International & Asian Recognition',
            'section' => 'About Us',
            'subtitle' => 'Official recognition letters and affiliation credentials with World Taekwondo (WT) and Asian Taekwondo Union (ATU).',
            'reqs' => ['Req #3'],
        ],
        'elections' => [
            'num' => '02',
            'title' => 'Office Bearers, Elections & Electoral College',
            'section' => 'Governance',
            'subtitle' => 'Date of last election, electoral college record, and statutory office bearer contact & tenure disclosures.',
            'reqs' => ['Req #2', 'Req #4'],
        ],
        'affiliations' => [
            'num' => '03',
            'title' => 'Affiliation Criteria, Voting Rights & Units',
            'section' => 'Affiliations',
            'subtitle' => 'Affiliation norms for State/UT/Club units, voting rights, registration numbers, and unit office bearers.',
            'reqs' => ['Req #10', 'Req #11', 'Req #12'],
        ],
        'finance' => [
            'num' => '04',
            'title' => 'Finance, Audited Accounts & ACTC',
            'section' => 'Finance',
            'subtitle' => 'Annual audited accounts, CAG-panel statutory auditor details, ACTC, funding sources, and self-generated revenue.',
            'reqs' => ['Req #5', 'Req #6', 'Req #7', 'Req #21', 'Req #22'],
        ],
        'athletes' => [
            'num' => '05',
            'title' => 'National Athlete Database & ID Cards',
            'section' => 'Athletes',
            'subtitle' => 'Registry of National Athlete ID Cards (Name, I-Card No., Validity Date) and official UID Registration Portal.',
            'reqs' => ['Req #16'],
        ],
        'selection' => [
            'num' => '06',
            'title' => 'Selection Criteria, Probables & Committee',
            'section' => 'Selection',
            'subtitle' => 'Advance selection criteria notifications, core probables, performance benchmarks, and the National Selection Committee.',
            'reqs' => ['Req #15(i)', 'Req #15(iii)', 'Req #15(vi)', 'Req #19'],
        ],
        'events_calendar' => [
            'num' => '07',
            'title' => 'National & Zonal Championships Calendar',
            'section' => 'Events',
            'subtitle' => 'National Championships conducted in the current calendar year and upcoming National & Zonal Championship calendar with venues.',
            'reqs' => ['Req #13', 'Req #14'],
        ],
        'international' => [
            'num' => '08',
            'title' => 'International Events, Team Selections & Expenditure',
            'section' => 'International',
            'subtitle' => 'Selected athletes, support personnel, officials, and 15-day post-event travel, lodging, and daily allowance disclosures.',
            'reqs' => ['Req #15(iv)', 'Req #15(v)'],
        ],
        'coaching_camps' => [
            'num' => '09',
            'title' => 'Coaching & National Training Camps',
            'section' => 'Coaching & Camps',
            'subtitle' => 'Details of national coaching camps organized, including venues, training dates, and lists of participants.',
            'reqs' => ['Req #15(ii)'],
        ],
        'certificates' => [
            'num' => '10',
            'title' => 'Results & Issued Certificates Register',
            'section' => 'Results & Certificates',
            'subtitle' => 'Official competition results, participant certificates issued (athlete name, event date, position), and online verification.',
            'reqs' => ['Req #17'],
        ],
        'anti_doping' => [
            'num' => '11',
            'title' => 'Anti-Doping (WADA/NADA) & Age Verification',
            'section' => 'Anti-Doping',
            'subtitle' => 'Dope-free sports initiatives, WADA/NADA Code compliance, annual positive-case reporting, and age fraud prevention.',
            'reqs' => ['Req #18', 'Req #20'],
        ],
        'policies' => [
            'num' => '12',
            'title' => 'Official Website Policies',
            'section' => 'Policies',
            'subtitle' => 'Terms & Conditions, Privacy Policy, Refund Policy, and Transparency Disclosure Policy of India Taekwondo.',
            'reqs' => ['Req #23'],
        ],
    ];
    $meta = $metaMap[$slug] ?? $metaMap['constitution'];
@endphp

@section('title')
{{ $meta['title'] }}
@endsection

@section('content')
<div class="tkd-nsf-page">
    <div class="tkd-nsf-header">
        <div class="container">
            <nav class="tkd-nsf-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
                <span>/</span>
                <span>{{ $meta['section'] }}</span>
                <span>/</span>
                <strong>{{ $meta['title'] }}</strong>
            </nav>
            <div class="tkd-nsf-head-flex">
                <div>
                    <div class="tkd-nsf-badges">
                        <span class="tkd-nsf-num">Section {{ $meta['num'] }}</span>
                        @foreach($meta['reqs'] as $reqTag)
                            <span class="tkd-nsf-req">{{ $reqTag }}</span>
                        @endforeach
                    </div>
                    <h1>{{ $meta['title'] }}</h1>
                    <p>{{ $meta['subtitle'] }}</p>
                </div>
                <a href="{{ url('transparency') }}" class="tkd-btn tkd-btn-glass">
                    <i class="fas fa-clipboard-list"></i> 23-Point Disclosure Matrix
                </a>
            </div>
        </div>
    </div>

    <div class="container tkd-nsf-body">
        <div class="row">
            {{-- Main Compliance Content --}}
            <div class="col-lg-9 mb-4 mb-lg-0">

                @if($slug === 'constitution')
                    <div class="tkd-nsf-card">
                        <h2>1. Organization Identity &amp; Statutory Registration</h2>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <tbody>
                                    <tr>
                                        <th style="width: 34%;">Name of the Organization / NSF</th>
                                        <td><strong>India Taekwondo</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Classification</th>
                                        <td>National Sports Federation (Member National Association of World Taekwondo)</td>
                                    </tr>
                                    <tr>
                                        <th>Registered Office Address</th>
                                        <td>{{ $profile->address ?? '403, Timmy Arcade, Makhwana Road, Near Marol Naka Metro Station, Andheri (East), Mumbai – 400059.' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Official Contact</th>
                                        <td>{{ $profile->email ?? 'indiataekwondo2020@gmail.com' }} @if(!empty($profile->number)) · {{ $profile->number }} @endif</td>
                                    </tr>
                                    <tr>
                                        <th>Valid Registration Certificate (Req #8)</th>
                                        <td>Available under <a href="{{ url('documentsanddownloads') }}">Documents &amp; Downloads</a> (statutory filings updated periodically).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tkd-nsf-card">
                        <h2>2. Constitution &amp; Memorandum / Articles of Association (Req #9)</h2>
                        <p>India Taekwondo operates under its registered Constitution and Memorandum &amp; Articles of Association, aligned with the World Taekwondo Statutes, Indian Olympic Association guidelines, and the National Sports Development Code.</p>
                        @if(count($generalDocs) > 0)
                            <div class="tkd-doc-list">
                                @foreach($generalDocs as $doc)
                                    <a href="{{ $doc->file }}" target="_blank" rel="noopener noreferrer" class="tkd-doc-item">
                                        <i class="far fa-file-pdf"></i>
                                        <span>{{ $doc->name }}</span>
                                        <small>Download <i class="fas fa-download"></i></small>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="tkd-info-note">
                                Official PDF copies of the Constitution, Registration Certificate, and Memorandum &amp; Articles of Association are published via the <a href="{{ url('documentsanddownloads') }}">Documents &amp; Downloads</a> repository.
                            </div>
                        @endif
                    </div>

                @elseif($slug === 'recognition')
                    <div class="tkd-nsf-card">
                        <h2>International &amp; Asian Body Recognition (Req #3)</h2>
                        <p>India Taekwondo is the recognized Member National Association (MNA) representing India for the Olympic and Paralympic sport of Taekwondo.</p>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <thead>
                                    <tr>
                                        <th>Governing Body</th>
                                        <th>Level</th>
                                        <th>Status &amp; Documentation</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>World Taekwondo (WT)</strong></td>
                                        <td>International Federation</td>
                                        <td>Recognized Member National Association (MNA) for India · <a href="{{ url('documentsanddownloads') }}">View Recognition Documents</a></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Asian Taekwondo Union (ATU)</strong></td>
                                        <td>Continental / Asian Body</td>
                                        <td>Affiliated National Member for Asia · <a href="{{ url('documentsanddownloads') }}">View Recognition Documents</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($slug === 'elections')
                    <div class="tkd-nsf-card">
                        <h2>Date of Last Election &amp; Electoral College (Req #2)</h2>
                        <p>Elections of India Taekwondo office bearers and Executive Board are conducted transparently in accordance with the Constitution and National Sports Development Code guidelines.</p>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <tbody>
                                    <tr>
                                        <th style="width: 34%;">Date of Last Election Held</th>
                                        <td>Published in official Election Notification &amp; Returning Officer Report (<a href="{{ url('documentsanddownloads') }}">Documents &amp; Downloads</a>).</td>
                                    </tr>
                                    <tr>
                                        <th>Electoral College Details</th>
                                        <td>Comprises authorized representatives of affiliated State &amp; Union Territory Member Associations.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tkd-nsf-card">
                        <h2>Office Bearers — Contact &amp; Tenure Details (Req #4)</h2>
                        <p>Mandatory contact and tenure disclosure for President, Secretary, and Treasurer. View the complete governance directory on the <a href="{{ url('governance') }}">Governance &amp; Organizational Structure</a> page.</p>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <thead>
                                    <tr>
                                        <th>Particulars</th>
                                        <th>President</th>
                                        <th>Secretary</th>
                                        <th>Treasurer</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>Name</th>
                                        <td>As per <a href="{{ url('governance') }}">Governance Directory</a></td>
                                        <td>As per <a href="{{ url('governance') }}">Governance Directory</a></td>
                                        <td>As per <a href="{{ url('governance') }}">Governance Directory</a></td>
                                    </tr>
                                    <tr>
                                        <th>Office Address</th>
                                        <td colspan="3">{{ $profile->address ?? '403, Timmy Arcade, Makhwana Road, Near Marol Naka Metro Station, Andheri (East), Mumbai – 400059.' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tel No.</th>
                                        <td colspan="3">{{ $profile->number ?? '9136965497' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Mail ID</th>
                                        <td colspan="3">{{ $profile->email ?? 'indiataekwondo2020@gmail.com' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tenure Till</th>
                                        <td colspan="3">As notified in the Returning Officer Election Result (<a href="{{ url('documentsanddownloads') }}">View Filing</a>)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($slug === 'affiliations')
                    <div class="tkd-nsf-card">
                        <h2>Affiliation Criteria &amp; Voting Rights (Req #10)</h2>
                        <p>State, Union Territory, District, and Club units are affiliated in accordance with the Constitution of India Taekwondo, ensuring democratic governance, active championship participation, and transparent voting rights.</p>
                        <ul class="tkd-bullet-list">
                            <li><strong>Full Members (State / UT Associations):</strong> Eligible for full voting rights in the General Body and Electoral College upon compliance with annual renewal, audited filings, and state championship conduct.</li>
                            <li><strong>Associate &amp; District Members:</strong> Recognized regional units participating in national calendars and grassroots development programs.</li>
                            <li><strong>Clubs &amp; Academies:</strong> Affiliated through their respective District and State/UT Associations.</li>
                        </ul>
                        <div class="mt-3 d-flex flex-wrap" style="gap: 10px;">
                            <a href="{{ url('members/full_member') }}" class="tkd-link-btn">State / UT Full Members</a>
                            <a href="{{ url('members/district_member') }}" class="tkd-link-btn muted">District Members</a>
                            <a href="{{ url('members/associate_member') }}" class="tkd-link-btn muted">Associate Members</a>
                        </div>
                    </div>

                    <div class="tkd-nsf-card">
                        <h2>Affiliated Units &amp; Office Bearers (Req #11 &amp; #12)</h2>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Affiliated Unit Name</th>
                                        <th>President</th>
                                        <th>Secretary</th>
                                        <th>Contact</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($associations as $idx => $assoc)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td><strong>{{ $assoc->name }}</strong></td>
                                            <td>{{ $assoc->presidentName ?: '—' }}</td>
                                            <td>{{ $assoc->secretaryName ?: '—' }}</td>
                                            <td>{{ $assoc->email ?: ($assoc->number ?: '—') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">Browse complete affiliated unit directories under <a href="{{ url('members/full_member') }}">Full Members</a>, <a href="{{ url('members/district_member') }}">District Members</a>, and <a href="{{ url('members/associate_member') }}">Associate Members</a>.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($slug === 'finance')
                    <div class="tkd-nsf-card" id="audited-accounts">
                        <h2>Annual Audited Accounts &amp; Annual Reports (Req #6)</h2>
                        <p>Annual Audited Accounts for the preceding 3 financial years along with Balance Sheet (audited by a Chartered Accountant empanelled with CAG) and Annual Reports (uploaded by 1st October each year).</p>
                        @if(count($auditDocs) > 0)
                            <div class="tkd-doc-list">
                                @foreach($auditDocs as $doc)
                                    <a href="{{ $doc->file }}" target="_blank" rel="noopener noreferrer" class="tkd-doc-item">
                                        <i class="far fa-file-pdf"></i>
                                        <span>{{ $doc->name }}</span>
                                        <small>Download PDF <i class="fas fa-download"></i></small>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="tkd-info-note">
                                Audited Balance Sheets and Annual Reports are hosted under the <strong>Audit &amp; Accounting</strong> section of <a href="{{ url('documentsanddownloads') }}">Documents &amp; Downloads</a>.
                            </div>
                        @endif
                    </div>

                    <div class="tkd-nsf-card" id="actc">
                        <h2>ACTC Details for the Year (Req #5)</h2>
                        <p>Annual Calendar for Training and Competition (ACTC) submissions covering national camps, international exposure tours, sports science support, and competition planning.</p>
                        <div class="tkd-info-note">Current-year ACTC documentation and approved schedules are published under <a href="{{ url('documentsanddownloads') }}">Documents &amp; Downloads</a>.</div>
                    </div>

                    <div class="tkd-nsf-card" id="auditor">
                        <h2>Statutory Auditor Firm Details (Req #7)</h2>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <tbody>
                                    <tr>
                                        <th style="width: 34%;">Auditing Firm</th>
                                        <td>Independent Chartered Accountant Firm (CAG Panel) — details reflected on the published Audited Financial Statements.</td>
                                    </tr>
                                    <tr>
                                        <th>Contact &amp; Verification</th>
                                        <td>India Taekwondo Secretariat · {{ $profile->email ?? 'indiataekwondo2020@gmail.com' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tkd-nsf-card" id="funding">
                        <h2>External Funding, Sponsors &amp; Self-Generated Revenue (Req #21 &amp; #22)</h2>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <thead>
                                    <tr>
                                        <th>Disclosure Item</th>
                                        <th>Details &amp; Source</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Funds Received from Other Sources (Req #21)</strong></td>
                                        <td>Private sponsors, Public Sector Undertakings (PSUs), and State Government grants — itemized annually in the Audited Income &amp; Expenditure Statement.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Self-Generated Revenue (Req #22)</strong></td>
                                        <td>UID registration fees, affiliation renewals, seminar fees, and national championship entry fees — disclosed annually in the Audited Balance Sheet.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($slug === 'athletes')
                    <div class="tkd-nsf-card">
                        <h2>National Athlete Database &amp; UID Portal</h2>
                        <p>Every athlete, coach, and referee competing under India Taekwondo is registered through the centralized Unique Identification (UID) portal to maintain verified identity, age compliance, and competition history.</p>
                        <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer" class="tkd-btn tkd-btn-primary">
                            <i class="fas fa-id-card"></i> Register for Official UID
                        </a>
                    </div>

                    <div class="tkd-nsf-card" id="id-cards">
                        <h2>List of National Athlete ID Cards Issued (Req #16)</h2>
                        <p>National Athletes registered on the official UID portal are issued verified digital/physical ID cards containing Athlete Name, UID / I-Card Number, and Validity Date.</p>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <thead>
                                    <tr>
                                        <th>Athlete Name</th>
                                        <th>I-Card / UID Number</th>
                                        <th>Validity Date</th>
                                        <th>Verification</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="4">Live National Athlete I-Card registry and UID status verification are maintained on the official <a href="https://portal.indiataekwondo.com/register" target="_blank" rel="noopener noreferrer">India Taekwondo UID Portal</a>.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($slug === 'selection')
                    <div class="tkd-nsf-card" id="criteria">
                        <h2>Selection Criteria — 6-Month Advance Notice (Req #15(iii))</h2>
                        <p>Selection criteria, eligibility norms, weight categories, trial schedules, and venue notifications for national teams and international events are notified at least 6 months in advance through official circulars.</p>
                        <a href="{{ url('documentsanddownloads') }}" class="tkd-link-btn">View Official Circulars <i class="fas fa-arrow-right"></i></a>
                    </div>

                    <div class="tkd-nsf-card" id="probables">
                        <h2>List of Core Probables &amp; Basis of Selection (Req #15(i))</h2>
                        <p>Core probables for Kyorugi, Poomsae, and Para Taekwondo are shortlisted based on National Championship podium finishes, official ranking points, and National Selection Trials.</p>
                    </div>

                    <div class="tkd-nsf-card" id="performance">
                        <h2>Performance Criteria &amp; Actual Results (Req #15(vi))</h2>
                        <p>Objective performance criteria (electronic PSS bout scores, Poomsae accuracy &amp; presentation totals, medal standings, and head-to-head trial outcomes) form the transparent basis for final team selection.</p>
                    </div>

                    <div class="tkd-nsf-card" id="committee">
                        <h2>Present National Selection Committee (Req #19)</h2>
                        <p>The National Selection Committee comprises experienced Taekwondo technical delegates, former international athletes, and appointed committee members. See all standing committees on the <a href="{{ url('committee_commission') }}">Committees &amp; Commissions</a> page.</p>
                    </div>

                @elseif($slug === 'events_calendar')
                    <div class="tkd-nsf-card">
                        <h2>National &amp; Zonal Championships Calendar (Req #13 &amp; #14)</h2>
                        <p>Details of National Championships conducted during the current calendar year and scheduled National &amp; Zonal Championships for the current and upcoming calendar year along with venues.</p>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Championship / Event</th>
                                        <th>Date</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($nationalEvents as $idx => $ev)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td><strong>{{ $ev->title }}</strong></td>
                                            <td>{{ !empty($ev->Date) ? date('d M Y', strtotime($ev->Date)) : '—' }}</td>
                                            <td><a href="{{ url('/event/'.$ev->id.'/'.$ev->title) }}">View Details</a></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">View all scheduled championships on the <a href="{{ url('/events/national_event') }}">National Events</a> page.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($slug === 'international')
                    <div class="tkd-nsf-card">
                        <h2>International Events, Selected Athletes &amp; Expenditure Disclosure (Req #15(iv) &amp; #15(v))</h2>
                        <p>For all international Taekwondo championships held abroad and in India, India Taekwondo publishes the list of selected athletes, support personnel, and accompanying officials along with itemized expenditure towards air fare, boarding &amp; lodging, local transportation, and daily allowance within 15 days of event conclusion.</p>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>International Event</th>
                                        <th>Date</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($internationalEvents as $idx => $ev)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td><strong>{{ $ev->title }}</strong></td>
                                            <td>{{ !empty($ev->Date) ? date('d M Y', strtotime($ev->Date)) : '—' }}</td>
                                            <td><a href="{{ url('/event/'.$ev->id.'/'.$ev->title) }}">View Details</a></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4">Browse all upcoming and past tournaments on <a href="{{ url('/events/international_event') }}">International Events</a> and <a href="{{ url('documentsanddownloads') }}">Official Circulars</a>.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($slug === 'coaching_camps')
                    <div class="tkd-nsf-card">
                        <h2>National Coaching &amp; Training Camps (Req #15(ii))</h2>
                        <p>Structured national coaching camps are organized for Sub-Junior, Cadet, Junior, Senior, and Para Taekwondo probables ahead of major Asian and World championships.</p>
                        <div class="table-responsive">
                            <table class="tkd-table">
                                <thead>
                                    <tr>
                                        <th>Camp Program</th>
                                        <th>Discipline</th>
                                        <th>Venue &amp; Dates</th>
                                        <th>Participants List</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>National Core Probables Camp</td>
                                        <td>Kyorugi &amp; Poomsae</td>
                                        <td>Published per ACTC schedule</td>
                                        <td><a href="{{ url('documentsanddownloads') }}">View Camp Circulars</a></td>
                                    </tr>
                                    <tr>
                                        <td>Para Taekwondo National Camp</td>
                                        <td>Para Kyorugi &amp; Poomsae</td>
                                        <td>Published per ACTC schedule</td>
                                        <td><a href="{{ url('documentsanddownloads') }}">View Camp Circulars</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($slug === 'certificates')
                    <div class="tkd-nsf-card">
                        <h2>Issued Certificates Register &amp; Verification (Req #17)</h2>
                        <p>Details of official participation and merit certificates issued by India Taekwondo — including Athlete Name, Event Name, Date of Event, and Position Obtained — are verified through our authenticity desk.</p>
                        <div class="d-flex flex-wrap mt-3" style="gap: 12px;">
                            <a href="{{ url('certificate-authenticity') }}" class="tkd-btn tkd-btn-primary">
                                <i class="fas fa-certificate"></i> Certificate Authenticity Verification
                            </a>
                            <a href="{{ url('results') }}" class="tkd-btn tkd-btn-glass">
                                <i class="fas fa-trophy"></i> Competition Results
                            </a>
                        </div>
                    </div>

                @elseif($slug === 'anti_doping')
                    <div class="tkd-nsf-card" id="wada-nada">
                        <h2>Dope-Free Sports &amp; WADA / NADA Code Compliance (Req #20)</h2>
                        <p>India Taekwondo enforces zero tolerance towards doping and adheres strictly to the World Anti-Doping Agency (WADA) Code, National Anti-Doping Agency (NADA) rules, and World Taekwondo Anti-Doping Regulations.</p>
                        @if(!empty($antiDopingNote) && !empty($antiDopingNote->description))
                            <div class="tkd-rich-copy">{!! $antiDopingNote->description !!}</div>
                        @endif
                        <div class="table-responsive mt-3">
                            <table class="tkd-table">
                                <tbody>
                                    <tr>
                                        <th style="width: 34%;">Compliance Framework</th>
                                        <td>WADA Prohibited List, NADA Anti-Doping Rules, and Mandatory Athlete/Coach Awareness Workshops</td>
                                    </tr>
                                    <tr>
                                        <th>Positive Cases (Last Calendar Year) &amp; Action Taken</th>
                                        <td>Reported in accordance with NADA Disciplinary Panel orders; zero-tolerance provisional suspensions and sanctions enforced on any adverse analytical finding.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tkd-nsf-card" id="age-fraud">
                        <h2>Action Taken for Prevention of Age Fraud (Req #18)</h2>
                        <p>India Taekwondo implements strict multi-stage age verification safeguards across all Sub-Junior, Cadet, and Junior competitions:</p>
                        <ul class="tkd-bullet-list">
                            <li>Mandatory <strong>UID Registration</strong> linked with Government-issued Birth Certificate &amp; Aadhaar verification prior to championship entry.</li>
                            <li>Cross-verification of original date-of-birth records during weigh-in and accreditation at District, State, and National levels.</li>
                            <li>Compliance with Ministry of Youth Affairs &amp; Sports National Code Against Age Fraud in Sports (NCAAFS), including medical/bone-age verification wherever discrepancies arise.</li>
                            <li>Strict disqualification and disciplinary sanctions against athletes, coaches, or units submitting falsified age documents.</li>
                        </ul>
                    </div>

                @elseif($slug === 'policies')
                    <div class="tkd-nsf-card" id="terms">
                        <h2>Terms &amp; Conditions</h2>
                        <p>Use of the India Taekwondo official website and UID portal is governed by applicable rules of India Taekwondo, World Taekwondo, and Indian law. All official circulars, competition schedules, and results are subject to updates notified by the Secretariat.</p>
                    </div>
                    <div class="tkd-nsf-card" id="privacy">
                        <h2>Privacy Policy</h2>
                        <p>Athlete, coach, and referee data submitted through official portals is collected strictly for sports administration, UID verification, age-fraud prevention, event accreditation, and certificate verification.</p>
                    </div>
                    <div class="tkd-nsf-card" id="refund">
                        <h2>Refund Policy</h2>
                        <p>Registration, affiliation, and championship entry fees are governed by the respective official event or portal circulars. For billing or duplicate payment queries, contact the Secretariat via the <a href="{{ url('contact') }}">Contact Us</a> page with transaction proof.</p>
                    </div>
                @endif

            </div>

            {{-- Right Sidebar: 12-Section NSF Quick Navigator --}}
            <div class="col-lg-3">
                <aside class="tkd-nsf-sidebar">
                    <h3>NSF Navigation (01–12)</h3>
                    <ul>
                        <li><a href="{{ url('taekwondo') }}" class="{{ in_array($slug, ['constitution','recognition']) ? 'active' : '' }}"><span>01</span> About Us</a></li>
                        <li><a href="{{ url('governance/elections') }}" class="{{ $slug === 'elections' ? 'active' : '' }}"><span>02</span> Governance</a></li>
                        <li><a href="{{ url('affiliations/criteria') }}" class="{{ $slug === 'affiliations' ? 'active' : '' }}"><span>03</span> Affiliations</a></li>
                        <li><a href="{{ url('finance') }}" class="{{ $slug === 'finance' ? 'active' : '' }}"><span>04</span> Finance</a></li>
                        <li><a href="{{ url('athletes') }}" class="{{ $slug === 'athletes' ? 'active' : '' }}"><span>05</span> Athletes</a></li>
                        <li><a href="{{ url('selection') }}" class="{{ $slug === 'selection' ? 'active' : '' }}"><span>06</span> Selection</a></li>
                        <li><a href="{{ url('events/calendar') }}" class="{{ $slug === 'events_calendar' ? 'active' : '' }}"><span>07</span> Events</a></li>
                        <li><a href="{{ url('international/team-selections') }}" class="{{ $slug === 'international' ? 'active' : '' }}"><span>08</span> International</a></li>
                        <li><a href="{{ url('coaching-camps') }}" class="{{ $slug === 'coaching_camps' ? 'active' : '' }}"><span>09</span> Coaching &amp; Camps</a></li>
                        <li><a href="{{ url('results-certificates/issued') }}" class="{{ $slug === 'certificates' ? 'active' : '' }}"><span>10</span> Results &amp; Certificates</a></li>
                        <li><a href="{{ url('anti-doping/age-verification') }}" class="{{ $slug === 'anti_doping' ? 'active' : '' }}"><span>11</span> Anti-Doping</a></li>
                        <li><a href="{{ url('transparency') }}"><span>12</span> Transparency</a></li>
                    </ul>
                    <div class="tkd-sidebar-updated">
                        <i class="far fa-clock"></i> Last Updated: {{ date('d M Y') }}
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
@endsection
