@extends('layouts.main.main')

@section('title')
Transparency &amp; Ministry Disclosure (23-Point NSF Matrix)
@endsection

@section('content')
@php
    $disclosures = [
        ['no' => '01', 'req' => 'Name of the NSF / organization', 'section' => 'About Us', 'detail' => 'India Taekwondo — National Sports Federation (MNA of World Taekwondo)', 'url' => url('about/constitution')],
        ['no' => '02', 'req' => 'Date of last election held along with details of the electoral college', 'section' => 'Governance', 'detail' => 'Election date, Returning Officer report, and electoral college details', 'url' => url('governance/elections')],
        ['no' => '03', 'req' => 'Details of recognition of International / Asian body (copy of letter)', 'section' => 'About Us', 'detail' => 'World Taekwondo (WT) & Asian Taekwondo Union (ATU) recognition records', 'url' => url('about/recognition')],
        ['no' => '04', 'req' => 'Name & contact details of office bearers (President, Secretary, Treasurer — Name, Address, Tel, Email, Tenure)', 'section' => 'Governance', 'detail' => 'Complete office bearers contact & tenure matrix', 'url' => url('governance/elections')],
        ['no' => '05', 'req' => 'Details of ACTC for the year', 'section' => 'Finance', 'detail' => 'Annual Calendar for Training and Competition (ACTC) submissions', 'url' => url('finance') . '#actc'],
        ['no' => '06', 'req' => 'Annual Audited Accounts for last 3 financial years with balance sheet (CAG-panel CA) & Annual Report by 1st Oct', 'section' => 'Finance', 'detail' => 'Audited financial statements & annual reports', 'url' => url('finance') . '#audited-accounts'],
        ['no' => '07', 'req' => 'Name and contact details of the firm which audited accounts', 'section' => 'Finance', 'detail' => 'Statutory Chartered Accountant firm details', 'url' => url('finance') . '#auditor'],
        ['no' => '08', 'req' => 'Copy of valid registration certificate of the organization', 'section' => 'About Us', 'detail' => 'Statutory society/federation registration certificate', 'url' => url('about/constitution')],
        ['no' => '09', 'req' => '(i) Constitution of the organization / NSF & (ii) Copy of Memorandum / Articles of Association', 'section' => 'About Us', 'detail' => 'Registered Constitution and Memorandum & Articles of Association', 'url' => url('about/constitution')],
        ['no' => '10', 'req' => 'Affiliation criteria of State / UT / Club units along with details of voting rights of each unit', 'section' => 'Affiliations', 'detail' => 'Affiliation norms and General Body voting rights', 'url' => url('affiliations/criteria')],
        ['no' => '11', 'req' => 'Name of the affiliated units with their registration numbers', 'section' => 'Affiliations', 'detail' => 'Directory of affiliated State, UT, District, and Associate units', 'url' => url('members/full_member')],
        ['no' => '12', 'req' => 'Name and contact details of President & Secretary of affiliated units', 'section' => 'Affiliations', 'detail' => 'Office bearers contact directory for affiliated units', 'url' => url('affiliations/criteria')],
        ['no' => '13', 'req' => 'Details of National Championships conducted during the current calendar year', 'section' => 'Events', 'detail' => 'National championships report and event details', 'url' => url('events/calendar')],
        ['no' => '14', 'req' => 'Calendar for National & Zonal Championships to be held during current / next calendar year with venue', 'section' => 'Events', 'detail' => 'Annual championship schedule and venues', 'url' => url('events/calendar')],
        ['no' => '15(i)', 'req' => 'International events abroad & in India: List of core probables and basis of their selection', 'section' => 'Selection', 'detail' => 'Core probables & selection basis', 'url' => url('selection') . '#probables'],
        ['no' => '15(ii)', 'req' => 'Details of coaching camps organized including venue, dates, and list of participants', 'section' => 'Coaching & Camps', 'detail' => 'National coaching camps, venues, dates & participants', 'url' => url('coaching-camps')],
        ['no' => '15(iii)', 'req' => 'Notification of selection criteria at least 6 months in advance with time and venue for selection', 'section' => 'Selection', 'detail' => 'Advance selection criteria circulars & trial venues', 'url' => url('selection') . '#criteria'],
        ['no' => '15(iv)', 'req' => 'List of athletes selected for international events', 'section' => 'International', 'detail' => 'Selected national squads for international championships', 'url' => url('international/team-selections')],
        ['no' => '15(v)', 'req' => 'Details of athletes, support personnel & officials sent + air fare, boarding/lodging, transport & DA (within 15 days)', 'section' => 'International', 'detail' => '15-day post-event delegation & expenditure disclosure', 'url' => url('international/team-selections')],
        ['no' => '15(vi)', 'req' => 'Performance criteria forming basis of selection, actual performance & position obtained', 'section' => 'Selection', 'detail' => 'Performance benchmarks and trial outcomes', 'url' => url('selection') . '#performance'],
        ['no' => '16', 'req' => 'List of I-cards issued to National Athletes with Name of athlete, I-card No. & validity date', 'section' => 'Athletes', 'detail' => 'National Athlete Database, ID Cards & UID Portal', 'url' => url('athletes') . '#id-cards'],
        ['no' => '17', 'req' => 'Details of certificates issued to participants (athlete name, event date, position obtained)', 'section' => 'Results & Certificates', 'detail' => 'Competition results, issued certificates & authenticity verification', 'url' => url('results-certificates/issued')],
        ['no' => '18', 'req' => 'Action taken by the NSF for prevention of age fraud', 'section' => 'Anti-Doping', 'detail' => 'Age verification & NCAAFS compliance protocols', 'url' => url('anti-doping/age-verification') . '#age-fraud'],
        ['no' => '19', 'req' => 'Notifying / updating the present Selection Committee for national athletes', 'section' => 'Selection', 'detail' => 'Present National Selection Committee composition', 'url' => url('selection') . '#committee'],
        ['no' => '20', 'req' => 'Note on dope-free sports, WADA/NADA Code compliance, positive cases in last calendar year & action taken', 'section' => 'Anti-Doping', 'detail' => 'WADA / NADA compliance & annual case reporting', 'url' => url('anti-doping/age-verification') . '#wada-nada'],
        ['no' => '21', 'req' => 'Details (amount & source) of funds received from other sources (private sponsors, PSUs, State Governments)', 'section' => 'Finance', 'detail' => 'External sponsorships, PSU & State funding disclosure', 'url' => url('finance') . '#funding'],
        ['no' => '22', 'req' => 'Revenue generated by the NSF on its own', 'section' => 'Finance', 'detail' => 'Self-generated revenue disclosure', 'url' => url('finance') . '#funding'],
        ['no' => '23', 'req' => 'Date on which the website was last updated', 'section' => 'Transparency', 'detail' => 'Last Updated: ' . date('d M Y'), 'url' => url('transparency')],
    ];
