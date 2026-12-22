@extends('layouts.main.main')

@section('title')
    Election 2027 - 2031
@endsection

@section('content')
<!--Inner Banner Start-->
<div class="inner-banner-header wf100 default-banner">
  <h1>Election 2027 - 2031</h1>
  <div class="gt-breadcrumbs">
    <ul>
      <li> <a href="{{ url('/') }}"> <i class="fas fa-home"></i> Home </a> </li>
      <li> <a href="{{ url('/governance') }}"> Governance </a> </li>
      <li> <a href="{{ url('/election-2027-2031') }}" class="active"> Election 2027 - 2031 </a> </li>
    </ul>
  </div>
</div>
<!--Inner Banner End-->

<!--Main Content Start-->
<div class="main-content innerpagebg wf100 p80 default-bg">
  <div class="news-details">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="tkd-elec-shell">
            {{-- Official Header Card --}}
            <div class="tkd-elec-hero">
              <div>
                <span class="tkd-gov-kicker">India Taekwondo &middot; Organisation &amp; Governance</span>
                <h2 class="tkd-gov-title">Election 2027 - 2031</h2>
                <p class="tkd-elec-lead">
                  Official election notifications, electoral college lists, nomination forms, returning officer announcements, schedules, and results for the India Taekwondo 2027 - 2031 term.
                </p>
              </div>
              <div class="tkd-elec-stat-pill">
                <i class="fas fa-file-contract"></i>
                <span>{{ $elections->count() }} {{ $elections->count() === 1 ? 'Official Document' : 'Official Documents' }}</span>
              </div>
            </div>

            @php
                $activeCategories = $elections->pluck('category')->filter()->unique()->values();
            @endphp

            @if ($activeCategories->count() > 1)
              <div class="tkd-elec-filters" role="tablist" aria-label="Filter Election documents by category">
                <button type="button" class="tkd-elec-filter is-active" data-elec-filter="all">All ({{ $elections->count() }})</button>
                @foreach ($activeCategories as $cat)
                  <button type="button" class="tkd-elec-filter" data-elec-filter="{{ $cat }}">
                    {{ $cat }} ({{ $elections->where('category', $cat)->count() }})
                  </button>
                @endforeach
              </div>
            @endif

            @if ($elections->isNotEmpty())
              <div class="tkd-elec-list" id="tkdElecList">
                @foreach ($elections as $item)
                  <article class="tkd-elec-card" data-elec-cat="{{ $item->category }}">
                    <div class="tkd-elec-card-top">
                      <span class="tkd-elec-badge">{{ $item->category }}</span>
                      @if ($item->published_date || $item->published_time)
                        <span class="tkd-elec-date">
                          @if ($item->formatted_published_time)
                            <i class="far fa-clock"></i>
                            <span>{{ $item->formatted_published_time }}</span>
                          @endif
                          @if ($item->formatted_published_time && $item->formatted_published_date)
                            <span aria-hidden="true">&middot;</span>
                          @endif
                          @if ($item->formatted_published_date)
                            <i class="far fa-calendar-alt"></i>
                            <span>{{ $item->formatted_published_date }}</span>
                          @endif
                        </span>
                      @endif
                    </div>

                    <h3 class="tkd-elec-card-title">{{ $item->title }}</h3>

                    @if (!empty($item->description))
                      <div class="tkd-elec-card-body">
                        {!! $item->description !!}
                      </div>
                    @endif

                    @if (!empty($item->document_file))
                      <div class="tkd-elec-card-actions">
                        <a href="{{ url($item->document_file) }}" target="_blank" rel="noopener noreferrer" class="tkd-gov-btn is-primary">
                          <i class="fas fa-file-pdf"></i>
                          <span>View Document</span>
                        </a>
                        <a href="{{ url($item->document_file) }}" download class="tkd-gov-btn">
                          <i class="fas fa-download"></i>
                          <span>Download</span>
                        </a>
                      </div>
                    @endif
                  </article>
                @endforeach
              </div>
            @else
              <div class="tkd-elec-empty">
                <span class="tkd-elec-empty-icon"><i class="fas fa-landmark"></i></span>
                <h3>Election 2027 - 2031 Notifications</h3>
                <p>Official notifications, electoral college lists, nomination forms, and schedules for India Taekwondo Election 2027 - 2031 will be published here as they are issued.</p>
                <a href="{{ url('/governance') }}" class="tkd-gov-btn mt-3">
                  <i class="fas fa-sitemap"></i>
                  <span>View Governance Structure</span>
                </a>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Main Content End-->

<script>
(function () {
  var btns = document.querySelectorAll('[data-elec-filter]');
  var cards = document.querySelectorAll('#tkdElecList .tkd-elec-card');
  if (!btns.length || !cards.length) return;

  btns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var cat = btn.getAttribute('data-elec-filter');
      btns.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
      cards.forEach(function (card) {
        var show = (cat === 'all' || card.getAttribute('data-elec-cat') === cat);
        card.style.display = show ? '' : 'none';
      });
    });
  });
})();
</script>
@endsection
