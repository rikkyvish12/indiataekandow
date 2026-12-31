@extends('layouts.main.main')

@php
    $policies = [
        'privacy' => [
            'title' => 'Privacy Policy',
            'summary' => 'How India Taekwondo collects, protects, and uses personal information submitted on our official website and UID portal.',
            'sections' => [
                ['h' => 'Information We Collect', 'p' => 'India Taekwondo collects only the information voluntarily submitted through our contact forms, athlete UID registration portal, and official event or election submissions, such as name, date of birth, contact details, and state association records.'],
                ['h' => 'How We Use Information', 'p' => 'Information is used solely to verify athlete eligibility, manage national championships, maintain governance transparency, issue official certificates, and respond to public inquiries.'],
                ['h' => 'Data Protection & Contact', 'p' => 'We do not sell personal information to third parties. For privacy inquiries or data corrections, please email indiataekwondo2020@gmail.com or visit our Contact Us page.'],
            ],
        ],
        'terms' => [
            'title' => 'Terms and Conditions',
            'summary' => 'Official terms governing use of the India Taekwondo website, circulars, rules, and athlete registration services.',
            'sections' => [
                ['h' => 'Official Authority', 'p' => 'This website is operated by India Taekwondo, the recognized Member National Association of World Taekwondo in India. All official notices, rules, calendars, and results are subject to updates issued by the Secretariat.'],
                ['h' => 'Permitted Use', 'p' => 'Visitors, athletes, coaches, referees, and member associations may view and download published circulars and forms for non-commercial sport participation and governance compliance.'],
                ['h' => 'External Portals', 'p' => 'Official UID registrations are processed through portal.indiataekwondo.com. India Taekwondo is not responsible for third-party websites linked for general reference.'],
            ],
        ],
        'refund' => [
            'title' => 'Refund Policy',
            'summary' => 'Guidelines regarding official fees paid for UID registration, championships, seminars, and affiliations with India Taekwondo.',
            'sections' => [
                ['h' => 'Registration & Event Fees', 'p' => 'Fees paid toward UID registration, national championships, or technical seminars are governed by the specific event circular or registration notification issued by India Taekwondo.'],
                ['h' => 'Duplicate or Failed Transactions', 'p' => 'In the event of a verified duplicate payment or technical deduction without confirmation, applicants may contact indiataekwondo2020@gmail.com with the transaction reference within 7 working days for review.'],
            ],
        ],
    ];
    $active = $policies[$policyKey ?? 'privacy'] ?? $policies['privacy'];
@endphp

@section('title', $active['title'])
@section('seo_title', $active['title'] . ' | India Taekwondo')
@section('meta_description', $active['summary'])

@section('content')
<div class="inner-banner-header wf100 default-banner">
  <h1>{{ $active['title'] }}</h1>
  <div class="gt-breadcrumbs">
    <nav aria-label="Breadcrumb">
      <ul>
        <li><a href="{{ url('/') }}"><i class="fas fa-home" aria-hidden="true"></i> Home</a></li>
        <li><a href="{{ url()->current() }}" class="active">{{ $active['title'] }}</a></li>
      </ul>
    </nav>
  </div>
</div>

<div class="main-content innerpagebg wf100 p80 default-bg">
  <div class="container">
    <article class="tkd-elec-shell">
      <h2 id="policy-overview" class="tkd-gov-title">{{ $active['title'] }}</h2>
      <p class="tkd-elec-lead">{{ $active['summary'] }}</p>
      <p style="font-size: 13px; color: #64748b; margin-top: 8px;">
        Last updated: <time datetime="{{ now()->setTimezone('Asia/Kolkata')->toDateString() }}">{{ now()->setTimezone('Asia/Kolkata')->format('d M Y') }}</time>
      </p>
      <hr>
      @foreach ($active['sections'] as $i => $sec)
        <section class="mb-4">
          <h3 id="policy-sec-{{ $i + 1 }}" style="font-size: 19px; font-weight: 600; color: #0f1f3d; margin-bottom: 8px;">{{ $sec['h'] }}</h3>
          <p style="font-size: 15px; line-height: 1.75; color: #334155;">{{ $sec['p'] }}</p>
        </section>
      @endforeach
    </article>
  </div>
</div>
@endsection