@endphp

<div class="tkd-nsf-page">
    <div class="tkd-nsf-header">
        <div class="container">
            <nav class="tkd-nsf-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
                <span>/</span>
                <strong>Transparency &amp; Ministry Disclosure</strong>
            </nav>
            <div class="tkd-nsf-head-flex">
                <div>
                    <div class="tkd-nsf-badges">
                        <span class="tkd-nsf-num">Section 12</span>
                        <span class="tkd-nsf-req">IOA &amp; NSF 23-Point Compliance</span>
                    </div>
                    <h1>Mandatory Ministry &amp; IOA Disclosure Matrix</h1>
                    <p>Public transparency index covering all 23 information items required to be hosted by IOA &amp; National Sports Federations on their official website.</p>
                </div>
                <div class="tkd-updated-pill">
                    <i class="far fa-calendar-check"></i>
                    <span>Website Last Updated: <strong>{{ date('d M Y') }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    <div class="container tkd-nsf-body">
        <div class="tkd-nsf-card">
            <div class="tkd-matrix-toolbar">
                <div>
                    <h2 class="mb-1">23 Mandatory Disclosure Items</h2>
                    <p class="mb-0 text-muted" style="font-size: 13.5px;">Click any section link to view the corresponding statutory page or download supporting documents.</p>
                </div>
                <div class="tkd-matrix-search">
                    <i class="fas fa-search"></i>
                    <input type="text" id="tkdDisclosureFilter" placeholder="Filter requirements (e.g., audited, election, WADA, I-card)...">
                </div>
            </div>

            <div class="table-responsive mt-3">
                <table class="tkd-table" id="tkdDisclosureTable">
                    <thead>
                        <tr>
                            <th style="width: 72px;">Sr. No.</th>
                            <th style="width: 44%;">Mandatory Information Requirement</th>
                            <th style="width: 15%;">Menu Section</th>
                            <th>Disclosure Summary &amp; Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($disclosures as $row)
                            <tr>
                                <td><span class="tkd-req-badge">{{ $row['no'] }}</span></td>
                                <td>{{ $row['req'] }}</td>
                                <td><span class="tkd-sec-chip">{{ $row['section'] }}</span></td>
                                <td>
                                    <div style="margin-bottom: 4px;">{{ $row['detail'] }}</div>
                                    <a href="{{ $row['url'] }}" class="tkd-table-link">Open Section <i class="fas fa-arrow-right"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if(count($documents) > 0 || count($auditDocs) > 0 || count($forms) > 0)
            <div class="tkd-nsf-card">
                <h2>Uploaded Official Disclosure Documents</h2>
                <div class="tkd-doc-list">
                    @foreach($documents->merge($auditDocs)->merge($forms) as $doc)
                        <a href="{{ $doc->file }}" target="_blank" rel="noopener noreferrer" class="tkd-doc-item">
                            <i class="far fa-file-pdf"></i>
                            <span>{{ $doc->name }}</span>
                            <small>{{ $doc->type }} · Download <i class="fas fa-download"></i></small>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
